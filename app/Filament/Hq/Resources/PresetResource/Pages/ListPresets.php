<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\PresetResource\Pages;

use App\Filament\Hq\Resources\PresetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Override;

final class ListPresets extends ListRecords
{
    protected static string $resource = PresetResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
