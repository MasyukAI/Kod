<?php

declare(strict_types=1);

namespace App\Livewire;

use Livewire\Component;

class Ocr extends Component
{
    protected $listeners = ['kod-detected' => 'handleKodDetected'];

    public function handleKodDetected($kod)
    {
        // Maintain existing event bubbling behavior
        $this->dispatch('kod-detected', $kod);
    }

    public function render()
    {
        return view('livewire.ocr');
    }
}
