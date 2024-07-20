<?php

namespace App\Filament\Account\Resources\KodResource\Pages;

use App\Filament\Account\Resources\KodResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateKod extends CreateRecord
{
    protected static string $resource = KodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->icon('heroicon-m-plus')
                ->label('Create Kodd')
                ->modalHeading('Create Kosd')
                ->createAnother(false)
                ->successRedirectUrl(fn (Model $record): string => route('filament.account.resources.kods.actions', [
                    'record' => $record->id,
                ]))
                ->mutateFormDataUsing(function (array $data): array {
                    $data['user_id'] = auth()->id();

                    $data['kod'] = $data['kod'].'kod';

                    return $data;
                }),
        ];
    }
}
