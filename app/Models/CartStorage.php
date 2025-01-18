<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class CartStorage extends Model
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
