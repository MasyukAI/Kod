<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;
use Spatie\DeletedModels\Models\Concerns\KeepsDeletedModels;

abstract class BaseModel extends Model implements AuditableContract
{
    use Auditable;
    use KeepsDeletedModels;
}
