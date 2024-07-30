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

    public $fb;

    public function mount($inputKod): void
    {
        //        $this->kod = Kod::withoutGlobalScopes(['user'])->where('kod', $inputKod)->with('links')->first();

        $this->kod = Kod::withoutGlobalScopes(['user'])->where('kod', $inputKod)->first();
        dd($this->kod->facebookAction);

        dd($this->kod->links[0]['name']);
    }

    #[Layout('components.layouts.mention')]
    public function render(): View
    {
        return view('livewire.mention');
    }
}
