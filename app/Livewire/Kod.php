<?php

namespace App\Livewire;

use App\Models\Code;
use Closure;
use Illuminate\View\View;
use Livewire\Component;

class Kod extends Component
{
    public ?Code $code = null;

    public string $codeString = '';

    protected $submit = false;

    protected function rules(): array
    {
        return [
            'codeString' => [
                'required',
                'min:1',
                'max:17',
                function (string $attribute, mixed $value, Closure $fail) {
                    $this->code = Code::withoutGlobalScopes()->where('code', $value)->first();
                },
            ],
        ];
    }

    public function mount($codeString = ''): void
    {
        $this->codeString = $this->sanitize($codeString);

        if ($this->codeString !== '') {
            $this->validate();
        }
        // Track the code used directly as links

        $this->handle();
    }

    protected function sanitize(string $codeString): string
    {
        return str_replace(' ', '', $codeString);
    }

    public function search(): void
    {
        // track the code used as search

        $this->handle();
    }

    protected function handle(): void
    {
        if ($this->code === null) {
            $this->submit = true;
        } elseif ($this->code->status) {
            $this->execute();
        } else {
            $this->addError('codeString', 'The code is not active');
        }
    }

    protected function execute(): void
    {
        match ($this->code->type) {
            'url' => $this->goToUrl(),
            'message' => $this->displayMessage()
        };
    }

    protected function goToUrl(): void
    {
        // Tacking the code used as to redirect

        redirect($this->code->value);
    }

    protected function displayMessage(): void
    {
        // Tracking the code used to display message

        $this->openMessageDialog();
    }

    public function updatedCodeString(): void
    {
        $this->resetValidation();

        if ($this->codeString !== '') {
            $this->validate();
        }
    }

    protected function openMessageDialog(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }

    public function render(): View
    {
        $invalid = $this->code === null && $this->codeString !== '' && $this->submit === true;

        return view('livewire.kod', compact('invalid'));
    }
}
