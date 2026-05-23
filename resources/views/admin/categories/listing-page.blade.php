@extends('admin.layouts.app')

@section('title', 'Listing page — '.$category->label)
@section('page-title', 'Listing page settings')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Categories', 'url' => route('admin.categories.index')],
            ['label' => $category->label, 'url' => route('admin.categories.edit', $category)],
            ['label' => 'Listing page', 'url' => null],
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
        <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">← Edit category filters</a>
        <a href="{{ route('admin.page.search-result.edit') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Global search result page</a>
    </div>

    <form action="{{ route('admin.categories.listing-page.update', $category) }}" method="post" class="space-y-6 max-w-5xl">
        @csrf
        @method('put')

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Hero banner</h2>
            <p class="text-sm text-[#615d59] mb-4">Per-category hero strip (Figma: 室內玩樂場 banner). Configure separately for each parent category tab.</p>
            @include('admin.categories.partials.listing-hero-banner', [
                'category' => $category,
                'bannerUrls' => $bannerUrls,
            ])
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Featured icon carousel</h2>
                    <p class="text-sm text-[#615d59]">Yellow circle filters (Figma: 特色). Max {{ $maxCarouselFeatured }} icons. Requires an icon image when featured.</p>
                </div>
                <span id="carousel-featured-count" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $featuredCount > $maxCarouselFeatured ? 'bg-red-100 text-red-800' : 'bg-[#f2f9ff] text-[#0075de]' }}">
                    {{ $featuredCount }} / {{ $maxCarouselFeatured }} featured
                </span>
            </div>

            @if(empty($carouselOptions))
                <p class="text-sm text-[#615d59]">No filter options yet. Add groups and options on the <a href="{{ route('admin.categories.edit', $category) }}" class="text-[#0075de] hover:underline">category edit</a> page first.</p>
            @else
                <div class="border border-black/10 rounded-lg overflow-hidden">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#f9fafb] text-xs uppercase text-[#615d59]">
                            <tr>
                                <th class="px-3 py-2 text-left">Group</th>
                                <th class="px-3 py-2 text-left">Option</th>
                                <th class="px-3 py-2 text-left">Icon URL</th>
                                <th class="px-3 py-2 text-center">Featured</th>
                                <th class="px-3 py-2 text-left">Carousel order</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/5">
                            @foreach($carouselOptions as $idx => $option)
                                @php
                                    $isFeatured = (bool) old('carousel.'.$idx.'.is_carousel_featured', $option['is_carousel_featured']);
                                @endphp
                                <tr class="hover:bg-[#fafafa]">
                                    <td class="px-3 py-2 text-[#615d59]">{{ $option['group_label'] }}</td>
                                    <td class="px-3 py-2 font-medium text-[rgba(0,0,0,0.95)]">{{ $option['label'] }}</td>
                                    <td class="px-3 py-2">
                                        <input type="hidden" name="carousel[{{ $idx }}][option_id]" value="{{ $option['id'] }}">
                                        <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                                            <input type="text" name="carousel[{{ $idx }}][thumbnail_url]"
                                                value="{{ old('carousel.'.$idx.'.thumbnail_url', $option['thumbnail_url']) }}"
                                                placeholder="Icon URL (148×148 recommended)"
                                                class="flex-1 min-w-[10rem] rounded border border-black/10 px-2 py-1.5 text-xs">
                                            <button type="button" class="js-lfm-pick-image text-xs font-semibold text-[#0075de]">Library</button>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <input type="hidden" name="carousel[{{ $idx }}][is_carousel_featured]" value="0">
                                        <input type="checkbox" name="carousel[{{ $idx }}][is_carousel_featured]" value="1"
                                            class="carousel-featured-cb rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]"
                                            @checked($isFeatured)>
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="number" min="0" max="999" name="carousel[{{ $idx }}][carousel_sort_order]"
                                            value="{{ old('carousel.'.$idx.'.carousel_sort_order', $option['carousel_sort_order'] ?? 0) }}"
                                            class="w-20 rounded border border-black/10 px-2 py-1.5 text-xs">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Top ranking</h2>
            <p class="text-sm text-[#615d59] mb-4">至 Top 排行榜 — up to {{ $maxTopRankings }} shops for this category.</p>

            <div id="top-rankings-list" class="space-y-3">
                @php
                    $rankRows = old('top_rankings', $topRankings);
                    if (! is_array($rankRows) || $rankRows === []) {
                        $rankRows = [['shop_id' => '', 'sort_order' => 1]];
                    }
                @endphp
                @foreach($rankRows as $rIdx => $rankRow)
                    <div class="top-ranking-row flex flex-wrap gap-3 items-end">
                        <div class="flex-1 min-w-[12rem]">
                            <label class="block text-xs font-medium text-[#615d59] mb-1">Shop</label>
                            <select name="top_rankings[{{ $rIdx }}][shop_id]" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                                <option value="">— Select shop —</option>
                                @foreach($shops as $shop)
                                    <option value="{{ $shop->id }}" @selected((string) old('top_rankings.'.$rIdx.'.shop_id', $rankRow['shop_id'] ?? '') === (string) $shop->id)>{{ $shop->label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-24">
                            <label class="block text-xs font-medium text-[#615d59] mb-1">Rank</label>
                            <input type="number" min="1" max="3" name="top_rankings[{{ $rIdx }}][sort_order]"
                                value="{{ old('top_rankings.'.$rIdx.'.sort_order', $rankRow['sort_order'] ?? ($rIdx + 1)) }}"
                                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                        </div>
                        <button type="button" class="remove-top-ranking text-sm text-red-600 hover:underline pb-2">Remove</button>
                    </div>
                @endforeach
            </div>
            <button type="button" id="add-top-ranking" class="mt-3 text-sm px-3 py-1.5 border border-black/10 rounded-md hover:bg-[#f6f5f4]">+ Add ranking slot</button>
        </div>

        <button type="submit" class="px-6 py-2.5 bg-[#0075de] text-white text-sm font-semibold rounded-lg hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            Save listing page
        </button>
    </form>
</div>
@endsection

@push('styles')
<style>
    .listing-hero-tabs [role="tab"][aria-selected="true"] {
        background: #f2f9ff;
        color: #0075de;
        border-color: rgba(0, 117, 222, 0.25);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var maxFeatured = {{ (int) $maxCarouselFeatured }};
    var maxRankings = {{ (int) $maxTopRankings }};
    var countBadge = document.getElementById('carousel-featured-count');

    function updateFeaturedCount() {
        if (!countBadge) return;
        var count = document.querySelectorAll('.carousel-featured-cb:checked').length;
        countBadge.textContent = count + ' / ' + maxFeatured + ' featured';
        countBadge.classList.toggle('bg-red-100', count > maxFeatured);
        countBadge.classList.toggle('text-red-800', count > maxFeatured);
        countBadge.classList.toggle('bg-[#f2f9ff]', count <= maxFeatured);
        countBadge.classList.toggle('text-[#0075de]', count <= maxFeatured);
    }

    document.querySelectorAll('.carousel-featured-cb').forEach(function (cb) {
        cb.addEventListener('change', updateFeaturedCount);
    });
    updateFeaturedCount();

    document.querySelectorAll('.listing-hero-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            var bp = tab.getAttribute('data-banner-tab');
            document.querySelectorAll('.listing-hero-tab').forEach(function (t) {
                t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
            });
            document.querySelectorAll('.listing-hero-panel').forEach(function (panel) {
                panel.hidden = panel.getAttribute('data-bp-panel') !== bp;
            });
        });
    });

    var rankList = document.getElementById('top-rankings-list');
    var addRankBtn = document.getElementById('add-top-ranking');
    if (rankList && addRankBtn) {
        function reindexRankings() {
            rankList.querySelectorAll('.top-ranking-row').forEach(function (row, idx) {
                row.querySelectorAll('[name]').forEach(function (input) {
                    input.name = input.name.replace(/top_rankings\[\d+\]/, 'top_rankings[' + idx + ']');
                });
            });
        }

        addRankBtn.addEventListener('click', function () {
            var count = rankList.querySelectorAll('.top-ranking-row').length;
            if (count >= maxRankings) return;
            var first = rankList.querySelector('.top-ranking-row');
            if (!first) return;
            var clone = first.cloneNode(true);
            clone.querySelector('select').value = '';
            clone.querySelector('input[type="number"]').value = String(count + 1);
            rankList.appendChild(clone);
            reindexRankings();
        });

        rankList.addEventListener('click', function (event) {
            if (!event.target.classList.contains('remove-top-ranking')) return;
            var rows = rankList.querySelectorAll('.top-ranking-row');
            if (rows.length <= 1) {
                event.target.closest('.top-ranking-row').querySelector('select').value = '';
                return;
            }
            event.target.closest('.top-ranking-row').remove();
            reindexRankings();
        });
    }
});
</script>
@endpush
