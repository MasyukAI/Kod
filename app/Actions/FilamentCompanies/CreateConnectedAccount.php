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
        // Clean and sanitize all input data first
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
            
        // First check outside of any transaction for existing account
        try {
            $existingAccount = FilamentCompanies::connectedAccountModel()::where('user_id', $user->getAuthIdentifier())
                ->where('provider', $cleanProvider)
                ->where('provider_id', $cleanProviderId)
                ->first();
                
            if ($existingAccount) {
                // Update in its own transaction
                DB::beginTransaction();
                
                try {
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
                    
                    DB::commit();
                    return $existingAccount;
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error('Failed to update existing connected account: ' . $e->getMessage(), [
                        'account_id' => $existingAccount->id,
                        'user_id' => $user->getAuthIdentifier(),
                    ]);
                    throw $e;
                }
            }
        } catch (\Exception $e) {
            Log::error('Error checking for existing connected account: ' . $e->getMessage(), [
                'user_id' => $user->getAuthIdentifier(),
                'provider' => $cleanProvider,
            ]);
            throw $e;
        }
        
        // Create new account in its own transaction
        DB::beginTransaction();
        
        try {
            $account = FilamentCompanies::connectedAccountModel()::create([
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
            
            DB::commit();
            return $account;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create new connected account: ' . $e->getMessage(), [
                'user_id' => $user->getAuthIdentifier(),
                'provider' => $cleanProvider,
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}
