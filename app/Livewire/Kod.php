<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Kod as KodModel;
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
    /**
     * @var string The type of input (e.g., 'kod', 'passcode', or 'password').
     */
    public string $inputType = 'kod';

    /**
     * @var string The display hint if a valid Kod is found.
     */
    public string $hint = '';

    /**
     * @var string The Kod value input by the user.
     */
    #[Validate('required|min:1|max:70|regex:/^[a-zA-Z0-9~._@\/-]+$/')]
    public string $inputKod = '';

    /**
     * @var bool If true, indicates the Kod submission process is completed or forced.
     */
    public bool $submit = false;

    /**
     * @var string The resolved action from the Kod.
     */
    protected string $action = '';

    /**
     * @var string|null The main Kod (no country or sub).
     */
    protected ?string $theKod = null;

    /**
     * @var string|null The sub-route of a Kod (anything after `kod/sub`).
     */
    protected ?string $theSub = null;

    /**
     * @var string|null The country code if the Kod is specified with a 2-char prefix (like `US/kod`).
     */
    protected ?string $country = null;

    /**
     * @var bool If true, the user has successfully authenticated for secure Kods.
     */
    protected bool $auth = false;

    /**
     * @var bool If true, indicates the Kod was set from a direct link (mount()).
     */
    protected bool $directLink = false;

    /**
     * @var string The URL to redirect to for 'url' action Kods.
     */
    protected string $goToUrl = '';

    /**
     * @var KodModel|string|null The loaded Kod model or 'cached_null'.
     */
    private $kod;

    /**
     * Lifecycle hook that fires when the component is mounted.
     */
    public function mount(string $inputKod = ''): void
    {
        if (! empty($this->inputKod)) {
            $this->directLink = true;
            $this->handleInputKod();

            if ($this->kod?->is_active) {
                $this->setHint();
            }

            $this->handle('link');
        }
    }

    /**
     * Validates, parses, and queries the Kod based on $this->inputKod.
     */
    public function handleInputKod(): void
    {
        if (session('from') === 'hub') {
            // Prepend '@' if user is coming from hub
            $this->inputKod = '@'.$this->inputKod;
        }

        if (! empty($this->inputKod)) {
            $this->validate();
            $this->parseInputKod();
            $this->query();
        }
    }

    /**
     * Sets the hint property based on the Kod.
     */
    public function setHint(): void
    {
        if (Str::startsWith($this->inputKod, '@')) {
            $this->hint = 'Go to Hub';
        } else {
            $this->hint = (new ActionTypeParser($this->kod->action))()::setHint($this->kod);
        }
    }

    /**
     * Handles how we log and proceed based on the method of accessing the Kod.
     * 'search' is from manual lookup, 'link' from direct link, 'qr' from scanned QR, etc.
     */
    public function handle(string $method): void
    {
        $sessionCacheKey = Session::getId().$this->inputKod;
        $logId = Cache::get($sessionCacheKey);

        switch ($method) {
            case 'search':
                if ($logId) {
                    $this->log(['accessed_at' => now(), 'method' => 'search'], $logId);
                } else {
                    $logId = $this->log([
                        'searched_at' => now(),
                        'accessed_at' => now(),
                        'method' => 'search',
                    ]);
                }
                break;

            case 'link':
                if (! Str::startsWith($this->inputKod, '@')) {
                    if (request()->has('qr')) {
                        $logId = $this->log(['accessed_at' => now(), 'method' => 'qr']);
                    } else {
                        $logId = $this->log(['accessed_at' => now(), 'method' => 'link']);
                    }
                    Cache::put($sessionCacheKey, $logId, now()->addHours(2));
                }
                break;
        }

        // If the Kod is inactive, let the user know and clear the cache.
        if (! $this->kod?->is_active) {
            $this->submit = true;
            Cache::forget($sessionCacheKey);

            return;
        }

        // If the Kod is secure, change the $inputType accordingly and wait for passcode/password handling.
        if ($this->kod->is_secure) {
            $this->inputType = $this->kod->is_secure;

            return;
        }

        // If not secure, we can safely forget the log from the cache and execute the action.
        if ($logId) {
            Cache::forget($sessionCacheKey);
        }

        $this->execute();
    }

    /**
     * Returns an HTML message for an unsupported action. Rendered via Blade::render().
     */
    public function getMessageActionUnsupported(): string
    {
        return Blade::render('<h1 class="text-center mb-6 text-3xl font-bold text-white">You\'re almost there!</h1>
                <p class="text-center mb-6 text-lg text-gray-300">
                    Your device might ask for permission to open an app or let action happen. Please allow the action to continue!
                </p>
                <p class="text-center mb-8 text-lg text-gray-300">
                    If you don\'t see a prompt, your device might not support this action ({{$action}}).
                </p>', ['action' => $this->action]);
    }

    /**
     * Livewire's render method, decides which view/layout to use.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render(): View
    {
        $shouldUseDeepLayout = ! empty($this->goToUrl)
            && $this->directLink
            && ! Str::startsWith($this->goToUrl, 'http');

        if ($shouldUseDeepLayout) {
            return view('livewire.kod')->layout('components.layouts.deep', [
                'goToUrl' => $this->goToUrl,
                'action' => $this->kod->action,
            ]);
        }

        return view('livewire.kod');
    }

    /**
     * Resets all properties except for any explicitly listed as un-resettable.
     */
    public function resetAll(): void
    {
        $this->resetExcept();
    }

    /**
     * Returns the Kod's value if it's not secure or user is authenticated.
     */
    public function getMessage(): ?string
    {
        if ($this->kod?->is_secure) {
            return $this->auth ? $this->kod->value : '';
        }

        return $this->kod?->value;
    }

    /**
     * Searches for a Kod if inputKod is not empty.
     */
    public function search(): void
    {
        if ($this->inputKod === '') {
            return;
        }

        $this->handleInputKod();
        $this->handle('search');
    }

    /**
     * Automatically called by Livewire when 'inputKod' property is updated.
     * Cleans up input, re-validates, and attempts to prefetch or log searching.
     */
    public function updatedInputKod(): void
    {
        $this->inputKod = $this->sanitize($this->inputKod);
        $this->resetValidation();
        $this->resetExcept('inputKod');

        $this->handleInputKod();

        if ($this->kod) {
            if ($this->kod->is_active) {
                $this->setHint();
                $this->prefetch();
            }

            $logId = $this->log(['searched_at' => now(), 'method' => 'search']);
            Cache::put(Session::getId().$this->inputKod, $logId, now()->addHours(2));
        }
    }

    /**
     * Prefetching logic for Kods that begin with "http" to trigger client-side optimizations.
     */
    public function prefetch(): void
    {
        if (Str::startsWith($this->kod->protocol, 'http')) {
            $actionParserClass = (new ActionTypeParser($this->kod->action))();
            $this->goToUrl = $actionParserClass::goToUrl($this->kod);

            if (
                Str::startsWith($this->goToUrl, 'http') &&
                Str::doesntContain($this->goToUrl, config('filament.domain'))
            ) {
                $this->dispatch('preconnect', $this->goToUrl);
            }
        }
    }

    #[Computed]
    public function invalidKod(): bool
    {
        return ! $this->kod?->is_active && $this->inputKod !== '' && $this->submit === true;
    }

    #[Computed]
    public function validKod(): bool
    {
        return $this->kod?->is_active && $this->inputKod !== '';
    }

    /**
     * Handles the passcode array input. If valid, sets $this->auth and proceeds.
     */
    public function handlePasscode(array $passcode): void
    {
        $this->handleInputKod();

        $passcodeString = implode('', $passcode);
        if (Hash::check($passcodeString, $this->kod->passcode)) {
            $this->auth = true;
            $this->dispatch('validPasscode');
            $this->log(['authenticated_at' => now()], Cache::pull(Session::getId().$this->inputKod));
            $this->execute();
        } else {
            $this->dispatch('invalidPasscode');
        }
    }

    /**
     * Handles the password input. If valid, sets $this->auth and proceeds.
     */
    public function handlePassword(string $password): void
    {
        $this->handleInputKod();

        if ($password === '') {
            return;
        }

        if (Hash::check($password, $this->kod->password)) {
            $this->auth = true;
            $this->dispatch('validPassword');
            $this->log(['authenticated_at' => now()], Cache::pull(Session::getId().$this->inputKod));
            $this->execute();
        } else {
            $this->dispatch('invalidPassword');
        }
    }

    /**
     * Opens a modal dialog if the Kod is a 'filament-message' and is active and unsecured.
     */
    public function getDisplayMessage(): void
    {
        $this->handleInputKod();

        if (
            $this->kod?->is_active &&
            $this->kod?->protocol === 'filament-message' &&
            ! $this->kod?->is_secure
        ) {
            $this->dispatch('open-modal', id: 'message-dialog');
        }
    }

    /**
     * Displays a modal indicating the given action is unsupported by the device.
     */
    public function displayActionUnsupported(string $action): void
    {
        $this->action = $action;
        $this->dispatch('open-modal', id: 'action-unsupported');
    }

    /**
     * Parses the inputKod (which may include `@`, country, or sub) into relevant properties.
     */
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

    /**
     * Looks up the Kod from cache or database, caching the result for 7 days.
     */
    protected function query(): void
    {
        if ($this->inputKod === 'flush') {
            Cache::flush();
        }

        $subPart = $this->theSub ?? 'null';
        $cacheKey = sprintf('q_%s$%s$%s', $this->country, $this->theKod, $subPart);

        if (auth()->check()) {
            $cacheKey .= '$'.auth()->id();
        }

        $this->kod = Cache::remember($cacheKey, now()->addDays(7), function () {
            return KodModel::withoutGlobalScope('owner')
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
                ->select([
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
                    'actions.action_type_id',
                    'actions.value',
                    'action_types.key',
                    'action_types.protocol',
                    'action_types.action',
                ])
                ->where(function ($query) {
                    if (! is_null($this->theSub)) {
                        $query->where('kods.sub', $this->theKod.'/'.$this->theSub);
                    } else {
                        $query->where('kod', $this->theKod)
                            ->whereNull('parent_id');
                    }
                })
                ->where('country', $this->country)
                ->when(! auth()->check(), function ($query) {
                    $query->where('kods.is_test', false);
                }, function ($query) {
                    $query->where(function ($subQuery) {
                        $subQuery->where('kods.user_id', auth()->id())
                            ->orWhere('kods.is_test', false);
                    });
                })
                ->first() ?? 'cached_null';
        });

        if ($this->kod === 'cached_null') {
            $this->kod = null; // Restore `null` for application logic
        }
    }

    /**
     * Writes or updates a KodLog record, returning the log ID.
     */
    protected function log(array $data = [], ?string $logId = null): string
    {
        $kodLogSession = $this->logSession();

        // Prepare base data
        $baseData = [
            'kod_id' => $this->kod?->id,
            'session_id' => $kodLogSession->id,
            'kod' => $this->inputKod,
            'is_active' => $this->kod?->is_active,
            'is_secure' => $this->kod?->is_secure,
            'referer' => request()->headers->get('referer'),
            'is_hub' => Str::startsWith($this->inputKod, '@'),
        ];

        // If not a hub code, log the action type and value.
        if (! Str::startsWith($this->inputKod, '@')) {
            $baseData['action_type_id'] = $this->kod?->action_type_id;
            $baseData['value'] = $this->kod?->value;
        }

        // Merge with additional data
        $data = array_merge($baseData, $data);

        $log = KodLog::updateOrCreate(['id' => $logId], $data);

        return $log->id;
    }

    /**
     * Creates or retrieves a KodLogSession record for the current session.
     */
    protected function logSession(): KodLogSession
    {
        $location = Location::get()->toArray() ?? [];
        unset($location['driver']);

        $browser = Browser::detect();

        return KodLogSession::firstOrCreate(
            ['session_id' => Session::getId()],
            [
                'user_id' => Auth::id(),
                'ref_id' => $this->getRefId(),
                'ip' => $browser->ip ?? request()->ip(),
                'ref_url' => request()->headers->get('referer'),
                'location' => json_encode($location),
                'user_agent' => $browser->userAgent(),
                'device_type' => $browser->deviceType(),
                'device_family' => $browser->deviceFamily(),
                'device_model' => $browser->deviceModel(),
                'os_name' => $browser->platformName(),
                'os_family' => $browser->platformFamily(),
                'os_version' => $browser->platformVersion(),
                'browser_name' => $browser->browserName(),
                'browser_family' => $browser->browserFamily(),
                'browser_version' => $browser->browserVersion(),
                'browser_engine' => $browser->browserEngine(),
                'is_bot' => $browser->isBot(),
            ]
        );
    }

    /**
     * Override this method if you have a unique referral ID system or affiliate logic.
     *
     * @return mixed
     */
    protected function getRefId(): string
    {
        // Could be replaced with any custom logic
        return Auth::id();
    }

    /**
     * Main Kod execution. Redirects or shows a modal based on the Kod's action key.
     */
    protected function execute(): void
    {
        if (Str::startsWith($this->inputKod, '@')) {
            redirect('/'.$this->inputKod)->with('from', 'kod');

            return;
        }

        match ($this->kod->key) {
            'url' => $this->goToUrl(),
            'modal' => $this->displayMessage(),
        };
    }

    /**
     * Determines the final URL and either redirects immediately if directLink or dispatches an event.
     */
    protected function goToUrl(): void
    {
        $classWithNamespace = (new ActionTypeParser($this->kod->action))();
        $this->goToUrl = $classWithNamespace::goToUrl($this->kod);

        if ($this->directLink && Str::startsWith($this->goToUrl, 'http')) {
            $this->redirect($this->goToUrl, true);
        } else {
            $this->dispatch('goToUrl', $this->goToUrl, $this->kod->action);
        }
    }

    /**
     * Displays a modal message (e.g., for 'modal' action types).
     */
    protected function displayMessage(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }

    /**
     * Sanitizes input to only the allowed characters.
     */
    protected function sanitize(string $inputKod): string
    {
        return preg_replace('/[^a-zA-Z0-9~._@\/-]/', '', $inputKod);
    }
}
