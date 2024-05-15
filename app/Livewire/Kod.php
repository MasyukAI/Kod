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
    public ?string $inputCode = '';

    public ?string $name;

    public ?string $description;

    public ?string $type;

    public ?string $value;

    public ?bool $is_active = false;

    public ?string $is_secure = null;

    public ?string $passcode;

    public ?string $password;

    public ?string $status;

    public ?string $urlName;

    public bool $submit = false;

    public string $inputType = 'code';

    public ?bool $passcodeValidity = true;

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

            if ($this->code->type === 'url') {
                $this->urlName = Parser::urlToName($this->code->value);
                $this->dispatch('prefetch', $this->value);
            }
        }
    }

    protected function setProperty(): void
    {
        $this->name = $this->code->name;
        $this->description = $this->code->description;
        $this->type = $this->code->type;
        $this->value = $this->code->value;
        $this->is_active = $this->code->is_active;
        $this->is_secure = $this->code->is_secure;
        $this->passcode = $this->code->passcode;
        $this->password = $this->code->password;
        $this->status = $this->code->status;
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
        match ($this->type) {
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
        $this->dispatch('open-modal', id: 'message-dialog');
    }

    public function search(): void
    {
        $this->updatedInputCode();

        $this->handleCode();
    }

    public function updatedInputCode(): void
    {
        $this->resetValidation();
        $this->resetProperties();

        if (! empty($this->inputCode)) {
            $this->validate();
            $this->queryCode();
        }
    }

    public function resetProperties(): void
    {
        $this->reset('code', 'is_active', 'is_secure', 'submit');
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

    #[Computed()]
    public function invalidPasscode(): bool
    {
        return ! $this->passcodeValidity;
    }

    public function handlePasscode($passcode): void
    {
        $passcode = implode('', $passcode);

        if (Hash::check($passcode, $this->code->passcode)) {
            $this->inputType = 'code';
            $this->execute();
        } else {
            $this->passcodeValidity = false;
            $this->dispatch('resetInputPasscode');
        }
    }
}
