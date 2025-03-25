<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use App\Actions\Earn\CreateReferral;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Contracts\User as ProviderUserContract;
use Throwable;
use Wallo\FilamentCompanies\Contracts\CreatesConnectedAccounts;
use Wallo\FilamentCompanies\Contracts\CreatesUserFromProvider;
use Wallo\FilamentCompanies\Enums\Feature;
use Wallo\FilamentCompanies\FilamentCompanies;

final class CreateUserFromProvider implements CreatesUserFromProvider
{
    /**
     * Create a new action instance.
     */
    public function __construct(
        /**
         * The creates connected accounts instance.
         */
        public CreatesConnectedAccounts $createsConnectedAccounts
    ) {}

    /**
     * Create a new user from a social provider user.
     *
     * @throws Throwable
     */
    public function create(string $provider, ProviderUserContract $providerUser): User
    {
        return DB::transaction(fn () => tap(User::create([
            'name' => $providerUser->getName() ?? $providerUser->getNickname() ?? explode('@', (string) $providerUser->getEmail())[0],
            'email' => $providerUser->getEmail(),
        ]), function (User $user) use ($providerUser, $provider): void {
            $user->markEmailAsVerified();

            if ($this->shouldSetProfilePhoto($providerUser)) {
                $user->setProfilePhotoFromUrl($providerUser->getAvatar());
            }

            $user->switchConnectedAccount(
                $this->createsConnectedAccounts->create($user, $provider, $providerUser)
            );

            new CreateReferral()->handle($user);
        }));
    }

    private function shouldSetProfilePhoto(ProviderUserContract $providerUser): bool
    {
        return Feature::ProviderAvatars->isEnabled() &&
            FilamentCompanies::managesProfilePhotos() &&
            $providerUser->getAvatar();
    }
}
