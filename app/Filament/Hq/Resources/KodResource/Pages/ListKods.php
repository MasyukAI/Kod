<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\KodResource\Pages;

use App\Filament\Hq\Resources\KodResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Override;

final class ListKods extends ListRecords
{
    protected static string $resource = KodResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
