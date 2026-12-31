<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('emoji', 16)->nullable()->after('category_name');
        });

        // Set sensible accurate default emojis for existing categories
        $defaults = [
            'Cakes' => '🎂',
            'Bread' => '🥖',
            'Pastries' => '🥐',
            'Cupcakes' => '🧁',
            'Cookies' => '🍪',
            'Bugati' => '🥖',
            'Hassen' => '🧁',
        ];

        foreach ($defaults as $name => $emoji) {
            DB::table('categories')
                ->where('category_name', $name)
                ->update(['emoji' => $emoji]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('emoji');
        });
    }
};
