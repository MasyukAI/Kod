<?php

namespace App\Filament\Account\Resources\CodeResource\Pages;

use App\Filament\Account\Resources\CodeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCode extends CreateRecord
{
    protected static string $resource = CodeResource::class;

    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        $data['code'] = $data['code'].'kod';

        return $data;
    }
}
