<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Models\Role as SpatieRole;

final class Role extends SpatieRole
{
    use HasUuids;

    public function team(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'team_id');
    }
}
