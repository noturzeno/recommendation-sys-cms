<?php

namespace App\Http\Resources\Shop;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShopDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var array{shop: Shop, gallery: array<int, mixed>, promo_highlights: array<int, string>, category_tags: array<int, string>, tabs: array<int, mixed>, products_tab: array<string, mixed>, offers_tab: array<string, mixed>, info_tab: array<string, mixed>, sidebar: array<string, mixed>, coupons_carousel: array<int, mixed>, related_shops: mixed, related_posts: array<int, mixed>, ad_placements: array<string, string>, disclaimer: string} $payload */
        $payload = $this->resource;
        $shop = $payload['shop'];

        return [
            'id' => $shop->id,
            'slug' => $shop->slug,
            'title' => $shop->label,
            'subtitle' => $shop->label_en,
            'rating_avg' => $shop->rating_avg !== null ? (float) $shop->rating_avg : null,
            'reviews_count' => (int) ($shop->reviews_count ?? 0),
            'card_badge' => $shop->card_badge,
            'promo_highlights' => $payload['promo_highlights'],
            'category_tags' => $payload['category_tags'],
            'primary_category' => $shop->category ? [
                'id' => $shop->category->id,
                'label' => $shop->category->label,
                'label_tc' => $shop->category->label_tc ?: $shop->category->label,
                'parent_id' => $shop->category->parent_id,
                'parent_label' => $shop->category->relationLoaded('parent') && $shop->category->parent
                    ? ($shop->category->parent->label_tc ?: $shop->category->parent->label)
                    : null,
            ] : null,
            'sub_categories' => $shop->categories->map(fn ($cat) => [
                'id' => $cat->id,
                'label' => $cat->label,
                'label_tc' => $cat->label_tc ?: $cat->label,
            ])->values()->all(),
            'gallery' => $payload['gallery'],
            'tabs' => $payload['tabs'],
            'products_tab' => $payload['products_tab'],
            'offers_tab' => $payload['offers_tab'],
            'info_tab' => $payload['info_tab'],
            'sidebar' => $payload['sidebar'],
            'coupons_carousel' => $payload['coupons_carousel'],
            'related_shops' => ShopCardResource::collection($payload['related_shops']),
            'related_posts' => $payload['related_posts'],
            'ad_placements' => $payload['ad_placements'],
            'disclaimer' => $payload['disclaimer'],
        ];
    }
}
