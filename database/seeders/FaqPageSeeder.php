<?php

namespace Database\Seeders;

use App\Models\FaqCategory;
use App\Models\FaqItem;
use Illuminate\Database\Seeder;

class FaqPageSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'about-xbirds',
                'label' => '關於xBirds',
                'icon_key' => FaqCategory::ICON_ABOUT,
                'sort_order' => 1,
                'items' => [
                    [
                        'question' => 'xBirds 是什麼？',
                        'answer_html' => '<ol><li>瀏覽 xBirds 網站或 App</li><li>選擇心儀的遊戲機種或優惠</li><li>註冊會員並領取優惠券</li><li>到店體驗並分享評價</li></ol>',
                        'layout_mode' => FaqItem::LAYOUT_EXPANDED_SINGLE,
                        'images' => ['/storage/photos/shares/faq-help-01.jpg'],
                        'cta_label' => '立即註冊',
                        'cta_url' => '/register',
                        'sort_order' => 1,
                    ],
                    [
                        'question' => 'xBirds 提供哪些服務？',
                        'answer_html' => '<p>xBirds 整合遊戲機種資訊、門市位置、優惠券及玩家評價，協助你快速找到適合的遊玩體驗。</p>',
                        'layout_mode' => FaqItem::LAYOUT_COLLAPSED,
                        'sort_order' => 2,
                    ],
                    [
                        'question' => '使用 xBirds 需要付費嗎？',
                        'answer_html' => '<p>瀏覽資訊及領取優惠券均為免費。實際消費以各門市或活動條款為準。</p>',
                        'layout_mode' => FaqItem::LAYOUT_COLLAPSED,
                        'sort_order' => 3,
                    ],
                    [
                        'question' => 'xBirds 支援哪些裝置？',
                        'answer_html' => '<p>支援桌面、平板及手機瀏覽器。建議使用最新版 Chrome、Safari 或 Edge。</p>',
                        'layout_mode' => FaqItem::LAYOUT_COLLAPSED,
                        'sort_order' => 4,
                    ],
                    [
                        'question' => '如何聯絡 xBirds 客服？',
                        'answer_html' => '<p>可透過網站「聯絡我們」表單或電郵與我們聯絡，客服會於工作天回覆。</p>',
                        'layout_mode' => FaqItem::LAYOUT_COLLAPSED,
                        'sort_order' => 5,
                    ],
                ],
            ],
            [
                'slug' => 'account',
                'label' => '賬戶管理',
                'icon_key' => FaqCategory::ICON_ACCOUNT,
                'sort_order' => 2,
                'items' => $this->placeholderItems('賬戶'),
            ],
            [
                'slug' => 'merchant',
                'label' => '提供商戶資料',
                'icon_key' => FaqCategory::ICON_MERCHANT,
                'sort_order' => 3,
                'items' => $this->placeholderItems('商戶'),
            ],
            [
                'slug' => 'reviews',
                'label' => '評價留言',
                'icon_key' => FaqCategory::ICON_REVIEWS,
                'sort_order' => 4,
                'items' => $this->placeholderItems('評價'),
            ],
            [
                'slug' => 'coupons',
                'label' => '優惠劵',
                'icon_key' => FaqCategory::ICON_COUPONS,
                'sort_order' => 5,
                'items' => $this->placeholderItems('優惠券'),
            ],
            [
                'slug' => 'features',
                'label' => '功能介紹',
                'icon_key' => FaqCategory::ICON_FEATURES,
                'sort_order' => 6,
                'items' => $this->placeholderItems('功能'),
            ],
            [
                'slug' => 'partner',
                'label' => '與xBirds合作',
                'icon_key' => FaqCategory::ICON_PARTNER,
                'sort_order' => 7,
                'items' => $this->placeholderItems('合作'),
            ],
        ];

        foreach ($categories as $categoryRow) {
            $items = $categoryRow['items'];
            unset($categoryRow['items']);

            $category = FaqCategory::query()->updateOrCreate(
                ['slug' => $categoryRow['slug']],
                array_merge($categoryRow, ['is_active' => true])
            );

            foreach ($items as $itemRow) {
                $images = array_values(array_filter(array_unique($itemRow['images'] ?? [])));
                unset($itemRow['images']);

                FaqItem::query()->updateOrCreate(
                    [
                        'faq_category_id' => $category->id,
                        'question' => $itemRow['question'],
                    ],
                    array_merge($itemRow, [
                        'preview_images' => $images,
                        'expanded_images' => $images,
                        'is_active' => true,
                    ])
                );
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function placeholderItems(string $topic): array
    {
        $items = [];
        for ($i = 1; $i <= 5; $i++) {
            $items[] = [
                'question' => "{$topic}常見問題 {$i}",
                'answer_html' => "<p>這裡是關於{$topic}的說明內容，可在 Admin 後台編輯。</p>",
                'layout_mode' => FaqItem::LAYOUT_COLLAPSED,
                'sort_order' => $i,
            ];
        }

        return $items;
    }
}
