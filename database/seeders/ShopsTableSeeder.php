<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryFilterOption;
use App\Models\Shop;
use App\Models\ShopGallery;
use App\Models\ShopProduct;
use App\Models\ShopPromotion;
use App\Models\ShopReview;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopsTableSeeder extends Seeder
{
    private const MIN_SHOPS = 50;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leafCategories = Category::whereNotNull('parent_id')->pluck('id')->toArray();

        if (empty($leafCategories)) {
            return;
        }

        $businessHours = ['9:00-18:00', '10:00-22:00', '24 hours', 'Mon–Fri 9am–6pm', 'Sat–Sun 10am–8pm'];
        $priceRanges = ['RM 10 - RM 50', 'RM 20 - RM 100', 'RM 50 - RM 200', 'RM 12.00 - RM 150.00', null];

        for ($i = 0; $i < self::MIN_SHOPS; $i++) {
            $label = fake()->company();
            $shop = Shop::create([
                'category_id' => fake()->randomElement($leafCategories),
                'label' => $label,
                'slug' => Str::slug($label) . '-' . (Str::random(6)),
                'address' => fake()->address(),
                'description' => fake()->optional(0.7)->paragraph(),
                'phone' => fake()->optional(0.8)->phoneNumber(),
                'business_hours' => fake()->randomElement($businessHours),
                'google_map_url' => 'https://www.google.com/maps?q=22.3193,' . (114 + fake()->randomFloat(2, -0.5, 0.5)),
                'rating_avg' => round(fake()->randomFloat(2, 2.5, 5), 2),
                'price_range_display' => fake()->randomElement($priceRanges),
                'is_active' => fake()->boolean(90),
                'is_recommended' => fake()->boolean(25),
                'content_details' => fake()->optional(0.4)->paragraphs(2, true),
                'content_important_info' => fake()->optional(0.3)->paragraph(),
                'content_activities' => fake()->optional(0.3)->paragraph(),
            ]);

            // Attach 2–5 filter options (amenities) for this shop
            $optionIds = CategoryFilterOption::inRandomOrder()->limit(rand(2, 5))->pluck('id');
            foreach ($optionIds as $optionId) {
                $shop->filterOptions()->attach($optionId, ['is_active' => true]);
            }

            // Optional: attach 0–2 sub-categories (other leaf categories)
            $subCatIds = Category::whereNotNull('parent_id')
                ->where('id', '!=', $shop->category_id)
                ->inRandomOrder()
                ->limit(rand(0, 2))
                ->pluck('id');
            foreach ($subCatIds as $catId) {
                $shop->categories()->attach($catId);
            }

            // 1–4 gallery images with sort_order
            $sortOrder = 0;
            foreach (range(1, rand(1, 4)) as $_) {
                ShopGallery::create([
                    'shop_id' => $shop->id,
                    'image_url' => 'https://picsum.photos/800/600?random=' . $shop->id . '-' . rand(1, 999),
                    'sort_order' => $sortOrder++,
                ]);
            }

            // 0–3 products / ticket types
            $productNames = ['Standard Ticket', 'VIP Pass', 'Family Package', 'Day Pass', 'Combo Deal', 'Early Bird'];
            foreach (range(0, rand(0, 2)) as $pIndex) {
                $original = fake()->randomFloat(2, 20, 300);
                $promo = fake()->optional(0.6)->randomFloat(2, $original * 0.7, $original - 1) ?? $original;
                ShopProduct::create([
                    'shop_id' => $shop->id,
                    'name' => $productNames[$pIndex] ?? fake()->words(2, true),
                    'original_price' => $original,
                    'promo_price' => $promo,
                    'stock' => fake()->optional(0.5)->numberBetween(0, 500),
                    'sort_order' => $pIndex,
                ]);
            }

            // 0–2 promotions
            foreach (range(1, rand(0, 2)) as $_) {
                ShopPromotion::create([
                    'shop_id' => $shop->id,
                    'title' => fake()->randomElement(['PayMe Discount', 'Happy Hour', 'Lunch Special']),
                    'banner_url' => null,
                    'expiry_date' => now()->addDays(rand(7, 90)),
                ]);
            }

            // 0–4 reviews
            foreach (range(1, rand(0, 4)) as $_) {
                ShopReview::create([
                    'shop_id' => $shop->id,
                    'rating' => rand(1, 5),
                    'comment' => fake()->optional(0.7)->sentence(),
                ]);
            }
        }
    }
}
