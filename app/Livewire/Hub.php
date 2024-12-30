<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\KodLog;
use App\Models\KodLogSession;
use App\Services\ActionTypeParser;
use Browser;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Stevebauman\Location\Facades\Location;

#[Layout('components.layouts.hub')]
final class Hub extends Component
{
    public $hubs;

    public string $imageUrl;

    #[Validate('max:36|regex:/^[a-zA-Z0-9~._\/-]+$/')]
    public string $inputKod;

    #[Locked]
    public $logId;

    protected ?string $theKod = null;

    protected ?string $country = null;

    public function mount($inputKod): void
    {
        $sanitizedInputKod = $this->sanitize($inputKod);

        if ($sanitizedInputKod === $inputKod) {
            $this->inputKod = $inputKod;
        } else {
            redirect('/'.$this->inputKod)->with('from', 'hub');

            return;
        }

        if (! empty($this->inputKod)) {

            $this->validate();

            if (str_contains($this->inputKod, '/')) {
                $parts = explode('/', $this->inputKod);

                if (count($parts) === 2) {
                    if (Str::length($parts[0]) === 2) {
                        [$this->country, $this->theKod] = $parts;
                    } else {
                        redirect('/'.$this->inputKod)->with('from', 'hub');

                        return;
                    }
                } elseif (count($parts) >= 3) {
                    redirect('/'.$this->inputKod)->with('from', 'hub');

                    return;
                }
            } else {
                $this->theKod = $this->inputKod;
            }

            $this->query();
        }

        // Only log if the user did not come from 'kod'
        if (session('from') !== 'kod') {
            $method = request()->has('qr') ? 'qr' : 'link';

            $logId = $this->log(['accessed_at' => now(), 'method' => $method]);

            Cache::put(Session::getId().'@'.$this->inputKod, $logId, now()->addHours(2));
        }

        if (is_null($this->hubs)) {
            redirect('/'.$this->inputKod)->with('from', 'hub');

            return;
        }

        // Redirect if not active
        if (! $this->hubs[0]->is_active) {
            redirect('/'.$this->inputKod)->with('from', 'hub');

            return;
        }

        // Redirect if secured and user is not from 'kod'
        if ($this->hubs[0]->is_secure && session('from') !== 'kod') {
            redirect('/'.$this->inputKod)->with('from', 'hub');

            return;
        }

        $endpoint = config('filesystems.disks.spaces.url').'/';

        $logo = 'hub-logos';

        if ($this->country) {
            $logo .= '/'.$this->country;
        }

        if (Str::startsWith($this->theKod, 'kod') || Str::endsWith($this->theKod, 'kod')) {
            $position = Str::startsWith($this->theKod, 'kod') ? 3 : 0;
            $logo .= '/kod/'.Str::lower(Str::substr($this->theKod, $position, 1)).'/'.$this->theKod;
        } else {
            $logo .= '/'.Str::lower(Str::substr($this->theKod, 0, 1)).'/'.$this->theKod;
        }

        try {
            $fileExists = Storage::disk('spaces')->exists($logo);
        } catch (Exception $exception) {
            $fileExists = false;
        }

        $img = $this->hubs[0]['theme'] === null ? 'images/ui/logo-dark.png' : 'images/ui/logo.png';

        $version = Cache::get('hl-'.$this->hubs[0]['kodId']);

        $this->imageUrl = $fileExists ? $endpoint.$logo.'?v='.$version : Storage::url($img);

        if (isset($logId)) {
            Cache::forget(Session::getId().$this->inputKod);
        }
    }

    protected function sanitize(string $inputKod): string
    {
        return preg_replace('/[^a-zA-Z0-9~._\/-]/', '', $inputKod);
    }

    protected function query(): void
    {
        $cacheKey = 'h_'.$this->country.'$'.$this->theKod;

        if ($this->inputKod === 'flush') {
            Cache::flush();
        }

        $this->hubs = Cache::get($cacheKey);

        if (is_null($this->hubs)) {
            // Query the database
            $result = \App\Models\Hub::leftJoin('kods', function ($join) {
                $join->on('kods.id', '=', 'hubs.kod_id')
                    ->where('kods.kod', $this->theKod);
            })
                ->leftJoin('kods as subs', function ($join) {
                    $join->on('hubs.sub_id', '=', 'subs.id')
                        ->where('kods.kod', $this->theKod);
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
                ->orderBy('hubs.sort')
                ->get();

            if (! $result->isEmpty()) {
                // Result found
                $this->hubs = $this->addLogoName($result);
                Cache::put($cacheKey, $this->hubs, now()->addDays(7));
            } else {
                // Handle case where result is empty
                $kod = \App\Models\Kod::withoutGlobalScope('owner')
                    ->where('kod', $this->theKod)
                    ->whereNull('parent_id')
                    ->where('country', $this->country)
                    ->first();

                if ($kod) {
                    $this->hubs = collect([
                        new \App\Models\Hub([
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
                    // Cache placeholder for null
                    Cache::put($cacheKey, 'cached_null', now()->addDays(7));
                    $this->hubs = null;
                }
            }
        } elseif ($this->hubs === 'cached_null') {
            $this->hubs = null;
        }
    }

    protected function addLogoName(Collection $result): Collection
    {
        $result->transform(function ($item) {
            if ($item['preset_id']) {
                $item['logo'] = $item['sub'];
            } else {
                $classWithNamespace = (new ActionTypeParser($item['action']))();
                $item['logo'] = $classWithNamespace::logo($item);
            }

            return $item;
        });

        return $result;
    }

    protected function log(array $data = [], $logId = null): string
    {
        $kodLogSession = $this->logSession();

        // Prepare base data
        $baseData = [
            'kod_id' => $this->hubs[0]['kodId'] ?? null,
            'session_id' => $kodLogSession->id,
            'kod' => '@'.$this->inputKod,
            'is_hub' => true,
            'is_active' => $this->hubs[0]['is_active'] ?? null,
            'is_secure' => $this->hubs[0]['is_secure'] ?? null,
            'referer' => request()->headers->get('referer'),
        ];

        // Merge with additional data
        $data = array_merge($baseData, $data);

        $log = KodLog::updateOrCreate(['id' => $logId], $data);

        return $log->id;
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

        return Auth::id();
    }
}
