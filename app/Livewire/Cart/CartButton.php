<?php

declare(strict_types=1);

namespace App\Livewire\Cart;

use Cart;
use Livewire\Attributes\On;
use Livewire\Component;

final class CartButton extends Component
{
    public $itemCount;

    public $cartCount;

    public $totalPrice;

    public function mount(CartService $cart): void
    {
        $this->syncCartState($cart);
    }

    #[On('cartUpdated')]
    public function updateCart(CartService $cart): void
    {
        $this->syncCartState($cart);
    }

    private function syncCartState(CartService $cart): void
    {
        $this->itemCount = $cart->getItemsTotal();
        $this->totalPrice = Cart::getTotal();
    }
}
