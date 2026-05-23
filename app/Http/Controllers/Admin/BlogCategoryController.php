<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Repositories\Admin\BlogCategoryRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    public function __construct(
        protected BlogCategoryRepository $blogCategoryRepository
    ) {}

    public function index(Request $request): View
    {
        $categories = $this->blogCategoryRepository->getAll(
            $request->only(['search', 'is_active']),
            15
        );

        return view('admin.blog.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.blog.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'icon_url' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name_en']);
        }

        $this->blogCategoryRepository->create($validated);

        return redirect()->route('admin.content.blog-categories.index')
            ->with('success', __('Blog category created.'));
    }

    public function edit(BlogCategory $blogCategory): View
    {
        return view('admin.blog.categories.edit', compact('blogCategory'));
    }

    public function update(Request $request, BlogCategory $blogCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name_en' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'icon_url' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        $this->blogCategoryRepository->update($blogCategory->id, $validated);

        return redirect()->route('admin.content.blog-categories.index')
            ->with('success', __('Blog category updated.'));
    }

    public function destroy(BlogCategory $blogCategory): RedirectResponse
    {
        $this->blogCategoryRepository->delete($blogCategory->id);

        return redirect()->route('admin.content.blog-categories.index')
            ->with('success', __('Blog category deleted.'));
    }
}
