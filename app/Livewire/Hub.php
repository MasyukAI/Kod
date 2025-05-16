<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Data\HubData;
use App\Models\Kod as KodModel;
use App\Models\KodLog;
use App\Traits\HasLogSession;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.hub')]
final class Hub extends Component
{
    use HasLogSession;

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

    public ?HubData $kod = null;

    /**
     * Flag to ensure hub reload is attempted only once per component lifecycle.
     */
    public bool $hubReloadAttempted = false;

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

        // 5) If no kod found, redirect
        if (is_null($this->kod)) {
            redirect('/'.$this->inputKod)->with('from', 'hub');

            return;
        }

        // 6) Check if the kod is active
        if (! $this->kod->is_active) {
            redirect('/'.$this->inputKod)->with('from', 'hub');

            return;
        }

        // 8) Compute the image/logo URL
        $this->lightLogoUrl = $this->buildImageUrl('light');
        $this->darkLogoUrl = $this->buildImageUrl('dark');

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
     * populating $this->kod.
     */
    protected function query(): void
    {
        $cacheKey = sprintf('h_%s$%s', $this->country, $this->parsedKod);

        $kod = Cache::remember(
            $cacheKey,
            now()->addDay(),
            function () {
                $model = KodModel::withoutGlobalScope('owner')
                    ->select([
                        'id',
                        'desc',
                        'is_active',
                        'is_test',
                        'user_id',
                        'kod',
                        'country',
                    ])
                    ->whereNull('parent_id')
                    ->where([
                        ['kod', $this->parsedKod],
                        ['country', $this->country],
                    ])
                    ->with([
                        // Hub: only load necessary fields for the subs with their relations
                        'hub' => fn ($q) => $q
                            ->select([
                                'kods.id', 
                                'kods.kod',
                                'kods.sub', 
                                'kods.name', 
                                'kods.parent_id',
                                'kods.preset_id'
                            ])
                            ->orderBy('hubs.sort')
                            ->with([
                                'preset' => fn ($q) => $q->select(['id', 'sub']), // Always eager load preset
                                'action' => fn ($q) => $q
                                    ->select(['id', 'kod_id', 'action_type_id', 'is_active', 'value'])
                                    ->where('is_active', true)
                                    ->with(['type' => fn ($q) => $q->select(['id', 'action'])])
                            ]),

                        // Media: only the two logo collections + minimal required fields
                        'media' => fn ($q) => $q
                            ->select(['model_id', 'file_name', 'updated_at', 'collection_name'])
                            ->whereIn('collection_name', ['hub-logos-light', 'hub-logos-dark']),

                        // HubZone: only select the fields used in the blade template
                        'hubZone' => fn ($q) => $q->select([
                            'kod_id', 
                            'is_avatar', 
                            'header', 
                            'footer', 
                            'show_header', 
                            'show_footer',
                            'styles'
                        ]),
                    ])
                    ->first();
                
                return $model ? HubData::fromModel($model) : 'cached_null';
            }
        );

        // Handle "not found" or unauthorized test-Kod cases
        if ($kod === 'cached_null') {
            $this->kod = null;
            return;
        }

        // Handle unauthorized test-Kod cases
        if ($kod->is_test && (auth()->guest() || $kod->user_id !== auth()->id())) {
            $this->kod = null;
            return;
        }

        $this->kod = $kod;
    }

    /**
     * Build or retrieve the logo/image URL for the current kod.
     */
    protected function buildImageUrl(string $mode): string
    {
        if (isset($this->kod->media[$mode])) {
            return Storage::url('kods/'.$this->kod->id.'/hub-logos/'.$mode.'?v='.$this->kod->media[$mode]->updated_at->timestamp);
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

        // 2. Merge with your base data (only do this if $this->kod isn't empty)
        $baseData = [
            'kod_id' => $this->kod?->id,
            'session_id' => $kodLogSessionId,
            'kod' => '@'.$this->inputKod,
            'is_hub' => true,
            'is_active' => $this->kod?->is_active,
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

    /**
     * Attempt to reload the hub data, if not already attempted in this lifecycle.
     */
    public function attemptHubReload(): void
    {
        if ($this->hubReloadAttempted) {
            return;
        }

        $this->hubReloadAttempted = true;

        // Re-run the query and re-validate the data
        $this->query();

        if ($this->kod) {
            $this->validate();
        }
    }
}
