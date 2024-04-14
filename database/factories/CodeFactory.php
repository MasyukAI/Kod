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
        $type = fake()->randomElement(['url', 'message']);

        $data = null;
        if ($type === 'url') {
            $data = fake()->url();
        } else {
            $data = fake()->sentence(); // or any other way you want to generate a message
        }

        return [
            'user_id' => fake()->randomElement(['1', '2', '3', '4', '5', '6', '7', '8', '9', '10']),
            'code' => strtoupper(fake()->regexify('[A-Za-z0-9]{5}')),
            'type' => $type,
            'data' => $data,
        ];
    }
}
