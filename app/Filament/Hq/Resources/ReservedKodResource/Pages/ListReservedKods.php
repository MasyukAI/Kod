<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\ReservedKodResource\Pages;

use App\Filament\Hq\Resources\ReservedKodResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Override;

final class ListReservedKods extends ListRecords
{
    protected static string $resource = ReservedKodResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
