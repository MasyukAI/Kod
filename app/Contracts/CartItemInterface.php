<?php

declare(strict_types=1);

namespace App\Contracts;

interface CartItemInterface
{
    /**
     * Get the data required to add this item to the cart.
     * Should return an array containing 'id', 'name', 'price', 'quantity', and 'attributes'.
     */
    public function getCartData(): array;

    /**
     * Process this item during checkout.
     * This method can handle any specific logic like generating access codes, starting subscriptions, etc.
     */
    public function processForCheckout();

    /**
     * Optional: Get any specific discount for the item.
     */
    public function getDiscount(): float;

    /**
     * Optional: Calculate any tax if applicable.
     */
    public function calculateTax(): float;
}
