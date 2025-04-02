<?php

declare(strict_types=1);

namespace App\Filament\Hq\Resources\KodResource\Pages;

use App\Filament\Hq\Resources\KodResource;
use Filament\Resources\Pages\CreateRecord;
use Override;

final class CreateKod extends CreateRecord
{
    protected static string $resource = KodResource::class;

    #[Override]
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($data['expires_at'] === null) {
            $data['expires_at'] = now()->addYear();
        }

        return $data;
    }
}
