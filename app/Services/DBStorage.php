<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CartStorage;
use Joelwmale\Cart\CartCollection;

final class DBStorage
{
    public function get($key): CartCollection|array
    {
        if ($this->has($key) instanceof \App\Models\CartStorage) {
            return new CartCollection(CartStorage::find($key)->cart_data);
        }

        return [];
    }

    public function has($key): ?CartStorage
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
