<?php

namespace App\Livewire\Ocr;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;

class DetectFromCamera extends Component
{
    public $processing;

    public $detectedText;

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
            $path = Storage::path('temp/' . $filename);

            // Save image to temporary file
            file_put_contents($path, $imageData);

            // Process the image using the parent's method
            $this->processImage($path);

            // Close camera modal after processing
            $this->dispatch('close-modal', id: 'camera-modal');

        } catch (\Exception $e) {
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
        }
    }

//    public function render()
//    {
//        return view('livewire.ocr.detect-from-camera');
//    }
}
