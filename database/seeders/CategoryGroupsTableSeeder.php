<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryGroup;
use Illuminate\Database\Seeder;

class CategoryGroupsTableSeeder extends Seeder
{
    /**
     * Groups belong to parent categories only.
     * Indoor Play Area uses Figma-aligned group labels.
     *
     * @var array<string, array<int, string>>
     */
    private array $parentGroups = [
        'Vending Machine' => ['Location', 'Discount', 'Specialty'],
        'Indoor Play Area' => [
            'Location',
            'Type',
            'Products & Facilities',
            'Services',
            'Machine Count',
            'Discounts & Rewards',
            'Other Conditions',
        ],
        'Gacha Machine' => ['Location', 'Gashapon Machine Quantity', 'Discount'],
        'Claw Machine' => ['Location', 'Discount', 'Specialty'],
        'Pinball Machine' => ['Location', 'Discount', 'Specialty'],
        'Self-Service Store' => ['Location', 'Discount', 'Specialty'],
        'Recycling/Donation Machine' => ['Location', 'Points Reward', 'Specialty'],
        'Other' => ['Location', 'Discount', 'Specialty'],
    ];

    /** @var array<string, string> */
    private array $groupLabelTc = [
        'Location' => '地點',
        'Type' => '類型',
        'Products & Facilities' => '商品及設施',
        'Services' => '服務',
        'Machine Count' => '機的數量',
        'Discounts & Rewards' => '優惠及獎賞',
        'Other Conditions' => '其他條件',
        'Discount' => '優惠',
        'Specialty' => '特色',
        'Gashapon Machine Quantity' => '扭蛋機數量',
        'Points Reward' => '積分獎賞',
    ];

    public function run(): void
    {
        $parents = Category::whereNull('parent_id')->get()->keyBy('label');

        foreach ($this->parentGroups as $parentLabel => $groupLabels) {
            $parent = $parents->get($parentLabel);
            if (! $parent) {
                continue;
            }

            foreach ($groupLabels as $sortOrder => $label) {
                CategoryGroup::query()->updateOrCreate(
                    [
                        'category_id' => $parent->id,
                        'label' => $label,
                    ],
                    [
                        'label_tc' => $this->groupLabelTc[$label] ?? null,
                        'sort_order' => $sortOrder,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
