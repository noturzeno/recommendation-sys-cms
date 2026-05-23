<?php

namespace App\Http\Resources\Shop;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/** @mixin Shop */
class ShopCardResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $gallery = $this->whenLoaded('gallery', fn () => $this->gallery->first());
        $imagePath = $gallery?->image_url;
        $cardImageUrl = null;
        if (is_string($imagePath) && $imagePath !== '') {
            $cardImageUrl = str_starts_with($imagePath, 'http')
                ? $imagePath
                : Storage::disk('public')->url($imagePath);
        }

        $promoHighlights = array_values(array_filter([
            $this->promo_highlight,
            $this->promo_highlight_2,
        ], fn ($line) => is_string($line) && trim($line) !== ''));

        $categoryTags = $this->whenLoaded('filterOptions', function () {
            $tags = $this->filterOptions->pluck('label')->filter()->values()->all();
            if ($tags !== []) {
                return $tags;
            }

            if ($this->relationLoaded('category') && $this->category) {
                return [$this->category->label];
            }

            return [];
        }, []);

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->label,
            'card_image_url' => $cardImageUrl,
            'card_badge' => $this->card_badge,
            'promo_highlights' => $promoHighlights,
            'category_tags' => $categoryTags,
            'category_tags_display' => is_array($categoryTags)
                ? implode(' • ', $categoryTags)
                : '',
            'primary_category' => $this->whenLoaded('category', fn () => $this->category ? [
                'id' => $this->category->id,
                'label' => $this->category->label,
                'label_tc' => $this->category->label_tc ?: $this->category->label,
                'parent_id' => $this->category->parent_id,
            ] : null),
            'sub_categories' => $this->whenLoaded('categories', fn () => $this->categories->map(fn ($cat) => [
                'id' => $cat->id,
                'label' => $cat->label,
                'label_tc' => $cat->label_tc ?: $cat->label,
            ])->values()->all()),
            'is_recommended' => (bool) $this->is_recommended,
            'is_sponsored' => (bool) $this->is_sponsored,
            'listing_sort_order' => (int) $this->listing_sort_order,
        ];
    }
}
