<?php

namespace App\Models;

class Earner extends BaseModel
{
    public function plan()
    {
        return $this->belongsTo(EarnPlan::class, 'plan_id');
    }
}
