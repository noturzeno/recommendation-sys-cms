<?php

namespace App\Services\Search;

use App\Models\Category;
use App\Models\CategoryGroup;
use App\Models\SitePageLayout;
use Illuminate\Support\Collection;

class GlobalSearchTaxonomyService
{
    public const TAB_SHOPS = 'shops';

    public const TAB_OFFERS = 'offers';

    public const TAB_INFO = 'info';

    /** @var list<string> */
    private const OFFERS_AMENITY_GROUP_LABELS = [
        'Discounts & Rewards',
        'Other Conditions',
    ];

    /**
     * @return array<int, array{key: string, label_tc: string}>
     */
    public function tabs(): array
    {
        $settings = $this->resolvedSettings();
        $tabs = $settings['tabs'] ?? SitePageLayout::defaultSearchResultSettings()['tabs'];

        if (! is_array($tabs) || $tabs === []) {
            return SitePageLayout::defaultSearchResultSettings()['tabs'];
        }

        $normalized = [];
        foreach ($tabs as $tab) {
            if (! is_array($tab) || empty($tab['key'])) {
                continue;
            }
            $normalized[] = [
                'key' => (string) $tab['key'],
                'label_tc' => (string) ($tab['label_tc'] ?? $tab['key']),
            ];
        }

        return $normalized !== [] ? $normalized : SitePageLayout::defaultSearchResultSettings()['tabs'];
    }

    /**
     * @return array<string, mixed>
     */
    public function filtersForTab(string $tabKey): array
    {
        return match ($tabKey) {
            self::TAB_OFFERS => $this->offersTabFilters(),
            self::TAB_SHOPS, self::TAB_INFO => $this->fullAmenityFilters(),
            default => [],
        };
    }

    /**
     * @return array<int, array{id: int, label: string, label_tc: string}>
     */
    public function rootMachineTypes(): array
    {
        return Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'label', 'label_tc'])
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'label' => $category->label,
                'label_tc' => $category->label_tc ?: $category->label,
            ])
            ->values()
            ->all();
    }

    public function resolveFilterCategoryId(): ?int
    {
        $settings = $this->resolvedSettings();
        $id = isset($settings['filter_category_id']) ? (int) $settings['filter_category_id'] : 0;

        if ($id > 0 && Category::query()->whereNull('parent_id')->where('id', $id)->exists()) {
            return $id;
        }

        $fallback = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->where('label', 'Indoor Play Area')
            ->value('id');

        return $fallback ? (int) $fallback : null;
    }

    /**
     * @return array<string, mixed>
     */
    private function offersTabFilters(): array
    {
        return [
            'machine_types' => $this->rootMachineTypes(),
            'groups' => $this->mapGroups(
                $this->filterGroupsQuery()->whereIn('label', self::OFFERS_AMENITY_GROUP_LABELS)->get()
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function fullAmenityFilters(): array
    {
        return [
            'groups' => $this->mapGroups($this->filterGroupsQuery()->get()),
        ];
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder<CategoryGroup>
     */
    private function filterGroupsQuery()
    {
        $categoryId = $this->resolveFilterCategoryId();
        if ($categoryId === null) {
            return CategoryGroup::query()->whereRaw('1 = 0');
        }

        return CategoryGroup::query()
            ->where('category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with(['filterOptions' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')]);
    }

    /**
     * @param  Collection<int, CategoryGroup>  $groups
     * @return array<int, array<string, mixed>>
     */
    private function mapGroups(Collection $groups): array
    {
        return $groups->map(function (CategoryGroup $group): array {
            return [
                'id' => $group->id,
                'label' => $group->label,
                'label_tc' => $group->label_tc ?: $group->label,
                'options' => $group->filterOptions->map(fn ($option) => [
                    'id' => $option->id,
                    'label' => $option->label,
                    'label_tc' => $option->label_tc ?: $option->label,
                ])->values()->all(),
            ];
        })->values()->all();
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
