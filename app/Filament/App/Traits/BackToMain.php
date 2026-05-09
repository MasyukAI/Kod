<?php

declare(strict_types=1);

namespace App\Filament\App\Traits;

use App\Models\Company;
use App\Models\Kod;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

/**
 * @property Kod $record
 */
trait BackToMain
{
    protected function getHeaderActions(): array
    {
        /** @var Company|null $tenant */
        $tenant = Filament::getTenant();

        return [
            Action::make('main')
                ->icon('elemplus-back')
                ->hidden(fn ($record): bool => $record->parent_id === null)
                ->label(fn (): HtmlString => new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="align-middle">Back to</span>
                        <x-gmdi-chevron-left-r class="w-6 h-6" /><span class="text-xl align-middle">'.$this->record->primary->fullKod.'</span><x-gmdi-chevron-right-r class="w-6 h-6" /></span>')))
                ->url(fn ($record): string => route('filament.'.Filament::getCurrentOrDefaultPanel()->getId().'.resources.kods.subs',
                    [
                        'record' => $record->primary->id,
                        'tenant' => $tenant?->id,
                    ])),
        ];
    }
}
