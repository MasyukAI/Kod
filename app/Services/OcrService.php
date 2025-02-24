<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Storage;
use Imagick;
use ImagickPixel;
use Maestroerror\HeicToJpg;
use RuntimeException;
use Spatie\PdfToText\Pdf;

final class OcrService
{
    private OcrLoggerService $logger;

    private GoogleVisionService $googleVisionService;

    private TesseractService $tesseractService;

    public function __construct(OcrLoggerService $logger, GoogleVisionService $googleVisionService, TesseractService $tesseractService)
    {
        $this->logger = $logger;
        $this->googleVisionService = $googleVisionService;
        $this->tesseractService = $tesseractService;
    }

    public function processImage($imagePath, $mime, string $service = 'fallback')
    {
        $relativePath = str_replace(Storage::disk('local')->path(''), '', $imagePath);
        $imageResource = Storage::disk('local')->get($relativePath);

        if ($imageResource === null) {
            $error = "Image file not found: {$relativePath}";
            $this->logger->logOcrError($error);
            throw new RuntimeException($error);
        }

        $this->logger->logOcrStart($relativePath, $service);

        try {
            $result = null;

            // If it's PDF, use spatie/pdf-to-text, no fallback to tesseract
            if ($mime === 'application/pdf') {
                $this->logger->logProcessingState('pdf_detected_using_pdf_to_text');
                $result = Pdf::getText($imagePath);
                $this->logger->logDetectedText('pdf-to-text', $relativePath, $result); // Log pdf-to-text result
                $kods = $this->extractKodsFromText($result);
            } else {
                // Try Tesseract first for non-PDF files
                $result = $this->processWithTesseract($mime, $imageResource);
                $this->logger->logDetectedText('tesseract', $relativePath, $result); // Log tesseract result

                $kods = $this->extractKodsFromText($result);

                // Fallback to Google Vision if still no KODs are detected (after all methods)
                if (empty($kods)) {
                    $this->logger->logProcessingState('fallback_to_google');
                    $result = $this->googleVisionService->detectText($imageResource, $mime);
                    $kods = $this->extractKodsFromText($result); // Extract KODs again from Google result
                }
            }

            if (empty($result) && empty($kods)) {
                $this->logger->logProcessingState('no_text_detected');
                $this->logger->logOcrComplete($relativePath, null, $service);

                return [
                    'success' => false,
                    'error' => 'No Kod Detected',
                    'detectedText' => '',
                    'detectedKods' => [],
                ];
            }

            $this->logger->logOcrComplete($relativePath, $result, $service);

            return [
                'success' => true,
                'detectedText' => $result,
                'detectedKods' => $kods,
            ];
        } catch (Exception $e) {
            $this->logger->logOcrError($e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], $service);
            $this->logger->logProcessingState('error', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        } finally {
        }
    }

    public function extractKodsFromText(?string $texts): array
    {
        if (empty($texts)) {
            $this->logger->logKodExtractionFailure($texts ?? '');

            return [];
        }

        $results = [];

        // This pattern captures any text inside angle brackets
        $pattern = '/<([a-zA-Z0-9~._@\/\h-]+)>/';

        if (preg_match_all($pattern, $texts, $matches)) {
            foreach ($matches[1] as $innerText) {
                // Remove all whitespace from the captured text
                $innerNoSpace = preg_replace('/\s+/', '', $innerText);

                // Validate that the stripped text contains only allowed characters
                if (preg_match('/^[a-zA-Z0-9~._@\/-]+$/', $innerNoSpace)) {
                    $results[] = $innerNoSpace;
                }
            }
        }

        if (empty($results)) {
            $this->logger->logKodExtractionFailure($texts);
        } else {
            $this->logger->logKodExtraction($results);
        }

        return $results;
    }

    public function getAcceptableMimes(): array
    {
        return [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
            'image/tiff',
            'image/tif',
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
            'image/x-fuji-raf',    // Fujifilm RAW
            'image/x-panasonic-rw2', // Panasonic RAW
            'image/x-adobe-dng',   // Adobe RAW
            'application/pdf',
        ];
    }

    public function getMimeType($imagePath): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $imagePath);
        finfo_close($finfo);

        return $mimeType;
    }

    public function convert($imagePath, $mime)
    {
        try {
            $this->logger->logConversionStart($imagePath, $mime);

            // If the image is HEIC or SVG, convert it to JPEG
            if (mb_stripos($mime, 'heic') !== false) {
                try {
                    $jpgPath = $imagePath.'.jpg';

                    if (PHP_OS_FAMILY === 'Darwin') {
                        HeicToJpg::convertOnMac($imagePath)->saveAs($jpgPath);
                    } else {
                        HeicToJpg::convert($imagePath)->saveAs($jpgPath);
                    }

                    $this->logger->logConversionComplete($jpgPath);

                    return [
                        'success' => true,
                        'path' => $jpgPath,
                    ];
                } catch (Exception $e) {
                    $error = 'Failed to convert HEIC to JPEG: '.$e->getMessage();
                    $this->logger->logConversionError($error, [
                        'exception' => get_class($e),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                    ]);

                    return [
                        'success' => false,
                        'error' => $error,
                    ];
                }
            } elseif (mb_stripos($mime, 'svg') !== false) {
                try {
                    $jpgPath = $imagePath.'.jpg';

                    // Create Imagick instance
                    $image = new Imagick();
                    $image->readImage($imagePath);

                    // Set background to white for transparency
                    $image->setBackgroundColor(new ImagickPixel('white'));
                    $image->setImageFormat('jpg');

                    // Write the converted image
                    $image->writeImage($jpgPath);
                    $image->clear();

                    $this->logger->logConversionComplete($jpgPath);

                    return [
                        'success' => true,
                        'path' => $jpgPath,
                    ];
                } catch (Exception $e) {
                    $error = 'Failed to convert SVG to JPEG: '.$e->getMessage();
                    $this->logger->logConversionError($error, [
                        'exception' => get_class($e),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                    ]);

                    return [
                        'success' => false,
                        'error' => $error,
                    ];
                }
            } elseif (! in_array($mime, $this->getAcceptableMimes())) {
                // If not HEIC and not in the list of acceptable formats, throw an error
                $errorMessage = "Unsupported image format: {$mime}";
                $this->logger->logConversionError($errorMessage);

                return [
                    'success' => false,
                    'error' => $errorMessage,
                ];
            }

            return [
                'success' => true,
                'path' => $imagePath,
            ];
        } catch (Exception $e) {
            $this->logger->logConversionError($e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    private function processWithTesseract(string $mime, string $imageResource): ?string
    {
        // Create a temporary file for Tesseract
        $tempImagePath = tempnam(sys_get_temp_dir(), 'tesseract_image');
        file_put_contents($tempImagePath, $imageResource);

        try {
            return $this->tesseractService->detectText($imageResource, $mime);
        } finally {
            @unlink($tempImagePath); // Ensure temporary file is always deleted
        }
    }

    private function uploadPdfToGcs(string $relativePath, string $imageResource): string
    {
        $bucketName = config('services.google.cloud.storage_bucket'); // Get bucket name from config
        if (! $bucketName) {
            throw new RuntimeException('Google Cloud Storage bucket name is not configured.');
        }

        $objectName = 'ocr-pdfs/'.$relativePath; // Define object path in bucket

        // Use Laravel's Storage facade with the 'gcs' disk - Implemented GCS Upload using Flysystem
        Storage::disk('gcs')->put($objectName, $imageResource);

        // Get the GCS path (URI) of the uploaded file - Construct GCS URI manually
        $gcsUri = sprintf('gs://%s/%s', $bucketName, $objectName);

        return $gcsUri; // Return GCS URI
    }
}
