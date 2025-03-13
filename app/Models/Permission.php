<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Auditable;
use Spatie\Permission\Models\Permission as SpatiePermission;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

final class Permission extends SpatiePermission implements AuditableContract
{
    use HasUlids;
    use Auditable;

    public function team(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
