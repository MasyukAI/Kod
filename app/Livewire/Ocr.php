<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Services\GoogleVisionService;
use Exception;
use Livewire\Component;
use Livewire\WithFileUploads;

class Ocr extends Component
{
    use WithFileUploads;

    public $image;

    public $processing = false;

    public $processingStep = '';

    public $detectedText = '';

    public $detectedKods = [];

    protected $listeners = ['kod-detected' => 'handleKodDetected'];

    protected GoogleVisionService $visionService;

    public function mount(GoogleVisionService $visionService): void
    {
        $this->visionService = $visionService;
    }

    public function handleKodDetected($kod)
    {
        // Maintain existing event bubbling behavior
        $this->dispatch('kod-detected', $kod);
    }

    public function setError($field, $message)
    {
        $this->addError($field, $message);
        $this->processing = false;
        $this->image = null;
    }

    public function render()
    {
        return view('livewire.ocr');
    }

    protected function processImage($imagePath)
    {
        dd('process');
        $this->processing = true;
        $this->reset(['detectedText', 'detectedKods']);

        try {
            $this->processingStep = 'Analyzing image with Google Vision API...';

            $result = $this->visionService->detectKods($imagePath);

            $this->detectedText = $result['fullText'];
            $this->detectedKods = $result['kods'];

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
