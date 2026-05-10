<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

final class CompanyUser extends BaseModel
{
    use HasFactory;
    use HasUuids;

    protected $table = 'company_user';
}
