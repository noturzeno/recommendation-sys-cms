<?php

namespace App\Repositories\Search;

use App\Http\Resources\Blog\BlogPostCardResource;
use App\Http\Resources\Shop\ShopCardResource;
use App\Models\BlogPost;
use App\Models\SitePageLayout;
use App\Repositories\Blog\BlogPostPublicRepository;
use App\Repositories\Shop\ShopPublicRepository;
use App\Services\Search\GlobalSearchTaxonomyService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SearchPagePublicRepository
{
    public function __construct(
        private GlobalSearchTaxonomyService $taxonomyService,
        private ShopPublicRepository $shopPublicRepository,
        private SearchOffersPublicRepository $searchOffersPublicRepository,
        private BlogPostPublicRepository $blogPostPublicRepository,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function metaPayload(): array
    {
        $settings = $this->resolvedSettings();

        return [
            'search_placeholder' => $settings['search_placeholder'] ?? null,
            'tabs' => $this->taxonomyService->tabs(),
            'sort_options' => $settings['sort_options'] ?? [],
            'empty_state' => [
                'title' => $settings['empty_title'] ?? null,
                'subtitle' => $settings['empty_subtitle'] ?? null,
            ],
            'filter_category_id' => $this->taxonomyService->resolveFilterCategoryId(),
            'filters' => [
                GlobalSearchTaxonomyService::TAB_SHOPS => $this->taxonomyService->filtersForTab(GlobalSearchTaxonomyService::TAB_SHOPS),
                GlobalSearchTaxonomyService::TAB_OFFERS => $this->taxonomyService->filtersForTab(GlobalSearchTaxonomyService::TAB_OFFERS),
                GlobalSearchTaxonomyService::TAB_INFO => $this->taxonomyService->filtersForTab(GlobalSearchTaxonomyService::TAB_INFO),
            ],
            'offers_sections' => $settings['offers_sections'] ?? [],
            'info_section' => $this->sectionMeta($settings['info_section'] ?? []),
            'guide_section' => $this->sectionMeta($settings['guide_section'] ?? []),
            'ad_placements' => [
                'sidebar' => 'search_result_sidebar',
                'leaderboard_top' => 'search_result_leaderboard_top',
                'leaderboard_mid' => 'search_result_leaderboard_mid',
                'inline_banner' => 'search_result_inline_banner',
                'footer_large' => 'search_result_footer_large',
                'footer_banner' => 'search_result_footer_banner',
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function shopsPayload(array $filters): array
    {
        $settings = $this->resolvedSettings();
        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = min(max((int) ($filters['per_page'] ?? config('shop_listing.default_per_page', 12)), 1), 48);

        $result = $this->shopPublicRepository->paginateListingWithSponsorship($filters, $page, $perPage);
        $request = Request::create('/');
        $response = ShopCardResource::collection($result['paginator'])->toResponse($request);
        $payload = $response->getData(true);
        $total = $result['paginator']->total();

        $payload['meta'] = array_merge($payload['meta'] ?? [], [
            'sponsors_per_page' => $result['sponsors_per_page'],
            'normal_per_page' => $result['normal_per_page'],
            'sponsor_total' => $result['sponsor_total'],
            'normal_total' => $result['normal_total'],
        ]);

        if ($total === 0) {
            $payload['empty_state'] = [
                'title' => $settings['empty_title'] ?? null,
                'subtitle' => $settings['empty_subtitle'] ?? null,
            ];
        }

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function offersPayload(array $filters): array
    {
        $settings = $this->resolvedSettings();

        return $this->searchOffersPublicRepository->pagePayload($filters, $settings);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function infoPayload(array $filters): array
    {
        $settings = $this->resolvedSettings();
        $guideConfig = is_array($settings['guide_section'] ?? null) ? $settings['guide_section'] : [];
        $infoConfig = is_array($settings['info_section'] ?? null) ? $settings['info_section'] : [];

        return [
            'guide_section' => $this->buildBlogSectionPayload($guideConfig, $filters),
            'info_section' => $this->buildBlogSectionPayload($infoConfig, $filters),
        ];
    }

    /**
     * @param  array<string, mixed>  $section
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    private function buildBlogSectionPayload(array $section, array $filters): array
    {
        $limit = isset($section['limit']) ? max(1, min(24, (int) $section['limit'])) : 12;
        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = min(max((int) ($filters['per_page'] ?? $limit), 1), 48);
        $take = min($perPage, $limit);

        $blogFilters = [
            'search' => $filters['search'] ?? null,
            'sort' => $filters['sort'] ?? BlogPost::SORT_POPULAR,
            'blog_category_id' => $section['blog_category_id'] ?? null,
        ];

        if (! empty($filters['root_category_id'])) {
            $blogFilters['category_id'] = (int) $filters['root_category_id'];
        }

        $pinnedIds = is_array($section['pinned_post_ids'] ?? null) ? $section['pinned_post_ids'] : [];
        $pinnedIds = array_values(array_filter(array_map('intval', $pinnedIds)));

        $posts = collect();
        if ($pinnedIds !== []) {
            $pinnedQuery = BlogPost::query()
                ->where('status', BlogPost::STATUS_PUBLISHED)
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->whereIn('id', $pinnedIds)
                ->with(['category:id,name_en,slug', 'primaryCategory:id,label', 'categories:id,label', 'tags:id,name']);
            $this->applyBlogAmenityFilters($pinnedQuery, $filters);
            $pinned = $pinnedQuery->get()->keyBy('id');
            foreach ($pinnedIds as $id) {
                if ($pinned->has($id)) {
                    $posts->push($pinned->get($id));
                }
            }
        }

        if ($posts->count() < $take) {
            $query = BlogPost::query()
                ->where('status', BlogPost::STATUS_PUBLISHED)
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->with(['category:id,name_en,slug', 'primaryCategory:id,label', 'categories:id,label', 'tags:id,name']);

            $this->applyBlogAmenityFilters($query, $filters);

            if ($pinnedIds !== []) {
                $query->whereNotIn('id', $pinnedIds);
            }
            if (! empty($blogFilters['blog_category_id'])) {
                $query->where('blog_category_id', (int) $blogFilters['blog_category_id']);
            }
            if (! empty($blogFilters['category_id'])) {
                $query->whereHas('categories', fn (Builder $q) => $q->where('categories.id', (int) $blogFilters['category_id']));
            }
            if (! empty($blogFilters['search']) && trim((string) $blogFilters['search']) !== '') {
                $term = '%'.trim((string) $blogFilters['search']).'%';
                $query->where(function (Builder $q) use ($term) {
                    $q->where('title_en', 'like', $term)
                        ->orWhere('title_tc', 'like', $term)
                        ->orWhere('excerpt_en', 'like', $term)
                        ->orWhere('excerpt_tc', 'like', $term);
                });
            }

            $sort = (string) ($blogFilters['sort'] ?? BlogPost::SORT_POPULAR);
            match ($sort) {
                BlogPost::SORT_RANKING => $query->orderByDesc('sort_order')->orderByDesc('published_at'),
                BlogPost::SORT_POPULAR => $query->orderByDesc('views_count')->orderByDesc('published_at'),
                default => $query->orderByDesc('published_at'),
            };

            $offset = ($page - 1) * $take;
            $remaining = $take - $posts->count();
            $posts = $posts->merge($query->skip($offset)->take($remaining)->get());
        }

        $request = Request::create('/');

        return [
            'title' => $section['title'] ?? null,
            'subtitle' => $section['subtitle'] ?? null,
            'see_more_label' => $section['see_more_label'] ?? '查看更多',
            'see_more_url' => $section['see_more_url'] ?? '/blog',
            'items' => BlogPostCardResource::collection($posts->take($take))->toArray($request),
        ];
    }

    /**
     * @param  Builder<BlogPost>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyBlogAmenityFilters(Builder $query, array $filters): void
    {
        $optionIds = $filters['option_ids'] ?? $filters['option_id'] ?? null;
        if (is_string($optionIds)) {
            $optionIds = array_filter(array_map('intval', explode(',', $optionIds)));
        }
        if (! is_array($optionIds) || $optionIds === []) {
            return;
        }
        $ids = array_values(array_filter(array_map('intval', $optionIds)));
        if ($ids === []) {
            return;
        }

        $query->where(function (Builder $q) use ($ids) {
            $q->whereHas('primaryShop.filterOptions', fn (Builder $fq) => $fq->whereIn('category_filter_options.id', $ids))
                ->orWhereHas('shops.filterOptions', fn (Builder $fq) => $fq->whereIn('category_filter_options.id', $ids));
        });
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>
     */
    private function sectionMeta(array $section): array
    {
        return [
            'title' => $section['title'] ?? null,
            'subtitle' => $section['subtitle'] ?? null,
            'see_more_label' => $section['see_more_label'] ?? '查看更多',
            'see_more_url' => $section['see_more_url'] ?? '/blog',
            'blog_category_id' => $section['blog_category_id'] ?? null,
            'limit' => $section['limit'] ?? 12,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function resolvedSettings(): array
    {
        $layout = SitePageLayout::forPageKey('search_result');
        $settings = $layout->search_result_settings;

        if (! is_array($settings)) {
            return SitePageLayout::defaultSearchResultSettings();
        }

        return array_replace_recursive(SitePageLayout::defaultSearchResultSettings(), $settings);
    }
}
