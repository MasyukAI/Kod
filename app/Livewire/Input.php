<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Redirect;
use Livewire\Component;

class Input extends Component
{
    public string $code = '';

    public function execute(): void
    {
        Redirect::to('https://'.$this->code.'.com');
    }
}
