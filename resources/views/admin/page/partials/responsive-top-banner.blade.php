@php
    $bannerUrls = $bannerUrls ?? [
        'desktop' => null,
        'tablet' => null,
        'mobile' => null,
    ];
    $bannerTabs = $bannerTabs ?? [
        'desktop' => ['label' => 'Desktop', 'clear' => 'clear_top_banner_desktop', 'current' => 'current_top_banner_image_desktop', 'path' => $layout->top_banner_image_path],
        'tablet' => ['label' => 'Tablet', 'clear' => 'clear_top_banner_tablet', 'current' => 'current_top_banner_image_tablet', 'path' => $layout->top_banner_tablet_image_path],
        'mobile' => ['label' => 'Mobile', 'clear' => 'clear_top_banner_mobile', 'current' => 'current_top_banner_image_mobile', 'path' => $layout->top_banner_mobile_image_path],
    ];
    $activeBannerTab = $activeBannerTab ?? 'desktop';
    $aspectHint = $aspectHint ?? 'Recommended wide hero strip for desktop (e.g. 1920 × 330 px).';
    $tabsClass = $tabsClass ?? 'page-banner-tabs';
    $tabBtnClass = 'page-banner-tab';
    $panelClass = 'page-banner-panel';
@endphp

<div class="{{ $tabsClass }} border border-black/10 rounded-lg overflow-hidden bg-[#f6f5f4]">
    <div class="flex border-b border-black/10 bg-white px-1 pt-1 gap-0.5" role="tablist" aria-label="Banner breakpoint">
        @foreach($bannerTabs as $bp => $cfg)
            <button type="button"
                class="{{ $tabBtnClass }} flex-1 sm:flex-none min-w-0 px-3 sm:px-4 py-2.5 text-sm font-semibold rounded-t-md border border-transparent -mb-px transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2"
                role="tab"
                aria-selected="{{ $activeBannerTab === $bp ? 'true' : 'false' }}"
                aria-controls="{{ $tabsClass }}-panel-{{ $bp }}"
                data-banner-tab="{{ $bp }}">
                {{ $cfg['label'] }}
            </button>
        @endforeach
    </div>

    <div class="p-4">
        @foreach($bannerTabs as $bp => $cfg)
            @php $publicUrl = $bannerUrls[$bp] ?? null; @endphp
            <div id="{{ $tabsClass }}-panel-{{ $bp }}"
                class="{{ $panelClass }} space-y-3"
                role="tabpanel"
                data-bp-panel="{{ $bp }}"
                @if($activeBannerTab !== $bp) hidden @endif>
                <div class="banner-breakpoint rounded-lg space-y-3" data-original-path="{{ $cfg['path'] ?? '' }}" data-original-public-url="{{ $publicUrl ?? '' }}">
                    <input type="hidden" name="{{ $cfg['clear'] }}" class="banner-clear-flag" value="{{ old($cfg['clear']) ? '1' : '0' }}">
                    <div>
                        <label for="{{ $cfg['current'] }}" class="block text-sm font-medium text-[#31302e] mb-2">Image ({{ $cfg['label'] }})</label>
                        <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                            @php $topBannerHasImage = trim((string) old($cfg['current'], $cfg['path'] ?? '')) !== ''; @endphp
                            <input type="text" id="{{ $cfg['current'] }}" name="{{ $cfg['current'] }}" value="{{ old($cfg['current'], $cfg['path']) }}"
                                class="banner-url-input flex-1 min-w-[12rem] px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] text-sm bg-white"
                                placeholder="https://… or library path" autocomplete="off">
                            <button type="button" class="js-lfm-pick-image shrink-0 text-sm font-semibold text-[#0075de] px-3 py-2 border border-[#0075de]/30 rounded-md bg-white">Library</button>
                            <button type="button" class="banner-delete-btn shrink-0 text-sm font-semibold text-red-700 px-3 py-2 border border-red-200 rounded-md bg-white hover:bg-red-50" @if(! $topBannerHasImage) hidden @endif>Delete</button>
                        </div>
                        <p class="text-xs text-[#615d59] mt-1">{{ $aspectHint }}</p>
                    </div>
                    <div>
                        <img src="{{ $publicUrl ?: '' }}" alt="" class="banner-lfm-preview max-w-full h-auto rounded-md border border-black/10 object-cover bg-white" style="max-height: 120px; {{ $publicUrl ? '' : 'display: none;' }}">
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
            class="w-full px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8]">
    </div>
    <div>
        <label for="top_banner_alt_text" class="block text-sm font-medium text-[#31302e] mb-1">Alt text</label>
        <input type="text" id="top_banner_alt_text" name="top_banner_alt_text" value="{{ old('top_banner_alt_text', $layout->top_banner_alt_text) }}"
            class="w-full px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8]">
    </div>
</div>
<label class="inline-flex items-center gap-2 text-sm text-[#31302e] cursor-pointer mt-4">
    <input type="hidden" name="top_banner_link_new_tab" value="0">
    <input type="checkbox" name="top_banner_link_new_tab" value="1" class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]" {{ old('top_banner_link_new_tab', $layout->top_banner_link_new_tab) ? 'checked' : '' }}>
    Open link in new tab
</label>
