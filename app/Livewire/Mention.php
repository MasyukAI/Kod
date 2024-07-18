<?php

namespace App\Livewire;

use Livewire\Component;

class Mention extends Component
{
    public string $inputKod;

    public function mount($inputKod = ''): void
    {
        $this->inputKod = $inputKod;
    }

    public function render()
    {
        return view('livewire.mention');
    }
}
