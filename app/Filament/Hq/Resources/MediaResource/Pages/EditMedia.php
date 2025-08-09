<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\MediaResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Hq\Resources\MediaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

final class EditMedia extends EditRecord
{
    protected static string $resource = MediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->data['media'] = null;
    }
}
