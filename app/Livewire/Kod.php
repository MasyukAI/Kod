<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Kod as KodModel;
use App\Models\KodLog;
use App\Models\KodLogSession;
use App\Services\ActionTypeParser;
use hisorange\BrowserDetect\Facade as Browser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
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
     * @var object{
     *     id: string,
     *     user_id: string|null,
     *     is_active: bool,
     *     company_id: string|null,
     *     preset_id: int|null,
     *     prefix: string|null,
     *     suffix: string|null,
     *     value: string|null,
     *     action_type_id: int|null,
     *     key: string|null,
     *     protocol?: string|null,
     *     is_secure?: bool|null,
     *     passcode?: string|null,
     *     password?: string|null,
     * }|null
     *
     * `null` if no Kod found or not cached yet.
     */
    protected $kod;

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
     * Lifecycle hook that fires upon component mount.
     * If a Kod is already provided, handle it as a direct link.
     */
    public function mount(): void
    {
        if (! empty($this->inputKod)) {
            $this->inputKod = $this->sanitize($this->inputKod);
            $this->directLink = true;
            $this->handleInputKod();

            if ($this->kod?->is_active) {
                $this->setHint();
            }

            $this->processKod('link');
        }
    }

    /**
     * Called when the user explicitly searches or when 'inputKod' is updated,
     * this method validates, parses, and queries the Kod record.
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
            $this->queryKod();
        }
    }

    /**
     * Sets an informational hint based on the discovered Kod record.
     */
    public function setHint(): void
    {
        // Hub codes
        if (Str::startsWith($this->inputKod, '@')) {
            $this->hint = 'Go to Hub';

            return;
        }

        // Otherwise, parse the Kod's action type and let it generate a hint.
        $actionParser = new ActionTypeParser($this->kod->action);
        $this->hint = $actionParser()::setHint($this->kod);
    }

    /**
     * Logs Kod usage and either sets up secure input, marks submission as invalid,
     * or executes the Kod's action.
     */
    public function processKod(string $method): void
    {
        $sessionCacheKey = Session::getId().$this->inputKod;
        $logId = Cache::get($sessionCacheKey);

        // 1. Log or update the Kod log based on how it was accessed.
        $logId = $this->resolveMethodLogging($method, $logId, $sessionCacheKey);

        // 2. Check Kod is active; if not, we mark submission and stop here.
        if (! $this->kod?->is_active) {
            $this->submit = true;
            Cache::forget($sessionCacheKey);

            return;
        }

        // 3. If Kod is secure, switch input type and await authentication steps.
        if ($this->kod->is_secure) {
            $this->inputType = $this->kod->is_secure;

            return;
        }

        // 4. Non-secure Kod => free to execute. Forget log from cache and proceed.
        if ($logId) {
            Cache::forget($sessionCacheKey);
        }

        $this->executeKodAction();
    }

    /**
     * Returns a message explaining that the device might not support this Kod's action.
     * Dynamically rendered via Blade.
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
     * Returns the Kod's stored message if not secure, or if the user is authenticated.
     */
    public function getMessage(): ?string
    {
        if (! $this->kod) {
            return null;
        }

        if ($this->kod->is_secure) {
            return $this->auth ? $this->kod->value : '';
        }

        return $this->kod->value;
    }

    /**
     * Resets all component properties except for any you explicitly list in 'resetExcept()'.
     */
    public function resetAll(): void
    {
        $this->resetExcept();
    }

    /**
     * Render the Livewire component.
     * If $goToUrl is set and is a non-http route, we might opt into a different layout.
     */
    public function render()
    {
        $shouldUseDeepLayout = ! empty($this->goToUrl)
            && $this->directLink
            && ! Str::startsWith($this->goToUrl, 'http');

        if ($shouldUseDeepLayout) {
            return view('livewire.kod')->layout('components.layouts.deep', [
                'goToUrl' => $this->goToUrl,
                'action' => $this->kod->action ?? '',
            ]);
        }

        return view('livewire.kod');
    }

    /**
     * Called from the UI to search for a Kod if not empty.
     */
    public function search(): void
    {
        if ($this->inputKod === '') {
            return;
        }

        $this->handleInputKod();
        $this->processKod('search');
    }

    /**
     * Triggers whenever Livewire detects a change in 'inputKod'.
     * Revalidates and attempts to prefetch or log the Kod.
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
                $this->prefetchIfHttp();
            }

            $logId = $this->createOrUpdateLog([
                'searched_at' => now(),
                'method' => 'search',
            ]);

            Cache::put(Session::getId().$this->inputKod, $logId, now()->addHours(2));
        }
    }

    /**
     * If Kod's protocol starts with 'http', dispatch a "preconnect" event to speed up subsequent network requests.
     */
    public function prefetchIfHttp(): void
    {
        if (! $this->kod) {
            return;
        }

        if (Str::startsWith($this->kod->protocol, 'http')) {
            $actionParserClass = (new ActionTypeParser($this->kod->action))();
            $this->goToUrl = $actionParserClass::goToUrl($this->kod);

            // If external domain, dispatch preconnect event
            if (
                Str::startsWith($this->goToUrl, 'http') &&
                Str::doesntContain($this->goToUrl, config('filament.domain'))
            ) {
                $this->dispatch('preconnect', $this->goToUrl);
            }
        }
    }

    /**
     * Whether the currently typed Kod is invalid (inactive Kod) and the user tried to submit it.
     */
    #[Computed]
    public function invalidKod(): bool
    {
        return ! $this->kod?->is_active && $this->inputKod !== '' && $this->submit === true;
    }

    /**
     * Whether the Kod is valid and active, and the user typed something in.
     */
    #[Computed]
    public function validKod(): bool
    {
        return $this->kod?->is_active && $this->inputKod !== '';
    }

    /**
     * Called when the user provides a passcode array for a secure Kod.
     * If correct, sets $auth and proceeds; otherwise, dispatches an invalid event.
     */
    public function handlePasscode(array $passcode): void
    {
        $this->handleInputKod();
        if (! $this->kod) {
            return;
        }

        $passcodeString = implode('', $passcode);
        if (Hash::check($passcodeString, $this->kod->passcode)) {
            $this->auth = true;
            $this->dispatch('validPasscode');

            $this->createOrUpdateLog(['authenticated_at' => now()], Cache::pull(Session::getId().$this->inputKod));
            $this->executeKodAction();
        } else {
            $this->dispatch('invalidPasscode');
        }
    }

    /**
     * Called when the user provides a password for a secure Kod.
     * If correct, sets $auth and proceeds; otherwise, dispatches an invalid event.
     */
    public function handlePassword(string $password): void
    {
        $this->handleInputKod();
        if (! $this->kod || $password === '') {
            return;
        }

        if (Hash::check($password, $this->kod->password)) {
            $this->auth = true;
            $this->dispatch('validPassword');
            $this->createOrUpdateLog(['authenticated_at' => now()], Cache::pull(Session::getId().$this->inputKod));
            $this->executeKodAction();
        } else {
            $this->dispatch('invalidPassword');
        }
    }

    /**
     * Displays a modal dialog for "filament-message" protocol if it's active and not secure.
     */
    public function getDisplayMessage(): void
    {
        $this->handleInputKod();
        if (
            $this->kod !== null &&
            $this->kod->is_active &&
            isset($this->kod->protocol) &&
            $this->kod->protocol === 'filament-message' &&
            empty($this->kod->is_secure)
        ) {
            $this->dispatch('open-modal', id: 'message-dialog');
        }
    }

    /**
     * Opens a modal indicating that the specified action isn't supported by the current device.
     */
    public function displayActionUnsupported(string $action): void
    {
        $this->action = $action;
        $this->dispatch('open-modal', id: 'action-unsupported');
    }

    /**
     * Cleans up the user input to only allowed characters, preventing injection or unexpected symbols.
     */
    protected function sanitize(string $inputKod): string
    {
        return preg_replace('/[^a-zA-Z0-9~._@\/-]/', '', $inputKod) ?? '';
    }

    /**
     * The main Kod behavior: open a hub link or dispatch the Kod's action logic.
     */
    protected function executeKodAction(): void
    {
        // If it's a hub code, redirect to that endpoint immediately.
        if (Str::startsWith($this->inputKod, '@')) {
            redirect('/'.$this->inputKod)->with('from', 'kod');

            return;
        }

        // Otherwise, dispatch logic based on the Kod's action key.
        match ($this->kod->key) {
            'url' => $this->doRedirectToUrl(),
            'modal' => $this->doDisplayModal(),
            default => null,
        };
    }

    /**
     * Parses the user-input Kod string (which may contain '@', country code, or a sub path).
     */
    protected function parseInputKod(): void
    {
        $kodWithoutAt = ltrim($this->inputKod, '@');
        $parts = explode('/', $kodWithoutAt);

        match (count($parts)) {
            1 => $this->theKod = $parts[0],

            2 => (
                Str::length($parts[0]) === 2
                    ? [$this->country, $this->theKod] = $parts
                    : [$this->theKod, $this->theSub] = $parts
            ),

            3 => [$this->country, $this->theKod, $this->theSub] = $parts,

            default => redirect('/'),
        };
    }

    /**
     * Fetches the Kod record from cache or database.
     * Caches the result for 7 days unless it's already cached as 'cached_null'.
     */
    protected function queryKod(): void
    {
        // Hidden dev convenience for flushing the entire cache if user types 'flush'.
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
                    // Guests only see non-test Kods
                    $query->where('kods.is_test', false);
                }, function ($query) {
                    // Auth users see their own or non-test Kods
                    $query->where(function ($subQuery) {
                        $subQuery->where('kods.user_id', auth()->id())
                            ->orWhere('kods.is_test', false);
                    });
                })
                ->first() ?? 'cached_null';
        });

        //        dd($this->kod);

        // If we got 'cached_null', set it back to null so the app logic doesn't break.
        if ($this->kod === 'cached_null') {
            $this->kod = null;
        }
    }

    /**
     * Creates or updates a log entry for the Kod usage, returning the log ID.
     */
    protected function createOrUpdateLog(array $data, ?string $logId = null): string
    {
        // Base info for the log
        $baseData = [
            'kod_id' => $this->kod?->id,
            'session_id' => $this->getLogSessionIdWithChanges(),
            'kod' => $this->inputKod,
            'is_active' => $this->kod?->is_active,
            'is_secure' => $this->kod?->is_secure,
            'referer' => request()->headers->get('referer'),
            'is_hub' => Str::startsWith($this->inputKod, '@'),
        ];

        // If this Kod isn't a hub code, record the action type and value.
        if (! Str::startsWith($this->inputKod, '@')) {
            $baseData['action_type_id'] = $this->kod?->action_type_id;
            $baseData['value'] = $this->kod?->value;
        }

        // Merge base log data with the provided $data
        $data = array_merge($baseData, $data);

        if ($logId) {
            $updated = KodLog::where('id', $logId)->update($data);

            if (! $updated) {
                // If no rows were updated, create a new log
                $log = KodLog::create($data);

                return $log->id;
            }

            // Return the existing log ID if the update was successful
            return $logId;
        } else {
            // If no log ID is provided, create a new log
            $log = KodLog::create($data);

            return $log->id;
        }
    }

    /**
     * A helper that logs based on the method type.
     * If an existing log is found, we update it; otherwise, we create a new one.
     */
    protected function resolveMethodLogging(string $method, ?string $logId, string $cacheKey): ?string
    {
        switch ($method) {
            case 'search':
                if ($logId) {
                    $this->createOrUpdateLog(['accessed_at' => now(), 'method' => 'search'], $logId);
                } else {
                    $logId = $this->createOrUpdateLog([
                        'searched_at' => now(),
                        'accessed_at' => now(),
                        'method' => 'search',
                    ]);
                }
                break;

            case 'link':
                // We skip hub codes for link logging
                if (! Str::startsWith($this->inputKod, '@')) {
                    //                    if (! in_array(request()->header('Purpose'), ['prefetch', 'preview']) && ! in_array(request()->header('X-Purpose'), ['prefetch', 'preview'])) {
                    $method = request()->has('qr') ? 'qr' : 'link';
                    $logId = $this->createOrUpdateLog(['accessed_at' => now(), 'method' => $method]);
                    Cache::put($cacheKey, $logId, now()->addHours(2));
                    //                    }
                }
                break;
        }

        return $logId;
    }

    /**
     * Returns a KodLogSession ID, creating a new row only if the user/device data has changed
     * from the last request in this session.
     */
    protected function getLogSessionIdWithChanges(): string
    {
        $sessionId = Session::getId();
        $cacheKey = 'kod_log_session:'.$sessionId;

        // 1. Build the "snapshot" data for this request
        $locationData = Location::get()->toArray();
        unset($locationData['driver']);

        $snapshot = [
            'session_id' => $sessionId,
            'user_id' => Auth::id(),
            'ref_id' => $this->getRefId(),
            'ip' => request()->ip(),
            'ref_url' => request()->headers->get('referer'),
            'location' => json_encode($locationData),
            'user_agent' => Browser::userAgent(),
            'device_type' => Browser::deviceType(),
            'device_family' => Browser::deviceFamily(),
            'device_model' => Browser::deviceModel(),
            'os_name' => Browser::platformName(),
            'os_family' => Browser::platformFamily(),
            'os_version' => Browser::platformVersion(),
            'browser_name' => Browser::browserName(),
            'browser_family' => Browser::browserFamily(),
            'browser_version' => Browser::browserVersion(),
            'browser_engine' => Browser::browserEngine(),
            'is_bot' => Browser::isBot(),
        ];

        // 2. Check what we have in the cache
        $cachedData = Cache::get($cacheKey);
        // e.g. $cachedData = ['id' => '...', 'snapshot' => [...]];

        if ($cachedData) {
            // Compare the new snapshot with the old snapshot
            if ($this->hasChanges($cachedData['snapshot'], $snapshot)) {
                // Something changed => create a NEW KodLogSession row
                $newSession = KodLogSession::create($snapshot);

                // Update the cache with the new row’s ID and the new snapshot
                Cache::put($cacheKey, [
                    'id' => $newSession->id,
                    'snapshot' => $snapshot,
                ], now()->addHours(2));

                return $newSession->id;
            }

            // No changes => reuse the same KodLogSession row
            return $cachedData['id'];
        }

        // 3. Nothing in cache => first time in this session => create a row
        $newSession = KodLogSession::create($snapshot);

        // Store ID + snapshot in cache
        Cache::put($cacheKey, [
            'id' => $newSession->id,
            'snapshot' => $snapshot,
        ], now()->addHours(2));

        return $newSession->id;
    }

    /**
     * A helper to detect any difference between the old data array and the new data array.
     */
    protected function hasChanges(array $oldData, array $newData): bool
    {
        // Compare each key in $newData
        foreach ($newData as $key => $value) {
            // If the old data doesn't have this key or the value is different, we have changes
            if (! array_key_exists($key, $oldData)) {
                return true;
            }
            if ((string) $oldData[$key] !== (string) $value) {
                return true;
            }
        }

        // If every field is identical, no changes
        return false;
    }

    /**
     * Override this method if you have custom affiliate or referral logic.
     */
    protected function getRefId(): ?string
    {
        return Auth::id();
    }

    /**
     * Builds a URL from the Kod action logic and either redirects or dispatches for client-side handling.
     */
    protected function doRedirectToUrl(): void
    {
        $actionParserClass = (new ActionTypeParser($this->kod->action))();
        $this->goToUrl = $actionParserClass::goToUrl($this->kod);

        // If direct link and an HTTP URL, do a server-side redirect immediately.
        if ($this->directLink && Str::startsWith($this->goToUrl, 'http')) {
            $this->redirect($this->goToUrl, true);

            return;
        }

        // Otherwise, let the front-end handle the redirect.
        $this->dispatch('goToUrl', $this->goToUrl, $this->kod->action);
    }

    /**
     * Displays a modal for "modal" action type Kods.
     */
    protected function doDisplayModal(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }
}
