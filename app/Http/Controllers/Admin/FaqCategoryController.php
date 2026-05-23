<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqCategoryUpdateRequest;
use App\Models\FaqCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FaqCategoryController extends Controller
{
    public function index(): View
    {
        $categories = FaqCategory::query()
            ->withCount('items')
            ->orderBy('sort_order')
            ->get();

        return view('admin.faq.categories.index', [
            'categories' => $categories,
            'iconKeys' => FaqCategory::iconKeys(),
        ]);
    }

    public function edit(FaqCategory $faq_category): View
    {
        return view('admin.faq.categories.edit', [
            'category' => $faq_category,
            'iconKeys' => FaqCategory::iconKeys(),
        ]);
    }

    public function update(FaqCategoryUpdateRequest $request, FaqCategory $faq_category): RedirectResponse
    {
        $faq_category->fill($request->validated());
        $faq_category->sort_order = max(0, (int) ($request->input('sort_order', 0)));
        $faq_category->save();

        return redirect()
            ->route('admin.faq.categories.index')
            ->with('success', 'FAQ category saved.');
    }
}
