<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\KodLogSession;
use Browser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use Stevebauman\Location\Facades\Location;

trait HasLogSession
{
    protected function getLogSessionIdWithChanges(): string
    {
        $sessionId = Session::getId();
        $cacheKey = 'kod_log_session:'.$sessionId;

        $snapshot = $this->createSessionSnapshot();
        $cachedData = Cache::get($cacheKey);

        if ($cachedData) {
            if ($this->hasChanges($cachedData['snapshot'], $snapshot)) {
                return $this->createNewSession($snapshot, $cacheKey);
            }

            return $cachedData['id'];
        }

        return $this->createNewSession($snapshot, $cacheKey);
    }

    /**
     * @return array<string, string|int|bool|null>
     */
    protected function createSessionSnapshot(): array
    {
        $locationData = Location::get()->toArray();
        unset($locationData['driver']);

        $cookieData = Cookie::has('earn_referral') ? json_decode(Cookie::get('earn_referral'), true) : null;

        if ($cookieData === null) {
            $firstKodId = $this->kod?->id;
            $firstKodAt = $this->kod ? now()->toIso8601String() : null;
            $lastKodId = $this->kod?->id;
            $lastKodAt = $this->kod ? now()->toIso8601String() : null;
        } else {
            $firstKodId = $cookieData['first_kod_id'] ?? null;
            $firstKodAt = $cookieData['first_kod_at'] ?? null;
            $lastKodId = $cookieData['last_kod_id'] ?? null;
            $lastKodAt = $cookieData['last_kod_at'] ?? null;
        }

        return [
            'session_id' => Session::getId(),
            'user_id' => Auth::id(),
            'first_kod_id' => $firstKodId,
            'first_kod_at' => $firstKodAt,
            'last_kod_id' => $lastKodId,
            'last_kod_at' => $lastKodAt,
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
    }

    /**
     * @param  array<string, string|int|bool|null>  $snapshot
     */
    protected function createNewSession(array $snapshot, string $cacheKey): string
    {
        $newSession = KodLogSession::create($snapshot);

        Cache::put($cacheKey, [
            'id' => $newSession->id,
            'snapshot' => $snapshot,
        ], now()->addHours(2));

        return $newSession->id;
    }

    /**
     * @param  array<string, string|int|bool|null>  $oldData
     * @param  array<string, string|int|bool|null>  $newData
     */
    protected function hasChanges(array $oldData, array $newData): bool
    {
        return array_any($newData, fn ($value, $key): bool => ! array_key_exists($key, $oldData) || (string) $oldData[$key] !== (string) $value);

    }
}
