<?php

namespace App\Livewire\Cart;

use Livewire\Component;

class AddToCart extends Component
{
    public $kodId;

    public $quantity = 1;

    public $type;

    public $name;

    public $price;

    public function addToCart()
    {
        //        // Example: find item based on the type and ID (you could add logic to handle different models)
        //        $item = $this->findItem($itemId, $itemType);
        //
        //        if (! $item) {
        //            return; // Handle the case where the item is not found.
        //        }

        \Cart::session(auth()->id())
            ->add([
                'id' => $this->name,
                'name' => $this->name,
                'price' => $this->price,
                'quantity' => 1,
                'attributes' => ['type' => $this->type],
            ]);

        $this->dispatch('cartUpdated');

        //        Cart::add([
        //            'type' => $this->type,
        //            'name' => $this->name,
        //            'price' => $this->price,
        //            'quantity' => 1,
        //        ]);

        //        $this->updateCart();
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
