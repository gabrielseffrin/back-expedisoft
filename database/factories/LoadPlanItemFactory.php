<?php

namespace Database\Factories;

use App\Enums\BoxRotation;
use App\Enums\UnplacedReason;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LoadPlanItem>
 */
class LoadPlanItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'instance' => 1,
            'placed' => true,
            'pos_x_mm' => fake()->numberBetween(0, 5000),
            'pos_y_mm' => fake()->numberBetween(0, 2000),
            'pos_z_mm' => fake()->numberBetween(0, 2000),
            'rotation' => BoxRotation::LWH->value,
            'load_sequence' => fake()->numberBetween(1, 100),
            'manually_adjusted' => false,
            'unplaced_reason' => null,
        ];
    }

    public function unplaced(): static
    {
        return $this->state(fn (array $attributes) => [
            'placed' => false,
            'pos_x_mm' => null,
            'pos_y_mm' => null,
            'pos_z_mm' => null,
            'rotation' => null,
            'load_sequence' => null,
            'unplaced_reason' => UnplacedReason::NO_SPACE->value,
        ]);
    }
}
