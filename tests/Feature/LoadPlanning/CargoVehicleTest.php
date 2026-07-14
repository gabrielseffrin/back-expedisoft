<?php

namespace Tests\Feature\LoadPlanning;

use App\Enums\VehicleType;
use App\Models\CargoVehicle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CargoVehicleTest extends TestCase
{
    use RefreshDatabase;

    public function test_cargo_vehicles_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('cargo_vehicles', [
            'id',
            'name',
            'plate',
            'type',
            'inner_length_mm',
            'inner_width_mm',
            'inner_height_mm',
            'max_weight_kg',
            'usable_volume_factor',
            'door_width_mm',
            'door_height_mm',
            'active',
            'notes',
            'created_by',
            'created_at',
            'updated_at',
            'deleted_at',
        ]));
    }

    public function test_it_creates_a_cargo_vehicle_via_factory(): void
    {
        $vehicle = CargoVehicle::factory()->create();

        $this->assertDatabaseHas('cargo_vehicles', ['id' => $vehicle->id]);
        $this->assertTrue($vehicle->active);
    }

    public function test_type_is_cast_to_vehicle_type_enum(): void
    {
        $vehicle = CargoVehicle::factory()->create(['type' => VehicleType::VAN->value]);

        $this->assertInstanceOf(VehicleType::class, $vehicle->type);
        $this->assertSame(VehicleType::VAN, $vehicle->type);
    }

    public function test_it_belongs_to_created_by_user(): void
    {
        $user = User::factory()->create();
        $vehicle = CargoVehicle::factory()->create(['created_by' => $user->id]);

        $this->assertTrue($vehicle->createdBy->is($user));
    }

    public function test_soft_deletes_do_not_remove_row_physically(): void
    {
        $vehicle = CargoVehicle::factory()->create();

        $vehicle->delete();

        $this->assertSoftDeleted('cargo_vehicles', ['id' => $vehicle->id]);
        $this->assertNotNull(CargoVehicle::withTrashed()->find($vehicle->id));
    }

    public function test_inner_dimensions_check_constraint_is_enforced_on_pgsql(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->markTestSkipped('CHECK constraint só é aplicado fisicamente sob PostgreSQL.');
        }

        $user = User::factory()->create();

        $this->expectException(\Illuminate\Database\QueryException::class);

        CargoVehicle::factory()->create([
            'created_by' => $user->id,
            'inner_length_mm' => 0,
        ]);
    }

    public function test_plate_partial_unique_index_is_enforced_on_pgsql(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->markTestSkipped('Índice único parcial só é aplicado fisicamente sob PostgreSQL.');
        }

        CargoVehicle::factory()->create(['plate' => 'ABC-1234']);

        $this->expectException(\Illuminate\Database\QueryException::class);

        CargoVehicle::factory()->create(['plate' => 'ABC-1234']);
    }
}
