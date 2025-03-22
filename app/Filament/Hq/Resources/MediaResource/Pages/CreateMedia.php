<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\MediaResource\Pages;

use App\Filament\Hq\Resources\MediaResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateMedia extends CreateRecord
{
    protected static string $resource = MediaResource::class;
}
