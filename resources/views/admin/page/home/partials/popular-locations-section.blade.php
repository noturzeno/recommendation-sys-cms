@php
    $section = is_array($section ?? null) ? $section : [];
    $savedRegions = $section['regions'] ?? [];
    if (! is_array($savedRegions)) {
        $savedRegions = [];
    }
    $savedById = collect($savedRegions)->keyBy('region_id');
    $shopsByRegion = old('popular_locations_section.shops_by_region', $section['shops_by_region'] ?? []);
    if (! is_array($shopsByRegion)) {
        $shopsByRegion = [];
    }

    $regionRows = [];
    foreach ($regions as $region) {
        $saved = $savedById->get($region->id, []);
        $regionRows[] = [
            'region_id' => $region->id,
            'name' => $region->name,
            'is_visible' => (bool) ($saved['is_visible'] ?? true),
            'sort_order' => $saved['sort_order'] ?? count($regionRows),
            'label_override' => $saved['label_override'] ?? null,
        ];
    }
    usort($regionRows, fn ($a, $b) => ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0));
@endphp

<div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
    <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">人氣機地 🤩 等你發掘！</h2>
    <p class="text-sm text-[#615d59] mb-6">Configure region tabs and manually curate up to 5 active shops per region. Cards are resolved at API time from your selections.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Section title</label>
            <input type="text" name="popular_locations_section[title]" maxlength="512"
                value="{{ old('popular_locations_section.title', $section['title'] ?? '') }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Subtitle</label>
            <textarea name="popular_locations_section[subtitle]" rows="2" maxlength="512"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">{{ old('popular_locations_section.subtitle', $section['subtitle'] ?? '') }}</textarea>
        </div>
    </div>

    @if(count($regionRows) === 0)
        <p class="text-sm text-[#615d59]">No active regions found. Add regions under Locations admin first.</p>
    @else
        <div class="space-y-6">
            @foreach($regionRows as $rIdx => $regionRow)
                @php
                    $regionId = $regionRow['region_id'];
                    $regionShops = $shopsByRegion[(string) $regionId] ?? $shopsByRegion[$regionId] ?? [];
                    if (! is_array($regionShops)) {
                        $regionShops = [];
                    }
                    $regionShops = array_values($regionShops);
                    if (count($regionShops) === 0) {
                        $regionShops = [['shop_id' => null, 'sort_order' => 1]];
                    }
                    $shopsListId = 'popular-region-shops-'.$regionId;
                @endphp
                <div class="border border-black/10 rounded-lg p-4 bg-[#f6f5f4]" data-popular-region-block data-region-id="{{ $regionId }}">
                    <h3 class="text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-3">{{ $regionRow['name'] }}</h3>
                    <input type="hidden" name="popular_locations_section[regions][{{ $rIdx }}][region_id]" value="{{ $regionId }}">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                        <label class="inline-flex items-center gap-2 text-sm">
                            <input type="hidden" name="popular_locations_section[regions][{{ $rIdx }}][is_visible]" value="0">
                            <input type="checkbox" name="popular_locations_section[regions][{{ $rIdx }}][is_visible]" value="1"
                                class="rounded border-black/20 text-[#0075de]"
                                {{ old('popular_locations_section.regions.'.$rIdx.'.is_visible', $regionRow['is_visible']) ? 'checked' : '' }}>
                            Visible tab
                        </label>
                        <div>
                            <label class="block text-xs text-[#615d59] mb-1">Sort order</label>
                            <input type="number" name="popular_locations_section[regions][{{ $rIdx }}][sort_order]" min="0" max="999"
                                value="{{ old('popular_locations_section.regions.'.$rIdx.'.sort_order', $regionRow['sort_order']) }}"
                                class="w-full px-2 py-1.5 border border-black/10 rounded-md text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs text-[#615d59] mb-1">Tab label override</label>
                            <input type="text" name="popular_locations_section[regions][{{ $rIdx }}][label_override]" maxlength="120"
                                value="{{ old('popular_locations_section.regions.'.$rIdx.'.label_override', $regionRow['label_override']) }}"
                                class="w-full px-2 py-1.5 border border-black/10 rounded-md text-sm bg-white">
                        </div>
                    </div>

                    <p class="text-xs text-[#615d59] mb-2">Shops (max 5)</p>
                    <div id="{{ $shopsListId }}" class="space-y-2" data-popular-shops-list data-region-id="{{ $regionId }}">
                        @foreach($regionShops as $sIdx => $shopRow)
                            @php $shopRow = is_array($shopRow) ? $shopRow : []; @endphp
                            <div class="popular-shop-row flex flex-wrap gap-2 items-center" data-popular-shop-row>
                                <input type="hidden" name="popular_locations_section[shops_by_region][{{ $regionId }}][{{ $sIdx }}][sort_order]"
                                    data-popular-shop-field="sort_order" value="{{ old('popular_locations_section.shops_by_region.'.$regionId.'.'.$sIdx.'.sort_order', $shopRow['sort_order'] ?? $loop->iteration) }}">
                                <select name="popular_locations_section[shops_by_region][{{ $regionId }}][{{ $sIdx }}][shop_id]" data-popular-shop-field="shop_id"
                                    class="flex-1 min-w-[12rem] px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
                                    <option value="">— Select shop —</option>
                                    @foreach($shops as $shop)
                                        <option value="{{ $shop->id }}" @selected((int) old('popular_locations_section.shops_by_region.'.$regionId.'.'.$sIdx.'.shop_id', $shopRow['shop_id'] ?? 0) === (int) $shop->id)>
                                            {{ $shop->label }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" class="popular-shop-move-up px-2 py-1 text-xs rounded border border-black/10 bg-white">Up</button>
                                <button type="button" class="popular-shop-move-down px-2 py-1 text-xs rounded border border-black/10 bg-white">Down</button>
                                <button type="button" class="popular-shop-remove px-2 py-1 text-xs rounded border border-red-200 text-red-700 bg-white">Remove</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="popular-shop-add mt-2 px-3 py-1.5 text-xs font-semibold rounded-md border border-black/10 bg-white text-[#0075de]"
                        data-popular-shop-add data-list-id="{{ $shopsListId }}" data-region-id="{{ $regionId }}">+ Add shop</button>
                </div>
            @endforeach
        </div>
    @endif
</div>
