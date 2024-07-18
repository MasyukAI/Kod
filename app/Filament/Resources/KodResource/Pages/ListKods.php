<?php

namespace App\Filament\Resources\KodResource\Pages;

use App\Filament\Resources\KodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKods extends ListRecords
{
    protected static string $resource = KodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
