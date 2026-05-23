<?php

namespace Database\Seeders;

use App\Models\CouponListingFaqSection;
use Illuminate\Database\Seeder;

class CouponListingFaqSectionsSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'question' => '優惠券是什麼？',
                'answer_html' => '<ol><li>點選優惠券分類</li><li>按「領取優惠券」</li><li>到店出示券碼</li><li>依店家規則使用</li></ol>',
                'layout_mode' => CouponListingFaqSection::LAYOUT_EXPANDED_SINGLE,
                'images' => ['/storage/photos/shares/faq-coupon-01.jpg'],
                'cta_label' => '立即搶券',
                'cta_url' => '/coupons',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => '優惠券可以重複使用嗎？',
                'answer_html' => '<p>大部分優惠券僅限使用一次，實際可使用次數請以優惠券說明與店家公告為準。</p>',
                'layout_mode' => CouponListingFaqSection::LAYOUT_EXPANDED_SINGLE,
                'images' => ['/storage/photos/shares/faq-coupon-02.jpg'],
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => '優惠券過期後還能用嗎？',
                'answer_html' => '<p>不能。過期後系統會自動失效，建議在到期前先到「我的優惠券」確認使用期限。</p>',
                'layout_mode' => CouponListingFaqSection::LAYOUT_EXPANDED_SINGLE,
                'images' => ['/storage/photos/shares/faq-coupon-03.jpg'],
                'cta_label' => '查看我的優惠券',
                'cta_url' => '/account/coupons',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => '如何查看可用門市？',
                'answer_html' => '<p>在每張優惠券詳情頁都會標示適用門市與限制條件，請先確認再前往使用。</p>',
                'layout_mode' => CouponListingFaqSection::LAYOUT_EXPANDED_CAROUSEL,
                'images' => [
                    '/storage/photos/shares/faq-store-01.jpg',
                    '/storage/photos/shares/faq-store-02.jpg',
                    '/storage/photos/shares/faq-store-03.jpg',
                ],
                'cta_label' => '查看門市',
                'cta_url' => '/shops',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'question' => '一張優惠券可以和其他活動併用嗎？',
                'answer_html' => '<p>通常不可併用。若可與其他活動同時使用，會在該優惠券條款中明確標示。</p>',
                'layout_mode' => CouponListingFaqSection::LAYOUT_EXPANDED_CAROUSEL,
                'images' => [
                    '/storage/photos/shares/faq-terms-01.jpg',
                    '/storage/photos/shares/faq-terms-02.jpg',
                ],
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'question' => '使用優惠券時顯示失敗怎麼辦？',
                'answer_html' => '<p>請先確認網路狀態、券是否過期，以及門市是否在適用範圍。若仍無法使用，請聯繫客服。</p>',
                'layout_mode' => CouponListingFaqSection::LAYOUT_EXPANDED_CAROUSEL,
                'images' => [
                    '/storage/photos/shares/faq-help-01.jpg',
                    '/storage/photos/shares/faq-help-02.jpg',
                    '/storage/photos/shares/faq-help-03.jpg',
                ],
                'cta_label' => '聯繫客服',
                'cta_url' => '/contact',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($rows as $row) {
            $images = array_values(array_filter(array_unique($row['images'])));
            unset($row['images']);

            CouponListingFaqSection::query()->updateOrCreate(
                ['question' => $row['question']],
                array_merge($row, [
                    'preview_images' => $images,
                    'expanded_images' => $images,
                ])
            );
        }
    }
}
