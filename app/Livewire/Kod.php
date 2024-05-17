<?php

namespace App\Livewire;

use App\Models\Code;
use App\Services\Parser;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Kod extends Component
{
    public ?Code $code = null;

    #[Validate('required|min:1|max:17')]
    public string $inputCode = '';

    public ?bool $is_active = false;

    public ?string $is_secure = null;

    public ?string $urlName;

    public bool $submit = false;

    public string $inputType = 'code';

    public string $inputPassword = '';

    public bool $validPasscode = false;

    public bool $validMessage = false;

    public bool $invalidPasscode = false;

    public function mount($inputCode = ''): void
    {
        if (! empty($inputCode)) {
            $this->inputCode = $this->sanitize($inputCode);
            $this->validate();
            $this->queryCode();
            $this->handleCode();
        }
    }

    protected function sanitize(string $inputCode): string
    {
        return str_replace(' ', '', $inputCode);
    }

    protected function queryCode(): void
    {
        $this->code = Code::withoutGlobalScopes()->where('code', $this->inputCode)->first();

        if ($this->code) {
            $this->setProperty();

            if ($this->code->type === 'url' && $this->code->is_secure === null && ($this->code->is_active)) {
                $this->urlName = Parser::urlToName($this->code->value);
                $this->dispatch('prefetch', $this->code->value);
            }
        }
    }

    protected function setProperty(): void
    {
        $this->is_active = $this->code->is_active;
        $this->is_secure = $this->code->is_secure;
    }

    public function handleCode(): void
    {
        if ($this->code) {
            if ($this->is_active) {
                if (! empty($this->is_secure)) {
                    $this->inputType = $this->is_secure;

                    return;
                }
                $this->execute();
            } else {
                $this->addError('inputCode', 'Inactive Code');
            }
        } else {
            $this->submit = true;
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
        $this->redirect($this->code->value);
    }

    protected function displayMessage(): void
    {
        if ($this->code?->type == 'message') {
            $this->dispatch('open-modal', id: 'message-dialog');
        }
    }

    public function getDisplayMessage(): void
    {
        $this->displayMessage();
    }

    #[Computed()]
    public function getMessage()
    {
        if ($this->is_secure) {
            if ($this->validMessage) {
                return $this->code?->value;
            } else {
                return '';
            }
        }

        return $this->code?->value;
    }

    public function search(): void
    {
        $this->updatedInputCode();

        $this->handleCode();
    }

    public function updatedInputCode(): void
    {
        $this->resetValidation();
        $this->resetExcept('inputCode');

        if (! empty($this->inputCode)) {
            $this->validate();
            $this->queryCode();
        }
    }

    #[Computed()]
    public function invalidCode(): bool
    {
        return $this->code === null && $this->inputCode !== '' && $this->submit === true;
    }

    #[Computed()]
    public function validCode(): bool
    {
        return $this->code !== null && $this->inputCode !== '' && empty($this->is_secure) && $this->is_active === true;
    }

    public function handlePasscode($passcode): void
    {
        $passcode = implode('', $passcode);

        if (Hash::check($passcode, $this->code->passcode)) {
            $this->validMessage = true;
            $this->inputCode = '';
            //$this->invalidPasscode = false;
            //$this->inputType = 'code';
            $this->dispatch('setValidPasscode');
            $this->execute();
        } else {
            $this->invalidPasscode = true;
            $this->dispatch('resetInputPasscode');
        }
    }

    public function resetAll(): void
    {
        $this->resetExcept();
    }
}
