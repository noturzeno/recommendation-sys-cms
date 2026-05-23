@extends('admin.layouts.app')

@section('title', 'Home Page')
@section('page-title', 'Home Page')

@php
    $bannerUrls = [
        'desktop' => null,
        'tablet' => null,
        'mobile' => null,
    ];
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
    foreach (array_keys($bannerTabs) as $bp) {
        if ($errors->has($bannerTabs[$bp]['current']) || $errors->has($bannerTabs[$bp]['clear'])) {
            $activeBannerTab = $bp;
            break;
        }
    }

    $heroSlides = old('hero_slides', $layout->hero_slides ?? []);
    if (! is_array($heroSlides)) {
        $heroSlides = [];
    }
    if (count($heroSlides) === 0) {
        $heroSlides = [[
            'image_desktop' => null,
            'image_tablet' => null,
            'image_mobile' => null,
            'link_url' => null,
            'link_new_tab' => false,
            'alt' => null,
        ]];
    }
    $heroBpMeta = [
        'desktop' => ['field' => 'image_desktop', 'label' => 'Desktop'],
        'tablet' => ['field' => 'image_tablet', 'label' => 'Tablet'],
        'mobile' => ['field' => 'image_mobile', 'label' => 'Mobile'],
    ];

    $categoryCarouselSource = old('home_category_carousel', $layout->home_category_carousel ?? []);
    if (! is_array($categoryCarouselSource)) {
        $categoryCarouselSource = [];
    }
    $categoryCarouselTitle = is_string($categoryCarouselSource['title'] ?? null) ? $categoryCarouselSource['title'] : '';
    $categoryCarouselSubtitle = is_string($categoryCarouselSource['subtitle'] ?? null) ? $categoryCarouselSource['subtitle'] : '';
    $categoryCarouselItems = $categoryCarouselSource['items'] ?? [];
    if (! is_array($categoryCarouselItems)) {
        $categoryCarouselItems = [];
    }
    $categoryCarouselItems = array_values($categoryCarouselItems);
    if (count($categoryCarouselItems) === 0) {
        $categoryCarouselItems = [[
            'image' => null,
            'overlay_text' => null,
            'link_url' => null,
            'link_new_tab' => false,
        ]];
    }

    $homeSettings = $settings ?? \App\Models\SitePageLayout::defaultHomeSettings();
@endphp

@section('content')
<div class="p-6 page-home-admin">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Page', 'url' => null],
            ['label' => 'Home Page', 'url' => null],
        ],
    ])

    @if(session('success'))
        <div class="mb-4 p-4 text-sm rounded-lg border border-black/10 bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 text-sm bg-red-50 border-l-4 border-red-500 rounded-r-lg">
            <p class="font-semibold text-red-800 mb-2">Please fix the following errors:</p>
            <ul class="list-disc list-inside text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.page.home.update') }}" method="post" id="homePageBannerForm" class="space-y-6 max-w-5xl">
        @csrf
        @method('put')

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Top banner ad</h2>
            <p class="text-sm text-[#615d59] mb-6">Set up to three images (desktop, tablet, mobile) via the <strong>Library</strong> file manager or by pasting an image URL. Each should use a <strong>12:1</strong> aspect ratio (e.g. desktop 1920 × 160 px, tablet ~1024 × 85, mobile ~768 × 64). One link and alt text apply to all. Configure the <a href="{{ route('admin.page.notifications.edit', ['pageKey' => 'home']) }}" class="text-[#0075de] hover:underline">notification bar</a> under <strong>Site pages</strong>.</p>

            <div class="home-banner-tabs border border-black/10 rounded-lg overflow-hidden bg-[#f6f5f4]">
                <div class="flex border-b border-black/10 bg-white px-1 pt-1 gap-0.5" role="tablist" aria-label="Banner breakpoint">
                    @foreach($bannerTabs as $bp => $cfg)
                        <button type="button"
                            id="home-banner-tab-{{ $bp }}"
                            class="home-banner-tab flex-1 sm:flex-none min-w-0 px-3 sm:px-4 py-2.5 text-sm font-semibold rounded-t-md border border-transparent -mb-px transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2"
                            role="tab"
                            aria-selected="{{ $activeBannerTab === $bp ? 'true' : 'false' }}"
                            aria-controls="home-banner-panel-{{ $bp }}"
                            data-banner-tab="{{ $bp }}">
                            {{ $cfg['label'] }}
                        </button>
                    @endforeach
                </div>

                <div class="p-4">
                    @foreach($bannerTabs as $bp => $cfg)
                        @php $publicUrl = $bannerUrls[$bp] ?? null; @endphp
                        <div id="home-banner-panel-{{ $bp }}"
                            class="home-banner-panel space-y-3"
                            role="tabpanel"
                            aria-labelledby="home-banner-tab-{{ $bp }}"
                            data-bp-panel="{{ $bp }}"
                            @if($activeBannerTab !== $bp) hidden @endif>
                            <div class="banner-breakpoint rounded-lg space-y-3" id="banner-section-{{ $bp }}" data-original-path="{{ $cfg['path'] ?? '' }}" data-original-public-url="{{ $publicUrl ?? '' }}">
                                <input type="hidden" name="{{ $cfg['clear'] }}" class="banner-clear-flag" value="{{ old($cfg['clear']) ? '1' : '0' }}" data-clear-for="{{ $bp }}">
                                <div>
                                    <label for="{{ $cfg['current'] }}" class="block text-sm font-medium text-[#31302e] mb-2">Image ({{ $cfg['label'] }})</label>
                                    <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                                        @php $topBannerHasImage = trim((string) old($cfg['current'], $cfg['path'] ?? '')) !== ''; @endphp
                                        <input type="text" id="{{ $cfg['current'] }}" name="{{ $cfg['current'] }}" value="{{ old($cfg['current'], $cfg['path']) }}"
                                            class="banner-url-input flex-1 min-w-[12rem] px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] text-sm bg-white"
                                            placeholder="https://… or choose from library" autocomplete="off">
                                        <button type="button" class="js-lfm-pick-image shrink-0 text-sm font-semibold text-[#0075de] px-3 py-2 border border-[#0075de]/30 rounded-md whitespace-nowrap bg-white">Library</button>
                                        <button type="button" class="banner-delete-btn shrink-0 text-sm font-semibold text-red-700 px-3 py-2 border border-red-200 rounded-md whitespace-nowrap bg-white hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" @if(! $topBannerHasImage) hidden @endif>Delete</button>
                                    </div>
                                    <p class="text-xs text-[#615d59] mt-1">Library opens the integrated file manager. <a href="{{ route('admin.filemanager.index') }}" class="text-[#0075de] hover:underline" target="_blank" rel="noopener noreferrer">File Manager</a> (full screen). Use <strong>Delete</strong> to remove this breakpoint’s image before saving.</p>
                                </div>

                                <div class="flex flex-wrap items-start gap-3" id="banner-preview-row-{{ $bp }}">
                                    <img src="{{ $publicUrl ?: '' }}" alt="" class="banner-lfm-preview image-src-preview max-w-full h-auto rounded-md border border-black/10 object-cover bg-white" style="max-height: 100px; aspect-ratio: 12 / 1; {{ $publicUrl ? '' : 'display: none;' }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8 pt-6 border-t border-black/10">
                <div>
                    <label for="top_banner_link_url" class="block text-sm font-medium text-[#31302e] mb-1">Link URL</label>
                    <input type="url" id="top_banner_link_url" name="top_banner_link_url" value="{{ old('top_banner_link_url', $layout->top_banner_link_url) }}" placeholder="https://"
                        class="w-full px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                </div>
                <div>
                    <label for="top_banner_alt_text" class="block text-sm font-medium text-[#31302e] mb-1">Alt text</label>
                    <input type="text" id="top_banner_alt_text" name="top_banner_alt_text" value="{{ old('top_banner_alt_text', $layout->top_banner_alt_text) }}"
                        class="w-full px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-[#31302e] cursor-pointer mt-4">
                <input type="hidden" name="top_banner_link_new_tab" value="0">
                <input type="checkbox" name="top_banner_link_new_tab" value="1" class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]" {{ old('top_banner_link_new_tab', $layout->top_banner_link_new_tab) ? 'checked' : '' }}>
                Open link in new tab
            </label>
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Hero slider</h2>
            <p class="text-sm text-[#615d59] mb-6">Large carousel below the header (separate from the <strong>Top banner ad</strong> strip). Each slide can include desktop, tablet, and mobile images. Use the Library or paste URLs. Slides with no images are discarded when you save.</p>

            <div id="hero-slides-list" class="space-y-6">
                @foreach($heroSlides as $idx => $heroSlide)
                    @php
                        $heroSlide = is_array($heroSlide) ? $heroSlide : [];
                    @endphp
                    @php
                        $activeHeroBp = 'desktop';
                        foreach ($heroBpMeta as $bpKey => $meta) {
                            if ($errors->has('hero_slides.'.$idx.'.'.$meta['field'])) {
                                $activeHeroBp = $bpKey;
                                break;
                            }
                        }
                    @endphp
                    <div class="hero-slide-row border border-black/10 rounded-lg p-4 bg-[#f6f5f4]" data-hero-slide-row>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-medium text-[#31302e]">Slide <span class="hero-slide-index-label">{{ $loop->iteration }}</span></span>
                            <div class="flex items-center gap-2">
                                <button type="button" class="hero-slide-move-up px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5" title="Move up">Up</button>
                                <button type="button" class="hero-slide-move-down px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5" title="Move down">Down</button>
                                <button type="button" class="hero-slide-remove px-2 py-1 text-xs font-medium rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>
                            </div>
                        </div>

                        <div class="hero-slide-breakpoint-tabs border border-black/10 rounded-lg overflow-hidden bg-[#f6f5f4]">
                            <div class="flex border-b border-black/10 bg-white px-1 pt-1 gap-0.5" role="tablist" aria-label="Slide {{ $loop->iteration }} image size">
                                @foreach($heroBpMeta as $bpKey => $meta)
                                    <button type="button"
                                        id="hero-slide-{{ $idx }}-tab-{{ $bpKey }}"
                                        class="hero-slide-bp-tab flex-1 sm:flex-none min-w-0 px-3 sm:px-4 py-2.5 text-sm font-semibold rounded-t-md border border-transparent -mb-px transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2"
                                        role="tab"
                                        aria-selected="{{ $activeHeroBp === $bpKey ? 'true' : 'false' }}"
                                        aria-controls="hero-slide-{{ $idx }}-panel-{{ $bpKey }}"
                                        data-hero-bp="{{ $bpKey }}">
                                        {{ $meta['label'] }}
                                    </button>
                                @endforeach
                            </div>

                            <div class="p-4">
                                @foreach($heroBpMeta as $bpKey => $meta)
                                    @php
                                        $fieldKey = $meta['field'];
                                        $path = $heroSlide[$fieldKey] ?? null;
                                        $path = is_string($path) ? $path : '';
                                        $publicHero = $path !== '' ? (str_starts_with($path, 'http') ? $path : \Illuminate\Support\Facades\Storage::disk('public')->url($path)) : null;
                                    @endphp
                                    <div id="hero-slide-{{ $idx }}-panel-{{ $bpKey }}"
                                        class="hero-slide-bp-panel space-y-3"
                                        role="tabpanel"
                                        aria-labelledby="hero-slide-{{ $idx }}-tab-{{ $bpKey }}"
                                        data-hero-bp-panel="{{ $bpKey }}"
                                        @if($activeHeroBp !== $bpKey) hidden @endif>
                                        <div class="banner-breakpoint rounded-lg space-y-3" data-original-path="{{ $path }}" data-original-public-url="{{ $publicHero ?? '' }}">
                                            <div>
                                                <label class="block text-sm font-medium text-[#31302e] mb-2">Image ({{ $meta['label'] }})</label>
                                                <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                                                    @php $heroHasImage = trim((string) old('hero_slides.'.$idx.'.'.$fieldKey, $path)) !== ''; @endphp
                                                    <input type="text" name="hero_slides[{{ $idx }}][{{ $fieldKey }}]" data-hero-name="{{ $fieldKey }}" value="{{ old('hero_slides.'.$idx.'.'.$fieldKey, $path) }}"
                                                        class="banner-url-input hero-slide-image-input flex-1 min-w-[12rem] px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] text-sm bg-white"
                                                        placeholder="https://… or choose from library" autocomplete="off">
                                                    <button type="button" class="js-lfm-pick-image shrink-0 text-sm font-semibold text-[#0075de] px-3 py-2 border border-[#0075de]/30 rounded-md whitespace-nowrap bg-white">Library</button>
                                                    <button type="button" class="banner-delete-btn shrink-0 text-sm font-semibold text-red-700 px-3 py-2 border border-red-200 rounded-md whitespace-nowrap bg-white hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" @if(! $heroHasImage) hidden @endif>Delete</button>
                                                </div>
                                                <p class="text-xs text-[#615d59] mt-1">Library opens the integrated file manager. Use <strong>Delete</strong> to remove this breakpoint’s image before saving.</p>
                                            </div>
                                            <div class="flex flex-wrap items-start gap-3">
                                                <img src="{{ $publicHero ?: '' }}" alt="" class="banner-lfm-preview image-src-preview max-w-full h-auto rounded-md border border-black/10 object-cover bg-white" style="max-height: 120px; aspect-ratio: 21 / 9; {{ $publicHero ? '' : 'display: none;' }}">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 pt-4 border-t border-black/10">
                            <div>
                                <label class="block text-sm font-medium text-[#31302e] mb-1">Link URL</label>
                                <input type="url" name="hero_slides[{{ $idx }}][link_url]" data-hero-name="link_url" value="{{ old('hero_slides.'.$idx.'.link_url', $heroSlide['link_url'] ?? '') }}" placeholder="https://"
                                    class="w-full px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] text-sm bg-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#31302e] mb-1">Alt text</label>
                                <input type="text" name="hero_slides[{{ $idx }}][alt]" data-hero-name="alt" value="{{ old('hero_slides.'.$idx.'.alt', $heroSlide['alt'] ?? '') }}"
                                    class="w-full px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] text-sm bg-white">
                            </div>
                        </div>
                        <label class="inline-flex items-center gap-2 text-sm text-[#31302e] cursor-pointer mt-3">
                            <input type="checkbox" name="hero_slides[{{ $idx }}][link_new_tab]" data-hero-name="link_new_tab" value="1" class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]" {{ old('hero_slides.'.$idx.'.link_new_tab', $heroSlide['link_new_tab'] ?? false) ? 'checked' : '' }}>
                            Open link in new tab
                        </label>
                    </div>
                @endforeach
            </div>

            <button type="button" id="add-hero-slide" class="mt-4 px-4 py-2 text-sm font-semibold rounded-md border border-black/10 bg-white text-[#0075de] hover:bg-[#f2f9ff]">
                <i class="fas fa-plus mr-2"></i>Add slide
            </button>
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Category carousel</h2>
            <p class="text-sm text-[#615d59] mb-6">Horizontal cards shown <strong>below the hero slider</strong> (not part of the hero). Set the section heading, then add cards with image, on-image text, and optional landing URL. Use the Library or paste image URLs. Cards with no image are removed when you save.</p>

            <div class="space-y-4 mb-6">
                <div>
                    <label for="home_category_carousel_title" class="block text-sm font-medium text-[#31302e] mb-1">Section title</label>
                    <input type="text" id="home_category_carousel_title" name="home_category_carousel[title]" value="{{ old('home_category_carousel.title', $categoryCarouselTitle) }}"
                        class="w-full px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] text-sm bg-white"
                        placeholder="Main heading above the carousel">
                </div>
                <div>
                    <label for="home_category_carousel_subtitle" class="block text-sm font-medium text-[#31302e] mb-1">Section subtitle</label>
                    <textarea id="home_category_carousel_subtitle" name="home_category_carousel[subtitle]" rows="2"
                        class="w-full px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] text-sm bg-white"
                        placeholder="Supporting line under the title">{{ old('home_category_carousel.subtitle', $categoryCarouselSubtitle) }}</textarea>
                </div>
            </div>

            <div id="category-carousel-items-list" class="space-y-6">
                @foreach($categoryCarouselItems as $ccIdx => $ccItem)
                    @php
                        $ccItem = is_array($ccItem) ? $ccItem : [];
                        $ccImage = $ccItem['image'] ?? null;
                        $ccImage = is_string($ccImage) ? $ccImage : '';
                        $ccPublic = $ccImage !== '' ? (str_starts_with($ccImage, 'http') ? $ccImage : \Illuminate\Support\Facades\Storage::disk('public')->url($ccImage)) : null;
                    @endphp
                    <div class="category-carousel-item-row border border-black/10 rounded-lg p-4 bg-[#f6f5f4]" data-category-carousel-item-row>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-medium text-[#31302e]">Card <span class="category-carousel-item-index-label">{{ $loop->iteration }}</span></span>
                            <div class="flex items-center gap-2">
                                <button type="button" class="category-carousel-item-move-up px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5" title="Move up">Up</button>
                                <button type="button" class="category-carousel-item-move-down px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5" title="Move down">Down</button>
                                <button type="button" class="category-carousel-item-remove px-2 py-1 text-xs font-medium rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>
                            </div>
                        </div>

                        <div class="banner-breakpoint rounded-lg space-y-3" data-original-path="{{ $ccImage }}" data-original-public-url="{{ $ccPublic ?? '' }}">
                            <div>
                                <label class="block text-sm font-medium text-[#31302e] mb-2">Card image</label>
                                <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                                    @php $ccHasImage = trim((string) old('home_category_carousel.items.'.$ccIdx.'.image', $ccImage)) !== ''; @endphp
                                    <input type="text" name="home_category_carousel[items][{{ $ccIdx }}][image]" data-cc-item-field="image" value="{{ old('home_category_carousel.items.'.$ccIdx.'.image', $ccImage) }}"
                                        class="banner-url-input flex-1 min-w-[12rem] px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] text-sm bg-white"
                                        placeholder="https://… or choose from library" autocomplete="off">
                                    <button type="button" class="js-lfm-pick-image shrink-0 text-sm font-semibold text-[#0075de] px-3 py-2 border border-[#0075de]/30 rounded-md whitespace-nowrap bg-white">Library</button>
                                    <button type="button" class="banner-delete-btn shrink-0 text-sm font-semibold text-red-700 px-3 py-2 border border-red-200 rounded-md whitespace-nowrap bg-white hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" @if(! $ccHasImage) hidden @endif>Delete</button>
                                </div>
                                <p class="text-xs text-[#615d59] mt-1">Library opens the integrated file manager. Use <strong>Delete</strong> to clear the image before saving.</p>
                            </div>
                            <div class="flex flex-wrap items-start gap-3">
                                <img src="{{ $ccPublic ?: '' }}" alt="" class="banner-lfm-preview image-src-preview max-w-full h-auto rounded-md border border-black/10 object-cover bg-white" style="max-height: 120px; aspect-ratio: 4 / 3; {{ $ccPublic ? '' : 'display: none;' }}">
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-black/10 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-[#31302e] mb-1">Overlay text</label>
                                <textarea name="home_category_carousel[items][{{ $ccIdx }}][overlay_text]" data-cc-item-field="overlay_text" rows="2"
                                    class="w-full px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] text-sm bg-white"
                                    placeholder="Text on the card (use a line break for two lines)">{{ old('home_category_carousel.items.'.$ccIdx.'.overlay_text', $ccItem['overlay_text'] ?? '') }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#31302e] mb-1">Landing URL</label>
                                <input type="text" name="home_category_carousel[items][{{ $ccIdx }}][link_url]" data-cc-item-field="link_url" value="{{ old('home_category_carousel.items.'.$ccIdx.'.link_url', $ccItem['link_url'] ?? '') }}"
                                    class="w-full px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] text-sm bg-white"
                                    placeholder="https://… or /path">
                            </div>
                            <label class="inline-flex items-center gap-2 text-sm text-[#31302e] cursor-pointer">
                                <input type="checkbox" name="home_category_carousel[items][{{ $ccIdx }}][link_new_tab]" data-cc-item-field="link_new_tab" value="1" class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]" {{ old('home_category_carousel.items.'.$ccIdx.'.link_new_tab', $ccItem['link_new_tab'] ?? false) ? 'checked' : '' }}>
                                Open link in new tab
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" id="add-category-carousel-item" class="mt-4 px-4 py-2 text-sm font-semibold rounded-md border border-black/10 bg-white text-[#0075de] hover:bg-[#f2f9ff]">
                <i class="fas fa-plus mr-2"></i>Add card
            </button>
        </div>

        @include('admin.page.home.partials.featured-promos-section', [
            'sectionKey' => 'featured_promos_section',
            'section' => old('featured_promos_section', $homeSettings['featured_promos_section'] ?? []),
            'heading' => '精選優惠',
            'description' => 'Homepage featured promotion landing carousel. Set card images on each promotion landing page.',
        ])

        @include('admin.page.home.partials.coupons-section', [
            'section' => old('coupons_section', $homeSettings['coupons_section'] ?? []),
        ])

        @include('admin.page.home.partials.top-ranking-section', [
            'section' => old('top_ranking_section', $homeSettings['top_ranking_section'] ?? []),
        ])

        @include('admin.page.home.partials.blog-section', [
            'sectionKey' => 'info_section',
            'section' => old('info_section', $homeSettings['info_section'] ?? []),
            'heading' => 'xBirds 情報區',
            'description' => 'Blog cards for the homepage intelligence section. Pin specific posts or filter by blog category.',
        ])

        @include('admin.page.home.partials.featured-promos-section', [
            'sectionKey' => 'latest_promos_section',
            'section' => old('latest_promos_section', $homeSettings['latest_promos_section'] ?? []),
            'heading' => '更多著數 🤩 機不可失！',
            'description' => 'Second promotion landing carousel on the homepage.',
        ])

        @include('admin.page.home.partials.blog-section', [
            'sectionKey' => 'guide_section',
            'section' => old('guide_section', $homeSettings['guide_section'] ?? []),
            'heading' => 'xBirds 專屬攻略',
            'description' => 'Guide / strategy blog cards on the homepage.',
        ])

        @include('admin.page.home.partials.popular-locations-section', [
            'section' => old('popular_locations_section', $homeSettings['popular_locations_section'] ?? []),
        ])

        @include('admin.page.home.partials.features-section', [
            'section' => old('features_section', $homeSettings['features_section'] ?? []),
        ])

        @include('admin.page.home.partials.display-ads-section')

        <div class="flex justify-end gap-3">
            <button type="submit" class="px-6 py-2 bg-[#0075de] text-white font-semibold rounded-md hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                <i class="fas fa-save mr-2"></i>Save
            </button>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
    .home-banner-tabs .home-banner-tab[aria-selected="true"] {
        background-color: #f6f5f4;
        color: #0075de;
        border-color: rgba(0, 0, 0, 0.1);
        border-bottom-color: #f6f5f4;
        position: relative;
        z-index: 1;
    }
    .home-banner-tabs .home-banner-tab[aria-selected="false"] {
        color: #615d59;
        background-color: transparent;
        border-color: transparent;
    }
    .home-banner-tabs .home-banner-tab[aria-selected="false"]:hover {
        color: rgba(0, 0, 0, 0.95);
        background-color: rgba(0, 0, 0, 0.03);
    }

    .hero-slide-breakpoint-tabs .hero-slide-bp-tab[aria-selected="true"] {
        background-color: #f6f5f4;
        color: #0075de;
        border-color: rgba(0, 0, 0, 0.1);
        border-bottom-color: #f6f5f4;
        position: relative;
        z-index: 1;
    }
    .hero-slide-breakpoint-tabs .hero-slide-bp-tab[aria-selected="false"] {
        color: #615d59;
        background-color: transparent;
        border-color: transparent;
    }
    .hero-slide-breakpoint-tabs .hero-slide-bp-tab[aria-selected="false"]:hover {
        color: rgba(0, 0, 0, 0.95);
        background-color: rgba(0, 0, 0, 0.03);
    }
</style>
@endpush

@push('scripts')
<script>
(function() {
    function showBannerTab(bp) {
        document.querySelectorAll('.home-banner-tab').forEach(function(btn) {
            var isActive = btn.getAttribute('data-banner-tab') === bp;
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        document.querySelectorAll('.home-banner-panel').forEach(function(panel) {
            panel.hidden = panel.getAttribute('data-bp-panel') !== bp;
        });
    }

    document.querySelectorAll('.home-banner-tab').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var bp = btn.getAttribute('data-banner-tab');
            if (bp) showBannerTab(bp);
        });
    });

    function syncBannerDeleteButtonVisibility(section) {
        var urlInput = section.querySelector('.banner-url-input');
        var deleteBtn = section.querySelector('.banner-delete-btn');
        if (!urlInput || !deleteBtn) return;
        deleteBtn.hidden = urlInput.value.trim() === '';
    }

    function bindBannerBreakpointSection(section) {
        if (section.getAttribute('data-banner-bound') === '1') return;
        section.setAttribute('data-banner-bound', '1');
        var clearFlag = section.querySelector('.banner-clear-flag');
        var urlInput = section.querySelector('.banner-url-input');
        var deleteBtn = section.querySelector('.banner-delete-btn');
        var img = section.querySelector('.banner-lfm-preview');
        if (!urlInput) return;

        function syncClearFlagFromUrl() {
            if (clearFlag && urlInput.value.trim() !== '') {
                clearFlag.value = '0';
            }
            syncBannerDeleteButtonVisibility(section);
        }

        urlInput.addEventListener('input', syncClearFlagFromUrl);
        urlInput.addEventListener('change', syncClearFlagFromUrl);

        if (deleteBtn) {
            deleteBtn.addEventListener('click', function() {
                if (clearFlag) clearFlag.value = '1';
                urlInput.value = '';
                if (img) {
                    img.style.display = 'none';
                    img.removeAttribute('src');
                }
                syncBannerDeleteButtonVisibility(section);
            });
        }

        syncBannerDeleteButtonVisibility(section);
    }

    document.querySelectorAll('.banner-breakpoint').forEach(bindBannerBreakpointSection);

    function showHeroSlideBreakpointTabs(row, bp) {
        row.querySelectorAll('.hero-slide-bp-tab').forEach(function(btn) {
            var isActive = btn.getAttribute('data-hero-bp') === bp;
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        row.querySelectorAll('.hero-slide-bp-panel').forEach(function(panel) {
            panel.hidden = panel.getAttribute('data-hero-bp-panel') !== bp;
        });
    }

    function initHeroSlideTabs(row) {
        row.querySelectorAll('.hero-slide-bp-tab').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var bp = btn.getAttribute('data-hero-bp');
                if (bp) showHeroSlideBreakpointTabs(row, bp);
            });
        });
    }

    function resetHeroSlideTabsToDesktop(row) {
        showHeroSlideBreakpointTabs(row, 'desktop');
    }

    document.querySelectorAll('#hero-slides-list .hero-slide-row').forEach(initHeroSlideTabs);

    function reindexHeroSlides() {
        var rows = document.querySelectorAll('#hero-slides-list .hero-slide-row');
        rows.forEach(function(row, i) {
            row.querySelectorAll('[data-hero-name]').forEach(function(el) {
                var key = el.getAttribute('data-hero-name');
                el.name = 'hero_slides[' + i + '][' + key + ']';
            });
            var lbl = row.querySelector('.hero-slide-index-label');
            if (lbl) lbl.textContent = String(i + 1);

            row.querySelectorAll('.hero-slide-bp-tab').forEach(function(btn) {
                var bp = btn.getAttribute('data-hero-bp');
                if (!bp) return;
                btn.id = 'hero-slide-' + i + '-tab-' + bp;
                btn.setAttribute('aria-controls', 'hero-slide-' + i + '-panel-' + bp);
            });
            row.querySelectorAll('.hero-slide-bp-panel').forEach(function(panel) {
                var bp = panel.getAttribute('data-hero-bp-panel');
                if (!bp) return;
                panel.id = 'hero-slide-' + i + '-panel-' + bp;
                panel.setAttribute('aria-labelledby', 'hero-slide-' + i + '-tab-' + bp);
            });
        });
    }

    function clearHeroSlideRow(row) {
        row.querySelectorAll('input[type="text"], input[type="url"]').forEach(function(inp) { inp.value = ''; });
        row.querySelectorAll('input[type="checkbox"]').forEach(function(c) { c.checked = false; });
        row.querySelectorAll('.banner-lfm-preview').forEach(function(img) {
            img.style.display = 'none';
            img.removeAttribute('src');
        });
        row.querySelectorAll('.banner-breakpoint').forEach(syncBannerDeleteButtonVisibility);
    }

    function bindHeroSlideRow(row) {
        row.querySelector('.hero-slide-remove').addEventListener('click', function() {
            var n = document.querySelectorAll('#hero-slides-list .hero-slide-row').length;
            if (n <= 1) {
                clearHeroSlideRow(row);
                resetHeroSlideTabsToDesktop(row);
                return;
            }
            row.remove();
            reindexHeroSlides();
        });
        row.querySelector('.hero-slide-move-up').addEventListener('click', function() {
            var prev = row.previousElementSibling;
            if (prev) {
                row.parentNode.insertBefore(row, prev);
                reindexHeroSlides();
            }
        });
        row.querySelector('.hero-slide-move-down').addEventListener('click', function() {
            var next = row.nextElementSibling;
            if (next) {
                row.parentNode.insertBefore(next, row);
                reindexHeroSlides();
            }
        });
    }

    document.querySelectorAll('#hero-slides-list .hero-slide-row').forEach(bindHeroSlideRow);

    function reindexCategoryCarouselItems() {
        var rows = document.querySelectorAll('#category-carousel-items-list [data-category-carousel-item-row]');
        rows.forEach(function(row, i) {
            row.querySelectorAll('[data-cc-item-field]').forEach(function(el) {
                var key = el.getAttribute('data-cc-item-field');
                el.name = 'home_category_carousel[items][' + i + '][' + key + ']';
            });
            var lbl = row.querySelector('.category-carousel-item-index-label');
            if (lbl) lbl.textContent = String(i + 1);
        });
    }

    function clearCategoryCarouselRow(row) {
        row.querySelectorAll('[data-cc-item-field]').forEach(function(el) {
            if (el.type === 'checkbox') {
                el.checked = false;
            } else {
                el.value = '';
            }
        });
        row.querySelectorAll('.banner-lfm-preview').forEach(function(img) {
            img.style.display = 'none';
            img.removeAttribute('src');
        });
        row.querySelectorAll('.banner-breakpoint').forEach(function(b) {
            b.removeAttribute('data-banner-bound');
            b.setAttribute('data-original-path', '');
            b.setAttribute('data-original-public-url', '');
            var urlInput = b.querySelector('.banner-url-input');
            if (urlInput) urlInput.value = '';
            bindBannerBreakpointSection(b);
        });
    }

    function bindCategoryCarouselItemRow(row) {
        row.querySelector('.category-carousel-item-remove').addEventListener('click', function() {
            var n = document.querySelectorAll('#category-carousel-items-list [data-category-carousel-item-row]').length;
            if (n <= 1) {
                clearCategoryCarouselRow(row);
                return;
            }
            row.remove();
            reindexCategoryCarouselItems();
        });
        row.querySelector('.category-carousel-item-move-up').addEventListener('click', function() {
            var prev = row.previousElementSibling;
            if (prev) {
                row.parentNode.insertBefore(row, prev);
                reindexCategoryCarouselItems();
            }
        });
        row.querySelector('.category-carousel-item-move-down').addEventListener('click', function() {
            var next = row.nextElementSibling;
            if (next) {
                row.parentNode.insertBefore(next, row);
                reindexCategoryCarouselItems();
            }
        });
    }

    document.querySelectorAll('#category-carousel-items-list [data-category-carousel-item-row]').forEach(bindCategoryCarouselItemRow);

    var addCategoryCarouselBtn = document.getElementById('add-category-carousel-item');
    if (addCategoryCarouselBtn) {
        addCategoryCarouselBtn.addEventListener('click', function() {
            var list = document.getElementById('category-carousel-items-list');
            var proto = list.querySelector('[data-category-carousel-item-row]');
            if (!proto) return;
            var clone = proto.cloneNode(true);
            clearCategoryCarouselRow(clone);
            list.appendChild(clone);
            reindexCategoryCarouselItems();
            bindCategoryCarouselItemRow(clone);
        });
    }

    var addHeroBtn = document.getElementById('add-hero-slide');
    if (addHeroBtn) {
        addHeroBtn.addEventListener('click', function() {
            var list = document.getElementById('hero-slides-list');
            var proto = list.querySelector('.hero-slide-row');
            if (!proto) return;
            var clone = proto.cloneNode(true);
            clearHeroSlideRow(clone);
            clone.querySelectorAll('.banner-breakpoint').forEach(function(b) {
                b.removeAttribute('data-banner-bound');
                b.setAttribute('data-original-path', '');
                b.setAttribute('data-original-public-url', '');
            });
            resetHeroSlideTabsToDesktop(clone);
            list.appendChild(clone);
            reindexHeroSlides();
            clone.querySelectorAll('.banner-breakpoint').forEach(bindBannerBreakpointSection);
            initHeroSlideTabs(clone);
            bindHeroSlideRow(clone);
        });
    }

    function reindexPromoSectionItems(list) {
        var sectionKey = list.getAttribute('data-section-key');
        if (!sectionKey) return;
        list.querySelectorAll('[data-promo-section-item-row]').forEach(function(row, i) {
            row.querySelectorAll('[data-promo-field]').forEach(function(el) {
                var key = el.getAttribute('data-promo-field');
                el.name = sectionKey + '[items][' + i + '][' + key + ']';
            });
            var lbl = row.querySelector('.promo-section-item-index');
            if (lbl) lbl.textContent = String(i + 1);
            var sortInput = row.querySelector('[data-promo-field="sort_order"]');
            if (sortInput) sortInput.value = String(i + 1);
        });
    }

    function bindPromoSectionItemRow(row, list) {
        var removeBtn = row.querySelector('.promo-section-item-remove');
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                var rows = list.querySelectorAll('[data-promo-section-item-row]');
                if (rows.length <= 1) {
                    row.querySelectorAll('select').forEach(function(s) { s.value = ''; });
                    return;
                }
                row.remove();
                reindexPromoSectionItems(list);
            });
        }
        var upBtn = row.querySelector('.promo-section-item-move-up');
        if (upBtn) {
            upBtn.addEventListener('click', function() {
                var prev = row.previousElementSibling;
                if (prev) {
                    row.parentNode.insertBefore(row, prev);
                    reindexPromoSectionItems(list);
                }
            });
        }
        var downBtn = row.querySelector('.promo-section-item-move-down');
        if (downBtn) {
            downBtn.addEventListener('click', function() {
                var next = row.nextElementSibling;
                if (next) {
                    row.parentNode.insertBefore(next, row);
                    reindexPromoSectionItems(list);
                }
            });
        }
    }

    document.querySelectorAll('[data-promo-section-list]').forEach(function(list) {
        list.querySelectorAll('[data-promo-section-item-row]').forEach(function(row) {
            bindPromoSectionItemRow(row, list);
        });
    });

    document.querySelectorAll('[data-promo-section-add]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var listId = btn.getAttribute('data-list-id');
            var list = document.getElementById(listId);
            if (!list) return;
            var proto = list.querySelector('[data-promo-section-item-row]');
            if (!proto) return;
            var clone = proto.cloneNode(true);
            clone.querySelectorAll('select').forEach(function(s) { s.value = ''; });
            clone.querySelectorAll('p.text-xs').forEach(function(p) { p.remove(); });
            list.appendChild(clone);
            reindexPromoSectionItems(list);
            bindPromoSectionItemRow(clone, list);
        });
    });

    function reindexBlogPinnedRows(list) {
        list.querySelectorAll('[data-blog-pinned-row]').forEach(function(row, i) {
            var idxEl = row.querySelector('.blog-pinned-index');
            if (idxEl) idxEl.textContent = String(i + 1) + '.';
        });
    }

    function bindBlogPinnedRow(row, list) {
        row.querySelector('.blog-pinned-remove')?.addEventListener('click', function() {
            var rows = list.querySelectorAll('[data-blog-pinned-row]');
            if (rows.length <= 1) {
                row.querySelector('select').value = '';
                return;
            }
            row.remove();
            reindexBlogPinnedRows(list);
        });
        row.querySelector('.blog-pinned-move-up')?.addEventListener('click', function() {
            var prev = row.previousElementSibling;
            if (prev) {
                row.parentNode.insertBefore(row, prev);
                reindexBlogPinnedRows(list);
            }
        });
        row.querySelector('.blog-pinned-move-down')?.addEventListener('click', function() {
            var next = row.nextElementSibling;
            if (next) {
                row.parentNode.insertBefore(next, row);
                reindexBlogPinnedRows(list);
            }
        });
    }

    document.querySelectorAll('[data-blog-pinned-list]').forEach(function(list) {
        list.querySelectorAll('[data-blog-pinned-row]').forEach(function(row) {
            bindBlogPinnedRow(row, list);
        });
    });

    document.querySelectorAll('[data-blog-pinned-add]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var list = document.getElementById(btn.getAttribute('data-list-id'));
            if (!list) return;
            var proto = list.querySelector('[data-blog-pinned-row]');
            if (!proto) return;
            var clone = proto.cloneNode(true);
            clone.querySelector('select').value = '';
            list.appendChild(clone);
            reindexBlogPinnedRows(list);
            bindBlogPinnedRow(clone, list);
        });
    });

    function reindexPopularShopRows(list) {
        var regionId = list.getAttribute('data-region-id');
        if (!regionId) return;
        list.querySelectorAll('[data-popular-shop-row]').forEach(function(row, i) {
            row.querySelectorAll('[data-popular-shop-field]').forEach(function(el) {
                var key = el.getAttribute('data-popular-shop-field');
                el.name = 'popular_locations_section[shops_by_region][' + regionId + '][' + i + '][' + key + ']';
            });
            var sortInput = row.querySelector('[data-popular-shop-field="sort_order"]');
            if (sortInput) sortInput.value = String(i + 1);
        });
    }

    function bindPopularShopRow(row, list) {
        row.querySelector('.popular-shop-remove')?.addEventListener('click', function() {
            var rows = list.querySelectorAll('[data-popular-shop-row]');
            if (rows.length <= 1) {
                row.querySelector('select').value = '';
                return;
            }
            row.remove();
            reindexPopularShopRows(list);
        });
        row.querySelector('.popular-shop-move-up')?.addEventListener('click', function() {
            var prev = row.previousElementSibling;
            if (prev) {
                row.parentNode.insertBefore(row, prev);
                reindexPopularShopRows(list);
            }
        });
        row.querySelector('.popular-shop-move-down')?.addEventListener('click', function() {
            var next = row.nextElementSibling;
            if (next) {
                row.parentNode.insertBefore(next, row);
                reindexPopularShopRows(list);
            }
        });
    }

    document.querySelectorAll('[data-popular-shops-list]').forEach(function(list) {
        list.querySelectorAll('[data-popular-shop-row]').forEach(function(row) {
            bindPopularShopRow(row, list);
        });
    });

    document.querySelectorAll('[data-popular-shop-add]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var list = document.getElementById(btn.getAttribute('data-list-id'));
            if (!list) return;
            var rows = list.querySelectorAll('[data-popular-shop-row]');
            if (rows.length >= 5) return;
            var proto = rows[0];
            if (!proto) return;
            var clone = proto.cloneNode(true);
            clone.querySelector('select').value = '';
            list.appendChild(clone);
            reindexPopularShopRows(list);
            bindPopularShopRow(clone, list);
        });
    });
})();
</script>
@endpush
