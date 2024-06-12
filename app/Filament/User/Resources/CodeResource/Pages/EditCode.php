<?php

namespace App\Filament\User\Resources\CodeResource\Pages;

use App\Filament\User\Resources\CodeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Livewire\Attributes\On;

class EditCode extends EditRecord
{
    protected static string $resource = CodeResource::class;

    #[On('deactivateCode')]
    public function refresh(): void
    {
        $this->refreshFormData([
            'is_active',
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
