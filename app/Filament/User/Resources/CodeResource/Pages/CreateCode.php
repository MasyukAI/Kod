<?php

namespace App\Filament\User\Resources\CodeResource\Pages;

use App\Filament\User\Resources\CodeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCode extends CreateRecord
{
    protected static string $resource = CodeResource::class;

    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }
}
