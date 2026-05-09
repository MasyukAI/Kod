<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods\Pages;

use App\Filament\App\Resources\Kods\KodResource;
use App\Filament\App\Traits\BackToMain;
use App\Livewire\App\ActionSetupKod;
use App\Models\Kod;
use BackedEnum;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Override;

/**
 * @property Kod $record
 */
final class Actions extends ViewRecord
{
    use BackToMain;

    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Actions';

    protected static string|BackedEnum|null $navigationIcon = 'eos-keyboard-return';

    #[Override]
    public function getTitle(): Htmlable
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Actions</span></span>'));
    }

    #[Override]
    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }

    #[Override]
    public function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Livewire::make(ActionSetupKod::class),
        ]);

        // ([
        //         Livewire::make(ActionSetupKod::class),
        //     ])->columns(1);
    }
}
