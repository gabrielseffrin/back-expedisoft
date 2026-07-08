<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('scan_logs', function (Blueprint $table) {
            $table->string('customer_name')->nullable()->after('error_message');
            $table->string('operator_name')->nullable()->after('customer_name');

            $table->index(['created_at', 'status']);
            $table->index(['loading_order_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scan_logs', function (Blueprint $table) {
            $table->dropIndex(['scan_logs_created_at_status_index']);
            $table->dropIndex(['scan_logs_loading_order_id_created_at_index']);

            $table->dropColumn(['customer_name', 'operator_name']);
        });
    }
};
