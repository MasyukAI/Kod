<?php

namespace App\Filament\Account\Resources\KodResource\Pages;

use App\Filament\Account\Resources\KodResource;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class QrKod extends ViewRecord
{
    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'QR';

    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return $parameters['record']->parent_id === null;
    }

    public function getTitle(): string
    {
        return $this->getRecord()->parent_id ? '< '.$this->getRecord()->primary->kod.'/'.$this->getRecord()->kod.' > ' : '< '.$this->getRecord()->kod.' > QR';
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
