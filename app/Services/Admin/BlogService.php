<?php

namespace App\Services\Admin;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Shop;
use App\Models\SimpleCoupon;
use App\Models\Tag;
use App\Repositories\Admin\BlogCategoryRepository;
use App\Repositories\Admin\BlogPostRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class BlogService
{
    public function __construct(
        protected BlogPostRepository $blogPostRepository,
        protected BlogCategoryRepository $blogCategoryRepository
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPosts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->blogPostRepository->getAll($filters, $perPage);
    }

    public function getPostById(int $id): ?BlogPost
    {
        return $this->blogPostRepository->findById($id);
    }

    /**
     * Form data for create/edit.
     *
     * @return array<string, mixed>
     */
    public function getFormData(): array
    {
        return [
            'categories' => $this->blogCategoryRepository->getActiveForSelect(),
            'marketplaceCategories' => Category::query()
                ->where('is_active', true)
                ->orderBy('label')
                ->get(['id', 'label', 'parent_id']),
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name']),
            'coupons' => SimpleCoupon::query()
                ->where('status', SimpleCoupon::STATUS_PUBLISHED)
                ->orderBy('title')
                ->get(['id', 'title', 'status']),
            'shops' => Shop::query()
                ->where('is_active', true)
                ->orderBy('label')
                ->get(['id', 'label', 'address']),
        ];
    }

    /**
     * Generate a unique slug from title (TC or EN). If slug provided and not empty, validate uniqueness.
     */
    public function resolveSlug(?string $slug, ?string $titleTc, ?string $titleEn, ?int $excludePostId = null): string
    {
        $base = trim($slug ?? '');
        if ($base === '') {
            $base = Str::slug(trim($titleTc ?: $titleEn ?: 'post'));
        }
        if ($base === '') {
            $base = 'post';
        }
        $slug = Str::slug($base);
        $original = $slug;
        $counter = 0;
        while ($this->blogPostRepository->slugExists($slug, $excludePostId)) {
            $counter++;
            $slug = $original.'-'.$counter;
        }

        return $slug;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createPost(array $data): BlogPost
    {
        $relations = $this->extractRelationIds($data);

        $data['admin_id'] = $data['admin_id'] ?? auth()->id();
        $data['slug'] = $this->resolveSlug(
            $data['slug'] ?? null,
            $data['title_tc'] ?? null,
            $data['title_en'] ?? null,
            null
        );
        $data['status'] = $data['status'] ?? 'draft';
        $data['views_count'] = (int) ($data['views_count'] ?? 0);
        $data['likes_count'] = (int) ($data['likes_count'] ?? 0);
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['is_sponsored'] = (bool) ($data['is_sponsored'] ?? false);
        $data['show_promotion'] = (bool) ($data['show_promotion'] ?? true);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['promo_highlights'] = $this->normalizePromoHighlights($data['promo_highlights'] ?? null);

        $post = $this->blogPostRepository->create($data);
        $this->syncRelations($post, $relations);

        return $post->load(['admin', 'category', 'primaryCategory', 'categories', 'tags', 'simpleCoupons', 'shops', 'primaryShop', 'primarySimpleCoupon']);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePost(BlogPost $post, array $data): BlogPost
    {
        $relations = $this->extractRelationIds($data);

        $slug = $this->resolveSlug(
            $data['slug'] ?? $post->slug,
            $data['title_tc'] ?? $post->title_tc,
            $data['title_en'] ?? $post->title_en,
            $post->id
        );
        $data['slug'] = $slug;
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['is_sponsored'] = (bool) ($data['is_sponsored'] ?? false);
        $data['show_promotion'] = (bool) ($data['show_promotion'] ?? true);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if (array_key_exists('promo_highlights', $data)) {
            $data['promo_highlights'] = $this->normalizePromoHighlights($data['promo_highlights']);
        }

        $this->blogPostRepository->update($post->id, $data);
        $this->syncRelations($post, $relations);

        return $post->fresh(['admin', 'category', 'primaryCategory', 'categories', 'tags', 'simpleCoupons', 'shops', 'primaryShop', 'primarySimpleCoupon']);
    }

    public function deletePost(BlogPost $post): bool
    {
        return $this->blogPostRepository->delete($post->id);
    }

    public function publish(BlogPost $post): void
    {
        $this->blogPostRepository->update($post->id, [
            'published_at' => now(),
            'status' => 'published',
        ]);
    }

    public function unpublish(BlogPost $post): void
    {
        $this->blogPostRepository->update($post->id, [
            'published_at' => null,
            'status' => 'draft',
        ]);
    }

    public function duplicate(BlogPost $post): BlogPost
    {
        $post->loadMissing(['simpleCoupons', 'categories', 'tags', 'shops']);

        $new = $post->replicate();
        $new->admin_id = auth()->id();
        $new->published_at = null;
        $new->status = 'draft';
        $new->views_count = 0;
        $new->likes_count = 0;
        $new->slug = $this->resolveSlug(null, $post->title_tc, $post->title_en, null);
        $new->save();

        $new->simpleCoupons()->sync($post->simpleCoupons->pluck('id')->all());
        $new->categories()->sync($post->categories->pluck('id')->all());
        $new->tags()->sync($post->tags->pluck('id')->all());
        $new->shops()->sync($post->shops->pluck('id')->all());

        return $new->load(['admin', 'category', 'primaryCategory', 'categories', 'tags', 'simpleCoupons', 'shops']);
    }

    /**
     * @return array{total: int, published: int, draft: int, archived: int}
     */
    public function getStatistics(): array
    {
        return $this->blogPostRepository->getStatistics();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{
     *     coupon_ids: list<int>,
     *     category_ids: list<int>,
     *     tag_ids: list<int>,
     *     shop_ids: list<int>
     * }
     */
    protected function extractRelationIds(array &$data): array
    {
        $relations = [
            'coupon_ids' => array_values(array_unique(array_filter(array_map('intval', (array) ($data['coupon_ids'] ?? []))))),
            'category_ids' => array_values(array_unique(array_filter(array_map('intval', (array) ($data['category_ids'] ?? []))))),
            'tag_ids' => array_values(array_unique(array_filter(array_map('intval', (array) ($data['tag_ids'] ?? []))))),
            'shop_ids' => array_values(array_unique(array_filter(array_map('intval', (array) ($data['shop_ids'] ?? []))))),
        ];

        unset($data['coupon_ids'], $data['category_ids'], $data['tag_ids'], $data['shop_ids']);

        return $relations;
    }

    /**
     * @param  array{
     *     coupon_ids: list<int>,
     *     category_ids: list<int>,
     *     tag_ids: list<int>,
     *     shop_ids: list<int>
     * }  $relations
     */
    protected function syncRelations(BlogPost $post, array $relations): void
    {
        $post->simpleCoupons()->sync($relations['coupon_ids']);
        $post->categories()->sync($relations['category_ids']);
        $post->tags()->sync($relations['tag_ids']);
        $post->shops()->sync($relations['shop_ids']);
    }

    /**
     * @param  mixed  $highlights
     * @return list<string>|null
     */
    public function normalizePromoHighlights(mixed $highlights): ?array
    {
        if ($highlights === null) {
            return null;
        }

        if (is_string($highlights)) {
            $highlights = preg_split('/\r\n|\r|\n/', $highlights) ?: [];
        }

        if (! is_array($highlights)) {
            return null;
        }

        $lines = [];
        foreach ($highlights as $line) {
            $line = trim((string) $line);
            if ($line !== '') {
                $lines[] = $line;
            }
            if (count($lines) >= 2) {
                break;
            }
        }

        return $lines === [] ? null : $lines;
    }
}
