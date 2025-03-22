<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $locale
 */
final class UserSetting extends BaseModel
{
    public $incrementing = false;

    protected $primaryKey = 'user_id';

    protected $keyType = 'string';

    protected $table = 'user_settings';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
