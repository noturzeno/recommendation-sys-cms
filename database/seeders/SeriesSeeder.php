<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SeriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define reliable series names with English and Traditional Chinese
        $seriesData = [
            [
                'series_name_en' => 'Web Development Fundamentals',
                'series_name_tc' => '網頁開發基礎',
                'description_en' => 'Master the fundamentals of web development including HTML, CSS, and JavaScript.',
                'description_tc' => '掌握網頁開發的基礎知識，包括 HTML、CSS 和 JavaScript。',
            ],
            [
                'series_name_en' => 'Data Science Mastery',
                'series_name_tc' => '數據科學精通',
                'description_en' => 'Comprehensive series covering data analysis, machine learning, and statistical methods.',
                'description_tc' => '全面的系列課程，涵蓋數據分析、機器學習和統計方法。',
            ],
            [
                'series_name_en' => 'Digital Marketing Essentials',
                'series_name_tc' => '數碼營銷要點',
                'description_en' => 'Learn essential digital marketing strategies including SEO, social media, and content marketing.',
                'description_tc' => '學習數碼營銷策略，包括 SEO、社交媒體和內容營銷。',
            ],
            [
                'series_name_en' => 'Business Leadership Program',
                'series_name_tc' => '商業領導力計劃',
                'description_en' => 'Develop leadership skills and strategic thinking for business success.',
                'description_tc' => '培養領導技能和戰略思維，實現商業成功。',
            ],
            [
                'series_name_en' => 'Graphic Design Masterclass',
                'series_name_tc' => '平面設計大師班',
                'description_en' => 'Complete guide to graphic design principles, tools, and creative techniques.',
                'description_tc' => '平面設計原則、工具和創意技巧的完整指南。',
            ],
            [
                'series_name_en' => 'Mobile App Development',
                'series_name_tc' => '手機應用程式開發',
                'description_en' => 'Build native and cross-platform mobile applications from scratch.',
                'description_tc' => '從零開始構建原生和跨平台手機應用程式。',
            ],
            [
                'series_name_en' => 'Photography & Videography',
                'series_name_tc' => '攝影與錄像',
                'description_en' => 'Professional photography and videography techniques for all skill levels.',
                'description_tc' => '適合所有技能水平的專業攝影和錄像技術。',
            ],
            [
                'series_name_en' => 'Language Learning Intensive',
                'series_name_tc' => '語言學習強化課程',
                'description_en' => 'Intensive language learning programs for English, Mandarin, and other languages.',
                'description_tc' => '英語、普通話和其他語言的強化語言學習計劃。',
            ],
            [
                'series_name_en' => 'Fitness & Wellness Journey',
                'series_name_tc' => '健身與健康之旅',
                'description_en' => 'Comprehensive fitness and wellness programs for a healthier lifestyle.',
                'description_tc' => '全面的健身和健康計劃，實現更健康的生活方式。',
            ],
            [
                'series_name_en' => 'Culinary Arts Series',
                'series_name_tc' => '烹飪藝術系列',
                'description_en' => 'Master cooking techniques from basic to advanced culinary skills.',
                'description_tc' => '掌握從基礎到高級的烹飪技巧。',
            ],
            [
                'series_name_en' => 'Financial Planning & Investment',
                'series_name_tc' => '財務規劃與投資',
                'description_en' => 'Learn personal finance, investment strategies, and wealth management.',
                'description_tc' => '學習個人理財、投資策略和財富管理。',
            ],
            [
                'series_name_en' => 'Creative Writing Workshop',
                'series_name_tc' => '創意寫作工作坊',
                'description_en' => 'Develop your writing skills through creative exercises and storytelling techniques.',
                'description_tc' => '通過創意練習和講故事技巧發展您的寫作技能。',
            ],
            [
                'series_name_en' => 'Cloud Computing & DevOps',
                'series_name_tc' => '雲計算與開發運維',
                'description_en' => 'Master cloud platforms, containerization, and DevOps practices.',
                'description_tc' => '掌握雲平台、容器化和開發運維實踐。',
            ],
            [
                'series_name_en' => 'UI/UX Design Principles',
                'series_name_tc' => '用戶界面/用戶體驗設計原則',
                'description_en' => 'Learn user-centered design principles and create intuitive digital experiences.',
                'description_tc' => '學習以用戶為中心的設計原則，創建直觀的數碼體驗。',
            ],
            [
                'series_name_en' => 'Entrepreneurship Bootcamp',
                'series_name_tc' => '創業訓練營',
                'description_en' => 'From idea to startup: learn everything you need to launch your business.',
                'description_tc' => '從想法到初創：學習啟動業務所需的一切。',
            ],
        ];

        // Series seeder disabled - vendors module removed
        // Series require vendors, so this seeder is no longer functional
        $this->command->info('Series seeder skipped - vendors module has been removed.');
    }
}
