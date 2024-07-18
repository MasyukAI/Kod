<?php

namespace App\Filament\Resources\KodResource\Pages;

use App\Filament\Resources\KodResource;
use Filament\Resources\Pages\EditRecord;
use Livewire\Attributes\On;

class EditKod extends EditRecord
{
    protected static string $resource = KodResource::class;

    #[On('refreshKod')]
    public function refresh(): void
    {
        $this->refreshFormData([
            'is_active',
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            //Actions\DeleteAction::make(),
        ];
    }
}
