<?php

namespace App\Filament\Account\Resources\KodResource\Pages;

use App\Filament\Account\Resources\KodResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;

class EditKod extends EditRecord
{
    protected static string $resource = KodResource::class;

    public function getTitle(): string|Htmlable
    {
        return new HtmlString('Edit < <span class="kod-heading-style">'.($this->getRecord()->parent_id ? $this->getRecord()->primary->kod.'/' : '').$this->getRecord()->kod.'</span> >');
    }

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
            //            Actions\DeleteAction::make(),
        ];
    }
}
