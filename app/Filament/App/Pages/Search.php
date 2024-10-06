<?php

namespace App\Filament\App\Pages;

use App\Models\Kod;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class Search extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.app.pages.search';

    protected static ?int $navigationSort = 30;

    public string $search = '';

    public ?bool $available = null;

    public Collection $results;

    protected ?string $heading = '';

    public function searchKod(): void
    {
        $exists = Kod::withoutGlobalScopes(['user'])
            ->where('kod', $this->search)
            ->whereNull('parent_id')
//            ->where('country', $country)
            ->exists();

        if ($exists) {
            $this->available = false;
        } else {
            $this->available = true;
        }
    }

    public function purchase($kod)
    {
        // Logic to handle the Kod purchase
        session()->flash('message', "You've successfully purchased {$kod}");
    }
}
