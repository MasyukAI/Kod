<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\ProductResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Hq\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Override;

final class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    #[Override]
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['price'] /= 100;

        return $data;
    }

    #[Override]
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['price'] *= 100;

        return $data;
    }
}
