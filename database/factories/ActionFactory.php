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
        $type = fake()->randomElement([1, 2, 3]);

        if ($type === 1 || $type === 2) {
            $value = fake()->url();
        } else {
            $value = fake()->sentence();
        }

        return [
            'action_type_id' => $type,
            'value' => $value,
            'is_active' => true,
        ];
    }
}
