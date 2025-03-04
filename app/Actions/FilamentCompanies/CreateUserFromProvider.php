<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\DB;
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
        try {
            return DB::transaction(function () use ($provider, $providerUser) {
                // First create the user without verification
                $user = User::create([
                    'name' => $providerUser->getName() ?? $providerUser->nickname ?? explode('@', $providerUser->getEmail())[0],
                    'email' => $providerUser->getEmail(),
                    'email_verified_at' => now(), // Set verification directly instead of using markEmailAsVerified
                ]);

                // Create and switch the connected account - do this first before the profile photo
                $connectedAccount = $this->createsConnectedAccounts->create($user, $provider, $providerUser);
                $user->switchConnectedAccount($connectedAccount);

                // Handle profile photo separately outside of the main flow to avoid transaction issues
                if ($this->shouldSetProfilePhoto($providerUser)) {
                    try {
                        // Use a separate transaction for the profile photo
                        DB::beginTransaction();
                        $user->setProfilePhotoFromUrl($providerUser->getAvatar());
                        DB::commit();
                    } catch (\Exception $photoException) {
                        // If the photo upload fails, log it but continue with user creation
                        DB::rollBack();
                        \Illuminate\Support\Facades\Log::warning('Failed to set profile photo from provider: ' . $photoException->getMessage(), [
                            'provider' => $provider,
                            'user_id' => $user->id,
                            'avatar_url' => $providerUser->getAvatar(),
                        ]);
                    }
                }

                // Return the fully configured user
                return $user;
            });
        } catch (\Exception $e) {
            // Log the exception for debugging with trace information
            \Illuminate\Support\Facades\Log::error('Error creating user from provider: ' . $e->getMessage(), [
                'provider' => $provider,
                'email' => $providerUser->getEmail(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            // Re-throw the exception for the caller to handle
            throw $e;
        }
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
