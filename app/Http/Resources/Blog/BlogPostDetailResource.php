<?php

namespace App\Http\Resources\Blog;

use App\Models\BlogPost;
use App\Models\SimpleCoupon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin BlogPost */
class BlogPostDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->query('locale', app()->getLocale());
        $tags = $this->whenLoaded('tags', fn () => $this->tags->pluck('name')->values()->all(), []);
        $promoHighlights = $this->promoHighlightsList();
        $showPromotion = $this->showPromotionHeader();

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->titleForLocale($locale),
            'excerpt' => $this->excerptForLocale($locale),
            'content_html' => $this->contentForLocale($locale),
            'card_image_url' => $this->image_url,
            'hero_image_url' => $this->featured_image_url,
            'published_at' => $this->published_at?->toIso8601String(),
            'blog_category' => $this->whenLoaded('category', fn () => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name_en,
                'slug' => $this->category->slug,
            ] : null),
            'primary_category' => $this->whenLoaded('primaryCategory', fn () => $this->primaryCategory ? [
                'id' => $this->primaryCategory->id,
                'label' => $this->primaryCategory->label,
            ] : null),
            'categories' => $this->whenLoaded('categories', fn () => $this->categories->map(fn ($cat) => [
                'id' => $cat->id,
                'label' => $cat->label,
            ])->values()->all()),
            'tags' => $tags,
            'show_promotion_header' => $showPromotion,
            'promo_highlights' => $showPromotion ? $promoHighlights : [],
            'badges' => [
                'show_deals_label' => $showPromotion && $this->showDealsLabel(),
                'is_sponsored' => (bool) $this->is_sponsored,
            ],
            'coupons' => $this->whenLoaded('simpleCoupons', fn () => $this->simpleCoupons->map(
                fn (SimpleCoupon $coupon) => [
                    'id' => $coupon->id,
                    'title' => $coupon->title,
                    'short_description' => $coupon->short_description,
                    'brand_name' => $coupon->brand_name,
                    'thumbnail_image' => $coupon->thumbnail_image,
                    'slug' => $coupon->slug,
                    'detail_url' => $coupon->detail_url,
                    'cta_type' => $coupon->cta_type,
                    'cta_label' => $coupon->displayCtaLabel(),
                    'expires_at' => $coupon->expires_at?->toIso8601String(),
                ]
            )->values()->all()),
            'sidebar' => $this->sidebarPayload($showPromotion),
            'meta' => [
                'title' => $locale === 'tc'
                    ? ($this->meta_title_tc ?: $this->meta_title_en)
                    : ($this->meta_title_en ?: $this->meta_title_tc),
                'description' => $locale === 'tc'
                    ? ($this->meta_description_tc ?: $this->meta_description_en)
                    : ($this->meta_description_en ?: $this->meta_description_tc),
                'image' => $this->meta_image,
            ],
            'views_count' => $this->views_count,
            'likes_count' => $this->likes_count,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function sidebarPayload(bool $showPromotion): array
    {
        $promoCard = null;
        if ($showPromotion) {
            $coupon = $this->relationLoaded('primarySimpleCoupon') && $this->primarySimpleCoupon
                ? $this->primarySimpleCoupon
                : ($this->relationLoaded('simpleCoupons') ? $this->simpleCoupons->first() : null);

            if ($coupon && $coupon->status === SimpleCoupon::STATUS_PUBLISHED) {
                $promoCard = [
                    'image_url' => $coupon->thumbnail_image,
                    'title' => $coupon->title,
                    'description' => $coupon->short_description,
                    'cta_label' => $coupon->displayCtaLabel(),
                    'cta_url' => $coupon->detail_url,
                    'slug' => $coupon->slug,
                ];
            }
        }

        $stores = [];
        if ($this->relationLoaded('shops')) {
            $stores = $this->shops->map(fn ($shop) => [
                'id' => $shop->id,
                'label' => $shop->label,
                'address' => $shop->address,
                'google_map_url' => $shop->google_map_url,
            ])->values()->all();
        } elseif ($this->relationLoaded('primaryShop') && $this->primaryShop) {
            $stores = [[
                'id' => $this->primaryShop->id,
                'label' => $this->primaryShop->label,
                'address' => $this->primaryShop->address,
                'google_map_url' => $this->primaryShop->google_map_url,
            ]];
        }

        return [
            'promo_card' => $promoCard,
            'stores' => $stores,
        ];
    }
}
