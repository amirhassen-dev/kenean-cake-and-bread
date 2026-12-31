<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'preferred_time_slot')) {
                    $table->string('preferred_time_slot', 100)->nullable()->after('fulfillment_method');
                }
                if (!Schema::hasColumn('orders', 'order_notes')) {
                    $table->text('order_notes')->nullable()->after('preferred_time_slot');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (Schema::hasColumn('orders', 'order_notes')) {
                    $table->dropColumn('order_notes');
                }
                if (Schema::hasColumn('orders', 'preferred_time_slot')) {
                    $table->dropColumn('preferred_time_slot');
                }
            });
        }
    }
};
