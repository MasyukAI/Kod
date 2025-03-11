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

            $response = Gemini::generativeModel('models/gemini-2.0-flash-lite')
                ->generateContent([
                    'Extract and identify words enclosed within angle brackets (<>), but the brackets may be misaligned, or not perfectly formed. Ignore the brackets and focus on the words themselves. Return each of the word in angle brackets.',
                    new Blob(
                        mimeType: MimeType::IMAGE_PNG,
                        data: base64_encode($imageResource)
                    ),
                ]);

            $response->text();

//            if (! $response->promp()) {
//                $error = $response->error() ?? 'Unknown error';
//                Log::error('GeminiVisionService.php: Generation failed', ['error' => $error]);
//                throw new RuntimeException('Text Detection Failed: '.$error);
//            }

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
            'image/gif',
            'image/bmp',
            'image/x-ms-bmp',
            'image/svg+xml',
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
