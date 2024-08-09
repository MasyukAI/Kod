<?php

namespace App\Livewire;

use App\Models\Kod;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.hub')]
class Hub extends Component
{
    public string $inputKod;

    public Kod $kod;

    public Model $record;

    public $fb;

    public array $hub;

    public function mount($inputKod): void
    {
        //        $this->kod = Kod::withoutGlobalScopes(['user'])->where('kod', $inputKod)->with('links')->first();

        $this->kod = Kod::withoutGlobalScopes(['user'])->where('kod', $inputKod)->first();

        $this->kod->subs->each(function ($sub) {

            $this->hub[$sub['kod']] = $sub;

        });
    }
}
