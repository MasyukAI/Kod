<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class Overview extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Overview';

    protected static ?string $navigationIcon = 'heroicon-s-eye';

    public function getTitle(): string
    {
        return $this->getRecord()->parent_id ? '< '.$this->getRecord()->sub.' > Overview' : '< '.$this->getRecord()->kod.' > Overview';
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return static::getResource()::overview($infolist);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }
}
