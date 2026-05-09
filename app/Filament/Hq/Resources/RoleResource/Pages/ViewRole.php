<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\RoleResource\Pages;

use App\Filament\Hq\Resources\RoleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Override;

final class ViewRole extends ViewRecord
{
    protected static string $resource = RoleResource::class;

    #[Override]
    protected function getActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
