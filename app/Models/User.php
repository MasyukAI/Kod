<?php

declare(strict_types=1);

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Services\TestKodGenerator;
use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasDefaultTenant;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Color\Rgb;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Traits\HasRoles;
use Wallo\FilamentCompanies\FilamentCompanies;
use Wallo\FilamentCompanies\HasCompanies;
use Wallo\FilamentCompanies\HasConnectedAccounts;
use Wallo\FilamentCompanies\HasProfilePhoto;
use Wallo\FilamentCompanies\SetsProfilePhotoFromUrl;

final class User extends Authenticatable implements FilamentUser, HasAvatar, HasDefaultTenant, HasMedia, HasTenants
{
    use HasApiTokens;
    use HasCompanies;
    use HasConnectedAccounts;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    use HasPanelShield;
    use HasProfilePhoto;
    use HasRoles;
    use InteractsWithMedia;
    use Notifiable;
    use SetsProfilePhotoFromUrl;
    use SoftDeletes;

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden =
        [
            'password',
            'remember_token',
        ];

    protected $appends = [
        'profile_photo_url',
    ];

    public function kod(): HasMany
    {
        return $this->hasMany(Kod::class)->whereNull('parent_id');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'app') {
            setPermissionsTeamId(1);

            return true;
        }

        if ($panel->getId() === 'hq') {
            setPermissionsTeamId(1);

            return $this->hasAnyRole([
                'super',
                'hq',
            ]);
        }

        return true;
    }

    /**
     * Get all the companies the user belongs to.
     */
    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(FilamentCompanies::companyModel(), FilamentCompanies::employeeshipModel())
            ->wherePivot('company_id', '!=', 1)
            ->withPivot('role')
            ->withTimestamps()
            ->as('employeeship');
    }

    /**
     * Get all the companies the user owns.
     */
    public function ownedCompanies(): HasMany
    {
        return $this->hasMany(FilamentCompanies::companyModel());
    }

    public function getTenants(Panel $panel): array|Collection
    {
        return $this->allCompanies();
    }

    public function allCompanies(): Collection
    {
        return $this->ownedCompanies->merge($this->companies)->sortBy('name');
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

        //        return $this->profile_photo_url;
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

    public function canAccessTenant(Model $tenant): bool
    {
        return $this->belongsToCompany($tenant);
    }

    public function getDefaultTenant(Panel $panel): ?Model
    {
        return $this->currentCompany;
    }

    protected static function booted(): void
    {
        parent::booted();

        self::created(function ($user) {
            $user->assignRole('koder');

            $user->kod()->create([
                'kod' => (new TestKodGenerator(5))(),
                'is_test' => true,
            ]);
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return
            [
                'email_verified_at' => 'datetime',
                'password' => 'hashed',
            ];
    }
}
