<?php

namespace App\Livewire\Ocr;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;

class DetectFromUrl extends Component
{
    public $imageUrl = '';

    public $processing;

    public $detectedText;

    protected $rules = [
        'imageUrl' => ['required', 'url']
    ];

    protected $messages = [
        'imageUrl.required' => 'Please enter an image URL.',
        'imageUrl.url' => 'Please enter a valid URL.'
    ];

    public function mount()
    {
        // Ensure temp directory exists
        if (!Storage::exists('temp')) {
            Storage::makeDirectory('temp');
        }
    }

    public function processUrl()
    {
        $this->validate();

        try {
            $this->dispatch('set-processing', true)->to(DetectFromUrl::class);
            $this->processing = true;
            $this->processingStep = 'Downloading image...';

            $response = Http::get($this->imageUrl);

            if ($response->successful()) {
                $contentType = $response->header('Content-Type');

                if (str_starts_with($contentType, 'image/')) {
                    // Generate unique filename
                    $filename = 'url_' . Str::uuid() . '.jpg';
                    $path = Storage::path('temp/' . $filename);

                    // Save downloaded image
                    file_put_contents($path, $response->body());

                    // Process the image using the parent's method
                    $this->processImage($path);
                } else {
                    $this->addError('imageUrl', 'The URL must point to an image file.');
                }
            } else {
                $this->addError('imageUrl', 'Could not download the image from the URL.');
            }
        } catch (\Exception $e) {
            $this->addError('imageUrl', 'Failed to process the image URL: ' . $e->getMessage());
            logger()->error('URL Processing Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'url' => $this->imageUrl
            ]);
        } finally {
            // Cleanup
            if (isset($path) && file_exists($path)) {
                unlink($path);
            }
            $this->dispatch('set-processing', false)->to(DetectFromUrl::class);
            $this->processing = false;
            $this->imageUrl = '';
        }
    }

//    public function render()
//    {
//        return view('livewire.ocr.detect-from-url');
//    }
}
