<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\PermissionResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Hq\Resources\PermissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

final class ListPermissions extends ListRecords
{
    protected static string $resource = PermissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
