<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ActionType>
 */
final class ActionTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->word(),
            'protocol' => fake()->randomElement(['http', 'https', null]),
            'action' => fake()->word(),
            'sort' => fake()->numberBetween(1, 100),
        ];
    }
}
