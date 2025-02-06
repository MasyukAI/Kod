<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use App\Services\GoogleVisionService;
use Exception;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

final class DetectFromUpload extends Component
{
    use WithFileUploads;

    #[Validate('required|max:10240')] // max 10MB
    public $image = null;  // Bound to file input

    public $detectedKods = [];

    public $processingStep;

    public $detectedText;

    protected ?GoogleVisionService $visionService = null;

    // Automatically upload/scan when $image is updated
    public function updatedImage()
    {
        if ($this->image) {
            $this->upload();
        }
    }

    public function upload()
    {
        $this->validate();

        try {
            $this->processing = true;
            $this->processingStep = 'Uploading image...';

            // Store the uploaded file
            $path = $this->image->store('temp');

            // Process the image using the parent's method
            $this->processImage(Storage::path($path));

        } finally {
            // Clean up temporary file
            if (isset($path)) {
                Storage::delete($path);
            }
            $this->image = null;
        }
    }

    protected function processImage($imagePath)
    {
        $this->visionService = new GoogleVisionService();
        $this->processing = true;
        $this->reset(['detectedText', 'detectedKods']);

        try {
            $this->processingStep = 'Analyzing image with Google Vision API...';

            $result = $this->visionService->detectKods($imagePath);

            $this->detectedKods = $result;

            if (count($this->detectedKods) === 1) {
                redirect()->to(config('app.url').'/'.$this->detectedKods[0]);

                return;
            }

            if (! empty($this->detectedKods)) {
                foreach ($this->detectedKods as $kod) {
                    $this->handleKodDetected($kod);
                }
                // Close modal after successful detection
                $this->dispatch('close-modal', ['id' => 'kod-ocr-modal']);
            } else {
                $this->addError('processing', 'No kods detected in image.');
            }
        } catch (Exception $e) {
            $this->addError('processing', 'Failed to process image: '.$e->getMessage());
            logger()->error('Vision API Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        } finally {
            $this->processing = false;
            $this->processingStep = '';
        }
    }
}
