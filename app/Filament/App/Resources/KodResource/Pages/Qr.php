<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class Qr extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'QR';

    protected static ?string $navigationIcon = 'solar-qr-code-outline';

    public function getTitle(): string
    {
        return $this->getRecord()->parent_id ? '< '.$this->getRecord()->sub.' > QR' : '< '.$this->getRecord()->kod.' > QR';
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return static::getResource()::qr($infolist);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }
}
