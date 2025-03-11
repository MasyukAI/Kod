<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Gemini\Client;
use Gemini\Data\Blob;
use Gemini\Enums\MimeType;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Support\Facades\Log;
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
        Log::debug('GeminiVisionService.php: detectText method called', [
            'mime' => $mime,
        ]);

        if (! in_array($mime, $this->getAcceptableMimes(), true)) {
            Log::debug('GeminiVisionService.php: Unsupported MIME type', ['mime' => $mime]);

            return null;
        }

        try {
            Log::debug('GeminiVisionService.php: Initializing Gemini Vision model');

            // Convert string MIME type to MimeType enum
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
//                    'Please identify and extract all text enclosed within any shape that resembles angle brackets (< >), even if the brackets are incomplete, misaligned, a bit far from the text or of a different size from the enclosed text. Once you identity an opening bracket, try hard to identify its closing bracket.',
//                    'OCR the image correctly by first identifying the type whether its printed or handwritten. Than, look from an eagle view from angle brackets. Make sure you detect all angle brackets in the return text.',
                    'Return all text enclosed within angle brackets (< >) in the image.',
                    new Blob(
                        mimeType: $mimeType,
                        data: base64_encode($imageResource)
                    ),
                ]);

            $text = mb_trim($response->text());

            if (empty($text)) {
                Log::debug('GeminiVisionService.php: No text found');

                return null;
            }

            Log::debug('GeminiVisionService.php: Text extraction completed', [
                'text_length' => mb_strlen($text),
            ]);

            return $text;

        } catch (Exception $e) {
            Log::error('GeminiVisionService.php: Exception in detectText', [
                'exception' => $e->getMessage(),
                'mime' => $mime,
            ]);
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

    /**
     * Reset the service state for Octane worker reuse
     */
    public function reset(): void
    {
        Log::debug('GeminiVisionService.php: Resetting service state');
        $this->client = null;
    }

    private function getClient(): Client
    {
        if ($this->client === null) {
            Log::debug('GeminiVisionService.php: Creating new Gemini client');
            $this->client = Client::create(
                apiKey: config('services.google.cloud.gemini.api_key')
            );
        }

        return $this->client;
    }
}
