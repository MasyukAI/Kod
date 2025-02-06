<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
use Maestroerror\HeicToJpg;
use RuntimeException;

final class GoogleVisionService
{
    public ImageAnnotatorClient $client;

    public ImageManager $imageManager;

    public function __construct()
    {
        $this->client = new ImageAnnotatorClient([
            'credentials' => config('services.google.cloud.credentials_path'),
        ]);

        // Initialize the Intervention Image manager with the desired driver (e.g., GD)
        $this->imageManager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
    }

    /**
     * Detect text in an image by path.
     */
    public function detectKods(string $imagePath): array
    {
        try {
            // Validate that the file exists
            if (! file_exists($imagePath)) {
                throw new RuntimeException("Image file does not exist: {$imagePath}");
            }

            // Use finfo_open to determine the MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $imagePath);
            finfo_close($finfo);

            // Allowed MIME types for acceptable formats
            $acceptableMimes = [
                'image/jpeg',
                'image/png',  // covers both PNG8 and PNG24
                'image/gif',
                'image/tiff',
                'image/bmp',
                'image/ico',
                'image/pdf',  // or other RAW formats; adjust as needed
            ];

            // If the image is HEIC, convert it to JPEG using Intervention Image
            if (mb_stripos($mime, 'heic') !== false) {
                try {
                    if (PHP_OS_FAMILY === 'Darwin') {
                        HeicToJpg::convertOnMac($imagePath)->saveAs($imagePath.'.jpg');
                    } else {
                        HeicToJpg::convert($imagePath)->saveAs($imagePath.'.jpg');
                    }
                    $imagePath = $imagePath.'.jpg';
                } catch (Exception $e) {
                    throw new RuntimeException('Failed to convert HEIC to JPEG: '.$e->getMessage());
                }
            } elseif (! in_array($mime, $acceptableMimes)) {
                // If not HEIC and not in the list of acceptable formats, throw an error
                throw new RuntimeException("Unsupported image format: {$mime}");
            }

            // Prepare the image resource for annotation
            $imageResource = fopen($imagePath, 'r');

            // Request text detection (OCR)
            $response = $this->client->annotateImage(
                $imageResource,
                [Type::TEXT_DETECTION]
            );

            // Check for top-level errors in the response
            if ($response->hasError()) {
                $message = $response->getError()->getMessage() ?? 'Unknown error';
                throw new RuntimeException('Vision API Error: '.$message);
            }

            // Retrieve text annotations from the response
            $texts = $response->getTextAnnotations();

            $fullText = isset($texts[0]) ? $texts[0]->getDescription() : '';

            // Only run extractKodsFromText if $fullText is not empty
            if (empty($fullText)) {
                return [];
            }

            // Extract KODs from the recognized text
            return $this->extractKodsFromText($fullText);
        } catch (Exception $e) {
            // Log the error
            Log::error('Google Vision API Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e; // Rethrow or handle as needed
        } finally {
            // Ensure we always close the client connection
            $this->client->close();
        }
    }

    /**
     * Extract "kods" from a block of text.
     */
    public function extractKodsFromText(string $texts): array
    {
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

        return $results;
    }
}
