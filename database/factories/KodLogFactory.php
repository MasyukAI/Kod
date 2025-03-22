<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\KodLogSession;
use Illuminate\Database\Eloquent\Factories\Factory;

final class KodLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kod' => fake()->slug(2),
            'accessed_at' => now(),
            'method' => fake()->randomElement(['link', 'search', 'qr']),
            'session_id' => KodLogSession::factory(),
            'is_hub' => false,
        ];
    }
}
