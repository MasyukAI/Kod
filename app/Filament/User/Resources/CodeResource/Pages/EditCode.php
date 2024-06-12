<?php

namespace App\Filament\User\Resources\CodeResource\Pages;

use App\Filament\User\Resources\CodeResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Livewire\Attributes\On;

class EditCode extends EditRecord
{
    protected static string $resource = CodeResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Edit <'.$this->getRecord()->code.'>';
    }

    #[On('refreshCode')]
    public function refresh(): void
    {
        $this->refreshFormData([
            'is_active',
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            //            Actions\DeleteAction::make(),
        ];
    }
}
