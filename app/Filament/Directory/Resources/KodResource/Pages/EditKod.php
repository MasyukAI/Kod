<?php

declare(strict_types=1);

namespace App\Filament\Directory\Resources\KodResource\Pages;

use App\Filament\Directory\Resources\KodResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Override;

final class EditKod extends EditRecord
{
    protected static string $resource = KodResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
