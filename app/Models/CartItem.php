<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use \Sushi\Sushi;

    protected $rows = [
        [
            'type' => 'kod',
        ],
        [
            'type' => 'sub',
        ],
    ];
}
