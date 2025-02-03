<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;

class KodOCR extends Component
{
    use WithFileUploads;

    public $image;

    protected $listeners = ['kod-detected' => 'handleKodDetected'];

    public $processing = false; // Track state

    public function handleKodDetected($kod)
    {
        // Here you can handle what happens when a kod is detected
        // For now, we'll just let the event bubble up to any parent components
        $this->dispatch('kod-detected', $kod);
    }

    /**
     * If an OCR or validation error occurs, you call this
     * from JavaScript using $wire.setError('processing', 'message')
     */
    public function setError($field, $message)
    {
        $this->addError($field, $message);
        $this->processing = false;
        $this->image = null;
    }

    public function render()
    {
        return view('livewire.kod-ocr');
    }
}
