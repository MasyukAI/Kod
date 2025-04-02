<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Hub as HubModel;
use App\Models\HubZone;
use App\Models\Kod as KodModel;
use App\Models\KodLog;
use App\Services\ActionTypeParser;
use App\Traits\HasLogSession;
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
        $cacheKey = sprintf('h_%s$%s', $this->country, $this->parsedKod);

        // Check if we have a cached result
        $cached = Cache::get($cacheKey);

        if ($cached === 'cached_null') {
            $this->hubs = null;

            return;
        }

        if ($cached instanceof Collection) {
            $this->hubs = $cached;

            // If it's a test kod but user isn't authorized, return null
            if ($this->hubs->isNotEmpty() && $this->hubs[0]['is_test'] &&
                (! auth()->check() || $this->hubs[0]['user_id'] !== auth()->id())) {
                $this->hubs = null;

                return;
            }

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
                    ->where('subs.is_active', true);
            })
            ->leftJoin('actions', function ($join): void {
                $join->on('subs.id', '=', 'actions.kod_id')
                    ->where('actions.is_active', true);
            })
            ->leftJoin('action_types', 'actions.action_type_id', '=', 'action_types.id')
            ->leftJoin('media', function ($join): void {
                $join->on('kods.id', '=', 'media.model_id')
                    ->where('media.model_type', KodModel::class)
                    ->where('media.collection_name', 'LIKE', 'hub-logos-%');
            })
            ->select([
                'kods.id as kodId',
                'kods.user_id',
                'kods.desc',
                'kods.is_active',
                'kods.is_test',
                'kods.company_id',
                'subs.preset_id',
                'hubs.sort',
                'subs.kod as sub',
                'subs.name as name',
                'actions.value',
                'action_types.action as action',
                'media.id as media_id',
                'media.collection_name',
                'media.file_name',
                'media.updated_at as media_updated_at',
            ])
            ->whereNull('kods.parent_id')
            ->where('kods.country', $this->country)
            ->whereNotNull('kods.id')
            ->orderBy('hubs.sort')
            ->get();

        if ($result->isNotEmpty()) {
            // Check test kod authorization
            if ($result[0]['is_test'] &&
                (! auth()->check() || $result[0]['user_id'] !== auth()->id())) {
                $this->hubs = null;
                Cache::put($cacheKey, 'cached_null', now()->addDays(7));

                return;
            }

            // Found authorized hubs
            $this->hubs = $this->addLogoName($result);
            Cache::put($cacheKey, $this->hubs, now()->addDays(7));

            // Load the hub zone data for the primary kod
            $primaryKodId = $this->hubs[0]['kodId'];
            $this->hubZone = HubZone::where('kod_id', $primaryKodId)->first();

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
            ->leftJoin('media', function ($join): void {
                $join->on('kods.id', '=', 'media.model_id')
                    ->where('media.model_type', KodModel::class)
                    ->where('media.collection_name', 'LIKE', 'hub-logos-%');
            })
            ->select([
                'kods.*',
                'media.id as media_id',
                'media.collection_name',
                'media.file_name',
                'media.updated_at as media_updated_at',
            ])
            ->first();

        if ($kod) {
            // Single Kod result => create a 'hub' object artificially
            $this->hubs = collect([
                new HubModel([
                    'kodId' => $kod->id,
                    'desc' => $kod->desc,
                    'is_active' => $kod->is_active,
                    'user_id' => $kod->user_id,
                    'company_id' => $kod->company_id,
                ]),
            ]);
            Cache::put($cacheKey, $this->hubs, now()->addDays(7));
            // Load the hub zone data for the primary kod
            if ($this->hubs->isNotEmpty()) {
                $primaryKodId = $this->hubs[0]['kodId'];
                $this->hubZone = HubZone::where('kod_id', $primaryKodId)->first();
            }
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
                $classWithNamespace = new ActionTypeParser($item['action'])();
                $item['logo'] = $classWithNamespace::logo($item);
            }

            return $item;
        });
    }

    /**
     * Build or retrieve the logo/image URL for the current kod.
     */
    protected function buildImageUrl(string $kodId, string $mode): string
    {
        if (! $this->hubs || $this->hubs->isEmpty()) {
            return Storage::url($mode === 'dark' ? 'ui/logo-dark.png' : 'ui/logo.png');
        }

        $kod = $this->hubs->first(fn ($item) => $item['kodId'] === $kodId);

        if ($kod &&
            $kod['collection_name'] === 'hub-logos-'.$mode &&
            $kod['media_id']) {
            return Storage::url("kods/{$kodId}/hub-logos/{$kod['file_name']}")
                .'?v='.$kod['media_updated_at'];
        }

        return Storage::url($mode === 'dark' ? 'ui/logo-dark.png' : 'ui/logo.png');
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
            $property = mb_strtolower((string) $property);

            $css .= "$property: $value; ";
        }

        return $css;
    }
}
