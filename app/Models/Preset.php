<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

/**
 * @property ActionType $type
 */
final class Preset extends Model implements Sortable
{
    use HasFactory;
    use SoftDeletes;
    use SortableTrait;

    public function actionType(): BelongsTo
    {
        return $this->belongsTo(ActionType::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(ActionType::class, 'action_type_id');
    }
}
