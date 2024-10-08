<?php

namespace App\Filament\App\Pages;

use App\Models\Kod;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Livewire\Attributes\Validate;

class Search extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.app.pages.search';

    protected static ?int $navigationSort = 30;

    #[Validate('required|min:5|max:33|regex:/^[a-zA-Z0-9~._\/-]+$/')]
    public string $searchKod = '';

    public ?bool $available = null;

    public Collection $results;

    protected ?string $heading = '';

    public function search(): void
    {
        $this->validate();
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

    //    public function updatedSearchKod(): void
    //    {
    //
    //        $this->searchKod = $this->sanitize($this->searchKod);
    //        //        $this->resetValidation();
    //        //        $this->resetExcept('searchKod');
    //
    //        //        $this->handleInputKod();
    //    }

    public function purchase($kod)
    {
        // Logic to handle the Kod purchase
        session()->flash('message', "You've successfully purchased {$kod}");
    }

    //    public function handleInputKod(): void
    //    {
    //        if (! empty($this->searchKod)) {
    //            $this->validate();
    //
    //            $kodWithoutAt = preg_replace('/^@/', '', $this->searchKod);
    //
    //            if (str_contains($kodWithoutAt, '/')) {
    //                $parts = explode('/', $kodWithoutAt);
    //
    //                if (count($parts) === 2) {
    //                    if (Str::length($parts[0]) === 2) {
    //                        [$this->country, $this->theKod] = $parts;
    //                    } else {
    //                        [$this->theKod, $this->theSub] = $parts;
    //                    }
    //                } elseif (count($parts) === 3) {
    //                    [$this->country, $this->theKod, $this->theSub] = $parts;
    //                } else {
    //                    redirect('/');
    //                }
    //            } else {
    //                $this->theKod = $kodWithoutAt;
    //            }
    //
    //            //            $this->query();
    //        }
    //    }

    protected function sanitize(string $inputKod): string
    {
        return preg_replace('/[^a-zA-Z0-9~._@\/-]/', '', $inputKod);
    }
}
