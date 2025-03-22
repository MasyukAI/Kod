<?php

declare(strict_types=1);

namespace App\Observers;

final class UserObserver
{
    //    protected function clearCache(User $user): void
    //    {
    //        Cache::forget('user_' . $user->getKey());
    //        Cache::forget('user_roles_' . $user->getKey());
    //
    //        // Add a small delay if using redis/memcached to ensure cache invalidation is propagated
    //        if (config('cache.default') === 'redis' || config('cache.default') === 'memcached') {
    //            usleep(250000); // 250ms delay
    //        }
    //    }
    //
    //    public function updated(User $user): void
    //    {
    //        $this->clearCache($user);
    //    }
    //
    //    public function deleted(User $user): void
    //    {
    //        $this->clearCache($user);
    //    }
    //
    //    public function saved(User $user): void
    //    {
    //        $this->clearCache($user);
    //    }
}
