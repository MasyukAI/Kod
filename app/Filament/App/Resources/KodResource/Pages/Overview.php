<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class Overview extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Overview';

    protected static ?string $navigationIcon = 'bi-eye';

    public function getTitle(): HtmlString
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->getRecord()->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Overview</span></span>'));
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                TextEntry::make('kod')
                    ->formatStateUsing(fn ($state) => '< '.$state.' >'),
                TextEntry::make('actions'),
                TextEntry::make('updated_at'),
                TextEntry::make('created_at'),
            ]);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }
}
