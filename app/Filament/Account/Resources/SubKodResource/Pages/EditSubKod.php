<?php

namespace App\Filament\Account\Resources\SubKodResource\Pages;

use App\Filament\Account\Resources\SubKodResource;
use App\Filament\Traits\HasParentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;

class EditSubKod extends EditRecord
{
    use HasParentResource;

    protected static string $resource = SubKodResource::class;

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

    protected function getRedirectUrl(): string
    {
        return $this->previousUrl ?? static::getParentResource()::getUrl('subs.index', [
            'parent' => $this->parent,
        ]);
    }

    protected function configureDeleteAction(Actions\DeleteAction $action): void
    {
        $resource = static::getResource();

        $action->authorize($resource::canDelete($this->getRecord()))
            ->successRedirectUrl(static::getParentResource()::getUrl('subs.index', [
                'parent' => $this->parent,
            ]));
    }
}
