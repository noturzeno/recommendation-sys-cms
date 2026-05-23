<?php

namespace App\Services\Home;

use App\Http\Resources\Shop\ShopCardResource;
use App\Models\Category;
use App\Models\CategoryTopRanking;
use App\Models\Shop;
use App\Services\ClickTrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class HomeTopRankingResolver
{
    public function __construct(
        private ClickTrackingService $clickTrackingService
    ) {}

    /**
     * @return array<int, array{id: int, label: string, label_tc: ?string, shops: array<int, array<string, mixed>>}>
     */
    public function resolveCategoriesWithTopShops(int $limitPerCategory = 3, int $viewDays = 30): array
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('show_in_shop_listing_tab', true)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $result = [];
        foreach ($categories as $category) {
            $shops = $this->resolveTopShopsForCategory($category, $limitPerCategory, $viewDays);
            $result[] = [
                'id' => $category->id,
                'label' => $category->label,
                'label_tc' => $category->label_tc ?: $category->label,
                'shops' => $shops,
            ];
        }

        return $result;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function resolveTopShopsForCategory(Category $category, int $limit = 3, int $viewDays = 30): array
    {
        $manual = CategoryTopRanking::query()
            ->where('category_id', $category->id)
            ->orderBy('sort_order')
            ->limit($limit)
            ->with([
                'shop' => fn ($q) => $q->where('is_active', true)
                    ->with(['gallery', 'category', 'categories', 'filterOptions', 'branches']),
            ])
            ->get()
            ->filter(fn (CategoryTopRanking $row) => $row->shop !== null)
            ->values();

        if ($manual->isNotEmpty()) {
            return $this->formatRankedShops(
                $manual->map(fn (CategoryTopRanking $row, int $idx) => [
                    'shop' => $row->shop,
                    'rank' => $idx + 1,
                ])->all()
            );
        }

        $viewCounts = $this->clickTrackingService->getShopViewCounts($viewDays, $category->id);
        $shopIds = $viewCounts->pluck('shop_id')->take($limit)->all();

        if ($shopIds === []) {
            $fallback = Shop::query()
                ->where('is_active', true)
                ->where(function ($query) use ($category) {
                    $query->where('category_id', $category->id)
                        ->orWhereHas('categories', fn ($q) => $q->where('categories.id', $category->id));
                })
                ->with(['gallery', 'category', 'categories', 'filterOptions', 'branches'])
                ->orderByDesc('listing_sort_order')
                ->orderBy('label')
                ->limit($limit)
                ->get();

            return $this->formatRankedShops(
                $fallback->map(fn (Shop $shop, int $idx) => [
                    'shop' => $shop,
                    'rank' => $idx + 1,
                ])->all()
            );
        }

        $shops = Shop::query()
            ->whereIn('id', $shopIds)
            ->where('is_active', true)
            ->with(['gallery', 'category', 'categories', 'filterOptions', 'branches'])
            ->get()
            ->keyBy('id');

        $ordered = [];
        $rank = 1;
        foreach ($shopIds as $shopId) {
            $shop = $shops->get($shopId);
            if ($shop) {
                $ordered[] = ['shop' => $shop, 'rank' => $rank++];
            }
            if ($rank > $limit) {
                break;
            }
        }

        return $this->formatRankedShops($ordered);
    }

    /**
     * @param  array<int, array{shop: Shop, rank: int}>  $rows
     * @return array<int, array<string, mixed>>
     */
    private function formatRankedShops(array $rows): array
    {
        $request = Request::create('/');

        return collect($rows)->map(function (array $row) use ($request) {
            /** @var Shop $shop */
            $shop = $row['shop'];
            $card = (new ShopCardResource($shop))->toArray($request);

            return array_merge($card, [
                'rank' => $row['rank'],
                'location_label' => $this->resolveLocationLabel($shop),
            ]);
        })->values()->all();
    }

    private function resolveLocationLabel(Shop $shop): ?string
    {
        $branch = $shop->relationLoaded('branches')
            ? $shop->branches->first()
            : null;

        if ($branch && is_string($branch->label) && trim($branch->label) !== '') {
            return trim($branch->label);
        }

        if (is_string($shop->address) && trim($shop->address) !== '') {
            return trim($shop->address);
        }

        return null;
    }
}
