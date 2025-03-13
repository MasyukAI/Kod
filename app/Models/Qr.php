<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property Kod $kod
 *
 * @method bool hasMedia(string $collectionName)
 * @method \Spatie\MediaLibrary\MediaCollections\Models\Media getFirstMedia(string $collectionName)
 * @method string getFirstMediaUrl(string $collectionName)
 */
final class Qr extends BaseModel implements HasMedia
{
    use HasFactory;
    use HasUlids;
    use InteractsWithMedia;

    protected $casts = [
        'is_hub' => 'boolean',
        'is_theme' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the Kod associated with the Qr.
     */
    public function kod(): BelongsTo
    {
        return $this->belongsTo(Kod::class);
    }
}
