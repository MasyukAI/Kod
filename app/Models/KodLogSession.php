<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 */
final class KodLogSession extends BaseModel
{
    use HasFactory;
    use HasUlids;

    public function accesses()
    {
        return $this->hasMany(KodLog::class, 'session_id');
    }
}
