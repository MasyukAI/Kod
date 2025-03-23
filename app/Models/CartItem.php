<?php

declare(strict_types=1);

namespace App\Models;

use Sushi\Sushi;

final class CartItem extends BaseModel
{
    use Sushi;

    protected array $rows = [
        [
            'type' => 'kod',
        ],
        [
            'type' => 'sub',
        ],
    ];
}
