<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Services\TestKodGenerator;
use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Color\Rgb;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasAvatar, HasMedia
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    use HasPanelShield;
    use HasRoles;
    use InteractsWithMedia;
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
                'system',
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
        if ($this->hasRole('super') || $this->hasRole('admin')) {
            return true;
        }

        return $this->kod()->count() < 2;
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

    public function getFilamentAvatarUrl(): ?string
    {
        // Get the Socialite user to check for an available avatar
        $socialiteUser = $this->getSocialiteUser();

        // If there's a socialite user and it has an avatar, return that avatar URL
        if ($socialiteUser && $socialiteUser->avatar) {
            return $socialiteUser->avatar; // Return the avatar from the socialite user
        }

        // Otherwise, return the default avatar URL
        return $this->avatar_url ?? null;
    }

    public function uiAvatar(Model|Authenticatable $record): string
    {
        $name = str(Filament::getNameForDefaultAvatar($record))
            ->trim()
            ->explode(' ')
            ->map(fn (string $segment): string => filled($segment) ? mb_substr($segment, 0, 1) : '')
            ->join(' ');

        $backgroundColor = Rgb::fromString('rgb('.FilamentColor::getColors()['gray'][950].')')->toHex();

        return 'https://ui-avatars.com/api/?name='.urlencode($name).'&color=FFFFFF&background='.str($backgroundColor)->after('#');
    }

    public function getLastMedia(string $collectionName = 'default', $filters = []): ?Media
    {
        $media = $this->getMedia($collectionName, $filters);

        return $media->last();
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
