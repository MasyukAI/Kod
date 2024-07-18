<?php

namespace App\Filament\Account\Resources\SubKodResource\Pages;

use App\Filament\Account\Resources\KodResource;
use App\Filament\Account\Resources\SubKodResource;
use App\Filament\Traits\HasParentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ListSubKods extends ListRecords
{
    use HasParentResource;

    protected static string $parentResource = KodResource::class;

    protected static string $resource = SubKodResource::class;

    public function getTitle(): string|Htmlable
    {
        return '< '.$this->parent->kod.' > Sub Kod';
    }

    protected function paginateTableQuery(Builder $query): Paginator
    {
        return $query->simplePaginate(($this->getTableRecordsPerPage() === 'all') ? $query->count() : $this->getTableRecordsPerPage());
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->icon('heroicon-m-plus')
                ->label('Create Sub Kod')
                ->modalHeading('Create Sub Kod')
                ->createAnother(false)
                ->successRedirectUrl(fn (Model $record): string => static::getParentResource()::getUrl('subs.edit', [
                    'parent' => $this->parent->id,
                    'record' => $record->id,
                ]))
                ->mutateFormDataUsing(function (array $data): array {
                    $data['parent_id'] = $this->parent->id;
                    $data['user_id'] = auth()->id();
                    $data['subkod'] = $this->parent->kod.'/'.$data['kod'];

                    return $data;
                }),
        ];
    }
}
