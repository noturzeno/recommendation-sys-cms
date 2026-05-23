@php
    $b = is_array($block) ? $block : [];
    $items = old("blocks.$index.items", $b['items'] ?? []);
    if (! is_array($items)) { $items = []; }
    $items = array_values($items);
    $max = (int) config('promotion_landing_blocks.max_items.split_content', 12);
@endphp
<div class="space-y-3">
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Section title (optional)</label>
        <input type="text" name="blocks[{{ $index }}][section_title]" value="{{ old("blocks.$index.section_title", $b['section_title'] ?? '') }}"
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
    <p class="text-xs text-[#a39e98]">Alternating text and image rows (Figma split sections).</p>
    <div class="space-y-4" data-promo-items-list data-promo-item-kind="split_content" data-item-max="{{ $max }}">
        @foreach($items as $ii => $item)
            @php $it = is_array($item) ? $item : []; $pos = old("blocks.$index.items.$ii.image_position", $it['image_position'] ?? 'right'); @endphp
            @if($ii >= $max) @break @endif
            <div class="border border-black/10 rounded-lg p-3 bg-[#f6f5f4]" data-promo-item-row>
                <div class="flex justify-between items-center gap-2 mb-2">
                    <p class="text-xs font-semibold text-[#615d59]" data-promo-item-label>Row {{ $ii + 1 }}</p>
                    <button type="button" data-promo-remove-item class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs text-[#615d59] mb-1">Title</label>
                        <input type="text" name="blocks[{{ $index }}][items][{{ $ii }}][title]" value="{{ old("blocks.$index.items.$ii.title", $it['title'] ?? '') }}" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-[#615d59] mb-1">Image position</label>
                        <select name="blocks[{{ $index }}][items][{{ $ii }}][image_position]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm">
                            <option value="left" @selected($pos === 'left')>Image left</option>
                            <option value="right" @selected($pos === 'right')>Image right</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        @include('admin.promotion_landings.partials.lfm_image_field', ['name' => "blocks[{$index}][items][{$ii}][image]", 'label' => 'Image', 'value' => old("blocks.$index.items.$ii.image", $it['image'] ?? '')])
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs text-[#615d59] mb-1">Body</label>
                        <textarea name="blocks[{{ $index }}][items][{{ $ii }}][body]" rows="3" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm">{{ old("blocks.$index.items.$ii.body", $it['body'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-[#615d59] mb-1">CTA label (optional)</label>
                        <input type="text" name="blocks[{{ $index }}][items][{{ $ii }}][cta_label]" value="{{ old("blocks.$index.items.$ii.cta_label", $it['cta_label'] ?? '') }}" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-[#615d59] mb-1">CTA URL (optional)</label>
                        <input type="text" name="blocks[{{ $index }}][items][{{ $ii }}][cta_url]" value="{{ old("blocks.$index.items.$ii.cta_url", $it['cta_url'] ?? '') }}" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm">
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <p class="text-xs text-[#a39e98] {{ count($items) ? 'hidden' : '' }}" data-promo-items-empty-hint>No rows yet.</p>
    <button type="button" data-promo-add-item data-promo-item-kind="split_content" class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold hover:bg-[#f6f5f4]"><i class="fas fa-plus mr-2"></i> Add row</button>
</div>
