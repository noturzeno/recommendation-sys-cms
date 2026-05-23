@php
    $b = is_array($block) ? $block : [];
    $items = old("blocks.$index.items", $b['items'] ?? []);
    if (! is_array($items)) {
        $items = [];
    }
    $items = array_values($items);
    $max = (int) config('promotion_landing_blocks.max_items.voucher_strip', 48);
    $layout = old("blocks.$index.layout", $b['layout'] ?? 'expand');
@endphp
<div class="space-y-3">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Section title</label>
            <input type="text" name="blocks[{{ $index }}][section_title]" value="{{ old("blocks.$index.section_title", $b['section_title'] ?? '') }}" required
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        </div>
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Layout</label>
            <select name="blocks[{{ $index }}][layout]"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                <option value="expand" @selected($layout === 'expand')>Expand / collapse</option>
                <option value="tabs" @selected($layout === 'tabs')>With tabs</option>
            </select>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Visible rows when collapsed</label>
            <input type="number" name="blocks[{{ $index }}][collapsed_rows]" min="1" max="5" step="1"
                value="{{ old("blocks.$index.collapsed_rows", $b['collapsed_rows'] ?? 1) }}"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        </div>
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Expand label</label>
            <input type="text" name="blocks[{{ $index }}][expand_more_label]" value="{{ old("blocks.$index.expand_more_label", $b['expand_more_label'] ?? '查看更多') }}"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        </div>
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Collapse label</label>
            <input type="text" name="blocks[{{ $index }}][expand_less_label]" value="{{ old("blocks.$index.expand_less_label", $b['expand_less_label'] ?? '隱藏部分') }}"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        </div>
    </div>
    <p class="text-xs text-[#a39e98]">Voucher cards (Figma expand/collapse). For tabs layout, set a tab label on each card.</p>
    <div class="space-y-4" data-promo-items-list data-promo-item-kind="voucher_strip" data-item-max="{{ $max }}">
        @foreach($items as $ii => $item)
            @php $it = is_array($item) ? $item : []; @endphp
            @if($ii >= $max)
                @break
            @endif
            <div class="border border-black/10 rounded-lg p-3 bg-[#f6f5f4]" data-promo-item-row>
                <div class="flex justify-between items-center gap-2 mb-2">
                    <p class="text-xs font-semibold text-[#615d59]" data-promo-item-label>Voucher {{ $ii + 1 }}</p>
                    <button type="button" data-promo-remove-item
                        class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 bg-white hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400">
                        Remove
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    <div class="md:col-span-2">
                        @include('admin.promotion_landings.partials.lfm_image_field', [
                            'name' => "blocks[{$index}][items][{$ii}][image]",
                            'label' => 'Image',
                            'value' => old("blocks.$index.items.$ii.image", $it['image'] ?? ''),
                        ])
                    </div>
                    <div>
                        <label class="block text-xs text-[#615d59] mb-1">Tab label (tabs layout)</label>
                        <input type="text" name="blocks[{{ $index }}][items][{{ $ii }}][tab_label]" value="{{ old("blocks.$index.items.$ii.tab_label", $it['tab_label'] ?? '') }}"
                            class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]" placeholder="新會員優惠卷">
                    </div>
                    <div>
                        <label class="block text-xs text-[#615d59] mb-1">Title</label>
                        <input type="text" name="blocks[{{ $index }}][items][{{ $ii }}][title]" value="{{ old("blocks.$index.items.$ii.title", $it['title'] ?? '') }}"
                            class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs text-[#615d59] mb-1">Subtitle</label>
                        <input type="text" name="blocks[{{ $index }}][items][{{ $ii }}][subtitle]" value="{{ old("blocks.$index.items.$ii.subtitle", $it['subtitle'] ?? '') }}"
                            class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
                    </div>
                    <div>
                        <label class="block text-xs text-[#615d59] mb-1">Detail link URL</label>
                        <input type="text" name="blocks[{{ $index }}][items][{{ $ii }}][detail_url]" value="{{ old("blocks.$index.items.$ii.detail_url", $it['detail_url'] ?? '') }}"
                            class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
                    </div>
                    <div>
                        <label class="block text-xs text-[#615d59] mb-1">Collect button label</label>
                        <input type="text" name="blocks[{{ $index }}][items][{{ $ii }}][button_label]" value="{{ old("blocks.$index.items.$ii.button_label", $it['button_label'] ?? '領取') }}"
                            class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <p class="text-xs text-[#a39e98] {{ count($items) ? 'hidden' : '' }}" data-promo-items-empty-hint>No vouchers yet.</p>
    <button type="button" data-promo-add-item data-promo-item-kind="voucher_strip"
        class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[rgba(0,0,0,0.95)] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        <i class="fas fa-plus mr-2"></i> Add voucher
    </button>
</div>
