<?php

declare(strict_types=1);

namespace App\Models;

use App\Notifications\VerifyEmailNotification;
use App\Notifications\WelcomeNotification;
use App\Services\TestKodGenerator;
use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use Exception;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasDefaultTenant;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Override;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use ProtoneMedia\LaravelVerifyNewEmail\MustVerifyNewEmail;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;
use Wallo\FilamentCompanies\FilamentCompanies;
use Wallo\FilamentCompanies\HasCompanies;
use Wallo\FilamentCompanies\HasConnectedAccounts;
use Wallo\FilamentCompanies\HasProfilePhoto;
use Wallo\FilamentCompanies\Pages\User\Profile;
use Wallo\FilamentCompanies\SetsProfilePhotoFromUrl;

/**
 * @property string $profile_photo_url
 */
final class User extends Authenticatable implements AuditableContract, FilamentUser, HasAvatar, HasDefaultTenant, HasMedia, HasTenants, MustVerifyEmail
{
    use Auditable;
    use HasApiTokens;
    use HasCompanies;
    use HasConnectedAccounts;
    use HasFactory;
    use HasPanelShield;
    use HasProfilePhoto;
    use HasRoles;
    use HasUlids;
    use InteractsWithMedia;
    use MustVerifyNewEmail;
    use Notifiable;
    use SetsProfilePhotoFromUrl;

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function kods(): HasMany
    {
        return $this->hasMany(Kod::class)->whereNull('parent_id');
    }

    /**
     * @return BelongsTo<Country, $this>
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    /**
     * @return HasOne<UserSetting, $this>
     */
    public function settings(): HasOne
    {
        return $this->hasOne(UserSetting::class);
    }

    /**
     * @throws Exception
     */
    public function canAccessPanel(Panel $panel): bool
    {
        setPermissionsTeamId(config('filament-shield.default_company_id', Company::first()?->id));

        if ($panel->getId() === 'hq') {
            return $this->hasAnyRole([
                'super',
                'hq',
            ]);
        }

        if ($panel->getId() === 'admin') {
            return $this->hasAnyRole([
                'super',
                'admin',
            ]);
        }

        return true;
    }

    #[\Override]
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification());
    }

    /**
     * Delete the user's profile photo.
     */
    public function deleteProfilePhoto(): void
    {
        if ($this->profile_photo_path === null || ! FilamentCompanies::managesProfilePhotos()) {
            return;
        }

        Storage::disk($this->profilePhotoDisk())->delete($this->profile_photo_path);

        $this->forceFill([
            'profile_photo_path' => null,
        ])->save();

        redirect(Profile::getUrl());
    }

    /**
     * Get all the companies the user belongs to.
     */
    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(FilamentCompanies::companyModel(), FilamentCompanies::employeeshipModel())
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

    public function allCompanies(): Collection
    {
        return $this->ownedCompanies->merge($this->companies)->sortBy('name');
    }

    /**
     * Get the avatar of the user from the current provider's SocialiteUser.
     */
    public function getAvatar(): string
    {
        return $this->profile_photo_url;
    }

    public function uiAvatar(Model|Authenticatable $record, bool $isDark = false): string
    {
        $name = str(Filament::getNameForDefaultAvatar($record))
            ->trim()
            ->explode(' ')
            ->map(fn (string $segment): string => filled($segment) ? mb_substr($segment, 0, 1) : '')
            ->join(' ');

        // Use different background colors for light and dark modes
        $backgroundColor = $isDark ? 'f3f4f6' : '1f2937'; // Dark gray for dark mode, light gray for light mode
        $textColor = $isDark ? '000000' : 'FFFFFF'; // White text for dark mode, black text for light mode

        return 'https://ui-avatars.com/api/?name='.urlencode($name).'&color='.$textColor.'&background='.$backgroundColor;
    }

    public function uiAvatarLight(Model|Authenticatable $record): string
    {
        return $this->uiAvatar($record, false);
    }

    public function uiAvatarDark(Model|Authenticatable $record): string
    {
        return $this->uiAvatar($record, true);
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return $this->belongsToCompany($tenant);
    }

    public function getTenants(Panel $panel): Collection
    {
        return $this->allCompanies();
    }

    public function getDefaultTenant(Panel $panel): ?Model
    {
        return $this->currentCompany;
    }

    public function getFilamentAvatarUrl(): string
    {
        return $this->profile_photo_url;
    }

    #[\Override]
    public function markEmailAsVerified(): bool
    {
        // Send welcoming email
        $this->notify(new WelcomeNotification());

        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
        ])->save();
    }

    #[Override]
    protected static function booted(): void
    {
        parent::booted();

        self::created(function ($user): void {
            $user->kods()->create([
                'kod' => new TestKodGenerator(5)(),
                'name' => 'Test Kod',
                'is_test' => true,
            ]);
        });
    }
}
