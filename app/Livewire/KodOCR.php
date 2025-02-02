<?php

namespace App\Livewire;

use Livewire\Component;

class KodOCR extends Component
{
    protected $listeners = ['kod-detected' => 'handleKodDetected'];

    public function handleKodDetected($kod)
    {
        // Here you can handle what happens when a kod is detected
        // For now, we'll just let the event bubble up to any parent components
        $this->dispatch('kod-detected', $kod);
    }

    public function render()
    {
        return view('livewire.kod-ocr');
    }
}