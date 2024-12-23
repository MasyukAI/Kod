<?php

declare(strict_types=1);

namespace App\Filament\App\Traits;

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

trait BackToMain
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('main')
                ->icon('elemplus-back')
                ->hidden(fn ($record): bool => $record->parent_id === null)
                ->label(fn (): HtmlString => new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="align-middle">Back to</span>
                        <x-gmdi-chevron-left-r class="w-6 h-6" /><span class="text-xl align-middle">'.$this->getRecord()->primary->fullKod.'</span><x-gmdi-chevron-right-r class="w-6 h-6" /></span>')))
                ->url(fn ($record) => route('filament.'.Filament::getCurrentPanel()->getId().'.resources.kods.actions',
                    ['record' => $record->primary->id, 'tenant' => Filament::getTenant()?->id])),
        ];
    }
}
