@extends('admin.layouts.app')

@section('title', 'About Us page')
@section('page-title', 'About Us page')

@php
    use Illuminate\Support\Facades\Storage;

    $publicImage = function (?string $path): ?string {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'http') ? $path : Storage::disk('public')->url($path);
    };

    $bannerUrls = ['desktop' => null, 'tablet' => null, 'mobile' => null];
    foreach (['desktop' => $layout->top_banner_image_path, 'tablet' => $layout->top_banner_tablet_image_path, 'mobile' => $layout->top_banner_mobile_image_path] as $k => $path) {
        $bannerUrls[$k] = $publicImage($path);
    }
    $bannerTabs = [
        'desktop' => ['label' => 'Desktop', 'clear' => 'clear_top_banner_desktop', 'current' => 'current_top_banner_image_desktop', 'path' => $layout->top_banner_image_path],
        'tablet' => ['label' => 'Tablet', 'clear' => 'clear_top_banner_tablet', 'current' => 'current_top_banner_image_tablet', 'path' => $layout->top_banner_tablet_image_path],
        'mobile' => ['label' => 'Mobile', 'clear' => 'clear_top_banner_mobile', 'current' => 'current_top_banner_image_mobile', 'path' => $layout->top_banner_mobile_image_path],
    ];
    $activeBannerTab = 'desktop';

    $philosophy = old('philosophy', $page->philosophy ?? \App\Models\AboutUsPage::defaultPhilosophy());
    $coreValues = old('core_values', $page->core_values ?? \App\Models\AboutUsPage::defaultCoreValues());
    $vision = old('vision', $page->vision ?? \App\Models\AboutUsPage::defaultVision());
    $merchant = old('merchant_featured', $page->merchant_featured ?? \App\Models\AboutUsPage::defaultMerchantFeatured());
    $video = old('video', $page->video ?? \App\Models\AboutUsPage::defaultVideo());
    $collaboration = old('collaboration', $page->collaboration ?? \App\Models\AboutUsPage::defaultCollaboration());
    $partners = old('partners', $page->partners ?? \App\Models\AboutUsPage::defaultPartners());
    $clients = old('clients', $page->clients ?? \App\Models\AboutUsPage::defaultClients());
    $faqItems = old('faq_items', $page->faq_items ?? []);
    $contact = old('contact_section', $page->contact_section ?? \App\Models\AboutUsPage::defaultContactSection());

    if (! is_array($philosophy)) { $philosophy = \App\Models\AboutUsPage::defaultPhilosophy(); }
    if (! is_array($coreValues)) { $coreValues = \App\Models\AboutUsPage::defaultCoreValues(); }
    if (! is_array($vision)) { $vision = \App\Models\AboutUsPage::defaultVision(); }
    if (! is_array($merchant)) { $merchant = \App\Models\AboutUsPage::defaultMerchantFeatured(); }
    if (! is_array($video)) { $video = \App\Models\AboutUsPage::defaultVideo(); }
    if (! is_array($collaboration)) { $collaboration = \App\Models\AboutUsPage::defaultCollaboration(); }
    if (! is_array($partners)) { $partners = \App\Models\AboutUsPage::defaultPartners(); }
    if (! is_array($clients)) { $clients = \App\Models\AboutUsPage::defaultClients(); }
    if (! is_array($faqItems)) { $faqItems = []; }
    if (! is_array($contact)) { $contact = \App\Models\AboutUsPage::defaultContactSection(); }

    $philosophyItems = array_values($philosophy['items'] ?? []);
    if (count($philosophyItems) === 0) {
        $philosophyItems = \App\Models\AboutUsPage::defaultPhilosophy()['items'];
    }
    $coreValueItems = array_values($coreValues['items'] ?? []);
    if (count($coreValueItems) === 0) {
        $coreValueItems = \App\Models\AboutUsPage::defaultCoreValues()['items'];
    }
    $visionOverlays = array_values($vision['overlays'] ?? ['', '', '']);
    while (count($visionOverlays) < 3) {
        $visionOverlays[] = '';
    }
    $merchantSlides = array_values($merchant['slides'] ?? []);
    if (count($merchantSlides) === 0) {
        $merchantSlides = [['image' => null, 'link_url' => null, 'link_new_tab' => false]];
    }
    $collabCards = array_values($collaboration['cards'] ?? []);
    if (count($collabCards) === 0) {
        $collabCards = [['image' => null, 'label' => '']];
    }
    $partnerLogos = array_values($partners['logos'] ?? []);
    $clientLogos = array_values($clients['logos'] ?? []);
    if (count($faqItems) === 0) {
        $faqItems = [['question' => '', 'answer_html' => '', 'is_active' => true]];
    }
@endphp

@section('content')
<div class="p-6 page-about-us-admin">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Page', 'url' => route('admin.page.home.edit')],
            ['label' => 'About Us', 'url' => null],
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

    <p class="text-sm text-[#615d59] mb-6 max-w-3xl">
        Manage storefront content for <strong class="font-semibold text-[rgba(0,0,0,0.95)]">/about-us</strong> (Figma: 9 — About Us).
        Contact form submissions are handled under <a href="{{ route('admin.content.contact-submissions.index') }}" class="text-[#0075de] hover:underline">Contact submissions</a>.
    </p>

    <form action="{{ route('admin.page.about-us.update') }}" method="post" class="space-y-6 max-w-5xl">
        @csrf
        @method('put')

        {{-- Hero --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            @include('admin.page.partials.about-us.section-heading', [
                'title' => 'Hero banner',
                'description' => 'Top strip below the global nav (desktop ~1920 × 400 px).',
            ])
            @include('admin.page.partials.responsive-top-banner', [
                'layout' => $layout,
                'bannerUrls' => $bannerUrls,
                'bannerTabs' => $bannerTabs,
                'activeBannerTab' => $activeBannerTab,
                'aspectHint' => 'Desktop hero ~1920 × 400 px.',
                'tabsClass' => 'page-banner-tabs',
            ])
        </div>

        {{-- Intro --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            @include('admin.page.partials.about-us.section-heading', [
                'title' => 'Intro copy',
                'description' => 'Mission statement block below the hero.',
            ])
            <textarea name="intro_text" rows="6" maxlength="5000"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">{{ old('intro_text', $page->intro_text) }}</textarea>
        </div>

        {{-- Philosophy --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            @include('admin.page.partials.about-us.section-heading', [
                'title' => '我們的理念',
                'description' => 'Three circular story blocks.',
            ])
            @include('admin.page.partials.about-us.text-fields', [
                'prefix' => 'philosophy',
                'title' => $philosophy['title'] ?? '',
                'subtitle' => $philosophy['subtitle'] ?? '',
            ])
            <div id="philosophy-items" class="space-y-4">
                @foreach($philosophyItems as $i => $item)
                    <div class="js-repeatable-row border border-black/10 rounded-lg p-4 bg-[#f6f5f4]/50" data-repeatable="philosophy">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wide text-[#615d59]">Item {{ $i + 1 }}</span>
                            <button type="button" class="js-remove-row text-xs font-semibold text-red-700 hover:underline">Remove</button>
                        </div>
                        @include('admin.promotion_landings.partials.lfm_image_field', [
                            'label' => 'Image',
                            'name' => "philosophy[items][{$i}][image]",
                            'value' => $item['image'] ?? '',
                        ])
                        <div class="mt-3 grid grid-cols-1 gap-3">
                            <input type="text" name="philosophy[items][{{ $i }}][title]" value="{{ $item['title'] ?? '' }}" placeholder="Overlay title"
                                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                            <textarea name="philosophy[items][{{ $i }}][description]" rows="2" placeholder="Short description"
                                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">{{ $item['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="js-add-row mt-3 text-sm font-semibold text-[#0075de] hover:underline" data-target="philosophy-items" data-template="philosophy-item">+ Add philosophy item</button>
        </div>

        {{-- Core values --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            @include('admin.page.partials.about-us.section-heading', [
                'title' => '我們的核心價值 (XBIRDS)',
                'description' => 'Six value cards — letter, keyword, copy, and icon.',
            ])
            @include('admin.page.partials.about-us.text-fields', [
                'prefix' => 'core_values',
                'title' => $coreValues['title'] ?? '',
                'subtitle' => $coreValues['subtitle'] ?? '',
            ])
            <div class="space-y-4">
                @foreach($coreValueItems as $i => $item)
                    <div class="border border-black/10 rounded-lg p-4 bg-[#f6f5f4]/50">
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#615d59] mb-3">Card {{ $i + 1 }}</p>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-3">
                            <div>
                                <label class="block text-xs font-medium text-[#615d59] mb-1">Letter</label>
                                <input type="text" name="core_values[items][{{ $i }}][letter]" maxlength="1" value="{{ $item['letter'] ?? '' }}"
                                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm uppercase">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-[#615d59] mb-1">Keyword</label>
                                <input type="text" name="core_values[items][{{ $i }}][keyword]" value="{{ $item['keyword'] ?? '' }}"
                                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-[#615d59] mb-1">Circle colour</label>
                                <select name="core_values[items][{{ $i }}][accent]" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                                    @foreach(\App\Models\AboutUsPage::coreValueAccents() as $accent)
                                        <option value="{{ $accent }}" @selected(($item['accent'] ?? 'yellow') === $accent)>{{ ucfirst($accent) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-1">
                                @include('admin.promotion_landings.partials.lfm_image_field', [
                                    'label' => 'Icon',
                                    'name' => "core_values[items][{$i}][icon_image]",
                                    'value' => $item['icon_image'] ?? '',
                                ])
                            </div>
                        </div>
                        <input type="text" name="core_values[items][{{ $i }}][title]" value="{{ $item['title'] ?? '' }}" placeholder="Card title"
                            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm mb-2">
                        <textarea name="core_values[items][{{ $i }}][description]" rows="2" placeholder="Description"
                            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">{{ $item['description'] ?? '' }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Vision --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            @include('admin.page.partials.about-us.section-heading', [
                'title' => '我們的願景',
                'description' => 'Wide banner image with up to three overlay phrases.',
            ])
            @include('admin.page.partials.about-us.text-fields', [
                'prefix' => 'vision',
                'title' => $vision['title'] ?? '',
                'subtitle' => $vision['subtitle'] ?? '',
            ])
            @include('admin.promotion_landings.partials.lfm_image_field', [
                'label' => 'Banner image',
                'name' => 'vision[image]',
                'value' => $vision['image'] ?? '',
            ])
            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                @foreach($visionOverlays as $oi => $overlayText)
                    <div>
                        <label class="block text-xs font-medium text-[#615d59] mb-1">Overlay {{ $oi + 1 }}</label>
                        <input type="text" name="vision[overlays][{{ $oi }}]" value="{{ $overlayText }}" maxlength="120"
                            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Merchant featured --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            @include('admin.page.partials.about-us.section-heading', [
                'title' => '想提供商戶資訊？',
                'description' => 'Featured promotion slider and CTA.',
            ])
            @include('admin.page.partials.about-us.text-fields', [
                'prefix' => 'merchant_featured',
                'title' => $merchant['title'] ?? '',
                'subtitle' => $merchant['subtitle'] ?? '',
            ])
            <div id="merchant-slides" class="space-y-4 mb-4">
                @foreach($merchantSlides as $i => $slide)
                    <div class="js-repeatable-row border border-black/10 rounded-lg p-4" data-repeatable="merchant-slide">
                        <div class="flex justify-between mb-2">
                            <span class="text-xs font-semibold text-[#615d59]">Slide {{ $i + 1 }}</span>
                            <button type="button" class="js-remove-row text-xs font-semibold text-red-700">Remove</button>
                        </div>
                        @include('admin.promotion_landings.partials.lfm_image_field', [
                            'label' => 'Slide image',
                            'name' => "merchant_featured[slides][{$i}][image]",
                            'value' => $slide['image'] ?? '',
                        ])
                        <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-2">
                            <input type="text" name="merchant_featured[slides][{{ $i }}][link_url]" value="{{ $slide['link_url'] ?? '' }}" placeholder="Link URL"
                                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                            <label class="inline-flex items-center gap-2 text-sm mt-2">
                                <input type="hidden" name="merchant_featured[slides][{{ $i }}][link_new_tab]" value="0">
                                <input type="checkbox" name="merchant_featured[slides][{{ $i }}][link_new_tab]" value="1" @checked($slide['link_new_tab'] ?? false)
                                    class="rounded border-black/20 text-[#0075de]"> New tab
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="js-add-row text-sm font-semibold text-[#0075de]" data-target="merchant-slides" data-template="merchant-slide">+ Add slide</button>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <input type="text" name="merchant_featured[cta_label]" value="{{ $merchant['cta_label'] ?? '' }}" placeholder="CTA label"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                <input type="text" name="merchant_featured[cta_url]" value="{{ $merchant['cta_url'] ?? '' }}" placeholder="CTA URL"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
            </div>
        </div>

        {{-- Video --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            @include('admin.page.partials.about-us.section-heading', [
                'title' => 'Video block',
                'description' => 'Blue section with embedded video.',
            ])
            <label class="inline-flex items-center gap-2 mb-4 text-sm">
                <input type="hidden" name="video[enabled]" value="0">
                <input type="checkbox" name="video[enabled]" value="1" @checked($video['enabled'] ?? true)
                    class="rounded border-black/20 text-[#0075de]"> Show video section
            </label>
            @include('admin.promotion_landings.partials.lfm_image_field', [
                'label' => 'Poster / thumbnail',
                'name' => 'video[poster_image]',
                'value' => $video['poster_image'] ?? '',
            ])
            <div class="mt-3">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Video URL (YouTube, Vimeo, or direct MP4)</label>
                <input type="text" name="video[video_url]" value="{{ $video['video_url'] ?? '' }}"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
            </div>
        </div>

        {{-- Collaboration --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            @include('admin.page.partials.about-us.section-heading', [
                'title' => '想與我們合作？',
                'description' => 'Mascot cards and yellow CTA.',
            ])
            @include('admin.page.partials.about-us.text-fields', [
                'prefix' => 'collaboration',
                'title' => $collaboration['title'] ?? '',
                'subtitle' => $collaboration['subtitle'] ?? '',
            ])
            <div id="collab-cards" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                @foreach($collabCards as $i => $card)
                    <div class="js-repeatable-row border border-black/10 rounded-lg p-4" data-repeatable="collab-card">
                        <div class="flex justify-between mb-2">
                            <span class="text-xs font-semibold text-[#615d59]">Card {{ $i + 1 }}</span>
                            <button type="button" class="js-remove-row text-xs text-red-700">Remove</button>
                        </div>
                        @include('admin.promotion_landings.partials.lfm_image_field', [
                            'label' => 'Image',
                            'name' => "collaboration[cards][{$i}][image]",
                            'value' => $card['image'] ?? '',
                        ])
                        <input type="text" name="collaboration[cards][{{ $i }}][label]" value="{{ $card['label'] ?? '' }}" placeholder="Label (optional)"
                            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm mt-2">
                    </div>
                @endforeach
            </div>
            <button type="button" class="js-add-row text-sm font-semibold text-[#0075de] mb-4" data-target="collab-cards" data-template="collab-card">+ Add card</button>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="collaboration[cta_label]" value="{{ $collaboration['cta_label'] ?? '' }}" placeholder="CTA label"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                <input type="text" name="collaboration[cta_url]" value="{{ $collaboration['cta_url'] ?? '' }}" placeholder="CTA URL"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
            </div>
        </div>

        @foreach(['partners' => $partners, 'clients' => $clients] as $logoKey => $logoSection)
            <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
                @include('admin.page.partials.about-us.section-heading', [
                    'title' => $logoKey === 'partners' ? '合作夥伴' : '我們的客戶',
                    'description' => 'Logo grid (up to 24).',
                ])
                <div class="mb-4">
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Section title</label>
                    <input type="text" name="{{ $logoKey }}[title]" value="{{ $logoSection['title'] ?? '' }}"
                        class="w-full max-w-md rounded-lg border border-black/10 px-3 py-2 text-sm">
                </div>
                <div id="{{ $logoKey }}-logos" class="space-y-3">
                    @foreach(array_values($logoSection['logos'] ?? []) as $li => $logo)
                        <div class="js-repeatable-row border border-black/10 rounded-lg p-4 flex flex-wrap gap-4 items-start" data-repeatable="logo">
                            <div class="flex-1 min-w-[200px]">
                                @include('admin.promotion_landings.partials.lfm_image_field', [
                                    'label' => 'Logo',
                                    'name' => "{$logoKey}[logos][{$li}][image]",
                                    'value' => $logo['image'] ?? '',
                                ])
                            </div>
                            <div class="flex-1 min-w-[200px] space-y-2">
                                <input type="text" name="{{ $logoKey }}[logos][{{ $li }}][alt]" value="{{ $logo['alt'] ?? '' }}" placeholder="Alt text"
                                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                                <input type="text" name="{{ $logoKey }}[logos][{{ $li }}][url]" value="{{ $logo['url'] ?? '' }}" placeholder="Link URL"
                                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                                <button type="button" class="js-remove-row text-xs font-semibold text-red-700">Remove logo</button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="js-add-row mt-3 text-sm font-semibold text-[#0075de]" data-target="{{ $logoKey }}-logos" data-template="logo" data-prefix="{{ $logoKey }}">+ Add logo</button>
            </div>
        @endforeach

        {{-- FAQ --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            @include('admin.page.partials.about-us.section-heading', [
                'title' => '常見問題',
                'description' => 'Accordion items for the About Us page.',
            ])
            <div id="faq-items" class="space-y-4">
                @foreach($faqItems as $fi => $faq)
                    <div class="js-repeatable-row border border-black/10 rounded-lg p-4" data-repeatable="faq">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs font-semibold text-[#615d59]">FAQ {{ $fi + 1 }}</span>
                            <button type="button" class="js-remove-row text-xs text-red-700">Remove</button>
                        </div>
                        <input type="text" name="faq_items[{{ $fi }}][question]" value="{{ $faq['question'] ?? '' }}" placeholder="Question"
                            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm mb-2">
                        <textarea name="faq_items[{{ $fi }}][answer_html]" rows="4" placeholder="Answer (HTML allowed)"
                            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm font-mono text-xs">{{ $faq['answer_html'] ?? '' }}</textarea>
                        <label class="inline-flex items-center gap-2 mt-2 text-sm">
                            <input type="hidden" name="faq_items[{{ $fi }}][is_active]" value="0">
                            <input type="checkbox" name="faq_items[{{ $fi }}][is_active]" value="1" @checked($faq['is_active'] ?? true)
                                class="rounded border-black/20 text-[#0075de]"> Active
                        </label>
                    </div>
                @endforeach
            </div>
            <button type="button" class="js-add-row mt-3 text-sm font-semibold text-[#0075de]" data-target="faq-items" data-template="faq">+ Add FAQ</button>
        </div>

        {{-- Contact --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            @include('admin.page.partials.about-us.section-heading', [
                'title' => 'Contact section',
                'description' => 'Heading and background for the contact block. Form fields use site-wide contact settings.',
            ])
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <input type="text" name="contact_section[heading_line_1]" value="{{ $contact['heading_line_1'] ?? '' }}" placeholder="Heading line 1"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                <input type="text" name="contact_section[heading_line_2]" value="{{ $contact['heading_line_2'] ?? '' }}" placeholder="Heading line 2"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
            </div>
            @include('admin.promotion_landings.partials.lfm_image_field', [
                'label' => 'Background image',
                'name' => 'contact_section[background_image]',
                'value' => $contact['background_image'] ?? '',
            ])
        </div>

        <div>
            <button type="submit" class="px-6 py-2.5 bg-[#0075de] text-white text-sm font-semibold rounded-lg hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                Save About Us page
            </button>
        </div>
    </form>
</div>

<template id="tpl-philosophy-item">
    <div class="js-repeatable-row border border-black/10 rounded-lg p-4 bg-[#f6f5f4]/50" data-repeatable="philosophy">
        <div class="flex justify-between items-center mb-3">
            <span class="text-xs font-semibold uppercase tracking-wide text-[#615d59] js-row-label">Item</span>
            <button type="button" class="js-remove-row text-xs font-semibold text-red-700 hover:underline">Remove</button>
        </div>
        <div data-lfm-field>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Image</label>
            <div class="flex flex-wrap gap-2 items-stretch">
                <input type="text" name="philosophy[items][__INDEX__][image]" class="flex-1 min-w-[12rem] rounded-lg border border-black/10 px-3 py-2 text-sm" autocomplete="off">
                <button type="button" class="js-lfm-pick-image px-3 py-2 text-xs font-semibold text-[#0075de] border border-[#0075de]/30 rounded-lg bg-white">File manager</button>
            </div>
            <img src="" alt="" class="image-src-preview max-h-20 rounded-lg border mt-1" style="display:none">
        </div>
        <div class="mt-3 grid grid-cols-1 gap-3">
            <input type="text" name="philosophy[items][__INDEX__][title]" placeholder="Overlay title" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
            <textarea name="philosophy[items][__INDEX__][description]" rows="2" placeholder="Short description" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm"></textarea>
        </div>
    </div>
</template>

<template id="tpl-merchant-slide">
    <div class="js-repeatable-row border border-black/10 rounded-lg p-4" data-repeatable="merchant-slide">
        <div class="flex justify-between mb-2">
            <span class="text-xs font-semibold text-[#615d59] js-row-label">Slide</span>
            <button type="button" class="js-remove-row text-xs font-semibold text-red-700">Remove</button>
        </div>
        <div data-lfm-field>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Slide image</label>
            <div class="flex flex-wrap gap-2">
                <input type="text" name="merchant_featured[slides][__INDEX__][image]" class="flex-1 min-w-[12rem] rounded-lg border border-black/10 px-3 py-2 text-sm">
                <button type="button" class="js-lfm-pick-image px-3 py-2 text-xs font-semibold text-[#0075de] border rounded-lg bg-white">File manager</button>
            </div>
        </div>
        <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-2">
            <input type="text" name="merchant_featured[slides][__INDEX__][link_url]" placeholder="Link URL" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
            <label class="inline-flex items-center gap-2 text-sm mt-2">
                <input type="hidden" name="merchant_featured[slides][__INDEX__][link_new_tab]" value="0">
                <input type="checkbox" name="merchant_featured[slides][__INDEX__][link_new_tab]" value="1" class="rounded border-black/20 text-[#0075de]"> New tab
            </label>
        </div>
    </div>
</template>

<template id="tpl-collab-card">
    <div class="js-repeatable-row border border-black/10 rounded-lg p-4" data-repeatable="collab-card">
        <div class="flex justify-between mb-2">
            <span class="text-xs font-semibold text-[#615d59] js-row-label">Card</span>
            <button type="button" class="js-remove-row text-xs text-red-700">Remove</button>
        </div>
        <div data-lfm-field>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Image</label>
            <div class="flex flex-wrap gap-2">
                <input type="text" name="collaboration[cards][__INDEX__][image]" class="flex-1 rounded-lg border border-black/10 px-3 py-2 text-sm">
                <button type="button" class="js-lfm-pick-image px-3 py-2 text-xs font-semibold text-[#0075de] border rounded-lg bg-white">File manager</button>
            </div>
        </div>
        <input type="text" name="collaboration[cards][__INDEX__][label]" placeholder="Label" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm mt-2">
    </div>
</template>

<template id="tpl-logo">
    <div class="js-repeatable-row border border-black/10 rounded-lg p-4 flex flex-wrap gap-4" data-repeatable="logo">
        <div class="flex-1 min-w-[200px]" data-lfm-field>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Logo</label>
            <div class="flex flex-wrap gap-2">
                <input type="text" name="__PREFIX__[logos][__INDEX__][image]" class="flex-1 rounded-lg border border-black/10 px-3 py-2 text-sm">
                <button type="button" class="js-lfm-pick-image px-3 py-2 text-xs font-semibold text-[#0075de] border rounded-lg bg-white">File manager</button>
            </div>
        </div>
        <div class="flex-1 min-w-[200px] space-y-2">
            <input type="text" name="__PREFIX__[logos][__INDEX__][alt]" placeholder="Alt text" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
            <input type="text" name="__PREFIX__[logos][__INDEX__][url]" placeholder="Link URL" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
            <button type="button" class="js-remove-row text-xs font-semibold text-red-700">Remove logo</button>
        </div>
    </div>
</template>

<template id="tpl-faq">
    <div class="js-repeatable-row border border-black/10 rounded-lg p-4" data-repeatable="faq">
        <div class="flex justify-between items-center mb-2">
            <span class="text-xs font-semibold text-[#615d59] js-row-label">FAQ</span>
            <button type="button" class="js-remove-row text-xs text-red-700">Remove</button>
        </div>
        <input type="text" name="faq_items[__INDEX__][question]" placeholder="Question" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm mb-2">
        <textarea name="faq_items[__INDEX__][answer_html]" rows="4" placeholder="Answer (HTML allowed)" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm font-mono text-xs"></textarea>
        <label class="inline-flex items-center gap-2 mt-2 text-sm">
            <input type="hidden" name="faq_items[__INDEX__][is_active]" value="0">
            <input type="checkbox" name="faq_items[__INDEX__][is_active]" value="1" checked class="rounded border-black/20 text-[#0075de]"> Active
        </label>
    </div>
</template>
@endsection

@push('styles')
<style>
    .page-banner-tabs .page-banner-tab[aria-selected="true"] {
        background-color: #f6f5f4; color: #0075de;
        border-color: rgba(0,0,0,0.1); border-bottom-color: #f6f5f4; position: relative; z-index: 1;
    }
    .page-banner-tabs .page-banner-tab[aria-selected="false"] { color: #615d59; background: transparent; border-color: transparent; }
</style>
@endpush

@push('scripts')
@include('admin.page.partials.responsive-top-banner-scripts')
@include('admin.partials.lfm-picker-script')
<script>
(function () {
    function reindexContainer(container, namePattern) {
        var rows = container.querySelectorAll('.js-repeatable-row');
        rows.forEach(function (row, idx) {
            row.querySelectorAll('[name]').forEach(function (el) {
                if (!el.name) return;
                el.name = el.name.replace(/\[\d+\]/, '[' + idx + ']');
            });
            var label = row.querySelector('.js-row-label');
            if (label) {
                var base = label.textContent.replace(/\s+\d+$/, '').trim();
                label.textContent = base + ' ' + (idx + 1);
            }
        });
    }

    document.querySelectorAll('.js-add-row').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-target');
            var tplId = 'tpl-' + btn.getAttribute('data-template');
            var container = document.getElementById(targetId);
            var tpl = document.getElementById(tplId);
            if (!container || !tpl) return;
            var idx = container.querySelectorAll('.js-repeatable-row').length;
            var html = tpl.innerHTML.replace(/__INDEX__/g, String(idx));
            var prefix = btn.getAttribute('data-prefix') || '';
            if (prefix) html = html.replace(/__PREFIX__/g, prefix);
            var wrap = document.createElement('div');
            wrap.innerHTML = html.trim();
            var row = wrap.firstElementChild;
            container.appendChild(row);
            reindexContainer(container);
        });
    });

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.js-remove-row');
        if (!btn) return;
        var row = btn.closest('.js-repeatable-row');
        var container = row && row.parentElement;
        if (!row || !container) return;
        var rows = container.querySelectorAll('.js-repeatable-row');
        if (rows.length <= 1 && container.id !== 'philosophy-items') {
            row.querySelectorAll('input[type="text"], textarea').forEach(function (el) { el.value = ''; });
            row.querySelectorAll('input[type="checkbox"]').forEach(function (el) { el.checked = false; });
            return;
        }
        row.remove();
        reindexContainer(container);
    });
})();
</script>
@endpush
