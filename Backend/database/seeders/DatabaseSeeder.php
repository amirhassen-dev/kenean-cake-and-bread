<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Branch;
use App\Models\User;
use App\Models\AppSetting;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with essential production configuration.
     * Note: All demo orders, dummy transfers, and test users have been removed
     * to prepare the website for real manual testing through the UI.
     */
    public function run(): void
    {
        // 1. Essential System Settings
        $settings = [
            'unpaid_reservation_minutes' => ['15', 'orders_stock'],
            'default_reorder_level' => ['10', 'orders_stock'],
            'pay_on_pickup_delivery' => ['Enabled', 'orders_stock'],
            'cancellation_allowed_until' => ['Preparing starts', 'orders_stock'],
            'approval_threshold_units' => ['200', 'transfers'],
            'unreceived_reminder_hours' => ['24', 'transfers'],
            'default_deposit_percent' => ['50', 'custom_cakes'],
            'deposit_refundable' => ['Before branch starts work', 'custom_cakes'],
            'gateways' => ['Chapa, Telebirr', 'payments'],
            'webhook_secret' => ['whsec_live_89f21a9chapa2026', 'payments'],
            'languages' => ['English, Amharic', 'localization'],
            'currency' => ['ETB', 'localization'],
            'admin_2fa' => ['Optional', 'security'],
            'backups' => ['Daily, kept 30 days', 'security'],
            'low_stock_notification' => ['Branch Admin and Main Manager', 'alerts'],
            'unreceived_transfer_reminder' => ['After 24 hours', 'alerts'],
            'daily_summary_email' => ['Owner, 20:00', 'alerts'],
        ];
        foreach ($settings as $k => $data) {
            AppSetting::updateOrCreate(['key' => $k], ['value' => $data[0], 'group' => $data[1]]);
        }

        // 2. Official Branches (Dessie HQ and local branches)
        $branches = [
            [
                'branch_id' => 1,
                'branch_name' => 'Main Branch - Dessie Piazza',
                'branch_code' => 'MB-01',
                'branch_type' => 'Main',
                'region' => 'Amhara',
                'city' => 'Dessie',
                'address' => 'Piazza, Central Commercial District',
                'phone' => '+251 33 111 2233',
                'opening_hours' => '06:00 - 22:00',
                'status' => 'Active',
            ],
            [
                'branch_id' => 2,
                'branch_name' => 'Buabuha',
                'branch_code' => 'Kaz-02',
                'branch_type' => 'Regular',
                'region' => 'Amhara',
                'city' => 'Dessie',
                'address' => 'Buabuha Commercial Street',
                'phone' => '+251 33 222 3344',
                'opening_hours' => '07:00 - 21:00',
                'status' => 'Active',
            ],
            [
                'branch_id' => 3,
                'branch_name' => 'Fuad',
                'branch_code' => 'FU-1',
                'branch_type' => 'Regular',
                'region' => 'Amhara',
                'city' => 'Dessie',
                'address' => 'Fuad Commercial Center',
                'phone' => '+251 33 333 4455',
                'opening_hours' => '07:00 - 21:00',
                'status' => 'Active',
            ],
            [
                'branch_id' => 5,
                'branch_name' => 'Erobit',
                'branch_code' => 'e',
                'branch_type' => 'Regular',
                'region' => 'Amhara',
                'city' => 'Dessie',
                'address' => 'Erobit Market Road',
                'phone' => '+251 33 555 6677',
                'opening_hours' => '07:00 - 21:00',
                'status' => 'Active',
            ],
            [
                'branch_id' => 6,
                'branch_name' => 'Sntayehu',
                'branch_code' => 'Da-2',
                'branch_type' => 'Regular',
                'region' => 'Amhara',
                'city' => 'Dessie',
                'address' => 'Sntayehu Avenue',
                'phone' => '+251 33 666 7788',
                'opening_hours' => '07:00 - 21:00',
                'status' => 'Active',
            ],
        ];

        foreach ($branches as $b) {
            Branch::updateOrCreate(['branch_id' => $b['branch_id']], $b);
        }

        // 3. Super Admin User (Guaranteed root management access)
        User::updateOrCreate(
            ['email' => 'admin@sweetbakes.com'],
            [
                'full_name' => 'Kenean Head Admin',
                'password' => Hash::make(env('SEED_DEFAULT_PASSWORD', 'Password123!')),
                'role' => 'Super Admin',
                'branch_id' => null,
                'status' => 'Active',
                'phone' => '+251 91 100 0001',
            ]
        );

        // 4. Baseline Storefront Catalog & Categories (No orders, no fake users)
        $this->call(StorefrontDynamicSeeder::class);
        $this->call(FastingAndPromoSeeder::class);
        $this->call(CustomerReviewsSeeder::class);
    }
}
