<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class HubZone extends Model
{
    protected $primaryKey = 'kod_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $casts = [
        'header' => 'array',
        'footer' => 'array',
        'show_header' => 'boolean',
        'show_footer' => 'boolean',
        'styles' => 'array',
    ];

    /**
     * Get the kod that owns the hub zone.
     */
    public function kod(): BelongsTo
    {
        return $this->belongsTo(Kod::class);
    }
}
