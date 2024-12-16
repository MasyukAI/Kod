<?php

declare(strict_types=1);

namespace App\Models\CartItems;

use App\Contracts\CartItemInterface;

final class KodItem implements CartItemInterface
{
    private $id;

    private $name;

    private $price;

    private $duration;

    public function __construct($id, $name, $price, $duration = 'lifetime')
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->duration = $duration;
    }

    public function getCartData(): array
    {
        return [
            'id' => 'kod_'.$this->id,
            'name' => $this->name,
            'price' => $this->price,
            'quantity' => 1,
            'attributes' => [
                'type' => 'kod',
                'duration' => $this->duration,
            ],
        ];
    }

    public function processForCheckout()
    {
        // Example: Generate access code for the Kod and store it in the database.
        // AccessCode::create(['kod_id' => $this->id, 'user_id' => auth()->id()]);
    }

    public function getDiscount(): float
    {
        return 0; // No discount by default, but this can be customized.
    }

    public function calculateTax(): float
    {
        return $this->price * 0.1; // Example: 10% tax rate.
    }
}
