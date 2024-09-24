<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class Qr extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'QR';

    protected static ?string $navigationIcon = 'solar-qr-code-outline';

    public function getTitle(): HtmlString
    {
        $kod = $this->getRecord()->sub ? $this->getRecord()->fullSub : $this->getRecord()->fullKod;

        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$kod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">QR</span></span>'));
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
