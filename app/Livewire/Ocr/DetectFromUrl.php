<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use App\Services\OcrService;
use Exception;
use Illuminate\Support\Facades\Http;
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

    public ?string $detectedText = null;

    public array $detectedKods = [];

    private OcrService $ocrService;

    #[On('resetOcr')]
    public function resetOcr(): void
    {
        $this->resetExcept('imageUrl');
    }

    public function boot(OcrService $ocrService): void
    {
        $this->ocrService = $ocrService;
    }

    public function processUrl(): void
    {
        $this->validate();
        $this->process();
    }

    private function process(): void
    {
        $this->processing = true;

        try {
            $response = Http::get($this->imageUrl);

            if (! $response->successful()) {
                throw new RuntimeException('Could not download the image from the URL.');
            }

            $contentType = $response->header('Content-Type');
            $mime = mb_strtolower(trim(explode(';', $contentType)[0]));

            if (! in_array($mime, $this->getAcceptableMimes(), true)) {
                dd($mime);
                throw new RuntimeException('The URL must point to an image or PDF file');
            }

            // Generate unique filename and save downloaded image
            $filename = 'url_'.Str::uuid();
            $relativePath = 'temp/'.$filename;
            Storage::put($relativePath, $response->body());

            // Process the image
            $result = $this->ocrService->processImage($relativePath);

            $this->detectedText = $result['detectedText'];
            $this->detectedKods = $result['detectedKods'];

            $this->processing = false;

            if (count($this->detectedKods) > 0) {
                $this->dispatch('kod-detected', $this->detectedKods);
            }

        } catch (Exception $e) {
            $this->addError('processing', $e->getMessage());
            $this->processing = false;
        } finally {
            if (isset($relativePath)) { // Only clean up if the variable was set
                $this->cleanup($relativePath);
            }
        }
    }

    private function cleanup($relativePath): void
    {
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
