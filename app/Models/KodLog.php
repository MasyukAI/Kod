<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\DeletedModels\Models\Concerns\KeepsDeletedModels;

/**
 * @property int $aggregate
 * @property string $date
 * @property string $id
 */
final class KodLog extends Model
{
    use HasFactory;
    use HasUuids;
    use KeepsDeletedModels;

    protected $casts = [
        'location_data' => 'array',
        'accessed_at' => 'datetime',
        'is_valid' => 'boolean',
    ];

    public function kod(): BelongsTo
    {
        return $this->belongsTo(Kod::class);
    }

    public function action(): BelongsTo
    {
        return $this->belongsTo(Action::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
