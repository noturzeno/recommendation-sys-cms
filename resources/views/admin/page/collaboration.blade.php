@extends('admin.layouts.app')

@section('title', 'Collaboration Page')
@section('page-title', 'Collaboration Page')

@php
    $hero              = old('hero', $settings['hero'] ?? []);
    $collabTabs        = old('collaboration_tabs', $settings['collaboration_tabs'] ?? []);
    $merchantSection   = old('merchant_section', $settings['merchant_section'] ?? []);
    $faqSection        = old('faq_section', $settings['faq_section'] ?? []);

    if (! is_array($hero))            { $hero = []; }
    if (! is_array($collabTabs))      { $collabTabs = []; }
    if (! is_array($merchantSection)) { $merchantSection = []; }
    if (! is_array($faqSection))      { $faqSection = []; }

    $faqItems = $faqSection['items'] ?? [];
    if (! is_array($faqItems) || count($faqItems) === 0) {
        $faqItems = [['question' => '', 'answer' => '', 'images' => []]];
    }

    $heroImagePath = $hero['image_path'] ?? null;
    $heroImageUrl  = $heroImagePath
        ? (str_starts_with($heroImagePath, 'http') ? $heroImagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($heroImagePath))
        : null;

    $merchantImagePath = $merchantSection['image_path'] ?? null;
    $merchantImageUrl  = $merchantImagePath
        ? (str_starts_with($merchantImagePath, 'http') ? $merchantImagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($merchantImagePath))
        : null;
@endphp

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Page', 'url' => null],
            ['label' => 'Collaboration Page', 'url' => null],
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

    <form action="{{ route('admin.page.collaboration.update') }}" method="post" id="collaborationPageForm" class="space-y-6 max-w-5xl">
        @csrf
        @method('put')

        {{-- =====================================================================
             Section 1: Hero
        ====================================================================== --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Hero section</h2>
            <p class="text-sm text-[#615d59] mb-5">Blue gradient banner at the top of the collaboration page. Controls the headline text and the right-side hero image.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                <div>
                    <label for="hero_heading_line1" class="block text-sm font-medium text-[#31302e] mb-1">Heading line 1</label>
                    <input type="text" id="hero_heading_line1" name="hero[heading_line1]" maxlength="255"
                        value="{{ old('hero.heading_line1', $hero['heading_line1'] ?? 'XBirds') }}"
                        placeholder="XBirds"
                        class="w-full px-3 py-2 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                </div>
                <div>
                    <label for="hero_heading_line2" class="block text-sm font-medium text-[#31302e] mb-1">Heading line 2</label>
                    <input type="text" id="hero_heading_line2" name="hero[heading_line2]" maxlength="255"
                        value="{{ old('hero.heading_line2', $hero['heading_line2'] ?? '與你一起探索生活') }}"
                        placeholder="與你一起探索生活"
                        class="w-full px-3 py-2 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                </div>
                <div class="md:col-span-2">
                    <label for="hero_tagline" class="block text-sm font-medium text-[#31302e] mb-1">Tagline</label>
                    <input type="text" id="hero_tagline" name="hero[tagline]" maxlength="255"
                        value="{{ old('hero.tagline', $hero['tagline'] ?? '探索好「機」') }}"
                        placeholder="探索好「機」"
                        class="w-full px-3 py-2 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-[#31302e] mb-2">Hero image (right side)</label>
                <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                    <input type="text" id="hero_image_path" name="hero[image_path]"
                        value="{{ old('hero.image_path', $hero['image_path'] ?? '') }}"
                        placeholder="https://… or choose from library"
                        autocomplete="off"
                        class="hero-image-url-input flex-1 min-w-[14rem] px-3 py-2 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                    <button type="button" class="js-lfm-pick-image shrink-0 text-sm font-semibold text-[#0075de] px-3 py-2 border border-[#0075de]/30 rounded-md whitespace-nowrap bg-white">Library</button>
                    <button type="button" id="hero-image-delete-btn" class="shrink-0 text-sm font-semibold text-red-700 px-3 py-2 border border-red-200 rounded-md whitespace-nowrap bg-white hover:bg-red-50 focus:outline-none" @if(!$heroImageUrl) hidden @endif>Delete</button>
                </div>
                @if($heroImageUrl)
                    <img id="hero-image-preview" src="{{ $heroImageUrl }}" alt=""
                        class="image-src-preview mt-3 max-h-[120px] rounded-md border border-black/10 object-cover bg-white">
                @else
                    <img id="hero-image-preview" src="" alt="" class="image-src-preview mt-3 max-h-[120px] rounded-md border border-black/10 object-cover bg-white hidden">
                @endif
            </div>
        </div>

        {{-- =====================================================================
             Section 2: Collaboration Tabs
        ====================================================================== --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Collaboration showcase tabs</h2>
            <p class="text-sm text-[#615d59] mb-5">Four main tabs (廣告投放, 內容營銷, 優惠推廣, 聯承合作). Each tab holds sub-items — every sub-item has a title, preview image, contact link, and download link.</p>

            <div id="collab-tabs-list" class="space-y-5">
                @foreach($collabTabs as $tabIdx => $tab)
                    @php
                        $tab = is_array($tab) ? $tab : [];
                        $tabItems = $tab['items'] ?? [];
                        if (!is_array($tabItems)) { $tabItems = []; }
                    @endphp
                    <div class="collab-tab-row border border-black/10 rounded-lg p-4 bg-[#f6f5f4]" data-tab-idx="{{ $tabIdx }}">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm font-semibold text-[#31302e]">Tab {{ $tabIdx + 1 }}</span>
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-medium text-[#615d59] mb-1">Tab label</label>
                            <input type="text" name="collaboration_tabs[{{ $tabIdx }}][label]" maxlength="100"
                                value="{{ $tab['label'] ?? '' }}"
                                placeholder="廣告投放"
                                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8]">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-[#31302e] uppercase tracking-wide">Sub-items</span>
                                <button type="button"
                                    class="collab-add-item text-xs font-semibold text-[#0075de] px-2 py-1 border border-[#0075de]/30 rounded-md bg-white hover:bg-[#f2f9ff]"
                                    data-tab-idx="{{ $tabIdx }}">
                                    + Add item
                                </button>
                            </div>

                            <div class="collab-items-list space-y-3" data-tab-idx="{{ $tabIdx }}">
                                @forelse($tabItems as $itemIdx => $item)
                                    @php $item = is_array($item) ? $item : []; @endphp
                                    @php
                                        $itemImgPath = $item['image_path'] ?? null;
                                        $itemImgUrl = $itemImgPath
                                            ? (str_starts_with($itemImgPath, 'http') ? $itemImgPath : \Illuminate\Support\Facades\Storage::disk('public')->url($itemImgPath))
                                            : null;
                                    @endphp
                                    <div class="collab-item-row bg-white border border-black/10 rounded-lg p-4" data-tab-idx="{{ $tabIdx }}" data-item-idx="{{ $itemIdx }}">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="text-xs font-medium text-[#a39e98]">Item {{ $itemIdx + 1 }}</span>
                                            <button type="button" class="collab-remove-item text-xs font-semibold text-red-600 hover:text-red-800">Remove</button>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <div class="md:col-span-2">
                                                <label class="block text-xs font-medium text-[#615d59] mb-1">Title</label>
                                                <input type="text" name="collaboration_tabs[{{ $tabIdx }}][items][{{ $itemIdx }}][title]" maxlength="200"
                                                    value="{{ $item['title'] ?? '' }}"
                                                    placeholder="彈出式廣告"
                                                    class="w-full px-3 py-1.5 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-xs font-medium text-[#615d59] mb-1">Preview image</label>
                                                <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                                                    <input type="text"
                                                        name="collaboration_tabs[{{ $tabIdx }}][items][{{ $itemIdx }}][image_path]"
                                                        value="{{ $item['image_path'] ?? '' }}"
                                                        placeholder="https://… or choose from library"
                                                        autocomplete="off"
                                                        class="collab-item-img-input flex-1 min-w-[10rem] px-3 py-1.5 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8]">
                                                    <button type="button" class="js-lfm-pick-image shrink-0 text-xs font-semibold text-[#0075de] px-2 py-1.5 border border-[#0075de]/30 rounded-md whitespace-nowrap bg-white">Library</button>
                                                </div>
                                                @if($itemImgUrl)
                                                    <img src="{{ $itemImgUrl }}" alt="" class="image-src-preview mt-2 max-h-[80px] rounded border border-black/10 object-cover bg-white">
                                                @else
                                                    <img src="" alt="" class="image-src-preview mt-2 max-h-[80px] rounded border border-black/10 object-cover bg-white hidden">
                                                @endif
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-[#615d59] mb-1">Contact URL</label>
                                                <input type="text" name="collaboration_tabs[{{ $tabIdx }}][items][{{ $itemIdx }}][contact_url]" maxlength="2048"
                                                    value="{{ $item['contact_url'] ?? '' }}"
                                                    placeholder="https://…"
                                                    class="w-full px-3 py-1.5 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-[#615d59] mb-1">Download label</label>
                                                <input type="text" name="collaboration_tabs[{{ $tabIdx }}][items][{{ $itemIdx }}][download_label]" maxlength="120"
                                                    value="{{ $item['download_label'] ?? '下載更多資訊' }}"
                                                    placeholder="下載更多資訊"
                                                    class="w-full px-3 py-1.5 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-xs font-medium text-[#615d59] mb-1">Download URL</label>
                                                <input type="text" name="collaboration_tabs[{{ $tabIdx }}][items][{{ $itemIdx }}][download_url]" maxlength="2048"
                                                    value="{{ $item['download_url'] ?? '' }}"
                                                    placeholder="https://…"
                                                    class="w-full px-3 py-1.5 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    {{-- empty placeholder so JS can orient itself --}}
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- =====================================================================
             Section 3: Merchant Info
        ====================================================================== --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Merchant info section</h2>
            <p class="text-sm text-[#615d59] mb-5">Light-blue band below the tabs. Invites merchants to register their business on xBirds (歡迎提供商戶資訊).</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="merchant_title" class="block text-sm font-medium text-[#31302e] mb-1">Title</label>
                    <input type="text" id="merchant_title" name="merchant_section[title]" maxlength="255"
                        value="{{ old('merchant_section.title', $merchantSection['title'] ?? '歡迎提供商戶資訊') }}"
                        placeholder="歡迎提供商戶資訊"
                        class="w-full px-3 py-2 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div>
                    <label for="merchant_cta_label" class="block text-sm font-medium text-[#31302e] mb-1">CTA button label</label>
                    <input type="text" id="merchant_cta_label" name="merchant_section[cta_label]" maxlength="120"
                        value="{{ old('merchant_section.cta_label', $merchantSection['cta_label'] ?? '提供資訊') }}"
                        placeholder="提供資訊"
                        class="w-full px-3 py-2 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div class="md:col-span-2">
                    <label for="merchant_subtitle" class="block text-sm font-medium text-[#31302e] mb-1">Subtitle / description</label>
                    <textarea id="merchant_subtitle" name="merchant_section[subtitle]" maxlength="1024" rows="2"
                        placeholder="xBirds免費為大家在平台上建立你的商戶專頁…"
                        class="w-full px-3 py-2 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8] resize-y">{{ old('merchant_section.subtitle', $merchantSection['subtitle'] ?? '') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label for="merchant_cta_url" class="block text-sm font-medium text-[#31302e] mb-1">CTA button URL</label>
                    <input type="text" id="merchant_cta_url" name="merchant_section[cta_url]" maxlength="2048"
                        value="{{ old('merchant_section.cta_url', $merchantSection['cta_url'] ?? '') }}"
                        placeholder="https://…"
                        class="w-full px-3 py-2 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-[#31302e] mb-2">Feature image</label>
                    <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                        <input type="text" id="merchant_image_path" name="merchant_section[image_path]"
                            value="{{ old('merchant_section.image_path', $merchantSection['image_path'] ?? '') }}"
                            placeholder="https://… or choose from library"
                            autocomplete="off"
                            class="merchant-image-url-input flex-1 min-w-[14rem] px-3 py-2 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8]">
                        <button type="button" class="js-lfm-pick-image shrink-0 text-sm font-semibold text-[#0075de] px-3 py-2 border border-[#0075de]/30 rounded-md whitespace-nowrap bg-white">Library</button>
                        <button type="button" id="merchant-image-delete-btn" class="shrink-0 text-sm font-semibold text-red-700 px-3 py-2 border border-red-200 rounded-md whitespace-nowrap bg-white hover:bg-red-50" @if(!$merchantImageUrl) hidden @endif>Delete</button>
                    </div>
                    @if($merchantImageUrl)
                        <img id="merchant-image-preview" src="{{ $merchantImageUrl }}" alt=""
                            class="image-src-preview mt-3 max-h-[120px] rounded-md border border-black/10 object-cover bg-white">
                    @else
                        <img id="merchant-image-preview" src="" alt="" class="image-src-preview mt-3 max-h-[120px] rounded-md border border-black/10 object-cover bg-white hidden">
                    @endif
                </div>
            </div>
        </div>

        {{-- =====================================================================
             Section 4: FAQ
        ====================================================================== --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">FAQ section</h2>
            <p class="text-sm text-[#615d59] mb-5">Accordion Q&amp;A items displayed on the collaboration page (separate from the global FAQ system). Each item supports an answer and optional image URLs.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5 pb-5 border-b border-black/10">
                <div>
                    <label for="faq_title" class="block text-sm font-medium text-[#31302e] mb-1">Section title</label>
                    <input type="text" id="faq_title" name="faq_section[title]" maxlength="255"
                        value="{{ old('faq_section.title', $faqSection['title'] ?? '常見問題') }}"
                        placeholder="常見問題"
                        class="w-full px-3 py-2 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div>
                    <label for="faq_see_more_label" class="block text-sm font-medium text-[#31302e] mb-1">"See more" button label</label>
                    <input type="text" id="faq_see_more_label" name="faq_section[see_more_label]" maxlength="120"
                        value="{{ old('faq_section.see_more_label', $faqSection['see_more_label'] ?? '查看更多') }}"
                        placeholder="查看更多"
                        class="w-full px-3 py-2 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div class="md:col-span-2">
                    <label for="faq_see_more_url" class="block text-sm font-medium text-[#31302e] mb-1">"See more" button URL</label>
                    <input type="text" id="faq_see_more_url" name="faq_section[see_more_url]" maxlength="2048"
                        value="{{ old('faq_section.see_more_url', $faqSection['see_more_url'] ?? '') }}"
                        placeholder="https://… or /faq"
                        class="w-full px-3 py-2 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
                </div>
            </div>

            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-semibold text-[#31302e]">FAQ items</span>
                <button type="button" id="faq-add-item"
                    class="text-sm font-semibold text-[#0075de] px-3 py-1.5 border border-[#0075de]/30 rounded-md bg-white hover:bg-[#f2f9ff]">
                    + Add item
                </button>
            </div>

            <div id="faq-items-list" class="space-y-4">
                @foreach($faqItems as $faqIdx => $faqItem)
                    @php $faqItem = is_array($faqItem) ? $faqItem : []; @endphp
                    <div class="faq-item-row border border-black/10 rounded-lg p-4 bg-[#f6f5f4]" data-faq-idx="{{ $faqIdx }}">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm font-medium text-[#31302e]">Item <span class="faq-item-idx-label">{{ $faqIdx + 1 }}</span></span>
                            <div class="flex items-center gap-2">
                                <button type="button" class="faq-move-up px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5">Up</button>
                                <button type="button" class="faq-move-down px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5">Down</button>
                                <button type="button" class="faq-remove-item px-2 py-1 text-xs font-medium rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-medium text-[#615d59] mb-1">Question</label>
                                <input type="text" name="faq_section[items][{{ $faqIdx }}][question]" maxlength="512"
                                    value="{{ $faqItem['question'] ?? '' }}"
                                    placeholder="優惠卷是什麼？"
                                    class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8]">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-[#615d59] mb-1">Answer</label>
                                <textarea name="faq_section[items][{{ $faqIdx }}][answer]" maxlength="10000" rows="4"
                                    placeholder="Enter answer…"
                                    class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8] resize-y">{{ $faqItem['answer'] ?? '' }}</textarea>
                            </div>

                            {{-- FAQ images --}}
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block text-xs font-medium text-[#615d59]">Images (optional)</label>
                                    <button type="button" class="faq-add-image text-xs font-semibold text-[#0075de] px-2 py-1 border border-[#0075de]/30 rounded-md bg-white hover:bg-[#f2f9ff]" data-faq-idx="{{ $faqIdx }}">+ Add image</button>
                                </div>
                                <div class="faq-images-list space-y-2" data-faq-idx="{{ $faqIdx }}">
                                    @foreach(($faqItem['images'] ?? []) as $imgIdx => $imgPath)
                                        @php
                                            $imgPath = is_string($imgPath) ? $imgPath : '';
                                            $imgPubUrl = $imgPath ? (str_starts_with($imgPath, 'http') ? $imgPath : \Illuminate\Support\Facades\Storage::disk('public')->url($imgPath)) : null;
                                        @endphp
                                        <div class="faq-image-row flex flex-wrap gap-2 items-center lfm-url-field">
                                            <input type="text"
                                                name="faq_section[items][{{ $faqIdx }}][images][{{ $imgIdx }}]"
                                                value="{{ $imgPath }}"
                                                placeholder="https://… or choose from library"
                                                autocomplete="off"
                                                class="flex-1 min-w-[10rem] px-3 py-1.5 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8]">
                                            <button type="button" class="js-lfm-pick-image text-xs font-semibold text-[#0075de] px-2 py-1.5 border border-[#0075de]/30 rounded-md bg-white shrink-0">Library</button>
                                            <button type="button" class="faq-remove-image text-xs font-semibold text-red-600 px-2 py-1.5 border border-red-200 rounded-md bg-white hover:bg-red-50 shrink-0">Remove</button>
                                            @if($imgPubUrl)
                                                <img src="{{ $imgPubUrl }}" alt="" class="image-src-preview max-h-[56px] rounded border border-black/10 object-cover bg-white">
                                            @else
                                                <img src="" alt="" class="image-src-preview max-h-[56px] rounded border border-black/10 object-cover bg-white hidden">
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Save --}}
        <div class="flex justify-end gap-3 pb-8">
            <button type="submit" class="px-6 py-2.5 bg-[#0075de] text-white text-sm font-semibold rounded-lg hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] transition-colors">
                Save changes
            </button>
        </div>
    </form>
</div>

{{-- =====================================================================
     Hidden templates for JS cloning
====================================================================== --}}
<template id="collab-item-template">
    <div class="collab-item-row bg-white border border-black/10 rounded-lg p-4" data-tab-idx="__TAB__" data-item-idx="__IDX__">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-medium text-[#a39e98]">Item <span class="item-idx-label">__LABEL__</span></span>
            <button type="button" class="collab-remove-item text-xs font-semibold text-red-600 hover:text-red-800">Remove</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-[#615d59] mb-1">Title</label>
                <input type="text" name="collaboration_tabs[__TAB__][items][__IDX__][title]" maxlength="200"
                    value="" placeholder="廣告標題"
                    class="w-full px-3 py-1.5 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-[#615d59] mb-1">Preview image</label>
                <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                    <input type="text" name="collaboration_tabs[__TAB__][items][__IDX__][image_path]"
                        value="" placeholder="https://… or choose from library" autocomplete="off"
                        class="collab-item-img-input flex-1 min-w-[10rem] px-3 py-1.5 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8]">
                    <button type="button" class="js-lfm-pick-image shrink-0 text-xs font-semibold text-[#0075de] px-2 py-1.5 border border-[#0075de]/30 rounded-md whitespace-nowrap bg-white">Library</button>
                </div>
                <img src="" alt="" class="image-src-preview mt-2 max-h-[80px] rounded border border-black/10 object-cover bg-white hidden">
            </div>
            <div>
                <label class="block text-xs font-medium text-[#615d59] mb-1">Contact URL</label>
                <input type="text" name="collaboration_tabs[__TAB__][items][__IDX__][contact_url]" maxlength="2048"
                    value="" placeholder="https://…"
                    class="w-full px-3 py-1.5 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
            </div>
            <div>
                <label class="block text-xs font-medium text-[#615d59] mb-1">Download label</label>
                <input type="text" name="collaboration_tabs[__TAB__][items][__IDX__][download_label]" maxlength="120"
                    value="下載更多資訊" placeholder="下載更多資訊"
                    class="w-full px-3 py-1.5 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-[#615d59] mb-1">Download URL</label>
                <input type="text" name="collaboration_tabs[__TAB__][items][__IDX__][download_url]" maxlength="2048"
                    value="" placeholder="https://…"
                    class="w-full px-3 py-1.5 border border-black/10 rounded-md text-sm focus:ring-2 focus:ring-[#097fe8]">
            </div>
        </div>
    </div>
</template>

<template id="faq-item-template">
    <div class="faq-item-row border border-black/10 rounded-lg p-4 bg-[#f6f5f4]">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-[#31302e]">Item <span class="faq-item-idx-label">__LABEL__</span></span>
            <div class="flex items-center gap-2">
                <button type="button" class="faq-move-up px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5">Up</button>
                <button type="button" class="faq-move-down px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5">Down</button>
                <button type="button" class="faq-remove-item px-2 py-1 text-xs font-medium rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>
            </div>
        </div>
        <div class="space-y-3">
            <div>
                <label class="block text-xs font-medium text-[#615d59] mb-1">Question</label>
                <input type="text" name="faq_section[items][__IDX__][question]" maxlength="512"
                    value="" placeholder="優惠卷是什麼？"
                    class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8]">
            </div>
            <div>
                <label class="block text-xs font-medium text-[#615d59] mb-1">Answer</label>
                <textarea name="faq_section[items][__IDX__][answer]" maxlength="10000" rows="4"
                    placeholder="Enter answer…"
                    class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8] resize-y"></textarea>
            </div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-xs font-medium text-[#615d59]">Images (optional)</label>
                    <button type="button" class="faq-add-image text-xs font-semibold text-[#0075de] px-2 py-1 border border-[#0075de]/30 rounded-md bg-white hover:bg-[#f2f9ff]" data-faq-idx="__IDX__">+ Add image</button>
                </div>
                <div class="faq-images-list space-y-2" data-faq-idx="__IDX__"></div>
            </div>
        </div>
    </div>
</template>

<template id="faq-image-template">
    <div class="faq-image-row flex flex-wrap gap-2 items-center lfm-url-field">
        <input type="text"
            name="faq_section[items][__FAQ_IDX__][images][__IMG_IDX__]"
            value="" placeholder="https://… or choose from library" autocomplete="off"
            class="flex-1 min-w-[10rem] px-3 py-1.5 border border-black/10 rounded-md text-sm bg-white focus:ring-2 focus:ring-[#097fe8]">
        <button type="button" class="js-lfm-pick-image text-xs font-semibold text-[#0075de] px-2 py-1.5 border border-[#0075de]/30 rounded-md bg-white shrink-0">Library</button>
        <button type="button" class="faq-remove-image text-xs font-semibold text-red-600 px-2 py-1.5 border border-red-200 rounded-md bg-white hover:bg-red-50 shrink-0">Remove</button>
        <img src="" alt="" class="image-src-preview max-h-[56px] rounded border border-black/10 object-cover bg-white hidden">
    </div>
</template>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    // ─── image preview helper ───────────────────────────────────────────────
    function wireImagePreview(input) {
        var preview = input.closest('.lfm-url-field')
            ? input.closest('.lfm-url-field').querySelector('.image-src-preview')
            : null;
        if (!preview) {
            // Look for a sibling preview after the lfm-url-field wrapper
            var wrapper = input.closest('.lfm-url-field');
            if (wrapper) {
                preview = wrapper.parentElement.querySelector('.image-src-preview');
            }
        }
        if (!preview) return;

        function refresh() {
            var val = input.value.trim();
            if (val) {
                preview.src = val;
                preview.classList.remove('hidden');
            } else {
                preview.src = '';
                preview.classList.add('hidden');
            }
        }
        input.addEventListener('input', refresh);
    }

    // Wire all existing image URL inputs on page load
    document.querySelectorAll('.lfm-url-field input[type="text"]').forEach(wireImagePreview);

    // ─── hero image delete ──────────────────────────────────────────────────
    var heroDeleteBtn = document.getElementById('hero-image-delete-btn');
    var heroInput     = document.getElementById('hero_image_path');
    var heroPreview   = document.getElementById('hero-image-preview');
    if (heroDeleteBtn && heroInput) {
        heroDeleteBtn.addEventListener('click', function () {
            heroInput.value = '';
            if (heroPreview) { heroPreview.src = ''; heroPreview.classList.add('hidden'); }
            heroDeleteBtn.hidden = true;
        });
        heroInput.addEventListener('input', function () {
            heroDeleteBtn.hidden = !heroInput.value.trim();
        });
    }

    // ─── merchant image delete ──────────────────────────────────────────────
    var merchantDeleteBtn = document.getElementById('merchant-image-delete-btn');
    var merchantInput     = document.getElementById('merchant_image_path');
    var merchantPreview   = document.getElementById('merchant-image-preview');
    if (merchantDeleteBtn && merchantInput) {
        merchantDeleteBtn.addEventListener('click', function () {
            merchantInput.value = '';
            if (merchantPreview) { merchantPreview.src = ''; merchantPreview.classList.add('hidden'); }
            merchantDeleteBtn.hidden = true;
        });
        merchantInput.addEventListener('input', function () {
            merchantDeleteBtn.hidden = !merchantInput.value.trim();
        });
    }

    // ─── collab items: add / remove ─────────────────────────────────────────
    function reindexCollabItems(list, tabIdx) {
        var rows = list.querySelectorAll(':scope > .collab-item-row');
        rows.forEach(function (row, i) {
            row.dataset.itemIdx = i;
            row.querySelector('.item-idx-label').textContent = i + 1;
            row.querySelectorAll('[name]').forEach(function (el) {
                el.name = el.name.replace(
                    /collaboration_tabs\[\d+\]\[items\]\[\d+\]/,
                    'collaboration_tabs[' + tabIdx + '][items][' + i + ']'
                );
            });
        });
    }

    document.addEventListener('click', function (e) {
        // Add collab item
        if (e.target.classList.contains('collab-add-item')) {
            var tabIdx  = e.target.dataset.tabIdx;
            var list    = document.querySelector('.collab-items-list[data-tab-idx="' + tabIdx + '"]');
            var tpl     = document.getElementById('collab-item-template');
            var rows    = list.querySelectorAll(':scope > .collab-item-row');
            var newIdx  = rows.length;
            var label   = newIdx + 1;
            var html    = tpl.innerHTML
                .replace(/__TAB__/g, tabIdx)
                .replace(/__IDX__/g, newIdx)
                .replace(/__LABEL__/g, label);
            var tmp = document.createElement('div');
            tmp.innerHTML = html.trim();
            var newRow = tmp.firstElementChild;
            list.appendChild(newRow);
            newRow.querySelectorAll('.lfm-url-field input[type="text"]').forEach(wireImagePreview);
        }

        // Remove collab item
        if (e.target.classList.contains('collab-remove-item')) {
            var row     = e.target.closest('.collab-item-row');
            var list    = row.parentElement;
            var tabIdx  = list.dataset.tabIdx;
            row.remove();
            reindexCollabItems(list, tabIdx);
        }
    });

    // ─── FAQ items: add / move / remove ─────────────────────────────────────
    function reindexFaqItems() {
        var list = document.getElementById('faq-items-list');
        var rows = list.querySelectorAll(':scope > .faq-item-row');
        rows.forEach(function (row, i) {
            row.dataset.faqIdx = i;
            var label = row.querySelector('.faq-item-idx-label');
            if (label) label.textContent = i + 1;
            row.querySelectorAll('[name]').forEach(function (el) {
                el.name = el.name.replace(
                    /faq_section\[items\]\[\d+\]/,
                    'faq_section[items][' + i + ']'
                );
            });
            // Sync data-faq-idx on image lists / buttons
            var imgList = row.querySelector('.faq-images-list');
            if (imgList) imgList.dataset.faqIdx = i;
            var addImgBtn = row.querySelector('.faq-add-image');
            if (addImgBtn) addImgBtn.dataset.faqIdx = i;
        });
    }

    function reindexFaqImages(imageList, faqIdx) {
        var rows = imageList.querySelectorAll(':scope > .faq-image-row');
        rows.forEach(function (row, i) {
            row.querySelectorAll('[name]').forEach(function (el) {
                el.name = el.name.replace(
                    /faq_section\[items\]\[\d+\]\[images\]\[\d+\]/,
                    'faq_section[items][' + faqIdx + '][images][' + i + ']'
                );
            });
        });
    }

    // Add FAQ item
    document.getElementById('faq-add-item').addEventListener('click', function () {
        var list   = document.getElementById('faq-items-list');
        var tpl    = document.getElementById('faq-item-template');
        var rows   = list.querySelectorAll(':scope > .faq-item-row');
        var newIdx = rows.length;
        var html   = tpl.innerHTML
            .replace(/__IDX__/g, newIdx)
            .replace(/__LABEL__/g, newIdx + 1);
        var tmp = document.createElement('div');
        tmp.innerHTML = html.trim();
        var newRow = tmp.firstElementChild;
        list.appendChild(newRow);
        newRow.querySelectorAll('.lfm-url-field input[type="text"]').forEach(wireImagePreview);
    });

    document.addEventListener('click', function (e) {
        // Remove FAQ item
        if (e.target.classList.contains('faq-remove-item')) {
            e.target.closest('.faq-item-row').remove();
            reindexFaqItems();
        }

        // Move FAQ item up
        if (e.target.classList.contains('faq-move-up')) {
            var row = e.target.closest('.faq-item-row');
            var prev = row.previousElementSibling;
            if (prev) { row.parentElement.insertBefore(row, prev); reindexFaqItems(); }
        }

        // Move FAQ item down
        if (e.target.classList.contains('faq-move-down')) {
            var row = e.target.closest('.faq-item-row');
            var next = row.nextElementSibling;
            if (next) { row.parentElement.insertBefore(next, row); reindexFaqItems(); }
        }

        // Add FAQ image
        if (e.target.classList.contains('faq-add-image')) {
            var faqIdx  = e.target.dataset.faqIdx;
            var imgList = e.target.closest('.faq-item-row').querySelector('.faq-images-list');
            var tpl     = document.getElementById('faq-image-template');
            var imgRows = imgList.querySelectorAll(':scope > .faq-image-row');
            var imgIdx  = imgRows.length;
            var html    = tpl.innerHTML
                .replace(/__FAQ_IDX__/g, faqIdx)
                .replace(/__IMG_IDX__/g, imgIdx);
            var tmp = document.createElement('div');
            tmp.innerHTML = html.trim();
            var newRow = tmp.firstElementChild;
            imgList.appendChild(newRow);
            newRow.querySelectorAll('.lfm-url-field input[type="text"]').forEach(wireImagePreview);
        }

        // Remove FAQ image
        if (e.target.classList.contains('faq-remove-image')) {
            var imgRow  = e.target.closest('.faq-image-row');
            var imgList = imgRow.parentElement;
            var faqRow  = imgRow.closest('.faq-item-row');
            var faqIdx  = faqRow ? (faqRow.dataset.faqIdx || '0') : '0';
            imgRow.remove();
            reindexFaqImages(imgList, faqIdx);
        }
    });
})();
</script>
@endpush
