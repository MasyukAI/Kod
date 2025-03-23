<?php

declare(strict_types=1);

namespace App\Livewire\Cart;

use App\Contracts\CartItemInterface;
use App\Models\CartItems\KodItem;
use App\Models\CartItems\SubscriptionItem;
use Exception;
use Joelwmale\Cart\Exceptions\InvalidItemException;
use Joelwmale\Cart\Facades\CartFacade as Cart;
use Livewire\Component;

final class CartService extends Component
{
    public static function removeItem($id): void
    {
        \Cart::remove($id);
        new self()->dispatch('cartUpdated');
    }

    public function mount(): void {}

    /**
     * @throws InvalidItemException
     */
    public function addItem(CartItemInterface $item): void
    {
        $cartData = $item->getCartData();
        \Cart::add($cartData);
    }

    public function getItemsTotal()
    {
        // \Cart::session(auth()->id());

        return $this->getContent()->count();
    }

    public function getContent()
    {
        return Cart::getContent();
    }

    /**
     * @throws Exception
     */
    public function processCheckout(): void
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

    /**
     * @throws Exception
     */
    private function createCartItemInstance(string $type, $item): KodItem|SubscriptionItem
    {
        // Example: Create an instance based on the item type.
        return match ($type) {
            'kod' => new KodItem($item->id, $item->name, $item->price, $item->attributes->duration),
            'subscription' => new SubscriptionItem($item->id, $item->name, $item->price, $item->attributes->duration),
            default => throw new Exception('Unknown item type.'),
        };
    }
}
