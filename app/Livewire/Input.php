<?php

namespace App\Livewire;

use App\Models\Code;
use Illuminate\Support\Facades\Redirect;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Input extends Component
{
    #[Validate('required')]
    public string $code;

    public function mount($code = ''): void
    {
        $c = Code::where('code', $code)->first();

        if ($c) {
            Redirect::to($c->url);
        } else {
            $this->code = $code;
        }
    }

    public function execute(): void
    {
        $this->validate();

        $c = Code::where('code', $this->code)->first();

        if ($c) {
            Redirect::to($c->url);
        } else {
            $this->addError('code', 'The code does not exist');
        }
    }
}
