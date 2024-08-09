<?php

namespace App\Filament\App\Traits;

use Filament\Actions\Action;

trait BackToMain
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('main')
                ->hidden(fn ($record): bool => $record->parent_id === null)
                ->color('success')
                ->label(fn ($record): string => 'Back to < '.$record->primary->kod.' >')
                ->url(fn ($record): string => route('filament.app.resources.kods.subs', ['record' => $record->primary->id])),
        ];
    }
}
