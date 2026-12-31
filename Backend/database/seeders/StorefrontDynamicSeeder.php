<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\Promotion;
use App\Models\PromotionProduct;
use App\Models\BranchInventory;
use App\Models\User;
use App\Models\Banner;
use App\Models\AppSetting;
use Carbon\Carbon;

class StorefrontDynamicSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Standardize Categories
        $categoriesData = [
            ['id' => 1, 'name' => 'Cakes', 'slug' => 'cakes', 'desc' => 'Handcrafted artisan celebration cakes'],
            ['id' => 2, 'name' => 'Bread', 'slug' => 'bread', 'desc' => 'Wholesome artisan loaves & sourdough'],
            ['id' => 3, 'name' => 'Pastries', 'slug' => 'pastries', 'desc' => 'Flaky French butter croissants & pastries'],
            ['id' => 4, 'name' => 'Cupcakes', 'slug' => 'cupcakes', 'desc' => 'Signature frosted cupcakes'],
            ['id' => 5, 'name' => 'Cookies', 'slug' => 'cookies', 'desc' => 'Fresh baked cookies & snacks'],
        ];

        $categoryIds = [];
        foreach ($categoriesData as $c) {
            $cat = Category::updateOrCreate(
                ['slug' => $c['slug']],
                [
                    'category_name' => $c['name'],
                    'description' => $c['desc'],
                ]
            );
            $categoryIds[$c['name']] = $cat->category_id;
        }

        // 2. Ensure Core Products Exist Safely on Fresh or Existing Databases
        $productsSpec = [
            'Chocolate Cake' => [
                'category' => 'Cakes',
                'description' => 'Rich layered chocolate fudge cake finished with glossy dark chocolate ganache drip and fresh berries.',
                'base_price' => 850.00,
                'shelf_life_hours' => 48,
                'is_fasting' => false,
                'images' => ['/mockup/shop_chocolate_cake.jpg', '/mockup/product_chocolate_cake.jpg'],
            ],
            'Fresh Bread' => [
                'category' => 'Bread',
                'description' => 'Golden crusty artisan loaf baked fresh every morning with slow fermentation.',
                'base_price' => 400.00,
                'shelf_life_hours' => 24,
                'is_fasting' => true,
                'images' => ['/mockup/shop_fresh_bread.jpg', '/mockup/product_fresh_bread.jpg'],
            ],
            'Vanilla Cake' => [
                'category' => 'Cakes',
                'description' => 'Classic Madagascar vanilla bean sponge with silky Swiss meringue buttercream and strawberries.',
                'base_price' => 750.00,
                'shelf_life_hours' => 48,
                'is_fasting' => false,
                'images' => ['/mockup/shop_vanilla_cake.jpg', '/mockup/product_vanilla_cake.jpg'],
            ],
            'Croissant' => [
                'category' => 'Pastries',
                'description' => 'Flaky laminated golden-brown French butter croissants baked hourly.',
                'base_price' => 250.00,
                'shelf_life_hours' => 24,
                'is_fasting' => false,
                'images' => ['/mockup/shop_croissant.jpg', '/mockup/product_croissant.jpg'],
            ],
            'Whole Wheat Bread' => [
                'category' => 'Bread',
                'description' => 'Wholesome stone-ground whole wheat bread with hearty texture and soft crumb.',
                'base_price' => 55.00,
                'shelf_life_hours' => 24,
                'is_fasting' => true,
                'images' => ['/mockup/product_fresh_bread.jpg'],
            ],
            'Blueberry Muffin Box' => [
                'category' => 'Pastries',
                'description' => 'Assorted freshly baked pastry box with golden berry danishes and tender muffins.',
                'base_price' => 320.00,
                'shelf_life_hours' => 36,
                'is_fasting' => false,
                'images' => ['/mockup/shop_pastries.jpg'],
            ],
            'Rustic Rye Sourdough Loaf' => [
                'category' => 'Bread',
                'description' => 'Hand-shaped crusty sourdough boule with airy open crumb and balanced tang.',
                'base_price' => 250.00,
                'shelf_life_hours' => 36,
                'is_fasting' => true,
                'images' => ['/mockup/shop_fresh_bread.jpg'],
            ],
            'Cupcakes' => [
                'category' => 'Cupcakes',
                'description' => 'Signature assortment of dark chocolate and rose-berry buttercream frosted cupcakes.',
                'base_price' => 250.00,
                'shelf_life_hours' => 48,
                'is_fasting' => false,
                'images' => ['/mockup/shop_cupcakes.jpg', '/mockup/product_cupcakes.jpg'],
            ],
            'Strawberry Cake' => [
                'category' => 'Cakes',
                'description' => 'Light sponge cake infused with fresh wild strawberry compote and whipped cream.',
                'base_price' => 850.00,
                'shelf_life_hours' => 48,
                'is_fasting' => false,
                'images' => ['/mockup/shop_strawberry_cake.jpg'],
            ],
            'Cookies' => [
                'category' => 'Cookies',
                'description' => 'Batch-baked chocolate chunk and butter hazelnut cookies finished with flaky sea salt.',
                'base_price' => 300.00,
                'shelf_life_hours' => 72,
                'is_fasting' => false,
                'images' => ['/mockup/shop_cookies.jpg'],
            ],
            'Pastries' => [
                'category' => 'Pastries',
                'description' => 'Assorted flaky fruit danishes, chocolate éclairs, pain au chocolat, and pistachio tartlets.',
                'base_price' => 350.00,
                'shelf_life_hours' => 24,
                'is_fasting' => false,
                'images' => ['/mockup/shop_pastries.jpg'],
            ],
        ];

        $products = [];
        foreach ($productsSpec as $name => $spec) {
            $products[$name] = Product::updateOrCreate(
                ['product_name' => $name],
                [
                    'category_id' => $categoryIds[$spec['category']] ?? 1,
                    'description' => $spec['description'],
                    'base_price' => $spec['base_price'],
                    'shelf_life_hours' => $spec['shelf_life_hours'],
                    'is_fasting' => $spec['is_fasting'],
                    'status' => 'Active',
                ]
            );
        }

        // 3. Ensure stock for all active products across all active branches
        $allProducts = Product::where('status', 'Active')->get();
        $branches = Branch::where('status', 'Active')->pluck('branch_id')->toArray();
        if (empty($branches)) {
            $branches = Branch::pluck('branch_id')->toArray();
        }

        $hasInventoryStatus = Schema::hasColumn('branch_inventory', 'status');
        foreach ($allProducts as $p) {
            foreach ($branches as $bid) {
                $attrs = [
                    'quantity_on_hand' => 45,
                    'reserved_quantity' => 0,
                    'reorder_level' => 8,
                ];
                if ($hasInventoryStatus) {
                    $attrs['status'] = 'Healthy';
                }
                BranchInventory::updateOrCreate(
                    ['branch_id' => $bid, 'product_id' => $p->product_id],
                    $attrs
                );
            }
        }

        // 4. Refresh product images safely without disabling foreign key checks
        foreach ($productsSpec as $name => $spec) {
            $product = $products[$name];
            foreach ($spec['images'] as $sort => $url) {
                ProductImage::updateOrCreate(
                    ['product_id' => $product->product_id, 'sort_order' => $sort],
                    ['image_url' => $url]
                );
            }
        }

        // 5. Seed Real Reviews using actual existing product & user IDs
        $defaultUser = User::first();
        if ($defaultUser) {
            $userId = $defaultUser->user_id;
            $reviewsSeed = [
                ['product' => 'Chocolate Cake', 'rating' => 5, 'comment' => 'The chocolate cake was amazing! Fresh, beautiful and delicious. Highly recommended!'],
                ['product' => 'Fresh Bread', 'rating' => 5, 'comment' => 'Great service and tasty bread. Will order again soon!'],
                ['product' => 'Vanilla Cake', 'rating' => 5, 'comment' => 'The vanilla bean frosting is subtle and creamy. A celebration favorite.'],
                ['product' => 'Croissant', 'rating' => 5, 'comment' => 'Flaky, buttery layers, fresh out of the morning oven. Best croissants in town.'],
                ['product' => 'Cupcakes', 'rating' => 5, 'comment' => 'Kenean cupcakes are the absolute hit at our office parties. Truly top tier in Dessie!'],
                ['product' => 'Rustic Rye Sourdough Loaf', 'rating' => 5, 'comment' => 'The sourdough bread has that artisan golden crust. My daily morning ritual in Piazza.'],
                ['product' => 'Strawberry Cake', 'rating' => 5, 'comment' => 'Delivered warm to Hotte in under 35 minutes! Kenean is our family’s go-to bakery.'],
                ['product' => 'Cookies', 'rating' => 5, 'comment' => 'Delicious chocolate chunks and crispy edges!'],
            ];

            foreach ($reviewsSeed as $rev) {
                $targetProduct = $products[$rev['product']] ?? null;
                if (!$targetProduct) {
                    continue;
                }
                Review::updateOrCreate(
                    ['user_id' => $userId, 'product_id' => $targetProduct->product_id],
                    ['rating' => $rev['rating'], 'comment' => $rev['comment']]
                );
            }
        }

        // 6. Seed Active Promotions idempotently
        $promo = Promotion::updateOrCreate(
            ['promotion_name' => 'SPECIAL15'],
            [
                'discount_type' => 'percentage',
                'discount_value' => 15.00,
                'start_date' => Carbon::today()->subDays(5),
                'end_date' => Carbon::today()->addMonths(6),
                'status' => 'Active',
            ]
        );

        foreach (['Chocolate Cake', 'Vanilla Cake'] as $promoProductName) {
            if (isset($products[$promoProductName])) {
                PromotionProduct::firstOrCreate([
                    'promotion_id' => $promo->promotion_id,
                    'product_id' => $products[$promoProductName]->product_id,
                ]);
            }
        }

        // 7. Seed Dynamic Banners idempotently
        $banners = [
            [
                'sort_order' => 1,
                'title_en' => 'Handcrafted with Love, Baked Fresh Every Dawn',
                'title_am' => 'በፍቅር የተዘጋጀ፣ በየማለዳው ትኩስ የሚጋገር',
                'subtitle_en' => 'Artisanal Celebration Cakes & Gourmet Pastries',
                'subtitle_am' => 'የክብረ በዓል ኬኮች እና ጣፋጭ ፔስትሪዎች',
                'description_en' => 'Order bespoke designer cakes, crispy French croissants, and artisanal breads delivered straight to your door across Dessie.',
                'description_am' => 'የልደት እና ሰርግ ኬኮች፣ የፈረንሳይ ክሩአሳን እና የተፈጥሮ ዳቦዎችን በሁሉም የደሴ አካባቢዎች ባሉበት እናደርሳለን።',
                'image_url' => '/mockup/hero_banner_hq.jpg',
                'link_url' => '/shop',
                'button_text_en' => 'Order Online',
                'button_text_am' => 'አሁን ይዘዙ',
                'badge_en' => "Dessie's Most Loved Bakery",
                'badge_am' => 'የደሴ ተመራጭ ዳቦ ቤት',
                'is_active' => true,
            ],
            [
                'sort_order' => 2,
                'title_en' => 'Custom Celebration & Wedding Cakes',
                'title_am' => 'ልዩ የሰርግ እና የልደት ኬክ ማዘዣ',
                'subtitle_en' => 'Bring Your Dream Design to Life',
                'subtitle_am' => 'የሚያልሙትን ዲዛይን እውን ያድርጉ',
                'description_en' => 'Choose your flavors, upload reference photos, and get an instant custom quote prepared by our master decorators.',
                'description_am' => 'የሚፈልጉትን ጣዕም ይምረጡ፣ ፎቶዎችን ይላኩ እና ፈጣን ዋጋ ከዋና ኬክ አዘጋጆቻችን ያግኙ።',
                'image_url' => '/mockup/hero_banner_full.jpg',
                'link_url' => '/custom-cake',
                'button_text_en' => 'Design Your Cake',
                'button_text_am' => 'ኬክዎን ይንደፉ',
                'badge_en' => 'Bespoke Studio',
                'badge_am' => 'ልዩ የኬክ ዲዛይን',
                'is_active' => true,
            ],
            [
                'sort_order' => 3,
                'title_en' => 'Golden Crust Artisan Breads & Pastries',
                'title_am' => 'ትኩስ የጠዋት ዳቦ እና ክሩአሳን',
                'subtitle_en' => 'Slow-Fermented Sourdough & Buttery Croissants',
                'subtitle_am' => 'በተፈጥሮ እርሾ የተዘጋጀ ዳቦ እና ቅቤ ክሩአሳን',
                'description_en' => 'Start your mornings with fresh golden sourdough, flaky fruit danishes, and rich dark roast coffee.',
                'description_am' => 'ማለዳዎን በወርቃማ የተፈጥሮ ዳቦ እና በጣፋጭ ክሩአሳን ከትኩስ ቡና ጋር ይጀምሩ።',
                'image_url' => '/mockup/hero_right_hires.jpg',
                'link_url' => '/shop?category=pastries',
                'button_text_en' => 'Explore Pastries',
                'button_text_am' => 'ፔስትሪዎችን ይመልከቱ',
                'badge_en' => 'Baked Hourly',
                'badge_am' => 'በየሰዓቱ ትኩስ',
                'is_active' => true,
            ],
        ];

        foreach ($banners as $b) {
            Banner::updateOrCreate(['sort_order' => $b['sort_order']], $b);
        }

        // 8. Seed Real Business Info & App Settings
        $settings = [
            ['key' => 'site_name', 'value' => 'Kenean Cake & Bread', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Artisanal Cake & Fresh Daily Bread', 'group' => 'general'],
            ['key' => 'site_description_en', 'value' => 'Premium bakery and cafe crafted with artisanal passion and Ethiopian flavors in Dessie.', 'group' => 'general'],
            ['key' => 'site_description_am', 'value' => 'በደሴ ከፍተኛ ጥራት ያለው የኬክና የዳቦ መጋገሪያ ካፌ።', 'group' => 'general'],
            ['key' => 'business_phone', 'value' => '+251 91 122 3344', 'group' => 'contact'],
            ['key' => 'business_email', 'value' => 'info@keneanbakery.com', 'group' => 'contact'],
            ['key' => 'business_address_en', 'value' => 'Piazza Commercial Center, Dessie, Amhara, Ethiopia', 'group' => 'contact'],
            ['key' => 'business_address_am', 'value' => 'ፒያሳ ንግድ ማዕከል፣ ደሴ፣ አማራ፣ ኢትዮጵያ', 'group' => 'contact'],
            ['key' => 'business_hours_en', 'value' => 'Mon – Sun: 7:00 AM – 9:00 PM', 'group' => 'contact'],
            ['key' => 'business_hours_am', 'value' => 'ከሰኞ – እሑድ፡ ከጠዋቱ 1:00 – ማታ 3:00', 'group' => 'contact'],
            ['key' => 'business_lat', 'value' => '11.1198', 'group' => 'contact'],
            ['key' => 'business_lng', 'value' => '39.6342', 'group' => 'contact'],
            ['key' => 'about_title_en', 'value' => 'Artisan Baking Perfected in Dessie', 'group' => 'about'],
            ['key' => 'about_title_am', 'value' => 'በደሴ የተፈጠረ የዳቦና ኬክ ጥበብ', 'group' => 'about'],
            ['key' => 'about_chef_title_en', 'value' => '— Kenean Master Pastry Chef', 'group' => 'about'],
            ['key' => 'about_chef_title_am', 'value' => '— የከነአን ዋና ኬክ ሼፍ', 'group' => 'about'],
            ['key' => 'about_story_en', 'value' => 'At Kenean Cake & Bread, we believe every celebration starts with the aroma of freshly baked butter, warm vanilla, and handcrafted pastries. Founded in Dessie, Ethiopia, our master bakers combine timeless artisanal techniques with rich local flavors to create unforgettable cakes and oven-fresh daily bread.', 'group' => 'about'],
            ['key' => 'about_story_am', 'value' => 'በከነአን ኬክ እና ዳቦ እያንዳንዱ በዓል የሚጀምረው አዲስ በተጋገረ ቅቤ፣ ሞቅ ባለ ቫኒላ እና በእጅ በተዘጋጁ ኬኮች መዓዛ ነው። በደሴ ከተማ የተመሰረተው ዳቦ መጋገሪያችን ዘመናዊ የእጅ ጥበብን ከሀገር በቀል ጣዕሞች ጋር በማዋሃድ የማይረሱ ኬኮችንና ትኩስ ዳቦዎችን ያቀርባል።', 'group' => 'about'],
            ['key' => 'stat_experience_years', 'value' => '12+', 'group' => 'about'],
            ['key' => 'stat_happy_customers', 'value' => '50k+', 'group' => 'about'],
            ['key' => 'stat_daily_fresh', 'value' => '100%', 'group' => 'about'],
            ['key' => 'stat_master_chefs', 'value' => '15+', 'group' => 'about'],
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/keneanbakery', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/keneanbakery', 'group' => 'social'],
            ['key' => 'social_telegram', 'value' => 'https://t.me/keneanbakery', 'group' => 'social'],
            ['key' => 'social_tiktok', 'value' => 'https://tiktok.com/@keneanbakery', 'group' => 'social'],
        ];

        foreach ($settings as $s) {
            AppSetting::updateOrCreate(['key' => $s['key']], ['value' => $s['value'], 'group' => $s['group']]);
        }
    }
}
