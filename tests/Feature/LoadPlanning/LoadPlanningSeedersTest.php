<?php

namespace Tests\Feature\LoadPlanning;

use App\Models\CargoVehicle;
use App\Models\Product;
use Database\Seeders\CargoVehicleSeeder;
use Database\Seeders\ProductDimensionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoadPlanningSeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_cargo_vehicle_seeder_creates_three_vehicles(): void
    {
        $this->seed(CargoVehicleSeeder::class);

        $this->assertSame(3, CargoVehicle::count());
        $this->assertDatabaseHas('cargo_vehicles', ['name' => 'Baú Truck 7,5m']);
        $this->assertDatabaseHas('cargo_vehicles', ['name' => 'Carreta 14,5m']);
        $this->assertDatabaseHas('cargo_vehicles', ['name' => 'Van']);
    }

    public function test_product_dimension_seeder_creates_cx1020_with_expected_specs(): void
    {
        $this->seed(ProductDimensionSeeder::class);

        $product = Product::where('sku', 'CX-1020')->firstOrFail();
        $dimension = $product->dimension;

        $this->assertNotNull($dimension);
        $this->assertSame(600, $dimension->length_mm);
        $this->assertSame(400, $dimension->width_mm);
        $this->assertSame(350, $dimension->height_mm);
        $this->assertEquals(18.5, (float) $dimension->weight_kg);
        $this->assertTrue($dimension->stackable);
        $this->assertEquals(40, (float) $dimension->max_load_kg);
        $this->assertTrue($dimension->this_side_up);
    }

    public function test_seeders_are_idempotent(): void
    {
        $this->seed(CargoVehicleSeeder::class);
        $this->seed(CargoVehicleSeeder::class);
        $this->seed(ProductDimensionSeeder::class);
        $this->seed(ProductDimensionSeeder::class);

        $this->assertSame(3, CargoVehicle::count());
        $this->assertSame(3, Product::count());
    }
}
