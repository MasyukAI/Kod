<?php

namespace App\Filament\Account\Resources\KodResource\Pages;

use App\Filament\Account\Resources\KodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ListKods extends ListRecords
{
    protected static string $resource = KodResource::class;

    protected function paginateTableQuery(Builder $query): Paginator
    {
        return $query->simplePaginate(($this->getTableRecordsPerPage() === 'all') ? $query->count() : $this->getTableRecordsPerPage());
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->icon('heroicon-m-plus')
                ->label('Create Kod')
                ->modalHeading('Create Kod')
                ->createAnother(false)
                ->successRedirectUrl(fn (Model $record): string => route('filament.account.resources.kods.edit', [
                    'record' => $record->id,
                ]))
                ->mutateFormDataUsing(function (array $data): array {
                    $data['user_id'] = auth()->id();

                    $data['kod'] = $data['kod'].'kod';

                    return $data;
                }),
        ];
    }

    protected function getTableQuery(): ?Builder
    {
        return static::getResource()::getEloquentQuery()->where('parent_id', null);
    }
}
