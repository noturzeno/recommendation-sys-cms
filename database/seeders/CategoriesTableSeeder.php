<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Parent categories only (groups/options live on parents).
     * One sub-category "General" per parent so shops have a leaf to attach to.
     */
    public function run(): void
    {
        $parents = [
            'Vending Machine',
            'Indoor Play Area',
            'Gacha Machine',
            'Claw Machine',
            'Pinball Machine',
            'Self-Service Store',
            'Recycling/Donation Machine',
            'Other',
        ];
        $subCategories = [
            'Vending Machine' => ['Entertainment','Household Items','Health Care','Food','Beverage'],
            'Indoor Play Area' => ["Kids's play area",'Competitive Games','Nostalgic Arcade','eSports Internet Cafe','Indoor Sports'],
            'Gacha Machine' => [],
            'Claw Machine' => [],
            'Pinball Machine' => [],
            'Self-Service Store' => ['Food and Drinks','Entertainment Activities','Daily Life'],
            'Recycling/Donation Machine' => ['Second-Hand Books','Food Donation','Food Aid','Clothing', 'Electronics','Food Waste','Paper','Metal','Plastic Bottles'],
            'Other' => ['Coin Exchange Machine','Cryptocurrency','Book Exchange Machine','Healthy Living'],
        ];

        foreach ($parents as $sortOrder => $label) {
            $parent = Category::create([
                'parent_id' => null,
                'label' => $label,
                'thumbnail_url' => null,
                'is_active' => true,
                'sort_order' => $sortOrder,
            ]);
            foreach ($subCategories[$label] as $subCategory) {
                Category::create([
                    'parent_id' => $parent->id,
                    'label' => $subCategory,
                    'thumbnail_url' => null,
                    'is_active' => true,
                    'sort_order' => 0,
                ]);
            }
        }
    }
}
