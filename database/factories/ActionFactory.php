<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Action>
 */
class ActionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['url', 'message']);

        if ($type === 'url') {
            $value = fake()->url();
        } else {
            $value = fake()->sentence();
        }

        return [
            'type' => $type,
            'value' => $value,
            'is_active' => true,
        ];
    }
}
