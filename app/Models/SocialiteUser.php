<?php

namespace App\Models;

use DutchCodingCompany\FilamentSocialite\Models\Contracts\FilamentSocialiteUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;

class SocialiteUser implements FilamentSocialiteUser
{

    public static function findForProvider(string $provider, SocialiteUserContract $oauthUser): ?self
    {
        // TODO: Implement findForProvider() method.
    }

    public static function createForProvider(
        string $provider,
        SocialiteUserContract $oauthUser,
        Authenticatable $user
    ): FilamentSocialiteUser {
        // TODO: Implement createForProvider() method.
    }

    public function getUser(): Authenticatable
    {
        // TODO: Implement getUser() method.
    }
}
