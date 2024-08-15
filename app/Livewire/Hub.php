<?php

namespace App\Livewire;

use App\Models\Kod;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.hub')]
class Hub extends Component
{
    public ?Kod $kod;

    public $subs;

    protected string $inputKod;

    public function mount($inputKod)
    {
        $this->kod = Kod::withoutGlobalScopes(['user'])
            ->where('kod', $inputKod)->first();

        if (is_null($this->kod)) {
            return redirect(config('app.url'));
        }

        $this->subs = $this->kod->hub()
            ->with('actions')
            ->whereIsActive(true)
            ->orderBy('order_column', 'asc') // Replace 'column_name' with your actual column name
            ->get();
    }
}
