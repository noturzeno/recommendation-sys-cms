<?php

namespace App\Services\Shop;

use App\Models\Category;
use Illuminate\Support\Collection;

class ShopListingTaxonomyService
{
    public const MAX_LISTING_TABS = 10;

    /**
     * @return array<int, array{id: int|null, label: string, label_tc: string}>
     */
    public function listingTabs(): array
    {
        $tabs = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->where('show_in_shop_listing_tab', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(self::MAX_LISTING_TABS)
            ->get(['id', 'label', 'label_tc']);

        $result = [
            [
                'id' => null,
                'label' => 'All',
                'label_tc' => '全部',
            ],
        ];

        foreach ($tabs as $tab) {
            $result[] = [
                'id' => $tab->id,
                'label' => $tab->label,
                'label_tc' => $tab->label_tc ?: $tab->label,
            ];
        }

        return $result;
    }

    /**
     * 機種 options (sub-categories) for a root listing tab.
     *
     * @return array<int, array{id: int, label: string, label_tc: string}>
     */
    public function machineTypesForTab(?int $rootTabId): array
    {
        if ($rootTabId === null || $rootTabId <= 0) {
            return [];
        }

        $root = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->where('show_in_shop_listing_tab', true)
            ->find($rootTabId);

        if (! $root) {
            return [];
        }

        return Category::query()
            ->where('parent_id', $root->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'label', 'label_tc'])
            ->map(fn (Category $child) => [
                'id' => $child->id,
                'label' => $child->label,
                'label_tc' => $child->label_tc ?: $child->label,
            ])
            ->values()
            ->all();
    }

    /**
     * Amenity filter options for a root listing tab (from category groups).
     *
     * @return array<int, array{id: int, group_label: string, label: string}>
     */
    public function amenityOptionsForTab(?int $rootTabId): array
    {
        if ($rootTabId === null || $rootTabId <= 0) {
            return [];
        }

        $root = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with(['categoryGroups' => fn ($q) => $q->orderBy('sort_order')->with([
                'filterOptions' => fn ($q2) => $q2->where('is_active', true)->orderBy('sort_order'),
            ])])
            ->find($rootTabId);

        if (! $root) {
            return [];
        }

        return $root->categoryGroups
            ->flatMap(fn ($group) => $group->filterOptions->map(fn ($option) => [
                'id' => $option->id,
                'group_label' => $group->label,
                'label' => $option->label,
            ]))
            ->values()
            ->all();
    }

    public function activeListingTabCount(?int $excludingCategoryId = null): int
    {
        return Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->where('show_in_shop_listing_tab', true)
            ->when($excludingCategoryId, fn ($q) => $q->where('id', '!=', $excludingCategoryId))
            ->count();
    }

    /**
     * @return Collection<int, Category>
     */
    public function listingTabCategoriesForAdmin(): Collection
    {
        return Category::query()
            ->whereNull('parent_id')
            ->where('show_in_shop_listing_tab', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'label', 'label_tc', 'is_active', 'sort_order']);
    }
}
