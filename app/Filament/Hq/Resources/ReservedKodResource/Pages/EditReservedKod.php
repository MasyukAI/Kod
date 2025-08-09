<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\ReservedKodResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Hq\Resources\ReservedKodResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

final class EditReservedKod extends EditRecord
{
    protected static string $resource = ReservedKodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
