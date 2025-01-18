<?php

declare(strict_types=1);

namespace App\Models\CartItems;

use App\Contracts\CartItemInterface;

final class SubscriptionItem implements CartItemInterface
{
    public function __construct(private $id, private $name, private $price, private $duration = 'monthly')
    {
    }

    public function getCartData(): array
    {
        return [
            'id' => 'subscription_'.$this->id,
            'name' => $this->name,
            'price' => $this->price,
            'quantity' => 1,
            'attributes' => [
                'type' => 'subscription',
                'duration' => $this->duration,
            ],
        ];
    }

    public function processForCheckout(): void
    {
        // Example: Create a new subscription record in the database.
        // Subscription::create(['user_id' => auth()->id(), 'plan' => $this->id, 'duration' => $this->duration]);
    }

    public function getDiscount(): float
    {
        return $this->price * 0.05; // Example: 5% discount for subscriptions.
    }

    public function calculateTax(): float
    {
        return $this->price * 0.08; // Example: 8% tax rate.
    }
}
