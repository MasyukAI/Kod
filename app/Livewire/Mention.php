<?php

namespace App\Livewire;

use Livewire\Component;

class Mention extends Component
{
    public string $inputCode;

    public function mount($inputCode = ''): void
    {
        $this->inputCode = $inputCode;
    }

    public function render()
    {
        return view('livewire.mention');
    }
}
