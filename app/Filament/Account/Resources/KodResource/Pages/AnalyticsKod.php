<?php

namespace App\Filament\Account\Resources\KodResource\Pages;

use App\Filament\Account\Resources\KodResource;
use App\Filament\Account\Traits\BackToMain;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class AnalyticsKod extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Analytics';

    public function getTitle(): string
    {
        return $this->getRecord()->parent_id ? '< '.$this->getRecord()->primary->kod.'/'.$this->getRecord()->kod.' > ' : '< '.$this->getRecord()->kod.' > Analytics';
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return static::getResource()::insights($infolist);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }
}
