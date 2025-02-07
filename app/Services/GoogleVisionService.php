<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use RuntimeException;

final class GoogleVisionService
{
    public ImageAnnotatorClient $client;

    public ImageManager $imageManager;

    private OcrLoggerService $logger;

    public function __construct(OcrLoggerService $logger)
    {
        $this->client = new ImageAnnotatorClient([
            'credentials' => config('services.google.cloud.credentials_path'),
        ]);
        $this->logger = $logger;
    }

    /**
     * Detect text in an image by relative path.
     */
    public function detectText(string $relativePath, string $mime): ?string
    {
        try {
            $this->logger->logOcrStart($relativePath);

            $imageResource = Storage::disk('local')->get($relativePath);

            if ($imageResource === null) {
                $error = "Image file not found: {$relativePath}";
                $this->logger->logOcrError($error);
                throw new RuntimeException($error);
            }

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
                $error = 'Vision API Error: ' . $message;
                $this->logger->logOcrError($error);
                throw new RuntimeException($error);
            }

            // Retrieve text annotations from the response
            $texts = $response->getTextAnnotations();

            $fullText = isset($texts[0]) ? $texts[0]->getDescription() : '';

            // Only run extractKodsFromText if $fullText is not empty
            if (empty($fullText)) {
                $this->logger->logOcrComplete($relativePath, null);
                return null;
            }

            $this->logger->logOcrComplete($relativePath, $fullText);
            return $fullText;
        } catch (Exception $e) {
            $this->logger->logOcrError($e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            throw $e; // Rethrow or handle as needed
        } finally {
            $this->client->close();
        }
    }
}
