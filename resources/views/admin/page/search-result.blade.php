@extends('admin.layouts.app')

@section('title', 'Search result page')
@section('page-title', 'Search result page')

@php
    $sortOptions = old('sort_options', $settings['sort_options'] ?? []);
    if (! is_array($sortOptions)) {
        $sortOptions = [];
    }
    $offersSections = old('offers_sections', $settings['offers_sections'] ?? []);
    if (! is_array($offersSections)) {
        $offersSections = [];
    }
    $infoSection = old('info_section', $settings['info_section'] ?? []);
    $guideSection = old('guide_section', $settings['guide_section'] ?? []);
@endphp

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Page', 'url' => null],
            ['label' => 'Search result page', 'url' => null],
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
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Categories</a>
        <a href="{{ route('admin.promote.ad-placements.index') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Ad placements</a>
    </div>

    <form action="{{ route('admin.page.search-result.update') }}" method="post" class="space-y-6 max-w-5xl" id="searchResultPageForm">
        @csrf
        @method('put')

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Header search</h2>
            <p class="text-sm text-[#615d59] mb-4">Global search bar placeholder and filter taxonomy source (Figma: 探索機種 / 優惠/ 資訊).</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="search_placeholder" class="block text-sm font-medium text-[#615d59] mb-1">Search placeholder</label>
                    <input type="text" id="search_placeholder" name="search_placeholder" maxlength="512"
                        value="{{ old('search_placeholder', $settings['search_placeholder'] ?? '') }}"
                        placeholder="探索機種 / 優惠/ 資訊"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                </div>
                <div class="md:col-span-2">
                    <label for="filter_category_id" class="block text-sm font-medium text-[#615d59] mb-1">Filter source category</label>
                    <select id="filter_category_id" name="filter_category_id"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                        <option value="">— Default (Indoor Play Area) —</option>
                        @foreach($rootCategories as $cat)
                            <option value="{{ $cat->id }}" @selected((string) old('filter_category_id', $settings['filter_category_id'] ?? '') === (string) $cat->id)>
                                {{ $cat->label }}@if($cat->label_tc) ({{ $cat->label_tc }})@endif
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-[#a39e98] mt-1">Amenity filter groups for 機/商戶 and 資訊 tabs; 優惠 tab uses 機種 + 優惠及獎賞 + 其他條件 from this category.</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Empty state</h2>
            <p class="text-sm text-[#615d59] mb-4">Shown when filters match no shops (Figma: Search Result – Empty).</p>
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label for="empty_title" class="block text-sm font-medium text-[#615d59] mb-1">Title</label>
                    <input type="text" id="empty_title" name="empty_title" maxlength="512"
                        value="{{ old('empty_title', $settings['empty_title'] ?? '') }}"
                        placeholder="找不到符合條件的結果"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                </div>
                <div>
                    <label for="empty_subtitle" class="block text-sm font-medium text-[#615d59] mb-1">Subtitle</label>
                    <textarea id="empty_subtitle" name="empty_subtitle" rows="2" maxlength="512"
                        placeholder="請嘗試調整篩選條件或重設篩選。"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">{{ old('empty_subtitle', $settings['empty_subtitle'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Sort options</h2>
                    <p class="text-sm text-[#615d59]">Labels for the sort dropdown (default: 最受歡迎).</p>
                </div>
                <button type="button" id="add-sort-option" class="text-sm px-3 py-1.5 border border-black/10 rounded-md hover:bg-[#f6f5f4]">+ Add option</button>
            </div>
            <div id="sort-options-list" class="space-y-2">
                @forelse($sortOptions as $idx => $opt)
                    <div class="sort-option-row flex flex-wrap gap-2 items-center">
                        <input type="text" name="sort_options[{{ $idx }}][value]" value="{{ old('sort_options.'.$idx.'.value', $opt['value'] ?? '') }}"
                            placeholder="value (e.g. popular)" class="flex-1 min-w-[8rem] rounded-lg border border-black/10 px-3 py-2 text-sm">
                        <input type="text" name="sort_options[{{ $idx }}][label]" value="{{ old('sort_options.'.$idx.'.label', $opt['label'] ?? '') }}"
                            placeholder="Label (e.g. 最受歡迎)" class="flex-1 min-w-[8rem] rounded-lg border border-black/10 px-3 py-2 text-sm">
                        <button type="button" class="remove-sort-option text-sm text-red-600 hover:underline shrink-0">Remove</button>
                    </div>
                @empty
                    <div class="sort-option-row flex flex-wrap gap-2 items-center">
                        <input type="text" name="sort_options[0][value]" value="popular" placeholder="value" class="flex-1 min-w-[8rem] rounded-lg border border-black/10 px-3 py-2 text-sm">
                        <input type="text" name="sort_options[0][label]" value="最受歡迎" placeholder="Label" class="flex-1 min-w-[8rem] rounded-lg border border-black/10 px-3 py-2 text-sm">
                        <button type="button" class="remove-sort-option text-sm text-red-600 hover:underline shrink-0">Remove</button>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">優惠 tab — 精選優惠</h2>
            <p class="text-sm text-[#615d59] mb-4">Section header for featured shop promotions. Cards are resolved from Shop Promotions.</p>
            @php $featuredPromos = old('offers_sections.featured_promos', $offersSections['featured_promos'] ?? []); @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Section title</label>
                    <input type="text" name="offers_sections[featured_promos][title]" maxlength="512"
                        value="{{ old('offers_sections.featured_promos.title', $featuredPromos['title'] ?? '精選優惠') }}"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Subtitle</label>
                    <textarea name="offers_sections[featured_promos][subtitle]" rows="2" maxlength="512"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">{{ old('offers_sections.featured_promos.subtitle', $featuredPromos['subtitle'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        @php $couponsSection = old('offers_sections.coupons', $offersSections['coupons'] ?? []); @endphp
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">優惠 tab — 優惠卷</h2>
            <p class="text-sm text-[#615d59] mb-4">Coupon grid section header and see-more link. Cards from published Simple coupons.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Section title</label>
                    <input type="text" name="offers_sections[coupons][title]" maxlength="512"
                        value="{{ old('offers_sections.coupons.title', $couponsSection['title'] ?? '優惠卷') }}"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Subtitle</label>
                    <textarea name="offers_sections[coupons][subtitle]" rows="2" maxlength="512"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">{{ old('offers_sections.coupons.subtitle', $couponsSection['subtitle'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#615d59] mb-1">See more label</label>
                    <input type="text" name="offers_sections[coupons][see_more_label]" maxlength="120"
                        value="{{ old('offers_sections.coupons.see_more_label', $couponsSection['see_more_label'] ?? '查看更多') }}"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#615d59] mb-1">See more URL</label>
                    <input type="text" name="offers_sections[coupons][see_more_url]" maxlength="2048"
                        value="{{ old('offers_sections.coupons.see_more_url', $couponsSection['see_more_url'] ?? '/coupons') }}"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        @include('admin.page.home.partials.featured-promos-section', [
            'sectionKey' => 'offers_sections[latest_promos]',
            'section' => old('offers_sections.latest_promos', $offersSections['latest_promos'] ?? []),
            'heading' => '優惠 tab — 雀數推介',
            'description' => 'Promotion landing carousel on the 優惠 search tab (Figma: 雀數推介).',
            'promotionLandings' => $promotionLandings,
        ])

        @include('admin.page.home.partials.blog-section', [
            'sectionKey' => 'guide_section',
            'section' => is_array($guideSection) ? $guideSection : [],
            'heading' => '資訊 tab — xBirds 專屬攻略',
            'description' => 'Guide blog cards on the 資訊 search tab.',
            'blogCategories' => $blogCategories,
            'blogPosts' => $blogPosts,
        ])

        @include('admin.page.home.partials.blog-section', [
            'sectionKey' => 'info_section',
            'section' => is_array($infoSection) ? $infoSection : [],
            'heading' => '資訊 tab — xBirds 情報區',
            'description' => 'Info blog cards on the 資訊 search tab.',
            'blogCategories' => $blogCategories,
            'blogPosts' => $blogPosts,
        ])

        <button type="submit" class="px-6 py-2.5 bg-[#0075de] text-white text-sm font-semibold rounded-lg hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            Save search result page
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var list = document.getElementById('sort-options-list');
    var addBtn = document.getElementById('add-sort-option');
    if (list && addBtn) {
        function reindexSortRows() {
            list.querySelectorAll('.sort-option-row').forEach(function (row, idx) {
                row.querySelectorAll('input[name]').forEach(function (input) {
                    if (input.name.indexOf('[value]') !== -1) {
                        input.name = 'sort_options[' + idx + '][value]';
                    } else if (input.name.indexOf('[label]') !== -1) {
                        input.name = 'sort_options[' + idx + '][label]';
                    }
                });
            });
        }

        addBtn.addEventListener('click', function () {
            var idx = list.querySelectorAll('.sort-option-row').length;
            var row = document.createElement('div');
            row.className = 'sort-option-row flex flex-wrap gap-2 items-center';
            row.innerHTML = '<input type="text" name="sort_options[' + idx + '][value]" placeholder="value" class="flex-1 min-w-[8rem] rounded-lg border border-black/10 px-3 py-2 text-sm">' +
                '<input type="text" name="sort_options[' + idx + '][label]" placeholder="Label" class="flex-1 min-w-[8rem] rounded-lg border border-black/10 px-3 py-2 text-sm">' +
                '<button type="button" class="remove-sort-option text-sm text-red-600 hover:underline shrink-0">Remove</button>';
            list.appendChild(row);
        });

        list.addEventListener('click', function (event) {
            if (!event.target.classList.contains('remove-sort-option')) return;
            var rows = list.querySelectorAll('.sort-option-row');
            if (rows.length <= 1) return;
            event.target.closest('.sort-option-row').remove();
            reindexSortRows();
        });
    }

    function reindexPromoSection(list) {
        var sectionKey = list.getAttribute('data-section-key') || 'offers_sections[latest_promos]';
        list.querySelectorAll('[data-promo-section-item-row]').forEach(function (row, i) {
            row.querySelectorAll('[data-promo-field]').forEach(function (field) {
                var key = field.getAttribute('data-promo-field');
                field.name = sectionKey + '[items][' + i + '][' + key + ']';
            });
            var lbl = row.querySelector('.promo-section-item-index');
            if (lbl) lbl.textContent = String(i + 1);
        });
    }

    function wirePromoRow(list, row) {
        var removeBtn = row.querySelector('.promo-section-item-remove');
        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                var rows = list.querySelectorAll('[data-promo-section-item-row]');
                if (rows.length <= 1) {
                    row.querySelectorAll('select, input[type="hidden"]').forEach(function (el) {
                        if (el.tagName === 'SELECT') el.value = '';
                    });
                    return;
                }
                row.remove();
                reindexPromoSection(list);
            });
        }
    }

    document.querySelectorAll('[data-promo-section-list]').forEach(function (list) {
        list.querySelectorAll('[data-promo-section-item-row]').forEach(function (row) {
            wirePromoRow(list, row);
        });
        reindexPromoSection(list);
    });

    document.querySelectorAll('[data-promo-section-add]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var listId = btn.getAttribute('data-list-id');
            var list = document.getElementById(listId);
            if (!list) return;
            var proto = list.querySelector('[data-promo-section-item-row]');
            if (!proto) return;
            var clone = proto.cloneNode(true);
            clone.querySelectorAll('select').forEach(function (s) { s.value = ''; });
            list.appendChild(clone);
            wirePromoRow(list, clone);
            reindexPromoSection(list);
        });
    });
});
</script>
@endpush
