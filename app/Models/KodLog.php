<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $aggregate
 * @property string $date
 * @property string $id
 */
final class KodLog extends BaseModel
{
    use HasFactory;
    use HasUlids;

    protected $casts = [
        'location_data' => 'array',
        'accessed_at' => 'datetime',
        'is_valid' => 'boolean',
    ];

    public function kod(): BelongsTo
    {
        return $this->belongsTo(Kod::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
