<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\MediaResource\Pages;

use App\Filament\Hq\Resources\MediaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Override;

final class ListMedia extends ListRecords
{
    protected static string $resource = MediaResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
