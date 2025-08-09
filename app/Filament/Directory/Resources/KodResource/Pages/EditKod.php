<?php

declare(strict_types=1);

namespace App\Filament\Directory\Resources\KodResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Directory\Resources\KodResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

final class EditKod extends EditRecord
{
    protected static string $resource = KodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
