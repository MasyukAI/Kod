<?php

namespace App\Livewire;

use App\Models\Kod;
use App\Models\Action;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.web')]
class Web extends Component
{
    public Action $action; 

    public Kod $record;

    public $message;

    public function mount(Action $action): void
    {
        $this->message = $action->message;
    }

    public function saveContent($data)
    {
        if ($this->action) {
            $this->action->update([
                'message' => $data,
            ]);
        }

        $this->forgetCache();
    }

    public function forgetCache(): void
    {
        $kod = $this->record->sub ? $this->record->primary->kod : $this->record->kod;
        $sub = $this->record->sub ? $this->record->kod : null;
        $key = 'q_'.$this->record->country.'$'.$kod.'$'.(is_null($sub) ? 'null' : $sub);

        Cache::forget(Str::lower($key));
    }
}
