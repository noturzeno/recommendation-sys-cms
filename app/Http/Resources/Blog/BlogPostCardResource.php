<?php

namespace App\Http\Resources\Blog;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin BlogPost */
class BlogPostCardResource extends JsonResource
{
    public static int $tagsDisplayLimit = 2;

    public static int $promoHighlightsDisplayLimit = 2;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->query('locale', app()->getLocale());
        $tags = $this->whenLoaded('tags', fn () => $this->tags->pluck('name')->values()->all(), []);
        $promoHighlights = $this->promoHighlightsList();

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->titleForLocale($locale),
            'excerpt' => $this->excerptForLocale($locale),
            'card_image_url' => $this->image_url,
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
            'tags' => array_slice($tags, 0, self::$tagsDisplayLimit),
            'tags_all' => $tags,
            'promo_highlights' => array_slice($promoHighlights, 0, self::$promoHighlightsDisplayLimit),
            'badges' => [
                'show_deals_label' => $this->showDealsLabel(),
                'is_sponsored' => (bool) $this->is_sponsored,
            ],
            'is_featured' => (bool) $this->is_featured,
        ];
    }
}
