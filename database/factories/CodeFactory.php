<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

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

        return [
            'user_id' => User::factory()->create()->id,
            'code' => fake()->regexify('[A-Za-z0-9]{'.$length.'}'),
            'name' => fake()->name(),
            'description' => fake()->sentence(),
            'is_active' => fake()->boolean(),
            'is_secure' => null,
            'passcode' => null,
            'password' => null,
            'status' => fake()->randomElement(['active', 'reviewing', 'banned']),
        ];
    }
}
