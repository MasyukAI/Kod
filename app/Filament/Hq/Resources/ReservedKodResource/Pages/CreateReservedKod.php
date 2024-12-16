<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\ReservedKodResource\Pages;

use App\Filament\Hq\Resources\ReservedKodResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateReservedKod extends CreateRecord
{
    protected static string $resource = ReservedKodResource::class;
}
