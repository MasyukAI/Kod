<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;
use Laravel\Socialite\Contracts\User;
use Wallo\FilamentCompanies\ConnectedAccount;
use Wallo\FilamentCompanies\Contracts\UpdatesConnectedAccounts;

final class UpdateConnectedAccount implements UpdatesConnectedAccounts
{
    /**
     * Update a given connected account.
     *
     * @throws AuthorizationException
     */
    public function update(mixed $user, ConnectedAccount $connectedAccount, string $provider, User $providerUser): ConnectedAccount
    {
        Gate::forUser($user)->authorize('update', $connectedAccount);

        $providerUserData = get_object_vars($providerUser);

        $connectedAccount->forceFill([
            'provider' => mb_strtolower($provider),
            'provider_id' => $providerUser->getId(),
            'name' => $providerUser->getName(),
            'nickname' => $providerUser->getNickname(),
            'email' => $providerUser->getEmail(),
            'avatar_path' => $providerUser->getAvatar(),
            'token' => $providerUserData['token'] ?? null,
            'secret' => $providerUserData['tokenSecret'] ?? null,
            'refresh_token' => $providerUserData['refreshToken'] ?? null,
            'expires_at' => isset($providerUserData['expiresIn']) ? now()->addSeconds((int) $providerUserData['expiresIn']) : null,
        ])->save();

        return $connectedAccount;
    }
}
