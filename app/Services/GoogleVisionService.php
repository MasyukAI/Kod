<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Google\ApiCore\ValidationException;
use Google\Cloud\Vision\V1\AnnotateImageRequest;
use Google\Cloud\Vision\V1\BatchAnnotateImagesRequest;
use Google\Cloud\Vision\V1\Client\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\Image;
use Illuminate\Support\Facades\Log;
use RuntimeException;

final class GoogleVisionService
{
    private ?ImageAnnotatorClient $client = null;

    /**
     * Detect text in an image by resource.
     */
    public function detectText(string $imageResource, string $mime): ?string
    {
        if (! in_array($mime, $this->getAcceptableMimes(), true)) {
            return null;
        }

        try {
            // Create image object
            $image = (new Image())
                ->setContent($imageResource);
            
            // Create text detection feature
            $feature = (new Feature())
                ->setType(Type::DOCUMENT_TEXT_DETECTION);
            
            // Create image request
            $request = (new AnnotateImageRequest())
                ->setImage($image)
                ->setFeatures([$feature]);
            
            // Create batch request
            $batchRequest = (new BatchAnnotateImagesRequest())
                ->setRequests([$request]);

            // Send request
            $batchResponse = $this->getClient()->batchAnnotateImages($batchRequest);
            
            // Process response
            $responses = $batchResponse->getResponses();
            if (empty($responses)) {
                return null;
            }
            
            $response = $responses[0];
            if ($response->hasError()) {
                $message = $response->getError()->getMessage();
                Log::error('GoogleVisionService.php: API returned error', ['error' => $message]);
                throw new RuntimeException('Text Detection Failed: ' . $message);
            }

            $texts = $response->getTextAnnotations();
            $fullText = !empty($texts) ? $texts[0]->getDescription() : '';

            if (! empty($fullText)) {
                return $fullText;
            }

            return null; // No text found

        } catch (Exception $e) {
            throw new RuntimeException($e->getMessage(), $e->getCode(), $e);
        } finally {
            if ($this->client instanceof ImageAnnotatorClient) {
                Log::debug('GoogleVisionService.php: Closing Vision API client');
                $this->client->close();
                $this->client = null;
            }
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
            'image/heic',
            'image/heif',
            'image/bmp',
            'image/x-ms-bmp',
            'image/ico',
            'image/tiff',
            'image/svg+xml',      // SVG format
            'image/x-canon-cr2',  // Canon RAW
            'image/x-nikon-nef',   // Nikon RAW
            'image/x-sony-arw',    // Sony RAW
            'image/x-fuji-raf',    // Fuji film RAW
            'image/x-panasonic-rw2', // Panasonic RAW
            'image/x-adobe-dng',   // Adobe RAW
        ];
    }

    /**
     * Reset the service state for Octane worker reuse
     */
    public function reset(): void
    {
        if ($this->client instanceof ImageAnnotatorClient) {
            $this->client->close();
            $this->client = null;
        }
    }

    /**
     * @throws ValidationException
     */
    private function getClient(): ImageAnnotatorClient
    {
        if (! $this->client instanceof ImageAnnotatorClient) {
            $this->client = new ImageAnnotatorClient([
                'credentials' => config('services.google.cloud.credentials_path'),
            ]);
        }

        return $this->client;
    }
}
