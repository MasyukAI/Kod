<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class Kod extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    protected $hidden = [
        'passcode',
        'password',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('user', function ($query) {
            if (auth()->check()) {
                $query->where('user_id', auth()->id());
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function qr(): HasOne
    {
        return $this->hasOne(Qr::class);
    }

    public function activeSubs()
    {
        return $this->subs()->where('is_active', true);
    }

    public function subs(): HasMany
    {
        return $this->hasMany(Kod::class, 'parent_id');
    }

    public function facebook(): HasOne
    {
        return $this->hasOne(Kod::class, 'parent_id')->where('kod', 'fb');
    }

    public function facebookAction(): HasOne
    {
        return $this->hasOne(Action::class)->where('name', 'facebook');
    }

    public function action(): ?Model
    {
        return $this->actions()
            ->with('type') // Eager load the 'type' relationship
            ->active() // Apply the 'active' scope
            ->first(); // Get the first result
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class);
    }

    public function primary(): BelongsTo
    {
        return $this->belongsTo(Kod::class, 'parent_id');
    }

    public function hub(): BelongsToMany
    {
        return $this->belongsToMany(Kod::class, 'hubs', 'kod_id', 'sub_id', 'id', 'id')
            ->withPivot('sort')
            ->using(Hub::class);
    }

    public function kods(): HasMany
    {
        return $this->hasMany(Kod::class, 'parent_id');
    }

    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => config('app.url').'/'.($attributes['parent_id'] ? $this->primary->fullKod.'/' : '').$attributes['kod'],
        );
    }

    protected function fullKod(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => ($attributes['country'] ? $attributes['country'].'/' : '').$attributes['kod'],
        );
    }

    protected function fullKodWithSpaces(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => ($attributes['country'] ? $attributes['country'].' / ' : '').$attributes['kod'],
        );
    }

    protected function fullSub(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => ($this->primary->country ? $this->primary->country.'/' : '').$attributes['sub'],
        );
    }

    protected function link(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => config('filament.domain').'/'.($attributes['country'] ? $attributes['country'].'/' : '').($attributes['sub'] ? $attributes['sub'] : $attributes['kod']),
        );
    }

    protected function subLink(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => config('filament.domain').'/'.($this->primary->country ? $this->primary->country.'/' : '').$attributes['sub'],
        );
    }
}
