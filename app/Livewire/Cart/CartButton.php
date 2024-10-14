<?php

namespace App\Livewire\Cart;

use Livewire\Component;

class CartButton extends Component
{
    public $itemCount;

    public $cartCount;

    public $totalPrice;

    protected $listeners = ['cartUpdated' => 'updateCart'];

    public function mount(CartService $cart)
    {
        $this->updateCart($cart);
    }

    public function updateCart(CartService $cart)
    {
        $this->itemCount = $cart->getItemsTotal();
        $this->totalPrice = \Cart::getTotal();
    }

    public function render()
    {
        return view('livewire.cart.cart-button');
    }
}
