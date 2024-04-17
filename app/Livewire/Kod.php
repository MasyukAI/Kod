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

    public string $message = '';

    public function mount($code = ''): void
    {
        $this->code = str_replace(' ', '', $code);

        // Track the code used directly as links

        if($code !== '')
            $this->handle();
    }

    public function openMessageDialog(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }

    public function execute($code): void
    {
        match($code->type) {
            'url' => $this->goToUrl($code->value),
            'message' => $this->displayMessage($code->value)
        };
    }

    public function goToUrl($url): void
    {
        // Tacking the code used as to redirect

        redirect($url);
    }

    public function displayMessage($message): void
    {
        // Tracking the code used to display message

        $this->message = $message;

        $this->displayClasses = 'inline-block';

        $this->openMessageDialog();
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
