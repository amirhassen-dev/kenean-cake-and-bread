<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('customer_device_tokens')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE customer_device_tokens MODIFY platform VARCHAR(30) NOT NULL DEFAULT 'web'");
        }

        Schema::table('customer_device_tokens', function (Blueprint $table) {
            if (!Schema::hasColumn('customer_device_tokens', 'endpoint')) {
                $table->text('endpoint')->nullable()->after('device_token');
            }
            if (!Schema::hasColumn('customer_device_tokens', 'p256dh')) {
                $table->string('p256dh', 255)->nullable()->after('endpoint');
            }
            if (!Schema::hasColumn('customer_device_tokens', 'auth_token')) {
                $table->string('auth_token', 255)->nullable()->after('p256dh');
            }
            if (!Schema::hasColumn('customer_device_tokens', 'user_agent')) {
                $table->string('user_agent', 255)->nullable()->after('app_version');
            }
            if (!Schema::hasColumn('customer_device_tokens', 'branch_id')) {
                $table->unsignedBigInteger('branch_id')->nullable()->index()->after('user_id');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('customer_device_tokens')) {
            return;
        }

        Schema::table('customer_device_tokens', function (Blueprint $table) {
            foreach (['endpoint', 'p256dh', 'auth_token', 'user_agent', 'branch_id'] as $col) {
                if (Schema::hasColumn('customer_device_tokens', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
