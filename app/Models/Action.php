<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property mixed $action_type
 */
final class Action extends BaseModel
{
    use HasFactory;
    use HasUuids;

    /**
     * @return BelongsTo<ActionType, $this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ActionType::class, 'action_type_id');
    }

    /**
     * @return BelongsTo<Kod, $this>
     */
    public function kod(): BelongsTo
    {
        return $this->belongsTo(Kod::class);
    }

    protected function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->type->protocol.$this->value
        );
    }
}
