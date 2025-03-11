<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Gemini\Client;
use Gemini\Data\Blob;
use Gemini\Enums\MimeType;
use Gemini\Laravel\Facades\Gemini;
use RuntimeException;

final class GeminiVisionService
{
    private ?Client $client = null;

    /**
     * Detect text in an image using Gemini 2.0 Flash Lite
     *
     * @param  string  $imageResource  Base64 encoded image
     * @param  string  $mime  MIME type of the image
     */
    public function detectText(string $imageResource, string $mime): ?string
    {
        if (! in_array($mime, $this->getAcceptableMimes(), true)) {
            return null;
        }

        try {
            $mimeTypeMap = [
                'image/jpeg' => MimeType::IMAGE_JPEG,
                'image/jpg' => MimeType::IMAGE_JPEG,
                'image/png' => MimeType::IMAGE_PNG,
                'image/webp' => MimeType::IMAGE_WEBP,
                'image/heic' => MimeType::IMAGE_HEIC,
                'image/heif' => MimeType::IMAGE_HEIF,
            ];

            $mimeType = $mimeTypeMap[$mime] ?? MimeType::IMAGE_PNG;

            $response = Gemini::generativeModel('models/gemini-2.0-flash-lite')
                ->generateContent([
                    'Return all text enclosed within angle brackets (< >) in the image as json only',
                    new Blob(
                        mimeType: $mimeType,
                        data: base64_encode($imageResource)
                    ),
                ]);

            $text = mb_trim($response->text());

            if (empty($text)) {
                return null;
            }

            return $text;

        } catch (Exception $e) {
            throw new RuntimeException($e->getMessage());
        }
    }

    public function getAcceptableMimes(): array
    {
        return [
            'image/jpg',
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/heic',
            'image/heif',
        ];
    }
}
