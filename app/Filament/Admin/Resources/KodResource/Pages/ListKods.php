<?php

namespace App\Filament\Admin\Resources\KodResource\Pages;

use App\Filament\Admin\Resources\KodResource;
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
