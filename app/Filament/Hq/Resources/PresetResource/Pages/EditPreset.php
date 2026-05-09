<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\PresetResource\Pages;

use App\Filament\Hq\Resources\PresetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Override;

final class EditPreset extends EditRecord
{
    protected static string $resource = PresetResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->data['preset-logo'] = null;
    }
}
