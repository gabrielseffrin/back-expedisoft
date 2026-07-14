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
        Schema::create('cargo_vehicles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 120);
            $table->string('plate', 10)->nullable();
            $table->string('type', 30);
            $table->integer('inner_length_mm');
            $table->integer('inner_width_mm');
            $table->integer('inner_height_mm');
            $table->decimal('max_weight_kg', 10, 3);
            $table->decimal('usable_volume_factor', 5, 4)->default(0.92);
            $table->integer('door_width_mm')->nullable();
            $table->integer('door_height_mm')->nullable();
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
            $table->foreignUuid('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index('active');
        });

        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE cargo_vehicles ADD CONSTRAINT cargo_vehicles_inner_length_mm_check CHECK (inner_length_mm > 0)');
            DB::statement('ALTER TABLE cargo_vehicles ADD CONSTRAINT cargo_vehicles_inner_width_mm_check CHECK (inner_width_mm > 0)');
            DB::statement('ALTER TABLE cargo_vehicles ADD CONSTRAINT cargo_vehicles_inner_height_mm_check CHECK (inner_height_mm > 0)');
            DB::statement('ALTER TABLE cargo_vehicles ADD CONSTRAINT cargo_vehicles_max_weight_kg_check CHECK (max_weight_kg > 0)');
            DB::statement('ALTER TABLE cargo_vehicles ADD CONSTRAINT cargo_vehicles_usable_volume_factor_check CHECK (usable_volume_factor BETWEEN 0.5 AND 1.0)');
            DB::statement('CREATE UNIQUE INDEX cargo_vehicles_plate_unique ON cargo_vehicles (plate) WHERE plate IS NOT NULL AND deleted_at IS NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cargo_vehicles');
    }
};
