<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SitePageCollaborationUpdateRequest;
use App\Http\Requests\Admin\SitePageCouponsBannerUpdateRequest;
use App\Http\Requests\Admin\SitePageFaqBannerUpdateRequest;
use App\Http\Requests\Admin\SitePageGuideUpdateRequest;
use App\Http\Requests\Admin\SitePageHomeUpdateRequest;
use App\Http\Requests\Admin\SitePageNotificationUpdateRequest;
use App\Http\Requests\Admin\SitePageSearchResultUpdateRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\PromotionLandingPage;
use App\Models\Region;
use App\Models\Shop;
use App\Models\SitePageLayout;
use App\Services\Admin\SitePageLayoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class SitePageLayoutController extends Controller
{
    public function __construct(
        private SitePageLayoutService $sitePageLayoutService
    ) {}

    public function editHome(): View
    {
        $layout = SitePageLayout::forPageKey('home');
        $settings = $layout->home_settings;
        if (! is_array($settings)) {
            $settings = [];
        }

        return view('admin.page.home', [
            'layout' => $layout,
            'settings' => array_replace_recursive(SitePageLayout::defaultHomeSettings(), $settings),
            'promotionLandings' => PromotionLandingPage::query()
                ->orderBy('title')
                ->get(['id', 'title', 'slug', 'status', 'card_image_url']),
            'blogCategories' => BlogCategory::query()->orderBy('name_en')->get(['id', 'name_en']),
            'blogPosts' => BlogPost::query()
                ->where('status', BlogPost::STATUS_PUBLISHED)
                ->orderByDesc('sort_order')
                ->orderByDesc('published_at')
                ->limit(200)
                ->get(['id', 'title_en', 'title_tc', 'blog_category_id']),
            'regions' => Region::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name']),
            'shops' => Shop::query()
                ->where('is_active', true)
                ->orderBy('label')
                ->get(['id', 'label', 'slug']),
        ]);
    }

    public function updateHome(SitePageHomeUpdateRequest $request): RedirectResponse
    {
        $layout = SitePageLayout::forPageKey('home');
        $validated = $request->validated();
        $this->sitePageLayoutService->updateTopBanner($layout, $validated);
        if ($request->has('hero_slides')) {
            $layout->refresh();
            $this->sitePageLayoutService->updateHeroSlides($layout, $validated['hero_slides'] ?? []);
        }
        if ($request->has('home_category_carousel')) {
            $layout->refresh();
            $this->sitePageLayoutService->updateHomeCategoryCarousel($layout, $validated['home_category_carousel'] ?? []);
        }
        if ($this->requestIncludesHomeSettings($request)) {
            $layout->refresh();
            $this->sitePageLayoutService->updateHomeSettings($layout, $validated);
        }

        return redirect()
            ->route('admin.page.home.edit')
            ->with('success', 'Home page saved.');
    }

    private function requestIncludesHomeSettings(SitePageHomeUpdateRequest $request): bool
    {
        $keys = [
            'featured_promos_section',
            'coupons_section',
            'top_ranking_section',
            'info_section',
            'latest_promos_section',
            'guide_section',
            'popular_locations_section',
            'features_section',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                return true;
            }
        }

        return false;
    }

    public function editCoupons(): View
    {
        $layout = SitePageLayout::forPageKey('coupons');

        return view('admin.page.coupons', compact('layout'));
    }

    public function updateCoupons(SitePageCouponsBannerUpdateRequest $request): RedirectResponse
    {
        $layout = SitePageLayout::forPageKey('coupons');
        $validated = $request->validated();
        $this->sitePageLayoutService->updateTopBanner($layout, $validated);
        $layout->faq_see_more_label = $validated['faq_see_more_label'] ?? null;
        $layout->faq_see_more_url = $validated['faq_see_more_url'] ?? null;
        $layout->save();

        return redirect()
            ->route('admin.page.coupons.edit')
            ->with('success', 'Coupon listing page saved.');
    }

    public function editFaq(): View
    {
        $layout = SitePageLayout::forPageKey('faq');

        return view('admin.page.faq', compact('layout'));
    }

    public function updateFaq(SitePageFaqBannerUpdateRequest $request): RedirectResponse
    {
        $layout = SitePageLayout::forPageKey('faq');
        $this->sitePageLayoutService->updateTopBanner($layout, $request->validated());

        return redirect()
            ->route('admin.page.faq.edit')
            ->with('success', 'FAQ page saved.');
    }

    public function editGuide(): View
    {
        $layout = SitePageLayout::forPageKey('guide');
        $settings = $layout->guide_settings;
        if (! is_array($settings)) {
            $settings = SitePageLayout::defaultGuideSettings();
        }

        return view('admin.page.guide', [
            'layout' => $layout,
            'settings' => array_merge(SitePageLayout::defaultGuideSettings(), $settings),
        ]);
    }

    public function updateGuide(SitePageGuideUpdateRequest $request): RedirectResponse
    {
        $layout = SitePageLayout::forPageKey('guide');
        $validated = $request->validated();
        $this->sitePageLayoutService->updateTopBanner($layout, $validated);
        $layout->refresh();
        $this->sitePageLayoutService->updateGuideSettings($layout, $validated);

        return redirect()
            ->route('admin.page.guide.edit')
            ->with('success', 'Guide page saved.');
    }

    public function editSearchResult(): View
    {
        $layout = SitePageLayout::forPageKey('search_result');
        $settings = $layout->search_result_settings;
        if (! is_array($settings)) {
            $settings = SitePageLayout::defaultSearchResultSettings();
        }

        return view('admin.page.search-result', [
            'layout' => $layout,
            'settings' => array_merge(SitePageLayout::defaultSearchResultSettings(), $settings),
            'rootCategories' => Category::query()
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('label')
                ->get(['id', 'label', 'label_tc']),
            'promotionLandings' => PromotionLandingPage::query()
                ->orderBy('title')
                ->get(['id', 'title', 'slug', 'status', 'card_image_url']),
            'blogCategories' => BlogCategory::query()->orderBy('name_en')->get(['id', 'name_en']),
            'blogPosts' => BlogPost::query()
                ->where('status', BlogPost::STATUS_PUBLISHED)
                ->orderByDesc('sort_order')
                ->orderByDesc('published_at')
                ->limit(200)
                ->get(['id', 'title_en', 'title_tc', 'blog_category_id']),
        ]);
    }

    public function updateSearchResult(SitePageSearchResultUpdateRequest $request): RedirectResponse
    {
        $layout = SitePageLayout::forPageKey('search_result');
        $this->sitePageLayoutService->updateSearchResultSettings($layout, $request->validated());

        return redirect()
            ->route('admin.page.search-result.edit')
            ->with('success', 'Search result page saved.');
    }

    public function editCollaboration(): View
    {
        $layout = SitePageLayout::forPageKey('collaboration');
        $settings = $layout->collaboration_settings;
        if (! is_array($settings)) {
            $settings = SitePageLayout::defaultCollaborationSettings();
        }

        return view('admin.page.collaboration', [
            'layout'   => $layout,
            'settings' => array_replace_recursive(SitePageLayout::defaultCollaborationSettings(), $settings),
        ]);
    }

    public function updateCollaboration(SitePageCollaborationUpdateRequest $request): RedirectResponse
    {
        $layout = SitePageLayout::forPageKey('collaboration');
        $this->sitePageLayoutService->updateCollaborationSettings($layout, $request->validated());

        return redirect()
            ->route('admin.page.collaboration.edit')
            ->with('success', 'Collaboration page saved.');
    }

    public function editNotifications(string $pageKey): View
    {
        $this->assertNotificationPageKey($pageKey);
        $layout = SitePageLayout::forPageKey($pageKey);
        $notificationPages = $this->notificationPages();
        $currentPageLabel = $notificationPages->firstWhere('key', $pageKey)['label'] ?? $pageKey;

        return view('admin.page.notifications', compact('layout', 'pageKey', 'notificationPages', 'currentPageLabel'));
    }

    public function updateNotifications(SitePageNotificationUpdateRequest $request, string $pageKey): RedirectResponse
    {
        $this->assertNotificationPageKey($pageKey);
        $layout = SitePageLayout::forPageKey($pageKey);
        $this->sitePageLayoutService->updateNotificationBar($layout, $request->validated());

        return redirect()
            ->route('admin.page.notifications.edit', ['pageKey' => $pageKey])
            ->with('success', 'Notification bar saved.');
    }

    /**
     * @return Collection<int, array{key: string, label: string}>
     */
    private function notificationPages(): Collection
    {
        return collect(config('site_page_layout.notification_pages', []))
            ->map(fn (array $row) => [
                'key' => (string) ($row['key'] ?? ''),
                'label' => (string) ($row['label'] ?? $row['key'] ?? ''),
            ])
            ->filter(fn (array $row) => $row['key'] !== '');
    }

    private function assertNotificationPageKey(string $pageKey): void
    {
        $allowed = $this->notificationPages()->pluck('key')->all();
        if (! in_array($pageKey, $allowed, true)) {
            throw new NotFoundHttpException;
        }
    }
}
