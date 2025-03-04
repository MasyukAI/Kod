<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Contracts\User as ProviderUserContract;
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
     */
    public function create(string $provider, ProviderUserContract $providerUser): User
    {
        Log::info('Starting user creation from provider', [
            'provider' => $provider,
            'email' => $providerUser->getEmail()
        ]);
        
        // Create the user first - no transaction
        try {
            $user = $this->createUserRecord($providerUser);
        } catch (\Exception $e) {
            Log::error('Failed to create user record: ' . $e->getMessage(), [
                'provider' => $provider,
                'email' => $providerUser->getEmail(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }

        // Then create connected account - separate operation
        try {
            $connectedAccount = $this->createsConnectedAccounts->create($user, $provider, $providerUser);
            $user->switchConnectedAccount($connectedAccount);
        } catch (\Exception $e) {
            Log::error('Failed to create connected account: ' . $e->getMessage(), [
                'provider' => $provider,
                'email' => $providerUser->getEmail(),
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);
            // Continue anyway, we at least have the user
        }

        // Finally try to set profile photo - least important
        if ($this->shouldSetProfilePhoto($providerUser)) {
            try {
                $user->setProfilePhotoFromUrl($providerUser->getAvatar());
            } catch (\Exception $e) {
                Log::warning('Failed to set profile photo: ' . $e->getMessage(), [
                    'user_id' => $user->id,
                    'avatar_url' => $providerUser->getAvatar()
                ]);
                // Continue anyway, profile photo is non-essential
            }
        }

        Log::info('User created successfully from provider', [
            'provider' => $provider,
            'user_id' => $user->id
        ]);
        
        return $user;
    }
    
    /**
     * Create just the user record.
     */
    private function createUserRecord(ProviderUserContract $providerUser): User
    {
        // Use a transaction only for this specific operation
        return DB::transaction(function () use ($providerUser) {
            $userData = [
                'name' => $providerUser->getName() ?? $providerUser->getNickname() ?? explode('@', $providerUser->getEmail())[0],
                'email' => $providerUser->getEmail(),
                'email_verified_at' => now(),
            ];
            
            return User::create($userData);
        });
    }

    private function shouldSetProfilePhoto(ProviderUserContract $providerUser): bool
    {
        return Feature::ProviderAvatars->isEnabled() &&
            FilamentCompanies::managesProfilePhotos() &&
            $providerUser->getAvatar();
    }

    /**
     * Create a personal company for the user.
     */
    private function createCompany(User $user): void
    {
        $user->ownedCompanies()->save(Company::forceCreate([
            'user_id' => $user->id,
            'name' => explode(' ', $user->name, 2)[0]."'s Company",
            'personal_company' => true,
        ]));
    }
}
