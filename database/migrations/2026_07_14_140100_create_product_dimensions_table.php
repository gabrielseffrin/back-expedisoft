<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_dimensions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->unique()->constrained('products');
            $table->integer('length_mm');
            $table->integer('width_mm');
            $table->integer('height_mm');
            $table->decimal('weight_kg', 10, 3);
            $table->boolean('stackable')->default(true);
            $table->decimal('max_load_kg', 10, 3)->nullable();
            $table->boolean('this_side_up')->default(false);
            $table->boolean('fragile')->default(false);
            $table->string('source', 10);
            $table->timestamps();
        });

        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE product_dimensions ADD CONSTRAINT product_dimensions_length_mm_check CHECK (length_mm > 0)');
            DB::statement('ALTER TABLE product_dimensions ADD CONSTRAINT product_dimensions_width_mm_check CHECK (width_mm > 0)');
            DB::statement('ALTER TABLE product_dimensions ADD CONSTRAINT product_dimensions_height_mm_check CHECK (height_mm > 0)');
            DB::statement('ALTER TABLE product_dimensions ADD CONSTRAINT product_dimensions_weight_kg_check CHECK (weight_kg > 0)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_dimensions');
    }
};
