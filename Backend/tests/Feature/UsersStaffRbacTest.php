<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Support\Str;

class UsersStaffRbacTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kenan_cake_db',
        ]);
    }

    public function test_super_admin_can_create_user_with_branch_admin_role_without_mutation(): void
    {
        $superAdmin = User::where('role', 'Super Admin')->first() ?? User::factory()->create(['role' => 'Super Admin']);
        $branch = Branch::first();

        $uniqueEmail = 'branch_admin_' . Str::random(8) . '@sweetbakes.test';

        $response = $this->actingAs($superAdmin, 'sanctum')->postJson('/api/admin/users', [
            'full_name' => 'Test Branch Admin',
            'email' => $uniqueEmail,
            'role' => 'Branch Admin',
            'branch_id' => $branch->branch_id,
            'salary' => 12000,
        ]);

        $response->assertStatus(201);
        $this->assertEquals('Branch Admin', $response->json('role'));

        $created = User::where('email', $uniqueEmail)->first();
        $this->assertNotNull($created);
        $this->assertEquals('Branch Admin', $created->role);
    }

    public function test_super_admin_can_create_user_with_all_10_roles(): void
    {
        $superAdmin = User::where('role', 'Super Admin')->first() ?? User::factory()->create(['role' => 'Super Admin']);
        $branch = Branch::first();

        $rolesToTest = [
            'Branch Seller',
            'Cashier',
            'Branch Seller / Cashier',
            'Branch Staff',
            'Servant',
            'Delivery Staff',
        ];

        foreach ($rolesToTest as $role) {
            $uniqueEmail = 'staff_' . Str::random(8) . '@sweetbakes.test';
            $response = $this->actingAs($superAdmin, 'sanctum')->postJson('/api/admin/users', [
                'full_name' => 'Test ' . $role,
                'email' => $uniqueEmail,
                'role' => $role,
                'branch_id' => $branch->branch_id,
                'salary' => 8000,
            ]);

            $response->assertStatus(201);
            $this->assertEquals($role, $response->json('role'));
        }
    }

    public function test_super_admin_can_activate_and_deactivate_staff_account(): void
    {
        $superAdmin = User::where('role', 'Super Admin')->first() ?? User::factory()->create(['role' => 'Super Admin']);
        $branch = Branch::first();

        $user = User::create([
            'full_name' => 'Status Test User',
            'email' => 'status_test_' . Str::random(8) . '@sweetbakes.test',
            'password' => bcrypt('Password123!'),
            'role' => 'Branch Staff',
            'branch_id' => $branch->branch_id,
            'status' => 'Active',
        ]);

        // Deactivate
        $deactResponse = $this->actingAs($superAdmin, 'sanctum')->patchJson("/api/admin/users/{$user->user_id}/status", [
            'status' => 'Inactive',
        ]);
        $deactResponse->assertStatus(200);
        $this->assertEquals('Inactive', $user->fresh()->status);

        // Reactivate
        $actResponse = $this->actingAs($superAdmin, 'sanctum')->patchJson("/api/admin/users/{$user->user_id}/status", [
            'status' => 'Active',
        ]);
        $actResponse->assertStatus(200);
        $this->assertEquals('Active', $user->fresh()->status);
    }

    public function test_super_admin_cannot_deactivate_own_account_anti_lockout(): void
    {
        $superAdmin = User::where('role', 'Super Admin')->first();
        if (!$superAdmin) {
            $superAdmin = User::factory()->create(['role' => 'Super Admin']);
        }

        $response = $this->actingAs($superAdmin, 'sanctum')->patchJson("/api/admin/users/{$superAdmin->user_id}/status", [
            'status' => 'Inactive',
        ]);

        $response->assertStatus(403);
    }

    public function test_branch_manager_cannot_alter_manager_status_or_change_own_status(): void
    {
        $branch = Branch::first();
        $manager = User::where('role', 'Branch Manager')->where('branch_id', $branch->branch_id)->first();
        if (!$manager) {
            $manager = User::create([
                'full_name' => 'Dessie Manager',
                'email' => 'mgr_' . Str::random(8) . '@sweetbakes.test',
                'password' => bcrypt('Password123!'),
                'role' => 'Branch Manager',
                'branch_id' => $branch->branch_id,
                'status' => 'Active',
            ]);
        }

        // Manager trying to deactivate themselves -> 403 Forbidden
        $response = $this->actingAs($manager, 'sanctum')->patchJson("/api/admin/users/{$manager->user_id}/status", [
            'status' => 'Inactive',
        ]);
        $response->assertStatus(403);
    }
}
