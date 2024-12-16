<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\PresetResource\Pages;

use App\Filament\Hq\Resources\PresetResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

final class ListPresets extends ListRecords
{
    protected static string $resource = PresetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
