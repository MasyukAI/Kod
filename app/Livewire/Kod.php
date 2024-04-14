<?php

namespace App\Livewire;

use App\Models\Code;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Kod extends Component implements HasForms
{
    use InteractsWithForms;

    #[Validate('required')]
    public string $code;

    public $displayClasses = 'hidden';

    public string $msg = '';

    public function mount($code = ''): void
    {
        $this->code = $code;

        // Track the code used directly as links

        if($code !== '')
            $this->handle();
    }

    public function openModal(): void
    {
        $this->dispatch('open-modal', id: 'msg');
    }

    public function execute($code): void
    {
        match($code->type) {
            'url' => $this->goTo($code->data),
            'msg' => $this->message($code->data)
        };
    }

    public function goTo($url): void
    {
        // Tacking the code used as to redirect

        redirect($url);
    }

    public function message($msg): void
    {
        // Tracking the code used to display message

        $this->msg = $msg;

        $this->displayClasses = 'inline-block';
        $this->dispatch('open-modal', id: 'msg');
    }

    public function search(): void
    {
        $this->validate();

        // Track code from search

        $this->handle();
    }

    protected function handle(): void
    {
        $c = Code::where('code', $this->code)->first();

        if (isset($c)) {
            if ($c->status) {
                $this->execute($c);
            } else {
                $this->addError('code', 'The code is not active');
            }
        } else {
            $this->addError('code', 'The code does not exist');
        }
    }
}
