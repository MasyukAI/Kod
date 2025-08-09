<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\ProductResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Hq\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

final class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
