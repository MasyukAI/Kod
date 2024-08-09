<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hub extends Model
{
    public function kods()
    {
        return $this->belongsTo(Kod::class, 'kod_id');
    }
}
