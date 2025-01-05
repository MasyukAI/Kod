<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

final class KodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'user_id' => User::factory()->create()->id,
            //            'kod' => 'saiffil', // Example: kodA1B2
            'name' => fake()->name, // Example: "Sample Kod Name"
            //            'is_active' => 80, // 80% chance of being active
            //            'country' => 'my', // Random country code or null
            //            'sub' => 'haniza', // Example: subAB
            //            'created_at' => now(),
            //            'updated_at' => now(),
        ];
    }
}
