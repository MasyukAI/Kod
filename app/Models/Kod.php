<?php

declare(strict_types=1);

namespace App\Models;

use DateTime;
use Exception;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Override;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @property-read string $fullKod
 * @property-read string $fullKodWithSpaces
 * @property-read string $fullKodWithBracket
 * @property-read string $hubUrl
 * @property-read string $url
 * @property Qr|null $qr
 * @property Qr|null $qrHub
 * @property Kod $primary
 * @property Kod|null $subs
 * @property Action|null $action
 * @property DateTime|null $expires_at
 */
final class Kod extends BaseModel implements HasMedia
{
    use HasFactory;
    use HasUlids;
    use InteractsWithMedia;

    protected $hidden = [
        'passcode',
        'password',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_test' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the associated QR.
     */
    public function qr(): HasOne
    {
        return $this->hasOne(Qr::class)->where('is_hub', false);
    }

    /**
     * Get the associated QR.
     */
    public function qrHub(): HasOne
    {
        return $this->hasOne(Qr::class)->where('is_hub', true);
    }

    public function getLastMedia(string $collectionName = 'default', array|callable $filters = []): ?Media
    {
        $media = $this->getMedia($collectionName, $filters);

        return $media->last();
    }

    public function subs(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function activeSubs()
    {
        return $this->subs()->where('is_active', true);
    }

    // Relationship for referrals where this Kod is referenced by 'first_kod_id'
    public function firstReferrals(): HasMany
    {
        return $this->hasMany(EarnReferral::class, 'first_kod_id');
    }

    // Relationship for referrals where this Kod is referenced by 'last_kod_id'
    public function lastReferrals(): HasMany
    {
        return $this->hasMany(EarnReferral::class, 'last_kod_id');
    }

    /**
     * Get all referrals where this Kod is either the first or last Kod.
     */
    public function referrals()
    {
        return $this->firstReferrals->merge($this->lastReferrals);
    }

    public function preset(): BelongsTo
    {
        return $this->belongsTo(Preset::class);
    }

    public function totalAccesses()
    {
        return $this->accessLogs()->count();
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(KodLog::class);
    }

    public function accessesOverTime()
    {
        return $this->accessLogs()
            ->selectRaw('DATE(accessed_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function accessMethodsDistribution()
    {
        return $this->accessLogs()
            ->select('method', DB::raw('COUNT(*) as count'))
            ->groupBy('method')
            ->get();
    }

    public function primary(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function hub(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'hubs', 'kod_id', 'sub_id', 'id', 'id')
            ->with('preset')
            ->with('action')
            ->withPivot('sort')
            ->withTimestamps()
            ->using(Hub::class);
    }

    public function kods(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function action(): HasOne
    {
        return $this->hasOne(Action::class)
            ->where('is_active', true)
            ->with('type');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class)->with('type');
    }

    public function owned(): bool
    {
        $authenticatedUser = auth()->user();

        /** @var Company|null $tenant */
        $tenant = Filament::getTenant();

        return $this->owner->id === $authenticatedUser->id || ($tenant && $this->owner->id === $tenant->id);
    }

    /**
     * Get the hub zone associated with this kod.
     */
    public function hubZone(): HasOne
    {
        return $this->hasOne(HubZone::class);
    }

    #[Override]
    protected static function booted(): void
    {
        parent::booted();

        self::addGlobalScope('owner', function ($query): void {
            if (auth()->check()) {
                $panelId = Filament::getCurrentPanel()->getId();

                if ($panelId === 'app') {
                    $query->where('user_id', auth()->user()->id);
                } elseif ($panelId === 'company') {
                    /** @var Company|null $tenant */
                    $tenant = Filament::getTenant();
                    $query->where('company_id', $tenant->id);
                }
            }
        });

        self::saving(function ($kod): void {
            throw_if(is_null($kod->user_id) && is_null($kod->company_id), new Exception('Either user_id or company_id must be set.'));
        });
    }

    protected function ownerType(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->user ? 'user' : ($this->company ? 'company' : null)
        );
    }

    /**
     * Get the owner attribute.
     *
     * @return Attribute<User|Company, never>
     */
    protected function owner(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->user ?? $this->company
        );
    }

    protected function url(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): string {
                $country = $attributes['country'] ? $attributes['country'].'/' : '';
                $kod = $attributes['sub'] ?: $attributes['kod'];

                return config('app.url').'/'.$country.$kod;
            }
        );
    }

    protected function hubUrl(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): string {
                $country = $attributes['country'] ? $attributes['country'].'/' : '';
                $kod = $attributes['sub'] ?: $attributes['kod'];

                return config('app.url').'/@'.$country.$kod;
            }
        );
    }

    protected function fullKod(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): string {
                $country = isset($attributes['country']) ? $attributes['country'].'/' : '';
                $kod = $attributes['sub'] ?? $attributes['kod'];

                return $country.$kod;
            }
        );
    }

    protected function fullKodWithBracket(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): string {
                $country = isset($attributes['country']) ? $attributes['country'].'/' : '';
                $kod = $attributes['sub'] ?? $attributes['kod'];

                return '&lt;'.$country.$kod.'&gt;';
            }
        );
    }

    protected function fullKodWithSpaces(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): string {
                $country = $attributes['country'] ? $attributes['country'].' / ' : '';

                return $country.$attributes['kod'];
            }
        );
    }

    protected function link(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): string {
                $kod = $attributes['sub'] ?: $attributes['kod'];
                $country = $attributes['country'] ? $attributes['country'].'/' : '';

                return config('filament.domain').'/'.$country.$kod;
            }
        );
    }
}
