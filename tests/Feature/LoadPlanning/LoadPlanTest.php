<?php

namespace Tests\Feature\LoadPlanning;

use App\Enums\LoadPlanStatus;
use App\Models\CargoVehicle;
use App\Models\Carrier;
use App\Models\Customer;
use App\Models\Destination;
use App\Models\Driver;
use App\Models\LoadingOrder;
use App\Models\LoadPlan;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LoadPlanTest extends TestCase
{
    use RefreshDatabase;

    private function createLoadingOrder(): LoadingOrder
    {
        $carrier = Carrier::create(['name' => fake()->company()]);

        return LoadingOrder::create([
            'external_id' => fake()->unique()->numerify('ERP-#########'),
            'issue_date' => now(),
            'status' => 'pendente',
            'customer_id' => Customer::create(['name' => fake()->company()])->id,
            'destination_id' => Destination::create(['name' => fake()->company()])->id,
            'carrier_id' => $carrier->id,
            'vehicle_id' => Vehicle::create([
                'vehiclePlate' => fake()->unique()->bothify('???-####'),
                'carrier_id' => $carrier->id,
            ])->id,
            'driver_id' => Driver::create([
                'name' => fake()->name(),
                'carrier_id' => $carrier->id,
            ])->id,
        ]);
    }

    public function test_load_plans_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('load_plans', [
            'id',
            'order_id',
            'vehicle_id',
            'status',
            'algorithm_version',
            'volume_utilization',
            'weight_utilization',
            'cog_x_mm',
            'cog_y_mm',
            'cog_z_mm',
            'unplaced_count',
            'failure_reason',
            'computation_ms',
            'approved_by',
            'approved_at',
            'created_by',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_it_creates_a_load_plan_via_factory(): void
    {
        $order = $this->createLoadingOrder();

        $plan = LoadPlan::factory()->create(['order_id' => $order->id]);

        $this->assertDatabaseHas('load_plans', ['id' => $plan->id]);
        $this->assertSame(0, $plan->unplaced_count);
    }

    public function test_status_is_cast_to_load_plan_status_enum(): void
    {
        $order = $this->createLoadingOrder();

        $plan = LoadPlan::factory()->create([
            'order_id' => $order->id,
            'status' => LoadPlanStatus::GENERATED->value,
        ]);

        $this->assertInstanceOf(LoadPlanStatus::class, $plan->status);
        $this->assertSame(LoadPlanStatus::GENERATED, $plan->status);
    }

    public function test_relationships_resolve_correctly(): void
    {
        $order = $this->createLoadingOrder();
        $vehicle = CargoVehicle::factory()->create();
        $creator = User::factory()->create();
        $approver = User::factory()->create();

        $plan = LoadPlan::factory()->create([
            'order_id' => $order->id,
            'vehicle_id' => $vehicle->id,
            'created_by' => $creator->id,
            'approved_by' => $approver->id,
        ]);

        $this->assertTrue($plan->order->is($order));
        $this->assertTrue($plan->vehicle->is($vehicle));
        $this->assertTrue($plan->createdBy->is($creator));
        $this->assertTrue($plan->approvedBy->is($approver));
        $this->assertTrue($order->loadPlans->contains($plan));
        $this->assertTrue($vehicle->loadPlans->contains($plan));
    }

    public function test_only_one_approved_load_plan_per_order_is_enforced_on_pgsql(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->markTestSkipped('Índice único parcial só é aplicado fisicamente sob PostgreSQL.');
        }

        $order = $this->createLoadingOrder();

        LoadPlan::factory()->create([
            'order_id' => $order->id,
            'status' => LoadPlanStatus::APPROVED->value,
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        LoadPlan::factory()->create([
            'order_id' => $order->id,
            'status' => LoadPlanStatus::APPROVED->value,
        ]);
    }
}
