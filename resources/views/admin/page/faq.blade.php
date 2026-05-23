@extends('admin.layouts.app')

@section('title', 'FAQ page')
@section('page-title', 'FAQ page')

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
            ['label' => 'Page', 'url' => null],
            ['label' => 'FAQ page', 'url' => null],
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
        <a href="{{ route('admin.faq.categories.index') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">FAQ categories</a>
        <a href="{{ route('admin.faq.items.index') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">FAQ items</a>
    </div>

    <form action="{{ route('admin.page.faq.update') }}" method="post" class="space-y-6 max-w-5xl">
        @csrf
        @method('put')

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Hero banner</h2>
            <p class="text-sm text-[#615d59] mb-4">Figma: 常見問題 page banner. Use alt text as the hero title on the storefront.</p>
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
                    placeholder="常見問題"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
        </div>

        <button type="submit" class="px-6 py-2.5 bg-[#0075de] text-white text-sm font-semibold rounded-lg hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            Save FAQ page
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
