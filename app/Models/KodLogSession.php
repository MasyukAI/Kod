<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\DeletedModels\Models\Concerns\KeepsDeletedModels;

/**
 * @property string $id
 */
final class KodLogSession extends Model
{
    use HasFactory;
    use HasUlids;
    use KeepsDeletedModels;

    public function accesses()
    {
        return $this->hasMany(KodLog::class, 'session_id');
    }
}
