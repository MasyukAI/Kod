<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\KodLog;
use App\Models\KodLogSession;
use App\Services\ActionTypeParser;
use Browser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Stevebauman\Location\Facades\Location;

final class Kod extends Component
{
    public string $inputType = 'kod';

    public string $hint = '';

    //    #[Locked]
    //    public $logId;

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
        if (! empty($this->inputKod)) {

            $this->directLink = true;

            $this->handleInputKod();

            //            if (! request()->has('log')) {
            //                if (request()->has('qr')) {
            //                    $this->log(['searched_at' => now(), 'method' => 'qr1']);
            //                } else {
            //                    $this->log(['searched_at' => now(), 'method' => 'link1']);
            //                }
            //            }

            if ($this->kod?->is_active) {
                $this->setHint();
            }

            $this->handle('link');
        }
    }

    public function handleInputKod(): void
    {
        if (request()->query('log') === 'hub') {
            $this->inputKod = '@'.$this->inputKod;
        }

        if (! empty($this->inputKod)) {
            $this->validate();

            $this->parseInputKod();

            $this->query();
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

    public function handle($method): void
    {
        if ($method === 'search') {
            $logId = Cache::get(Session::getId().$this->inputKod);

            if ($logId) {
                $this->log(['accessed_at' => now(), 'method' => 'search'], $logId);
            } else {
                $logId = $this->log(['searched_at' => now(), 'accessed_at' => now(), 'method' => 'search']);
            }
        } elseif ($method === 'link') {
            if (request()->has('qr')) {
                $logId = $this->log(['accessed_at' => now(), 'method' => 'qr']);
            } else {
                $logId = $this->log(['accessed_at' => now(), 'method' => 'link']);
            }

            Cache::put(Session::getId().$this->inputKod, $logId, now()->addHours(2));
        }

        if (! $this->kod?->is_active) {
            $this->submit = true;

            //            if (is_null(request()->query('log'))) {
            //                if (request()->has('qr')) {
            //                    $this->log([
            //                        'searched_at' => now(),
            //                        'accessed_at' => now(),
            //                        'method' => 'qr2',
            //                    ]);
            //                } else {
            //                    $this->log([
            //                        'searched_at' => now(),
            //                        'accessed_at' => now(),
            //                        'method' => $this->directLink ? 'link2' : 'search',
            //                    ]);
            //                }
            //            }

            return;
        }

        if (Str::startsWith($this->inputKod, '@')) {

            //            $this->log(['accessed_at' => now()]);

            redirect('/'.$this->inputKod);

            return;
        }

        if ($this->kod->is_secure) {
            $this->inputType = $this->kod->is_secure;

            return;
        }

        if ($logId) {
            Cache::forget(Session::getId().$this->inputKod);
        }

        $this->execute();
    }

    public function getMessageActionUnsupported()
    {
        return Blade::render('<h1 class="text-center mb-6 text-3xl font-bold text-white">You\'re almost there!</h1>
                <p class="text-center mb-6 text-lg text-gray-300">
                    Your device might ask for permission to open an app or let action happen. Please allow the action to continue!
                </p>
                <p class="text-center mb-8 text-lg text-gray-300">
                    If you don\'t see a prompt, your device might not support this action ({{$action}}).
                </p>', ['action' => $this->action]);
    }

    public function render(): View
    {
        $shouldUseDeepLayout = isset($this->goToUrl) && $this->directLink && ! Str::startsWith($this->goToUrl, 'http');

        if ($shouldUseDeepLayout) {
            return view('livewire.kod')
                ->layout('components.layouts.deep', ['goToUrl' => $this->goToUrl, 'action' => $this->kod->action]);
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
        if ($this->inputKod === '') {
            return;
        }

        $this->handleInputKod();

        $this->handle('search');
    }

    public function updatedInputKod(): void
    {
        $this->inputKod = $this->sanitize($this->inputKod);
        $this->resetValidation();
        $this->resetExcept('inputKod');

        $this->handleInputKod();

        if ($this->kod) {
            $logId = $this->log(['searched_at' => now(), 'method' => 'search']);

            Cache::put(Session::getId().$this->inputKod, $logId, now()->addHours(2));

            if ($this->kod->is_active) {
                $this->setHint();
                // implement a check so that it wont prefetch our own website
                $this->prefetch();
                //            return;
            }
        }
        //
        //        $this->logId = null;
    }

    public function prefetch(): void
    {
        if (Str::startsWith($this->kod->protocol, 'http')) {
            $classWithNamespace = (new ActionTypeParser($this->kod->action))();
            $this->goToUrl = $classWithNamespace::goToUrl($this->kod);

            if (Str::startsWith($this->goToUrl, 'http') && Str::doesntContain($this->goToUrl, config('filament.domain'))) {
                $this->dispatch('preconnect', $this->goToUrl);
            }
        }
    }

    #[Computed()]
    public function invalidKod(): bool
    {
        return ! $this->kod?->is_active && $this->inputKod !== '' && $this->submit === true;
    }

    #[Computed()]
    public function validKod(): bool
    {
        return $this->kod?->is_active && $this->inputKod !== '';
    }

    public function handlePasscode(array $passcode): void
    {
        $this->handleInputKod();
        $passcodeString = implode('', $passcode);

        if (Hash::check($passcodeString, $this->kod->passcode)) {
            $this->auth = true;
            $this->dispatch('validPasscode');
            $this->log(['auth_at' => now()], Cache::pull(Session::getId().$this->inputKod));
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
            $this->log(['auth_at' => now()], Cache::pull(Session::getId().$this->inputKod));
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

    protected function query(): void
    {
        $cacheKey = 'q_'.$this->country.'$'.$this->theKod.'$'.(is_null($this->theSub) ? 'null' : $this->theSub);

        if ($this->inputKod === 'flush') {
            Cache::flush();
        }

        $this->kod = Cache::remember($cacheKey, now()->addDays(7), function () {
            $result = \App\Models\Kod::withoutGlobalScope('owner')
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
                        'kods.id',
                        'kods.user_id',
                        'kods.is_active',
                        'kods.company_id',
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
//                ->where('kods.is_active', true)
                ->first();

            return $result ?? 'cached_null'; // Cache a placeholder if null
        });

        if ($this->kod === 'cached_null') {
            $this->kod = null; // Restore `null` for application logic
        }
    }

    protected function parseInputKod(): void
    {
        $kodWithoutAt = ltrim($this->inputKod, '@');

        $parts = explode('/', $kodWithoutAt);

        switch (count($parts)) {
            case 1:
                $this->theKod = $parts[0];
                break;
            case 2:
                if (Str::length($parts[0]) === 2) {
                    [$this->country, $this->theKod] = $parts;
                } else {
                    [$this->theKod, $this->theSub] = $parts;
                }
                break;
            case 3:
                [$this->country, $this->theKod, $this->theSub] = $parts;
                break;
            default:
                redirect('/');
                break;
        }
    }

    protected function log(array $data = [], $logId = null): string
    {
        $kodLogSession = $this->logSession();

        //        $logId = $this->logId;

        // Prepare base data
        $baseData = [
            'kod_id' => $this->kod?->id,
            'session_id' => $kodLogSession->id,
            'kod' => $this->inputKod,
            'is_active' => (bool) $this->kod?->is_active,
            'is_hub' => Str::startsWith($this->inputKod, '@'),
        ];

        // Merge with additional data
        $data = array_merge($baseData, $data);

        $log = KodLog::updateOrCreate(['id' => $logId], $data);

        return $log->id;

        //        if ($logId) {
        //            // Update existing log
        //            $kodLog = KodLog::find($logId);
        //            if ($kodLog) {
        //                $kodLog->update($data);
        //            }
        //        } else {
        //            $kodLog = KodLog::create($data);
        //            $this->logId = $kodLog->id;
        //        }
    }

    protected function logSession()
    {
        $location = Location::get()->toArray();

        unset($location['driver']);

        $browser = Browser::detect();

        return KodLogSession::firstOrCreate(
            ['session_id' => Session::getId()],
            [
                'user_id' => Auth::id(),
                'ref_id' => $this->getRefId(),
                'ip' => Location::get()->ip,
                'ref_url' => request()->headers->get('referer'),
                'location' => json_encode($location),
                'user_agent' => $browser->userAgent(),
                'device_type' => $browser->deviceType(),      // 'desktop', 'mobile', 'tablet', 'bot', etc.
                'device_family' => $browser->deviceFamily(),    // e.g., 'iPhone', 'Samsung'
                'device_model' => $browser->deviceModel(),     // e.g., 'iPhone X', 'Galaxy S10'
                'os_name' => $browser->platformName(),    // e.g., 'Windows', 'iOS'
                'os_family' => $browser->platformFamily(),
                'os_version' => $browser->platformVersion(), // e.g., '10', '14.6'
                'browser_name' => $browser->browserName(),     // e.g., 'Chrome', 'Safari'
                'browser_family' => $browser->browserFamily(),  // e.g., '91.0.4472.77'
                'browser_version' => $browser->browserVersion(),  // e.g., '91.0.4472.77'
                'browser_engine' => $browser->browserEngine(),
                'is_bot' => $browser->isBot(),
            ]
        );
    }

    protected function getRefId()
    {
        // To be altered based on upcoming affiliate implementation
        return Auth::id();
    }

    protected function execute(): void
    {
        //        $this->log(['accessed_at' => now(), 'method' => $method]);

        match ($this->kod->key) {
            'url' => $this->goToUrl(),
            'modal' => $this->displayMessage(),
        };
    }

    protected function goToUrl(): void
    {
        $classWithNamespace = (new ActionTypeParser($this->kod->action))();
        $this->goToUrl = $classWithNamespace::goToUrl($this->kod);

        if ($this->directLink && Str::startsWith($this->goToUrl, 'http')) {
            $this->redirect($this->goToUrl, true);
        }

        if (! $this->directLink) {
            $this->dispatch('goToUrl', $this->goToUrl, $this->kod->action);
        }
    }

    protected function displayMessage(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }

    protected function sanitize(string $inputKod): string
    {
        return preg_replace('/[^a-zA-Z0-9~._@\/-]/', '', $inputKod);
    }
}
