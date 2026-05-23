<?php

namespace App\Repositories\Admin;

use App\Models\Shop;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class ShopRepository
{
    public function __construct(
        protected Shop $model
    ) {}

    /**
     * Get paginated shops with filters and related category.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['category:id,label'])
            ->withCount(['gallery', 'promotions', 'reviews']);

        $this->applyListingFilters($query, $filters);

        $sortBy = $filters['sort_by'] ?? 'listing_sort_order';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $allowedSort = ['id', 'label', 'category_id', 'is_active', 'rating_avg', 'listing_sort_order', 'created_at'];
        if (in_array($sortBy, $allowedSort, true)) {
            $query->orderBy($sortBy, $sortOrder === 'desc' ? 'desc' : 'asc');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get shops for DataTables server-side processing.
     *
     * @param  array{draw: int, start: int, length: int, search: string, category_id?: string, is_active?: string, is_recommended?: string, is_sponsored?: string, order_column?: int, order_dir?: string}  $params
     * @return array{data: array, recordsTotal: int, recordsFiltered: int}
     */
    public function getForDataTables(array $params): array
    {
        $query = $this->model->with([
            'category:id,label',
            'gallery' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')->limit(1),
        ]);
        $recordsTotal = $this->model->count();

        $this->applyListingFilters($query, $params);

        $recordsFiltered = $query->count();

        $orderColumn = (int) ($params['order_column'] ?? 0);
        $orderDir = ($params['order_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $columns = ['listing_sort_order', 'label', 'card_badge', 'category_id', 'promo_highlight', 'is_active', null];
        $sortBy = $columns[$orderColumn] ?? 'listing_sort_order';
        if ($sortBy !== null) {
            $query->orderBy($sortBy, $orderDir);
        } else {
            $query->orderBy('listing_sort_order', 'desc')->orderBy('label', 'asc');
        }

        $shops = $query->skip((int) ($params['start'] ?? 0))
            ->take((int) ($params['length'] ?? 10))
            ->get();

        $data = [];
        foreach ($shops as $shop) {
            $data[] = [
                'id' => $shop->id,
                'show_url' => route('admin.shops.show', $shop),
                'thumbnail_html' => $this->thumbnailHtml($shop),
                'listing_sort_order' => $shop->listing_sort_order,
                'label' => $shop->label,
                'card_badge' => $shop->card_badge ?: '—',
                'category' => $shop->category?->label ?? '—',
                'promo_highlights' => $this->promoHighlightsHtml($shop),
                'is_active' => $shop->is_active,
                'is_recommended' => $shop->is_recommended,
                'is_sponsored' => $shop->is_sponsored,
                'actions' => view('admin.shops.partials.row-actions', ['shop' => $shop])->render(),
            ];
        }

        return [
            'data' => $data,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
        ];
    }

    public function findById(int $id): ?Shop
    {
        return $this->model->with([
            'category',
            'filterOptions',
            'gallery',
            'promotions',
            'products',
        ])->withCount(['gallery', 'promotions', 'reviews'])->find($id);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<Shop>  $query
     * @param  array<string, mixed>  $filters
     */
    protected function applyListingFilters($query, array $filters): void
    {
        $search = trim($filters['search'] ?? '');
        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('label', 'like', $term)
                    ->orWhere('address', 'like', $term)
                    ->orWhere('card_badge', 'like', $term)
                    ->orWhere('promo_highlight', 'like', $term);
            });
        }

        if (isset($filters['category_id']) && $filters['category_id'] !== '') {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        if (isset($filters['is_recommended']) && $filters['is_recommended'] !== '') {
            $query->where('is_recommended', (bool) $filters['is_recommended']);
        }

        if (isset($filters['is_sponsored']) && $filters['is_sponsored'] !== '') {
            $query->where('is_sponsored', (bool) $filters['is_sponsored']);
        }
    }

    protected function thumbnailHtml(Shop $shop): string
    {
        $gallery = $shop->gallery->first();
        if (! $gallery) {
            return '<span class="inline-flex w-10 h-10 rounded-md bg-gray-100 border border-gray-200 items-center justify-center text-gray-400 text-xs">—</span>';
        }

        $url = str_starts_with($gallery->image_url, 'http')
            ? $gallery->image_url
            : Storage::disk('public')->url($gallery->image_url);

        return '<img src="'.e($url).'" alt="" class="w-10 h-10 rounded-md object-cover border border-gray-200">';
    }

    protected function promoHighlightsHtml(Shop $shop): string
    {
        $lines = array_values(array_filter([
            $shop->promo_highlight,
            $shop->promo_highlight_2,
        ], fn ($line) => is_string($line) && trim($line) !== ''));

        if ($lines === []) {
            return '—';
        }

        $html = '';
        foreach ($lines as $line) {
            $html .= '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700 mr-1">'.e($line).'</span>';
        }

        return $html;
    }
}
