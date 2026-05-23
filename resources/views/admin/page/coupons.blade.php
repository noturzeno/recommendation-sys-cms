@extends('admin.layouts.app')

@section('title', 'Coupon listing page')
@section('page-title', 'Coupon listing page')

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
@endphp

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Promote', 'url' => null],
            ['label' => 'Coupons', 'url' => route('admin.simple_coupons.index')],
            ['label' => 'Listing page', 'url' => null],
        ],
    ])

    @if(session('success'))
        <div class="mb-4 p-4 text-sm rounded-lg border border-black/10 bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]">
            {{ session('success') }}
        </div>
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
        <a href="{{ route('admin.simple_coupons.index') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">← Back to coupons</a>
        <a href="{{ route('admin.promote.ad-placements.index') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Ad placements</a>
    </div>

    <form action="{{ route('admin.page.coupons.update') }}" method="post" class="space-y-6 max-w-5xl">
        @csrf
        @method('put')

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Listing hero banner</h2>
            <p class="text-sm text-[#615d59] mb-6">Pink hero strip shown at the top of the coupon listing page (Figma: 優惠券 / 筍到不得鳥).</p>
            @include('admin.page.partials.responsive-top-banner', [
                'layout' => $layout,
                'bannerUrls' => $bannerUrls,
                'bannerTabs' => $bannerTabs,
                'activeBannerTab' => $activeBannerTab,
                'aspectHint' => 'Desktop hero ~1920 × 330 px. Tablet and mobile variants optional.',
                'tabsClass' => 'page-banner-tabs',
            ])
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">FAQ section header</h2>
            <p class="text-sm text-[#615d59] mb-4">“查看更多” link beside 常見問題 on the listing page.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="faq_see_more_label" class="block text-sm font-medium text-[#615d59] mb-1">Link label</label>
                    <input type="text" id="faq_see_more_label" name="faq_see_more_label" maxlength="120"
                        value="{{ old('faq_see_more_label', $layout->faq_see_more_label) }}"
                        placeholder="查看更多"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                </div>
                <div>
                    <label for="faq_see_more_url" class="block text-sm font-medium text-[#615d59] mb-1">Link URL</label>
                    <input type="text" id="faq_see_more_url" name="faq_see_more_url" maxlength="500"
                        value="{{ old('faq_see_more_url', $layout->faq_see_more_url) }}"
                        placeholder="/faq or https://…"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                </div>
            </div>
        </div>

        <div>
            <button type="submit" class="px-6 py-2.5 bg-[#0075de] text-white text-sm font-semibold rounded-lg hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                Save listing page
            </button>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
    .page-banner-tabs .page-banner-tab[aria-selected="true"] {
        background-color: #f6f5f4; color: #0075de;
        border-color: rgba(0,0,0,0.1); border-bottom-color: #f6f5f4; position: relative; z-index: 1;
    }
    .page-banner-tabs .page-banner-tab[aria-selected="false"] { color: #615d59; background: transparent; border-color: transparent; }
    .page-banner-tabs .page-banner-tab[aria-selected="false"]:hover { color: rgba(0,0,0,0.95); background: rgba(0,0,0,0.03); }
</style>
@endpush

@include('admin.page.partials.responsive-top-banner-scripts')
