<?php

namespace App\Livewire\Ocr;

use App\Services\OcrService;
use Exception;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;

class DetectFromCamera extends Component
{
    private OcrService $ocrService;

    public $processing = false;
    public $processingStep = '';
    public $detectedText;
    public $detectedKods = [];
    public string $mime = 'image/jpeg'; // Camera captures are always JPEG

    public function boot(OcrService $ocrService)
    {
        $this->ocrService = $ocrService;
    }

    public function mount()
    {
        // Ensure temp directory exists
        if (!Storage::disk('public')->exists('captures')) {
            Storage::disk('public')->makeDirectory('captures');
        }
    }

    public function handleCapturedImage($base64Image)
    {
        try {
            $this->processing = true;
            $this->processingStep = 'Processing captured image...';

            // Strip out data URL header and decode base64 image
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));

            // Generate unique filename
            $filename = 'capture_' . Str::uuid() . '.jpg';
            $path = Storage::disk('local')->path('temp/' . $filename);

            // Save image to temporary file
            file_put_contents($path, $imageData);

            // Process the image
            $result = $this->ocrService->processImage($path, $this->mime);
            
            if (!$result['success']) {
                throw new Exception($result['error']);
            }

            $this->detectedText = $result['detectedText'];
            $this->detectedKods = $result['detectedKods'];

            // Handle detected kods
            if (count($this->detectedKods) === 1) {
                $this->dispatch('kod-detected', $this->detectedKods[0]);
                $this->dispatch('close-modal', ['id' => 'camera-modal']);
                return;
            }
            
            if (count($this->detectedKods) > 1) {
                foreach ($this->detectedKods as $kod) {
                    $this->dispatch('kod-detected', $kod);
                }
                $this->dispatch('close-modal', ['id' => 'camera-modal']);
                return;
            }

            $this->addError('processing', 'No kods detected in image.');

        } catch (Exception $e) {
            $this->addError('capture', 'Failed to process captured image: ' . $e->getMessage());
            logger()->error('Camera Capture Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        } finally {
            // Cleanup temp file
            if (isset($path) && file_exists($path)) {
                unlink($path);
            }
            $this->processing = false;
            $this->processingStep = '';
        }
    }

    public function render()
    {
        return view('livewire.ocr.detect-from-camera');
    }
}
