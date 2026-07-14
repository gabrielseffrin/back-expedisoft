<?php

namespace Database\Factories;

use App\Enums\LoadPlanStatus;
use App\Models\CargoVehicle;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LoadPlan>
 */
class LoadPlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehicle_id' => CargoVehicle::factory(),
            'status' => LoadPlanStatus::PROCESSING->value,
            'algorithm_version' => null,
            'volume_utilization' => null,
            'weight_utilization' => null,
            'cog_x_mm' => null,
            'cog_y_mm' => null,
            'cog_z_mm' => null,
            'unplaced_count' => 0,
            'failure_reason' => null,
            'computation_ms' => null,
            'approved_by' => null,
            'approved_at' => null,
            'created_by' => User::factory(),
        ];
    }
}
