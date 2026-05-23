@php
    $b = is_array($block) ? $block : [];
    $items = old("blocks.$index.items", $b['items'] ?? []);
    if (! is_array($items)) {
        $items = [];
    }
    $items = array_values($items);
    $max = (int) config('promotion_landing_blocks.max_items.media_grid', 50);
    $layout = old("blocks.$index.layout", $b['layout'] ?? 'grid');
@endphp
<div class="space-y-3">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Section title</label>
            <input type="text" name="blocks[{{ $index }}][section_title]" value="{{ old("blocks.$index.section_title", $b['section_title'] ?? '') }}" required
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        </div>
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Display</label>
            <select name="blocks[{{ $index }}][layout]"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                <option value="grid" @selected($layout === 'grid')>Image grid</option>
                <option value="carousel" @selected($layout === 'carousel')>Carousel</option>
            </select>
        </div>
    </div>
    <p class="text-xs text-[#a39e98]">Add or remove images as needed (up to {{ $max }} per section).</p>
    <div class="space-y-3" data-promo-items-list data-promo-item-kind="media_grid" data-item-max="{{ $max }}">
        @foreach($items as $ii => $item)
            @php $it = is_array($item) ? $item : []; @endphp
            @if($ii >= $max)
                @break
            @endif
            <div class="border border-black/10 rounded-lg p-3 bg-[#f6f5f4] space-y-3" data-promo-item-row>
                <div class="flex justify-between items-center gap-2">
                    <p class="text-xs font-semibold text-[#615d59]" data-promo-item-label>Image {{ $ii + 1 }}</p>
                    <button type="button" data-promo-remove-item
                        class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 bg-white hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400">
                        Remove
                    </button>
                </div>
                @include('admin.promotion_landings.partials.lfm_image_field', [
                    'name' => "blocks[{$index}][items][{$ii}][image]",
                    'label' => 'Image',
                    'value' => old("blocks.$index.items.$ii.image", $it['image'] ?? ''),
                ])
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs text-[#615d59] mb-1">Caption</label>
                        <input type="text" name="blocks[{{ $index }}][items][{{ $ii }}][caption]" value="{{ old("blocks.$index.items.$ii.caption", $it['caption'] ?? '') }}"
                            class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
                    </div>
                    <div>
                        <label class="block text-xs text-[#615d59] mb-1">Link URL</label>
                        <input type="text" name="blocks[{{ $index }}][items][{{ $ii }}][link_url]" value="{{ old("blocks.$index.items.$ii.link_url", $it['link_url'] ?? '') }}"
                            class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <p class="text-xs text-[#a39e98] {{ count($items) ? 'hidden' : '' }}" data-promo-items-empty-hint>No images yet. Use “Add image” below.</p>
    <button type="button" data-promo-add-item data-promo-item-kind="media_grid"
        class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[rgba(0,0,0,0.95)] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        <i class="fas fa-plus mr-2"></i> Add image
    </button>
</div>
