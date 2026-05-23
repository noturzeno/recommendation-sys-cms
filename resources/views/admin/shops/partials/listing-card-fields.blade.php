@php
    $shop = $shop ?? null;
@endphp
<div class="border border-gray-200 rounded-lg p-4 bg-white">
    <h2 class="text-sm font-medium text-gray-700 mb-1">Listing card (storefront)</h2>
    <p class="text-xs text-gray-500 mb-4">Fields shown on the shop listing grid (Figma card). Cover image uses the first gallery image.</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
        <div>
            <label for="card_badge" class="block text-xs font-medium text-gray-500 mb-1">Card badge (blue label)</label>
            <input type="text" id="card_badge" name="card_badge"
                value="{{ old('card_badge', $shop?->card_badge) }}"
                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
                placeholder="e.g. 【快閃活動】 or 小商戶 大創業">
        </div>
        <div>
            <label for="listing_sort_order" class="block text-xs font-medium text-gray-500 mb-1">Listing sort order</label>
            <input type="number" id="listing_sort_order" name="listing_sort_order" min="0" step="1"
                value="{{ old('listing_sort_order', $shop?->listing_sort_order ?? 0) }}"
                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
            <p class="mt-1 text-xs text-gray-500">Higher values appear first in the normal listing pool.</p>
        </div>
        <div class="md:col-span-2 flex flex-wrap items-center gap-6">
            <div class="flex items-center gap-2">
                <input type="hidden" name="is_sponsored" value="0">
                <input type="checkbox" id="is_sponsored" name="is_sponsored" value="1"
                    {{ old('is_sponsored', $shop?->is_sponsored ?? false) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-gray-800 focus:ring-gray-400">
                <label for="is_sponsored" class="text-sm text-gray-700">Sponsored listing slot</label>
            </div>
            <div class="flex-1 min-w-[12rem]">
                <label for="sponsorship_sort_order" class="block text-xs font-medium text-gray-500 mb-1">Sponsorship sort order</label>
                <input type="number" id="sponsorship_sort_order" name="sponsorship_sort_order" min="0" step="1"
                    value="{{ old('sponsorship_sort_order', $shop?->sponsorship_sort_order ?? 0) }}"
                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
            </div>
        </div>
        <p class="md:col-span-2 text-xs text-gray-500 -mt-2">Top 4 sponsored shops appear first on each listing page; additional sponsors rotate on page 2, 3, etc.</p>
        <div>
            <label for="promo_highlight" class="block text-xs font-medium text-gray-500 mb-1">Promo highlight 1</label>
            <input type="text" id="promo_highlight" name="promo_highlight"
                value="{{ old('promo_highlight', $shop?->promo_highlight) }}"
                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
                placeholder="e.g. 9 折起優惠">
        </div>
        <div>
            <label for="promo_highlight_2" class="block text-xs font-medium text-gray-500 mb-1">Promo highlight 2</label>
            <input type="text" id="promo_highlight_2" name="promo_highlight_2"
                value="{{ old('promo_highlight_2', $shop?->promo_highlight_2) }}"
                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
                placeholder="e.g. 免費送優惠券 (價值$100)">
        </div>
    </div>
</div>
