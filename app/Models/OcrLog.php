<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\DeletedModels\Models\Concerns\KeepsDeletedModels;

final class OcrLog extends Model
{
    use HasUlids;
    use KeepsDeletedModels;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_id',
        'detected_text',
        'detected_kods',
        'service_name',
        'mime_type',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'detected_kods' => 'array',
    ];

    /**
     * Get the user that owns the OCR log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
