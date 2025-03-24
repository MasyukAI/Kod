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

    /**
     * @return array<string, string|int|bool|null>
     */
    protected function createSessionSnapshot(): array
    {
        $locationData = Location::get()->toArray();
        unset($locationData['driver']);

        // Get the initial ref_url from session, or set it if this is a new session
        $refUrl = Session::get('initial_ref_url', function () {
            $initialReferer = request()->headers->get('referer');
            Session::put('initial_ref_url', $initialReferer);

            return $initialReferer;
        });

        return [
            'session_id' => Session::getId(),
            'user_id' => Auth::id(),
            'ip' => request()->ip(),
            'ref_url' => $refUrl, // Always the initial referer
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
        // Fields that should trigger a new session
        $sessionFields = [
            'session_id', 'user_id', 'first_kod_id', 'first_kod_at',
            'ip', 'ref_url', 'location', 'user_agent',
            'device_type', 'device_family', 'device_model',
            'os_name', 'os_family', 'os_version',
            'browser_name', 'browser_family', 'browser_version',
            'browser_engine', 'is_bot',
        ];

        $changes = array_filter(
            $newData,
            fn ($value, $key): bool => in_array($key, $sessionFields) &&
                (! array_key_exists($key, $oldData) || (string) $oldData[$key] !== (string) $value),
            ARRAY_FILTER_USE_BOTH
        );

        return $changes !== [];
    }
}
