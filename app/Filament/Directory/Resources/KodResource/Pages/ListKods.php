<?php

declare(strict_types=1);

namespace App\Filament\Directory\Resources\KodResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Directory\Resources\KodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Override;

final class ListKods extends ListRecords
{
    protected static string $resource = KodResource::class;

    protected static ?string $title = '';

    #[Override]
    public static function canAccess(array $parameters = []): bool
    {
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
