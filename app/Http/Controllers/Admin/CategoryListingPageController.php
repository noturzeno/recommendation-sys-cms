<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryListingPageUpdateRequest;
use App\Models\Category;
use App\Models\Shop;
use App\Services\Admin\CategoryListingPageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CategoryListingPageController extends Controller
{
    public function __construct(
        private CategoryListingPageService $listingPageService
    ) {}

    public function edit(Category $category): View
    {
        if (! $category->isRootCategory()) {
            abort(404);
        }

        $category->load(['topRankings.shop', 'categoryGroups.filterOptions']);

        $bannerUrls = ['desktop' => null, 'tablet' => null, 'mobile' => null];
        foreach ([
            'desktop' => $category->listing_hero_image_path,
            'tablet' => $category->listing_hero_tablet_image_path,
            'mobile' => $category->listing_hero_mobile_image_path,
        ] as $k => $path) {
            if ($path) {
                $bannerUrls[$k] = str_starts_with($path, 'http') ? $path : Storage::disk('public')->url($path);
            }
        }

        $carouselOptions = $this->listingPageService->carouselOptionsForCategory($category);
        $featuredCount = collect($carouselOptions)->where('is_carousel_featured', true)->count();

        $shops = Shop::query()
            ->where('category_id', $category->id)
            ->orderBy('label')
            ->get(['id', 'label']);

        $topRankings = $category->topRankings->map(fn ($row) => [
            'shop_id' => $row->shop_id,
            'sort_order' => $row->sort_order,
            'shop_label' => $row->shop?->label,
        ])->values()->all();

        return view('admin.categories.listing-page', [
            'category' => $category,
            'bannerUrls' => $bannerUrls,
            'carouselOptions' => $carouselOptions,
            'featuredCount' => $featuredCount,
            'shops' => $shops,
            'topRankings' => $topRankings,
            'maxCarouselFeatured' => CategoryListingPageService::MAX_CAROUSEL_FEATURED,
            'maxTopRankings' => CategoryListingPageService::MAX_TOP_RANKINGS,
        ]);
    }

    public function update(CategoryListingPageUpdateRequest $request, Category $category): RedirectResponse
    {
        if (! $category->isRootCategory()) {
            abort(404);
        }

        $validated = $request->validated();

        $this->listingPageService->updateListingHero($category, $validated);
        $this->listingPageService->syncCarouselFeatured($category, $validated['carousel'] ?? []);
        $this->listingPageService->syncTopRankings($category, $validated['top_rankings'] ?? []);

        return redirect()
            ->route('admin.categories.listing-page.edit', $category)
            ->with('success', 'Category listing page saved.');
    }
}
