<?php

declare(strict_types=1);

namespace App\Filament\App\Pages;

use App\Models\Kod;
use App\Models\ReservedKod;
use Cart;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Livewire\Attributes\Validate;
use Override;

final class Search extends Page implements HasForms
{
    use InteractsWithForms;

    #[Validate('required|min:5|max:33|regex:/^[a-zA-Z0-9~._-]+$/', as: 'search Kod')]
    public string $searchKod = '';

    public ?bool $available = null;

    public ?bool $global = true;

    public ?bool $country = true;

    public ?bool $isKodInCart = false;

    public ?bool $isKodCountryInCart = false;

    protected static ?string $navigationIcon = 'lucide-search-code';

    protected static string $view = 'filament.app.pages.search';

    protected static ?int $navigationSort = 30;

    protected ?string $heading = '';

    #[Override]
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public function search(): void
    {
        $this->searchKod = $this->sanitize($this->searchKod);

        try {
            $this->validate();

            $this->global = Kod::withoutGlobalScopes(['owner'])
                ->where('kod', $this->searchKod)
                ->whereNull('parent_id')
                ->whereNull('country')
                ->exists() || ReservedKod::where('kod', $this->searchKod)->whereNull('country')->exists();

            if (auth()->user()?->country?->iso2) {
                $this->country = Kod::withoutGlobalScopes(['owner'])
                    ->where('kod', $this->searchKod)
                    ->whereNull('parent_id')
                    ->where('country', auth()->user()?->country?->iso2)
                    ->exists()
                    || ReservedKod::where('kod', $this->searchKod)->whereNull('country')->exists()
                    || ReservedKod::where('kod', $this->searchKod)->where('country', auth()->user()?->country?->iso2)->exists();
            }

            $this->available = ! ($this->global && $this->country);

        } catch (\Illuminate\Validation\ValidationException) {
            $this->available = false;
        }
    }

    public function addToCart($product_id, $name, $price): void
    {
        Cart::session(auth()->id())
            ->add([
                'id' => $name,
                'name' => $name,
                'price' => $price,
                'quantity' => 1,
                'attributes' => ['year' => 1],
            ]);
        $this->dispatch('cartUpdated');
        if ($product_id === '1') {
            $this->isKodInCart = $this->isItemInCart($name);
        } else {
            $this->isKodCountryInCart = $this->isItemInCart($name);
        }
    }

    public function isItemInCart($id): bool
    {
        $item = Cart::session(auth()->id())
            ->get($id);

        return (bool) $item;
    }

    public function purchase($kod): void
    {
        // Logic to handle the Kod purchase
        session()->flash('message', "You've successfully purchased {$kod}");
    }

    protected function sanitize(string $searchKod): string
    {
        return preg_replace('/[^a-zA-Z0-9~._-]/', '', $searchKod);
    }
}
