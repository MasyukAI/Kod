<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class ListKods extends ListRecords
{
    protected static string $resource = KodResource::class;

    public bool $checkAvailability = false;

    public ?bool $kodAvailability = null;

    public array $data = [];

    public function getTitle(): string|Htmlable
    {
        return new HtmlString(Blade::render('<span class="inline-flex items-center"><x-untitledui-code-snippet class="w-10 h-10" /><span class="ml-2 align-middle">Kods</span></span>'));
    }

    protected function paginateTableQuery(Builder $query): Paginator
    {
        return $query->simplePaginate(($this->getTableRecordsPerPage() === 'all') ? $query->count() : $this->getTableRecordsPerPage());
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
