<?php

declare(strict_types=1);

namespace App\Models;

final class CartStorage extends BaseModel
{
    protected $table = 'cart_storage';

    public function setCartDataAttribute($value): void
    {
        $this->attributes['cart_data'] = serialize($value);
    }

    public function getCartDataAttribute($value): mixed
    {
        return unserialize($value);
    }
}
