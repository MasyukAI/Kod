<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ActionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Preset>
 */
final class PresetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'action_type_id' => ActionType::factory(),
            'name' => fake()->sentence(2),
            'sub' => fake()->word(),
            'sort' => fake()->numberBetween(1, 100),
        ];
    }

    /**
     * Set a specific action type.
     */
    public function forActionType(ActionType $actionType): static
    {
        return $this->state(fn (array $attributes): array => [
            'action_type_id' => $actionType->id,
        ]);
    }
}
