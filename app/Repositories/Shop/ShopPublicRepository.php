<?php

namespace App\Repositories\Shop;

use App\Models\Shop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;

class ShopPublicRepository
{
    public function __construct(
        protected Shop $model
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array{
     *     paginator: LengthAwarePaginator,
     *     sponsors_per_page: int,
     *     normal_per_page: int,
     *     sponsor_total: int,
     *     normal_total: int
     * }
     */
    public function paginateListingWithSponsorship(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        $sponsorsPerPage = (int) config('shop_listing.sponsors_per_page', 4);
        $normalPerPage = max(0, $perPage - $sponsorsPerPage);
        $page = max(1, $page);

        $sponsorQuery = $this->baseListingQuery($filters)->where('is_sponsored', true);
        $normalQuery = $this->baseListingQuery($filters)->where('is_sponsored', false);

        $sponsorTotal = (clone $sponsorQuery)->count();
        $normalTotal = (clone $normalQuery)->count();

        $sponsorOffset = ($page - 1) * $sponsorsPerPage;
        $normalOffset = ($page - 1) * $normalPerPage;

        $sponsors = $sponsorsPerPage > 0
            ? (clone $sponsorQuery)
                ->tap(fn (Builder $q) => $this->applySort($q, $filters, true))
                ->skip($sponsorOffset)
                ->take($sponsorsPerPage)
                ->get()
            : new Collection;

        $normals = $normalPerPage > 0
            ? (clone $normalQuery)
                ->tap(fn (Builder $q) => $this->applySort($q, $filters, false))
                ->skip($normalOffset)
                ->take($normalPerPage)
                ->get()
            : new Collection;

        /** @var Collection<int, Shop> $items */
        $items = $sponsors->concat($normals)->values();

        $sponsorPages = $sponsorsPerPage > 0 ? (int) ceil($sponsorTotal / $sponsorsPerPage) : 0;
        $normalPages = $normalPerPage > 0 ? (int) ceil($normalTotal / $normalPerPage) : 0;
        $lastPage = max($sponsorPages, $normalPages, 1);

        $paginator = new Paginator(
            $items,
            $sponsorTotal + $normalTotal,
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'pageName' => 'page',
            ]
        );

        $paginator->appends(request()->query());

        return [
            'paginator' => $paginator,
            'sponsors_per_page' => $sponsorsPerPage,
            'normal_per_page' => $normalPerPage,
            'sponsor_total' => $sponsorTotal,
            'normal_total' => $normalTotal,
            'last_page' => $lastPage,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<Shop>
     */
    protected function baseListingQuery(array $filters): Builder
    {
        $query = $this->model->newQuery()
            ->where('is_active', true)
            ->with([
                'category:id,label,parent_id,label_tc',
                'categories:id,label,label_tc',
                'filterOptions:id,label',
                'gallery' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')->limit(1),
            ]);

        $this->applyListingFilters($query, $filters);

        return $query;
    }

    /**
     * @param  Builder<Shop>  $query
     * @param  array<string, mixed>  $filters
     */
    protected function applyListingFilters(Builder $query, array $filters): void
    {
        $rootCategoryId = isset($filters['root_category_id']) && $filters['root_category_id'] !== '' && $filters['root_category_id'] !== null
            ? (int) $filters['root_category_id']
            : null;

        $tabId = $rootCategoryId
            ?? (isset($filters['tab_id']) && $filters['tab_id'] !== '' && $filters['tab_id'] !== null
                ? (int) $filters['tab_id']
                : null);

        if ($tabId) {
            $query->where(function (Builder $q) use ($tabId) {
                $q->where('category_id', $tabId)
                    ->orWhereHas('category', fn (Builder $c) => $c->where('parent_id', $tabId))
                    ->orWhereHas('categories', function (Builder $c) use ($tabId) {
                        $c->where('categories.id', $tabId)
                            ->orWhere('categories.parent_id', $tabId);
                    });
            });
        }

        $subCategoryId = isset($filters['sub_category_id']) && $filters['sub_category_id'] !== ''
            ? (int) $filters['sub_category_id']
            : null;

        if ($subCategoryId) {
            $query->where(function (Builder $q) use ($subCategoryId) {
                $q->where('category_id', $subCategoryId)
                    ->orWhereHas('categories', fn (Builder $c) => $c->where('categories.id', $subCategoryId));
            });
        }

        $optionIds = $filters['option_ids'] ?? $filters['option_id'] ?? null;
        if (is_string($optionIds)) {
            $optionIds = array_filter(array_map('intval', explode(',', $optionIds)));
        }
        if (is_array($optionIds) && $optionIds !== []) {
            $ids = array_values(array_filter(array_map('intval', $optionIds)));
            if ($ids !== []) {
                $query->whereHas('filterOptions', fn (Builder $q) => $q->whereIn('category_filter_options.id', $ids));
            }
        }

        if (isset($filters['is_recommended']) && $filters['is_recommended'] !== '') {
            $query->where('is_recommended', (bool) $filters['is_recommended']);
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('label', 'like', $term)
                    ->orWhere('address', 'like', $term)
                    ->orWhere('card_badge', 'like', $term)
                    ->orWhere('promo_highlight', 'like', $term)
                    ->orWhere('promo_highlight_2', 'like', $term);
            });
        }
    }

    /**
     * @param  Builder<Shop>  $query
     * @param  array<string, mixed>  $filters
     */
    protected function applySort(Builder $query, array $filters, bool $sponsored): void
    {
        $sort = (string) ($filters['sort'] ?? 'popular');

        if ($sponsored) {
            $query->orderByDesc('sponsorship_sort_order');
        }

        match ($sort) {
            'ranking' => $query->orderByDesc('listing_sort_order')->orderBy('label'),
            'newest' => $query->orderByDesc('created_at')->orderBy('label'),
            default => $query->orderByDesc('listing_sort_order')->orderBy('label'),
        };
    }
}
