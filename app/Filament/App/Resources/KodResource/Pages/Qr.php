<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Pages;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Livewire;
use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use App\Livewire\App\HubQrKod;
use App\Livewire\App\QrKod as QrKodComponent;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Override;

final class Qr extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'QR';

    protected static string | \BackedEnum | null $navigationIcon = 'solar-qr-code-outline';

    #[Override]
    public function getTitle(): HtmlString
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">QR</span></span>'));
    }

    #[Override]
    public function infolist(Schema $schema): Schema
    {
        return $infolist
            ->schema([
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make('Tab 1')
                            ->label(new HtmlString(Blade::render('<span class="inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-8 h-8" /><x-gmdi-chevron-right-r class="w-8 h-8" />
            </span>')))
                            ->schema([
                                Livewire::make(QrKodComponent::class)->key('qr'),
                            ]),
                        Tab::make('Tab 2')
                            ->label(new HtmlString(Blade::render('<span class="inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-8 h-8" />@<x-gmdi-chevron-right-r class="w-8 h-8" />
            </span>')))
                            ->schema([
                                Livewire::make(HubQrKod::class)->key('hub'),
                            ]),
                    ])
//                    ->persistTab()
                    ->id('qr-tabs')
                    ->visible(fn (): bool => $this->record->parent_id === null)
                    ->contained(false),
                Livewire::make(QrKodComponent::class)->key('qr')
                    ->visible(fn () => $this->record->parent_id),
            ])->columns(1);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }
}
