<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('password_reset_tokens')) {
            Schema::table('password_reset_tokens', function (Blueprint $table) {
                if (!Schema::hasColumn('password_reset_tokens', 'attempts')) {
                    $table->unsignedTinyInteger('attempts')->default(0)->after('token_hash');
                }
                if (!Schema::hasColumn('password_reset_tokens', 'verified_at')) {
                    $table->timestamp('verified_at')->nullable()->after('attempts');
                }
                if (!Schema::hasColumn('password_reset_tokens', 'verified_token_hash')) {
                    $table->string('verified_token_hash', 128)->nullable()->after('verified_at');
                }
                if (!Schema::hasColumn('password_reset_tokens', 'last_sent_at')) {
                    $table->timestamp('last_sent_at')->nullable()->after('verified_token_hash');
                }
            });
        }

        if (Schema::hasTable('email_verifications')) {
            Schema::table('email_verifications', function (Blueprint $table) {
                if (!Schema::hasColumn('email_verifications', 'attempts')) {
                    $table->unsignedTinyInteger('attempts')->default(0)->after('token');
                }
                if (!Schema::hasColumn('email_verifications', 'last_sent_at')) {
                    $table->timestamp('last_sent_at')->nullable()->after('attempts');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('password_reset_tokens')) {
            Schema::table('password_reset_tokens', function (Blueprint $table) {
                foreach (['attempts', 'verified_at', 'verified_token_hash', 'last_sent_at'] as $col) {
                    if (Schema::hasColumn('password_reset_tokens', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('email_verifications')) {
            Schema::table('email_verifications', function (Blueprint $table) {
                foreach (['attempts', 'last_sent_at'] as $col) {
                    if (Schema::hasColumn('email_verifications', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
