<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Contracts\Role;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Traits\HasRoles;

trait CachedHasRoles
{
    use HasRoles {
        HasRoles::roles as protected parentRoles;
        HasRoles::assignRole as protected parentAssignRole;
        HasRoles::removeRole as protected parentRemoveRole;
        HasRoles::syncRoles as protected parentSyncRoles;
    }

    /**
     * Get the cache key for the user's roles
     */
    protected function getRolesCacheKey(): string
    {
        return 'user_roles_' . $this->getKey();
    }

    /**
     * Get the cache key for the user model
     */
    protected function getUserCacheKey(): string
    {
        return 'user_' . $this->getKey();
    }

    /**
     * Get cached roles for the model
     */
    protected function getCachedRoles(): Collection
    {
        return Cache::remember(
            $this->getRolesCacheKey(),
            now()->addHours(2),
            fn () => $this->parentRoles()->get()
        );
    }

    /**
     * Override original roles relationship
     */
    public function roles(): BelongsToMany
    {
        return $this->parentRoles();
    }

    public function hasRole($roles, ?string $guard = null): bool
    {
        $userRoles = $this->getCachedRoles();

        if (is_string($roles) && strpos($roles, '|') !== false) {
            $roles = $this->convertPipeToArray($roles);
        }

        if ($roles instanceof \BackedEnum) {
            $roles = $roles->value;

            return $userRoles
                ->when($guard, fn ($q) => $q->where('guard_name', $guard))
                ->pluck('name')
                ->contains(function ($name) use ($roles) {
                    if ($name instanceof \BackedEnum) {
                        return $name->value == $roles;
                    }
                    return $name == $roles;
                });
        }

        if (is_int($roles) || PermissionRegistrar::isUid($roles)) {
            $key = (new ($this->getRoleClass())())->getKeyName();

            return $guard
                ? $userRoles->where('guard_name', $guard)->contains($key, $roles)
                : $userRoles->contains($key, $roles);
        }

        if (is_string($roles)) {
            return $guard
                ? $userRoles->where('guard_name', $guard)->contains('name', $roles)
                : $userRoles->contains('name', $roles);
        }

        if ($roles instanceof Role) {
            return $userRoles->contains($roles->getKeyName(), $roles->getKey());
        }

        if (is_array($roles)) {
            foreach ($roles as $role) {
                if ($this->hasRole($role, $guard)) {
                    return true;
                }
            }
            return false;
        }

        if ($roles instanceof Collection) {
            return $roles->intersect($guard ? $userRoles->where('guard_name', $guard) : $userRoles)->isNotEmpty();
        }

        throw new \TypeError('Unsupported type for $roles parameter to hasRole().');
    }

    public function hasAllRoles($roles, ?string $guard = null): bool
    {
        $userRoles = $this->getCachedRoles();

        if ($roles instanceof \BackedEnum) {
            $roles = $roles->value;
        }

        if (is_string($roles) && strpos($roles, '|') !== false) {
            $roles = $this->convertPipeToArray($roles);
        }

        if (is_string($roles)) {
            return $this->hasRole($roles, $guard);
        }

        if ($roles instanceof Role) {
            return $userRoles->contains($roles->getKeyName(), $roles->getKey());
        }

        $roles = collect()->make($roles)->map(function ($role) {
            if ($role instanceof \BackedEnum) {
                return $role->value;
            }
            return $role instanceof Role ? $role->name : $role;
        });

        $roleNames = $guard
            ? $userRoles->where('guard_name', $guard)->pluck('name')
            : $this->getRoleNames();

        return $roles->diff($roleNames)->isEmpty();
    }

    public function assignRole(...$roles)
    {
        $result = $this->parentAssignRole(...$roles);
        $this->clearCache();
        return $result;
    }

    public function removeRole($role)
    {
        $result = $this->parentRemoveRole($role);
        $this->clearCache();
        return $result;
    }

    public function syncRoles(...$roles)
    {
        $result = $this->parentSyncRoles(...$roles);
        $this->clearCache();
        return $result;
    }

    /**
     * Clear both user and roles cache
     */
    protected function clearCache(): void
    {
        Cache::forget($this->getRolesCacheKey());
        Cache::forget($this->getUserCacheKey());
        
        // If using redis or memcached, you might want to add a small delay
        // to ensure cache invalidation is propagated
        if (config('cache.default') === 'redis' || config('cache.default') === 'memcached') {
            usleep(250000); // 250ms delay
        }
    }
}
