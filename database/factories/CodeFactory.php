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

        $type = fake()->randomElement(['url', 'message']);

        if ($type === 'url') {
            $value = fake()->url();
        } else {
            $value = fake()->sentence();
        }

        return [
            'user_id' => User::factory()->create()->id,
            'code' => fake()->regexify('[A-Za-z0-9]{'.$length.'}'),
            'name' => fake()->name(),
            'description' => fake()->sentence(),
            'type' => $type,
            'value' => $value,
            'is_active' => fake()->boolean(),
            'is_secure' => fake()->randomElement(['passcode', 'password']),
            'passcode' => fake()->numberBetween(100000, 999999),
            'password' => fake()->password(),
            'status' => fake()->randomElement(['active', 'reviewing', 'banned']),
        ];
    }
}
