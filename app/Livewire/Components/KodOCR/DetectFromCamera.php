<?php

namespace App\Livewire\Components\KodOCR;

use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DetectFromCamera extends Component
{
    public $processing = false;

    public function mount()
    {
        // Create temp directory if it doesn't exist
        if (!Storage::disk('public')->exists('captures')) {
            Storage::disk('public')->makeDirectory('captures');
        }
    }

    public function handleCapturedImage($base64Image)
    {
        try {
            // Strip out data URL header
            $base64Image = preg_replace('#^data:image/\w+;base64,#i', '', $base64Image);
            
            // Decode base64 image
            $imageData = base64_decode($base64Image);
            
            // Generate unique filename
            $filename = 'capture_' . Str::uuid() . '.jpg';
            
            // Store in captures directory
            Storage::disk('public')->put('captures/' . $filename, $imageData);
            
            // For demo, simulate processing
            $this->processing = true;
            
            // Dispatch processing event to show loading state
            $this->dispatch('image-processing');
            
            // Wait 1 second to simulate processing
            sleep(1);
            
            // Randomly decide if we found a kod
            if (rand(0, 1)) {
                $this->dispatch('kod-detected', 'DEMO' . rand(100, 999));
            } else {
                $this->addError('processing', 'No kod detected in image.');
            }

            // Close camera modal
            $this->dispatch('close-modal', id: 'camera-modal');
            
            // Cleanup temp file after processing
            Storage::disk('public')->delete('captures/' . $filename);
            
        } catch (\Exception $e) {
            $this->addError('capture', 'Failed to save captured image.');
        } finally {
            $this->processing = false;
        }
    }

    public function render()
    {
        return view('livewire.components.kod-ocr.detect-from-camera');
    }
}