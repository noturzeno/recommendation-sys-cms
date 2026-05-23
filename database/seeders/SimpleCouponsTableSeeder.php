<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SimpleCoupon;
use Illuminate\Database\Seeder;

class SimpleCouponsTableSeeder extends Seeder
{
    public function run(): void
    {
        $rootCategoryIds = Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->pluck('id')
            ->all();

        for ($i = 1; $i <= 50; $i++) {
            $title = fake()->sentence(4);
            $slug = 'simple-coupon-'.$i.'-'.fake()->unique()->numerify('###');

            $coupon = SimpleCoupon::query()->create([
                'title' => $title,
                'short_description' => fake()->sentence(12),
                'slug' => $slug,
                'thumbnail_image' => fake()->boolean(75)
                    ? '/storage/photos/shares/'.fake()->lexify('coupon-????').'.jpg'
                    : null,
                'content_html' => $this->sampleContentHtml($title),
                'expires_at' => fake()->boolean(80) ? now()->addDays(fake()->numberBetween(3, 120)) : null,
                'status' => fake()->boolean(70) ? SimpleCoupon::STATUS_PUBLISHED : SimpleCoupon::STATUS_DRAFT,
            ]);

            if ($rootCategoryIds !== []) {
                $count = fake()->numberBetween(0, min(3, count($rootCategoryIds)));
                if ($count > 0) {
                    /** @var array<int, int> $selected */
                    $selected = fake()->randomElements($rootCategoryIds, $count);
                    $coupon->categories()->sync($selected);
                }
            }
        }
    }

    private function sampleContentHtml(string $title): string
    {
        $lineA = fake()->sentence(10);
        $lineB = fake()->sentence(12);
        $lineC = fake()->sentence(8);

        return '<h3>'.e($title).'</h3>'
            .'<p>'.e($lineA).'</p>'
            .'<ul>'
            .'<li>'.e($lineB).'</li>'
            .'<li>'.e($lineC).'</li>'
            .'</ul>';
    }
}
