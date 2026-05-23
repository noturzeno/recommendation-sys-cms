<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AboutUsPageUpdateRequest;
use App\Models\AboutUsPage;
use App\Models\SitePageLayout;
use App\Services\Admin\AboutUsPageService;
use App\Services\Admin\SitePageLayoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AboutUsPageController extends Controller
{
    public function __construct(
        private AboutUsPageService $aboutUsPageService,
        private SitePageLayoutService $sitePageLayoutService
    ) {}

    public function edit(): View
    {
        $page = AboutUsPage::instance();
        $layout = SitePageLayout::forPageKey('about_us');

        return view('admin.page.about-us', compact('page', 'layout'));
    }

    public function update(AboutUsPageUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $layout = SitePageLayout::forPageKey('about_us');
        $this->sitePageLayoutService->updateTopBanner($layout, $validated);

        $page = AboutUsPage::instance();
        $this->aboutUsPageService->update($page, $validated);

        return redirect()
            ->route('admin.page.about-us.edit')
            ->with('success', 'About Us page saved.');
    }
}
