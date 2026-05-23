<?php

namespace App\Repositories\Search;

use App\Models\PromotionLandingPage;
use App\Models\ShopPromotion;
use App\Models\SimpleCoupon;
use App\Models\SitePageLayout;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class SearchOffersPublicRepository
{
    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function pagePayload(array $filters, array $settings): array
    {
        $offersSections = is_array($settings['offers_sections'] ?? null)
            ? $settings['offers_sections']
            : SitePageLayout::defaultSearchResultSettings()['offers_sections'];

        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = min(max((int) ($filters['per_page'] ?? 12), 1), 48);

        $featuredConfig = is_array($offersSections['featured_promos'] ?? null)
            ? $offersSections['featured_promos']
            : [];
        $couponsConfig = is_array($offersSections['coupons'] ?? null)
            ? $offersSections['coupons']
            : [];
        $latestConfig = is_array($offersSections['latest_promos'] ?? null)
            ? $offersSections['latest_promos']
            : [];

        return [
            'featured_promos_section' => array_merge(
                $this->sectionHeader($featuredConfig, null, null),
                ['items' => $this->featuredPromotions($filters, $page, min($perPage, 9))]
            ),
            'coupons_section' => array_merge(
                $this->sectionHeader($couponsConfig, '/coupons', '查看更多'),
                ['items' => $this->coupons($filters, $page, min($perPage, 15))]
            ),
            'latest_promos_section' => array_merge(
                $this->sectionHeader($latestConfig, '/coupons', '查看更多'),
                ['items' => $this->latestPromos($latestConfig, $filters, $page, min($perPage, 8))],
            ),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    private function featuredPromotions(array $filters, int $page, int $perPage): array
    {
        $query = ShopPromotion::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expiry_date')->orWhere('expiry_date', '>', now());
            })
            ->whereHas('shop', function (Builder $shopQuery) use ($filters) {
                $shopQuery->where('is_active', true);
                $this->applyShopFilters($shopQuery, $filters);
            })
            ->with(['shop:id,slug,label']);

        $this->applyPromotionSort($query, $filters);

        $offset = ($page - 1) * $perPage;

        return $query->skip($offset)->take($perPage)->get()->map(function (ShopPromotion $promotion): array {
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

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    private function coupons(array $filters, int $page, int $perPage): array
    {
        $query = SimpleCoupon::query()
            ->where('status', SimpleCoupon::STATUS_PUBLISHED)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });

        $this->applyCouponFilters($query, $filters);
        $this->applyCouponSort($query, $filters);

        $offset = ($page - 1) * $perPage;

        return $query->skip($offset)->take($perPage)->get()->map(fn (SimpleCoupon $coupon) => [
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
        ])->values()->all();
    }

    /**
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    private function latestPromos(array $config, array $filters, int $page, int $perPage): array
    {
        $items = is_array($config['items'] ?? null) ? $config['items'] : [];
        $orderedIds = [];
        foreach ($items as $row) {
            if (! is_array($row)) {
                continue;
            }
            $id = (int) ($row['promotion_landing_page_id'] ?? 0);
            if ($id > 0) {
                $orderedIds[] = $id;
            }
        }

        $search = trim((string) ($filters['search'] ?? ''));

        if ($orderedIds === []) {
            $query = PromotionLandingPage::query()->published()->orderByDesc('published_at');
            if ($search !== '') {
                $term = '%'.$search.'%';
                $query->where('title', 'like', $term);
            }
            $offset = ($page - 1) * $perPage;

            return $query->skip($offset)->take($perPage)->get()
                ->map(fn (PromotionLandingPage $page) => $this->transformLandingPage($page))
                ->values()
                ->all();
        }

        $pages = PromotionLandingPage::query()
            ->published()
            ->whereIn('id', $orderedIds)
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.$search.'%'))
            ->get()
            ->keyBy('id');

        $result = [];
        foreach ($orderedIds as $id) {
            $landing = $pages->get($id);
            if ($landing) {
                $result[] = $this->transformLandingPage($landing);
            }
        }

        $offset = ($page - 1) * $perPage;

        return array_slice($result, $offset, $perPage);
    }

    /**
     * @param  array<string, mixed>  $config
     * @return array{title: ?string, subtitle: ?string, see_more_label: ?string, see_more_url: ?string}
     */
    private function sectionHeader(array $config, ?string $defaultUrl, ?string $defaultLabel): array
    {
        return [
            'title' => $config['title'] ?? null,
            'subtitle' => $config['subtitle'] ?? null,
            'see_more_label' => $config['see_more_label'] ?? $defaultLabel,
            'see_more_url' => $config['see_more_url'] ?? $defaultUrl,
        ];
    }

    /**
     * @param  Builder<\App\Models\Shop>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyShopFilters(Builder $query, array $filters): void
    {
        $rootCategoryId = isset($filters['root_category_id']) ? (int) $filters['root_category_id'] : 0;
        if ($rootCategoryId > 0) {
            $query->where(function (Builder $q) use ($rootCategoryId) {
                $q->where('category_id', $rootCategoryId)
                    ->orWhereHas('category', fn (Builder $c) => $c->where('parent_id', $rootCategoryId))
                    ->orWhereHas('categories', function (Builder $c) use ($rootCategoryId) {
                        $c->where('categories.id', $rootCategoryId)
                            ->orWhere('categories.parent_id', $rootCategoryId);
                    });
            });
        }

        $optionIds = $this->normalizeOptionIds($filters);
        if ($optionIds !== []) {
            $query->whereHas('filterOptions', fn (Builder $q) => $q->whereIn('category_filter_options.id', $optionIds));
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('label', 'like', $term)
                    ->orWhere('promo_highlight', 'like', $term)
                    ->orWhere('promo_highlight_2', 'like', $term);
            });
        }
    }

    /**
     * @param  Builder<SimpleCoupon>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyCouponFilters(Builder $query, array $filters): void
    {
        $rootCategoryId = isset($filters['root_category_id']) ? (int) $filters['root_category_id'] : 0;
        if ($rootCategoryId > 0) {
            $query->whereHas('categories', function (Builder $q) use ($rootCategoryId) {
                $q->where('categories.id', $rootCategoryId)
                    ->orWhere('categories.parent_id', $rootCategoryId);
            });
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('brand_name', 'like', $term)
                    ->orWhere('short_description', 'like', $term);
            });
        }
    }

    /**
     * @param  Builder<ShopPromotion>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyPromotionSort(Builder $query, array $filters): void
    {
        $sort = (string) ($filters['sort'] ?? 'popular');
        match ($sort) {
            'ranking' => $query->orderBy('sort_order')->orderByDesc('id'),
            'newest' => $query->orderByDesc('created_at'),
            default => $query->orderBy('sort_order')->orderByDesc('id'),
        };
    }

    /**
     * @param  Builder<SimpleCoupon>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyCouponSort(Builder $query, array $filters): void
    {
        $sort = (string) ($filters['sort'] ?? 'popular');
        match ($sort) {
            'ranking' => $query->orderBy('sort_order')->orderByDesc('hit_score'),
            'newest' => $query->orderByDesc('created_at'),
            default => $query->orderBy('sort_order')->orderByDesc('hit_score'),
        };
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, int>
     */
    private function normalizeOptionIds(array $filters): array
    {
        $optionIds = $filters['option_ids'] ?? $filters['option_id'] ?? null;
        if (is_string($optionIds)) {
            $optionIds = array_filter(array_map('intval', explode(',', $optionIds)));
        }
        if (! is_array($optionIds)) {
            return [];
        }

        return array_values(array_filter(array_map('intval', $optionIds)));
    }

    /**
     * @return array<string, mixed>
     */
    private function transformLandingPage(PromotionLandingPage $page): array
    {
        return [
            'id' => $page->id,
            'slug' => $page->slug,
            'title' => $page->title,
            'card_image_url' => $this->resolveAssetUrl($page->card_image_url),
            'card_alt_text' => $page->card_alt_text,
            'url' => '/promotions/'.$page->slug,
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
