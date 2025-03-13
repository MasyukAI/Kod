<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CompanyUser extends BaseModel
{
    use HasFactory;
    use HasUlids;

    protected $table = 'company_user';
}
