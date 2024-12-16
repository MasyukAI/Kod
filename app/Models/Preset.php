<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Preset extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function actionType(): BelongsTo
    {
        return $this->belongsTo(ActionType::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(ActionType::class, 'action_type_id');
    }
}
