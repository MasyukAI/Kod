<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class CartItem extends Model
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
