<?php

declare(strict_types=1);

namespace App\Livewire\Cart;

use Cart;
use Livewire\Component;

final class CartButton extends Component
{
    public $itemCount;

    public $cartCount;

    public $totalPrice;

    protected $listeners = ['cartUpdated' => 'updateCart'];

    public function mount(CartService $cart): void
    {
        $this->updateCart($cart);
    }

    public function updateCart(CartService $cart): void
    {
        $this->itemCount = $cart->getItemsTotal();
        $this->totalPrice = Cart::getTotal();
    }

    public function render()
    {
        return view('livewire.cart.cart-button');
    }
}
