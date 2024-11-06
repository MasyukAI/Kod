<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodLogSession extends Model
{
    public function accesses()
    {
        return $this->hasMany(KodLog::class, 'session_id');
    }
}
