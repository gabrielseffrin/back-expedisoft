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
        Schema::create('load_plan_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('load_plan_id')->constrained('load_plans')->onDelete('cascade');
            $table->foreignUuid('order_item_id')->constrained('order_items');
            $table->smallInteger('instance');
            $table->boolean('placed')->default(true);
            $table->integer('pos_x_mm')->nullable();
            $table->integer('pos_y_mm')->nullable();
            $table->integer('pos_z_mm')->nullable();
            $table->string('rotation', 3)->nullable();
            $table->integer('load_sequence')->nullable();
            $table->boolean('manually_adjusted')->default(false);
            $table->string('unplaced_reason', 30)->nullable();
            $table->timestamps();

            $table->unique(['load_plan_id', 'order_item_id', 'instance']);
            $table->index(['load_plan_id', 'load_sequence']);
        });

        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement(<<<'SQL'
                ALTER TABLE load_plan_items ADD CONSTRAINT load_plan_items_placed_position_check CHECK (
                    (placed = true AND pos_x_mm IS NOT NULL AND pos_y_mm IS NOT NULL AND pos_z_mm IS NOT NULL)
                    OR
                    (placed = false AND pos_x_mm IS NULL AND pos_y_mm IS NULL AND pos_z_mm IS NULL)
                )
            SQL);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('load_plan_items');
    }
};
