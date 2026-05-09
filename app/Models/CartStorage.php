<?php

declare(strict_types=1);

namespace App\Models;

final class CartStorage extends BaseModel
{
    protected $table = 'cart_storage';

    protected function setCartDataAttribute($value): void
    {
        $this->attributes['cart_data'] = serialize($value);
    }

    protected function getCartDataAttribute($value): mixed
    {
        return unserialize($value);
    }
}
