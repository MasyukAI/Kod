<?php

namespace App\Filament\Account\Resources\SubKodResource\Pages;

use App\Filament\Account\Resources\SubKodResource;
use App\Filament\Traits\HasParentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSubKod extends CreateRecord
{
    use HasParentResource;

    protected static string $resource = SubKodResource::class;

    //    protected function getRedirectUrl(): string
    //    {
    //        return $this->previousUrl ?? static::getParentResource()::getUrl('lessons.index', [
    //            'parent' => $this->parent,
    //        ]);
    //    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set the parent relationship key to the parent resource's ID.
        $data[$this->getParentRelationshipKey()] = $this->parent->id;

        return $data;
    }
}
