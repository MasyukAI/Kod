<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

final class QrFactory extends Factory
{
    public function definition(): array
    {
        return [
            'is_hub' => false,
        ];
    }
}
