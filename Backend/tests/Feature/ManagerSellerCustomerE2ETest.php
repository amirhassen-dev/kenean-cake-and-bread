<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use App\Models\Product;
use App\Models\BranchInventory;
use App\Models\Order;
use App\Models\StockTransfer;
use App\Models\SellerDailyReport;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;

class ManagerSellerCustomerE2ETest extends TestCase
{
    use DatabaseTransactions;

    protected $mainManager;
    protected $branchManager;
    protected $seller;
    protected $customer;
    protected $mainBranch;
    protected $subBranch;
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
        $this->product = Product::first();

        // 1. Main Branch Manager
        $this->mainManager = User::where('role', 'Main Branch Manager')->first();
        if (!$this->mainManager) {
            $this->mainManager = User::create([
                'full_name' => 'Main Branch Mgr',
                'email' => 'mbm_' . Str::random(8) . '@sweetbakes.test',
                'password' => bcrypt('Password123!'),
                'role' => 'Main Branch Manager',
                'branch_id' => $this->mainBranch->branch_id,
            ]);
        }

        // 2. Branch Manager
        $this->branchManager = User::where('role', 'Branch Manager')->first();
        if (!$this->branchManager) {
            $this->branchManager = User::create([
                'full_name' => 'Sub Branch Mgr',
                'email' => 'bm_' . Str::random(8) . '@sweetbakes.test',
                'password' => bcrypt('Password123!'),
                'role' => 'Branch Manager',
                'branch_id' => $this->subBranch->branch_id,
            ]);
        }

        // 3. Branch Seller
        $this->seller = User::where('role', 'Branch Seller')->first();
        if (!$this->seller) {
            $this->seller = User::create([
                'full_name' => 'Front Counter Seller',
                'email' => 'seller_' . Str::random(8) . '@sweetbakes.test',
                'password' => bcrypt('Password123!'),
                'role' => 'Branch Seller',
                'branch_id' => $this->subBranch->branch_id,
            ]);
        }

        // 4. Customer
        $this->customer = User::where('role', 'Customer')->first();
        if (!$this->customer) {
            $this->customer = User::create([
                'full_name' => 'Test Customer',
                'email' => 'cust_' . Str::random(8) . '@sweetbakes.test',
                'password' => bcrypt('Password123!'),
                'role' => 'Customer',
            ]);
        }
    }

    /* ========================================================
     * OPTION 1: MANAGER OPERATIONS & WORKFLOWS
     * ======================================================== */

    public function test_main_branch_manager_can_approve_stock_transfer(): void
    {
        $transfer = StockTransfer::create([
            'transfer_number' => 'TRF-TEST-' . strtoupper(Str::random(6)),
            'source_branch_id' => $this->mainBranch->branch_id,
            'destination_branch_id' => $this->subBranch->branch_id,
            'status' => 'Draft',
            'created_by' => $this->mainManager->user_id,
        ]);

        $response = $this->actingAs($this->mainManager, 'sanctum')
            ->postJson("/api/admin/transfers/{$transfer->transfer_id}/approve");

        $response->assertSuccessful();
        $this->assertEquals('Approved', $transfer->fresh()->status);
    }

    public function test_branch_manager_can_verify_seller_report(): void
    {
        $report = SellerDailyReport::create([
            'report_reference' => 'SDR-TEST-' . strtoupper(Str::random(6)),
            'seller_id' => $this->seller->user_id,
            'branch_id' => $this->subBranch->branch_id,
            'report_date' => now()->toDateString(),
            'combined_daily_revenue' => 12500,
            'status' => 'Pending Verification',
        ]);

        $response = $this->actingAs($this->branchManager, 'sanctum')
            ->postJson("/api/admin/reports/manager/seller-reports/{$report->id}/verify", [
                'action' => 'approve',
                'manager_notes' => 'Cash and bank slips reconciled accurately.',
            ]);

        $response->assertSuccessful();
        $this->assertEquals('Approved', $report->fresh()->status);
    }

    /* ========================================================
     * OPTION 2: BRANCH SELLER & CASHIER FRONT-COUNTER
     * ======================================================== */

    public function test_branch_seller_can_create_pos_order(): void
    {
        BranchInventory::updateOrCreate(
            ['branch_id' => $this->subBranch->branch_id, 'product_id' => $this->product->product_id],
            ['quantity_on_hand' => 50, 'reserved_quantity' => 0]
        );

        $response = $this->actingAs($this->seller, 'sanctum')->postJson('/api/admin/orders/pos', [
            'branch_id' => $this->subBranch->branch_id,
            'customer_name' => 'Walk-in Counter Guest',
            'customer_phone' => '+251911456789',
            'payment_method' => 'Cash',
            'items' => [
                [
                    'product_id' => $this->product->product_id,
                    'quantity' => 2,
                    'unit_price' => (float) $this->product->price,
                ],
            ],
            'notes' => 'Walk-in front counter packaging',
        ]);

        $response->assertSuccessful();
        $this->assertDatabaseHas('orders', [
            'branch_id' => $this->subBranch->branch_id,
            'customer_name' => 'Walk-in Counter Guest',
        ]);
    }

    public function test_branch_seller_can_submit_daily_report(): void
    {
        $response = $this->actingAs($this->seller, 'sanctum')->postJson('/api/admin/reports/seller/daily-reports', [
            'branch_id' => $this->subBranch->branch_id,
            'report_date' => now()->toDateString(),
            'action' => 'submit',
            'orders' => [
                [
                    'order_number' => 'ORD-TEST-001',
                    'product_name' => 'Vanilla Strawberry Cake',
                    'category' => 'Cakes',
                    'quantity' => 2,
                    'unit_price' => 650,
                ],
            ],
            'custom_cakes' => [],
        ]);

        $response->assertSuccessful();
        $this->assertDatabaseHas('seller_daily_reports', [
            'seller_id' => $this->seller->user_id,
            'branch_id' => $this->subBranch->branch_id,
        ]);
    }

    /* ========================================================
     * OPTION 3: CUSTOMER EXPERIENCE & SHOPPING RESTRICTION
     * ======================================================== */

    public function test_customer_checkout_is_blocked_when_branch_shopping_is_disabled(): void
    {
        // Disable shopping on subBranch
        $this->subBranch->update(['is_shopping_enabled' => false]);

        $response = $this->actingAs($this->customer, 'sanctum')->postJson('/api/orders', [
            'branch_id' => $this->subBranch->branch_id,
            'fulfillment_method' => 'Pickup',
            'customer_name' => 'Online Customer',
            'customer_phone' => '+251911223344',
            'payment_method' => 'CBE Birr',
            'items' => [
                [
                    'product_id' => $this->product->product_id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $response->assertStatus(422);
        $this->assertStringContainsString('unavailable for shopping', $response->json('message'));
    }

    public function test_customer_can_browse_public_branches(): void
    {
        $response = $this->getJson('/api/branches');
        $response->assertStatus(200);
        $this->assertIsArray($response->json());
        $this->assertGreaterThanOrEqual(1, count($response->json()));
    }
}
