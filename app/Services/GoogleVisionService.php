<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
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
    }

    /**
     * Detect text in an image by path.
     */
    public function detectText(string $imagePath, string $mime): ?string
    {
        try {
            // Validate that the file exists
            if (! file_exists($imagePath)) {
                throw new RuntimeException("Image file does not exist: {$imagePath}");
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
                return null;
            }

            return $fullText;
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
}
