<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add bonus and banking columns to `users`
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'bonus')) {
                $table->decimal('bonus', 10, 2)->default(0.00)->after('salary');
            }
            if (!Schema::hasColumn('users', 'bank_name')) {
                $table->string('bank_name', 100)->nullable()->after('bonus');
            }
            if (!Schema::hasColumn('users', 'account_holder_name')) {
                $table->string('account_holder_name', 150)->nullable()->after('bank_name');
            }
            if (!Schema::hasColumn('users', 'account_number')) {
                $table->string('account_number', 50)->nullable()->after('account_holder_name');
            }
        });

        // 2. Add bonus and banking columns to `employee_profiles`
        if (Schema::hasTable('employee_profiles')) {
            Schema::table('employee_profiles', function (Blueprint $table) {
                if (!Schema::hasColumn('employee_profiles', 'bonus')) {
                    $table->decimal('bonus', 10, 2)->default(0.00)->after('salary');
                }
                if (!Schema::hasColumn('employee_profiles', 'bank_name')) {
                    $table->string('bank_name', 100)->nullable()->after('bonus');
                }
                if (!Schema::hasColumn('employee_profiles', 'account_holder_name')) {
                    $table->string('account_holder_name', 150)->nullable()->after('bank_name');
                }
                if (!Schema::hasColumn('employee_profiles', 'account_number')) {
                    $table->string('account_number', 50)->nullable()->after('account_holder_name');
                }
            });
        }

        // 3. Ensure every existing staff member has an employee profile & banking sample defaults
        $staffUsers = DB::table('users')->where('role', '!=', 'Customer')->get();
        $sampleBanks = [
            ['bank' => 'Bank of Abyssinia', 'prefix' => '1088'],
            ['bank' => 'Commercial Bank of Ethiopia (CBE)', 'prefix' => '1000'],
            ['bank' => 'Awash Bank', 'prefix' => '0132'],
            ['bank' => 'Dashen Bank', 'prefix' => '5210'],
        ];

        foreach ($staffUsers as $index => $u) {
            $bankChoice = $sampleBanks[$index % count($sampleBanks)];
            $accNum = $bankChoice['prefix'] . str_pad((string)($u->user_id * 137 + 1042), 8, '0', STR_PAD_LEFT);
            $holder = $u->full_name;
            $bonus = in_array($u->role, ['Super Admin', 'Branch Manager', 'Main Branch Manager']) ? 1500.00 : 500.00;

            // Update user record if bank_name is null
            if (empty($u->bank_name)) {
                DB::table('users')->where('user_id', $u->user_id)->update([
                    'bonus' => $bonus,
                    'bank_name' => $bankChoice['bank'],
                    'account_holder_name' => $holder,
                    'account_number' => $accNum,
                ]);
            }

            // Sync or create employee profile
            DB::table('employee_profiles')->updateOrInsert(
                ['user_id' => $u->user_id],
                [
                    'salary' => $u->salary ?? 0.00,
                    'bonus' => $bonus,
                    'bank_name' => $bankChoice['bank'],
                    'account_holder_name' => $holder,
                    'account_number' => $accNum,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::table('employee_profiles', function (Blueprint $table) {
            $table->dropColumn(['bonus', 'bank_name', 'account_holder_name', 'account_number']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bonus', 'bank_name', 'account_holder_name', 'account_number']);
        });
    }
};
