<?php

namespace App\Livewire\Ocr;

use Livewire\Component;

class KodSelection extends Component
{
    public array $multipleDetectedKods = [];

    protected $listeners = [
        'multiple-kods-detected' => 'handleMultipleKodsDetected', // New listener
    ];

    public function handleMultipleKodsDetected(array $multipleDetectedKods): void // Handler method
    {
        $this->multipleDetectedKods = $multipleDetectedKods; // Set the public property
        $this->dispatch('open-modal', id:'kod-selection-modal'); // Emit event
    }

    public function render()
    {
        return view('livewire.ocr.kod-selection');
    }
}
