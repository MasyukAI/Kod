<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Data\KodData;
use App\Models\Kod as KodModel;
use App\Models\KodLog;
use App\Services\ActionTypeParser;
use App\Support\WebBuilderProjectSecurity;
use App\Traits\HasLogSession;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Throwable;

final class Kod extends Component implements HasSchemas
{
    use HasLogSession;
    use InteractsWithSchemas;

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
    #[Validate(['required', 'min:1', 'max:70', 'regex:/^[a-zA-Z]{2}\/[a-zA-Z0-9~._-]{1,33}$|^[a-zA-Z0-9~._-]{1,33}\/[a-zA-Z0-9~._-]{1,33}$|^@[a-zA-Z0-9~._-]{1,33}$|^@[a-zA-Z]{2}\/[a-zA-Z0-9~._-]{1,33}$|^[a-zA-Z]{2}\/[a-zA-Z0-9~._-]{1,33}\/[a-zA-Z0-9~._-]{1,33}$|^[a-zA-Z0-9~._-]{1,33}$/'], as: 'search Kod')]
    public string $inputKod = '';

    /**
     * @var bool If true, indicates the Kod submission process is completed or forced.
     */
    public bool $submit = false;

    public ?KodData $kod = null;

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
     *
     * @throws Throwable
     */
    public function mount(): void
    {
        if ($this->inputKod !== '' && $this->inputKod !== '0') {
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

        if ($this->inputKod !== '' && $this->inputKod !== '0') {
            try {
                $this->validate();
            } catch (Throwable) {
                $this->kod = null;

                return;
            }
            $this->parseInputKod();
            $this->queryKod();
        }
    }

    /**
     * Sets an informational hint based on the discovered Kod record.
     *
     * @throws Throwable
     */
    public function setHint(): void
    {
        // Hub codes
        if (Str::startsWith($this->inputKod, '@')) {
            $this->hint = 'Go to Hub';

            return;
        }

        // Only proceed if we have a valid kod with action
        if (! $this->kod instanceof KodData || ! $this->kod->action || ! isset($this->kod->action->type)) {
            return;
        }

        // Otherwise, parse the Kod's action type and let it generate a hint.
        $actionParser = new ActionTypeParser($this->kod->action->type->action);
        $this->hint = $actionParser()::setHint($this->kod);
    }

    /**
     * Logs Kod usage and either sets up secure input, marks submission as invalid,
     * or executes the Kod's action.
     *
     * @throws Throwable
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

        // 3. Set cookie for valid Kod (active Kod found)
        if (! $this->kod->is_test) {
            $this->setReferralCookie();
        }

        // 4. If Kod is secure, switch input type and await authentication steps.
        if ($this->kod->is_secure && ! Str::startsWith($this->inputKod, '@')) {
            $this->inputType = $this->kod->is_secure;

            return;
        }

        // 5. Non-secure Kod => free to execute. Forget log from cache and proceed.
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
    public function getMessage(bool $nameOnly = false): ?string
    {
        if (! $this->kod instanceof KodData) {
            return null;
        }

        return $this->kod->getMessage($this->auth, $nameOnly);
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
     */
    public function render()
    {
        if ($this->kod instanceof KodData && $this->kod->isWebType() && $this->directLink && $this->kod->is_active && (! $this->kod->is_secure || request()->has('web'))) {
            $pageTitle = $this->kod->action->name.' - < '.$this->inputKod.' >';

            return view('web/web', [
                'projectData' => WebBuilderProjectSecurity::sanitizeProjectData($this->kod->action->message),
                'pageTitle' => $pageTitle,
            ])->layout('components.layouts.web', [
                'pageTitle' => $pageTitle,
            ]);
        }

        $shouldUseDeepLayout = $this->goToUrl !== '' && $this->goToUrl !== '0'
            && $this->directLink
            && ! Str::startsWith($this->goToUrl, 'http');

        if ($shouldUseDeepLayout) {
            return view('livewire.kod')->layout('components.layouts.deep', [
                'goToUrl' => $this->goToUrl,
                'action' => $this->kod->action->type->action ?? '',
            ]);
        }

        return view('livewire.kod');
    }

    /**
     * Called from the UI to search for a Kod if not empty.
     *
     * @throws Throwable
     */
    public function search(): void
    {
        if ($this->inputKod === '') {
            return;
        }

        $this->inputKod = $this->sanitize($this->inputKod);

        $this->handleInputKod();
        $this->processKod('search');
    }

    /**
     * Triggers whenever Livewire detects a change in 'inputKod'.
     * Revalidates and attempts to prefetch or log the Kod.
     *
     * @throws Throwable
     */
    public function updatedInputKod(): void
    {
        $this->inputKod = $this->sanitize($this->inputKod);

        $this->resetValidation();
        $this->resetExcept('inputKod');

        $this->handleInputKod();

        if ($this->kod instanceof KodData) {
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
     *
     * @throws Throwable
     */
    public function prefetchIfHttp(): void
    {
        if (! $this->kod instanceof KodData || ! $this->kod->action || ! isset($this->kod->action->type)) {
            return;
        }

        if (Str::startsWith($this->kod->action->type->protocol, 'http')) {
            $actionParserClass = new ActionTypeParser($this->kod->action->type->action)();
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
        return ! $this->kod?->is_active && $this->inputKod !== '' && $this->submit;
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
     *
     * @throws Throwable
     */
    public function handlePasscode(array $passcode): void
    {
        $this->handleInputKod();
        if (! $this->kod instanceof KodData) {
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
     *
     * @throws Throwable
     */
    public function handlePassword(string $password): void
    {
        $this->handleInputKod();
        if (! $this->kod instanceof KodData || $password === '') {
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
            $this->kod instanceof KodData &&
            $this->kod->is_active &&
            $this->kod->action &&
            isset($this->kod->action->type) &&
            $this->kod->action->type->protocol === 'filament-message' &&
            in_array($this->kod->is_secure, [null, '', '0'], true)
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

    public function setReferralCookie(): void
    {
        // Get or initialize cookie data
        $cookieData = Cookie::has('kde') ? json_decode(Cookie::get('kde'), true) : [];

        // Set first_touch if not set
        if (empty($cookieData['first_kod_id'])) {
            $cookieData['first_kod_id'] = $this->kod->id;
            $cookieData['first_kod_at'] = now()->toIso8601String();
        }

        if ($this->kod->id !== ($cookieData['first_kod_id'] ?? null)) {
            $cookieData['last_kod_id'] = $this->kod->id;
            $cookieData['last_kod_at'] = now()->toIso8601String();
        }

        // Queue cookie with 5-year expiry (365 days * 24 hours * 60 minutes * 5 years)
        $expiryMinutes = 365 * 24 * 60 * 5;
        Cookie::queue('kde', json_encode($cookieData), $expiryMinutes);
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
     *
     * @throws Throwable
     */
    protected function executeKodAction(): void
    {
        // If it's a hub code, redirect to that endpoint immediately.
        if (Str::startsWith($this->inputKod, '@')) {
            redirect('/'.$this->inputKod)->with('from', 'kod');

            return;
        }

        // Otherwise, dispatch logic based on the Kod's action key.
        if ($this->kod instanceof KodData && isset($this->kod->action->type)) {
            match ($this->kod->action->type->key) {
                'url' => $this->doRedirectToUrl(),
                'modal' => $this->doDisplayModal(),
                'web' => $this->doRedirectToSelf(),
                default => null,
            };
        }
    }

    /**
     * Parses the user-input Kod string (which may contain '@', country code, or a sub path).
     */
    protected function parseInputKod(): void
    {
        $kodWithoutAt = mb_ltrim($this->inputKod, '@');
        $parts = explode('/', $kodWithoutAt);

        match (count($parts)) {
            1 => $this->theKod = $parts[0],

            2 => (
                Str::length($parts[0]) === 2
                    ? [$this->country, $this->theKod] = $parts
                    : [$this->theKod, $this->theSub] = $parts
            ),

            3 => [$this->country, $this->theKod, $this->theSub] = $parts,
            default => [$this->country, $this->theKod, $this->theSub] = [$parts[0], $parts[1] ?? null, implode('/', array_slice($parts, 2)) ?: null],
        };
    }

    /**
     * Fetches the Kod record from cache or database.
     * Caches the result for 7 days unless it's already cached as 'cached_null'.
     */
    protected function queryKod(): void
    {
        $subPart = $this->theSub ?? 'null';
        $cacheKey = sprintf('q_%s$%s$%s', $this->country, $this->theKod, $subPart);

        $result = Cache::remember(
            Str::lower($cacheKey),
            now()->addDay(),
            fn (): KodData|string => $this->executeKodQuery()
        );

        if ($result === 'cached_null') {
            $this->kod = null;

            return;
        }

        // Handle unauthorized test-Kod cases
        if ($result instanceof KodData && $result->is_test &&
            (auth()->guest() || $result->user_id !== auth()->id())) {
            $this->kod = null;

            return;
        }

        $this->kod = $result;
    }

    /**
     * Execute the main Kod query without caching
     */
    protected function executeKodQuery(): KodData|string
    {
        $model = KodModel::withoutGlobalScope('owner')
            ->with([
                'preset:id,prefix,suffix,sub',
                'action:id,kod_id,action_type_id,value,message,name,is_active',
                'action.type:id,key,protocol,action',
            ])
            ->select([
                'id',
                'user_id',
                'kod',
                'sub',
                'country',
                'name',
                'desc',
                'is_active',
                'is_secure',
                'is_test',
                'is_premium',
                'passcode',
                'password',
                'preset_id',
                'parent_id',  // Added parent_id for KodData
            ])
            ->where(function ($query): void {
                if (! is_null($this->theSub)) {
                    $query->where('kods.sub', $this->theKod.'/'.$this->theSub);
                } else {
                    $query->where('kod', $this->theKod)
                        ->whereNull('parent_id');
                }
            })
            ->where('country', $this->country)
            ->first();

        return $model ? KodData::fromModel($model) : 'cached_null';
    }

    /**
     * Creates or updates a log entry for the Kod usage, returning the log ID.
     */
    protected function createOrUpdateLog(array $data, ?string $logId = null): string
    {
        $cookieData = Cookie::has('kde') ? json_decode(Cookie::get('kde'), true) : [];

        $firstKodId = $cookieData['first_kod_id'] ?? null;
        $firstKodAt = $cookieData['first_kod_at'] ?? null;
        $lastKodId = $cookieData['last_kod_id'] ?? null;
        $lastKodAt = $cookieData['last_kod_at'] ?? null;

        // Base info for the log
        $baseData = [
            'kod_id' => $this->kod?->id,
            'session_id' => $this->getLogSessionIdWithChanges(),
            'kod' => $this->inputKod,
            'is_active' => $this->kod?->is_active,
            'is_secure' => $this->kod?->is_secure,
            'referer' => request()->headers->get('referer'),
            'is_hub' => Str::startsWith($this->inputKod, '@'),
            'first_kod_id' => $firstKodId,
            'first_kod_at' => $firstKodAt,
            'last_kod_id' => $lastKodId,
            'last_kod_at' => $lastKodAt,
        ];

        // If this Kod isn't a hub code and has action data, record the action type and value.
        if (! Str::startsWith($this->inputKod, '@') &&
            $this->kod instanceof KodData && $this->kod->action) {
            $baseData['action_id'] = $this->kod->action->id;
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
        }
        // If no log ID is provided, create a new log
        $log = KodLog::create($data);

        return $log->id;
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
                if (! Str::startsWith($this->inputKod, '@') && ! request()->has('web')) {
                    $mainDomain = config('filament.domain');
                    $referrer = request()->header('Referer');
                    // Check if referrer exists and is a subdomain of main domain (but not the main domain itself)
                    $isSubdomain = $referrer && Str::contains($referrer, $mainDomain) && ! Str::is("https://{$mainDomain}/*", $referrer) && ! Str::is("http://{$mainDomain}/*", $referrer);

                    if (! $isSubdomain) {
                        $method = request()->has('qr') ? 'qr' : (request()->has('image') ? 'image' : 'link');
                        $logId = $this->createOrUpdateLog(['accessed_at' => now(), 'method' => $method]);
                        Cache::put($cacheKey, $logId, now()->addHours(2));
                    }
                }
                break;
        }

        return $logId;
    }

    /**
     * Builds a URL from the Kod action logic and either redirects or dispatches for client-side handling.
     *
     * @throws Throwable
     */
    protected function doRedirectToUrl(): void
    {
        if (! $this->kod->action || ! isset($this->kod->action->type)) {
            return;
        }

        $actionParserClass = new ActionTypeParser($this->kod->action->type->action)();
        $this->goToUrl = $actionParserClass::goToUrl($this->kod);

        // If direct link and an HTTP URL, do a server-side redirect immediately.
        if ($this->directLink && Str::startsWith($this->goToUrl, 'http')) {
            $this->redirect($this->goToUrl, true);

            return;
        }

        // Otherwise, let the front-end handle the redirect.
        $this->dispatch('goToUrl', $this->goToUrl, $this->kod->action->type->action);
    }

    /**
     * This is specific handling open Open Webpage Action Type
     *
     * @throws Throwable
     */
    protected function doRedirectToSelf(): void
    {
        if ($this->directLink) {
            return;
        }

        $this->goToUrl = config('app.url').'/'.$this->inputKod.'/?web';

        // Let the front-end handle the redirect.
        $this->dispatch('goToUrl', $this->goToUrl, $this->kod->action->type->action);
    }

    /**
     * Displays a modal for "modal" action type Kods.
     */
    protected function doDisplayModal(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }
}
