<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CartStorage;
use Wearepixel\Cart\CartCollection;

final class DBStorage
{
    public function get($key): \Wearepixel\Cart\CartCollection|array
    {
        if ($this->has($key)) {
            return new CartCollection(CartStorage::find($key)->cart_data);
        } else {
            return [];
        }
    }

    public function has($key)
    {
        return CartStorage::find($key);
    }

    public function put($key, $value): void
    {
        if ($row = CartStorage::find($key)) {
            $row->cart_data = $value;
            $row->save();
        } else {
            CartStorage::create([
                'id' => $key,
                'cart_data' => $value,
            ]);
        }
    }
}
