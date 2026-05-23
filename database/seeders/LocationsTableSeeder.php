<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\District;
use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locationData = [
            'Hong Kong Island' => [
                'Central and Western District' => [
                    'Kennedy Town',
                    'Shek Tong Tsui',
                    'Sai Ying Pun',
                    'Sheung Wan',
                    'Central',
                    'Admiralty',
                    'Mid-Levels',
                    'The Peak',
                ],
                'Wan Chai District' => [
                    'Wan Chai',
                    'Causeway Bay',
                    'Tin Hau',
                    'Happy Valley',
                    'Tai Hang',
                    'So Kon Po',
                    'Jardine\'s Lookout',
                ],
                'Eastern District' => [
                    'Tin Hau',
                    'Braemar Hill',
                    'North Point',
                    'Quarry Bay',
                    'Sai Wan Ho',
                    'Shau Kei Wan',
                    'Chai Wan',
                    'Siu Sai Wan',
                ],
                'Southern District' => [
                    'Aberdeen',
                    'Ap Lei Chau',
                    'Wong Chuk Hang',
                    'Stanley',
                    'Repulse Bay',
                    'Deep Water Bay',
                    'Shek O',
                    'Tai Tam',
                ],
            ],
            'Kowloon' => [
                'Kowloon City District' => [
                    'Ho Man Tin',
                    'Kowloon Tong',
                    'To Kwa Wan',
                    'Hung Hom',
                    'Kai Tak',
                ],
                'Kwun Tong District' => [
                    'Kwun Tong',
                    'Ngau Tau Kok',
                    'Lam Tin',
                    'Yau Tong',
                    'Sau Mau Ping',
                ],
                'Sham Shui Po District' => [
                    'Cheung Sha Wan',
                    'Lai Chi Kok',
                    'Sham Shui Po',
                    'Shek Kip Mei',
                    'Mei Foo',
                ],
                'Wong Tai Sin District' => [
                    'Choi Hung',
                    'Diamond Hill',
                    'Lok Fu',
                    'San Po Kong',
                    'Tsz Wan Shan',
                    'Wong Tai Sin',
                ],
                'Yau Tsim Mong District' => [
                    'Yau Ma Tei',
                    'Tsim Sha Tsui',
                    'Mong Kok',
                    'Tai Kok Tsui',
                ],
            ],
            'New Territories' => [
                'Islands District' => [
                    'Lantau Island',
                    'Lamma Island',
                    'Cheung Chau',
                    'Peng Chau',
                    'Discovery Bay',
                    'Tung Chung',
                ],
                'Kwai Tsing District' => [
                    'Kwai Chung',
                    'Tsing Yi',
                    'Lai King',
                ],
                'North District' => [
                    'Fanling',
                    'Sheung Shui',
                    'Sha Tau Kok',
                    'Ta Kwu Ling',
                ],
                'Sai Kung District' => [
                    'Sai Kung Town',
                    'Clear Water Bay',
                    'Hang Hau',
                    'Tseung Kwan O',
                ],
                'Sha Tin District' => [
                    'Sha Tin',
                    'Fo Tan',
                    'Ma On Shan',
                    'Tai Wai',
                ],
                'Tai Po District' => [
                    'Tai Po',
                    'Lam Tsuen',
                    'Tai Mei Tuk',
                    'Plover Cove',
                ],
                'Tsuen Wan District' => [
                    'Tsuen Wan',
                    'Ma Wan',
                    'Luk Yeung Sun Chuen',
                ],
                'Tuen Mun District' => [
                    'Tuen Mun Town',
                    'Butterfly Estate',
                    'Siu Hong Court',
                    'Gold Coast',
                ],
                'Yuen Long District' => [
                    'Yuen Long Town',
                    'Tin Shui Wai',
                    'Kam Tin',
                    'Ping Shan',
                ],
            ],
            'Outlying Islands' => [
                'Lantau Island' => [
                    'Tung Chung',
                    'Discovery Bay',
                    'Mui Wo',
                ],
                'Lamma Island' => [
                    'Yung Shue Wan',
                    'Sok Kwu Wan',
                ],
                'Cheung Chau Island' => [
                    'Cheung Chau Town',
                ],
            ],
        ];

        $sortOrder = 0;

        foreach ($locationData as $regionName => $districts) {
            // Create region
            $region = Region::create([
                'name' => $regionName,
                'slug' => Str::slug($regionName),
                'is_active' => true,
                'sort_order' => $sortOrder++,
            ]);

            $districtSortOrder = 0;

            foreach ($districts as $districtName => $areas) {
                // Create district
                $district = District::create([
                    'region_id' => $region->id,
                    'name' => $districtName,
                    'slug' => Str::slug($districtName),
                    'is_active' => true,
                    'sort_order' => $districtSortOrder++,
                ]);

                $areaSortOrder = 0;

                foreach ($areas as $areaName) {
                    // Generate unique slug for area
                    $baseSlug = Str::slug($areaName);
                    $slug = $baseSlug;
                    $counter = 1;
                    while (Area::where('slug', $slug)->exists()) {
                        $slug = $baseSlug.'-'.$counter;
                        $counter++;
                    }

                    // Create area
                    Area::create([
                        'district_id' => $district->id,
                        'name' => $areaName,
                        'slug' => $slug,
                        'is_active' => true,
                        'sort_order' => $areaSortOrder++,
                    ]);
                }
            }
        }
    }
}
