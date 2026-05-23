<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class BlogTagsTableSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            '夾公仔機',
            '彈珠機',
            '自動售賣機',
            '兒童玩樂',
            '室內運動',
            '競技遊戲',
            'AR VR 虛擬體驗',
        ];

        foreach ($tags as $name) {
            Tag::firstOrCreate(['name' => $name]);
        }
    }
}
