<?php

namespace App\Repositories\Shop;

use App\Models\BlogPost;
use App\Models\Shop;
use App\Models\ShopGallery;
use App\Models\SimpleCoupon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class ShopDetailPublicRepository
{
    public function __construct(
        protected Shop $model
    ) {}

    public function findActiveBySlug(string $slug): ?Shop
    {
        return $this->model->newQuery()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'category:id,label,label_tc,parent_id',
                'category.parent:id,label,label_tc',
                'categories:id,label,label_tc',
                'filterOptions' => fn ($q) => $q->with(['categoryGroup:id,label,sort_order'])->orderBy('sort_order'),
                'gallery' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
                'promotions' => fn ($q) => $q->where('is_active', true)
                    ->where(fn ($inner) => $inner->whereNull('expiry_date')->orWhere('expiry_date', '>', now()))
                    ->orderBy('sort_order')
                    ->orderBy('id'),
                'products' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'),
                'branches' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'),
            ])
            ->withCount(['approvedReviews as reviews_count'])
            ->first();
    }

    /**
     * @return array<string, mixed>
     */
    public function detailPayload(Shop $shop): array
    {
        $categoryIds = collect([$shop->category_id])
            ->merge($shop->categories->pluck('id'))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $relatedShops = $this->relatedShops($shop);
        $coupons = $this->couponsForShop($categoryIds);
        $relatedPosts = $this->relatedBlogPosts($shop);

        return [
            'shop' => $shop,
            'gallery' => $this->transformGallery($shop->gallery),
            'promo_highlights' => $this->promoHighlights($shop),
            'category_tags' => $this->categoryTags($shop),
            'amenity_groups' => $this->groupedAmenities($shop),
            'tabs' => $this->tabDefinitions(),
            'products_tab' => $this->productsTabPayload($shop),
            'offers_tab' => $this->offersTabPayload($shop),
            'info_tab' => $this->infoTabPayload($shop),
            'sidebar' => $this->sidebarPayload($shop),
            'coupons_carousel' => $coupons,
            'related_shops' => $relatedShops,
            'related_posts' => $relatedPosts,
            'ad_placements' => [
                'sidebar_top' => 'shop_detail_sidebar_top',
                'sidebar_mid' => 'shop_detail_sidebar_mid',
                'sidebar_bottom' => 'shop_detail_sidebar_bottom',
                'inline' => 'shop_detail_inline_leaderboard',
                'footer' => 'shop_detail_footer_banner',
            ],
            'disclaimer' => '資料只供參考，請與商戶確認詳情',
        ];
    }

    public function paginateReviews(Shop $shop, int $page = 1, int $perPage = 10): LengthAwarePaginator
    {
        return $shop->approvedReviews()
            ->with(['customer:id,name'])
            ->orderByDesc('created_at')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * @return Collection<int, Shop>
     */
    protected function relatedShops(Shop $shop, int $limit = 4): Collection
    {
        return $this->model->newQuery()
            ->where('is_active', true)
            ->where('id', '!=', $shop->id)
            ->when($shop->category_id, fn ($q) => $q->where('category_id', $shop->category_id))
            ->with([
                'category:id,label,label_tc,parent_id',
                'categories:id,label,label_tc',
                'filterOptions:id,label',
                'gallery' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')->limit(1),
            ])
            ->orderByDesc('listing_sort_order')
            ->orderBy('label')
            ->limit($limit)
            ->get();
    }

    /**
     * @param  array<int, int>  $categoryIds
     * @return array<int, array<string, mixed>>
     */
    protected function couponsForShop(array $categoryIds): array
    {
        if ($categoryIds === []) {
            return [];
        }

        return SimpleCoupon::query()
            ->where('status', SimpleCoupon::STATUS_PUBLISHED)
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $categoryIds))
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit(12)
            ->get()
            ->map(fn (SimpleCoupon $coupon) => [
                'id' => $coupon->id,
                'title' => $coupon->title,
                'short_description' => $coupon->short_description,
                'brand_name' => $coupon->brand_name,
                'thumbnail_image' => $this->resolveAssetUrl($coupon->thumbnail_image),
                'slug' => $coupon->slug,
                'detail_url' => $coupon->detail_url,
                'cta_type' => $coupon->cta_type,
                'cta_label' => $coupon->displayCtaLabel(),
                'expires_at' => $coupon->expires_at?->toIso8601String(),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function relatedBlogPosts(Shop $shop): array
    {
        return BlogPost::query()
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('status', BlogPost::STATUS_PUBLISHED)
            ->whereHas('shops', fn ($q) => $q->where('shops.id', $shop->id))
            ->with(['category:id,name_en,slug', 'primaryCategory:id,label'])
            ->orderByDesc('published_at')
            ->limit(4)
            ->get()
            ->map(fn (BlogPost $post) => [
                'id' => $post->id,
                'slug' => $post->slug,
                'title' => $post->title_tc ?: $post->title_en,
                'card_image_url' => $post->image_url,
                'published_at' => $post->published_at?->toIso8601String(),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{key: string, label: string}>
     */
    protected function tabDefinitions(): array
    {
        return [
            ['key' => 'products', 'label' => '商品'],
            ['key' => 'offers', 'label' => '優惠及獎賞'],
            ['key' => 'info', 'label' => '商戶資訊'],
            ['key' => 'reviews', 'label' => '評論'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function productsTabPayload(Shop $shop): array
    {
        $amenityGroups = $this->groupedAmenities($shop);

        return [
            'sections' => array_values(array_filter([
                $this->textSection('intro', '簡介', $shop->description),
                $this->textSection('highlights', '特色', $shop->content_activities),
                $this->listSection('facilities', '設施', $amenityGroups['facilities'] ?? []),
                $this->listSection('services', '服務', $amenityGroups['services'] ?? []),
            ])),
            'products' => $shop->products->map(fn ($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'image_url' => $this->resolveAssetUrl($product->image_url),
                'original_price' => $product->original_price !== null ? (float) $product->original_price : null,
                'promo_price' => $product->promo_price !== null ? (float) $product->promo_price : null,
                'cta_url' => $product->cta_url,
                'stock' => $product->stock,
                'sort_order' => (int) $product->sort_order,
            ])->values()->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function offersTabPayload(Shop $shop): array
    {
        return [
            'promotions' => $shop->promotions->map(fn ($promotion) => [
                'id' => $promotion->id,
                'title' => $promotion->title,
                'description' => $promotion->description,
                'cta_url' => $promotion->cta_url,
                'banner_url' => $this->resolveAssetUrl($promotion->banner_url),
                'expiry_date' => $promotion->expiry_date?->toIso8601String(),
                'sort_order' => (int) $promotion->sort_order,
            ])->values()->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function infoTabPayload(Shop $shop): array
    {
        return [
            'address' => $shop->address,
            'google_map_url' => $shop->google_map_url,
            'business_hours' => $shop->business_hours,
            'phone' => $shop->phone,
            'tips' => $shop->content_important_info,
            'more_info' => $shop->content_details,
            'price_range_display' => $shop->price_range_display,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function sidebarPayload(Shop $shop): array
    {
        $featuredProduct = $shop->products->first();
        $featuredPromotion = $shop->promotions->first();

        $featuredOffer = null;
        if ($featuredProduct) {
            $featuredOffer = [
                'type' => 'product',
                'image_url' => $this->resolveAssetUrl($featuredProduct->image_url) ?? $this->galleryCoverUrl($shop),
                'title' => $featuredProduct->name,
                'description' => $shop->price_range_display,
                'cta_label' => '按此前往購買',
                'cta_url' => $featuredProduct->cta_url,
                'original_price' => $featuredProduct->original_price !== null ? (float) $featuredProduct->original_price : null,
                'promo_price' => $featuredProduct->promo_price !== null ? (float) $featuredProduct->promo_price : null,
            ];
        } elseif ($featuredPromotion) {
            $featuredOffer = [
                'type' => 'promotion',
                'image_url' => $this->resolveAssetUrl($featuredPromotion->banner_url),
                'title' => $featuredPromotion->title,
                'description' => $featuredPromotion->description,
                'cta_label' => '按此前往購買',
                'cta_url' => $featuredPromotion->cta_url,
            ];
        }

        $branches = $this->branchList($shop);

        return [
            'featured_offer' => $featuredOffer,
            'branches' => $branches,
            'branches_total' => count($branches),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function branchList(Shop $shop): array
    {
        $primary = [
            'id' => $shop->id,
            'label' => $shop->label,
            'address' => $shop->address,
            'google_map_url' => $shop->google_map_url,
            'phone' => $shop->phone,
            'is_primary' => true,
        ];

        $additional = $shop->relationLoaded('branches')
            ? $shop->branches->map(fn ($branch) => [
                'id' => $branch->id,
                'label' => $branch->label,
                'address' => $branch->address,
                'google_map_url' => $branch->google_map_url,
                'phone' => $branch->phone,
                'is_primary' => false,
            ])->values()->all()
            : [];

        return array_merge([$primary], $additional);
    }

    /**
     * @return array<int, string>
     */
    protected function promoHighlights(Shop $shop): array
    {
        return array_values(array_filter([
            $shop->promo_highlight,
            $shop->promo_highlight_2,
        ], fn ($line) => is_string($line) && trim($line) !== ''));
    }

    /**
     * @return array<int, string>
     */
    protected function categoryTags(Shop $shop): array
    {
        $tags = $shop->filterOptions->pluck('label')->filter()->values()->all();
        if ($tags !== []) {
            return $tags;
        }

        if ($shop->category) {
            return [$shop->category->label_tc ?: $shop->category->label];
        }

        return [];
    }

    /**
     * @return array{facilities: array<int, string>, services: array<int, string>}
     */
    protected function groupedAmenities(Shop $shop): array
    {
        $facilities = [];
        $services = [];

        foreach ($shop->filterOptions as $option) {
            $groupLabel = strtolower((string) ($option->categoryGroup?->label ?? ''));
            $label = $option->label;
            if ($label === '') {
                continue;
            }

            if (str_contains($groupLabel, '服務') || str_contains($groupLabel, 'service')) {
                $services[] = $label;
            } else {
                $facilities[] = $label;
            }
        }

        return [
            'facilities' => array_values(array_unique($facilities)),
            'services' => array_values(array_unique($services)),
        ];
    }

    /**
     * @param  Collection<int, ShopGallery>  $gallery
     * @return array<int, array{id: int, image_url: ?string, sort_order: int}>
     */
    protected function transformGallery($gallery): array
    {
        return $gallery->map(fn ($item) => [
            'id' => $item->id,
            'image_url' => $this->resolveAssetUrl($item->image_url),
            'sort_order' => (int) $item->sort_order,
        ])->values()->all();
    }

    protected function galleryCoverUrl(Shop $shop): ?string
    {
        $first = $shop->gallery->first();

        return $first ? $this->resolveAssetUrl($first->image_url) : null;
    }

    /**
     * @return array{key: string, title: string, content: string}|null
     */
    protected function textSection(string $key, string $title, ?string $content): ?array
    {
        $content = is_string($content) ? trim($content) : '';
        if ($content === '') {
            return null;
        }

        return [
            'key' => $key,
            'title' => $title,
            'content' => $content,
        ];
    }

    /**
     * @param  array<int, string>  $items
     * @return array{key: string, title: string, items: array<int, string>}|null
     */
    protected function listSection(string $key, string $title, array $items): ?array
    {
        if ($items === []) {
            return null;
        }

        return [
            'key' => $key,
            'title' => $title,
            'items' => $items,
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
