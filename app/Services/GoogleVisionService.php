<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use RuntimeException;
use Illuminate\Support\Facades\Log;

final class GoogleVisionService
{
    private ?ImageAnnotatorClient $client = null;

    /**
     * Detect text in an image by resource.
     */
    public function detectText(string $imageResource, string $mime, string $type): ?string
    {
        Log::debug('GoogleVisionService.php: detectText method called', [
            'mime' => $mime,
            'type' => $type,
        ]);

        if (! in_array($mime, $this->getAcceptableMimes(), true)) {
            Log::debug('GoogleVisionService.php: Unsupported MIME type', ['mime' => $mime]);
            return null;
        }

        try {
            Log::debug('GoogleVisionService.php: Initializing Vision API client');
            
            $response = $this->getClient()->annotateImage(
                $imageResource,
                [$type === 'document' ? Type::DOCUMENT_TEXT_DETECTION : Type::TEXT_DETECTION]
            );

            Log::debug('GoogleVisionService.php: API request completed', [
                'detection_type' => $type === 'document' ? 'DOCUMENT_TEXT_DETECTION' : 'TEXT_DETECTION'
            ]);

            if ($response->hasError()) {
                $message = $response->getError()->getMessage() ?? 'Unknown error';
                Log::error('GoogleVisionService.php: API returned error', ['error' => $message]);
                throw new RuntimeException('Text Detection Failed : '.$message);
            }

            $texts = $response->getTextAnnotations();
            $fullText = isset($texts[0]) ? $texts[0]->getDescription() : '';

            Log::debug('GoogleVisionService.php: Text extraction completed', [
                'text_found' => !empty($fullText),
                'text_length' => strlen($fullText),
            ]);

            if (! empty($fullText)) {
                return $fullText;
            }

            Log::debug('GoogleVisionService.php: No text found');
            return null; // No text found after trying both detection types

        } catch (Exception $e) {
            Log::error('GoogleVisionService.php: Exception in detectText', [
                'exception' => $e->getMessage(),
                'mime' => $mime,
                'type' => $type
            ]);
            throw new RuntimeException($e->getMessage());
        } finally {
            if (isset($this->client)) {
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
            'image/x-icon',
            'image/ico',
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
        Log::debug('GoogleVisionService.php: Resetting service state');
        if (isset($this->client)) {
            $this->client->close();
            $this->client = null;
        }
    }

    private function getClient(): ImageAnnotatorClient
    {
        if ($this->client === null) {
            Log::debug('GoogleVisionService.php: Creating new Vision API client');
            $this->client = new ImageAnnotatorClient([
                'credentials' => config('services.google.cloud.credentials_path'),
            ]);
        }

        return $this->client;
    }
}
