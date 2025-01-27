<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Company;
use App\Models\Preset;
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
            'user_id' => User::factory(),
            'company_id' => null,
            'preset_id' => null,
            'kod' => fake()->slug,
            'sub' => null,
            'name' => fake()->name(),
            'desc' => fake()->sentence(),
            'is_active' => true,
            'is_secure' => '0',
            'is_premium' => false,
            'is_test' => false,
            'is_private' => false,
            'passcode' => null,
            'password' => null,
            'country' => fake()->randomElement(['us', 'ca', 'gb']),
            'status' => 'active',
        ];
    }

    /**
     * Indicate that the kod belongs to a company.
     */
    public function company(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
            'company_id' => Company::factory(),
        ]);
    }

    /**
     * Indicate that the kod uses a preset.
     */
    public function preset(): static
    {
        return $this->state(fn (array $attributes) => [
            'preset_id' => Preset::factory(),
        ]);
    }

    /**
     * Indicate that the kod is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Set the kod as a sub kod.
     */
    public function sub(string $subPath): static
    {
        return $this->state(fn (array $attributes) => [
            'sub' => $subPath,
        ]);
    }
}
