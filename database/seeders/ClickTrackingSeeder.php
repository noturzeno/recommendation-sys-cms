<?php

namespace Database\Seeders;

use App\Models\ClickTracking;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ClickTrackingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding click tracking data...');

        $clickData = [];

        // Generate filter clicks
        $filterTypes = ['category', 'price_range', 'location', 'age_range', 'days_of_week', 'rating'];
        $filterValues = [
            'category' => ['Art', 'Music', 'Sports', 'Dance', 'Language', 'Science', 'Math', 'Cooking'],
            'price_range' => ['0-50', '50-100', '100-200', '200-500', '500+'],
            'location' => ['Central', 'Wan Chai', 'Causeway Bay', 'Tsim Sha Tsui', 'Mong Kok'],
            'age_range' => ['0-2', '3-5', '6-8', '9-12', '13-15', '16-18', '18+'],
            'days_of_week' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'rating' => ['4+', '3+', '2+', '1+'],
        ];

        for ($i = 0; $i < 300; $i++) {
            $filterType = $filterTypes[array_rand($filterTypes)];
            $filterValue = $filterValues[$filterType][array_rand($filterValues[$filterType])];

            $clickData[] = [
                'event_type' => 'filter_click',
                'element_type' => 'filter_option',
                'element_id' => $filterValue,
                'element_name' => "{$filterType}: {$filterValue}",
                'page_url' => $this->getRandomPageUrl(),
                'referrer_url' => $this->getRandomReferrer(),
                'user_agent' => $this->getRandomUserAgent(),
                'ip_address' => $this->getRandomIpAddress(),
                'session_id' => 'session_'.uniqid(),
                'user_id' => null,
                'metadata' => json_encode([
                    'filter_type' => $filterType,
                    'filter_value' => $filterValue,
                    'search_query' => $this->getRandomSearchQuery(),
                    'all_filters' => $this->getRandomFilters(),
                ]),
                'clicked_at' => $this->getRandomDate(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert data in chunks for better performance
        $chunks = array_chunk($clickData, 100);
        foreach ($chunks as $chunk) {
            ClickTracking::insert($chunk);
        }

        $this->command->info('Click tracking data seeded successfully!');
        $this->command->info('Total records created: '.count($clickData));
    }

    private function getRandomElementType($types)
    {
        return $types[array_rand($types)];
    }

    private function getRandomPageUrl()
    {
        $pages = [
            '/',
            '/search?query=art',
            '/search?query=music',
        ];

        return $pages[array_rand($pages)];
    }

    private function getRandomReferrer()
    {
        $referrers = [
            'https://google.com',
            'https://facebook.com',
            'https://instagram.com',
            'https://youtube.com',
            null,
        ];

        return $referrers[array_rand($referrers)];
    }

    private function getRandomUserAgent()
    {
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 14_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15E148 Safari/604.1',
            'Mozilla/5.0 (Android 11; Mobile; rv:68.0) Gecko/68.0 Firefox/88.0',
        ];

        return $userAgents[array_rand($userAgents)];
    }

    private function getRandomIpAddress()
    {
        return rand(1, 255).'.'.rand(1, 255).'.'.rand(1, 255).'.'.rand(1, 255);
    }

    private function getRandomDate()
    {
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();

        return Carbon::createFromTimestamp(
            rand($startDate->timestamp, $endDate->timestamp)
        );
    }

    private function getRandomSearchQuery()
    {
        $queries = [
            'art classes',
            'music lessons',
            'dance',
            'cooking',
            'language',
            'sports',
            'science',
            'math',
            null,
        ];

        return $queries[array_rand($queries)];
    }

    private function getRandomFilters()
    {
        return [
            'category' => ['Art', 'Music'][array_rand(['Art', 'Music'])],
            'price_range' => ['0-100', '100-200'][array_rand(['0-100', '100-200'])],
            'location' => ['Central', 'Wan Chai'][array_rand(['Central', 'Wan Chai'])],
        ];
    }
}
