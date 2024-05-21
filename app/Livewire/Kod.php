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

    public bool $actionHint = false;

    public ?string $urlName;

    public string $inputType = 'code';

    public string $inputPassword = '';

    public bool $validHint = false;

    public bool $invalidHint = false;

    protected bool $auth = false;

    protected bool $submit = false;

    protected string $prevCode = '';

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
            if ($this->code->type === 'url' && $this->code->is_secure === null && ($this->code->is_active)) {
                $this->urlName = Parser::urlToName($this->code->value);
                $this->dispatch('prefetch', $this->code->value);
            }
        }
    }

    public function handleCode(): void
    {
        if ($this->code) {
            if ($this->code->is_active) {
                if (! empty($this->code->is_secure)) {
                    $this->inputType = $this->code->is_secure;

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

    public function displayMessage(): void
    {
        if ($this->code?->type == 'message' && $this->code?->is_active) {
            $this->dispatch('open-modal', id: 'message-dialog');
        }
    }

    public function resetAll(): void
    {
        $this->resetExcept();
    }

    public function getMessage()
    {
        if ($this->code?->is_secure) {
            if ($this->auth) {
                return $this->code?->value;
            } else {
                return '';
            }
        }

        return $this->code?->value;
    }

    public function search(): void
    {
        if ($this->prevCode !== $this->inputCode) {
            $this->updatedInputCode();
        }

        $this->handleCode();
    }

    public function updatedInputCode(): void
    {
        $this->prevCode = $this->inputCode;
        $this->resetValidation();
        $this->resetExcept('inputCode');

        if (! empty($this->inputCode)) {
            $this->validate();
            $this->queryCode();
            $this->setActionHint();
        }
    }

    protected function setActionHint(): void
    {
        $this->actionHint = $this->code?->is_active && ! $this->code?->is_secure;
        $this->validHint = $this->code !== null && $this->inputCode !== '' && empty($this->code->is_secure) && $this->code->is_active;
        $this->invalidHint = $this->code === null && $this->inputCode !== '' && $this->submit === true;
    }

    //    #[Computed()]
    //    public function invalidCode(): bool
    //    {
    //        return $this->code === null && $this->inputCode !== '' && $this->submit === true;
    //    }
    //
    //    #[Computed()]
    //    public function validCode(): bool
    //    {
    //        return $this->code !== null && $this->inputCode !== '' && empty($this->code->is_secure) && $this->code->is_active;
    //    }

    public function handlePasscode($passcode): void
    {
        $passcode = implode('', $passcode);

        if (Hash::check($passcode, $this->code->passcode)) {
            $this->auth = true;
            $this->dispatch('validPasscode');
            $this->execute();
        } else {
            $this->dispatch('invalidPasscode');
        }
    }

    public function handlePassword(): void
    {
        if (Hash::check($this->inputPassword, $this->code->password)) {
            $this->auth = true;
            $this->dispatch('validPassword');
            $this->execute();
        } else {
            $this->dispatch('invalidPassword');
        }
    }
}
