<?php

declare(strict_types=1);

namespace App\Filament\App\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Override;

final class Cart extends Page
{
    public $content;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-cart';

    protected string $view = 'filament.app.pages.cart';

    protected static bool $shouldRegisterNavigation = true;

    protected static ?int $navigationSort = 35;

    protected ?string $heading = '';

    #[Override]
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    // public function mount(): void
    // {
    //     $this->content = \Cart::session(auth()->id())->getContent();
    // }

    public function removeItem($id): void
    {
        // \Cart::session(auth()->id())->remove($id);
        $this->updateCart();
        $this->dispatch('cartUpdated');
    }

    public function updateCart(): void
    {
        $this->content = \Cart::getContent();
    }

    public function subTotal()
    {
        return \Cart::getSubTotal();
    }

    public function total()
    {
        return \Cart::getTotal();
    }
}
