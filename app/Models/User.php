<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory;
    use HasPanelShield;
    use HasRoles;
    use Notifiable;
    use SoftDeletes;

    protected $hidden =
        [
            'password',
            'remember_token',
        ];

    protected static function booted(): void
    {
        parent::booted();

        static::created(function ($user) {
            $user->assignRole('koder');

            $kod = static::generateUniqueCode(6);

            $user->kod()->create([
                'kod' => $kod.'testkod',
                'is_test' => true,
            ]);

        });
    }

    private static function generateUniqueCode($length): string
    {
        do {
            $kod = static::generateRandomString($length);
            // Check if the code exists in the database
        } while (Kod::where('kod', $kod)->exists());

        return $kod;
    }

    private static function generateRandomString($length): string
    {
        $letters = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $specialCharacters = '~-._';

        $randomString = '';

        // We need at least one number or one special character, but not at the beginning or end.
        $middlePartLength = $length - 2; // Reserve first and last positions for letters

        // Generate middle part with at least 1 number OR 1 special character
        $middlePart = '';
        $hasNumberOrSpecial = false;

        for ($i = 0; $i < $middlePartLength; $i++) {
            // Randomly decide whether to add a letter, number, or special character
            $pool = $letters;

            if (! $hasNumberOrSpecial) {
                // Allow number or special character only once
                $pool .= $numbers.$specialCharacters;
            }

            $char = $pool[rand(0, strlen($pool) - 1)];

            // Check if the char is a number or special character
            if (strpos($numbers.$specialCharacters, $char) !== false) {
                $hasNumberOrSpecial = true;
            }

            $middlePart .= $char;
        }

        // Shuffle the middle part to randomize the positions
        $middlePart = str_shuffle($middlePart);

        // Ensure the first and last characters are always letters
        $firstChar = $letters[rand(0, strlen($letters) - 1)];
        $lastChar = $letters[rand(0, strlen($letters) - 1)];

        // Construct the final random string
        $randomString = $firstChar.$middlePart.$lastChar;

        return $randomString;
    }

    public function kod(): HasMany
    {
        return $this->hasMany(Kod::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function qrCodes(): HasMany
    {
        return $this->hasMany(Qr::class);
    }

    protected function casts(): array
    {
        return
            [
                'email_verified_at' => 'datetime',
                'password' => 'hashed',
            ];
    }
}
