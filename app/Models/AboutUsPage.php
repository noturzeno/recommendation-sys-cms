<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUsPage extends Model
{
    public const ACCENT_YELLOW = 'yellow';

    public const ACCENT_BLUE = 'blue';

    protected $fillable = [
        'intro_text',
        'philosophy',
        'core_values',
        'vision',
        'merchant_featured',
        'video',
        'collaboration',
        'partners',
        'clients',
        'faq_items',
        'contact_section',
    ];

    protected function casts(): array
    {
        return [
            'philosophy' => 'array',
            'core_values' => 'array',
            'vision' => 'array',
            'merchant_featured' => 'array',
            'video' => 'array',
            'collaboration' => 'array',
            'partners' => 'array',
            'clients' => 'array',
            'faq_items' => 'array',
            'contact_section' => 'array',
        ];
    }

    public static function instance(): self
    {
        $page = static::query()->first();
        if ($page !== null) {
            return $page;
        }

        return static::query()->create([
            'intro_text' => null,
            'philosophy' => self::defaultPhilosophy(),
            'core_values' => self::defaultCoreValues(),
            'vision' => self::defaultVision(),
            'merchant_featured' => self::defaultMerchantFeatured(),
            'video' => self::defaultVideo(),
            'collaboration' => self::defaultCollaboration(),
            'partners' => self::defaultPartners(),
            'clients' => self::defaultClients(),
            'faq_items' => [],
            'contact_section' => self::defaultContactSection(),
        ]);
    }

    /**
     * @return array<int, string>
     */
    public static function coreValueAccents(): array
    {
        return [self::ACCENT_YELLOW, self::ACCENT_BLUE];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultPhilosophy(): array
    {
        return [
            'title' => '我們的理念',
            'subtitle' => '',
            'items' => [
                ['image' => null, 'title' => '', 'description' => ''],
                ['image' => null, 'title' => '', 'description' => ''],
                ['image' => null, 'title' => '', 'description' => ''],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultCoreValues(): array
    {
        $letters = ['X', 'B', 'I', 'R', 'D', 'S'];

        return [
            'title' => '我們的核心價值',
            'subtitle' => '',
            'items' => array_map(fn (string $letter) => [
                'letter' => $letter,
                'keyword' => '',
                'title' => '',
                'description' => '',
                'icon_image' => null,
                'accent' => self::ACCENT_YELLOW,
            ], $letters),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultVision(): array
    {
        return [
            'title' => '我們的願景',
            'subtitle' => '',
            'image' => null,
            'overlays' => ['', '', ''],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultMerchantFeatured(): array
    {
        return [
            'title' => '想提供商戶資訊？',
            'subtitle' => '',
            'slides' => [['image' => null, 'link_url' => null, 'link_new_tab' => false]],
            'cta_label' => null,
            'cta_url' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultVideo(): array
    {
        return [
            'enabled' => true,
            'poster_image' => null,
            'video_url' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultCollaboration(): array
    {
        return [
            'title' => '想與我們合作？',
            'subtitle' => '',
            'cards' => [
                ['image' => null, 'label' => ''],
                ['image' => null, 'label' => ''],
                ['image' => null, 'label' => ''],
                ['image' => null, 'label' => ''],
            ],
            'cta_label' => '了解更多',
            'cta_url' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultPartners(): array
    {
        return ['title' => '合作夥伴', 'logos' => []];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultClients(): array
    {
        return ['title' => '我們的客戶', 'logos' => []];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultContactSection(): array
    {
        return [
            'heading_line_1' => '有其他問題？',
            'heading_line_2' => '歡迎聯絡我們！',
            'background_image' => null,
        ];
    }
}
