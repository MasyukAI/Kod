<?php

namespace App\Services;

use App\Models\CartStorage;
use Wearepixel\Cart\CartCollection;

class DBStorage
{
    public function get($key)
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

    public function put($key, $value)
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
