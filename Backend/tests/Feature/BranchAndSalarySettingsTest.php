<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use App\Models\SalaryCorrectionRequest;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;

class BranchAndSalarySettingsTest extends TestCase
{
    use DatabaseTransactions;

    protected $superAdmin;
    protected $branch;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kenan_cake_db',
        ]);

        $this->superAdmin = User::where('role', 'Super Admin')->first() ?? User::factory()->create(['role' => 'Super Admin']);
        $this->branch = Branch::first();
    }

    public function test_super_admin_can_toggle_branch_shopping_access(): void
    {
        $currentAccess = (bool) $this->branch->is_shopping_enabled;

        $response = $this->actingAs($this->superAdmin, 'sanctum')->patchJson("/api/admin/branches/{$this->branch->branch_id}/shopping-access", [
            'is_shopping_enabled' => !$currentAccess,
        ]);
        $response->assertStatus(200);

        $this->assertEquals(!$currentAccess, (bool) $this->branch->fresh()->is_shopping_enabled);

        // Toggle back to preserve initial state
        $this->actingAs($this->superAdmin, 'sanctum')->patchJson("/api/admin/branches/{$this->branch->branch_id}/shopping-access", [
            'is_shopping_enabled' => $currentAccess,
        ]);
        $this->assertEquals($currentAccess, (bool) $this->branch->fresh()->is_shopping_enabled);
    }

    public function test_super_admin_can_update_branch_details_and_quotas(): void
    {
        $response = $this->actingAs($this->superAdmin, 'sanctum')->patchJson("/api/admin/branches/{$this->branch->branch_id}", [
            'phone' => '+251 91 123 4567',
            'max_staff' => 25,
            'max_managers' => 2,
        ]);

        $response->assertStatus(200);
        $fresh = $this->branch->fresh();
        $this->assertEquals(25, $fresh->max_staff);
        $this->assertEquals(2, $fresh->max_managers);
    }

    public function test_super_admin_can_update_employee_salary_and_bonus(): void
    {
        $staff = User::where('role', 'Branch Staff')->first();
        if (!$staff) {
            $staff = User::create([
                'full_name' => 'Salary Test Staff',
                'email' => 'salary_test_' . Str::random(8) . '@sweetbakes.test',
                'password' => bcrypt('Password123!'),
                'role' => 'Branch Staff',
                'branch_id' => $this->branch->branch_id,
                'salary' => 6000,
                'bonus' => 500,
            ]);
        }

        $response = $this->actingAs($this->superAdmin, 'sanctum')->putJson("/api/admin/salaries/{$staff->user_id}", [
            'salary' => 9500,
            'bonus' => 1200,
            'bank_name' => 'Commercial Bank of Ethiopia (CBE)',
            'account_number' => '1000987654321',
        ]);

        $response->assertStatus(200);
        $fresh = $staff->fresh();
        $this->assertEquals(9500.0, (float) $fresh->salary);
        $this->assertEquals(1200.0, (float) $fresh->bonus);
    }

    public function test_super_admin_can_approve_salary_correction_request(): void
    {
        $staff = User::where('role', 'Branch Staff')->first() ?? User::factory()->create([
            'role' => 'Branch Staff',
            'branch_id' => $this->branch->branch_id,
            'salary' => 7000,
        ]);

        $request = SalaryCorrectionRequest::create([
            'user_id' => $staff->user_id,
            'branch_id' => $this->branch->branch_id,
            'current_salary' => (float) $staff->salary,
            'requested_salary' => 8500,
            'reason' => 'Annual performance compensation adjustment',
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($this->superAdmin, 'sanctum')->postJson("/api/admin/salary-requests/{$request->request_id}/review", [
            'status' => 'Approved',
            'approved_salary' => 8500,
            'admin_notes' => 'Approved in accordance with performance review.',
        ]);

        $response->assertStatus(200);
        $freshRequest = $request->fresh();
        $this->assertEquals('Approved', $freshRequest->status);
        $this->assertEquals(8500.0, (float) $staff->fresh()->salary);
    }

    public function test_non_super_admin_is_forbidden_from_updating_salaries(): void
    {
        $manager = User::where('role', 'Branch Manager')->first();
        if (!$manager) {
            $manager = User::create([
                'full_name' => 'Test Mgr',
                'email' => 'mgr_' . Str::random(8) . '@sweetbakes.test',
                'password' => bcrypt('Password123!'),
                'role' => 'Branch Manager',
                'branch_id' => $this->branch->branch_id,
            ]);
        }

        $response = $this->actingAs($manager, 'sanctum')->putJson("/api/admin/salaries/{$manager->user_id}", [
            'salary' => 20000,
        ]);

        $response->assertStatus(403);
    }

    public function test_super_admin_can_retrieve_and_update_system_settings(): void
    {
        // 1. Retrieve settings
        $getResponse = $this->actingAs($this->superAdmin, 'sanctum')->getJson('/api/admin/settings');
        $getResponse->assertStatus(200);

        // 2. Update settings
        $postResponse = $this->actingAs($this->superAdmin, 'sanctum')->postJson('/api/admin/settings', [
            'order_reservation_expiry_minutes' => '45',
            'business_phone' => '+251 91 122 3344',
        ]);
        $postResponse->assertStatus(200);
        $this->assertEquals('45', $postResponse->json('settings.order_reservation_expiry_minutes'));
    }

    public function test_non_super_admin_is_forbidden_from_settings(): void
    {
        $manager = User::where('role', 'Branch Manager')->first();
        if (!$manager) {
            $manager = User::create([
                'full_name' => 'Test Mgr',
                'email' => 'mgr2_' . Str::random(8) . '@sweetbakes.test',
                'password' => bcrypt('Password123!'),
                'role' => 'Branch Manager',
                'branch_id' => $this->branch->branch_id,
            ]);
        }

        $response = $this->actingAs($manager, 'sanctum')->getJson('/api/admin/settings');
        $response->assertStatus(403);
    }
}
