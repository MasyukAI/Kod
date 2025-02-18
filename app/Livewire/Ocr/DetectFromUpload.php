<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use App\Services\OcrService;
use Exception;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use RuntimeException;

final class DetectFromUpload extends Component
{
    use WithFileUploads;

    #[Validate('required|max:10240')] // max 10MB
    public $image = null;  // Bound to file input

    public bool $processing = false;

    public $detectedText;

    public array $detectedKods = [];

    public string $imagePath = '';

    public string $mime = '';

    private OcrService $ocrService;

    public function boot(OcrService $ocrService): void
    {
        $this->ocrService = $ocrService;
    }

    public function startProcessing(): void
    {
        $this->validate();
        $this->process();
    }

    public function process(): void
    {
        $this->processing = true;

        try {
            // Store the uploaded file and get its relative path
            $relativePath = $this->image->store('temp');
            $this->imagePath = Storage::disk('local')->path($relativePath);

            // Get MIME type
            $this->mime = $this->ocrService->getMimeType($this->imagePath);

            // Convert image if needed
            $conversionResult = $this->ocrService->convert($this->imagePath, $this->mime);
            if (! $conversionResult['success']) {
                throw new RuntimeException($conversionResult['error']);
            }
            $this->imagePath = $conversionResult['path'];

            // Process the image
            $result = $this->ocrService->processImage($this->imagePath, $this->mime);

            if (! $result['success']) {
                throw new RuntimeException($result['error']);
            }

            $this->detectedText = $result['detectedText'];
            $this->detectedKods = $result['detectedKods'];

            // Handle detected kods
            if (count($this->detectedKods) == 1) {
                redirect()->to(config('app.url').'/'.$this->detectedKods[0]);
                return;
//                foreach ($this->detectedKods as $kod) {
//                    $this->dispatch('kod-detected', $kod);
//                }
//                $this->dispatch('close-modal', ['id' => 'kod-ocr-modal']);
            }

        } catch (Exception $e) {
            $this->addError('processing', $e->getMessage());
            $this->processing = false;
        } finally {
            if (isset($relativePath)) {
                $this->cleanup($relativePath);
            }
        }
    }

    public function cleanup($relativePath)
    {
        if (isset($relativePath) && Storage::disk('local')->exists($relativePath)) {
            Storage::disk('local')->delete($relativePath);
        }

        $this->image = null;
        $this->processing = false;
    }

    public function render()
    {
        return view('livewire.ocr.detect-from-upload');
    }
}
