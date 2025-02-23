<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use RuntimeException;

final class GoogleVisionService
{
    private ImageAnnotatorClient $client;

    public function __construct()
    {
        $this->client = new ImageAnnotatorClient([
            'credentials' => config('services.google.cloud.credentials_path'),
        ]);
    }

    /**
     * Detect text in an image by resource.
     */
    public function detectText(string $imageResource, string $mime): ?string
    {
        try {
            // Determine the feature type based on MIME type
            $documentMimeTypes = [
                'application/pdf' => true,
            ];

            $featureType = isset($documentMimeTypes[$mime]) ? Type::DOCUMENT_TEXT_DETECTION : Type::TEXT_DETECTION;

            // Request text detection (OCR)
            $response = $this->client->annotateImage(
                $imageResource,
                [$featureType]
            );

            // Check for top-level errors in the response
            if ($response->hasError()) {
                $message = $response->getError()->getMessage() ?? 'Unknown error';
                $error = 'Detecting texts failed : '.$message;
                throw new RuntimeException($error);
            }

            // Retrieve text annotations from the response
            $texts = $response->getTextAnnotations();

            $fullText = isset($texts[0]) ? $texts[0]->getDescription() : '';

            return empty($fullText) ? null : $fullText;
        } catch (Exception $e) {
            throw $e; // Rethrow or handle as needed
        } finally {
            $this->client->close();
        }
    }
}
