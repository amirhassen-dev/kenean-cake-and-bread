<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\User;
use App\Services\SessionTimeoutService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class SessionInactivityTimeoutTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kenan_cake_db',
        ]);
    }

    private function createAndLoginUser(string $role, ?int $branchId = null): array
    {
        $password = 'SecretPass123!';
        $user = User::create([
            'full_name' => 'Timeout ' . $role,
            'email' => 'timeout_' . Str::slug($role) . '_' . Str::random(6) . '@example.com',
            'phone' => '+251911223344',
            'password' => Hash::make($password),
            'role' => $role,
            'branch_id' => $branchId,
            'status' => 'Active',
        ]);

        $loginRes = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => $password,
        ])->assertStatus(200);

        $token = $loginRes->json('token');
        $this->assertNotEmpty($token);

        return [$user, $token];
    }

    public function test_sessions_expire_after_ten_minutes_of_inactivity_for_all_roles(): void
    {
        $branch = Branch::first() ?? Branch::create([
            'branch_name' => 'Dessie Piazza',
            'city' => 'Dessie',
            'status' => 'Active',
        ]);

        $cases = [
            ['role' => 'Super Admin', 'branch_id' => null, 'endpoint' => '/api/admin/overview'],
            ['role' => 'Branch Manager', 'branch_id' => $branch->branch_id, 'endpoint' => '/api/admin/overview'],
            ['role' => 'Branch Seller', 'branch_id' => $branch->branch_id, 'endpoint' => '/api/admin/orders'],
            ['role' => 'Customer', 'branch_id' => null, 'endpoint' => '/api/auth/user'],
        ];

        foreach ($cases as $case) {
            [$user, $plainToken] = $this->createAndLoginUser($case['role'], $case['branch_id']);
            $tokenId = explode('|', $plainToken)[0];

            // Immediately valid right after login
            $this->withHeader('Authorization', 'Bearer ' . $plainToken)
                ->getJson($case['endpoint'])
                ->assertStatus(200);

            // Simulate 11 minutes of inactivity -> session expires & token revoked
            $this->travel(11)->minutes();

            $expiredRes = $this->withHeader('Authorization', 'Bearer ' . $plainToken)
                ->getJson($case['endpoint']);

            $expiredRes->assertStatus(401)
                ->assertJsonPath('code', SessionTimeoutService::EXPIRED_CODE)
                ->assertJsonPath('message', SessionTimeoutService::EXPIRED_MESSAGE);

            $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);

            // Reset clock cleanly before next role case
            $this->travelBack();
        }
    }

    public function test_active_interactions_and_keep_alive_extend_session_past_ten_minutes(): void
    {
        $branch = Branch::first();
        [, $plainToken] = $this->createAndLoginUser('Branch Seller', $branch?->branch_id);

        // Interact at minute 6 -> extends sliding 10-minute deadline to minute 16
        $this->travel(6)->minutes();
        $this->withHeader('Authorization', 'Bearer ' . $plainToken)
            ->getJson('/api/admin/orders')
            ->assertStatus(200);

        // Travel another 6 minutes (total 12m since login, 6m since last activity) -> still active
        $this->travel(6)->minutes();
        $this->withHeader('Authorization', 'Bearer ' . $plainToken)
            ->getJson('/api/admin/orders')
            ->assertStatus(200);

        // Call keep-alive at minute 8 of idle -> extends another 10 minutes
        $this->travel(8)->minutes();
        $this->withHeader('Authorization', 'Bearer ' . $plainToken)
            ->postJson('/api/auth/keep-alive')
            ->assertStatus(200)
            ->assertJsonPath('ok', true);

        // Still active 5 minutes later
        $this->travel(5)->minutes();
        $this->withHeader('Authorization', 'Bearer ' . $plainToken)
            ->getJson('/api/auth/user')
            ->assertStatus(200);

        // Now go idle 10 minutes -> expires
        $this->travel(10)->minutes();
        $this->withHeader('Authorization', 'Bearer ' . $plainToken)
            ->postJson('/api/auth/keep-alive')
            ->assertStatus(401)
            ->assertJsonPath('code', SessionTimeoutService::EXPIRED_CODE);
    }

    public function test_background_polling_does_not_prevent_inactivity_expiration(): void
    {
        [$admin, $plainToken] = $this->createAndLoginUser('Super Admin');
        $tokenId = explode('|', $plainToken)[0];

        // Background notification & realtime polls at minute 8 do NOT extend expires_at
        $this->travel(8)->minutes();

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $plainToken,
            'X-Background-Poll' => '1',
        ])->getJson('/api/admin/notifications?limit=1')->assertStatus(200);

        $this->withHeader('Authorization', 'Bearer ' . $plainToken)
            ->getJson('/api/realtime/sync?since_id=0')
            ->assertStatus(200);

        // 3 minutes later (11m since login, only 3m since background poll) -> MUST still expire!
        $this->travel(3)->minutes();

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $plainToken,
            'X-Background-Poll' => '1',
        ])->getJson('/api/admin/notifications?limit=1')
            ->assertStatus(401)
            ->assertJsonPath('code', SessionTimeoutService::EXPIRED_CODE)
            ->assertJsonPath('message', SessionTimeoutService::EXPIRED_MESSAGE);

        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
    }
}

