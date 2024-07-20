<?php

namespace App\Filament\Account\Resources\KodResource\Pages;

use App\Filament\Account\Resources\KodResource;
use App\Filament\Traits\HasParentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;

class ListKods extends ListRecords
{
    use HasParentResource;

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
                ->successRedirectUrl(fn ($record): string => route('filament.account.resources.kods.actions', [
                    'record' => $record->id,
                ]))
                ->mutateFormDataUsing(function (array $data): array {
                    $data['user_id'] = auth()->id();

                    $data['kod'] = $data['kod'].'kod';

                    return $data;
                }),
        ];
    }

    //    protected function getTableQuery(): ?Builder
    //    {
    //        //        if ($this->parent) {
    //        //            return static::getResource()::getEloquentQuery()->where('parent_id', $this->parent->id);
    //        //        }
    //
    //        return static::getResource()::getEloquentQuery()->where('parent_id', null);
    //    }
}
