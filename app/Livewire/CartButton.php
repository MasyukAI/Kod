<?php

namespace App\Livewire;

use Livewire\Component;

class CartButton extends Component
{
    public $cartCount;

    protected $listeners = [
        'cartUpdated' => 'updateCartCount',
    ];

    public function mount()
    {
        $this->updateCartCount();
    }

    public function updateCartCount()
    {
        // Update the cart count by getting the total items in the cart.
        $this->cartCount = \Cart::getTotalQuantity();
    }

    public function render()
    {
        return view('livewire.cart-button');
    }
}
