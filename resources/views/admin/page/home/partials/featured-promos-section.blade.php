@php
    $sectionKey = $sectionKey ?? 'featured_promos_section';
    $section = is_array($section ?? null) ? $section : [];
    $items = $section['items'] ?? [];
    if (! is_array($items)) {
        $items = [];
    }
    $items = array_values($items);
    if (count($items) === 0) {
        $items = [['promotion_landing_page_id' => null, 'sort_order' => 1]];
    }
    $listId = str_replace('_', '-', $sectionKey).'-items-list';
@endphp

<div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
    <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">{{ $heading ?? 'Promotion carousel' }}</h2>
    <p class="text-sm text-[#615d59] mb-6">{{ $description ?? 'Curate published promotion landing pages for this carousel.' }}</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Section title</label>
            <input type="text" name="{{ $sectionKey }}[title]" maxlength="512"
                value="{{ old($sectionKey.'.title', $section['title'] ?? '') }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Subtitle</label>
            <textarea name="{{ $sectionKey }}[subtitle]" rows="2" maxlength="512"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">{{ old($sectionKey.'.subtitle', $section['subtitle'] ?? '') }}</textarea>
        </div>
    </div>

    <div id="{{ $listId }}" class="space-y-4" data-promo-section-list data-section-key="{{ $sectionKey }}">
        @foreach($items as $idx => $item)
            @php
                $item = is_array($item) ? $item : [];
                $selectedId = old($sectionKey.'.items.'.$idx.'.promotion_landing_page_id', $item['promotion_landing_page_id'] ?? null);
                $selectedPage = $promotionLandings->firstWhere('id', (int) $selectedId);
            @endphp
            <div class="promo-section-item-row border border-black/10 rounded-lg p-4 bg-[#f6f5f4]" data-promo-section-item-row>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <span class="text-sm font-medium text-[#31302e]">Card <span class="promo-section-item-index">{{ $loop->iteration }}</span></span>
                    <div class="flex items-center gap-2">
                        <button type="button" class="promo-section-item-move-up px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5">Up</button>
                        <button type="button" class="promo-section-item-move-down px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5">Down</button>
                        <button type="button" class="promo-section-item-remove px-2 py-1 text-xs font-medium rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>
                    </div>
                </div>
                <input type="hidden" name="{{ $sectionKey }}[items][{{ $idx }}][sort_order]" data-promo-field="sort_order" value="{{ old($sectionKey.'.items.'.$idx.'.sort_order', $item['sort_order'] ?? $loop->iteration) }}">
                <label class="block text-sm font-medium text-[#31302e] mb-1">Promotion landing</label>
                <select name="{{ $sectionKey }}[items][{{ $idx }}][promotion_landing_page_id]" data-promo-field="promotion_landing_page_id"
                    class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
                    <option value="">— Select —</option>
                    @foreach($promotionLandings as $landing)
                        <option value="{{ $landing->id }}" @selected((int) $selectedId === (int) $landing->id)>
                            {{ $landing->title }} ({{ $landing->status }})
                        </option>
                    @endforeach
                </select>
                @if($selectedPage && $selectedPage->card_image_url)
                    <p class="text-xs text-[#615d59] mt-2">Card image: {{ $selectedPage->card_image_url }}</p>
                @endif
            </div>
        @endforeach
    </div>

    <button type="button" class="promo-section-add mt-4 px-4 py-2 text-sm font-semibold rounded-md border border-black/10 bg-white text-[#0075de] hover:bg-[#f2f9ff]"
        data-promo-section-add data-list-id="{{ $listId }}" data-section-key="{{ $sectionKey }}">
        <i class="fas fa-plus mr-2"></i>Add promotion
    </button>
</div>
