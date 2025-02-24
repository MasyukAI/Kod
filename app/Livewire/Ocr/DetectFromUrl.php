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
    public $imageUrl = '';

    public bool $processing = false;

    public $detectedText;

    public array $detectedKods = [];

    public array $multipleDetectedKods = [];

    public string $imagePath = '';

    public string $mime = '';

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

            if (!$response->successful()) {
                throw new RuntimeException('Could not download the image from the URL.');
            }

            $contentType = $response->header('Content-Type');
            if (!str_starts_with($contentType, 'image/')) {
                throw new RuntimeException('The URL must point to an image file.');
            }

            // Generate unique filename and save downloaded image
            $filename = 'url_' . Str::uuid();
            $relativePath = 'temp/' . $filename;
            Storage::put($relativePath, $response->body());
            
            $this->imagePath = Storage::disk('local')->path($relativePath);

            // Get MIME type
            $this->mime = $this->ocrService->getMimeType($this->imagePath);

            // Convert image if needed
            $conversionResult = $this->ocrService->convert($this->imagePath, $this->mime);
            if (!$conversionResult['success']) {
                throw new RuntimeException($conversionResult['error']);
            }

            // If path changed, it means conversion happened
            if ($conversionResult['path'] !== $this->imagePath) {
                $this->imagePath = $conversionResult['path'];
            }

            // Process the image
            $result = $this->ocrService->processImage($this->imagePath, $this->mime);
            
            if (!$result['success']) {
                throw new RuntimeException($result['error']);
            }

            $this->detectedText = $result['detectedText'];
            $this->detectedKods = $result['detectedKods'];

            // Handle detected kods
            if (count($this->detectedKods) > 1) {
                $this->processing = false;
                $this->dispatch('multiple-kods-detected', multipleDetectedKods: $this->detectedKods);
            } elseif (count($this->detectedKods) === 1) {
                $this->dispatch('kod-detected', $this->detectedKods[0]);
            } else {
                $this->processing = false;
            }

        } catch (Exception $e) {
            $this->addError('processing', $e->getMessage());
            $this->processing = false;
        } finally {
            if (isset($relativePath)) {
                $this->cleanup($relativePath);
            }
            $this->imageUrl = '';
        }
    }

    public function cleanup($relativePath): void
    {
        if (isset($relativePath) && Storage::disk('local')->exists($relativePath)) {
            Storage::disk('local')->delete($relativePath);
        }

        if (Storage::disk('local')->exists($this->imagePath)) {
            Storage::disk('local')->delete($this->imagePath);
        }
    }

    public function render()
    {
        return view('livewire.ocr.detect-from-url');
    }
}
