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
        if (!Schema::hasTable('customer_device_tokens')) {
            Schema::create('customer_device_tokens', function (Blueprint $table) {
                $table->id('token_id');
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('device_token', 512)->unique();
                $table->enum('platform', ['android', 'ios'])->default('android');
                $table->string('app_version', 50)->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamps();

                $table->foreign('user_id')
                    ->references('user_id')
                    ->on('users')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_device_tokens');
    }
};
