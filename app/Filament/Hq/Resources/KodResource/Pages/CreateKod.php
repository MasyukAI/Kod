<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\KodResource\Pages;

use App\Filament\Hq\Resources\KodResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateKod extends CreateRecord
{
    protected static string $resource = KodResource::class;
}
