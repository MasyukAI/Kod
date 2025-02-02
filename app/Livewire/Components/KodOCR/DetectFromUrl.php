<?php

namespace App\Livewire\Components\KodOCR;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DetectFromUrl extends Component
{
    public $imageUrl = '';
    public $processing = false;

    public function mount()
    {
        // Create temp directory if it doesn't exist
        if (!Storage::disk('public')->exists('captures')) {
            Storage::disk('public')->makeDirectory('captures');
        }
    }

    public function processUrl()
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
        return view('livewire.components.kod-ocr.detect-from-url');
    }
}