<?php

namespace App\Repositories\Admin;

use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository
{
    protected Category $model;

    public function __construct(Category $model)
    {
        $this->model = $model;
    }

    /**
     * Get root (parent) categories with children, groups, options and shop counts.
     * For minimal parent/sub listing view.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getRootsWithChildren(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        // Groups and options belong to parent categories only; sub-categories have no groups.
        $query = $this->model->whereNull('parent_id')->with([
            'children' => function ($q) use ($filters) {
                $q->withCount('shops')->orderBy('sort_order')->orderBy('id');
                if (isset($filters['search']) && trim($filters['search']) !== '') {
                    $q->where('label', 'like', '%'.trim($filters['search']).'%');
                }
                if (isset($filters['is_active']) && $filters['is_active'] !== '') {
                    $q->where('is_active', (bool) $filters['is_active']);
                }
            },
            'categoryGroups' => fn ($q) => $q->orderBy('sort_order')->with(['filterOptions' => fn ($q2) => $q2->orderBy('sort_order')]),
        ])->withCount('shops')->orderBy('sort_order')->orderBy('id');

        if (isset($filters['search']) && trim($filters['search']) !== '') {
            $query->where('label', 'like', '%'.trim($filters['search']).'%');
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        $sortBy = $filters['sort_by'] ?? null;
        $sortOrder = $filters['sort_order'] ?? 'asc';
        $allowedSort = ['id', 'label', 'is_active', 'created_at', 'sort_order'];
        if ($sortBy && in_array($sortBy, $allowedSort, true)) {
            $query->reorder($sortBy, $sortOrder === 'desc' ? 'desc' : 'asc')->orderBy('id');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get paginated categories with filters and related data.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with([
            'parent:id,label',
            'children:id,parent_id,label,is_active',
            'categoryGroups' => fn ($q) => $q->orderBy('sort_order')->with(['filterOptions' => fn ($q2) => $q2->orderBy('sort_order')]),
        ])->withCount('shops');

        if (isset($filters['search']) && trim($filters['search']) !== '') {
            $term = '%'.trim($filters['search']).'%';
            $query->where(function ($q) use ($term) {
                $q->where('label', 'like', $term);
            });
        }

        if (isset($filters['parent_id'])) {
            if ($filters['parent_id'] === 'null' || $filters['parent_id'] === '') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', (int) $filters['parent_id']);
            }
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortOrder = $filters['sort_order'] ?? 'asc';
        $allowedSort = ['id', 'label', 'is_active', 'created_at'];
        if (in_array($sortBy, $allowedSort, true)) {
            $query->orderBy($sortBy, $sortOrder === 'desc' ? 'desc' : 'asc');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findById(int $id): ?Category
    {
        return $this->model->with([
            'parent',
            'children',
            'categoryGroups' => fn ($q) => $q->orderBy('sort_order')->with(['filterOptions' => fn ($q2) => $q2->orderBy('sort_order')]),
        ])->withCount('shops')->find($id);
    }

    /**
     * Get root (top-level) categories for dropdowns.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Category>
     */
    public function getRootCategories(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'label']);
    }

    /**
     * Get all categories flattened for dropdowns (optional).
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Category>
     */
    public function getAllForSelect(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->where('is_active', true)
            ->orderBy('label')
            ->get(['id', 'parent_id', 'label']);
    }

    /**
     * Get per-category details (sub-categories, groups, options) for shop forms.
     * Keyed by category id so the frontend can show details when a category is selected.
     *
     * @return array<int, array{sub_categories: array<int, array{id: int, label: string}>, groups: array<int, array{id: int, label: string, options: array<int, array{id: int, label: string}>}>}>
     */
    public function getCategoryDetailsForShops(): array
    {
        $roots = $this->model->whereNull('parent_id')
            ->where('is_active', true)
            ->with([
                'children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'),
                'categoryGroups' => fn ($q) => $q->orderBy('sort_order')->with([
                    'filterOptions' => fn ($q2) => $q2->orderBy('sort_order'),
                ]),
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $details = [];
        foreach ($roots as $root) {
            $subCategories = $root->children->map(fn ($c) => ['id' => $c->id, 'label' => $c->label])->values()->all();
            $groups = $root->categoryGroups->map(fn ($g) => [
                'id' => $g->id,
                'label' => $g->label,
                'options' => $g->filterOptions->map(fn ($o) => ['id' => $o->id, 'label' => $o->label])->values()->all(),
            ])->values()->all();
            $details[$root->id] = ['sub_categories' => $subCategories, 'groups' => $groups];
            foreach ($root->children as $child) {
                $details[$child->id] = ['sub_categories' => $subCategories, 'groups' => $groups];
            }
        }

        return $details;
    }

    /**
     * Reorder root categories by the given ordered list of IDs.
     * Only root (parent_id null) categories are updated; sort_order set to index in array.
     *
     * @param  array<int, int>  $orderedIds  [id1, id2, ...]
     */
    public function reorderRoots(array $orderedIds): void
    {
        $orderedIds = array_values(array_map('intval', $orderedIds));
        if (empty($orderedIds)) {
            return;
        }
        $rootIds = $this->model->whereNull('parent_id')->whereIn('id', $orderedIds)->pluck('id')->all();
        foreach ($orderedIds as $position => $id) {
            if (in_array($id, $rootIds, true)) {
                $this->model->where('id', $id)->update(['sort_order' => $position]);
            }
        }
    }
}
