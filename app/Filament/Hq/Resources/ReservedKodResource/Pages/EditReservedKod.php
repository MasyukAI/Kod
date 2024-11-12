<?php

namespace App\Filament\Hq\Resources\ReservedKodResource\Pages;

use App\Filament\Hq\Resources\ReservedKodResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReservedKod extends EditRecord
{
    protected static string $resource = ReservedKodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
