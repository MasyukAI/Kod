<?php

namespace App\Livewire\Components\KodOCR;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DetectFromUpload extends Component
{
    use WithFileUploads;

    public $image = null;
    public $processing = false;
    public $detectedKods = [];

    protected $listeners = ['kod-detected' => 'handleKodDetected'];

    protected $rules = [
        'image' => 'required|image|max:10240', // 10MB max
    ];

    protected $messages = [
        'image.required' => 'Please select an image to upload.',
        'image.image' => 'The file must be an image.',
        'image.max' => 'The image must not be larger than 10MB.',
    ];

    public function updatedImage()
    {
        try {
            $this->validate();
            
            $this->processing = true;
            
            // Store the image temporarily
            $path = $this->image->store('captures', 'public');
            
            // Process the image here...
            // You might want to dispatch an event or call a service to process the image
            
            $this->processing = false;
        } catch (\Exception $e) {
            $this->addError('image', $e->getMessage());
            $this->image = null;
            $this->processing = false;
        }
    }

    public function mount()
    {
        // Create temp directory if it doesn't exist
        if (!Storage::disk('public')->exists('captures')) {
            Storage::disk('public')->makeDirectory('captures');
        }
    }

    public function handleKodDetected($kod)
    {
        $this->detectedKods[] = $kod;
        
        // For now, just dump the detected kod to see it working
        logger()->info('Detected Kod:', ['kod' => $kod]);
        
        // Close the modal
        $this->dispatch('close-modal', id: 'camera-modal');
        
        // Re-dispatch the event to the parent component
        $this->dispatch('kod-detected', $kod);
    }

    public function render()
    {
        return view('livewire.components.kod-ocr.detect-from-upload');
    }

    public function setError($field, $message)
    {
        $this->addError($field, $message);
        $this->processing = false;
        $this->image = null;
    }
}