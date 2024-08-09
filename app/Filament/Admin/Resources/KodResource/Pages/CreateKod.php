<?php

namespace App\Filament\Admin\Resources\KodResource\Pages;

use App\Filament\Admin\Resources\KodResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKod extends CreateRecord
{
    protected static string $resource = KodResource::class;

    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }
}
