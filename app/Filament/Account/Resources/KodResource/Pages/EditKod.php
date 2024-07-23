<?php

namespace App\Filament\Account\Resources\KodResource\Pages;

use App\Filament\Account\Resources\KodResource;
use App\Filament\Account\Traits\BackToMain;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class EditKod extends EditRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Edit';

    public function getTitle(): string|Htmlable
    {
        return new HtmlString('Edit < <span class="kod-heading-style">'.($this->getRecord()->parent_id ? $this->getRecord()->primary->kod.'/' : '').$this->getRecord()->kod.'</span> >');
    }
}
