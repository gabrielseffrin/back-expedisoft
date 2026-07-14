<?php

namespace Tests\Feature\LoadPlanning;

use App\Enums\ProductDimensionSource;
use App\Models\Product;
use App\Models\ProductDimension;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductDimensionTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_dimensions_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('product_dimensions', [
            'id',
            'product_id',
            'length_mm',
            'width_mm',
            'height_mm',
            'weight_kg',
            'stackable',
            'max_load_kg',
            'this_side_up',
            'fragile',
            'source',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_it_creates_a_product_dimension_via_factory(): void
    {
        $dimension = ProductDimension::factory()->create();

        $this->assertDatabaseHas('product_dimensions', ['id' => $dimension->id]);
    }

    public function test_source_is_cast_to_product_dimension_source_enum(): void
    {
        $dimension = ProductDimension::factory()->create(['source' => ProductDimensionSource::ERP->value]);

        $this->assertInstanceOf(ProductDimensionSource::class, $dimension->source);
        $this->assertSame(ProductDimensionSource::ERP, $dimension->source);
    }

    public function test_it_belongs_to_product_and_product_has_one_dimension(): void
    {
        $product = Product::factory()->create();
        $dimension = ProductDimension::factory()->create(['product_id' => $product->id]);

        $this->assertTrue($dimension->product->is($product));
        $this->assertTrue($product->dimension->is($dimension));
    }

    public function test_product_id_is_unique(): void
    {
        $product = Product::factory()->create();
        ProductDimension::factory()->create(['product_id' => $product->id]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        ProductDimension::factory()->create(['product_id' => $product->id]);
    }

    public function test_weight_kg_check_constraint_is_enforced_on_pgsql(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->markTestSkipped('CHECK constraint só é aplicado fisicamente sob PostgreSQL.');
        }

        $this->expectException(\Illuminate\Database\QueryException::class);

        ProductDimension::factory()->create(['weight_kg' => 0]);
    }
}
