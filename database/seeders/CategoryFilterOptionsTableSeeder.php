<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryFilterOption;
use App\Models\CategoryGroup;
use Illuminate\Database\Seeder;

class CategoryFilterOptionsTableSeeder extends Seeder
{
    /**
     * Sample filter options for demo / Figma-aligned structure.
     */
    public function run(): void
    {
        $indoorParent = Category::query()->whereNull('parent_id')->where('label', 'Indoor Play Area')->first();
        if (! $indoorParent) {
            return;
        }

        $groupOptions = [
            'Location' => ['Tsim Sha Tsui', 'Causeway Bay', 'Kowloon', 'New Territories', 'Hong Kong Island'],
            'Type' => ['Kids Play', 'Competitive Games', 'Nostalgic Arcade', 'eSports Internet Cafe', 'Indoor Sports'],
            'Products & Facilities' => ['Onigiri', 'Bento Box', 'Carousel', 'Kids Electric Cars', 'Luggage Storage'],
            'Services' => ['Custom Services', 'Magic Show', 'Balloon Twisting', 'Face Painting', 'Photography'],
            'Machine Count' => ['30 or below', '31 – 60', '61 – 90', '91 – 120', '121 – 150'],
            'Discounts & Rewards' => ['Package Deal', 'Booking Discount', 'Member Discount', 'Student Discount', 'Coupon'],
            'Other Conditions' => ['Online Booking', 'Accessible', '24 Hours', 'Award Winner', 'Sea View'],
        ];

        /** @var array<string, string> */
        $optionLabelTc = [
            'Tsim Sha Tsui' => '尖沙嘴',
            'Causeway Bay' => '銅鑼灣',
            'Kowloon' => '九龍',
            'New Territories' => '新界',
            'Hong Kong Island' => '香港島',
            'Kids Play' => '兒童玩樂',
            'Competitive Games' => '競技遊戲',
            'Nostalgic Arcade' => '懷舊機鋪',
            'eSports Internet Cafe' => '電競網吧',
            'Indoor Sports' => '室內運動',
            'Onigiri' => '飯糰',
            'Bento Box' => '便當 | 飯盒',
            'Carousel' => '旋轉木馬',
            'Kids Electric Cars' => '兒童電動車',
            'Luggage Storage' => '行李存放',
            'Custom Services' => '客製化服務',
            'Magic Show' => '魔術表演',
            'Balloon Twisting' => '扭波波',
            'Face Painting' => '面部手部彩繪',
            'Photography' => '攝影服務',
            '30 or below' => '30 或以下',
            '31 – 60' => '31 ～ 60',
            '61 – 90' => '61 ～90',
            '91 – 120' => '91 ～ 120',
            '121 – 150' => '121 ～ 150',
            'Package Deal' => '套票優惠',
            'Booking Discount' => '預訂優惠',
            'Member Discount' => '會員優惠',
            'Student Discount' => '學生優惠',
            'Coupon' => '優惠卷',
            'Online Booking' => '網上預訂',
            'Accessible' => '無障礙設施',
            '24 Hours' => '24小時營業',
            'Award Winner' => '得獎熱店',
            'Sea View' => '海景景觀',
        ];

        $carouselFeatured = ['Kids Play', 'Competitive Games', 'Nostalgic Arcade'];

        foreach ($groupOptions as $groupLabel => $options) {
            $group = CategoryGroup::query()
                ->where('category_id', $indoorParent->id)
                ->where('label', $groupLabel)
                ->first();

            if (! $group) {
                continue;
            }

            foreach (array_values($options) as $sortOrder => $label) {
                $isFeatured = $groupLabel === 'Type' && in_array($label, $carouselFeatured, true);

                CategoryFilterOption::query()->updateOrCreate(
                    [
                        'group_id' => $group->id,
                        'label' => $label,
                    ],
                    [
                        'label_tc' => $optionLabelTc[$label] ?? null,
                        'sort_order' => $sortOrder,
                        'is_active' => true,
                        'is_carousel_featured' => $isFeatured,
                        'carousel_sort_order' => $isFeatured ? ($sortOrder + 1) : null,
                        'thumbnail_url' => $isFeatured ? 'https://placehold.co/148x148/png?text='.urlencode(substr($label, 0, 2)) : null,
                    ]
                );
            }
        }

        /** @var array<string, string> */
        $rootLabelTc = [
            'Vending Machine' => '自動售賣機',
            'Indoor Play Area' => '室內玩樂場',
            'Gacha Machine' => '扭蛋機',
            'Claw Machine' => '夾公仔機',
            'Pinball Machine' => '彈珠機',
            'Self-Service Store' => '自助無人店',
            'Recycling/Donation Machine' => '回收及捐贈機',
            'Other' => '其他',
        ];

        foreach ($rootLabelTc as $label => $labelTc) {
            Category::query()
                ->whereNull('parent_id')
                ->where('label', $label)
                ->update(['label_tc' => $labelTc]);
        }
    }
}
