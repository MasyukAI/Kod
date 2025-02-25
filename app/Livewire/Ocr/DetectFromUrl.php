<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use App\Services\OcrService;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use RuntimeException;

final class DetectFromUrl extends Component
{
    #[Validate('required|url')]
    public string $imageUrl = '';

    public bool $processing = false;

    public bool $initialized = false;

    public ?string $detectedText = null;

    public array $detectedKods = [];

    private OcrService $ocrService;

    #[On('resetOcr')]
    public function resetOcr(): void
    {
        Log::debug('DetectFromUrl: Resetting OCR state');
        $this->resetValidation();
        $this->detectedText = null;
        $this->detectedKods = [];
        $this->processing = false;
        $this->initialized = false;
    }

    public function mount(): void
    {
        Log::debug('DetectFromUrl: Component mounted');
    }

    public function boot(OcrService $ocrService): void
    {
        $this->ocrService = $ocrService;
    }

    public function processUrl(): void
    {
        Log::debug('DetectFromUrl: Starting URL processing', [
            'url' => $this->imageUrl
        ]);

        $this->validate();
        $this->resetValidation();
        $this->process();
    }

    private function process(): void
    {
        try {
            Log::debug('DetectFromUrl: Fetching image from URL');
            $response = Http::get($this->imageUrl);

            if (! $response->successful()) {
                Log::error('DetectFromUrl: Failed to download image', [
                    'status' => $response->status(),
                    'url' => $this->imageUrl
                ]);
                throw new RuntimeException('Could not download the image from the URL.');
            }

            $contentType = $response->header('Content-Type');
            $mime = mb_strtolower(trim(explode(';', $contentType)[0]));

            Log::debug('DetectFromUrl: Image downloaded', [
                'contentType' => $contentType,
                'mime' => $mime
            ]);

            if (! in_array($mime, $this->getAcceptableMimes(), true)) {
                Log::error('DetectFromUrl: Invalid mime type', ['mime' => $mime]);
                throw new RuntimeException('The URL must point to an image or PDF file');
            }

            // Generate unique filename and save downloaded image
            $filename = 'url_'.Str::uuid();
            $relativePath = 'temp/'.$filename;

            Log::debug('DetectFromUrl: Saving downloaded image', [
                'path' => $relativePath
            ]);

            Storage::put($relativePath, $response->body());

            // Process the image
            Log::debug('DetectFromUrl: Starting OCR processing');
            $result = $this->ocrService->processImage($relativePath);

            $this->detectedText = $result['detectedText'];
            $this->detectedKods = $result['detectedKods'];

            Log::debug('DetectFromUrl: OCR processing complete', [
                'textFound' => !empty($result['detectedText']),
                'kodsFound' => count($result['detectedKods'])
            ]);

            if (count($this->detectedKods) > 0) {
                Log::debug('DetectFromUrl: Dispatching kod-detected event', [
                    'kodCount' => count($this->detectedKods)
                ]);
                $this->dispatch('kod-detected', $this->detectedKods);
            }

        } catch (Exception $e) {
            Log::error('DetectFromUrl: Error during processing', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $this->addError('processing', $e->getMessage());
        } finally {
            if (isset($relativePath)) {
                $this->cleanup($relativePath);
            }
        }
    }

    private function cleanup($relativePath): void
    {
        Log::debug('DetectFromUrl: Cleaning up temporary file', [
            'path' => $relativePath
        ]);

        if (Storage::disk('local')->exists($relativePath)) {
            Storage::disk('local')->delete($relativePath);
        }
    }

    private function getAcceptableMimes(): array
    {
        return [
            'image/jpg',
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
            'image/bmp',
            'image/x-ms-bmp',
            'image/x-icon',
            'image/ico',
            'image/heic',
            'image/heif',
            'image/svg+xml',      // SVG format
            'image/x-canon-cr2',  // Canon RAW
            'image/x-nikon-nef',   // Nikon RAW
            'image/x-sony-arw',    // Sony RAW
            'image/x-fuji-raf',    // Fuji film RAW
            'image/x-panasonic-rw2', // Panasonic RAW
            'image/x-adobe-dng',   // Adobe RAW
            'application/pdf',
        ];
    }
}
