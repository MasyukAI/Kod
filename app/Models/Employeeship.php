<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Wallo\FilamentCompanies\Employeeship as FilamentCompaniesEmployeeship;

final class Employeeship extends FilamentCompaniesEmployeeship implements AuditableContract
{
    use Auditable;
    use HasFactory;
    use HasUuids;
}
