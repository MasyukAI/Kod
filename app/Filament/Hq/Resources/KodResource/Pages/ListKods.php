<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\KodResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Hq\Resources\KodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

final class ListKods extends ListRecords
{
    protected static string $resource = KodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
