<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\PermissionResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Hq\Resources\PermissionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

final class EditPermission extends EditRecord
{
    protected static string $resource = PermissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
