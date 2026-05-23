<?php

namespace App\Services\Admin;

use App\Models\SitePageLayout;
use Illuminate\Support\Facades\Storage;

class SitePageLayoutService
{
    public function __construct(
        private NotificationSlideHtmlSanitizer $htmlSanitizer
    ) {}

    /**
     * @param  array<string, mixed>  $data  Validated banner request data
     */
    public function updateTopBanner(SitePageLayout $layout, array $data): SitePageLayout
    {
        $layout->top_banner_link_url = $data['top_banner_link_url'] ?? null;
        $layout->top_banner_link_new_tab = (bool) ($data['top_banner_link_new_tab'] ?? false);
        $layout->top_banner_alt_text = $data['top_banner_alt_text'] ?? null;

        $this->syncResponsiveBannerVariant(
            $layout,
            $data,
            'clear_top_banner_desktop',
            'current_top_banner_image_desktop',
            'top_banner_image_path'
        );
        $this->syncResponsiveBannerVariant(
            $layout,
            $data,
            'clear_top_banner_tablet',
            'current_top_banner_image_tablet',
            'top_banner_tablet_image_path'
        );
        $this->syncResponsiveBannerVariant(
            $layout,
            $data,
            'clear_top_banner_mobile',
            'current_top_banner_image_mobile',
            'top_banner_mobile_image_path'
        );

        $layout->save();

        return $layout;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function syncResponsiveBannerVariant(
        SitePageLayout $layout,
        array $data,
        string $clearKey,
        string $currentKey,
        string $modelAttribute
    ): void {
        $clear = (bool) ($data[$clearKey] ?? false);
        $existing = $layout->getAttribute($modelAttribute);
        $newVal = isset($data[$currentKey]) ? trim((string) $data[$currentKey]) : '';

        if ($clear) {
            $this->deleteStoredBannerIfLocal($existing);
            $layout->setAttribute($modelAttribute, null);

            return;
        }

        if ($newVal !== '') {
            if ($newVal !== $existing) {
                $this->deleteStoredBannerIfLocal($existing);
            }
            $layout->setAttribute($modelAttribute, $newVal);

            return;
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $heroSlidesInput
     */
    public function updateHeroSlides(SitePageLayout $layout, array $heroSlidesInput): SitePageLayout
    {
        $previous = $layout->hero_slides;
        if (! is_array($previous)) {
            $previous = [];
        }
        $oldPathSet = $this->heroSlidePathSet($previous);

        $heroSlidesInput = array_values($heroSlidesInput);
        $newSlides = [];
        foreach ($heroSlidesInput as $row) {
            if (! is_array($row)) {
                continue;
            }
            $slide = [
                'image_desktop' => $this->normalizeHeroImagePath($row['image_desktop'] ?? null),
                'image_tablet' => $this->normalizeHeroImagePath($row['image_tablet'] ?? null),
                'image_mobile' => $this->normalizeHeroImagePath($row['image_mobile'] ?? null),
                'link_url' => isset($row['link_url']) && is_string($row['link_url']) && $row['link_url'] !== '' ? trim($row['link_url']) : null,
                'link_new_tab' => (bool) ($row['link_new_tab'] ?? false),
                'alt' => $this->normalizeHeroAlt($row['alt'] ?? null),
            ];
            if ($this->heroSlideHasAnyImage($slide)) {
                $newSlides[] = $slide;
            }
        }

        $newPathSet = $this->heroSlidePathSet($newSlides);
        foreach (array_keys($oldPathSet) as $path) {
            if ($path !== '' && ! isset($newPathSet[$path])) {
                $this->deleteStoredBannerIfLocal($path);
            }
        }

        $layout->hero_slides = $newSlides;
        $layout->save();

        return $layout;
    }

    /**
     * @param  array<string, mixed>  $payload  Validated home_category_carousel input
     */
    public function updateHomeCategoryCarousel(SitePageLayout $layout, array $payload): SitePageLayout
    {
        $previous = $layout->home_category_carousel;
        if (! is_array($previous)) {
            $previous = [];
        }
        $oldPathSet = $this->categoryCarouselImagePathSet($previous);

        $title = isset($payload['title']) && is_string($payload['title']) ? trim($payload['title']) : '';
        $subtitle = isset($payload['subtitle']) && is_string($payload['subtitle']) ? trim($payload['subtitle']) : '';

        $itemsInput = $payload['items'] ?? [];
        if (! is_array($itemsInput)) {
            $itemsInput = [];
        }
        $itemsInput = array_values($itemsInput);
        $newItems = [];
        foreach ($itemsInput as $row) {
            if (! is_array($row)) {
                continue;
            }
            $image = $this->normalizeHeroImagePath($row['image'] ?? null);
            $item = [
                'image' => $image,
                'overlay_text' => $this->normalizeCategoryCarouselOverlayText($row['overlay_text'] ?? null),
                'link_url' => isset($row['link_url']) && is_string($row['link_url']) && trim($row['link_url']) !== '' ? trim($row['link_url']) : null,
                'link_new_tab' => (bool) ($row['link_new_tab'] ?? false),
            ];
            if (is_string($item['image']) && $item['image'] !== '') {
                $newItems[] = $item;
            }
        }

        $wrapped = ['items' => $newItems];
        $newPathSet = $this->categoryCarouselImagePathSet($wrapped);
        foreach (array_keys($oldPathSet) as $path) {
            if ($path !== '' && ! isset($newPathSet[$path])) {
                $this->deleteStoredBannerIfLocal($path);
            }
        }

        $layout->home_category_carousel = [
            'title' => $title,
            'subtitle' => $subtitle,
            'items' => $newItems,
        ];
        $layout->save();

        return $layout;
    }

    /**
     * @param  array<string, mixed>  $block  home_category_carousel-shaped array
     * @return array<string, true>
     */
    private function categoryCarouselImagePathSet(array $block): array
    {
        $set = [];
        $items = $block['items'] ?? [];
        if (! is_array($items)) {
            return $set;
        }
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $p = $item['image'] ?? null;
            if (is_string($p) && $p !== '') {
                $set[$p] = true;
            }
        }

        return $set;
    }

    private function normalizeCategoryCarouselOverlayText(mixed $val): ?string
    {
        if (! is_string($val)) {
            return null;
        }
        $t = trim($val);

        return $t === '' ? null : $t;
    }

    /**
     * @param  array<int, array<string, mixed>>  $slides
     * @return array<string, true>
     */
    private function heroSlidePathSet(array $slides): array
    {
        $set = [];
        foreach ($slides as $slide) {
            if (! is_array($slide)) {
                continue;
            }
            foreach (['image_desktop', 'image_tablet', 'image_mobile'] as $key) {
                $p = $slide[$key] ?? null;
                if (is_string($p) && $p !== '') {
                    $set[$p] = true;
                }
            }
        }

        return $set;
    }

    /**
     * @param  array<string, mixed>  $slide
     */
    private function heroSlideHasAnyImage(array $slide): bool
    {
        foreach (['image_desktop', 'image_tablet', 'image_mobile'] as $key) {
            $v = $slide[$key] ?? null;
            if (is_string($v) && $v !== '') {
                return true;
            }
        }

        return false;
    }

    private function normalizeHeroImagePath(mixed $val): ?string
    {
        if (! is_string($val)) {
            return null;
        }
        $t = trim($val);

        return $t === '' ? null : $t;
    }

    private function normalizeHeroAlt(mixed $val): ?string
    {
        if (! is_string($val)) {
            return null;
        }
        $t = trim($val);

        return $t === '' ? null : $t;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function updateHomeSettings(SitePageLayout $layout, array $payload): SitePageLayout
    {
        $settings = [
            'featured_promos_section' => $this->normalizePromoLandingSection(
                $payload['featured_promos_section'] ?? []
            ),
            'coupons_section' => $this->normalizeSectionBlock($payload['coupons_section'] ?? []),
            'top_ranking_section' => $this->normalizeTitleSubtitleBlock($payload['top_ranking_section'] ?? []),
            'info_section' => $this->normalizeBlogSection($payload['info_section'] ?? []),
            'latest_promos_section' => $this->normalizePromoLandingSection(
                $payload['latest_promos_section'] ?? []
            ),
            'guide_section' => $this->normalizeBlogSection($payload['guide_section'] ?? []),
            'popular_locations_section' => $this->normalizePopularLocationsSection(
                $payload['popular_locations_section'] ?? []
            ),
            'features_section' => $this->normalizeFeaturesSection($payload['features_section'] ?? []),
        ];

        $layout->home_settings = $settings;
        $layout->save();

        return $layout;
    }

    /**
     * @param  mixed  $block
     * @return array{title: ?string, subtitle: ?string, items: array<int, array{promotion_landing_page_id: int, sort_order: int}>}
     */
    private function normalizePromoLandingSection(mixed $block): array
    {
        $title = null;
        $subtitle = null;
        $itemsInput = [];
        if (is_array($block)) {
            $title = $this->trimString($block['title'] ?? null);
            $subtitle = $this->trimString($block['subtitle'] ?? null);
            $itemsInput = $block['items'] ?? [];
        }

        $items = [];
        if (is_array($itemsInput)) {
            $sort = 1;
            foreach (array_values($itemsInput) as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $id = isset($row['promotion_landing_page_id']) ? (int) $row['promotion_landing_page_id'] : 0;
                if ($id <= 0) {
                    continue;
                }
                $items[] = [
                    'promotion_landing_page_id' => $id,
                    'sort_order' => isset($row['sort_order']) ? max(1, (int) $row['sort_order']) : $sort,
                ];
                $sort++;
            }
        }

        usort($items, fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']);

        return [
            'title' => $title,
            'subtitle' => $subtitle,
            'items' => $items,
        ];
    }

    /**
     * @param  mixed  $block
     * @return array{title: ?string, subtitle: ?string}
     */
    private function normalizeTitleSubtitleBlock(mixed $block): array
    {
        if (! is_array($block)) {
            return ['title' => null, 'subtitle' => null];
        }

        return [
            'title' => $this->trimString($block['title'] ?? null),
            'subtitle' => $this->trimString($block['subtitle'] ?? null),
        ];
    }

    /**
     * @param  mixed  $block
     * @return array{title: ?string, subtitle: ?string, see_more_label: ?string, see_more_url: ?string, blog_category_id: ?int, pinned_post_ids: array<int, int>, limit: int}
     */
    private function normalizeBlogSection(mixed $block): array
    {
        $base = $this->normalizeSectionBlock(is_array($block) ? $block : []);
        $blogCategoryId = null;
        $pinned = [];
        $limit = 12;

        if (is_array($block)) {
            if (isset($block['blog_category_id']) && $block['blog_category_id'] !== '' && $block['blog_category_id'] !== null) {
                $blogCategoryId = (int) $block['blog_category_id'];
                if ($blogCategoryId <= 0) {
                    $blogCategoryId = null;
                }
            }
            $pinnedInput = $block['pinned_post_ids'] ?? [];
            if (is_array($pinnedInput)) {
                foreach (array_values($pinnedInput) as $id) {
                    $id = (int) $id;
                    if ($id > 0) {
                        $pinned[] = $id;
                    }
                }
            }
            if (isset($block['limit'])) {
                $limit = max(1, min(24, (int) $block['limit']));
            }
        }

        return array_merge($base, [
            'blog_category_id' => $blogCategoryId,
            'pinned_post_ids' => array_values(array_unique($pinned)),
            'limit' => $limit,
        ]);
    }

    /**
     * @param  mixed  $block
     * @return array{title: ?string, subtitle: ?string, regions: array<int, array<string, mixed>>, shops_by_region: array<string, array<int, array{shop_id: int, sort_order: int}>>}
     */
    private function normalizePopularLocationsSection(mixed $block): array
    {
        $title = null;
        $subtitle = null;
        $regions = [];
        $shopsByRegion = [];

        if (is_array($block)) {
            $title = $this->trimString($block['title'] ?? null);
            $subtitle = $this->trimString($block['subtitle'] ?? null);

            $regionsInput = $block['regions'] ?? [];
            if (is_array($regionsInput)) {
                foreach (array_values($regionsInput) as $row) {
                    if (! is_array($row)) {
                        continue;
                    }
                    $regionId = isset($row['region_id']) ? (int) $row['region_id'] : 0;
                    if ($regionId <= 0) {
                        continue;
                    }
                    $regions[] = [
                        'region_id' => $regionId,
                        'is_visible' => (bool) ($row['is_visible'] ?? true),
                        'sort_order' => isset($row['sort_order']) ? max(0, (int) $row['sort_order']) : count($regions),
                        'label_override' => $this->trimString($row['label_override'] ?? null),
                    ];
                }
            }

            $shopsInput = $block['shops_by_region'] ?? [];
            if (is_array($shopsInput)) {
                foreach ($shopsInput as $regionKey => $shopRows) {
                    if (! is_array($shopRows)) {
                        continue;
                    }
                    $regionId = (int) $regionKey;
                    if ($regionId <= 0) {
                        continue;
                    }
                    $normalizedShops = [];
                    $sort = 1;
                    foreach (array_values($shopRows) as $shopRow) {
                        if (! is_array($shopRow)) {
                            continue;
                        }
                        $shopId = isset($shopRow['shop_id']) ? (int) $shopRow['shop_id'] : 0;
                        if ($shopId <= 0) {
                            continue;
                        }
                        $normalizedShops[] = [
                            'shop_id' => $shopId,
                            'sort_order' => isset($shopRow['sort_order']) ? max(1, (int) $shopRow['sort_order']) : $sort,
                        ];
                        $sort++;
                        if (count($normalizedShops) >= 5) {
                            break;
                        }
                    }
                    usort($normalizedShops, fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']);
                    if ($normalizedShops !== []) {
                        $shopsByRegion[(string) $regionId] = $normalizedShops;
                    }
                }
            }
        }

        usort($regions, fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']);

        return [
            'title' => $title,
            'subtitle' => $subtitle,
            'regions' => $regions,
            'shops_by_region' => $shopsByRegion,
        ];
    }

    /**
     * @param  mixed  $block
     * @return array{title: ?string, subtitle: ?string, items: array<int, array{image: ?string, label: ?string}>}
     */
    private function normalizeFeaturesSection(mixed $block): array
    {
        $title = null;
        $subtitle = null;
        $items = [];

        if (is_array($block)) {
            $title = $this->trimString($block['title'] ?? null);
            $subtitle = $this->trimString($block['subtitle'] ?? null);
            $itemsInput = $block['items'] ?? [];
            if (is_array($itemsInput)) {
                foreach (array_slice(array_values($itemsInput), 0, 3) as $row) {
                    if (! is_array($row)) {
                        $items[] = ['image' => null, 'label' => null];

                        continue;
                    }
                    $items[] = [
                        'image' => $this->normalizeHeroImagePath($row['image'] ?? null),
                        'label' => $this->trimString($row['label'] ?? null),
                    ];
                }
            }
        }

        while (count($items) < 3) {
            $items[] = ['image' => null, 'label' => null];
        }

        return [
            'title' => $title,
            'subtitle' => $subtitle,
            'items' => array_slice($items, 0, 3),
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function updateGuideSettings(SitePageLayout $layout, array $payload): SitePageLayout
    {
        $settings = [
            'featured_promos_section' => $this->normalizeSectionBlock($payload['featured_promos_section'] ?? []),
        ];

        $layout->guide_settings = $settings;
        $layout->save();

        return $layout;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function updateSearchResultSettings(SitePageLayout $layout, array $payload): SitePageLayout
    {
        $offersSections = $payload['offers_sections'] ?? [];
        if (! is_array($offersSections)) {
            $offersSections = [];
        }

        $settings = [
            'search_placeholder' => $this->trimString($payload['search_placeholder'] ?? null),
            'filter_category_id' => $this->normalizeNullableInt($payload['filter_category_id'] ?? null),
            'empty_title' => $this->trimString($payload['empty_title'] ?? null),
            'empty_subtitle' => $this->trimString($payload['empty_subtitle'] ?? null),
            'sort_options' => $this->normalizeSortOptions($payload['sort_options'] ?? []),
            'offers_sections' => [
                'featured_promos' => $this->normalizeTitleSubtitleBlock($offersSections['featured_promos'] ?? []),
                'coupons' => $this->normalizeSectionBlock($offersSections['coupons'] ?? []),
                'latest_promos' => $this->normalizePromoLandingSection($offersSections['latest_promos'] ?? []),
            ],
            'info_section' => $this->normalizeBlogSection($payload['info_section'] ?? []),
            'guide_section' => $this->normalizeBlogSection($payload['guide_section'] ?? []),
        ];

        $layout->search_result_settings = $settings;
        $layout->save();

        return $layout;
    }

    private function normalizeNullableInt(mixed $val): ?int
    {
        if ($val === null || $val === '') {
            return null;
        }
        $id = (int) $val;

        return $id > 0 ? $id : null;
    }

    /**
     * @param  mixed  $items
     * @return array<int, array{value: string, label: string}>
     */
    private function normalizeSortOptions(mixed $items): array
    {
        if (! is_array($items)) {
            return SitePageLayout::defaultSearchResultSettings()['sort_options'];
        }

        $normalized = [];
        foreach (array_values($items) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $value = $this->trimString($row['value'] ?? null);
            $label = $this->trimString($row['label'] ?? null);
            if ($value === null || $label === null) {
                continue;
            }
            $normalized[] = ['value' => $value, 'label' => $label];
        }

        return $normalized !== [] ? $normalized : SitePageLayout::defaultSearchResultSettings()['sort_options'];
    }

    /**
     * @param  mixed  $block
     * @return array{title: ?string, subtitle: ?string, see_more_label: ?string, see_more_url: ?string}
     */
    private function normalizeSectionBlock(mixed $block): array
    {
        if (! is_array($block)) {
            return [
                'title' => null,
                'subtitle' => null,
                'see_more_label' => null,
                'see_more_url' => null,
            ];
        }

        return [
            'title' => $this->trimString($block['title'] ?? null),
            'subtitle' => $this->trimString($block['subtitle'] ?? null),
            'see_more_label' => $this->trimString($block['see_more_label'] ?? null),
            'see_more_url' => $this->trimString($block['see_more_url'] ?? null),
        ];
    }

    private function trimString(mixed $val): ?string
    {
        if (! is_string($val)) {
            return null;
        }
        $t = trim($val);

        return $t === '' ? null : $t;
    }

    /**
     * @param  array<string, mixed>  $data  Validated notification request data
     */
    public function updateNotificationBar(SitePageLayout $layout, array $data): SitePageLayout
    {
        $slidesInput = $data['notification_slides'] ?? [];
        if (! is_array($slidesInput)) {
            $slidesInput = [];
        }
        $layout->notification_slides = $this->htmlSanitizer->sanitizeSlides($slidesInput);
        $layout->notification_bar_enabled = (bool) ($data['notification_bar_enabled'] ?? false);
        $layout->save();

        return $layout;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function updateCollaborationSettings(SitePageLayout $layout, array $payload): SitePageLayout
    {
        $hero = is_array($payload['hero'] ?? null) ? $payload['hero'] : [];
        $settings = [
            'hero' => [
                'heading_line1' => $this->trimString($hero['heading_line1'] ?? null),
                'heading_line2' => $this->trimString($hero['heading_line2'] ?? null),
                'tagline'       => $this->trimString($hero['tagline'] ?? null),
                'image_path'    => $this->normalizeHeroImagePath($hero['image_path'] ?? null),
            ],
            'collaboration_tabs' => $this->normalizeCollaborationTabs($payload['collaboration_tabs'] ?? []),
            'merchant_section'   => $this->normalizeMerchantSection($payload['merchant_section'] ?? []),
            'faq_section'        => $this->normalizeCollaborationFaqSection($payload['faq_section'] ?? []),
        ];

        $layout->collaboration_settings = $settings;
        $layout->save();

        return $layout;
    }

    /**
     * @param  mixed  $tabs
     * @return array<int, array<string, mixed>>
     */
    private function normalizeCollaborationTabs(mixed $tabs): array
    {
        if (! is_array($tabs)) {
            return [];
        }

        $result = [];
        foreach (array_values($tabs) as $tab) {
            if (! is_array($tab)) {
                continue;
            }
            $items = [];
            $rawItems = $tab['items'] ?? [];
            if (is_array($rawItems)) {
                foreach (array_values($rawItems) as $item) {
                    if (! is_array($item)) {
                        continue;
                    }
                    $items[] = [
                        'title'          => $this->trimString($item['title'] ?? null),
                        'image_path'     => $this->normalizeHeroImagePath($item['image_path'] ?? null),
                        'contact_url'    => $this->trimString($item['contact_url'] ?? null),
                        'download_label' => $this->trimString($item['download_label'] ?? null),
                        'download_url'   => $this->trimString($item['download_url'] ?? null),
                    ];
                }
            }
            $result[] = [
                'label' => $this->trimString($tab['label'] ?? null),
                'items' => $items,
            ];
        }

        return $result;
    }

    /**
     * @param  mixed  $section
     * @return array<string, mixed>
     */
    private function normalizeMerchantSection(mixed $section): array
    {
        if (! is_array($section)) {
            $section = [];
        }

        return [
            'title'      => $this->trimString($section['title'] ?? null),
            'subtitle'   => $this->trimString($section['subtitle'] ?? null),
            'image_path' => $this->normalizeHeroImagePath($section['image_path'] ?? null),
            'cta_label'  => $this->trimString($section['cta_label'] ?? null),
            'cta_url'    => $this->trimString($section['cta_url'] ?? null),
        ];
    }

    /**
     * @param  mixed  $section
     * @return array<string, mixed>
     */
    private function normalizeCollaborationFaqSection(mixed $section): array
    {
        if (! is_array($section)) {
            $section = [];
        }

        $items = [];
        $rawItems = $section['items'] ?? [];
        if (is_array($rawItems)) {
            foreach (array_values($rawItems) as $item) {
                if (! is_array($item)) {
                    continue;
                }
                $images = [];
                $rawImages = $item['images'] ?? [];
                if (is_array($rawImages)) {
                    foreach ($rawImages as $img) {
                        $p = $this->normalizeHeroImagePath($img);
                        if ($p !== null) {
                            $images[] = $p;
                        }
                    }
                }
                $items[] = [
                    'question' => $this->trimString($item['question'] ?? null),
                    'answer'   => $this->trimString($item['answer'] ?? null),
                    'images'   => $images,
                ];
            }
        }

        return [
            'title'          => $this->trimString($section['title'] ?? null),
            'see_more_label' => $this->trimString($section['see_more_label'] ?? null),
            'see_more_url'   => $this->trimString($section['see_more_url'] ?? null),
            'items'          => $items,
        ];
    }

    private function deleteStoredBannerIfLocal(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
