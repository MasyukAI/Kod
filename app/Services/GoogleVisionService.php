<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GoogleVisionService
{
    public ImageAnnotatorClient $client;

    public function __construct()
    {
        $this->client = new ImageAnnotatorClient([
            'credentials' => config('services.google.cloud.credentials_path'),
        ]);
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

            // Prepare the image resource for annotation
            $imageResource = fopen($imagePath, 'r');

            // Request text detection (OCR)
            // Using annotateImage vs. textDetection provides a bit more flexibility
            // in specifying the features we want.
            $response = $this->client->annotateImage(
                $imageResource,
                [Type::TEXT_DETECTION]
            );

            // Always good to check for top-level errors in the response
            if ($response->hasError()) {
                $message = $response->getError()->getMessage() ?? 'Unknown error';
                throw new RuntimeException('Vision API Error: '.$message);
            }

            // The text annotations from the response
            $texts = $response->getTextAnnotations();
            // The first annotation often contains the "full text"
            $fullText = isset($texts[0]) ? $texts[0]->getDescription() : '';

            // Only run extractKodsFromText if $fullText is not empty
            if (empty($fullText)) {
                return [];
            }

            dd($fullText);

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
     * (Your custom logic for bracketed text or custom patterns)
     */
    public function extractKodsFromText(string $texts): array
    {
        $results = [];
        // This pattern captures any text inside angle brackets.
        $pattern = '/<([^>]*)>/';

        if (preg_match_all($pattern, $texts, $matches)) {
            foreach ($matches[1] as $innerText) {
                // Remove all whitespace from the captured text.
                $innerNoSpace = preg_replace('/\s+/', '', $innerText);

                // Validate that the stripped text contains only allowed characters.
                if (preg_match('/^[a-zA-Z0-9~._@\/-]+$/', $innerNoSpace)) {
                    $results[] = $innerNoSpace;
                }
            }
        }

        return $results;
    }
}
