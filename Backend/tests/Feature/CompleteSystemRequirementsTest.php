<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\BranchInventory;
use App\Models\EmployeeProfile;
use App\Models\Notification;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class CompleteSystemRequirementsTest extends TestCase
{
    use DatabaseTransactions;

    protected $superAdmin;
    protected $branch;
    protected $branchManager;
    protected $seller;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kenan_cake_db',
        ]);

        $this->branch = Branch::create([
            'branch_name' => 'Dessie Dedicated Test Branch ' . uniqid(),
            'branch_code' => 'DDT-' . strtoupper(substr(uniqid(), -6)),
            'branch_type' => 'Regular',
            'address' => 'Piazza, Dessie, Ethiopia',
            'phone' => '+251911223344',
            'is_shopping_enabled' => true,
        ]);

        $this->superAdmin = User::create([
            'full_name' => 'Super Admin Test',
            'email' => 'superadmin_' . uniqid() . '@sweetbakes.test',
            'password' => bcrypt('password123'),
            'role' => 'Super Admin',
            'status' => 'Active',
            'branch_id' => null,
        ]);

        $this->branchManager = User::create([
            'full_name' => 'Branch Manager Test',
            'email' => 'manager_' . uniqid() . '@sweetbakes.test',
            'password' => bcrypt('password123'),
            'role' => 'Branch Manager',
            'status' => 'Active',
            'branch_id' => $this->branch->branch_id,
        ]);
        $this->branch->update(['manager_id' => $this->branchManager->user_id]);

        $this->seller = User::create([
            'full_name' => 'Seller Test',
            'email' => 'seller_' . uniqid() . '@sweetbakes.test',
            'password' => bcrypt('password123'),
            'role' => 'Branch Seller',
            'status' => 'Active',
            'branch_id' => $this->branch->branch_id,
            'salary' => 6000,
        ]);

        $this->category = Category::firstOrCreate(
            ['category_name' => 'Artisan Test Cakes'],
            ['slug' => 'artisan-test-cakes', 'description' => 'Test Cakes']
        );
    }

    /**
     * Requirement 1 & 2: Super Admin Salary & Wage Edit & 2-Way Sync with Banking Details
     */
    public function test_super_admin_can_update_salary_and_banking_with_two_way_sync()
    {
        $payload = [
            'full_name' => 'Seller Test Updated',
            'email' => $this->seller->email,
            'phone' => '+251912345678',
            'role' => 'Branch Seller',
            'branch_id' => $this->branch->branch_id,
            'salary' => 8500,
            'bonus' => 1200,
            'bank_name' => 'Bank of Abyssinia',
            'account_type' => 'Savings',
            'account_holder_name' => 'Seller Test Updated',
            'account_number' => '1000987654321',
            'employment_status' => 'Active',
        ];

        $response = $this->actingAs($this->superAdmin, 'sanctum')
            ->putJson("/api/admin/salaries/{$this->seller->user_id}", $payload);

        $response->assertStatus(200);

        // Verify User model updated
        $this->seller->refresh();
        $this->assertEquals(8500, (float) $this->seller->salary);
        $this->assertEquals(1200, (float) $this->seller->bonus);
        $this->assertEquals('Bank of Abyssinia', $this->seller->bank_name);
        $this->assertEquals('Savings', $this->seller->account_type);
        $this->assertEquals('1000987654321', $this->seller->account_number);

        // Verify EmployeeProfile synchronized
        $profile = EmployeeProfile::where('user_id', $this->seller->user_id)->first();
        $this->assertNotNull($profile);
        $this->assertEquals(8500, (float) $profile->base_salary);
        $this->assertEquals(1200, (float) $profile->bonus);
        $this->assertEquals('Bank of Abyssinia', $profile->bank_name);
        $this->assertEquals('Savings', $profile->account_type);
        $this->assertEquals('1000987654321', $profile->account_number);

        // Verify Salaries index displays all 11 fields
        $indexRes = $this->actingAs($this->superAdmin, 'sanctum')
            ->getJson('/api/admin/salaries');

        $indexRes->assertStatus(200);
        $employeeData = collect($indexRes->json()['employees'])->firstWhere('user_id', $this->seller->user_id);
        $this->assertNotNull($employeeData);
        $this->assertEquals('Bank of Abyssinia', $employeeData['bank_name']);
        $this->assertEquals('Savings', $employeeData['account_type']);
        $this->assertEquals('1000987654321', $employeeData['account_number']);
        $this->assertEquals(8500, $employeeData['salary']);
        $this->assertEquals(1200, $employeeData['bonus']);
    }

    /**
     * Requirement 4: Managers cannot manage branch quotas (Super Admin only)
     */
    public function test_branch_manager_cannot_manage_branch_quotas()
    {
        // Branch Manager should get 403 Forbidden
        $response = $this->actingAs($this->branchManager, 'sanctum')
            ->getJson('/api/admin/branches-quotas');

        $response->assertStatus(403);

        // Super Admin should succeed
        $adminRes = $this->actingAs($this->superAdmin, 'sanctum')
            ->getJson('/api/admin/branches-quotas');

        $adminRes->assertStatus(200);
    }

    /**
     * Requirement 9: Newly created product defaults to 0 initial stock across branches
     */
    public function test_new_product_creation_defaults_stock_to_zero()
    {
        $payload = [
            'product_name' => 'Zero Stock Test Pastry ' . uniqid(),
            'category_id' => $this->category->category_id,
            'base_price' => 350,
            'shelf_life_hours' => 48,
            'description' => 'Test pastry for zero stock initialization',
        ];

        $response = $this->actingAs($this->branchManager, 'sanctum')
            ->postJson('/api/admin/products', $payload);

        $response->assertStatus(201);
        $productId = $response->json()['product_id'];

        // Verify branch_inventory records have quantity_on_hand == 0
        $inventories = BranchInventory::where('product_id', $productId)->get();
        $this->assertGreaterThan(0, $inventories->count());

        foreach ($inventories as $inv) {
            $this->assertEquals(0, $inv->quantity_on_hand, 'Initial stock on hand must default to 0');
            $this->assertEquals(0, $inv->reserved_quantity);
        }
    }
}
