<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_check_logs', function (Blueprint $table) {
            // Snapshot of item name so log survives if item is deleted
            $table->string('item_name')->nullable()->after('stock_item_id');

            // Previous quantity BEFORE the change — the missing field
            $table->integer('previous_quantity')->nullable()->after('quantity_counted');

            // What kind of action triggered the log
            $table->enum('log_type', ['stock_check', 'manager_update', 'item_created'])
                  ->default('stock_check')
                  ->after('previous_quantity');
        });
    }

    public function down(): void
    {
        Schema::table('stock_check_logs', function (Blueprint $table) {
            $table->dropColumn(['item_name', 'previous_quantity', 'log_type']);
        });
    }
};
