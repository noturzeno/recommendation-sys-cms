<?php

namespace App\Repositories\Home;

use App\Http\Resources\Blog\BlogPostCardResource;
use App\Http\Resources\Shop\ShopCardResource;
use App\Models\BlogPost;
use App\Models\PromotionLandingPage;
use App\Models\Region;
use App\Models\Shop;
use App\Models\SimpleCoupon;
use App\Models\SitePageLayout;
use App\Services\Home\HomeTopRankingResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class HomePagePublicRepository
{
    public function __construct(
        private HomeTopRankingResolver $topRankingResolver
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function pagePayload(): array
    {
        $layout = SitePageLayout::forPageKey('home');
        $settings = $layout->home_settings;
        if (! is_array($settings)) {
            $settings = SitePageLayout::defaultHomeSettings();
        }
        $settings = array_replace_recursive(SitePageLayout::defaultHomeSettings(), $settings);

        $carousel = $layout->home_category_carousel;
        if (! is_array($carousel)) {
            $carousel = SitePageLayout::defaultHomeCategoryCarousel();
        }
        $carousel = array_merge(SitePageLayout::defaultHomeCategoryCarousel(), $carousel);

        return [
            'top_banner' => [
                'desktop' => $this->resolveAssetUrl($layout->top_banner_image_path),
                'tablet' => $this->resolveAssetUrl($layout->top_banner_tablet_image_path),
                'mobile' => $this->resolveAssetUrl($layout->top_banner_mobile_image_path),
                'alt' => $layout->top_banner_alt_text,
                'link_url' => $layout->top_banner_link_url,
                'link_new_tab' => (bool) $layout->top_banner_link_new_tab,
            ],
            'notification_bar' => [
                'enabled' => (bool) $layout->notification_bar_enabled,
                'slides' => is_array($layout->notification_slides) ? $layout->notification_slides : [],
            ],
            'hero_slides' => $this->transformHeroSlides($layout->hero_slides),
            'category_carousel' => [
                'title' => $carousel['title'] ?? null,
                'subtitle' => $carousel['subtitle'] ?? null,
                'items' => $this->transformCategoryCarouselItems($carousel['items'] ?? []),
            ],
            'featured_promos_section' => $this->buildPromoSection($settings['featured_promos_section'] ?? []),
            'coupons_section' => $this->buildCouponsSection($settings['coupons_section'] ?? []),
            'top_ranking_section' => $this->buildTopRankingSection($settings['top_ranking_section'] ?? []),
            'info_section' => $this->buildBlogSection($settings['info_section'] ?? []),
            'latest_promos_section' => $this->buildPromoSection($settings['latest_promos_section'] ?? []),
            'guide_section' => $this->buildBlogSection($settings['guide_section'] ?? []),
            'popular_locations_section' => $this->buildPopularLocationsSection($settings['popular_locations_section'] ?? []),
            'features_section' => $this->buildFeaturesSection($settings['features_section'] ?? []),
            'ad_placements' => [
                'primary' => 'homepage_primary',
                'secondary' => 'homepage_secondary',
                'inline_1' => 'homepage_inline_banner_1',
                'inline_2' => 'homepage_inline_banner_2',
                'inline_3' => 'homepage_inline_banner_3',
                'gdn_1' => 'homepage_gdn_1',
                'gdn_2' => 'homepage_gdn_2',
                'gdn_3' => 'homepage_gdn_3',
                'sidebar_floating' => 'homepage_sidebar_floating',
            ],
        ];
    }

    /**
     * @param  mixed  $slides
     * @return array<int, array<string, mixed>>
     */
    private function transformHeroSlides(mixed $slides): array
    {
        if (! is_array($slides)) {
            return [];
        }

        $result = [];
        foreach (array_values($slides) as $slide) {
            if (! is_array($slide)) {
                continue;
            }
            $result[] = [
                'image_desktop' => $this->resolveAssetUrl($slide['image_desktop'] ?? null),
                'image_tablet' => $this->resolveAssetUrl($slide['image_tablet'] ?? null),
                'image_mobile' => $this->resolveAssetUrl($slide['image_mobile'] ?? null),
                'link_url' => $slide['link_url'] ?? null,
                'link_new_tab' => (bool) ($slide['link_new_tab'] ?? false),
                'alt' => $slide['alt'] ?? null,
            ];
        }

        return $result;
    }

    /**
     * @param  mixed  $items
     * @return array<int, array<string, mixed>>
     */
    private function transformCategoryCarouselItems(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $result = [];
        foreach (array_values($items) as $item) {
            if (! is_array($item)) {
                continue;
            }
            $result[] = [
                'image' => $this->resolveAssetUrl($item['image'] ?? null),
                'overlay_text' => $item['overlay_text'] ?? null,
                'link_url' => $item['link_url'] ?? null,
                'link_new_tab' => (bool) ($item['link_new_tab'] ?? false),
            ];
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>
     */
    private function buildPromoSection(array $section): array
    {
        $items = $this->resolvePromotionLandingItems($section['items'] ?? []);

        return [
            'title' => $section['title'] ?? null,
            'subtitle' => $section['subtitle'] ?? null,
            'items' => $items,
        ];
    }

    /**
     * @param  mixed  $itemsInput
     * @return array<int, array<string, mixed>>
     */
    private function resolvePromotionLandingItems(mixed $itemsInput): array
    {
        if (! is_array($itemsInput) || $itemsInput === []) {
            return [];
        }

        $orderedIds = [];
        foreach (array_values($itemsInput) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $id = (int) ($row['promotion_landing_page_id'] ?? 0);
            if ($id > 0) {
                $orderedIds[] = $id;
            }
        }

        if ($orderedIds === []) {
            return [];
        }

        $pages = PromotionLandingPage::query()
            ->published()
            ->whereIn('id', $orderedIds)
            ->get()
            ->keyBy('id');

        $result = [];
        foreach ($orderedIds as $id) {
            $page = $pages->get($id);
            if (! $page) {
                continue;
            }
            $result[] = [
                'id' => $page->id,
                'slug' => $page->slug,
                'title' => $page->title,
                'card_image_url' => $this->resolvePromotionCardImage($page),
                'card_alt_text' => $page->card_alt_text,
                'url' => '/promotions/'.$page->slug,
            ];
        }

        return $result;
    }

    private function resolvePromotionCardImage(PromotionLandingPage $page): ?string
    {
        if (is_string($page->card_image_url) && trim($page->card_image_url) !== '') {
            return $this->resolveAssetUrl($page->card_image_url);
        }

        $blocks = $page->blocks;
        if (! is_array($blocks)) {
            return null;
        }

        foreach ($blocks as $block) {
            if (! is_array($block)) {
                continue;
            }
            $type = $block['type'] ?? null;
            if (! in_array($type, ['hero', 'banner'], true)) {
                continue;
            }
            foreach (['image_desktop', 'image', 'image_url', 'desktop', 'mobile', 'tablet'] as $key) {
                $path = $block[$key] ?? ($block['images'][$key] ?? null);
                if (is_string($path) && trim($path) !== '') {
                    return $this->resolveAssetUrl($path);
                }
            }
            if (isset($block['images']) && is_array($block['images'])) {
                foreach ($block['images'] as $img) {
                    if (is_string($img) && trim($img) !== '') {
                        return $this->resolveAssetUrl($img);
                    }
                }
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>
     */
    private function buildCouponsSection(array $section): array
    {
        $coupons = SimpleCoupon::query()
            ->where('status', SimpleCoupon::STATUS_PUBLISHED)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->orderBy('sort_order')
            ->orderByDesc('hit_score')
            ->limit(24)
            ->get();

        return [
            'title' => $section['title'] ?? null,
            'subtitle' => $section['subtitle'] ?? null,
            'see_more_label' => $section['see_more_label'] ?? '查看更多',
            'see_more_url' => $section['see_more_url'] ?? '/coupons',
            'items' => $coupons->map(fn (SimpleCoupon $coupon) => [
                'id' => $coupon->id,
                'slug' => $coupon->slug,
                'title' => $coupon->title,
                'brand_name' => $coupon->brand_name,
                'short_description' => $coupon->short_description,
                'thumbnail_url' => $this->resolveAssetUrl($coupon->thumbnail_image),
                'detail_url' => $coupon->detail_url,
                'cta_type' => $coupon->cta_type,
                'cta_label' => $coupon->displayCtaLabel(),
                'is_featured' => (bool) $coupon->is_featured,
            ])->values()->all(),
        ];
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>
     */
    private function buildTopRankingSection(array $section): array
    {
        return [
            'title' => $section['title'] ?? null,
            'subtitle' => $section['subtitle'] ?? null,
            'categories' => $this->topRankingResolver->resolveCategoriesWithTopShops(),
        ];
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>
     */
    private function buildBlogSection(array $section): array
    {
        $limit = isset($section['limit']) ? max(1, min(24, (int) $section['limit'])) : 12;
        $pinnedIds = is_array($section['pinned_post_ids'] ?? null) ? $section['pinned_post_ids'] : [];
        $pinnedIds = array_values(array_filter(array_map('intval', $pinnedIds)));

        $posts = collect();
        if ($pinnedIds !== []) {
            $pinned = BlogPost::query()
                ->where('status', BlogPost::STATUS_PUBLISHED)
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->whereIn('id', $pinnedIds)
                ->with(['category:id,name_en,slug', 'primaryCategory:id,label', 'categories:id,label', 'tags:id,name'])
                ->get()
                ->keyBy('id');
            foreach ($pinnedIds as $id) {
                if ($pinned->has($id)) {
                    $posts->push($pinned->get($id));
                }
            }
        }

        if ($posts->count() < $limit) {
            $query = BlogPost::query()
                ->where('status', BlogPost::STATUS_PUBLISHED)
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->with(['category:id,name_en,slug', 'primaryCategory:id,label', 'categories:id,label', 'tags:id,name'])
                ->orderByDesc('sort_order')
                ->orderByDesc('published_at');

            if ($pinnedIds !== []) {
                $query->whereNotIn('id', $pinnedIds);
            }
            if (! empty($section['blog_category_id'])) {
                $query->where('blog_category_id', (int) $section['blog_category_id']);
            }

            $remaining = $limit - $posts->count();
            $posts = $posts->merge($query->limit($remaining)->get());
        }

        $request = Request::create('/');

        return [
            'title' => $section['title'] ?? null,
            'subtitle' => $section['subtitle'] ?? null,
            'see_more_label' => $section['see_more_label'] ?? '查看更多',
            'see_more_url' => $section['see_more_url'] ?? '/blog',
            'items' => BlogPostCardResource::collection($posts->take($limit))->toArray($request),
        ];
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>
     */
    private function buildPopularLocationsSection(array $section): array
    {
        $regionsConfig = is_array($section['regions'] ?? null) ? $section['regions'] : [];
        $shopsByRegion = is_array($section['shops_by_region'] ?? null) ? $section['shops_by_region'] : [];

        if ($regionsConfig === []) {
            $regionsConfig = Region::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Region $region, int $idx) => [
                    'region_id' => $region->id,
                    'is_visible' => true,
                    'sort_order' => $idx,
                    'label_override' => null,
                ])
                ->all();
        }

        $visibleRegions = collect($regionsConfig)
            ->filter(fn ($row) => is_array($row) && ($row['is_visible'] ?? true))
            ->sortBy('sort_order')
            ->values();

        $regionIds = $visibleRegions->pluck('region_id')->filter()->map(fn ($id) => (int) $id)->all();
        $regionModels = Region::query()->whereIn('id', $regionIds)->get()->keyBy('id');

        $regionsOut = [];
        $cardsByRegion = [];

        foreach ($visibleRegions as $row) {
            $regionId = (int) ($row['region_id'] ?? 0);
            if ($regionId <= 0) {
                continue;
            }
            $region = $regionModels->get($regionId);
            $regionsOut[] = [
                'id' => $regionId,
                'label' => $row['label_override'] ?? $region?->name,
                'slug' => $region?->slug,
            ];

            $shopRows = $shopsByRegion[(string) $regionId] ?? $shopsByRegion[$regionId] ?? [];
            $cardsByRegion[(string) $regionId] = $this->resolvePopularLocationCards($shopRows);
        }

        return [
            'title' => $section['title'] ?? null,
            'subtitle' => $section['subtitle'] ?? null,
            'regions' => $regionsOut,
            'cards_by_region' => $cardsByRegion,
        ];
    }

    /**
     * @param  mixed  $shopRows
     * @return array<int, array<string, mixed>>
     */
    private function resolvePopularLocationCards(mixed $shopRows): array
    {
        if (! is_array($shopRows) || $shopRows === []) {
            return [];
        }

        $orderedIds = [];
        foreach (array_values($shopRows) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $id = (int) ($row['shop_id'] ?? 0);
            if ($id > 0) {
                $orderedIds[] = $id;
            }
        }

        if ($orderedIds === []) {
            return [];
        }

        $shops = Shop::query()
            ->where('is_active', true)
            ->whereIn('id', $orderedIds)
            ->with(['gallery', 'category', 'categories', 'filterOptions', 'branches'])
            ->get()
            ->keyBy('id');

        $request = Request::create('/');
        $result = [];

        foreach ($orderedIds as $shopId) {
            $shop = $shops->get($shopId);
            if (! $shop) {
                continue;
            }
            $card = (new ShopCardResource($shop))->toArray($request);
            $tags = is_array($card['category_tags'] ?? null) ? $card['category_tags'] : [];
            $displayTags = array_slice($tags, 0, 2);
            $tagsDisplay = implode(' • ', $displayTags);
            if (count($tags) > 2) {
                $tagsDisplay .= '...';
            }

            $result[] = array_merge($card, [
                'category_tags_display' => $tagsDisplay,
                'location_label' => $this->resolveShopLocationLabel($shop),
            ]);
        }

        return $result;
    }

    private function resolveShopLocationLabel(Shop $shop): ?string
    {
        $branch = $shop->relationLoaded('branches') ? $shop->branches->first() : null;
        if ($branch && is_string($branch->label) && trim($branch->label) !== '') {
            return trim($branch->label);
        }

        if (is_string($shop->address) && trim($shop->address) !== '') {
            return trim($shop->address);
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>
     */
    private function buildFeaturesSection(array $section): array
    {
        $items = is_array($section['items'] ?? null) ? $section['items'] : [];
        $out = [];
        foreach (array_slice(array_values($items), 0, 3) as $item) {
            if (! is_array($item)) {
                $out[] = ['image_url' => null, 'label' => null];

                continue;
            }
            $out[] = [
                'image_url' => $this->resolveAssetUrl($item['image'] ?? null),
                'label' => $item['label'] ?? null,
            ];
        }

        while (count($out) < 3) {
            $out[] = ['image_url' => null, 'label' => null];
        }

        return [
            'title' => $section['title'] ?? null,
            'subtitle' => $section['subtitle'] ?? null,
            'items' => $out,
        ];
    }

    private function resolveAssetUrl(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
