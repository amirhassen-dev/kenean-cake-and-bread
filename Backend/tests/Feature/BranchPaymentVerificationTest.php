<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\BranchInventory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;

class BranchPaymentVerificationTest extends TestCase
{
    use DatabaseTransactions;

    protected $branch1;
    protected $branch2;
    protected $sellerBranch1;
    protected $sellerBranch2;
    protected $customer;
    protected $product1;
    protected $product2;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kenan_cake_db',
        ]);

        $this->branch1 = Branch::firstOrCreate(
            ['branch_name' => 'Main Branch - Dessie Piazza'],
            ['branch_code' => 'MB-01', 'branch_type' => 'Main', 'is_shopping_enabled' => true]
        );

        $this->branch2 = Branch::firstOrCreate(
            ['branch_name' => 'Buabuha'],
            ['branch_code' => 'Kaz-02', 'branch_type' => 'Regular', 'is_shopping_enabled' => true]
        );

        $this->sellerBranch1 = User::create([
            'full_name' => 'Dessie Seller',
            'email' => 'seller_b1_' . uniqid() . '@sweetbakes.test',
            'password' => bcrypt('password123'),
            'role' => 'Branch Seller',
            'status' => 'Active',
            'branch_id' => $this->branch1->branch_id,
        ]);

        $this->sellerBranch2 = User::create([
            'full_name' => 'Buabuha Seller',
            'email' => 'seller_b2_' . uniqid() . '@sweetbakes.test',
            'password' => bcrypt('password123'),
            'role' => 'Branch Seller',
            'status' => 'Active',
            'branch_id' => $this->branch2->branch_id,
        ]);

        $this->customer = User::create([
            'full_name' => 'Customer Tester',
            'email' => 'customer_' . uniqid() . '@sweetbakes.test',
            'password' => bcrypt('password123'),
            'role' => 'Customer',
            'status' => 'Active',
        ]);

        $category = Category::firstOrCreate(
            ['category_name' => 'Cakes'],
            ['slug' => 'cakes', 'status' => 'Active']
        );

        $this->product1 = Product::create([
            'product_name' => 'Forest Cake B1',
            'category_id' => $category->category_id,
            'base_price' => 350.00,
            'is_active' => true,
        ]);

        $this->product2 = Product::create([
            'product_name' => 'Caramel Pastry B2',
            'category_id' => $category->category_id,
            'base_price' => 200.00,
            'is_active' => true,
        ]);
    }

    public function test_branch1_seller_can_verify_branch1_order_and_branch2_seller_is_forbidden()
    {
        // 1. Create Order for Branch 1 with Telebirr and screenshot
        $order1 = Order::create([
            'order_number' => 'ORD-TEST-B1-' . strtoupper(uniqid()),
            'user_id' => $this->customer->user_id,
            'customer_name' => 'Abebe Dessie',
            'customer_phone' => '+251911223344',
            'branch_id' => $this->branch1->branch_id,
            'fulfillment_method' => 'Pickup',
            'order_status' => 'Pending',
            'total_amount' => 700.00,
            'placed_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order1->order_id,
            'product_id' => $this->product1->product_id,
            'product_name' => 'Forest Cake B1',
            'quantity' => 2,
            'unit_price' => 350.00,
            'subtotal' => 700.00,
        ]);

        $payment1 = Payment::create([
            'order_id' => $order1->order_id,
            'branch_id' => $this->branch1->branch_id,
            'payment_method' => 'Telebirr',
            'amount' => 700.00,
            'payment_status' => 'Pending Verification',
            'payment_screenshot' => '/uploads/payment_screenshots/receipt_sample_b1.png',
            'transaction_reference' => 'TB-TEST-' . uniqid(),
        ]);

        // 2. Branch 1 Seller sees Payment 1 in their verifications list
        $responseB1 = $this->actingAs($this->sellerBranch1)->getJson('/api/admin/payments/verifications');
        $responseB1->assertStatus(200);
        $dataB1 = $responseB1->json('verifications');
        $this->assertTrue(collect($dataB1)->contains('payment_id', $payment1->payment_id));
        $this->assertGreaterThanOrEqual(1, $responseB1->json('summary.pending'));

        // Verify items array contains ordered products
        $targetVerif = collect($dataB1)->firstWhere('payment_id', $payment1->payment_id);
        $this->assertNotEmpty($targetVerif['items']);
        $this->assertEquals('Forest Cake B1', $targetVerif['items'][0]['product_name']);
        $this->assertEquals(2, $targetVerif['items'][0]['quantity']);

        // 3. Branch 2 Seller CANNOT see Payment 1
        $responseB2 = $this->actingAs($this->sellerBranch2)->getJson('/api/admin/payments/verifications');
        $responseB2->assertStatus(200);
        $dataB2 = $responseB2->json('verifications');
        $this->assertFalse(collect($dataB2)->contains('payment_id', $payment1->payment_id));

        // 4. Branch 2 Seller CANNOT approve Payment 1 (Security check)
        $unauthApprove = $this->actingAs($this->sellerBranch2)->postJson("/api/admin/payments/{$payment1->payment_id}/approve");
        $unauthApprove->assertStatus(403);
        $this->assertStringContainsString('Access denied', $unauthApprove->json('message'));

        // 5. Branch 1 Seller successfully approves Payment 1
        $approveRes = $this->actingAs($this->sellerBranch1)->postJson("/api/admin/payments/{$payment1->payment_id}/approve");
        $this->assertEquals(200, $approveRes->status(), "B1 APPROVE ERROR: " . json_encode($approveRes->json()));
        $this->assertStringContainsString('Preparing', $approveRes->json('message'));

        // Verify database updates
        $payment1->refresh();
        $order1->refresh();
        $this->assertEquals('Paid', $payment1->payment_status);
        $this->assertEquals($this->sellerBranch1->user_id, $payment1->verified_by);
        $this->assertNotNull($payment1->verified_at);
        $this->assertEquals('Preparing', $order1->order_status);

        // 6. Branch 1 Seller cannot approve already approved payment (Duplicate prevention)
        $dupApprove = $this->actingAs($this->sellerBranch1)->postJson("/api/admin/payments/{$payment1->payment_id}/approve");
        $dupApprove->assertStatus(422);

        // 7. Verify Payment 1 is now in Approved history section
        $verifAfterApprove = $this->actingAs($this->sellerBranch1)->getJson('/api/admin/payments/verifications?status=approved');
        $verifAfterApprove->assertStatus(200);
        $this->assertTrue(collect($verifAfterApprove->json('verifications'))->contains('payment_id', $payment1->payment_id));
        $this->assertGreaterThanOrEqual(1, $verifAfterApprove->json('summary.approved'));
    }

    public function test_branch2_seller_can_reject_branch2_order_and_branch1_seller_is_forbidden()
    {
        // 1. Create Order for Branch 2 with CBE Birr and screenshot
        $order2 = Order::create([
            'order_number' => 'ORD-TEST-B2-' . strtoupper(uniqid()),
            'user_id' => $this->customer->user_id,
            'customer_name' => 'Kebede Buabuha',
            'customer_phone' => '+251922334455',
            'branch_id' => $this->branch2->branch_id,
            'fulfillment_method' => 'Pickup',
            'order_status' => 'Pending',
            'total_amount' => 400.00,
            'placed_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order2->order_id,
            'product_id' => $this->product2->product_id,
            'product_name' => 'Caramel Pastry B2',
            'quantity' => 2,
            'unit_price' => 200.00,
            'subtotal' => 400.00,
        ]);

        $payment2 = Payment::create([
            'order_id' => $order2->order_id,
            'branch_id' => $this->branch2->branch_id,
            'payment_method' => 'CBE Birr',
            'amount' => 400.00,
            'payment_status' => 'Pending Verification',
            'payment_screenshot' => '/uploads/payment_screenshots/receipt_sample_b2.png',
            'transaction_reference' => 'CBE-TEST-' . uniqid(),
        ]);

        // 2. Branch 1 Seller CANNOT reject Payment 2
        $unauthReject = $this->actingAs($this->sellerBranch1)->postJson("/api/admin/payments/{$payment2->payment_id}/reject", [
            'rejection_reason' => 'Invalid slip',
        ]);
        $unauthReject->assertStatus(403);

        // 3. Branch 2 Seller rejects Payment 2 with a valid reason
        $rejectRes = $this->actingAs($this->sellerBranch2)->postJson("/api/admin/payments/{$payment2->payment_id}/reject", [
            'rejection_reason' => 'Screenshot does not show CBE transaction reference number clearly.',
        ]);
        $this->assertEquals(200, $rejectRes->status(), "B2 REJECT ERROR: " . json_encode($rejectRes->json()));
        $this->assertStringContainsString('rejected', $rejectRes->json('message'));

        // Verify database updates
        $payment2->refresh();
        $order2->refresh();
        $this->assertEquals('Rejected', $payment2->payment_status);
        $this->assertEquals('Screenshot does not show CBE transaction reference number clearly.', $payment2->rejection_reason);
        $this->assertEquals($this->sellerBranch2->user_id, $payment2->verified_by);
        $this->assertNotNull($payment2->verified_at);
        // Order remains in Pending awaiting valid proof
        $this->assertEquals('Pending', $order2->order_status);

        // 4. Verify Payment 2 is in Rejected history section
        $verifAfterReject = $this->actingAs($this->sellerBranch2)->getJson('/api/admin/payments/verifications?status=rejected');
        $verifAfterReject->assertStatus(200);
        $this->assertTrue(collect($verifAfterReject->json('verifications'))->contains('payment_id', $payment2->payment_id));
        $this->assertGreaterThanOrEqual(1, $verifAfterReject->json('summary.rejected'));

        // 5. Customer re-uploads payment proof
        $reuploadRes = $this->postJson("/api/orders/{$order2->order_number}/reupload-proof", [
            'payment_screenshot' => '/uploads/payment_screenshots/new_clear_cbe_receipt.png',
        ]);
        $reuploadRes->assertStatus(200);

        // Verify payment is moved back to Pending Verification
        $payment2->refresh();
        $this->assertEquals('Pending Verification', $payment2->payment_status);
        $this->assertNull($payment2->rejection_reason);

        // Branch 2 seller sees it back in Pending queue
        $pendingAgain = $this->actingAs($this->sellerBranch2)->getJson('/api/admin/payments/verifications?status=pending');
        $this->assertTrue(collect($pendingAgain->json('verifications'))->contains('payment_id', $payment2->payment_id));
    }

    public function test_checkout_screenshot_upload_payment_accounts_and_pickup_time_slot_persistence()
    {
        // 1. Public business-info exposes CBE & Telebirr payment accounts
        $bizRes = $this->getJson('/api/business-info');
        $bizRes->assertStatus(200);
        $this->assertNotEmpty($bizRes->json('cbe_account_number'));
        $this->assertNotEmpty($bizRes->json('telebirr_number'));

        // 2. Upload screenshot with field name 'screenshot' (as CheckoutView sends)
        $fakeReceipt = UploadedFile::fake()->image('cbe_receipt.png', 400, 600);
        $uploadRes = $this->post('/api/payments/upload-screenshot', [
            'screenshot' => $fakeReceipt,
        ], ['Accept' => 'application/json']);

        $uploadRes->assertStatus(201);
        $uploadedPreviewUrl = $uploadRes->json('url');
        $uploadedPath = $uploadRes->json('path');
        $this->assertStringStartsWith('payment_screenshots/', $uploadedPath);
        $this->assertStringStartsWith('/api/payments/receipt-preview?', $uploadedPreviewUrl);
        $savedPath = storage_path('app/private/' . $uploadedPath);
        $this->assertFileExists($savedPath);

        // Preview URL works with valid signature, fails without signature
        $this->get($uploadedPreviewUrl)->assertStatus(200);
        $this->get('/api/payments/receipt-preview?path=' . urlencode($uploadedPath))->assertStatus(403);

        $reuploadedPath = null;
        try {
            // 3. Ensure inventory exists for branch1 product1
            BranchInventory::updateOrCreate(
                ['branch_id' => $this->branch1->branch_id, 'product_id' => $this->product1->product_id],
                ['quantity_on_hand' => 20, 'reserved_quantity' => 0, 'reorder_level' => 5]
            );

            // 4. Place Pickup order with preferred_time_slot & order_notes
            $orderRes = $this->actingAs($this->customer, 'sanctum')->postJson('/api/orders', [
                'branch_id' => $this->branch1->branch_id,
                'customer_name' => 'Hanna Tadesse',
                'customer_phone' => '+251911554433',
                'fulfillment_method' => 'Pickup',
                'preferred_time_slot' => 'Afternoon (2:00–5:00 PM)',
                'order_notes' => 'Write Happy Birthday on the box please',
                'payment_method' => 'cbe_birr',
                'payment_screenshot' => $uploadedPath,
                'items' => [
                    ['product_id' => $this->product1->product_id, 'quantity' => 1],
                ],
            ]);

            $orderRes->assertStatus(201);
            $this->assertEquals('Afternoon (2:00–5:00 PM)', $orderRes->json('preferred_time_slot'));
            $this->assertEquals('Write Happy Birthday on the box please', $orderRes->json('order_notes'));
            $this->assertEquals('CBE Birr', $orderRes->json('payment.payment_method'));
            $this->assertEquals($uploadedPath, $orderRes->json('payment.payment_screenshot'));

            $paymentId = $orderRes->json('payment.payment_id');
            $signedReceiptUrl = $orderRes->json('payment.receipt_url');
            $this->assertStringStartsWith("/api/payments/{$paymentId}/receipt?", $signedReceiptUrl);
            $this->get($signedReceiptUrl)->assertStatus(200);
            $this->get("/api/payments/{$paymentId}/receipt")->assertStatus(403);

            // 5. Also verify multipart file reupload-proof works (matching OrderStatusView)
            $orderNumber = $orderRes->json('order_number');
            $fakeReupload = UploadedFile::fake()->image('clear_receipt.jpg', 400, 600);
            $reuploadRes = $this->post("/api/orders/{$orderNumber}/reupload-proof", [
                'payment_screenshot' => $fakeReupload,
            ], ['Accept' => 'application/json']);

            $reuploadRes->assertStatus(200);
            $reuploadedPath = $reuploadRes->json('payment.payment_screenshot');
            $this->assertStringStartsWith('payment_screenshots/', $reuploadedPath);
            $this->assertFileExists(storage_path('app/private/' . $reuploadedPath));
            // Previous private receipt should have been replaced cleanly
            $this->assertFileDoesNotExist($savedPath);
        } finally {
            if (file_exists($savedPath)) {
                @unlink($savedPath);
            }
            if ($reuploadedPath) {
                $reupPath = storage_path('app/private/' . $reuploadedPath);
                if (file_exists($reupPath)) {
                    @unlink($reupPath);
                }
            }
        }
    }
}
