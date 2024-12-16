<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\KodResource\Pages;

use App\Filament\Hq\Resources\KodResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

final class EditKod extends EditRecord
{
    protected static string $resource = KodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
