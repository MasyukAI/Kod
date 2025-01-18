<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use App\Models\Kod;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Override;

/**
 * @property Kod $record
 */
final class Analytics extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Analytics';

    protected static ?string $navigationIcon = 'majestic-analytics-plus-line';

    #[Override]
    public function getTitle(): HtmlString
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Analytics</span></span>'));
    }

    #[Override]
    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist;
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }

    #[Override]
    protected function getHeaderWidgets(): array
    {
        return [
            KodResource\Widgets\KodOverview::class,
            KodResource\Widgets\KodDailyAccessed::class,
            KodResource\Widgets\KodDailyAccessedMethod::class,
            KodResource\Widgets\HubDailyAccessed::class,
            KodResource\Widgets\HubDailyAccessedMethod::class,
        ];
    }
}
