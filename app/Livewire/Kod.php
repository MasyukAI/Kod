<?php

/** @noinspection PhpLackOfCohesionInspection */

namespace App\Livewire;

use App\Models\Kod as KodModel;
use App\Services\Parser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Kod extends Component
{
    public ?KodModel $kod = null;

    #[Validate('required|min:1|max:70|regex:/^[a-zA-Z0-9~._@\/-]+$/')]
    public string $inputKod = '';

    public ?string $hostName;

    public string $inputType = 'kod';

    public string $inputPassword = '';

    public bool $actionHint = false;

    protected ?string $theKod = null;

    protected ?string $theSub = null;

    protected ?string $country = null;

    protected bool $auth = false;

    protected bool $isHub = false;

    protected bool $submit = false;

    protected string $prevKod = '';

    public function mount($inputKod = null, $inputSub = null): void
    {
        if ($inputKod) {
            if ($inputSub) {
                $this->theKod = $this->sanitize($inputKod);
                $this->theSub = $this->sanitize($inputSub);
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
        return preg_replace('/[^a-zA-Z0-9~._@\/-]/', '', $inputKod);
    }

    protected function query(): void
    {
        $query = KodModel::withoutGlobalScopes(['user']);

        if (! is_null($this->theSub)) {
            $query->where('sub', $this->theKod.'/'.$this->theSub)->where('country', $this->country);
        } else {
            $query->where('kod', $this->theKod)->where('parent_id')->where('country', $this->country);
        }

        $this->kod = $query->first();

        if ($this->kod) {
            // Run tracker
            //            $this->dispatch('umamiTracker', $this->kod->kod);

            $protocol = $this->kod->action()?->type->protocol;

            if (($protocol === 'http://' || $protocol === 'https://') && $this->kod->is_active) {
                if (Str::startsWith($this->inputKod, '@')) {
                    $this->hostName = 'Hub';
                } else {
                    $this->hostName = Parser::urlToHost($this->kod->action()->url);
                }
                $this->dispatch('prefetch', $this->kod->action()->url);
            }
        }
    }

    public function handle(): void
    {
        if (! $this->kod) {
            $this->submit = true;

            return;
        }

        if (! $this->kod->is_active) {
            $this->addError('inputKod', 'Inactive Kod');

            return;
        }

        if ($this->kod->is_secure) {
            $this->inputType = $this->kod->is_secure;

            return;
        }

        if (Str::startsWith($this->inputKod, '@')) {
            $this->redirect('/'.$this->inputKod);

            return;
        }

        $this->execute();
    }

    protected function execute(): void
    {
        if (Str::startsWith($this->inputKod, '@')) {
            $this->redirect('/'.$this->inputKod);

            return;
        }

        match ($this->kod->action()?->type->protocol) {
            'http://', 'https://' => $this->goToUrl(),
            'filament-message' => $this->displayMessage(),
            default => $this->goToProtocol(),
        };
    }

    protected function goToUrl(): void
    {
        $this->dispatch('resetAll');
        $this->redirect($this->kod->action()->url);
    }

    protected function displayMessage(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }

    protected function goToProtocol(): void
    {
        $this->dispatch('resetAll');
        $this->redirect($this->kod->action()->url);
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
        $this->inputKod = $this->sanitize($this->inputKod);
        $this->prevKod = $this->inputKod;
        $this->resetValidation();
        $this->resetExcept('inputKod');

        if (! empty($this->inputKod)) {
            $kodWithoutAt = preg_replace('/^@/', '', $this->inputKod);

            if (str_contains($kodWithoutAt, '/')) {
                $parts = explode('/', $kodWithoutAt);

                if (count($parts) === 2) {
                    if (Str::length($parts[0]) === 2) {
                        [$this->country, $this->theKod] = $parts;
                    } else {
                        [$this->theKod, $this->theSub] = $parts;
                    }
                } elseif (count($parts) === 3) {
                    [$this->country, $this->theKod, $this->theSub] = $parts;
                }
            } else {
                $this->theKod = $kodWithoutAt;
            }

            $this->validate();
            $this->query();
            $this->setActionHint();
        }
    }

    protected function setActionHint(): void
    {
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
        if ($this->kod?->action()?->type->protocol === 'filament-message' && $this->kod?->is_active && ! $this->kod?->is_secure) {
            $this->dispatch('open-modal', id: 'message-dialog');
        }
    }

    public function render()
    {
        $layout = in_array($this->kod?->action()?->type?->protocol, ['whatsapp:', 'facetime:', 'tel:', 'googlemaps:'])
            ? 'components.layouts.deep'
            : 'components.layouts.app';

        // Provide a fallback layout in case of null
        $layout = $layout ?? 'components.layouts.app';

        return view('livewire.kod')
            ->layout($layout)
            ->with('protocol', $this->kod?->action()?->type?->protocol);
    }
}
