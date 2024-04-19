<?php

namespace App\Livewire;

use App\Models\Code;
use Livewire\Attributes\Url;
use Livewire\Component;

class Kod extends Component
{
    public ?Code $code = null;

    public string $codeString = '';

    public function rules(): array
    {
        return [
            'codeString' => 'required|min:1|max:17',
        ];
    }

    public function mount($codeString = ''): void
    {
        // Track the code used directly as links

        $this->codeString = str_replace(' ', '', $codeString);

        $this->queryCode();

        $this->codeString && $this->handle();
    }

    public function search(): void
    {
        // track the code used as search

        $this->validate();

        $this->handle();
    }

    protected function queryCode(): void
    {
        if($this->codeString !== '')
        {
            $this->validate();

            $this->code = Code::withoutGlobalScopes()->where('code', $this->codeString)->first();
        } else {
            $this->code = null;
        }
    }

    public function handle(): void
    {
        if ($this->code === null) {
            $this->addError('codeString', 'The code does not exist');
        } elseif ($this->code->status) {
            $this->execute();
        } else {
            $this->addError('codeString', 'The code is not active');
        }
    }

    public function execute(): void
    {
        match($this->code->type) {
            'url' => $this->goToUrl(),
            'message' => $this->displayMessage()
        };
    }

    public function goToUrl(): void
    {
        // Tacking the code used as to redirect

        redirect($this->code->value);
    }

    public function displayMessage(): void
    {
        // Tracking the code used to display message

        $this->openMessageDialog();
    }

    public function updatedCodeString(): void
    {
        $this->resetValidation();

        $this->queryCode();
    }

    public function openMessageDialog(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }
}
