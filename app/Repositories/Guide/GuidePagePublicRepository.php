<?php

namespace App\Repositories\Guide;

use App\Models\ShopPromotion;
use App\Models\SitePageLayout;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class GuidePagePublicRepository
{
    /**
     * @return array<string, mixed>
     */
    public function pagePayload(): array
    {
        $layout = SitePageLayout::forPageKey('guide');
        $settings = $layout->guide_settings;
        if (! is_array($settings)) {
            $settings = SitePageLayout::defaultGuideSettings();
        }
        $settings = array_merge(SitePageLayout::defaultGuideSettings(), $settings);
        $featuredSection = is_array($settings['featured_promos_section'] ?? null)
            ? $settings['featured_promos_section']
            : SitePageLayout::defaultGuideSettings()['featured_promos_section'];

        return [
            'hero' => [
                'title' => $layout->top_banner_alt_text ?: 'xBirds 專屬攻略',
                'banner' => [
                    'desktop' => $this->resolveAssetUrl($layout->top_banner_image_path),
                    'tablet' => $this->resolveAssetUrl($layout->top_banner_tablet_image_path),
                    'mobile' => $this->resolveAssetUrl($layout->top_banner_mobile_image_path),
                    'alt' => $layout->top_banner_alt_text,
                    'link_url' => $layout->top_banner_link_url,
                    'link_new_tab' => (bool) $layout->top_banner_link_new_tab,
                ],
            ],
            'featured_promos_section' => [
                'title' => $featuredSection['title'] ?? '精選優惠',
                'subtitle' => $featuredSection['subtitle'] ?? null,
                'see_more_label' => $featuredSection['see_more_label'] ?? '查看更多',
                'see_more_url' => $featuredSection['see_more_url'] ?? '/coupons',
            ],
            'featured_promotions' => $this->featuredPromotions(),
            'ad_placements' => [
                'inline' => 'guide_inline_banner',
                'leaderboard' => 'guide_leaderboard',
                'footer' => 'guide_footer_banner',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function featuredPromotions(): array
    {
        $promotions = ShopPromotion::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>', now());
            })
            ->whereHas('shop', fn ($query) => $query->where('is_active', true))
            ->with(['shop:id,slug,label'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(24)
            ->get();

        return $this->transformPromotions($promotions);
    }

    /**
     * @param  Collection<int, ShopPromotion>  $promotions
     * @return array<int, array<string, mixed>>
     */
    private function transformPromotions(Collection $promotions): array
    {
        return $promotions->map(function (ShopPromotion $promotion): array {
            return [
                'id' => $promotion->id,
                'title' => $promotion->title,
                'banner_url' => $this->resolveAssetUrl($promotion->banner_url),
                'expiry_date' => $promotion->expiry_date?->toIso8601String(),
                'sort_order' => (int) $promotion->sort_order,
                'shop' => $promotion->shop ? [
                    'id' => $promotion->shop->id,
                    'slug' => $promotion->shop->slug,
                    'label' => $promotion->shop->label,
                ] : null,
            ];
        })->values()->all();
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
