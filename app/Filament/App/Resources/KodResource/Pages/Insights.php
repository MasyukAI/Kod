<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class Insights extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Insights';

    protected static ?string $navigationIcon = 'carbon-ibm-aiops-insights';

    public function getTitle(): string
    {
        return $this->getRecord()->parent_id ? '< '.$this->getRecord()->sub.' > Insights' : '< '.$this->getRecord()->kod.' > Insights';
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
