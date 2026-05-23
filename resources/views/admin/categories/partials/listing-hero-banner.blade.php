@php
    $bannerTabs = $bannerTabs ?? [
        'desktop' => ['label' => 'Desktop', 'clear' => 'clear_listing_hero_desktop', 'current' => 'current_listing_hero_image_desktop', 'path' => $category->listing_hero_image_path],
        'tablet' => ['label' => 'Tablet', 'clear' => 'clear_listing_hero_tablet', 'current' => 'current_listing_hero_image_tablet', 'path' => $category->listing_hero_tablet_image_path],
        'mobile' => ['label' => 'Mobile', 'clear' => 'clear_listing_hero_mobile', 'current' => 'current_listing_hero_image_mobile', 'path' => $category->listing_hero_mobile_image_path],
    ];
    $activeBannerTab = $activeBannerTab ?? 'desktop';
    $aspectHint = $aspectHint ?? 'Desktop hero ~1920 × 285 px. Tablet and mobile variants optional.';
    $tabsClass = $tabsClass ?? 'listing-hero-tabs';
@endphp

<div class="{{ $tabsClass }} border border-black/10 rounded-lg overflow-hidden bg-[#f6f5f4]">
    <div class="flex border-b border-black/10 bg-white px-1 pt-1 gap-0.5" role="tablist" aria-label="Banner breakpoint">
        @foreach($bannerTabs as $bp => $cfg)
            <button type="button"
                class="listing-hero-tab flex-1 sm:flex-none min-w-0 px-3 sm:px-4 py-2.5 text-sm font-semibold rounded-t-md border border-transparent -mb-px transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
                role="tab"
                aria-selected="{{ $activeBannerTab === $bp ? 'true' : 'false' }}"
                data-banner-tab="{{ $bp }}">
                {{ $cfg['label'] }}
            </button>
        @endforeach
    </div>

    <div class="p-4">
        @foreach($bannerTabs as $bp => $cfg)
            @php $publicUrl = $bannerUrls[$bp] ?? null; @endphp
            <div class="listing-hero-panel space-y-3"
                role="tabpanel"
                data-bp-panel="{{ $bp }}"
                @if($activeBannerTab !== $bp) hidden @endif>
                <div class="banner-breakpoint rounded-lg space-y-3" data-original-path="{{ $cfg['path'] ?? '' }}" data-original-public-url="{{ $publicUrl ?? '' }}">
                    <input type="hidden" name="{{ $cfg['clear'] }}" class="banner-clear-flag" value="{{ old($cfg['clear']) ? '1' : '0' }}">
                    <div>
                        <label for="{{ $cfg['current'] }}" class="block text-sm font-medium text-[#31302e] mb-2">Image ({{ $cfg['label'] }})</label>
                        <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                            @php $hasImage = trim((string) old($cfg['current'], $cfg['path'] ?? '')) !== ''; @endphp
                            <input type="text" id="{{ $cfg['current'] }}" name="{{ $cfg['current'] }}" value="{{ old($cfg['current'], $cfg['path']) }}"
                                class="banner-url-input flex-1 min-w-[12rem] px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] text-sm bg-white"
                                placeholder="https://… or library path" autocomplete="off">
                            <button type="button" class="js-lfm-pick-image shrink-0 text-sm font-semibold text-[#0075de] px-3 py-2 border border-[#0075de]/30 rounded-md bg-white">Library</button>
                            <button type="button" class="banner-delete-btn shrink-0 text-sm font-semibold text-red-700 px-3 py-2 border border-red-200 rounded-md bg-white hover:bg-red-50" @if(! $hasImage) hidden @endif>Delete</button>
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

<div class="mt-4">
    <label for="listing_hero_alt_text" class="block text-sm font-medium text-[#615d59] mb-1">Hero title (alt text)</label>
    <input type="text" id="listing_hero_alt_text" name="listing_hero_alt_text" maxlength="512"
        value="{{ old('listing_hero_alt_text', $category->listing_hero_alt_text ?: $category->label) }}"
        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
</div>
