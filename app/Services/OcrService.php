<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use RuntimeException;
use Imagick;
use ImagickPixel;
use Maestroerror\HeicToJpg;
use Illuminate\Support\Facades\Storage;

class OcrService
{
    protected OcrLoggerService $logger;
    protected GoogleVisionService $visionService;

    public function __construct(OcrLoggerService $logger, GoogleVisionService $visionService)
    {
        $this->logger = $logger;
        $this->visionService = $visionService;
    }

    public function processImage($imagePath, $mime)
    {
        try {
            $relativePath = str_replace(Storage::disk('local')->path(''), '', $imagePath);
            
            $result = $this->visionService->detectText($relativePath, $mime);
            
            if (empty($result)) {
                $this->logger->logProcessingState('no_text_detected');
                return [
                    'success' => false,
                    'error' => 'No text detected in image.',
                    'detectedText' => '',
                    'detectedKods' => []
                ];
            }

            $kods = $this->extractKodsFromText($result);

            return [
                'success' => true,
                'detectedText' => $result,
                'detectedKods' => $kods
            ];
        } catch (Exception $e) {
            $this->logger->logProcessingState('error', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return [
                'success' => false,
                'error' => 'Failed to process image: '.$e->getMessage(),
                'detectedText' => '',
                'detectedKods' => []
            ];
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
        $pattern = '/<([^>]*)>/';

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
                        'path' => $jpgPath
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
                        'error' => $error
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
                        'path' => $jpgPath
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
                        'error' => $error
                    ];
                }
            } elseif (! in_array($mime, $this->getAcceptableMimes())) {
                // If not HEIC and not in the list of acceptable formats, throw an error
                $errorMessage = "Unsupported image format: {$mime}";
                $this->logger->logConversionError($errorMessage);
                return [
                    'success' => false,
                    'error' => $errorMessage
                ];
            }

            return [
                'success' => true,
                'path' => $imagePath
            ];
        } catch (Exception $e) {
            $this->logger->logConversionError($e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}