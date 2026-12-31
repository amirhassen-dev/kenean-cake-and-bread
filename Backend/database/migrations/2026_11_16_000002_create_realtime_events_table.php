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
        if (!Schema::hasTable('realtime_events')) {
            Schema::create('realtime_events', function (Blueprint $table) {
                $table->id();
                $table->string('event_type', 60)->index();
                $table->string('entity_type', 60)->index();
                $table->string('entity_id', 100)->nullable();
                $table->unsignedBigInteger('branch_id')->nullable()->index();
                $table->unsignedBigInteger('destination_branch_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('role', 60)->nullable()->index();
                $table->string('action', 40)->default('updated');
                $table->text('payload')->nullable();
                $table->timestamp('created_at')->useCurrent()->index();

                // Composite index for ultra-fast incremental cursor queries
                $table->index(['id', 'branch_id']);
                $table->index(['id', 'created_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('realtime_events');
    }
};
