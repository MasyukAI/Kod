<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use RuntimeException;

final class GoogleVisionService
{
    private ?ImageAnnotatorClient $client = null;

    private function getClient(): ImageAnnotatorClient
    {
        if ($this->client === null) {
            $this->client = new ImageAnnotatorClient([
                'credentials' => config('services.google.cloud.credentials_path'),
            ]);
        }

        return $this->client;
    }

    /**
     * Detect text in an image by resource.
     */
    public function detectText(string $imageResource, string $mime): ?array
    {
        if (! in_array($mime, $this->getAcceptableMimes(), true)) {
            return [null];
        }

        $detectionTypes = [
            Type::DOCUMENT_TEXT_DETECTION => 'document',
            Type::TEXT_DETECTION => 'text',
        ];

        try {
            foreach ($detectionTypes as $type => $version) {
                $response = $this->getClient()->annotateImage(
                    $imageResource,
                    [$type]
                );

                if ($response->hasError()) {
                    $message = $response->getError()->getMessage() ?? 'Unknown error';
                    throw new RuntimeException('Text Detection Failed : '.$message);
                }

                $texts = $response->getTextAnnotations();
                $fullText = isset($texts[0]) ? $texts[0]->getDescription() : '';

                if (! empty($fullText)) {
                    return [$fullText, $version];
                }
            }

            return [null]; // No text found after trying both detection types

        } catch (Exception $e) {
            throw new RuntimeException($e->getMessage());
        } finally {
            $this->client->close();
            $this->client = null;
        }
    }

    public function getAcceptableMimes(): array
    {
        return [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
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
        if (isset($this->client)) {
            $this->client->close();
            $this->client = null;
        }
    }
}
