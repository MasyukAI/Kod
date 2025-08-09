<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\MediaResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Hq\Resources\MediaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

final class ListMedia extends ListRecords
{
    protected static string $resource = MediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
