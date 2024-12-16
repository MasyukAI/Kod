<?php

declare(strict_types=1);

namespace App\Filament\Directory\Resources\KodResource\Pages;

use App\Filament\Directory\Resources\KodResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateKod extends CreateRecord
{
    protected static string $resource = KodResource::class;
}
