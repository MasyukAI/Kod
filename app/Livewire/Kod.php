<?php

/** @noinspection PhpLackOfCohesionInspection */

namespace App\Livewire;

use App\Services\Parser;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Kod extends Component
{
    public string $inputType = 'kod';

    public string $hint = '';

    #[Validate('required|min:1|max:70|regex:/^[a-zA-Z0-9~._@\/-]+$/')]
    public string $inputKod = '';

    public bool $submit = false;

    protected ?string $theKod = null;

    protected ?string $theSub = null;

    protected ?string $country = null;

    protected bool $auth = false;

    private $kod;

    public function mount(string $inputKod = ''): void
    {
        if (! empty($this->inputKod)) {
            $this->handleInputKod();
            if ($this->kod) {
                $this->setHint();
            }
            $this->handle();
        }
    }

    public function handleInputKod(): void
    {
        if (! empty($this->inputKod)) {
            $this->validate();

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
                } else {
                    redirect('/');
                }
            } else {
                $this->theKod = $kodWithoutAt;
            }

            $this->query();
        }
    }

    protected function query(): void
    {
        $cacheKey = 'q_'.$this->country.'$'.$this->theKod.'$'.$this->theSub;

        if ($this->inputKod === 'flush') {
            Cache::flush();
        }

        $this->kod = Cache::get($cacheKey);

        if (is_null($this->kod)) {

            $result = \App\Models\Kod::withoutGlobalScope('user')
                ->leftJoin('actions', function ($join) {
                    $join->on('kods.id', '=', 'actions.kod_id')
                        ->where('actions.is_active', true)
                        ->whereNull('actions.deleted_at');
                })
                ->leftJoin('action_types', 'actions.action_type_id', '=', 'action_types.id')
                ->select(
                    [
                        'kods.is_secure',
                        'kods.passcode',
                        'kods.password',
                        'actions.value',
                        'action_types.key',
                        'action_types.protocol',
                        'action_types.action',
                    ]
                )
                ->where(function ($query) {
                    if (! is_null($this->theSub)) {
                        $query->where('sub', $this->theKod.'/'.$this->theSub);
                    } else {
                        $query->where('kod', $this->theKod)
                            ->whereNull('parent_id');
                    }
                })
                ->where('country', $this->country)
                ->where('kods.is_active', true)
                ->first();

            // Cache the result only if it's not null
            if (! is_null($result)) {
                $this->kod = $result;
                Cache::put($cacheKey, $this->kod, now()->addDays(7));
            } else {
                Cache::put($cacheKey, 'NULL', now()->addDays(7));
            }
        } elseif ($this->kod === 'NULL') {
            $this->kod = null;
        }
    }

    public function setHint(): void
    {
        if (Str::startsWith($this->inputKod, '@')) {
            $this->hint = 'Go to Hub';
        } elseif ($this->kod->key == 'url') {
            if ($this->kod->protocol === 'https://' || $this->kod->protocol === 'http://') {
                $hostName = Parser::urlToHost($this->kod->protocol.$this->kod->value).($this->kod->protocol === 'http' ? ' (insecure)' : '');
                $this->hint = 'Go to '.$hostName;
            } else {
                $this->hint = $this->kod->action;
            }
        } elseif ($this->kod->key == 'modal') {
            $this->hint = $this->kod->action;
        }
    }

    public function handle(): void
    {
        if (! $this->kod) {
            $this->submit = true;

            return;
        }

        if (Str::startsWith($this->inputKod, '@')) {
            redirect('/'.$this->inputKod);

            return;
        }

        if ($this->kod->is_secure) {
            $this->inputType = $this->kod->is_secure;

            return;
        }

        $this->execute();

    }

    protected function execute(): void
    {
        match ($this->kod->protocol) {
            'http://', 'https://' => $this->goToUrl(),
            'filament-message' => $this->displayMessage(),
            default => $this->goToProtocol(),
        };
    }

    protected function goToUrl(): void
    {
        $this->dispatch('resetAll');
        $this->redirect($this->kod->protocol.$this->kod->value);
    }

    protected function displayMessage(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }

    protected function goToProtocol(): void
    {
        $this->dispatch('resetAll');
        $this->redirect($this->kod->protocol.$this->kod->value);
    }

    public function resetAll(): void
    {
        $this->resetExcept();
    }

    public function getMessage()
    {
        if ($this->kod?->is_secure) {
            if ($this->auth) {
                return $this->kod->value;
            } else {
                return '';
            }
        }

        return $this->kod?->value;
    }

    public function search(): void
    {
        if (! $this->kod) {
            $this->handleInputKod();
        }
        $this->handle();
    }

    public function updatedInputKod(): void
    {
        $this->inputKod = $this->sanitize($this->inputKod);
        $this->resetValidation();
        $this->resetExcept('inputKod');

        $this->handleInputKod();

        if ($this->kod) {
            $this->setHint();
            $this->prefetch();
        }
    }

    protected function sanitize(string $inputKod): string
    {
        return preg_replace('/[^a-zA-Z0-9~._@\/-]/', '', $inputKod);
    }

    public function prefetch(): void
    {
        if ($this->kod) {
            //             Run tracker
            //          d              $this->dispatch('umamiTracker', $this->kod->kod);

            if (($this->kod->protocol === 'http://' || $this->kod->protocol === 'https://')) {
                $this->dispatch('prefetch', $this->kod->protocol.$this->kod->value);
            }
        }
    }

    #[Computed()]
    public function invalidKod(): bool
    {
        return $this->kod === null && $this->inputKod !== '' && $this->submit === true;
    }

    #[Computed()]
    public function validKod(): bool
    {
        return $this->kod !== null && $this->inputKod !== '';
    }

    public function handlePasscode($passcode): void
    {
        $this->handleInputKod();
        $passcode = implode('', $passcode);

        if (Hash::check($passcode, $this->kod->passcode)) {
            $this->auth = true;
            $this->dispatch('validPasscode');
            $this->execute();
        } else {
            $this->dispatch('invalidPasscode');
        }
    }

    public function handlePassword($password): void
    {
        $this->handleInputKod();
        if ($password === '') {
            return;
        }

        if (Hash::check($password, $this->kod->password)) {
            $this->auth = true;
            $this->dispatch('validPassword');
            $this->execute();
        } else {
            $this->dispatch('invalidPassword');
        }
    }

    public function getDisplayMessage(): void
    {
        $this->handleInputKod();
        if ($this->kod?->protocol === 'filament-message' && ! $this->kod?->is_secure) {
            $this->dispatch('open-modal', id: 'message-dialog');
        }
    }

    //    #[Computed]

    public function render(): View
    {
        //        $layout = in_array($this->kod?->action?->type?->protocol, ['whatsapp:', 'facetime:', 'tel:', 'googlemaps:'])
        //            ? 'components.layouts.deep'
        //            : 'components.layouts.app';
        //
        //        // Provide a fallback layout in case of null
        //        $layout = $layout ?? 'components.layouts.app';

        return view('livewire.kod');
        //            ->layout($layout)
        //            ->with('protocol', $this->kod?->action?->type?->protocol);
    }
}
