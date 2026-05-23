<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\CategoryFilterOption;
use App\Models\CategoryGroup;
use App\Models\Shop;
use App\Repositories\Admin\CategoryRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    public const MAX_SHOP_LISTING_TABS = 10;

    public function __construct(
        protected CategoryRepository $categoryRepository
    ) {}

    /**
     * Get paginated categories with related data (groups, filter options, shop count).
     *
     * @param  array<string, mixed>  $filters
     */
    public function getCategories(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->categoryRepository->getAll($filters, $perPage);
    }

    /**
     * Get root categories with children for minimal parent/sub listing.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getRootsWithChildren(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->categoryRepository->getRootsWithChildren($filters, $perPage);
    }

    public function getCategoryById(int $id): ?\App\Models\Category
    {
        return $this->categoryRepository->findById($id);
    }

    /**
     * Summary stats for category data (for dashboard/sidebar).
     *
     * @return array<string, int>
     */
    public function getCategoryStats(): array
    {
        return [
            'parent_categories' => Category::whereNull('parent_id')->count(),
            'sub_categories' => Category::whereNotNull('parent_id')->count(),
            'groups' => CategoryGroup::count(),
            'filter_options' => CategoryFilterOption::count(),
            'shops' => Shop::count(),
            'active_categories' => Category::where('is_active', true)->count(),
            'shop_listing_tabs' => Category::whereNull('parent_id')
                ->where('is_active', true)
                ->where('show_in_shop_listing_tab', true)
                ->count(),
        ];
    }

    /**
     * Reorder root categories by the given ordered list of IDs.
     *
     * @param  array<int, int>  $orderedIds
     */
    public function reorderRoots(array $orderedIds): void
    {
        $this->categoryRepository->reorderRoots($orderedIds);
    }

    /**
     * Form data for create/edit (e.g. parent categories).
     *
     * @return array<string, mixed>
     */
    public function getFormData(): array
    {
        return [
            'parent_categories' => $this->categoryRepository->getRootCategories(),
            'all_categories' => $this->categoryRepository->getAllForSelect(),
        ];
    }

    /**
     * Create a category with its groups and filter options in one transaction.
     *
     * @param  array{parent_id?: int|null, label: string, thumbnail_url?: string|null, is_active?: bool, groups?: array<int, array{label: string, sort_order?: int, is_active?: bool, options?: array<int, array{label: string, thumbnail_url?: string|null, is_active?: bool}>}>}  $data
     */
    public function createCategoryWithGroupsAndOptions(array $data): Category
    {
        $parentId = $data['parent_id'] ?? null;
        $isActive = $data['is_active'] ?? true;
        $showInShopListingTab = ($parentId === null) && ($data['show_in_shop_listing_tab'] ?? false);
        $this->assertShopListingTabLimit($showInShopListingTab, $isActive);

        $sortOrder = 0;
        if ($parentId === null) {
            $sortOrder = (int) Category::whereNull('parent_id')->max('sort_order') + 1;
        } else {
            $sortOrder = (int) Category::where('parent_id', $parentId)->max('sort_order') + 1;
        }
        $category = Category::create([
            'parent_id' => $parentId,
            'label' => $data['label'],
            'label_tc' => $data['label_tc'] ?? null,
            'thumbnail_url' => $data['thumbnail_url'] ?? null,
            'is_active' => $isActive,
            'show_in_shop_listing_tab' => $showInShopListingTab,
            'sort_order' => $sortOrder,
        ]);

        // Groups and options only for parent (root) categories.
        $groups = ($category->parent_id === null) ? ($data['groups'] ?? []) : [];
        foreach ($groups as $sortOrder => $groupData) {
            if (empty($groupData['label'] ?? '')) {
                continue;
            }
            $group = $category->categoryGroups()->create([
                'label' => $groupData['label'],
                'label_tc' => $groupData['label_tc'] ?? null,
                'sort_order' => $groupData['sort_order'] ?? $sortOrder,
                'is_active' => $groupData['is_active'] ?? true,
            ]);
            $options = $groupData['options'] ?? [];
            foreach ($options as $sortOrder => $opt) {
                if (empty($opt['label'] ?? '')) {
                    continue;
                }
                $group->filterOptions()->create([
                    'label' => $opt['label'],
                    'label_tc' => $opt['label_tc'] ?? null,
                    'sort_order' => (int) ($opt['sort_order'] ?? $sortOrder),
                    'thumbnail_url' => $opt['thumbnail_url'] ?? null,
                    'is_active' => $opt['is_active'] ?? true,
                ]);
            }
        }

        return $category->load(['categoryGroups.filterOptions']);
    }

    /**
     * Update a category and sync its groups and filter options.
     *
     * @param  array{parent_id?: int|null, label: string, thumbnail_url?: string|null, is_active?: bool, groups?: array}  $data
     */
    public function updateCategoryWithGroupsAndOptions(Category $category, array $data): Category
    {
        $parentId = $data['parent_id'] ?? null;
        $isActive = $data['is_active'] ?? true;
        $showInShopListingTab = ($parentId === null) && ($data['show_in_shop_listing_tab'] ?? false);
        $this->assertShopListingTabLimit($showInShopListingTab, $isActive, $category->id);

        $category->update([
            'parent_id' => $parentId,
            'label' => $data['label'],
            'label_tc' => $data['label_tc'] ?? null,
            'thumbnail_url' => $data['thumbnail_url'] ?? null,
            'is_active' => $isActive,
            'show_in_shop_listing_tab' => $showInShopListingTab,
        ]);

        $submittedGroupIds = [];
        $groups = $data['groups'] ?? [];
        foreach ($groups as $sortOrder => $groupData) {
            $groupLabel = trim($groupData['label'] ?? '');
            $groupId = isset($groupData['id']) ? (int) $groupData['id'] : null;

            if ($groupId) {
                $group = $category->categoryGroups()->find($groupId);
                if ($group) {
                    $group->update([
                        'label' => $groupLabel ?: $group->label,
                        'label_tc' => array_key_exists('label_tc', $groupData)
                            ? ($groupData['label_tc'] !== '' ? $groupData['label_tc'] : null)
                            : $group->label_tc,
                        'sort_order' => (int) ($groupData['sort_order'] ?? $sortOrder),
                        'is_active' => $groupData['is_active'] ?? true,
                    ]);
                    $submittedGroupIds[] = $group->id;
                    $this->syncFilterOptions($group, $groupData['options'] ?? []);
                }
            } elseif ($groupLabel !== '') {
                $group = $category->categoryGroups()->create([
                    'label' => $groupLabel,
                    'label_tc' => $groupData['label_tc'] ?? null,
                    'sort_order' => (int) ($groupData['sort_order'] ?? $sortOrder),
                    'is_active' => $groupData['is_active'] ?? true,
                ]);
                $submittedGroupIds[] = $group->id;
                $this->syncFilterOptions($group, $groupData['options'] ?? []);
            }
        }

        $category->categoryGroups()->whereNotIn('id', $submittedGroupIds)->delete();

        return $category->load(['categoryGroups' => fn ($q) => $q->orderBy('sort_order')->with('filterOptions')]);
    }

    protected function syncFilterOptions(\App\Models\CategoryGroup $group, array $options): void
    {
        $submittedOptionIds = [];
        foreach ($options as $idx => $opt) {
            $label = trim($opt['label'] ?? '');
            $optionId = isset($opt['id']) ? (int) $opt['id'] : null;
            $sortOrder = (int) ($opt['sort_order'] ?? $idx);

            if ($optionId) {
                $option = $group->filterOptions()->find($optionId);
                if ($option) {
                    $option->update([
                        'label' => $label ?: $option->label,
                        'label_tc' => array_key_exists('label_tc', $opt)
                            ? ($opt['label_tc'] !== '' ? $opt['label_tc'] : null)
                            : $option->label_tc,
                        'sort_order' => $sortOrder,
                        'thumbnail_url' => $opt['thumbnail_url'] ?? null,
                        'is_active' => $opt['is_active'] ?? true,
                    ]);
                    $submittedOptionIds[] = $option->id;
                }
            } elseif ($label !== '') {
                $option = $group->filterOptions()->create([
                    'label' => $label,
                    'label_tc' => $opt['label_tc'] ?? null,
                    'sort_order' => $sortOrder,
                    'thumbnail_url' => $opt['thumbnail_url'] ?? null,
                    'is_active' => $opt['is_active'] ?? true,
                ]);
                $submittedOptionIds[] = $option->id;
            }
        }
        $group->filterOptions()->whereNotIn('id', $submittedOptionIds)->delete();
    }

    protected function assertShopListingTabLimit(bool $showInTab, bool $isActive, ?int $excludingCategoryId = null): void
    {
        if (! $showInTab || ! $isActive) {
            return;
        }

        $count = Category::query()
            ->whereNull('parent_id')
            ->where('show_in_shop_listing_tab', true)
            ->where('is_active', true)
            ->when($excludingCategoryId, fn ($q) => $q->where('id', '!=', $excludingCategoryId))
            ->count();

        if ($count >= self::MAX_SHOP_LISTING_TABS) {
            throw ValidationException::withMessages([
                'show_in_shop_listing_tab' => 'Maximum '.self::MAX_SHOP_LISTING_TABS.' active shop listing tabs allowed.',
            ]);
        }
    }
}
