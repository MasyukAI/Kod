<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\ReservedKodResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Hq\Resources\ReservedKodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

final class ListReservedKods extends ListRecords
{
    protected static string $resource = ReservedKodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
