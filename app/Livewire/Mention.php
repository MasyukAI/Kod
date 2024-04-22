<?php

namespace App\Livewire;

use Livewire\Component;

class Mention extends Component
{
    public string $codeString;

    public function mount($codeString = ''): void
    {
        $this->codeString = $codeString;
    }

    public function render()
    {
        return view('livewire.mention');
    }
}
