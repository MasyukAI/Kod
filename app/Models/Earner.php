<?php

declare(strict_types=1);

namespace App\Models;

final class Earner extends BaseModel
{
    public function plan()
    {
        return $this->belongsTo(EarnPlan::class, 'plan_id');
    }
}
