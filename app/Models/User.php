<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use DB;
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
            $kod = static::generateUniqueCode(6);

            // Wrap this operation in a transaction
            DB::transaction(function () use ($user, $kod) {
                $user->kod()->create([
                    'kod' => $kod.'testkod',
                ]);
            });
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
        $characters = 'abcdefghijklmnopqrstuvwxyz0123456789~-._';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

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
