<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Action>
 */
final class ActionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name,
            'action_type_id' => 2, // Assuming ActionType has a factory
            'value' => $this->faker->url(),            // Generate a random URL
            'is_active' => $this->faker->boolean(),    // Random true/false for is_active
        ];
    }
}
