<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\PermissionResource\Pages;

use App\Filament\Hq\Resources\PermissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Override;

final class ListPermissions extends ListRecords
{
    protected static string $resource = PermissionResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
