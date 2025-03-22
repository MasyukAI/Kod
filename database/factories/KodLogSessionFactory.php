<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

final class KodLogSessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'session_id' => fake()->uuid,
            'user_id' => null,
            'ref_url' => fake()->url,
            'ip' => fake()->ipv4,
            'location' => json_encode([
                'city' => fake()->city,
                'country' => fake()->country,
            ]),
            'user_agent' => fake()->userAgent,
            'device_type' => fake()->randomElement(['desktop', 'mobile', 'tablet']),
            'is_bot' => false,
        ];
    }
}
