<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $aggregate
 * @property string $date
 */
final class KodLog extends Model
{
    use HasUlids;

    protected $casts = [
        'location_data' => 'array',
        'accessed_at' => 'datetime',
        'is_valid' => 'boolean',
    ];

    public function kod()
    {
        return $this->belongsTo(Kod::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
