<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods\Pages;

use App\Filament\App\Resources\Kods\KodResource;
use App\Filament\App\Resources\Kods\Widgets\HubDailyAccessed;
use App\Filament\App\Resources\Kods\Widgets\HubDailyAccessedMethod;
use App\Filament\App\Resources\Kods\Widgets\KodDailyAccessed;
use App\Filament\App\Resources\Kods\Widgets\KodDailyAccessedMethod;
use App\Filament\App\Resources\Kods\Widgets\KodOverview;
use App\Filament\App\Traits\BackToMain;
use App\Models\Kod;
use BackedEnum;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;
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

    protected static string|BackedEnum|null $navigationIcon = 'majestic-analytics-plus-line';

    #[Override]
    public function getTitle(): HtmlString
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Analytics</span></span>'));
    }

    #[Override]
    public function infolist(Schema $schema): Schema
    {
        return $schema;
    }

    #[Override]
    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }

    #[Override]
    protected function getHeaderWidgets(): array
    {
        return [
            KodOverview::class,
            KodDailyAccessed::class,
            KodDailyAccessedMethod::class,
            HubDailyAccessed::class,
            HubDailyAccessedMethod::class,
        ];
    }
}
