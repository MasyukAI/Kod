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

    public string $searchKod = '';

    public ?bool $available = null;

    public Collection $results;

    protected ?string $heading = '';

    public function search(): void
    {
        $exists = Kod::withoutGlobalScopes(['user'])
            ->where('kod', $this->searchKod)
            ->whereNull('parent_id')
//            ->where('country', $country)
            ->exists();

        if ($exists) {
            $this->available = false;
        } else {
            $this->available = true;
        }
    }

    public function updatedSearchKod(): void
    {
        $this->searchKod = $this->sanitize($this->searchKod);
        $this->resetValidation();
        $this->resetExcept('searchKod');

        $this->handleInputKod();

        if ($this->kod) {
            $this->setHint();
            $this->prefetch();
        }
    }

    protected function sanitize(string $inputKod): string
    {
        return preg_replace('/[^a-zA-Z0-9~._@\/-]/', '', $inputKod);
    }

    public function purchase($kod)
    {
        // Logic to handle the Kod purchase
        session()->flash('message', "You've successfully purchased {$kod}");
    }
}
