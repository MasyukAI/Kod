<?php

declare(strict_types=1);

namespace App\Models;

final class CartItem extends BaseModel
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
