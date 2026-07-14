<?php

namespace Database\Factories;

use App\Enums\VehicleType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CargoVehicle>
 */
class CargoVehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'plate' => null,
            'type' => fake()->randomElement(VehicleType::cases())->value,
            'inner_length_mm' => fake()->numberBetween(2000, 15000),
            'inner_width_mm' => fake()->numberBetween(1500, 2600),
            'inner_height_mm' => fake()->numberBetween(1500, 2800),
            'max_weight_kg' => fake()->randomFloat(3, 500, 30000),
            'usable_volume_factor' => 0.92,
            'door_width_mm' => null,
            'door_height_mm' => null,
            'active' => true,
            'notes' => null,
            'created_by' => User::factory(),
        ];
    }
}
