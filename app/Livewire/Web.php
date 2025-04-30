<?php

namespace App\Livewire;

use App\Models\Action;
use Livewire\Attributes\Layout;

use Livewire\Component;

#[Layout('components.layouts.web')]
class Web extends Component
{
    public Action $action;

    public $content = [
        'html' => '<div>Hello, GrapesJS!</div>',
        'css' => '* { box-sizing: border-box; } body { margin: 0; }',
    ];

    public function saveContent($data)
    {
        $this->action->update([
            'message' => json_encode($data),
        ]);
    }
}
