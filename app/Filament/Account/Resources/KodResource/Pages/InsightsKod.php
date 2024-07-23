<?php

namespace App\Filament\Account\Resources\KodResource\Pages;

use App\Filament\Account\Resources\KodResource;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class InsightsKod extends ViewRecord
{
    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Insights';

    public function getTitle(): string
    {
        return $this->getRecord()->parent_id ? '< '.$this->getRecord()->primary->kod.'/'.$this->getRecord()->kod.' > ' : '< '.$this->getRecord()->kod.' > Overview';
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return static::getResource()::insights($infolist);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }

    protected function getHeaderActions(): array
    {
        return [
            //            EditAction::make()->modalHeading('Edit Kod'),
            //            Action::make('Maxximizer')
            //                ->label('Maxximizer')
            //                ->url(fn ($record): string => route('maxximizer-login', ['id' => $record->f_code]))
            //                ->openUrlInNewTab(),
        ];
    }
}
