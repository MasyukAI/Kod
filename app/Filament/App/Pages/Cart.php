<?php

namespace App\Filament\App\Pages;

use Filament\Pages\Page;

class Cart extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.app.pages.cart';

    protected static bool $shouldRegisterNavigation = true;

    protected static ?int $navigationSort = 35;

    public $content;

    protected ?string $heading = '';

    public function mount()
    {
        $this->content = \Cart::session(auth()->id())->getContent();
    }

    public function removeItem($id)
    {
        \Cart::session(auth()->id())->remove($id);
        $this->updateCart();
        $this->dispatch('cartUpdated');
    }

    public function updateCart()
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
