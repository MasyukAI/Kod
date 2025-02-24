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
    private OcrLoggerService $logger;

    public function __construct()
    {
        $this->client = new ImageAnnotatorClient([
            'credentials' => config('services.google.cloud.credentials_path'),
        ]);

        $this->logger = new OcrLoggerService();
    }

    /**
     * Detect text in an image by resource.
     */
    public function detectText(string $imageResource, string $mime): ?string
    {
        try {
            // 1. Try DOCUMENT_TEXT_DETECTION (optimized for documents like PDFs)
            $response = $this->client->annotateImage(
                $imageResource,
                [Type::DOCUMENT_TEXT_DETECTION]
            );

            // Check for top-level errors in the response
            if ($response->hasError()) {
                $message = $response->getError()->getMessage() ?? 'Unknown error';
                $error = 'DOCUMENT_TEXT_DETECTION failed: '.$message;
                throw new RuntimeException($error);
            }

            $texts = $response->getTextAnnotations();
            $fullText = isset($texts[0]) ? $texts[0]->getDescription() : '';
            $this->logger->logDetectedText('google-vision-document-text-detection', $imageResource, $fullText); // Log DOCUMENT_TEXT_DETECTION result

            // If no text detected with DOCUMENT_TEXT_DETECTION, fallback to TEXT_DETECTION (general images)
            if (empty($fullText)) {
                $this->logger->logProcessingState('google_vision_fallback_to_text_detection');
                $response = $this->client->annotateImage(
                    $imageResource,
                    [Type::TEXT_DETECTION] // Fallback to TEXT_DETECTION
                );

                // Check for errors in fallback response
                if ($response->hasError()) {
                    $message = $response->getError()->getMessage() ?? 'Unknown error';
                    $error = 'TEXT_DETECTION fallback failed: '.$message;
                    throw new RuntimeException($error);
                }

                $texts = $response->getTextAnnotations();
                $fullText = isset($texts[0]) ? $texts[0]->getDescription() : '';
                $this->logger->logDetectedText('google-vision-text-detection', $imageResource, $fullText); // Log TEXT_DETECTION result
            }

            return empty($fullText) ? null : $fullText;
        } catch (Exception $e) {
            $this->logger->logOcrError($e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 'google-vision');
            throw $e; // Rethrow or handle as needed
        } finally {
            $this->client->close();
        }
    }
}
