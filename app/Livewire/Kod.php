<?php

/** @noinspection PhpLackOfCohesionInspection */

namespace App\Livewire;

use App\Services\ActionTypeParser;
use Illuminate\Support\Facades\Blade;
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

    protected string $action = '';

    protected ?string $theKod = null;

    protected ?string $theSub = null;

    protected ?string $country = null;

    protected bool $auth = false;

    protected bool $directLink = false;

    protected string $goToUrl;

    private $kod;

    public function mount(string $inputKod = ''): void
    {
        $this->directLink = true;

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
        $cacheKey = 'q_'.$this->country.'$'.$this->theKod.'$'.(is_null($this->theSub) ? 'null' : $this->theSub);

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
                ->leftJoin('presets', function ($join) {
                    $join->on('kods.preset_id', '=', 'presets.id')
                        ->whereNull('presets.deleted_at');
                })
                ->leftJoin('action_types', 'actions.action_type_id', '=', 'action_types.id')
                ->select(
                    [
                        'kods.is_secure',
                        'kods.passcode',
                        'kods.password',
                        'kods.preset_id',
                        'presets.prefix',
                        'presets.suffix',
                        'actions.value',
                        'action_types.key',
                        'action_types.protocol',
                        'action_types.action',
                    ]
                )
                ->where(function ($query) {
                    if (! is_null($this->theSub)) {
                        $query->where('kods.sub', $this->theKod.'/'.$this->theSub);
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
        } else {
            $this->hint = (new ActionTypeParser($this->kod->action))()::setHint($this->kod);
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
        match ($this->kod->key) {
            'url' => $this->goToUrl(),
            'modal' => $this->displayMessage(),
        };
    }

    protected function goToUrl(): void
    {
        $classWithNamespace = (new ActionTypeParser($this->kod->action))();
        $this->goToUrl = $classWithNamespace::goToUrl($this->kod);

        $this->dispatch('resetAll');
        if (! $this->directLink || Str::startsWith($this->goToUrl, 'http')) {
            //            $this->redirect($this->goToUrl, true);
            $this->dispatch('goToUrl', $this->goToUrl, $this->kod->action);
        }
    }

    protected function displayMessage(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }

    public function getMessageActionUnsupported()
    {
        return Blade::render('<h1 class="text-center mb-6 text-3xl font-bold text-white">You\'re almost there!</h1>
                <p class="text-center mb-6 text-lg text-gray-300">
    Your device might ask for permission to open an app or let action happen. Please allow the action to
                    continue!
                </p>
                <p class="text-center mb-8 text-lg text-gray-300">
                    If you don\'t see a prompt, your device might not support this action ({{$action}}).
                </p>', ['action' => $this->action]);
    }

    public function render(): View
    {
        $state = isset($this->goToUrl) && $this->directLink && ! Str::startsWith($this->goToUrl, 'http');

        if ($state) {
            return view('livewire.kod')
                ->layout('components.layouts.deep', ['goToUrl' => $this->goToUrl]);
        }

        return view('livewire.kod');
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
            $classWithNamespace = (new ActionTypeParser($this->kod->action))();
            $this->goToUrl = $classWithNamespace::goToUrl($this->kod);
            //             Run tracker
            //          d              $this->dispatch('umamiTracker', $this->kod->kod);

            if (Str::startsWith($this->goToUrl, 'http')) {
                $this->dispatch('preconnect', $this->goToUrl);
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

    public function displayActionUnsupported($action): void
    {
        $this->action = $action;
        $this->dispatch('open-modal', id: 'action-unsupported');
    }
}
