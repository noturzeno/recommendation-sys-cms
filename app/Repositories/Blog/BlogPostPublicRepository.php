<?php

namespace App\Repositories\Blog;

use App\Models\BlogPost;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class BlogPostPublicRepository
{
    public function __construct(
        protected BlogPost $model
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginatePublished(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = $this->publishedQuery($filters);

        $sort = $filters['sort'] ?? BlogPost::SORT_LATEST;
        match ($sort) {
            BlogPost::SORT_RANKING => $query->orderByDesc('sort_order')->orderByDesc('published_at'),
            BlogPost::SORT_POPULAR => $query->orderByDesc('views_count')->orderByDesc('published_at'),
            default => $query->orderByDesc('published_at'),
        };

        return $query->paginate($perPage);
    }

    public function findPublishedBySlug(string $slug): ?BlogPost
    {
        return $this->publishedQuery([])
            ->where('slug', $slug)
            ->first();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return list<int>
     */
    public function relatedPostIds(BlogPost $post, int $limit = 8): array
    {
        $categoryIds = $post->categories()->pluck('categories.id')->all();
        $tagIds = $post->tags()->pluck('tags.id')->all();

        $query = $this->publishedQuery([])
            ->where('blog_posts.id', '!=', $post->id);

        if ($categoryIds !== [] || $tagIds !== []) {
            $query->where(function (Builder $q) use ($categoryIds, $tagIds) {
                if ($categoryIds !== []) {
                    $q->orWhereHas('categories', fn (Builder $cq) => $cq->whereIn('categories.id', $categoryIds));
                }
                if ($tagIds !== []) {
                    $q->orWhereHas('tags', fn (Builder $tq) => $tq->whereIn('tags.id', $tagIds));
                }
            });
        }

        return $query
            ->orderByDesc('published_at')
            ->limit($limit)
            ->pluck('blog_posts.id')
            ->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    protected function publishedQuery(array $filters): Builder
    {
        $query = $this->model->newQuery()
            ->where('status', BlogPost::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with([
                'category:id,name_en,slug',
                'primaryCategory:id,label',
                'categories:id,label',
                'tags:id,name',
                'simpleCoupons' => fn ($q) => $q
                    ->where('status', 'published')
                    ->orderBy('sort_order')
                    ->orderBy('title'),
            ]);

        if (! empty($filters['blog_category_id'])) {
            $query->where('blog_category_id', (int) $filters['blog_category_id']);
        }

        if (! empty($filters['category_id'])) {
            $query->whereHas('categories', fn (Builder $q) => $q->where('categories.id', (int) $filters['category_id']));
        }

        if (! empty($filters['tag_id'])) {
            $query->whereHas('tags', fn (Builder $q) => $q->where('tags.id', (int) $filters['tag_id']));
        }

        if (! empty($filters['is_featured'])) {
            $query->where('is_featured', true);
        }

        if (! empty($filters['search']) && trim((string) $filters['search']) !== '') {
            $term = '%'.trim((string) $filters['search']).'%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('title_en', 'like', $term)
                    ->orWhere('title_tc', 'like', $term)
                    ->orWhere('excerpt_en', 'like', $term)
                    ->orWhere('excerpt_tc', 'like', $term);
            });
        }

        return $query;
    }
}
