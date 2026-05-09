<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods\Pages;

use App\Filament\App\Resources\Kods\KodResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Override;

final class ListKods extends ListRecords
{
    public bool $checkAvailability = false;

    public ?bool $kodAvailability = null;

    public bool $countryChecked = false;

    public array $data = [];

    protected static string $resource = KodResource::class;

    #[Override]
    public function getTitle(): Htmlable
    {
        return new HtmlString(Blade::render('<span class="inline-flex items-center"><x-untitledui-code-snippet class="w-10 h-10" /><span class="ml-2 align-middle">Kods</span></span>'));
    }

    public function viewAction($record): void
    {
        to_route('filament.app.resources.kods.actions', ['record' => $record]);
    }

    #[Override]
    protected function getHeaderActions(): array
    {
        return [];
    }
}
