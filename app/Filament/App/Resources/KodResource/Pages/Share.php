<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class Share extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Share';

    protected static ?string $navigationIcon = 'phosphor-share-network-bold';

    public function getTitle(): string
    {
        return $this->getRecord()->parent_id ? 'Share < '.$this->getRecord()->sub.' >' : 'Share < '.$this->getRecord()->kod.' >';
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return static::getResource()::share($infolist);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }
}
