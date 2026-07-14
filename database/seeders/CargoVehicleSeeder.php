<?php

namespace Database\Seeders;

use App\Enums\VehicleType;
use App\Models\CargoVehicle;
use App\Models\User;
use Illuminate\Database\Seeder;

class CargoVehicleSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@expedisoft.com'],
            [
                'name' => 'Gabriel Admin',
                'password' => bcrypt('Expedisoft@TCC'),
                'rule' => 'admin',
            ]
        );

        $vehicles = [
            [
                'name' => 'Baú Truck 7,5m',
                'type' => VehicleType::BAU_TRUCK->value,
                'inner_length_mm' => 7300,
                'inner_width_mm' => 2400,
                'inner_height_mm' => 2500,
                'max_weight_kg' => 8000,
            ],
            [
                'name' => 'Carreta 14,5m',
                'type' => VehicleType::CARRETA->value,
                'inner_length_mm' => 14500,
                'inner_width_mm' => 2480,
                'inner_height_mm' => 2700,
                'max_weight_kg' => 27000,
            ],
            [
                'name' => 'Van',
                'type' => VehicleType::VAN->value,
                'inner_length_mm' => 3000,
                'inner_width_mm' => 1700,
                'inner_height_mm' => 1800,
                'max_weight_kg' => 1200,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            CargoVehicle::firstOrCreate(
                ['name' => $vehicle['name']],
                [...$vehicle, 'created_by' => $admin->id]
            );
        }
    }
}
