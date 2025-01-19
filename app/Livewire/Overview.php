<?php

namespace App\Livewire;

use Livewire\Component;

class Overview extends Component
{
    public \App\Models\Kod $record;

    public function render()
    {
        return view('livewire.overview');
    }
}
