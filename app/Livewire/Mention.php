<?php

namespace App\Livewire;

use App\Models\Kod;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Mention extends Component
{
    public string $inputKod;

    public Kod $kod;

    public function mount($inputKod): void
    {
        $this->kod = Kod::where('kod', $inputKod)->first();
    }

    #[Layout('components.layouts.links')]
    public function render(): View
    {
        return view('livewire.mention');
    }
}
