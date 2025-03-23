<?php

declare(strict_types=1);

namespace App\Livewire\Cart;

use Cart;
use Joelwmale\Cart\Exceptions\InvalidItemException;
use Livewire\Component;

final class AddToCart extends Component
{
    public $name;

    public $price;

    public $quantity = 1;

    public $product_id;

    public $year = 1;

    /**
     * @throws InvalidItemException
     */
    public function addToCart(): void
    {
        Cart::add([
            'id' => $this->name,
            'name' => $this->name,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'attributes' => ['year' => $this->year],
        ]);

        $this->dispatch('cartUpdated');
        $this->isItemInCart();
    }

    public function isItemInCart()
    {
        return Cart::get($this->name);
    }

    //    private function findItem($itemId, $itemType)
    //    {
    //        // Logic to find item based on its type
    //        return match ($itemType) {
    //            'kod' => Kod::find($itemId),
    //            'subscription' => Subscription::find($itemId),
    //            default => null,
    //        };
    //    }
}
