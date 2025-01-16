<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\KodLogSession;
use hisorange\BrowserDetect\Facade as Browser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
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

    protected function createSessionSnapshot(): array
    {
        $locationData = Location::get()?->toArray() ?? [];
        unset($locationData['driver']);

        return [
            'session_id' => Session::getId(),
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
    }

    protected function createNewSession(array $snapshot, string $cacheKey): string
    {
        $newSession = KodLogSession::create($snapshot);

        Cache::put($cacheKey, [
            'id' => $newSession->id,
            'snapshot' => $snapshot,
        ], now()->addHours(2));

        return $newSession->id;
    }

    protected function hasChanges(array $oldData, array $newData): bool
    {
        foreach ($newData as $key => $value) {
            if (! array_key_exists($key, $oldData) || (string) $oldData[$key] !== (string) $value) {
                return true;
            }
        }

        return false;
    }

    protected function getRefId(): ?string
    {
        return Auth::id();
    }
}
