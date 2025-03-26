<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Str;
use Imagick;
use ImagickPixel;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;
use Throwable;

final readonly class OcrService
{
    public function __construct(private OcrLoggerService $logger, private GeminiVisionService $geminiService, private GoogleVisionService $googleVisionService) {}

    public function processImage(TemporaryUploadedFile $file): array
    {
        $mime = $file->getMimeType();

        if (! in_array($mime, $this->getAcceptableMimes(), true)) {
            throw new RuntimeException('Unsupported image format : '.$mime);
        }

        try {
            $imageContent = $file->get();
            if (in_array($mime, $this->geminiService->getAcceptableMimes(), true)) {
                // Get file content directly

                // Handle SVG conversion if needed
                if ($mime === 'image/svg+xml') {
                    $imageContent = $this->convertSvg($imageContent);
                }

                throw_if($imageContent === null, new RuntimeException('Failed to read image content'));

                $text = $this->geminiService->detectText($imageContent, $mime);
                $kods = $this->extractKodsFromText($text);
                defer(fn () => $this->logger->logOcrProcess($mime, $text, $kods, 'gemini-flash-lite'));
            } else {
                throw_if($imageContent === null, new RuntimeException('Failed to read image content'));

                $text = $this->googleVisionService->detectText($imageContent, $mime);
                $kods = $this->extractKodsFromText($text);
                defer(fn () => $this->logger->logOcrProcess($mime, $text, $kods, 'google-vision'));
            }

            if ($kods === []) {
                return [
                    'detectedText' => '',
                    'detectedKods' => [],
                ];
            }

            return [
                'detectedText' => $text,
                'detectedKods' => $kods,
            ];
        } catch (Throwable $e) {
            $this->logger->logOcrProcess($mime); // Log only mime type on error
            throw new RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }

    public function getAcceptableMimes(): array
    {
        return [
            'image/jpg',
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
            'image/bmp',
            'image/x-ms-bmp',
            'image/x-icon',
            'image/ico',
            'image/heic',
            'image/heif',
            'image/svg+xml',      // SVG format
            'image/x-canon-cr2',  // Canon RAW
            'image/x-nikon-nef',   // Nikon RAW
            'image/x-sony-arw',    // Sony RAW
            'image/x-fuji-raf',    // Fuji film RAW
            'image/x-panasonic-rw2', // Panasonic RAW
            'image/x-adobe-dng',   // Adobe RAW
            'application/pdf',
        ];
    }

    private function extractKodsFromText(?string $texts): array
    {
        if ($texts === null || $texts === '' || $texts === '0') {
            return [];
        }

        $results = [];

        // This pattern captures any text inside angle brackets
        $pattern = '/<([a-zA-Z0-9~._@\/\h-]+)>/';

        if (preg_match_all($pattern, $texts, $matches)) {
            foreach ($matches[1] as $innerText) {
                // Remove all whitespace from the captured text
                $innerNoSpace = preg_replace('/\s+/', '', $innerText);

                $results[] = Str::lower($innerNoSpace);
            }
        }

        return $results;
    }

    private function convertSvg(string $imageContent): string
    {
        try {
            $image = new Imagick();

            // Read SVG from binary string
            $image->readImageBlob($imageContent);

            // Set background to white for transparency
            $image->setBackgroundColor(new ImagickPixel('white'));
            $image->setImageFormat('jpg');

            // Get the image blob
            $jpegContent = $image->getImageBlob();

            // Clean up properly
            $image->clear();
            $image = null;

            return $jpegContent;
        } catch (Throwable $e) {
            throw new RuntimeException(
                'Failed to convert SVG to JPEG: '.$e->getMessage(),
                $e->getCode(),
                $e
            );
        }
    }
}
