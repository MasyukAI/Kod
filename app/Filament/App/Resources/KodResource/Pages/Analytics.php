<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class Analytics extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Analytics';

    protected static ?string $navigationIcon = 'majestic-analytics-plus-line';

    public function getTitle(): string
    {
        return $this->getRecord()->parent_id ? '< '.$this->getRecord()->sub.' > Analytics' : '< '.$this->getRecord()->kod.' > Analytics';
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
