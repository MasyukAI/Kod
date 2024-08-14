<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class Edit extends EditRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Edit';

    protected static ?string $navigationIcon = 'far-edit';

    public function getTitle(): string|Htmlable
    {
        return new HtmlString('Edit < <span class="kod-heading-style">'.($this->getRecord()->parent_id ? $this->getRecord()->primary->kod.'/' : '').$this->getRecord()->kod.'</span> >');
    }
}
