<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use CodeWithDennis\SimpleAlert\Components\Infolists\SimpleAlert;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class Analytics extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Analytics';

    protected static ?string $navigationIcon = 'majestic-analytics-plus-line';

    public function getTitle(): HtmlString
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->getRecord()->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Analytics</span></span>'));
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                SimpleAlert::make('alert')
                    ->warning()
                    ->title(new HtmlString('<strong>Hoorraayy! Char key! 🎉</strong>'))
                    ->description('Lore3 ipsum dolor sit amet consectetur adipisicing elit.')
                    ->link('https://filamentphp.com')
                    ->linkLabel('Read more!'),
            ]);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }
}
