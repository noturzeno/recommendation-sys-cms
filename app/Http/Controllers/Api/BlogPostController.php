<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Blog\BlogPostCardResource;
use App\Http\Resources\Blog\BlogPostDetailResource;
use App\Models\BlogPost;
use App\Repositories\Blog\BlogPostPublicRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BlogPostController extends Controller
{
    public function __construct(
        protected BlogPostPublicRepository $blogPostPublicRepository
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $locale = $request->query('locale');
        if (is_string($locale) && in_array($locale, ['en', 'tc'], true)) {
            app()->setLocale($locale);
        }

        $filters = $request->only([
            'blog_category_id',
            'category_id',
            'tag_id',
            'search',
            'sort',
            'is_featured',
        ]);

        $perPage = min(max((int) $request->query('per_page', 12), 1), 48);

        $posts = $this->blogPostPublicRepository->paginatePublished($filters, $perPage);

        return BlogPostCardResource::collection($posts);
    }

    public function show(Request $request, string $slug): BlogPostDetailResource|JsonResponse
    {
        $locale = $request->query('locale');
        if (is_string($locale) && in_array($locale, ['en', 'tc'], true)) {
            app()->setLocale($locale);
        }

        $post = $this->blogPostPublicRepository->findPublishedBySlug($slug);

        if (! $post) {
            return response()->json(['message' => 'Blog post not found.'], 404);
        }

        $post->load([
            'primaryCategory:id,label',
            'categories:id,label',
            'tags:id,name',
            'simpleCoupons',
            'primarySimpleCoupon',
            'primaryShop:id,label,address,google_map_url',
            'shops:id,label,address,google_map_url',
        ]);

        $relatedIds = $this->blogPostPublicRepository->relatedPostIds($post, 8);
        $related = $relatedIds === []
            ? collect()
            : BlogPost::query()
                ->whereIn('id', $relatedIds)
                ->with(['category:id,name_en,slug', 'primaryCategory:id,label', 'categories:id,label', 'tags:id,name'])
                ->get()
                ->sortBy(fn (BlogPost $p) => array_search($p->id, $relatedIds, true))
                ->values();

        return (new BlogPostDetailResource($post))->additional([
            'related_posts' => BlogPostCardResource::collection($related),
        ]);
    }
}
