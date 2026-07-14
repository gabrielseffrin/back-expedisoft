<?php

namespace Tests\Feature\LoadPlanning;

use App\Enums\BoxRotation;
use App\Enums\UnplacedReason;
use App\Models\Carrier;
use App\Models\Customer;
use App\Models\Destination;
use App\Models\Driver;
use App\Models\LoadingOrder;
use App\Models\LoadPlan;
use App\Models\LoadPlanItem;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LoadPlanItemTest extends TestCase
{
    use RefreshDatabase;

    private function createOrderItem(): OrderItem
    {
        $carrier = Carrier::create(['name' => fake()->company()]);

        $order = LoadingOrder::create([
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

        return OrderItem::create([
            'loading_order_id' => $order->id,
            'product_id' => Product::factory()->create()->id,
            'quantity' => 12,
        ]);
    }

    public function test_load_plan_items_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('load_plan_items', [
            'id',
            'load_plan_id',
            'order_item_id',
            'instance',
            'placed',
            'pos_x_mm',
            'pos_y_mm',
            'pos_z_mm',
            'rotation',
            'load_sequence',
            'manually_adjusted',
            'unplaced_reason',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_it_creates_a_placed_load_plan_item_via_factory(): void
    {
        $orderItem = $this->createOrderItem();
        $plan = LoadPlan::factory()->create(['order_id' => $orderItem->loadingOrder->id]);

        $item = LoadPlanItem::factory()->create([
            'load_plan_id' => $plan->id,
            'order_item_id' => $orderItem->id,
        ]);

        $this->assertDatabaseHas('load_plan_items', ['id' => $item->id]);
        $this->assertTrue($item->placed);
        $this->assertNotNull($item->pos_x_mm);
    }

    public function test_it_creates_an_unplaced_load_plan_item_via_factory_state(): void
    {
        $orderItem = $this->createOrderItem();
        $plan = LoadPlan::factory()->create(['order_id' => $orderItem->loadingOrder->id]);

        $item = LoadPlanItem::factory()->unplaced()->create([
            'load_plan_id' => $plan->id,
            'order_item_id' => $orderItem->id,
        ]);

        $this->assertFalse($item->placed);
        $this->assertNull($item->pos_x_mm);
        $this->assertSame(UnplacedReason::NO_SPACE, $item->unplaced_reason);
    }

    public function test_rotation_and_unplaced_reason_are_cast_to_enums(): void
    {
        $orderItem = $this->createOrderItem();
        $plan = LoadPlan::factory()->create(['order_id' => $orderItem->loadingOrder->id]);

        $item = LoadPlanItem::factory()->create([
            'load_plan_id' => $plan->id,
            'order_item_id' => $orderItem->id,
            'rotation' => BoxRotation::HWL->value,
        ]);

        $this->assertInstanceOf(BoxRotation::class, $item->rotation);
        $this->assertSame(BoxRotation::HWL, $item->rotation);
        $this->assertNull($item->unplaced_reason);
    }

    public function test_relationships_resolve_correctly(): void
    {
        $orderItem = $this->createOrderItem();
        $plan = LoadPlan::factory()->create(['order_id' => $orderItem->loadingOrder->id]);

        $item = LoadPlanItem::factory()->create([
            'load_plan_id' => $plan->id,
            'order_item_id' => $orderItem->id,
        ]);

        $this->assertTrue($item->loadPlan->is($plan));
        $this->assertTrue($item->orderItem->is($orderItem));
        $this->assertTrue($plan->items->contains($item));
        $this->assertTrue($orderItem->loadPlanItems->contains($item));
    }

    public function test_unique_load_plan_order_item_instance_combination(): void
    {
        $orderItem = $this->createOrderItem();
        $plan = LoadPlan::factory()->create(['order_id' => $orderItem->loadingOrder->id]);

        LoadPlanItem::factory()->create([
            'load_plan_id' => $plan->id,
            'order_item_id' => $orderItem->id,
            'instance' => 1,
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        LoadPlanItem::factory()->create([
            'load_plan_id' => $plan->id,
            'order_item_id' => $orderItem->id,
            'instance' => 1,
        ]);
    }

    public function test_deleting_load_plan_cascades_to_items(): void
    {
        $orderItem = $this->createOrderItem();
        $plan = LoadPlan::factory()->create(['order_id' => $orderItem->loadingOrder->id]);

        $item = LoadPlanItem::factory()->create([
            'load_plan_id' => $plan->id,
            'order_item_id' => $orderItem->id,
        ]);

        $plan->delete();

        $this->assertDatabaseMissing('load_plan_items', ['id' => $item->id]);
    }

    public function test_placed_position_check_constraint_is_enforced_on_pgsql(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->markTestSkipped('CHECK constraint só é aplicado fisicamente sob PostgreSQL.');
        }

        $orderItem = $this->createOrderItem();
        $plan = LoadPlan::factory()->create(['order_id' => $orderItem->loadingOrder->id]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        LoadPlanItem::factory()->create([
            'load_plan_id' => $plan->id,
            'order_item_id' => $orderItem->id,
            'placed' => true,
            'pos_x_mm' => null,
        ]);
    }
}
