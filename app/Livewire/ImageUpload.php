<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUpload extends Component
{
    use WithFileUploads;

    public $image = null;
    public $imageUrl = '';
    public $processing = false;

    public function mount()
    {
        // Create temp directory if it doesn't exist
        // Images will be stored in storage/app/public/captures/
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
            
            // Store in captures directory (storage/app/public/captures/)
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

    public function uploadFromUrl()
    {
        $this->validate([
            'imageUrl' => ['required', 'url']
        ]);

        try {
            $response = Http::get($this->imageUrl);

            if ($response->successful()) {
                $contentType = $response->header('Content-Type');

                if (str_starts_with($contentType, 'image/')) {
                    // Generate unique filename
                    $filename = 'url_' . Str::uuid() . '.jpg';
                    
                    // Store in captures directory
                    Storage::disk('public')->put('captures/' . $filename, $response->body());
                    
                    // Simulate processing
                    $this->processing = true;
                    sleep(1);
                    
                    // Cleanup
                    Storage::disk('public')->delete('captures/' . $filename);
                    
                    // For demo, randomly show success
                    if (rand(0, 1)) {
                        $this->dispatch('kod-detected', 'DEMO' . rand(100, 999));
                    } else {
                        $this->addError('processing', 'No kod detected in image.');
                    }
                } else {
                    $this->addError('imageUrl', 'The URL must point to an image file.');
                }
            } else {
                $this->addError('imageUrl', 'Could not download the image from the URL.');
            }
        } catch (\Exception $e) {
            $this->addError('imageUrl', 'An error occurred while processing the image URL.');
        } finally {
            $this->processing = false;
            $this->imageUrl = '';
        }
    }

    public function render()
    {
        return view('livewire.image-upload');
    }
}