<?php

declare(strict_types=1);

namespace App\Models;

use DutchCodingCompany\FilamentSocialite\FilamentSocialitePlugin;
use DutchCodingCompany\FilamentSocialite\Models\Contracts\FilamentSocialiteUser as FilamentSocialiteUserContract;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;

/**
 * @property User $user
 */
final class SocialiteUser extends Model implements FilamentSocialiteUserContract
{
    public static function findForProvider(string $provider, SocialiteUserContract $oauthUser): ?self
    {
        // Attempt to find the user
        $user = self::query()
            ->where('provider', $provider)
            ->where('provider_id', $oauthUser->getId())
            ->first();

        // If the user is found, check if avatar has changed, then update it
        if ($user && $user->avatar !== $oauthUser->getAvatar()) {
            $user->update(['avatar' => $oauthUser->getAvatar()]);
            $user->avatar = $oauthUser->getAvatar(); // Manually set the updated avatar
        }

        session(['auth_provider' => $provider, 'auth_avatar' => $oauthUser->getAvatar()]);

        return $user;
    }

    public static function createForProvider(string $provider, SocialiteUserContract $oauthUser, Authenticatable $user): self
    {
        return self::query()
            ->create([
                'user_id' => $user->getKey(),
                'provider' => $provider,
                'provider_id' => $oauthUser->getId(),
                'avatar' => $oauthUser->getAvatar(),

            ]);
    }

    public function user(): BelongsTo
    {
        /** @var class-string<Model&Authenticatable> $user */
        $user = FilamentSocialitePlugin::current()->getUserModelClass();

        return $this->belongsTo($user);
    }

    public function getUser(): Authenticatable
    {
        assert($this->user instanceof Authenticatable);

        return $this->user;
    }
}
