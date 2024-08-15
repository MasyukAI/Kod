<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Hub extends Pivot
{
    public function kod()
    {
        return $this->belongsTo(Kod::class, 'kod_id');
    }

    //    public function buildSortQuery()
    //    {
    //        return static::query()->where('kod_id', $this->user_id);
    //    }
}
