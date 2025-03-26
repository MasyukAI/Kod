<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Illuminate\Support\Str;
use Imagick;
use ImagickPixel;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;
use Spatie\PdfToText\Pdf;
use Throwable;

/**
 * @phpstan-import-type Imagick from \Imagick
 * @phpstan-import-type ImagickPixel from \ImagickPixel
 */
final readonly class OcrService
{
    public function __construct(private OcrLoggerService $logger, private GeminiVisionService $geminiService, private GoogleVisionService $googleVisionService) {}

    /**
     * @throws Throwable
     */
    public function processImage(TemporaryUploadedFile $file): array
    {
        $mime = $file->getMimeType();

        try {
            // Create a temporary file for processes that require a file path
            if ($mime === 'application/pdf') {
                // PDF processing requires a file path, so we create a temporary file
                $tempPath = tempnam(sys_get_temp_dir(), 'ocr_pdf_');
                file_put_contents($tempPath, $file->get());
                $text = Pdf::getText($tempPath);
                $kods = $this->extractKodsFromText($text);
                defer(fn () => $this->logger->logOcrProcess($mime, $text, $kods, 'pdf-to-text'));

                // Clean up temp PDF file
                if (file_exists($tempPath)) {
                    unlink($tempPath);
                }
            } elseif (in_array($mime, $this->getAcceptableMimesForGemini())) {
                // Get file content directly
                $imageContent = $file->get();
                throw_if($imageContent === null, new RuntimeException('Failed to read image content'));

                $text = $this->geminiService->detectText($imageContent, $mime);
                $kods = $this->extractKodsFromText($text);
                defer(fn () => $this->logger->logOcrProcess($mime, $text, $kods, 'gemini-flash-lite'));
            } else {
                $imageContent = $file->get();
                throw_if($imageContent === null, new RuntimeException('Failed to read image content'));

                // Handle SVG conversion if needed
                if ($mime === 'image/svg+xml') {
                    $imageContent = $this->convertSvg($imageContent);
                } elseif (! in_array($mime, $this->getAcceptableMimes())) {
                    throw new RuntimeException("Unsupported image format : $mime");
                }

                $text = $this->googleVisionService->detectText($imageContent, $mime);
                $kods = $this->extractKodsFromText($text);
                defer(fn () => $this->logger->logOcrProcess($mime, $text, $kods, 'google-vision'));
            }

            if (isset($tempPath) && file_exists($tempPath)) {
                unlink($tempPath);
            }

            if (isset($image) && $image instanceof Imagick) {
                $image->clear();
                $image->destroy();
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
        } catch (Exception $e) {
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

            // Clean up
            $image->clear();
            $image->destroy();

            return $jpegContent;
        } catch (Exception $e) {
            throw new RuntimeException(
                'Failed to convert SVG to JPEG: '.$e->getMessage(),
                $e->getCode(),
                $e
            );
        }
    }
}
