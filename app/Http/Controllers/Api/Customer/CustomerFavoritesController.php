<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\Shop\ShopCardResource;
use App\Models\Customer;
use App\Models\CustomerBlogPostFavorite;
use App\Models\CustomerShopFavorite;
use App\Services\CustomerFavoritesTabQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerFavoritesController extends Controller
{
    public function __construct(
        protected CustomerFavoritesTabQuery $query,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor instanceof Customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer authentication required.',
            ], 403);
        }

        $validated = $request->validate([
            'tab' => ['sometimes', 'string', Rule::in(['shops', 'blog_info', 'blog_guide'])],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $tab = $validated['tab'] ?? 'shops';
        $perPage = (int) ($validated['per_page'] ?? 10);

        $paginator = match ($tab) {
            'shops' => $this->query->paginateShops($actor, $perPage),
            'blog_info' => $this->query->paginateBlogInfo($actor, $perPage),
            'blog_guide' => $this->query->paginateBlogGuide($actor, $perPage),
            default => $this->query->paginateShops($actor, $perPage),
        };

        $data = match ($tab) {
            'shops' => $paginator->getCollection()->map(
                fn (CustomerShopFavorite $fav) => $this->mapShopFavorite($fav, $request)
            )->values()->all(),
            'blog_info', 'blog_guide' => $paginator->getCollection()->map(
                fn (CustomerBlogPostFavorite $fav) => $this->mapBlogFavorite($fav, $tab)
            )->values()->all(),
            default => [],
        };

        return response()->json([
            'success' => true,
            'tab' => $tab,
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function mapShopFavorite(CustomerShopFavorite $favorite, Request $request): array
    {
        return [
            'favorite_id' => $favorite->id,
            'favorited_at' => $favorite->favorited_at?->toIso8601String(),
            'shop' => $favorite->shop
                ? (new ShopCardResource($favorite->shop))->toArray($request)
                : null,
        ];
    }

    /**
     * @param  'blog_info'|'blog_guide'  $tab
     * @return array<string, mixed>
     */
    protected function mapBlogFavorite(CustomerBlogPostFavorite $favorite, string $tab): array
    {
        $post = $favorite->blogPost;
        if (! $post) {
            return [
                'favorite_id' => $favorite->id,
                'favorited_at' => $favorite->favorited_at?->toIso8601String(),
                'post' => null,
            ];
        }

        $categoryTags = $post->categories->pluck('label')->filter()->values()->all();
        if ($categoryTags === [] && $post->primaryCategory) {
            $categoryTags = [$post->primaryCategory->label];
        }

        $promoHighlights = $post->promoHighlightsList();
        if ($tab === 'blog_info') {
            $promoHighlights = array_slice($promoHighlights, 0, 1);
        } else {
            $promoHighlights = array_slice($promoHighlights, 0, 2);
        }

        return [
            'favorite_id' => $favorite->id,
            'favorited_at' => $favorite->favorited_at?->toIso8601String(),
            'post' => [
                'id' => $post->id,
                'slug' => $post->slug,
                'title' => $post->titleForLocale('tc'),
                'card_image_url' => $post->image_url,
                'blog_category' => $post->category ? [
                    'id' => $post->category->id,
                    'name' => $post->category->name_en,
                    'slug' => $post->category->slug,
                    'portal_section' => $post->category->portal_section,
                ] : null,
                'category_tags' => $categoryTags,
                'category_tags_display' => implode(' • ', $categoryTags),
                'promo_highlights' => $promoHighlights,
                'is_sponsored' => (bool) $post->is_sponsored,
                'guide_badge_type' => $tab === 'blog_guide' ? $post->guide_badge_type : null,
                'guide_badge_label' => $tab === 'blog_guide' ? $post->displayGuideBadgeLabel() : null,
                'guide_badge_color' => $tab === 'blog_guide' ? $post->displayGuideBadgeColor() : null,
            ],
        ];
    }
}
