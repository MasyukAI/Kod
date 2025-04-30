<?php

namespace App\Livewire;

use App\Models\Action;
use Livewire\Attributes\Layout;

use Livewire\Component;

#[Layout('components.layouts.web')]
class Web extends Component
{
    public Action $action; 

    public $message;

    public function mount(Action $action)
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
    }
}
