<?php

namespace App\Livewire;

use Livewire\Component;

class Search extends Component
{
    public function mount()
    {
        //        $this->inputKod = $inputKod;
    }

    public function render()
    {
        return view('livewire.search');
    }
}
