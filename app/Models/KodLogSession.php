<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class KodLogSession extends Model
{
    public function accesses()
    {
        return $this->hasMany(KodLog::class, 'session_id');
    }
}
