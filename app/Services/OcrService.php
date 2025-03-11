<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Imagick;
use ImagickPixel;
use RuntimeException;
use Spatie\PdfToText\Pdf;

final class OcrService
{
    private OcrLoggerService $logger;

    private GeminiVisionService $geminiService;

    private GoogleVisionService $googleVisionService;

    public function __construct(
        OcrLoggerService $logger,
        GeminiVisionService $geminiService,
        GoogleVisionService $googleVisionService
    ) {
        $this->logger = $logger;
        $this->geminiService = $geminiService;
    }

    public function processImage($relativePath): array
    {
        $imagePath = Storage::disk('local')->path($relativePath);

        $mime = $this->getMimeType($relativePath);

        try {
            // If it's PDF, use spatie/pdf-to-text
            if ($mime === 'application/pdf') {
                $text = Pdf::getText($imagePath);
                $kods = $this->extractKodsFromText($text);
                defer(fn () => $this->logger->logOcrProcess($mime, $text, $kods, 'pdf-to-text'));
            } elseif (in_array($mime, $this->getAcceptableMimesForGemini())) {
                $imageResource = Storage::disk('local')->get($relativePath);

                if ($imageResource === null) {
                    throw new RuntimeException('Image file not found');
                }

                $text = $this->geminiService->detectText($imageResource, $mime);
                $kods = $this->extractKodsFromText($text);
                defer(fn () => $this->logger->logOcrProcess($mime, $text, $kods, 'gemini-flash-lite'));
            } else {
                $this->convert($imagePath, $mime);

                $imageResource = Storage::disk('local')->get($relativePath);

                if ($imageResource === null) {
                    throw new RuntimeException('Image file not found');
                }

                $text = $this->googleVisionService->detectText($imageResource, $mime, 'document');
                $kods = $this->extractKodsFromText($text);
                defer(fn () => $this->logger->logOcrProcess($mime, $text, $kods, 'google-vision'));
            }

            if (empty($kods)) {
                return [
                    'detectedText' => '',
                    'detectedKods' => [],
                ];
            }

            return [
                'detectedText' => $text,
                'detectedKods' => $kods,
            ];
        } catch (Exception $e) {
            $this->logger->logOcrProcess($mime); // Log only mime type on error
            throw new RuntimeException($e->getMessage());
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

    public function getAcceptableMimesForGemini(): array
    {
        return [
            'image/jpg',
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/heic',
            'image/heif',
        ];
    }

    public function getMimeType($relativePath): string
    {
        return Storage::disk('local')->mimeType($relativePath);
    }

    private function extractKodsFromText(?string $texts): array
    {
        if (empty($texts)) {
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

    private function convert($imagePath, $mime)
    {
        try {
            if ($mime === 'image/svg+xml') {
                try {
                    $image = new Imagick();
                    $image->readImage($imagePath);

                    // Set background to white for transparency
                    $image->setBackgroundColor(new ImagickPixel('white'));
                    $image->setImageFormat('jpg');

                    // Write the converted image
                    $image->writeImage('jpg:'.$imagePath);
                    $image->clear();
                } catch (Exception $e) {
                    throw new RuntimeException('Failed to convert SVG to JPEG : '.$e->getMessage());
                }
            } elseif (! in_array($mime, $this->getAcceptableMimes())) {
                throw new RuntimeException("Unsupported image format : {$mime}");
            }
        } catch (Exception $e) {
            throw new RuntimeException($e->getMessage());
        }
    }
}
