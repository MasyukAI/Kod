<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Pages;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Livewire;
use App\Filament\App\Resources\KodResource;
use App\Filament\App\Traits\BackToMain;
use App\Livewire\ComingSoon;
use App\Models\Kod;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Override;

/**
 * @property Kod $record
 */
final class Insights extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Insights';

    protected static string | \BackedEnum | null $navigationIcon = 'carbon-ibm-aiops-insights';

    #[Override]
    public function getTitle(): HtmlString
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Insights</span></span>'));
    }

    #[Override]
    public function infolist(Schema $schema): Schema
    {
        return $infolist
            ->schema([
                Livewire::make(ComingSoon::class),
            ])->columns(1);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }
}
