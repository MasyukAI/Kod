<?php

declare(strict_types=1);

namespace App\Actions\Earn;

use App\Models\EarnReferral;
use App\Models\User;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

final readonly class CreateReferral
{
    public function __construct(private string $source = 'cookie') {}

    public function handle(User $user): ?EarnReferral
    {
        // Check if referral cookie exists
        if (! Cookie::has('kde')) {
            return null;
        }

        $cookieData = json_decode(Cookie::get('kde'), true);
        if (empty($cookieData['first_kod_id'])) {
            return null; // No valid Kod data
        }

        // Create the referral record
        $referral = EarnReferral::create([
            'id' => (string) Str::ulid(),
            'referred_user_id' => $user->id,
            'first_kod_id' => $cookieData['first_kod_id'],
            'first_kod_at' => $cookieData['first_kod_at'],
            'last_kod_id' => $cookieData['last_kod_id'] ?? null,
            'last_kod_at' => $cookieData['last_kod_at'] ?? null,
            'source' => $this->source,
            'status' => 'approved',
        ]);

        // Clear the cookie after signup
        Cookie::queue(Cookie::forget('kde'));

        return $referral;
    }
}
