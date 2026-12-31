<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use App\Models\RealtimeEvent;
use App\Services\RealtimeService;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class RealtimeSyncTest extends TestCase
{
    use DatabaseTransactions;

    protected $branch;
    protected $superAdmin;
    protected $seller;
    protected $customer;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kenan_cake_db',
        ]);

        $this->branch = Branch::firstOrCreate(
            ['branch_name' => 'Dessie Realtime Test Branch'],
            [
                'branch_code' => 'RT-' . strtoupper(substr(uniqid(), -6)),
                'branch_type' => 'Regular',
                'is_shopping_enabled' => true,
                'address' => 'Piazza, Dessie, Ethiopia',
                'phone' => '+251911223344',
            ]
        );

        $this->superAdmin = User::create([
            'full_name' => 'Realtime Super Admin',
            'email' => 'rt_admin_' . uniqid() . '@sweetbakes.test',
            'password' => bcrypt('password123'),
            'role' => 'Super Admin',
            'status' => 'Active',
        ]);

        $this->seller = User::create([
            'full_name' => 'Realtime Seller',
            'email' => 'rt_seller_' . uniqid() . '@sweetbakes.test',
            'password' => bcrypt('password123'),
            'role' => 'Branch Seller',
            'status' => 'Active',
            'branch_id' => $this->branch->branch_id,
        ]);

        $this->customer = User::create([
            'full_name' => 'Realtime Customer',
            'email' => 'rt_cust_' . uniqid() . '@sweetbakes.test',
            'password' => bcrypt('password123'),
            'role' => 'Customer',
            'status' => 'Active',
        ]);
    }

    public function test_realtime_service_records_event_and_sync_endpoint_returns_it()
    {
        // 1. Record an event
        $event = RealtimeService::record(
            'order.created',
            'Order',
            9999,
            $this->branch->branch_id,
            null,
            $this->customer->user_id,
            null,
            'created',
            ['order_number' => 'ORD-RT-001', 'total' => 500]
        );

        $this->assertNotNull($event);
        $this->assertEquals('order.created', $event->event_type);

        // 2. Super Admin syncs and receives the event
        $response = $this->actingAs($this->superAdmin)->getJson('/api/realtime/sync?since_id=' . ($event->id - 1));
        $response->assertStatus(200);
        $response->assertJsonPath('success', true);
        $events = $response->json('events');
        $this->assertTrue(collect($events)->contains('id', $event->id));

        // 3. Branch seller for the same branch syncs and receives the event
        $sellerRes = $this->actingAs($this->seller)->getJson('/api/realtime/sync?since_id=' . ($event->id - 1));
        $sellerRes->assertStatus(200);
        $this->assertTrue(collect($sellerRes->json('events'))->contains('id', $event->id));

        // 4. Customer who placed the order syncs and receives their order event
        $custRes = $this->actingAs($this->customer)->getJson('/api/realtime/sync?since_id=' . ($event->id - 1));
        $custRes->assertStatus(200);
        $this->assertTrue(collect($custRes->json('events'))->contains('id', $event->id));

        // 5. Unauthenticated guest only receives public events (product, branch, etc.)
        $this->app['auth']->forgetGuards();
        $guestRes = $this->getJson('/api/realtime/sync?since_id=' . ($event->id - 1));
        $guestRes->assertStatus(200);
        // Guest should not see private customer order event
        $this->assertFalse(collect($guestRes->json('events'))->contains('id', $event->id));

        // 6. Record public product event
        $publicEvent = RealtimeService::record(
            'product.updated',
            'Product',
            101,
            null,
            null,
            null,
            null,
            'updated',
            ['product_name' => 'Red Velvet Cake']
        );

        // Guest sees public product event
        $guestPubRes = $this->getJson('/api/realtime/sync?since_id=' . ($publicEvent->id - 1));
        $guestPubRes->assertStatus(200);
        $this->assertTrue(collect($guestPubRes->json('events'))->contains('id', $publicEvent->id));
    }
}
