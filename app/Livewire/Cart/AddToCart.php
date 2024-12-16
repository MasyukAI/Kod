<?php

declare(strict_types=1);

namespace App\Livewire\Cart;

use Cart;
use Livewire\Component;

final class AddToCart extends Component
{
    public $name;

    public $price;

    public $quantity = 1;

    public $product_id;

    public $year = 1;

    public function addToCart()
    {
        Cart::session(auth()->id())
            ->add([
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
        return Cart::session(auth()->id())
            ->get($this->name);
    }

    private function findItem($itemId, $itemType)
    {
        // Logic to find item based on its type
        switch ($itemType) {
            case 'kod':
                return Kod::find($itemId);
            case 'subscription':
                return Subscription::find($itemId);
                // Add other cases for different item types as needed
            default:
                return null;
        }
    }
}
