<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $iso2
 * @property string $name
 */
final class Country extends BaseModel
{
    public function timezones(): HasMany
    {
        return $this->hasMany(Timezone::class);
    }
}
