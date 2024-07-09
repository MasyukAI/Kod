<?php

namespace App\Filament\Account\Resources\CodeResource\Pages;

use App\Filament\Account\Resources\CodeResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;

class EditCode extends EditRecord
{
    protected static string $resource = CodeResource::class;

    public function getTitle(): string|Htmlable
    {
        return new HtmlString('Edit < <span class="kod-heading-style">'.$this->getRecord()->code.'</span> >');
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
