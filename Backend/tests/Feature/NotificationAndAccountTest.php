<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use App\Models\Notification;
use App\Models\SalaryCorrectionRequest;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class NotificationAndAccountTest extends TestCase
{
    use DatabaseTransactions;

    protected $superAdmin;
    protected $staff;
    protected $branch;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kenan_cake_db',
        ]);

        $this->branch = Branch::first();
        $this->superAdmin = User::where('role', 'Super Admin')->first() ?? User::factory()->create(['role' => 'Super Admin']);

        $this->staff = User::where('role', 'Branch Staff')->first();
        if (!$this->staff) {
            $this->staff = User::create([
                'full_name' => 'Test Account Staff',
                'email' => 'acct_staff_' . Str::random(8) . '@sweetbakes.test',
                'password' => Hash::make('CurrentPassword123!'),
                'role' => 'Branch Staff',
                'branch_id' => $this->branch->branch_id,
                'salary' => 7500,
                'bonus' => 600,
            ]);
        }
    }

    public function test_super_admin_receives_scoped_notifications(): void
    {
        Notification::create([
            'user_id' => $this->superAdmin->user_id,
            'branch_id' => $this->branch->branch_id,
            'category' => 'Reports',
            'title' => 'Daily Sales Report Submitted',
            'message' => 'Dessie Piazza daily sales report submitted for review.',
            'link' => '/admin/reports/1',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->superAdmin, 'sanctum')->getJson('/api/admin/notifications');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'notifications',
            'unread_count',
            'alert_rules',
        ]);
    }

    public function test_user_can_mark_single_notification_read(): void
    {
        $notification = Notification::create([
            'user_id' => $this->superAdmin->user_id,
            'branch_id' => $this->branch->branch_id,
            'category' => 'Reports',
            'title' => 'Weekly Report ' . Str::random(8),
            'message' => 'Weekly consolidated summary ready.',
            'link' => '/admin/reports',
            'is_read' => false,
        ]);

        $this->assertNotNull($notification->notification_id);

        $response = $this->actingAs($this->superAdmin, 'sanctum')->patchJson("/api/admin/notifications/{$notification->notification_id}/read");
        $response->assertStatus(200);
        $this->assertTrue((bool) $notification->fresh()->is_read);
    }

    public function test_user_can_mark_all_notifications_read(): void
    {
        Notification::create([
            'user_id' => $this->superAdmin->user_id,
            'branch_id' => $this->branch->branch_id,
            'category' => 'Reports',
            'title' => 'Report Notice 1',
            'message' => 'Notice message 1',
            'link' => '/admin/reports',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->superAdmin, 'sanctum')->postJson('/api/admin/notifications/mark-read');
        $response->assertStatus(200);
    }

    public function test_user_can_update_profile(): void
    {
        $response = $this->actingAs($this->staff, 'sanctum')->patchJson('/api/auth/profile', [
            'full_name' => 'Updated Staff Name',
            'phone' => '+251 911 345 678',
        ]);

        $response->assertStatus(200);
        $this->assertEquals('Updated Staff Name', $this->staff->fresh()->full_name);
        $this->assertEquals('+251 911 345 678', $this->staff->fresh()->phone);
    }

    public function test_user_can_change_password_with_correct_current_password(): void
    {
        $user = User::create([
            'full_name' => 'Password Change User',
            'email' => 'pwd_' . Str::random(8) . '@sweetbakes.test',
            'password' => Hash::make('OldSecret123!'),
            'role' => 'Branch Staff',
            'branch_id' => $this->branch->branch_id,
        ]);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/auth/change-password', [
            'current_password' => 'OldSecret123!',
            'password' => 'NewStrongSecret456!',
            'password_confirmation' => 'NewStrongSecret456!',
        ]);

        $response->assertStatus(200);
        $this->assertTrue(Hash::check('NewStrongSecret456!', $user->fresh()->password));
    }

    public function test_user_cannot_change_password_with_incorrect_current_password(): void
    {
        $user = User::create([
            'full_name' => 'Wrong Password User',
            'email' => 'pwd_err_' . Str::random(8) . '@sweetbakes.test',
            'password' => Hash::make('ActualSecret123!'),
            'role' => 'Branch Staff',
            'branch_id' => $this->branch->branch_id,
        ]);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/auth/change-password', [
            'current_password' => 'WrongGuessPassword!',
            'password' => 'BrandNewPass789!',
            'password_confirmation' => 'BrandNewPass789!',
        ]);

        $response->assertStatus(422);
    }

    public function test_staff_can_view_personal_salary_in_my_account(): void
    {
        $response = $this->actingAs($this->staff, 'sanctum')->getJson('/api/admin/salaries/my-account');
        $response->assertStatus(200);
        $this->assertArrayHasKey('user', $response->json());
        $this->assertEquals($this->staff->user_id, $response->json('user.user_id'));
        $this->assertEquals((float) $this->staff->salary, (float) $response->json('user.salary'));
    }

    public function test_staff_can_submit_salary_correction_request(): void
    {
        $response = $this->actingAs($this->staff, 'sanctum')->postJson('/api/admin/salary-requests', [
            'requested_salary' => 9800,
            'reason' => 'Completed senior pastry certification and expanded duties.',
        ]);

        $response->assertSuccessful();
        $this->assertDatabaseHas('salary_correction_requests', [
            'user_id' => $this->staff->user_id,
            'requested_salary' => 9800,
            'status' => 'Pending',
        ]);
    }
}
