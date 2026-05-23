@extends('admin.layouts.app')

@section('title', 'Guide page')
@section('page-title', 'Guide page')

@php
    $bannerUrls = ['desktop' => null, 'tablet' => null, 'mobile' => null];
    foreach (['desktop' => $layout->top_banner_image_path, 'tablet' => $layout->top_banner_tablet_image_path, 'mobile' => $layout->top_banner_mobile_image_path] as $k => $path) {
        if ($path) {
            $bannerUrls[$k] = str_starts_with($path, 'http') ? $path : \Illuminate\Support\Facades\Storage::disk('public')->url($path);
        }
    }
    $bannerTabs = [
        'desktop' => ['label' => 'Desktop', 'clear' => 'clear_top_banner_desktop', 'current' => 'current_top_banner_image_desktop', 'path' => $layout->top_banner_image_path],
        'tablet' => ['label' => 'Tablet', 'clear' => 'clear_top_banner_tablet', 'current' => 'current_top_banner_image_tablet', 'path' => $layout->top_banner_tablet_image_path],
        'mobile' => ['label' => 'Mobile', 'clear' => 'clear_top_banner_mobile', 'current' => 'current_top_banner_image_mobile', 'path' => $layout->top_banner_mobile_image_path],
    ];
    $activeBannerTab = 'desktop';
    $featuredSection = old('featured_promos_section', $settings['featured_promos_section'] ?? []);
    if (! is_array($featuredSection)) {
        $featuredSection = [];
    }
@endphp

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Page', 'url' => null],
            ['label' => 'Guide page', 'url' => null],
        ],
    ])

    @if(session('success'))
        <div class="mb-4 p-4 text-sm rounded-lg border border-black/10 bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 text-sm bg-red-50 border-l-4 border-red-500 rounded-r-lg">
            <ul class="list-disc list-inside text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('admin.shops.index') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Shops</a>
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Categories (tabs / 機種)</a>
        <a href="{{ route('admin.simple_coupons.index') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Coupons</a>
        <a href="{{ route('admin.promote.ad-placements.index') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Ad placements</a>
    </div>

    <form action="{{ route('admin.page.guide.update') }}" method="post" class="space-y-6 max-w-5xl">
        @csrf
        @method('put')

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Hero banner</h2>
            <p class="text-sm text-[#615d59] mb-4">Figma: xBirds 專屬攻略 page hero. Alt text is shown as the page title on the storefront.</p>
            @include('admin.page.partials.responsive-top-banner', [
                'layout' => $layout,
                'bannerUrls' => $bannerUrls,
                'bannerTabs' => $bannerTabs,
                'activeBannerTab' => $activeBannerTab,
                'aspectHint' => 'Desktop hero ~1920 × 330 px. Tablet and mobile variants optional.',
                'tabsClass' => 'page-banner-tabs',
            ])
            <div class="mt-4">
                <label for="top_banner_alt_text" class="block text-sm font-medium text-[#615d59] mb-1">Hero title (alt text)</label>
                <input type="text" id="top_banner_alt_text" name="top_banner_alt_text" maxlength="512"
                    value="{{ old('top_banner_alt_text', $layout->top_banner_alt_text) }}"
                    placeholder="xBirds 專屬攻略"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">精選優惠 carousel</h2>
            <p class="text-sm text-[#615d59] mb-4">Section header on the guide page. Promo cards are sourced from each shop’s promotions (Admin → Shop → Promotions).</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Section title</label>
                    <input type="text" name="featured_promos_section[title]" maxlength="512"
                        value="{{ old('featured_promos_section.title', $featuredSection['title'] ?? '精選優惠') }}"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Subtitle</label>
                    <textarea name="featured_promos_section[subtitle]" rows="2" maxlength="512"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">{{ old('featured_promos_section.subtitle', $featuredSection['subtitle'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#615d59] mb-1">See more label</label>
                    <input type="text" name="featured_promos_section[see_more_label]" maxlength="120"
                        value="{{ old('featured_promos_section.see_more_label', $featuredSection['see_more_label'] ?? '查看更多') }}"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#615d59] mb-1">See more URL</label>
                    <input type="text" name="featured_promos_section[see_more_url]" maxlength="2048"
                        value="{{ old('featured_promos_section.see_more_url', $featuredSection['see_more_url'] ?? '/coupons') }}"
                        placeholder="/coupons"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Shop listing grid</h2>
            <p class="text-sm text-[#615d59]">Tabs, 機種 filters, and shop cards are managed elsewhere:</p>
            <ul class="mt-3 text-sm text-[#615d59] list-disc list-inside space-y-1">
                <li><strong>Listing tabs</strong> — Categories → enable “Shop listing tab” on root categories (max 10)</li>
                <li><strong>機種 filters</strong> — Sub-categories under each tab category</li>
                <li><strong>Card content</strong> — Shops → listing card fields (badge, promo chips, sort order)</li>
            </ul>
            <p class="mt-3 text-xs text-[#a39e98]">Storefront API: <code class="bg-black/[0.05] px-1 rounded">GET /api/shops/meta</code> and <code class="bg-black/[0.05] px-1 rounded">GET /api/shops</code></p>
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Display ads</h2>
            <p class="text-sm text-[#615d59] mb-2">Inline and footer ad slots for this page use placement keys:</p>
            <ul class="text-sm text-[#615d59] list-disc list-inside space-y-1">
                <li><code class="text-xs bg-black/[0.05] px-1 rounded">guide_inline_banner</code></li>
                <li><code class="text-xs bg-black/[0.05] px-1 rounded">guide_leaderboard</code></li>
                <li><code class="text-xs bg-black/[0.05] px-1 rounded">guide_footer_banner</code></li>
            </ul>
            <a href="{{ route('admin.promote.ad-placements.index') }}" class="inline-flex mt-4 text-sm font-semibold text-[#0075de] hover:underline">Manage ad placements →</a>
        </div>

        <button type="submit" class="px-6 py-2.5 bg-[#0075de] text-white text-sm font-semibold rounded-lg hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            Save guide page
        </button>
    </form>
</div>
@endsection

@push('styles')
<style>
    .page-banner-tabs [role="tab"][aria-selected="true"] {
        background: #f2f9ff;
        color: #0075de;
        border-color: rgba(0, 117, 222, 0.25);
    }
</style>
@endpush
