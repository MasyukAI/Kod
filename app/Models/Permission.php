<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Spatie\Permission\Models\Permission as SpatiePermission;

final class Permission extends SpatiePermission implements AuditableContract
{
    use Auditable;
    use HasUlids;

    public function team(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
