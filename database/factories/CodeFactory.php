<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Code>
 */
class CodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $length = fake()->numberBetween(5, 17);

        $type = fake()->randomElement(['url', 'message']);

        $data = null;
        if ($type === 'url') {
            $value = fake()->url();
        } else {
            $value = fake()->sentence();
        }

        return [
            'user_id' => fake()->numberBetween(1, 50),
            'code' => fake()->regexify('[A-Za-z0-9]{' . $length . '}'),
            'name' => fake()->username(),
            'description' => fake()->sentence(),
            'type' => $type,
            'value' => $value,
            'status' => fake()->randomElement([0,1])
        ];
    }
}
