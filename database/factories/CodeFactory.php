<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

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

        if ($type === 'url') {
            $value = fake()->url();
        } else {
            $value = fake()->sentence();
        }

        return [
            'user_id' => UserFactory::create()->id,
            'code' => fake()->regexify('[A-Za-z0-9]{'.$length.'}'),
            'name' => fake()->name(),
            'description' => fake()->sentence(),
            'type' => $type,
            'value' => $value,
            'passcode' => fake()->numberBetween(100000, 999999),
            'status' => fake()->boolean(),
        ];
    }
}
