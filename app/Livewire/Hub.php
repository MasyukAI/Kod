<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Hub as HubModel;
use App\Models\HubZone;
use App\Models\Kod as KodModel;
use App\Models\KodLog;
use App\Services\ActionTypeParser;
use App\Traits\HasLogSession;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.hub')]
final class Hub extends Component
{
    use HasLogSession;

    public ?Collection $hubs = null;

    /**
     * @var string|null The URL for the displayed light logo.
     */
    public ?string $lightLogoUrl = null;

    /**
     * @var string|null The URL for the displayed dark logo.
     */
    public ?string $darkLogoUrl = null;

    /**
     * @var string The raw input from the user (e.g., 'US/kod123').
     *
     * Livewire validation: maximum of 36 characters, alphanumeric, and limited special chars.
     */
    #[Validate('max:36|regex:/^[a-zA-Z0-9~._\/-]+$/')]
    public string $inputKod = '';

    /**
     * @var string|null Used internally for logging; do not mutate directly.
     */
    #[Locked]
    public ?string $logId = null;

    public ?HubZone $hubZone = null;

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
        if ($this->inputKod !== '' && $this->inputKod !== '0') {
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
        $logId = $this->logAndCache();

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
        $this->lightLogoUrl = $this->buildImageUrl($this->hubs[0]['kodId'], 'light');
        $this->darkLogoUrl = $this->buildImageUrl($this->hubs[0]['kodId'], 'dark');

        // 9) Clean up any old log session cache
        if (isset($logId)) {
            Cache::forget(Session::getId().$this->inputKod);
        }
    }

    /**
     * Log the visit and cache the log ID.
     */
    protected function logAndCache(): ?string
    {
        if (session('from') !== 'kod') {
            $method = request()->has('qr') ? 'qr' : 'link';
            $logId = $this->log(['accessed_at' => now(), 'method' => $method]);
            Cache::put(Session::getId().'@'.$this->inputKod, $logId, now()->addHours(2));

            return $logId;
        }

        return null;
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

        // Check if we have a cached result
        $cached = Cache::get($cacheKey);

        // If cache says "cached_null", we have no hubs
        if ($cached === 'cached_null') {
            $this->hubs = null;

            return;
        }

        // If we actually have a collection cached, use it
        if ($cached instanceof Collection) {
            $this->hubs = $cached;

            // Load the hub zone data for the primary kod
            if ($this->hubs->isNotEmpty()) {
                $primaryKodId = $this->hubs[0]['kodId'];
                $this->hubZone = HubZone::where('kod_id', $primaryKodId)->first();
            }

            return;
        }

        // Otherwise, attempt a fresh DB query
        $result = HubModel::leftJoin('kods', 'kods.id', '=', 'hubs.kod_id')
            ->where('kods.kod', $this->parsedKod)
            ->leftJoin('kods as subs', function ($join): void {
                $join->on('hubs.sub_id', '=', 'subs.id')
                    ->where('subs.is_active', true); // Ensure the sub is not deleted
            })
            ->leftJoin('actions', function ($join): void {
                $join->on('subs.id', '=', 'actions.kod_id')
                    ->where('actions.is_active', true);
            })
            ->leftJoin('action_types', 'actions.action_type_id', '=', 'action_types.id')
            ->select([
                'kods.id as kodId',
                'kods.user_id',
                'kods.is_active',
                'kods.is_secure',
                'kods.company_id',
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
            ->when(! auth()->check(), function ($query): void {
                // Guests only see non-test Kods
                $query->where('kods.is_test', false);
            }, function ($query): void {
                // Auth users see their own or non-test Kods
                $query->where(function ($subQuery): void {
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

            // Load the hub zone data for the primary kod
            if ($this->hubs->isNotEmpty()) {
                $primaryKodId = $this->hubs[0]['kodId'];
                $this->hubZone = HubZone::where('kod_id', $primaryKodId)->first();
            }

            return;
        }

        // If no hubs, check if there's a single Kod with no subs
        $kod = KodModel::withoutGlobalScope('owner')
            ->where('kod', $this->parsedKod)
            ->whereNull('parent_id')
            ->where('country', $this->country)
            ->when(! auth()->check(), function ($query): void {
                // Guests only see non-test Kods
                $query->where('kods.is_test', false);
            }, function ($query): void {
                // Auth users see their own or non-test Kods
                $query->where(function ($subQuery): void {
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
                throw_if(empty($item['action']), new InvalidArgumentException('Action is missing or null for item: '.json_encode($item)));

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
     * @param  string  $kodId  The internal Kod ID.
     */
    protected function buildImageUrl(string $kodId, string $mode): ?string
    {
        $disk = app()->isProduction() ? 'cloud' : 'public';
        $endpoint = config('filesystems.disks.'.$disk.'.url').'/';
        $logoPath = 'hub-logos-'.$mode;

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
            $disk = app()->isProduction() ? 'cloud' : 'public';
            $fileExists = Storage::disk($disk)->exists($logoPath);
        } catch (Exception) {
            $fileExists = false;
        }

        // Attempt to fetch version from cache
        $version = Cache::get('hl-'.$kodId, '1');

        // If file exists on Spaces, append ?v=xxx to use correct cached version
        return $fileExists
            ? $endpoint.$logoPath.'?v='.$version
            : null;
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
     * Generate CSS from the styles array.
     */
    protected function generateCssFromStyles(array $styles): string
    {
        $css = '';

        foreach ($styles as $property => $value) {
            // Convert camelCase to kebab-case for CSS properties
            $property = preg_replace('/([a-z])([A-Z])/', '$1-$2', $property);
            $property = mb_strtolower($property);

            $css .= "{$property}: {$value}; ";
        }

        return $css;
    }
}
