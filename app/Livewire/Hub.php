<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Hub as HubModel;
use App\Models\Kod as KodModel;
use App\Models\KodLog;
use App\Models\KodLogSession;
use App\Services\ActionTypeParser;
use Exception;
use hisorange\BrowserDetect\Facade as Browser;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Stevebauman\Location\Facades\Location;

#[Layout('components.layouts.hub')]
final class Hub extends Component
{
    public ?Collection $hubs = null;

    /**
     * @var string The URL for the displayed image/logo.
     */
    public string $imageUrl = '';

    /**
     * @var string The raw input from the user (e.g., 'US/kod123').
     *
     * Livewire validation: maximum of 36 characters, alphanumeric, and limited special chars.
     */
    #[Validate('max:36|regex:/^[a-zA-Z0-9~._\/-]+$/')]
    public string $inputKod = '';

    /**
     * @var mixed Used internally for logging; do not mutate directly.
     */
    #[Locked]
    public mixed $logId = null;

    /**
     * @var string|null The parsed kod from (e.g., 'kod123').
     */
    protected ?string $parsedKod = null;

    /**
     * @var string|null The parsed country from (e.g., 'US').
     */
    protected ?string $country = null;

    /**
     * Livewire mount method. Called when the component is initialized.
     */
    public function mount(string $inputKod): void
    {
        // 1) Sanitize incoming kod
        $sanitizedInputKod = $this->sanitize($inputKod);

        // If sanitizing changes it, redirect immediately
        if ($sanitizedInputKod !== $inputKod) {
            redirect('/'.$sanitizedInputKod)->with('from', 'hub');

            return;
        }

        // 2) Validate the sanitized kod against the Livewire rules
        $this->inputKod = $sanitizedInputKod;
        if (! empty($this->inputKod)) {
            $this->validate();
        }

        // 3) Parse and/or redirect if the format is invalid
        if (! $this->parseKodInput()) {
            $this->logAndCache();
            redirect('/'.$this->inputKod)->with('from', 'hub');

            return;
        }

        // 4) Query data & log with kod data
        $this->query();
        $this->logAndCache();

        // 5) If no hubs found, redirect
        if (is_null($this->hubs)) {
            redirect('/'.$this->inputKod)->with('from', 'hub');

            return;
        }

        // 6) Check if the kod is active
        if (! $this->hubs[0]->is_active) {
            redirect('/'.$this->inputKod)->with('from', 'hub');

            return;
        }

        // 7) Check if the kod is secure (and user is not from 'kod')
        if ($this->hubs[0]->is_secure && session('from') !== 'kod') {
            redirect('/'.$this->inputKod)->with('from', 'hub');

            return;
        }

        // 8) Compute the image/logo URL
        $this->imageUrl = $this->buildImageUrl($this->hubs[0]['kodId']);

        // 9) Clean up any old log session cache
        if (isset($logId)) {
            Cache::forget(Session::getId().$this->inputKod);
        }
    }

    /**
     * Log the visit and cache the log ID.
     */
    protected function logAndCache(): void
    {
        if (session('from') !== 'kod') {
            $method = request()->has('qr') ? 'qr' : 'link';
            $logId = $this->log(['accessed_at' => now(), 'method' => $method]);
            Cache::put(Session::getId().'@'.$this->inputKod, $logId, now()->addHours(2));
        }
    }

    /**
     * Sanitize the given kod input to allow only alphanumeric, tilde, dot,
     * underscore, slash, or hyphen characters.
     */
    protected function sanitize(string $inputKod): string
    {
        return preg_replace('/[^a-zA-Z0-9~._\/-]/', '', $inputKod) ?? '';
    }

    /**
     * Parse $this->inputKod for optional country code, e.g. "US/kod123".
     *
     * @return bool True if parsing was successful (or if no parsing needed), false otherwise.
     */
    protected function parseKodInput(): bool
    {
        if (Str::contains($this->inputKod, '/')) {
            $parts = explode('/', $this->inputKod);
            // e.g. ['US', 'kod123'] = 2 parts
            if (count($parts) === 2) {
                if (Str::length($parts[0]) === 2) {
                    [$this->country, $this->parsedKod] = $parts;
                } else {
                    // The first part is not a 2-char country code
                    return false;
                }
            } else {
                // e.g. "US/kod/extra" => 3 or more parts, not valid for hub
                return false;
            }
        } else {
            // No slash => entire string is the kod
            $this->parsedKod = $this->inputKod;
        }

        return true;
    }

    /**
     * Query the database (or cache) for the given kod/country combination,
     * populating $this->hubs.
     */
    protected function query(): void
    {
        // If user typed "flush", flush entire cache (DEV usage)
        if ($this->inputKod === 'flush') {
            Cache::flush();
        }

        //        $cacheKey = sprintf('h_%s$%s', $this->country, $this->parsedKod);
        $cacheKey = sprintf('h_%s$%s', $this->country, $this->parsedKod);

        if (auth()->check()) {
            $cacheKey .= '$'.auth()->id();
        }

        // Check cache
        $cached = Cache::get($cacheKey);

        // If cache says "cached_null", we have no hubs
        if ($cached === 'cached_null') {
            $this->hubs = null;

            return;
        }

        // If we actually have a collection cached, use it
        if ($cached instanceof Collection) {
            $this->hubs = $cached;

            return;
        }

        // Otherwise, attempt a fresh DB query
        $result = HubModel::leftJoin('kods', 'kods.id', '=', 'hubs.kod_id')
            ->where('kods.kod', $this->parsedKod)
            ->leftJoin('kods as subs', function ($join) {
                $join->on('hubs.sub_id', '=', 'subs.id')
                    ->where('subs.is_active', true) // Ensure the sub is active
                    ->whereNull('subs.deleted_at'); // Ensure the sub is not deleted
            })
            ->leftJoin('actions', function ($join) {
                $join->on('subs.id', '=', 'actions.kod_id')
                    ->where('actions.is_active', true)
                    ->whereNull('actions.deleted_at');
            })
            ->leftJoin('action_types', 'actions.action_type_id', '=', 'action_types.id')
            ->select([
                'kods.id as kodId',
                'kods.user_id',
                'kods.is_active',
                'kods.is_secure',
                'kods.company_id',
                'kods.theme',
                'subs.preset_id',
                'hubs.sort',
                'subs.kod as sub',
                'subs.name as name',
                'actions.value',
                'action_types.action as action',
            ])
            ->whereNull('kods.parent_id')
            ->where('kods.country', $this->country)
            ->whereNotNull('kods.id')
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
            ->orderBy('hubs.sort')
            ->get();

        if ($result->isNotEmpty()) {
            // Found hubs
            $this->hubs = $this->addLogoName($result);
            Cache::put($cacheKey, $this->hubs, now()->addDays(7));

            return;
        }

        // If no hubs, check if there's a single Kod with no subs
        $kod = KodModel::withoutGlobalScope('owner')
            ->where('kod', $this->parsedKod)
            ->whereNull('parent_id')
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
            ->first();

        if ($kod) {
            // Single Kod result => create a 'hub' object artificially
            $this->hubs = collect([
                new HubModel([
                    'kodId' => $kod->id,
                    'theme' => $kod->theme,
                    'is_active' => $kod->is_active,
                    'is_secure' => $kod->is_secure,
                    'user_id' => $kod->user_id,
                    'company_id' => $kod->company_id,
                ]),
            ]);
            Cache::put($cacheKey, $this->hubs, now()->addDays(7));
        } else {
            // No result => store 'cached_null'
            $this->hubs = null;
            Cache::put($cacheKey, 'cached_null', now()->addDays(7));
        }
    }

    /**
     * Mutate the query result to add a 'logo' field.
     */
    protected function addLogoName(Collection $result): Collection
    {
        return $result->transform(function ($item) {
            if ($item['preset_id']) {
                // Sub Kod has a preset => use the sub KOD itself as logo
                $item['logo'] = $item['sub'];
            } else {
                // Ensure $item['action'] is a string
                if (empty($item['action'])) {
                    throw new InvalidArgumentException('Action is missing or null for item: '.json_encode($item));
                }

                // Dynamically fetch an action type parser to compute the logo
                $classWithNamespace = (new ActionTypeParser($item['action']))();
                $item['logo'] = $classWithNamespace::logo($item);
            }

            return $item;
        });
    }

    /**
     * Build or retrieve the logo/image URL for the current kod.
     *
     * @param  mixed  $kodId  The internal Kod ID.
     */
    protected function buildImageUrl(mixed $kodId): string
    {
        $endpoint = config('filesystems.disks.spaces.url').'/';
        $logoPath = 'hub-logos';

        // If we have a country code, nest that
        if ($this->country) {
            $logoPath .= '/'.$this->country;
        }

        // Determine the subfolder path (kod-specific)
        if (Str::startsWith($this->parsedKod, 'kod')) {
            // e.g. "kod123" => start at index 3 => '1'
            $character = Str::substr($this->parsedKod, 3, 1);
            $logoPath .= '/kod/'.Str::lower($character).'/'.$this->parsedKod;
        } elseif (Str::endsWith($this->parsedKod, 'kod')) {
            // e.g. "abcKod" => index is length - 3 => 'abc'
            $character = Str::substr($this->parsedKod, 0, 1);
            $logoPath .= '/kod/'.Str::lower($character).'/'.$this->parsedKod;
        } else {
            // e.g. "abc123" => use first character as directory
            $logoPath .= '/'.Str::lower(Str::substr($this->parsedKod, 0, 1)).'/'.$this->parsedKod;
        }

        try {
            $fileExists = Storage::disk('spaces')->exists($logoPath);
        } catch (Exception) {
            $fileExists = false;
        }

        $fallback = $this->hubs[0]['theme'] === null ? 'images/ui/logo-dark.png' : 'images/ui/logo.png';

        // Attempt to fetch version from cache
        $version = Cache::get('hl-'.$kodId, '1');

        // If file exists on Spaces, append ?v=xxx to use correct cached version
        return $fileExists
            ? $endpoint.$logoPath.'?v='.$version
            : Storage::url($fallback);
    }

    /**
     * Log basic data about the current request and usage.
     */
    protected function log(array $data = [], ?string $logId = null): string
    {
        // 1. get the KodLogSession ID (cached in DB only if changed)
        $kodLogSessionId = $this->getLogSessionIdWithChanges();

        // 2. Merge with your base data (only do this if $this->hubs isn't empty)
        $baseData = [
            'kod_id' => $this->hubs[0]['kodId'] ?? null,
            'session_id' => $kodLogSessionId,
            'kod' => '@'.$this->inputKod,
            'is_hub' => true,
            'is_active' => $this->hubs[0]['is_active'] ?? null,
            'is_secure' => $this->hubs[0]['is_secure'] ?? null,
            'referer' => request()->headers->get('referer'),
        ];

        // Combine with whatever additional fields you pass in $data
        $insertData = array_merge($baseData, $data);

        // If $logId is null => create a new row (no SELECT needed)
        if (! $logId) {
            $log = KodLog::create($insertData);

            return $log->id;
        }

        // Attempt to update directly
        $updated = KodLog::where('id', $logId)->update($insertData);

        // If no rows were updated, handle the fallback
        if (! $updated) {
            $log = KodLog::create($insertData);

            return $log->id;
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
     * Get reference ID for logging, typically the authenticated user's ID.
     */
    protected function getRefId(): ?string
    {
        return Auth::id();
    }
}
