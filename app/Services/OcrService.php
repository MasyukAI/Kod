<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Imagick;
use ImagickPixel;
use RuntimeException;
use Spatie\PdfToText\Pdf;
use Throwable;

final readonly class OcrService
{
    public function __construct(private OcrLoggerService $logger, private GeminiVisionService $geminiService, private GoogleVisionService $googleVisionService) {}

    /**
     * @throws Throwable
     */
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

                throw_if($imageResource === null, new RuntimeException('Image file not found'));

                $text = $this->geminiService->detectText($imageResource, $mime);
                $kods = $this->extractKodsFromText($text);
                defer(fn () => $this->logger->logOcrProcess($mime, $text, $kods, 'gemini-flash-lite'));
            } else {
                $this->convert($imagePath, $mime);

                $imageResource = Storage::disk('local')->get($relativePath);

                throw_if($imageResource === null, new RuntimeException('Image file not found'));

                $text = $this->googleVisionService->detectText($imageResource, $mime);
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

    public function getMimeType($relativePath): string
    {
        // Step 1: Log the input relative path
        Log::debug("Starting MIME type detection for relative path: {$relativePath}");

        // Step 2: Resolve and log the full file path
        $fullPath = Storage::disk('local')->path($relativePath);
        Log::debug("Resolved full path: {$fullPath}");

        // Step 3: Check if the file exists and log the result
        $fileExists = file_exists($fullPath);
        Log::debug("File exists at '{$fullPath}': " . ($fileExists ? 'yes' : 'no'));

        if (! $fileExists) {
            Log::error("File not found at: {$fullPath}");
            throw new RuntimeException("Cannot detect MIME type: File does not exist at {$fullPath}");
        }

        // Step 4: Check file readability and permissions
        $isReadable = is_readable($fullPath);
        Log::debug("File is readable: " . ($isReadable ? 'yes' : 'no'));
        if (! $isReadable) {
            $permissions = fileperms($fullPath);
            Log::warning("File permissions: " . sprintf('%o', $permissions) . " (octal)");
            Log::error("File at '{$fullPath}' is not readable by PHP process");
        }

        // Step 5: Attempt MIME detection with Storage::mimeType()
        $mimeFromStorage = Storage::disk('local')->mimeType($relativePath);
        Log::debug("Result from Storage::mimeType(): " . ($mimeFromStorage ?: 'false'));

        // Step 6: Fallback to mime_content_type() for comparison
        $mimeFromNative = mime_content_type($fullPath);
        Log::debug("Result from mime_content_type(): " . ($mimeFromNative ?: 'false'));

        // Step 7: Check Fileinfo extension availability
        $fileinfoEnabled = extension_loaded('fileinfo');
        Log::debug("Fileinfo extension loaded: " . ($fileinfoEnabled ? 'yes' : 'no'));

        if (! $fileinfoEnabled) {
            Log::error("Fileinfo extension is not loaded; MIME detection may fail");
        }

        // Step 8: Decide on the final MIME type
        if ($mimeFromStorage === false && $mimeFromNative === false) {
            Log::error("Both Storage::mimeType() and mime_content_type() failed for '{$fullPath}'");
            return 'application/octet-stream'; // Fallback MIME type
        }

        $finalMime = $mimeFromStorage ?: $mimeFromNative;
        Log::info("Final MIME type for '{$relativePath}': {$finalMime}");

        return $finalMime;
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

    private function convert(string $imagePath, string $mime): void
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
                    throw new RuntimeException('Failed to convert SVG to JPEG : '.$e->getMessage(), $e->getCode(), $e);
                }
            } elseif (! in_array($mime, $this->getAcceptableMimes())) {
                throw new RuntimeException("Unsupported image format : $mime");
            }
        } catch (Exception $e) {
            throw new RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }
}
