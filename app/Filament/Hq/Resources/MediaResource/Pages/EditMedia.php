<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\MediaResource\Pages;

use App\Filament\Hq\Resources\MediaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Override;

final class EditMedia extends EditRecord
{
    protected static string $resource = MediaResource::class;

    #[Override]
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
