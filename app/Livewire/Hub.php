<?php

namespace App\Livewire;

use App\Models\Kod;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.hub')]
class Hub extends Component
{
    public Kod $kod;

    public $subs;

    protected string $inputKod;

    public function mount($inputKod): void
    {
        $this->kod = Kod::withoutGlobalScopes(['user'])
            ->where('kod', $inputKod)->first();

        $this->subs = $this->kod->hub()
            ->with('actions')
            ->whereIsActive(true)
            ->orderBy('order_column', 'asc') // Replace 'column_name' with your actual column name
            ->get();

        //        dd($this->sub);
    }
}
