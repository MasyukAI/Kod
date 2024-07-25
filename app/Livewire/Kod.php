<?php

namespace App\Livewire;

use App\Models\Kod as KodModel;
use App\Services\Parser;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Kod extends Component
{
    public ?KodModel $kod = null;

    #[Validate('required|min:1')]
    public string $inputKod = '';

    public bool $actionHint = false;

    public ?string $hostName;

    public string $inputType = 'kod';

    public string $inputPassword = '';

    protected ?string $first = null;

    protected ?string $second = null;

    protected bool $auth = false;

    protected bool $submit = false;

    protected string $prevKod = '';

    public function mount($inputKod = null, $inputSubKod = null): void
    {
        if ($inputKod) {
            if ($inputSubKod) {
                $this->first = $this->sanitize($inputKod);
                $this->second = $this->sanitize($inputSubKod);
                $this->inputKod = $this->first.'/'.$this->second;
            } else {
                $this->inputKod = $this->sanitize($inputKod);
            }

            $this->validate();
            $this->query();
            $this->handle();
        }
    }

    protected function sanitize(string $inputKod): string
    {
        return str_replace(' ', '', $inputKod);
    }

    protected function query(): void
    {
        if ($this->first && $this->second) {
            $this->kod = KodModel::withoutGlobalScopes(['user'])->where('subkod', $this->inputKod)->first();
        } else {
            $this->kod = KodModel::withoutGlobalScopes(['user'])->where('kod', $this->inputKod)->where('parent_id')->first();
        }

        if ($this->kod) {
            //            if ($this->kod->action()?->type === 'url' && ! $this->kod->is_secure && $this->kod->is_active) {
            if ($this->kod->action()?->type === 'url' && $this->kod->is_active) {
                $this->hostName = Parser::urlToHost($this->kod->action()->value);
                $this->dispatch('prefetch', 'https://'.$this->kod->action()->value);
            }
        }
    }

    public function handle(): void
    {
        if ($this->kod) {
            if ($this->kod->is_active) {
                if ($this->kod->is_secure) {
                    $this->inputType = $this->kod->is_secure;

                    return;
                }

                $this->execute();
            } else {
                $this->addError('inputKod', 'Inactive Kod');
            }
        } else {
            $this->submit = true;
        }
    }

    protected function execute(): void
    {
        match ($this->kod->action()?->type) {
            'url' => $this->goToUrl(),
            'message' => $this->displayMessage()
        };
    }

    protected function goToUrl(): void
    {
        $this->redirect('https://'.$this->kod->action()->value);
    }

    protected function displayMessage(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');

    }

    public function resetAll(): void
    {
        $this->resetExcept();
    }

    public function getMessage()
    {
        if ($this->kod?->is_secure) {
            if ($this->auth) {
                return $this->kod?->action()->value;
            } else {
                return '';
            }
        }

        return $this->kod?->action()?->value;
    }

    public function search(): void
    {
        if ($this->prevKod !== $this->inputKod) {
            $this->updatedInputKod();
        }

        $this->handle();
    }

    public function updatedInputKod(): void
    {
        $this->prevKod = $this->inputKod;
        $this->resetValidation();
        $this->resetExcept('inputKod');

        if (! empty($this->inputKod)) {
            if (str_contains($this->inputKod, '/')) {
                [$first, $second] = explode('/', $this->inputKod);
                $this->first = $this->sanitize($first);
                $this->second = $this->sanitize($second);
            }

            $this->validate();
            $this->query();
            $this->setHint();
        }
    }

    protected function setHint(): void
    {
        //        $this->actionHint = $this->kod?->is_active && ! $this->kod?->is_secure;
        $this->actionHint = (bool) $this->kod?->is_active;
    }

    #[Computed()]
    public function invalidKod(): bool
    {
        return $this->kod === null && $this->inputKod !== '' && $this->submit === true;
    }

    #[Computed()]
    public function validKod(): bool
    {
        return $this->kod !== null && $this->inputKod !== '' && $this->kod?->is_active;
        //        return $this->kod !== null && $this->inputKod !== '' && ! $this->kod?->is_secure && $this->kod?->is_active;

    }

    public function handlePasscode($passcode): void
    {
        $passcode = implode('', $passcode);

        if (Hash::check($passcode, $this->kod->passcode)) {
            $this->auth = true;
            $this->dispatch('validPasscode');
            $this->execute();
        } else {
            $this->dispatch('invalidPasscode');
        }
    }

    public function handlePassword(): void
    {
        if ($this->inputPassword === '') {
            return;
        }

        if (Hash::check($this->inputPassword, $this->kod->password)) {
            $this->auth = true;
            $this->dispatch('validPassword');
            $this->execute();
        } else {
            $this->dispatch('invalidPassword');
        }
    }

    public function getDisplayMessage(): void
    {
        if ($this->kod?->action()?->type === 'message' && $this->kod?->is_active && ! $this->kod?->is_secure) {
            $this->dispatch('open-modal', id: 'message-dialog');
        }
    }
}
