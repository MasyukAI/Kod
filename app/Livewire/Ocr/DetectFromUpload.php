<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use App\Services\OcrService;
use Exception;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

final class DetectFromUpload extends Component
{
    use WithFileUploads;

    #[Validate('required|max:20480')] // max 20MB
    public ?TemporaryUploadedFile $image = null;  // Bound to file input

    public bool $processing = false;

    public ?string $detectedText = null;

    public array $detectedKods = [];

    private string $imagePath = '';

    private OcrService $ocrService;

    #[On('resetOcr')]
    public function resetOcr(): void
    {
        $this->resetValidation();
        $this->processing = false;
        $this->detectedText = null;
        $this->detectedKods = [];
        $this->image = null;
    }

    public function boot(OcrService $ocrService): void
    {
        $this->ocrService = $ocrService;
    }

    public function startProcessing(): void
    {
        $this->validate();
        $this->process();
    }

    private function process(): void
    {
        $this->processing = true;

        try {
            // Store the uploaded file and get its relative path
            $relativePath = $this->image->store('temp');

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

        $this->image = null;
    }
}
