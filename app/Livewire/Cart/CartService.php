<?php

declare(strict_types=1);

namespace App\Livewire\Cart;

use App\Contracts\CartItemInterface;
use Exception;
use Livewire\Component;
use Wearepixel\Cart\Facades\CartFacade as Cart;

final class CartService extends Component
{
    public static function removeItem($id): void
    {
        Cart::session(auth()->id())->remove($id);
        self::dispatch('cartUpdated');
    }

    public function mount() {}

    public function addItem(CartItemInterface $item)
    {
        $cartData = $item->getCartData();
        Cart::add($cartData);
    }

    public function getItemsTotal()
    {
        \Cart::session(auth()->id());

        return $this->getContent()->count();
    }

    public function getContent()
    {
        return Cart::getContent();
    }

    public function processCheckout()
    {
        $cartItems = $this->getCartItems();

        foreach ($cartItems as $item) {
            $itemType = $item->attributes->type;

            // Using a factory pattern to get the instance of the CartItemInterface.
            $cartItem = $this->createCartItemInstance($itemType, $item);

            // Process the checkout logic for each item.
            $cartItem->processForCheckout();
        }

        // After processing, clear the cart.
        Cart::clear();
    }

    public function getCartItems()
    {
        return Cart::getContent();
    }

    private function createCartItemInstance(string $type, $item): CartItemInterface
    {
        // Example: Create an instance based on the item type.
        switch ($type) {
            case 'kod':
                return new KodItem($item->id, $item->name, $item->price, $item->attributes->duration);
            case 'subscription':
                return new SubscriptionItem($item->id, $item->name, $item->price, $item->attributes->duration);
                // Add cases for other item types.
            default:
                throw new Exception('Unknown item type.');
        }
    }
}
