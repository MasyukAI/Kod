<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Imagick;
use ImagickPixel;
use Maestroerror\HeicToJpg;
use RuntimeException;
use App\Services\GeminiVisionService;
use Spatie\PdfToText\Pdf;

final class OcrService
{
    private OcrLoggerService $logger;

    private GeminiVisionService $geminiService;

    public function __construct(
        OcrLoggerService $logger,
        GeminiVisionService $geminiService
    ) {
        $this->logger = $logger;
        $this->geminiService = $geminiService;
    }

    public function processImage($relativePath): array
    {
        $imagePath = Storage::disk('local')->path($relativePath);

        // Get MIME type
        $mime = $this->getMimeType($relativePath);

        Log::debug('OcrService.php: processImage method called', ['relativePath' => $relativePath, 'mime' => $mime]);

        try {
            // If it's PDF, use spatie/pdf-to-text, no fallback to tesseract
            if ($mime === 'application/pdf') {
                Log::debug('OcrService.php: Processing as PDF using pdf-to-text', ['mime' => $mime]);
                $text = Pdf::getText($imagePath);
                $kods = $this->extractKodsFromText($text);
                $this->logger->logOcrProcess($mime, $text, $kods, 'pdf-to-text');
                Log::debug('OcrService.php: pdf-to-text result', ['text' => $text, 'kods' => $kods]);
            } else {
                // Convert image if needed
                Log::debug('OcrService.php: Converting image if needed', ['mime' => $mime, 'imagePath' => $imagePath]);
//                $this->convert($imagePath, $mime);

                $imageResource = Storage::disk('local')->get($relativePath);

                if ($imageResource === null) {
                    throw new RuntimeException('Image file not found');
                }

                // Log::debug('OcrService.php: Trying Tesseract OCR', ['mime' => $mime, 'imagePath' => $imagePath]);
                // $text = $this->tesseractService->detectText($imagePath, $mime);
                // $kods = $this->extractKodsFromText($text);
                // $this->logger->logOcrProcess($mime, $text, $kods, 'tesseract');
                // Log::debug('OcrService.php: Tesseract OCR result', ['text' => $text, 'kods' => $kods]);

                // Use Gemini Vision for text detection
                if ($mime !== 'image/tiff' && $mime !== 'image/x-tiff') {
                    Log::debug('OcrService.php: Using Gemini Vision for text detection', ['mime' => $mime]);
                    $text = $this->geminiService->detectText($imageResource, $mime);
                    $kods = $this->extractKodsFromText($text);
                    $this->logger->logOcrProcess($mime, $text, $kods, 'gemini-vision');
                    Log::debug('OcrService.php: Gemini Vision result', ['text' => $text, 'kods' => $kods]);
                }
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
            Log::error('OcrService.php: Exception in processImage', ['exception' => $e->getMessage(), 'mime' => $mime]);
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

                $results[] = $innerNoSpace;
            }
        }

        return $results;
    }

    private function convert($imagePath, $mime)
    {
        Log::debug('OcrService.php: convert method called', ['imagePath' => $imagePath, 'mime' => $mime]);
        try {
            // If the image is HEIC or SVG, convert it to JPEG
            if ($mime === 'image/heic' || $mime === 'image/heif') {
                Log::debug('OcrService.php: Converting HEIC/HEIF to JPEG', ['imagePath' => $imagePath]);
                try {
                    if (PHP_OS_FAMILY === 'Darwin') {
                        HeicToJpg::convertOnMac($imagePath)->saveAs($imagePath);
                    } else {
                        HeicToJpg::convert($imagePath)->saveAs($imagePath);
                    }
                } catch (Exception $e) {
                    Log::error('OcrService.php: Exception converting HEIC/HEIF to JPEG', ['exception' => $e->getMessage(), 'imagePath' => $imagePath]);
                    throw new RuntimeException('Failed to convert HEIC/HEIF to JPEG : '.$e->getMessage());
                }
            } elseif ($mime === 'image/svg+xml') {
                Log::debug('OcrService.php: Converting SVG to JPEG', ['imagePath' => $imagePath]);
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
                    Log::error('OcrService.php: Exception converting SVG to JPEG', ['exception' => $e->getMessage(), 'imagePath' => $imagePath]);
                    throw new RuntimeException('Failed to convert SVG to JPEG : '.$e->getMessage());
                }
            } elseif (! in_array($mime, $this->getAcceptableMimes())) {
                throw new RuntimeException("Unsupported image format : {$mime}");
            }
        } catch (Exception $e) {
            Log::error('OcrService.php: Exception in convert', ['exception' => $e->getMessage(), 'imagePath' => $imagePath, 'mime' => $mime]);
            throw new RuntimeException($e->getMessage());
        }
    }
}
