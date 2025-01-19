<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\DeletedModels\Models\Concerns\KeepsDeletedModels;

final class Action extends Model
{
    use HasFactory;
    use HasUlids;
    use KeepsDeletedModels;

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * @return BelongsTo<ActionType, $this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ActionType::class, 'action_type_id');
    }

    public function kod(): BelongsTo
    {
        return $this->belongsTo(Kod::class);
    }

    public function url(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->type->protocol.$this->value
        );
    }
}
