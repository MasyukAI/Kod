<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\PresetResource\Pages;

use App\Filament\Hq\Resources\PresetResource;
use Filament\Resources\Pages\CreateRecord;

final class CreatePreset extends CreateRecord
{
    protected static string $resource = PresetResource::class;
}
