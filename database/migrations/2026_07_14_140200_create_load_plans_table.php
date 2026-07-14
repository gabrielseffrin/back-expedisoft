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
        Schema::create('load_plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('loading_orders');
            $table->foreignUuid('vehicle_id')->constrained('cargo_vehicles');
            $table->string('status', 20)->default('processing');
            $table->string('algorithm_version', 20)->nullable();
            $table->decimal('volume_utilization', 5, 4)->nullable();
            $table->decimal('weight_utilization', 5, 4)->nullable();
            $table->integer('cog_x_mm')->nullable();
            $table->integer('cog_y_mm')->nullable();
            $table->integer('cog_z_mm')->nullable();
            $table->integer('unplaced_count')->default(0);
            $table->text('failure_reason')->nullable();
            $table->integer('computation_ms')->nullable();
            $table->foreignUuid('approved_by')->nullable()->constrained('users');
            $table->timestampTz('approved_at')->nullable();
            $table->foreignUuid('created_by')->constrained('users');
            $table->timestamps();

            $table->index(['order_id', 'status']);
        });

        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement(
                "CREATE UNIQUE INDEX load_plans_order_id_approved_unique ON load_plans (order_id) WHERE status = 'approved'"
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('load_plans');
    }
};
