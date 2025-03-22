<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Spatie\DeletedModels\Models\Concerns\KeepsDeletedModels;

final class Media extends \Spatie\MediaLibrary\MediaCollections\Models\Media implements AuditableContract
{
    use Auditable;
    use HasUlids;
    use KeepsDeletedModels;
}
