<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Earner extends BaseModel
{
    use HasUuids;

    public function plan(): BelongsTo
    {
        return $this->belongsTo(EarnPlan::class, 'plan_id');
    }
}
