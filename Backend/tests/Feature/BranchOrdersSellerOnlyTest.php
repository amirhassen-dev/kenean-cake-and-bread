<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\BranchInventory;
use App\Models\CustomCakeRequest;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;

class BranchOrdersSellerOnlyTest extends TestCase
{
    use DatabaseTransactions;

    protected $mainBranch;
    protected $subBranch;
    protected $mainManager;
    protected $subManager;
    protected $sellerSub;
    protected $sellerMain;
    protected $customer;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kenan_cake_db',
        ]);

        $this->mainBranch = Branch::where('branch_type', 'Main')->first() ?? Branch::first();
        $this->subBranch = Branch::where('branch_id', '!=', $this->mainBranch->branch_id)->first() ?? $this->mainBranch;

        $this->mainManager = User::create([
            'full_name' => 'Main Mgr ' . Str::random(5),
            'email' => 'mainmgr_' . Str::random(8) . '@sweetbakes.test',
            'password' => bcrypt('Password123!'),
            'role' => 'Main Branch Manager',
            'branch_id' => $this->mainBranch->branch_id,
            'status' => 'Active',
        ]);

        $this->subManager = User::create([
            'full_name' => 'Sub Branch Mgr ' . Str::random(5),
            'email' => 'submgr_' . Str::random(8) . '@sweetbakes.test',
            'password' => bcrypt('Password123!'),
            'role' => 'Branch Manager',
            'branch_id' => $this->subBranch->branch_id,
            'status' => 'Active',
        ]);

        $this->sellerSub = User::create([
            'full_name' => 'Sub Seller ' . Str::random(5),
            'email' => 'subseller_' . Str::random(8) . '@sweetbakes.test',
            'password' => bcrypt('Password123!'),
            'role' => 'Branch Seller',
            'branch_id' => $this->subBranch->branch_id,
            'status' => 'Active',
        ]);

        $this->sellerMain = User::create([
            'full_name' => 'Main Seller ' . Str::random(5),
            'email' => 'mainseller_' . Str::random(8) . '@sweetbakes.test',
            'password' => bcrypt('Password123!'),
            'role' => 'Branch Seller',
            'branch_id' => $this->mainBranch->branch_id,
            'status' => 'Active',
        ]);

        $this->customer = User::create([
            'full_name' => 'Customer ' . Str::random(5),
            'email' => 'cust_' . Str::random(8) . '@sweetbakes.test',
            'password' => bcrypt('Password123!'),
            'role' => 'Customer',
            'status' => 'Active',
        ]);

        $this->product = Product::first();
    }

    public function test_branch_seller_can_access_and_manage_own_branch_orders(): void
    {
        $orderSub = Order::create([
            'order_number' => 'ORD-SUB-' . strtoupper(Str::random(6)),
            'user_id' => $this->customer->user_id,
            'branch_id' => $this->subBranch->branch_id,
            'customer_name' => 'Test Customer',
            'customer_phone' => '+251911122233',
            'order_status' => 'Pending',
            'payment_status' => 'Paid',
            'total_amount' => 500,
            'fulfillment_method' => 'Pickup',
        ]);

        // Seller at sub branch can view orders
        $res = $this->actingAs($this->sellerSub, 'sanctum')->getJson('/api/admin/orders');
        $res->assertSuccessful();

        $orderIds = collect($res->json('orders'))->pluck('order_id')->all();
        $this->assertContains($orderSub->order_id, $orderIds);

        // Seller at sub branch can update status
        $statusRes = $this->actingAs($this->sellerSub, 'sanctum')
            ->patchJson("/api/admin/orders/{$orderSub->order_id}/status", [
                'order_status' => 'Confirmed',
            ]);
        $statusRes->assertSuccessful();
        $this->assertEquals('Confirmed', $orderSub->fresh()->order_status);
    }

    public function test_branch_seller_cannot_view_or_manage_other_branch_orders(): void
    {
        $orderMain = Order::create([
            'order_number' => 'ORD-MAIN-' . strtoupper(Str::random(6)),
            'user_id' => $this->customer->user_id,
            'branch_id' => $this->mainBranch->branch_id,
            'customer_name' => 'Test Customer Main',
            'customer_phone' => '+251911122233',
            'order_status' => 'Pending',
            'payment_status' => 'Paid',
            'total_amount' => 700,
            'fulfillment_method' => 'Pickup',
        ]);

        // Seller at sub branch lists orders - should NOT see Main branch order
        $res = $this->actingAs($this->sellerSub, 'sanctum')->getJson('/api/admin/orders');
        $res->assertSuccessful();
        $orderIds = collect($res->json('orders'))->pluck('order_id')->all();
        $this->assertNotContains($orderMain->order_id, $orderIds);

        // Sub branch seller cannot show main branch order
        $showRes = $this->actingAs($this->sellerSub, 'sanctum')->getJson("/api/admin/orders/{$orderMain->order_id}");
        $showRes->assertStatus(403);

        // Sub branch seller cannot update main branch order
        $patchRes = $this->actingAs($this->sellerSub, 'sanctum')->patchJson("/api/admin/orders/{$orderMain->order_id}/status", [
            'order_status' => 'Confirmed',
        ]);
        $patchRes->assertStatus(403);
    }

    public function test_branch_manager_is_blocked_from_branch_orders_management(): void
    {
        $orderSub = Order::create([
            'order_number' => 'ORD-SUB2-' . strtoupper(Str::random(6)),
            'user_id' => $this->customer->user_id,
            'branch_id' => $this->subBranch->branch_id,
            'customer_name' => 'Guest Guest',
            'customer_phone' => '+251911999888',
            'order_status' => 'Pending',
            'payment_status' => 'Paid',
            'total_amount' => 300,
            'fulfillment_method' => 'Pickup',
        ]);

        // Branch manager listing orders is blocked with 403
        $listRes = $this->actingAs($this->subManager, 'sanctum')->getJson('/api/admin/orders');
        $listRes->assertStatus(403);

        // Branch manager viewing order detail is blocked with 403
        $showRes = $this->actingAs($this->subManager, 'sanctum')->getJson("/api/admin/orders/{$orderSub->order_id}");
        $showRes->assertStatus(403);

        // Branch manager updating order status is blocked with 403
        $statusRes = $this->actingAs($this->subManager, 'sanctum')
            ->patchJson("/api/admin/orders/{$orderSub->order_id}/status", [
                'order_status' => 'Confirmed',
            ]);
        $statusRes->assertStatus(403);

        // Branch manager creating POS order is blocked with 403
        $posRes = $this->actingAs($this->subManager, 'sanctum')
            ->postJson('/api/admin/orders/pos', [
                'branch_id' => $this->subBranch->branch_id,
                'customer_name' => 'Walk-in',
                'customer_phone' => '+251911000000',
                'payment_method' => 'Cash',
                'items' => [
                    [
                        'product_id' => $this->product->product_id,
                        'quantity' => 1,
                    ],
                ],
            ]);
        $posRes->assertStatus(403);
    }

    public function test_branch_manager_is_blocked_from_custom_cakes_management(): void
    {
        $cakeReq = CustomCakeRequest::create([
            'request_number' => 'CC-SUB-' . strtoupper(Str::random(6)),
            'branch_id' => $this->subBranch->branch_id,
            'user_id' => $this->customer->user_id,
            'customer_name' => 'Custom Requester',
            'customer_phone' => '+251911777888',
            'status' => 'Submitted',
            'cake_size' => '2kg',
            'flavor' => 'Vanilla Raspberry',
            'needed_by' => now()->addDays(5)->toDateString(),
        ]);

        // Branch manager listing custom cakes is blocked with 403
        $listRes = $this->actingAs($this->subManager, 'sanctum')->getJson('/api/admin/custom-cakes');
        $listRes->assertStatus(403);

        // Branch manager viewing custom cake detail is blocked with 403
        $showRes = $this->actingAs($this->subManager, 'sanctum')->getJson("/api/admin/custom-cakes/{$cakeReq->request_id}");
        $showRes->assertStatus(403);

        // Branch manager quoting custom cake is blocked with 403
        $quoteRes = $this->actingAs($this->subManager, 'sanctum')
            ->patchJson("/api/admin/custom-cakes/{$cakeReq->request_id}/quote", [
                'quoted_price' => 1200,
                'deposit_required_percentage' => 50,
            ]);
        $quoteRes->assertStatus(403);

        // Branch manager updating custom cake status is blocked with 403
        $statusRes = $this->actingAs($this->subManager, 'sanctum')
            ->patchJson("/api/admin/custom-cakes/{$cakeReq->request_id}/status", [
                'status' => 'Confirmed',
            ]);
        $statusRes->assertStatus(403);
    }

    public function test_branch_seller_can_manage_custom_cakes_for_own_branch(): void
    {
        $cakeReq = CustomCakeRequest::create([
            'request_number' => 'CC-SUB2-' . strtoupper(Str::random(6)),
            'branch_id' => $this->subBranch->branch_id,
            'user_id' => $this->customer->user_id,
            'customer_name' => 'Custom Cake Buyer',
            'customer_phone' => '+251911777888',
            'status' => 'Submitted',
            'cake_size' => '2kg',
            'flavor' => 'Chocolate Fudge',
            'needed_by' => now()->addDays(4)->toDateString(),
        ]);

        // Seller can list custom cakes
        $listRes = $this->actingAs($this->sellerSub, 'sanctum')->getJson('/api/admin/custom-cakes');
        $listRes->assertSuccessful();

        // Seller can quote custom cake
        $quoteRes = $this->actingAs($this->sellerSub, 'sanctum')
            ->patchJson("/api/admin/custom-cakes/{$cakeReq->request_id}/quote", [
                'quoted_price' => 1500,
                'deposit_required_percentage' => 50,
                'quote_notes' => 'Handcrafted decoration included.',
            ]);
        $quoteRes->assertSuccessful();
        $this->assertEquals('Quoted', $cakeReq->fresh()->status);
        $this->assertEquals(1500, (float) $cakeReq->fresh()->quoted_price);
    }

    public function test_main_branch_manager_is_also_blocked_from_orders_and_custom_cakes(): void
    {
        $orderMain = Order::create([
            'order_number' => 'ORD-MAIN2-' . strtoupper(Str::random(6)),
            'user_id' => $this->customer->user_id,
            'branch_id' => $this->mainBranch->branch_id,
            'customer_name' => 'Main Branch Customer',
            'customer_phone' => '+251911444555',
            'order_status' => 'Pending',
            'payment_status' => 'Paid',
            'total_amount' => 850,
            'fulfillment_method' => 'Pickup',
        ]);

        $cakeReq = CustomCakeRequest::create([
            'request_number' => 'CC-MAIN-' . strtoupper(Str::random(6)),
            'branch_id' => $this->mainBranch->branch_id,
            'user_id' => $this->customer->user_id,
            'customer_name' => 'Main Cake Requester',
            'customer_phone' => '+251911444555',
            'status' => 'Submitted',
            'cake_size' => '3kg',
            'flavor' => 'Red Velvet',
            'needed_by' => now()->addDays(3)->toDateString(),
        ]);

        // Main Branch Manager is blocked from listing orders
        $res = $this->actingAs($this->mainManager, 'sanctum')->getJson('/api/admin/orders');
        $res->assertStatus(403);

        // Main Branch Manager is blocked from viewing order detail
        $showRes = $this->actingAs($this->mainManager, 'sanctum')->getJson("/api/admin/orders/{$orderMain->order_id}");
        $showRes->assertStatus(403);

        // Main Branch Manager is blocked from updating order status
        $statusRes = $this->actingAs($this->mainManager, 'sanctum')
            ->patchJson("/api/admin/orders/{$orderMain->order_id}/status", [
                'order_status' => 'Confirmed',
            ]);
        $statusRes->assertStatus(403);

        // Main Branch Manager is blocked from listing custom cakes
        $cakeListRes = $this->actingAs($this->mainManager, 'sanctum')->getJson('/api/admin/custom-cakes');
        $cakeListRes->assertStatus(403);

        // Main Branch Manager is blocked from quoting custom cakes
        $quoteRes = $this->actingAs($this->mainManager, 'sanctum')
            ->patchJson("/api/admin/custom-cakes/{$cakeReq->request_id}/quote", [
                'quoted_price' => 2200,
                'deposit_required_percentage' => 50,
            ]);
        $quoteRes->assertStatus(403);
    }
}
