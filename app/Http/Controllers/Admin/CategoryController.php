<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\Admin\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService
    ) {}

    /**
     * Show form to create category with groups and options.
     * Optional query: parent_id to pre-select parent (e.g. when adding sub-category from edit).
     */
    public function create(Request $request): View
    {
        $formData = $this->categoryService->getFormData();
        $preselectedParentId = $request->query('parent_id');

        return view('admin.categories.create', [
            'formData' => $formData,
            'preselectedParentId' => $preselectedParentId ? (int) $preselectedParentId : null,
        ]);
    }

    /**
     * Store category with groups and filter options.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:categories,id',
            'label' => 'required|string|max:255',
            'label_tc' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|file|image|mimes:jpeg,png,jpg,webp|max:2048',
            'thumbnail_library_url' => 'nullable|url|max:2048',
            'is_active' => 'nullable|boolean',
            'show_in_shop_listing_tab' => 'nullable|boolean',
            'groups' => 'nullable|array',
            'groups.*.label' => 'nullable|string|max:255',
            'groups.*.sort_order' => 'nullable|integer|min:0',
            'groups.*.is_active' => 'nullable|boolean',
            'groups.*.options' => 'nullable|array',
            'groups.*.options.*.label' => 'nullable|string|max:255',
            'groups.*.options.*.sort_order' => 'nullable|integer|min:0',
            'groups.*.options.*.thumbnail_url' => 'nullable|string|max:500',
            'groups.*.options.*.is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['show_in_shop_listing_tab'] = $request->boolean('show_in_shop_listing_tab', false);
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('categories/thumbnails', 'public');
            $validated['thumbnail_url'] = asset('storage/'.$path);
        } elseif ($request->filled('thumbnail_library_url')) {
            $validated['thumbnail_url'] = $request->input('thumbnail_library_url');
        } else {
            $validated['thumbnail_url'] = null;
        }
        unset($validated['thumbnail_library_url']);
        foreach ($validated['groups'] ?? [] as $i => &$group) {
            $group['is_active'] = ($group['is_active'] ?? true);
            $group['sort_order'] = (int) ($group['sort_order'] ?? $i);
            if (! empty($group['options'])) {
                foreach ($group['options'] as $oi => &$opt) {
                    $opt['is_active'] = ($opt['is_active'] ?? true);
                    $opt['sort_order'] = (int) ($opt['sort_order'] ?? $oi);
                }
            }
        }

        $category = $this->categoryService->createCategoryWithGroupsAndOptions($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category "'.$category->label.'" created with '.$category->categoryGroups->count().' group(s).');
    }

    /**
     * Show form to edit a category with its groups and options.
     */
    public function edit(Category $category): View
    {
        // Groups and options exist only on parent categories.
        if ($category->parent_id === null) {
            $category->loadMissing([
                'categoryGroups' => fn ($q) => $q->orderBy('sort_order')->with(['filterOptions' => fn ($q2) => $q2->orderBy('sort_order')]),
            ]);
        }
        $category->loadMissing([
            'parent',
            'children' => fn ($q) => $q->withCount('shops')->orderBy('label'),
        ]);
        $category->loadCount('shops');

        $formData = $this->categoryService->getFormData();
        $groupsForEdit = $category->parent_id === null
            ? (old('groups') ?? $category->categoryGroups->values()->all())
            : [];

        $sidebar = [
            'groups_count' => $category->categoryGroups->count(),
            'options_count' => $category->categoryGroups->sum(fn ($g) => $g->filterOptions->count()),
            'sub_categories_count' => $category->children->count(),
            'shops_count' => $category->shops_count ?? 0,
        ];

        return view('admin.categories.edit', [
            'category' => $category,
            'formData' => $formData,
            'groupsForEdit' => $groupsForEdit,
            'sidebar' => $sidebar,
        ]);
    }

    /**
     * Update a category and its groups and filter options.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:categories,id',
            'label' => 'required|string|max:255',
            'label_tc' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|file|image|mimes:jpeg,png,jpg,webp|max:2048',
            'thumbnail_library_url' => 'nullable|url|max:2048',
            'thumbnail_remove' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'show_in_shop_listing_tab' => 'nullable|boolean',
            'groups' => 'nullable|array',
            'groups.*.id' => 'nullable|integer|exists:category_groups,id',
            'groups.*.label' => 'nullable|string|max:255',
            'groups.*.sort_order' => 'nullable|integer|min:0',
            'groups.*.is_active' => 'nullable|boolean',
            'groups.*.options' => 'nullable|array',
            'groups.*.options.*.id' => 'nullable|integer|exists:category_filter_options,id',
            'groups.*.options.*.label' => 'nullable|string|max:255',
            'groups.*.options.*.sort_order' => 'nullable|integer|min:0',
            'groups.*.options.*.thumbnail_url' => 'nullable|string|max:500',
            'groups.*.options.*.is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['show_in_shop_listing_tab'] = $request->boolean('show_in_shop_listing_tab', false);

        if ($request->boolean('thumbnail_remove')) {
            $this->deleteCategoryThumbnail($category);
            $validated['thumbnail_url'] = null;
        } elseif ($request->hasFile('thumbnail')) {
            $this->deleteCategoryThumbnail($category);
            $path = $request->file('thumbnail')->store('categories/thumbnails', 'public');
            $validated['thumbnail_url'] = asset('storage/'.$path);
        } elseif ($request->filled('thumbnail_library_url')) {
            $this->deleteCategoryThumbnail($category);
            $validated['thumbnail_url'] = $request->input('thumbnail_library_url');
        } else {
            $validated['thumbnail_url'] = $category->thumbnail_url;
        }
        unset($validated['thumbnail_library_url']);

        foreach ($validated['groups'] ?? [] as $i => &$group) {
            $group['is_active'] = ($group['is_active'] ?? true);
            $group['sort_order'] = (int) ($group['sort_order'] ?? $i);
            if (! empty($group['options'])) {
                foreach ($group['options'] as $oi => &$opt) {
                    $opt['is_active'] = ($opt['is_active'] ?? true);
                    $opt['sort_order'] = (int) ($opt['sort_order'] ?? $oi);
                }
            }
        }

        $this->categoryService->updateCategoryWithGroupsAndOptions($category, $validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category "'.$category->label.'" updated.');
    }

    /**
     * Delete a category. Cascades to groups, options, children, shops per DB constraints.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $label = $category->label;
        $this->deleteCategoryThumbnail($category);
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category "'.$label.'" deleted.');
    }

    /**
     * Reorder root categories. Expects JSON body: { "order": [id1, id2, ...] }.
     */
    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*' => 'required|integer|exists:categories,id',
        ]);
        $this->categoryService->reorderRoots($validated['order']);

        return response()->json(['success' => true]);
    }

    /**
     * Display listing of categories with related data (groups, filter options, shops count).
     */
    public function index(Request $request)
    {
        $categories = $this->categoryService->getRootsWithChildren([], 50);
        $stats = $this->categoryService->getCategoryStats();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $categories,
                'stats' => $stats,
            ]);
        }

        return response()->view('admin.categories.index', [
            'categories' => $categories,
            'stats' => $stats,
        ]);
    }

    protected function deleteCategoryThumbnail(Category $category): void
    {
        if (! $category->thumbnail_url) {
            return;
        }
        $url = $category->thumbnail_url;
        if (Str::contains($url, '/storage/')) {
            $path = Str::after($url, '/storage/');
            Storage::disk('public')->delete($path);
        }
    }
}
