<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\RendersQrCode;
use App\Models\Kod;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Imagick;
use ImagickException;
use ImagickPixel;
use RuntimeException;
use SimpleSoftwareIO\QrCode\Generator;
use SimpleSoftwareIO\QrCode\Image;
use SimpleSoftwareIO\QrCode\ImageMerge;

final class QrCodeRenderer implements RendersQrCode
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function render(Kod $record, array $data, bool $isHub = false, ?string $tempLogo = null, ?string $link = null): HtmlString|string
    {
        $normalizedData = $this->normalizeData($data);
        $resolvedLink = $link ?? ($isHub ? $record->hubUrl : $record->url);
        $mergeData = $this->resolveMergeData($record, $normalizedData, $isHub, $tempLogo);
        $mergePercentage = $normalizedData['merge_percentage'] ? (float) $normalizedData['merge_percentage'] : 0.2;

        $cacheKey = md5((string) json_encode([
            'kod_id' => $record->id,
            'is_hub' => $isHub,
            'data' => $normalizedData,
            'merge' => $mergeData['path'],
            'media' => $mergeData['mediaId'],
            'link' => $resolvedLink,
        ]));

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($mergeData, $mergePercentage, $normalizedData, $resolvedLink): HtmlString|string {
            if ($this->shouldUseSvgFallback($normalizedData)) {
                return $this->renderSvgPngQrCode($normalizedData, $resolvedLink, $mergeData, $mergePercentage);
            }

            try {
                return $this->renderPngQrCode($normalizedData, $resolvedLink, $mergeData, $mergePercentage);
            } catch (ImagickException $exception) {
                throw_unless($this->shouldUseSvgFallback($normalizedData, $exception), $exception);

                return $this->renderSvgPngQrCode($normalizedData, $resolvedLink, $mergeData, $mergePercentage);
            }
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function renderPngQrCode(array $data, string $link, array $mergeData, float $mergePercentage): HtmlString|string
    {
        $generator = $this->buildGenerator('png', $data);

        $generator->merge($mergeData['path'], $mergePercentage, $mergeData['absolute']);

        return $generator->generate($link.'?qr');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function renderSvgPngQrCode(array $data, string $link, array $mergeData, float $mergePercentage): string
    {
        $generator = $this->buildGenerator('svg', $data);
        $svg = (string) $generator->generate($link.'?qr');
        $png = $this->rasterizeSvg($svg);

        return $this->mergePngImages($png, $mergeData['path'], $mergePercentage, $mergeData['absolute']);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function buildGenerator(string $format, array $data): Generator
    {
        $generator = (new Generator)->format($format)->size(300);

        if ($data['color'] && ! $data['is_gradient']) {
            $rgb = $this->hexToRgb($data['color']);
            $generator->color($rgb['r'], $rgb['g'], $rgb['b']);
        }

        if ($data['background_color']) {
            $rgb = $this->hexToRgb($data['background_color']);
            $generator->backgroundColor($rgb['r'], $rgb['g'], $rgb['b']);
        }

        if ($data['is_gradient'] && $data['gradient_from'] && $data['gradient_to'] && $data['gradient_type']) {
            $rgbFrom = $this->hexToRgb($data['gradient_from']);
            $rgbTo = $this->hexToRgb($data['gradient_to']);

            $generator->gradient(
                $rgbFrom['r'],
                $rgbFrom['g'],
                $rgbFrom['b'],
                $rgbTo['r'],
                $rgbTo['g'],
                $rgbTo['b'],
                $data['gradient_type'],
            );
        }

        $this->applyEyeColors($generator, $data);

        if ($data['style']) {
            $generator->style($data['style'], $data['style_size'] ? (float) $data['style_size'] : 0.5);
        }

        if ($data['eye']) {
            $generator->eye($data['eye']);
        }

        $generator->margin(
            isset($data['margin']) && is_numeric($data['margin'])
                ? (int) $data['margin']
                : 1,
        );

        $generator->errorCorrection('H');

        return $generator;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function shouldUseSvgFallback(array $data, ?ImagickException $exception = null): bool
    {
        return $data['is_gradient']
            || ($exception instanceof ImagickException && str_contains($exception->getMessage(), 'NonconformingDrawingPrimitiveDefinition `push`'));
    }

    private function rasterizeSvg(string $svg): string
    {
        $imagick = new Imagick();
        $imagick->setBackgroundColor(new ImagickPixel('transparent'));
        $imagick->readImageBlob($svg);
        $imagick->setImageFormat('png');
        $imagick->setImageCompressionQuality(100);

        $png = $imagick->getImageBlob();

        $imagick->clear();
        $imagick->destroy();

        return $png;
    }

    private function mergePngImages(string $qrCode, string $mergePath, float $mergePercentage, bool $absolute): string
    {
        $mergeBinary = $this->readBinary($mergePath, $absolute);

        return new ImageMerge(new Image($qrCode), new Image($mergeBinary))->merge($mergePercentage);
    }

    private function readBinary(string $path, bool $absolute): string
    {
        if (function_exists('base_path') && ! $absolute) {
            $path = base_path().$path;
        }

        $binary = file_get_contents($path, false, stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]));

        throw_if($binary === false, RuntimeException::class, "Unable to read QR merge image [{$path}].");

        return $binary;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalizeData(array $data): array
    {
        return array_replace([
            'margin' => 1,
            'eye' => null,
            'style' => null,
            'style_size' => null,
            'color' => null,
            'background_color' => null,
            'is_gradient' => false,
            'gradient_from' => null,
            'gradient_to' => null,
            'gradient_type' => null,
            'is_eye_color' => false,
            'eye_color_inner_0' => null,
            'eye_color_outer_0' => null,
            'eye_color_inner_1' => null,
            'eye_color_outer_1' => null,
            'eye_color_inner_2' => null,
            'eye_color_outer_2' => null,
            'merge' => null,
            'merge_percentage' => null,
        ], $data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function applyEyeColors(Generator $generator, array $data): void
    {
        if (! $data['is_eye_color']) {
            return;
        }

        $this->applyEyeColor($generator, $data, 0);
        $this->applyEyeColor($generator, $data, 1);
        $this->applyEyeColor($generator, $data, 2);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function applyEyeColor(Generator $generator, array $data, int $index): void
    {
        $inner = $data["eye_color_inner_{$index}"];
        $outer = $data["eye_color_outer_{$index}"];

        if (! $inner && ! $outer) {
            return;
        }

        if ($inner && $outer) {
            $innerRgb = $this->hexToRgb($inner);
            $outerRgb = $this->hexToRgb($outer);

            $generator->eyeColor(
                $index,
                $outerRgb['r'],
                $outerRgb['g'],
                $outerRgb['b'],
                $innerRgb['r'],
                $innerRgb['g'],
                $innerRgb['b'],
            );

            return;
        }

        if ($inner) {
            $innerRgb = $this->hexToRgb($inner);
            $generator->eyeColor($index, 0, 0, 0, $innerRgb['r'], $innerRgb['g'], $innerRgb['b']);

            return;
        }

        $outerRgb = $this->hexToRgb($outer);
        $generator->eyeColor($index, $outerRgb['r'], $outerRgb['g'], $outerRgb['b']);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{absolute: bool, mediaId: int, path: string}
     */
    private function resolveMergeData(Kod $record, array $data, bool $isHub, ?string $tempLogo): array
    {
        if ($tempLogo !== null && file_exists($tempLogo)) {
            return [
                'absolute' => true,
                'mediaId' => 0,
                'path' => $tempLogo,
            ];
        }

        if ($data['merge']) {
            return [
                'absolute' => app()->environment('production'),
                'mediaId' => 0,
                'path' => $this->sharedLogoPath((string) $data['merge']),
            ];
        }

        if (! $isHub && $record->qr?->hasMedia('kod-qr-logos')) {
            $media = $record->qr->getFirstMedia('kod-qr-logos');

            return [
                'absolute' => true,
                'mediaId' => $media->id,
                'path' => $record->qr->getFirstMediaUrl('kod-qr-logos'),
            ];
        }

        if ($isHub && $record->qrHub?->hasMedia('hub-qr-logos')) {
            $media = $record->qrHub->getFirstMedia('hub-qr-logos');

            return [
                'absolute' => true,
                'mediaId' => $media->id,
                'path' => $record->qrHub->getFirstMediaUrl('hub-qr-logos'),
            ];
        }

        return [
            'absolute' => app()->environment('production'),
            'mediaId' => 0,
            'path' => $this->sharedLogoPath('matrix.png'),
        ];
    }

    private function sharedLogoPath(string $logo): string
    {
        if (app()->environment('production')) {
            return Storage::url('ui/qr-logos/'.$logo);
        }

        return Storage::disk('local')->url('app/public/ui/qr-logos/'.$logo);
    }

    /**
     * @return array{b: int, g: int, r: int}
     */
    private function hexToRgb(?string $hex): array
    {
        if ($hex === null) {
            return [
                'r' => 0,
                'g' => 0,
                'b' => 0,
            ];
        }

        $hex = mb_ltrim($hex, '#');

        return [
            'r' => hexdec(mb_substr($hex, 0, 2)),
            'g' => hexdec(mb_substr($hex, 2, 2)),
            'b' => hexdec(mb_substr($hex, 4, 2)),
        ];
    }
}
