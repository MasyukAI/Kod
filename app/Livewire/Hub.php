<?php

namespace App\Livewire;

use App\Models\KodAccess;
use App\Services\ActionTypeParser;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.hub')]
class Hub extends Component
{
    public $hubs;

    public string $imageUrl;

    #[Validate('max:71|regex:/^[a-zA-Z0-9~._\/-]+$/')]
    public string $inputKod;

    protected ?string $theKod = null;

    protected ?string $country = null;

    public function mount($inputKod): void
    {
        $sanitizedInputKod = $this->sanitize($inputKod);

        if ($sanitizedInputKod === $inputKod) {
            $this->inputKod = $inputKod;
        } else {
            redirect('/Invalid%20Hub');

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
                        redirect('/Invalid%20Hub');

                        return;
                    }
                } elseif (count($parts) >= 3) {
                    redirect('/Invalid%20Hub');

                    return;
                }
            } else {
                $this->theKod = $this->inputKod;
            }

            $this->query();
        }

        if (is_null($this->hubs)) {
            redirect('/Invalid%20Hub');

            return;
        }

        $endpoint = 'https://kod.sgp1.digitaloceanspaces.com/';

        if ($this->country) {
            $logo = 'logo/'.$this->country.'/'.Str::lower(Str::substr($this->theKod, 0, 1)).'/'.$this->theKod;
        } else {
            $logo = 'logo/'.Str::lower(Str::substr($this->theKod, 0, 1)).'/'.$this->theKod;
        }

        $fileExists = Storage::disk('spaces')->exists($logo);

        $img = $this->hubs[0]['theme'] === null ? 'storage/images/logo.png' : 'storage/images/logo-whitebg.png';

        $version = Cache::get('hl-'.$this->hubs[0]['kodId']);

        $this->imageUrl = $fileExists ? $endpoint.$logo.'?v='.$version : asset($img);

        $this->logAccess();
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
        Cache::flush();
        $this->hubs = Cache::get($cacheKey);

        //        dd($this->hubs);

        if (is_null($this->hubs)) {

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
                ->where('kods.is_active', true)
                ->orderBy('hubs.sort')
                ->get();

            if (! $result->isEmpty()) {
                $this->hubs = $this->addLogoName($result);
                Cache::put($cacheKey, $this->hubs, now()->addDays(7));
            } else {
                $kod = \App\Models\Kod::withoutGlobalScope('user')
                    ->where('kod', $this->theKod)
                    ->whereNull('parent_id')
                    ->where('country', $this->country)
                    ->where('is_active', true)
                    ->first();
                if ($kod) {
                    $this->hubs = new Collection;
                    $this->hubs->push(['kodId' => $kod->id, 'theme' => $kod->theme]);
                    Cache::put($cacheKey, $this->hubs, now()->addDays(7));
                } else {
                    Cache::put($cacheKey, 'NULL', now()->addDays(7));
                }
            }

        } elseif ($this->hubs === 'NULL') {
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

    protected function logAccess(): void
    {
        $isValid = $this->hubs !== null && ! empty($this->hubs[0]['kodId']);

        // Determine the access method (e.g., 'hub')
        $accessMethod = 'hub';

        // Get affiliate_id if present
        //        $affiliateId = null;
        //        $affiliateCode = request()->query('aff');
        //
        //        if ($affiliateCode) {
        //            $affiliate = Affiliate::where('affiliate_code', $affiliateCode)->first();
        //            if ($affiliate) {
        //                $affiliateId = $affiliate->id;
        //                // Store affiliate_id in session for future requests
        //                session(['affiliate_id' => $affiliateId]);
        //            }
        //        } else {
        //            // Check if affiliate_id is stored in session
        //            $affiliateId = session('affiliate_id');
        //        }

        // Create access log
        KodAccess::create([
            'kod_id' => $isValid ? $this->hubs[0]['kodId'] : null,
            'input_kod' => $this->inputKod,
            'user_id' => Auth::id(),
            //            'affiliate_id' => $affiliateId,
            'access_method' => $accessMethod,
            'accessed_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'referrer_url' => request()->headers->get('referer'),
            'location_data' => $this->getLocationData(request()->ip()),
            'is_valid' => $isValid,
        ]);
    }

    protected function getLocationData($ip): ?array
    {
        // Use a geolocation service to get location data
        try {
            $response = file_get_contents("https://ipinfo.io/{$ip}/json");

            return json_decode($response, true);
        } catch (\Exception $e) {
            return null;
        }
    }
}
