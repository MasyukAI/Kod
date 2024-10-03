<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Services\TestKodGenerator;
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

            $user->kod()->create([
                'kod' => (new TestKodGenerator(5))(),
                'is_test' => true,
            ]);
        });
    }

    public function kod(): HasMany
    {
        return $this->hasMany(Kod::class)->whereNull('parent_id');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->hasRole('super')) {
            return true;
        }

        if ($panel->getId() === 'app') {
            return $this->hasAnyRole([
                'admin',
                'koder',
            ]);
        }

        if ($panel->getId() === 'admin') {
            return $this->hasRole('admin');
        }

        if ($panel->getId() === 'hq') {
            return $this->hasRole('admin');
        }

        return false;
    }

    public function canCreateKod(): bool
    {
        if ($this->hasRole('super')) {
            return true;
        }

        return $this->kod()->count() < 4;
    }

    public function qrCodes(): HasMany
    {
        return $this->hasMany(Qr::class);
    }

    /**
     * Get the avatar of the user from the current provider's SocialiteUser.
     */
    public function getAvatar(): ?string
    {
        $socialiteUser = $this->getSocialiteUser();

        return $socialiteUser ? $socialiteUser->avatar : null;
    }

    /**
     * Get the SocialiteUser for the currently logged-in provider.
     */
    public function getSocialiteUser(): ?SocialiteUser
    {
        $provider = session('auth_provider');

        // Retrieve the socialite user based on the current provider
        if ($provider) {
            return $this->socialiteUsers()->where('provider', $provider)->first();
        }

        return null; // Return null if no provider is found in session
    }

    public function socialiteUsers(): HasMany
    {
        return $this->hasMany(SocialiteUser::class);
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
