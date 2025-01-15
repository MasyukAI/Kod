<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property Kod $kod
 * @method bool hasMedia(string $collectionName)
 * @method \Spatie\MediaLibrary\MediaCollections\Models\Media getFirstMedia(string $collectionName)
 * @method string getFirstMediaUrl(string $collectionName)
 */
final class Qr extends Model implements HasMedia
{
    use HasUlids;
    use InteractsWithMedia;
    use SoftDeletes;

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
