<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\ReservedKodResource\Pages;

use App\Filament\Hq\Resources\ReservedKodResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Override;

final class EditReservedKod extends EditRecord
{
    protected static string $resource = ReservedKodResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
