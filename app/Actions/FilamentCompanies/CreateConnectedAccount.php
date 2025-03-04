<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Contracts\User as ProviderUser;
use Wallo\FilamentCompanies\ConnectedAccount;
use Wallo\FilamentCompanies\Contracts\CreatesConnectedAccounts;
use Wallo\FilamentCompanies\FilamentCompanies;

final class CreateConnectedAccount implements CreatesConnectedAccounts
{
    /**
     * Create a connected account for a given user.
     */
    public function create(Authenticatable $user, string $provider, ProviderUser $providerUser): ConnectedAccount
    {
        try {
            // Clean and sanitize all input data
            $cleanToken = $providerUser->token ?? null;
            $cleanProvider = mb_strtolower($provider);
            $cleanProviderId = $providerUser->getId();
            $cleanName = $providerUser->getName() ?? null;
            $cleanNickname = $providerUser->getNickname() ?? null;
            $cleanEmail = $providerUser->getEmail() ?? null;
            $cleanAvatar = $providerUser->getAvatar() ?? null;
            $cleanSecret = $providerUser->tokenSecret ?? null;
            $cleanRefreshToken = $providerUser->refreshToken ?? null;
            $expiresAt = property_exists($providerUser, 'expiresIn') ? 
                now()->addSeconds($providerUser->expiresIn) : null;
                
            // Check if record already exists to avoid unique constraint errors
            $existingAccount = FilamentCompanies::connectedAccountModel()::where('user_id', $user->getAuthIdentifier())
                ->where('provider', $cleanProvider)
                ->where('provider_id', $cleanProviderId)
                ->first();
                
            if ($existingAccount) {
                // Update the existing record
                $existingAccount->update([
                    'name' => $cleanName,
                    'nickname' => $cleanNickname,
                    'email' => $cleanEmail,
                    'avatar_path' => $cleanAvatar,
                    'token' => $cleanToken,
                    'secret' => $cleanSecret,
                    'refresh_token' => $cleanRefreshToken,
                    'expires_at' => $expiresAt,
                ]);
                
                return $existingAccount;
            }
            
            // Create a new record
            return FilamentCompanies::connectedAccountModel()::create([
                'user_id' => $user->getAuthIdentifier(),
                'provider' => $cleanProvider,
                'provider_id' => $cleanProviderId,
                'name' => $cleanName,
                'nickname' => $cleanNickname,
                'email' => $cleanEmail,
                'avatar_path' => $cleanAvatar,
                'token' => $cleanToken,
                'secret' => $cleanSecret,
                'refresh_token' => $cleanRefreshToken,
                'expires_at' => $expiresAt,
            ]);
        } catch (\Exception $e) {
            // Log the error
            Log::error('Failed to create connected account: ' . $e->getMessage(), [
                'provider' => $provider,
                'user_id' => $user->getAuthIdentifier(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            // Re-throw to be handled by the caller
            throw $e;
        }
    }
}
