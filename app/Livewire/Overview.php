<?php

declare(strict_types=1);

namespace App\Livewire;

use Livewire\Component;

final class Overview extends Component
{
    public \App\Models\Kod $record;

    public function render()
    {
        return view('livewire.overview');
    }
}
