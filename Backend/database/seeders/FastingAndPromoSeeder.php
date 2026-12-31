<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\BranchInventory;
use App\Models\Promotion;

class FastingAndPromoSeeder extends Seeder
{
    public function run(): void
    {
        $cakesCategoryId = Category::where('slug', 'cakes')->value('category_id') ?? Category::value('category_id') ?? 1;

        // 1. Mark existing vegan/bread products as Ye'Tsom (Fasting)
        Product::whereIn('product_name', ['Fresh Bread', 'Whole Wheat Bread', 'Rustic Rye Sourdough Loaf'])
            ->update(['is_fasting' => true]);

        // 2. Add signature Ethiopian Fasting Cakes using HD local mockup images
        $fastingCake1 = Product::updateOrCreate(
            ['product_name' => "Ye'Tsom Dark Chocolate Cake (የጾም ቸኮሌት)"],
            [
                'category_id' => $cakesCategoryId,
                'description' => '100% plant-based Ethiopian fasting chocolate cake. Rich Dutch cocoa sponge layered with dairy-free dark chocolate ganache, zero eggs or dairy.',
                'base_price' => 820.00,
                'shelf_life_hours' => 48,
                'is_fasting' => true,
                'status' => 'Active',
            ]
        );

        ProductImage::updateOrCreate(
            ['product_id' => $fastingCake1->product_id, 'sort_order' => 0],
            ['image_url' => '/mockup/shop_chocolate_cake.jpg']
        );

        $fastingCake2 = Product::updateOrCreate(
            ['product_name' => "Ye'Tsom Cinnamon Apple Loaf (የጾም አፕል)"],
            [
                'category_id' => $cakesCategoryId,
                'description' => 'Tender spiced apple loaf made with crisp apples, warm cinnamon, and virgin sunflower oil. Perfectly balanced, 100% dairy and egg free.',
                'base_price' => 480.00,
                'shelf_life_hours' => 48,
                'is_fasting' => true,
                'status' => 'Active',
            ]
        );

        ProductImage::updateOrCreate(
            ['product_id' => $fastingCake2->product_id, 'sort_order' => 0],
            ['image_url' => '/mockup/shop_fresh_bread.jpg']
        );

        // 3. Ensure healthy branch inventory across actual existing active branches
        $branchIds = Branch::where('status', 'Active')->pluck('branch_id')->toArray();
        if (empty($branchIds)) {
            $branchIds = Branch::pluck('branch_id')->toArray();
        }

        $fastingProductIds = Product::where('is_fasting', true)->pluck('product_id')->toArray();
        $hasInventoryStatus = Schema::hasColumn('branch_inventory', 'status');

        foreach ($fastingProductIds as $pid) {
            foreach ($branchIds as $bid) {
                $attrs = [
                    'quantity_on_hand' => 30,
                    'reserved_quantity' => 0,
                    'reorder_level' => 5,
                ];
                if ($hasInventoryStatus) {
                    $attrs['status'] = 'Healthy';
                }
                BranchInventory::updateOrCreate(
                    ['branch_id' => $bid, 'product_id' => $pid],
                    $attrs
                );
            }
        }

        // 4. Seed dynamic Promotions idempotently
        Promotion::updateOrCreate(
            ['promotion_name' => 'KENEAN10'],
            [
                'discount_type' => 'percentage',
                'discount_value' => 10.00,
                'start_date' => now()->subDays(30),
                'end_date' => now()->addYear(),
                'status' => 'Active',
            ]
        );

        Promotion::updateOrCreate(
            ['promotion_name' => 'WELCOME50'],
            [
                'discount_type' => 'fixed',
                'discount_value' => 50.00,
                'start_date' => now()->subDays(30),
                'end_date' => now()->addYear(),
                'status' => 'Active',
            ]
        );

        Promotion::updateOrCreate(
            ['promotion_name' => 'YETSOM15'],
            [
                'discount_type' => 'percentage',
                'discount_value' => 15.00,
                'start_date' => now()->subDays(30),
                'end_date' => now()->addYear(),
                'status' => 'Active',
            ]
        );
    }
}
