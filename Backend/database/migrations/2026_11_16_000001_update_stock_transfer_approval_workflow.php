<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update stock_transfers table
        if (Schema::hasTable('stock_transfers')) {
            // Modify status column to varchar(50) to allow flexible statuses like 'Rejected', 'Approved', etc.
            DB::statement("ALTER TABLE stock_transfers MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'Draft'");

            Schema::table('stock_transfers', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_transfers', 'rejection_reason')) {
                    $table->text('rejection_reason')->nullable()->after('notes');
                }
                if (!Schema::hasColumn('stock_transfers', 'rejected_by')) {
                    $table->unsignedBigInteger('rejected_by')->nullable()->after('approved_by');
                    $table->foreign('rejected_by')->references('user_id')->on('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('stock_transfers', 'rejected_at')) {
                    $table->timestamp('rejected_at')->nullable()->after('received_at');
                }
            });
        }

        // 2. Update stock_dispatches table
        if (Schema::hasTable('stock_dispatches')) {
            DB::statement("ALTER TABLE stock_dispatches MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'draft'");

            Schema::table('stock_dispatches', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_dispatches', 'rejection_reason')) {
                    $table->text('rejection_reason')->nullable()->after('notes');
                }
                if (!Schema::hasColumn('stock_dispatches', 'rejected_by')) {
                    $table->unsignedBigInteger('rejected_by')->nullable()->after('created_by');
                    $table->foreign('rejected_by')->references('user_id')->on('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('stock_dispatches', 'rejected_at')) {
                    $table->timestamp('rejected_at')->nullable()->after('sent_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('stock_transfers')) {
            Schema::table('stock_transfers', function (Blueprint $table) {
                if (Schema::hasColumn('stock_transfers', 'rejected_by')) {
                    $table->dropForeign(['rejected_by']);
                    $table->dropColumn('rejected_by');
                }
                if (Schema::hasColumn('stock_transfers', 'rejection_reason')) {
                    $table->dropColumn('rejection_reason');
                }
                if (Schema::hasColumn('stock_transfers', 'rejected_at')) {
                    $table->dropColumn('rejected_at');
                }
            });
        }

        if (Schema::hasTable('stock_dispatches')) {
            Schema::table('stock_dispatches', function (Blueprint $table) {
                if (Schema::hasColumn('stock_dispatches', 'rejected_by')) {
                    $table->dropForeign(['rejected_by']);
                    $table->dropColumn('rejected_by');
                }
                if (Schema::hasColumn('stock_dispatches', 'rejection_reason')) {
                    $table->dropColumn('rejection_reason');
                }
                if (Schema::hasColumn('stock_dispatches', 'rejected_at')) {
                    $table->dropColumn('rejected_at');
                }
            });
        }
    }
};
