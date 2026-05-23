@php
    $b = is_array($block) ? $block : [];
@endphp
<div class="space-y-3">
    @include('admin.promotion_landings.partials.lfm_image_field', [
        'name' => "blocks[{$index}][image]",
        'label' => 'Image (required)',
        'value' => old("blocks.$index.image", $b['image'] ?? ''),
        'required' => true,
    ])
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Link URL</label>
        <input type="text" name="blocks[{{ $index }}][link_url]" value="{{ old("blocks.$index.link_url", $b['link_url'] ?? '') }}"
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Alt text</label>
        <input type="text" name="blocks[{{ $index }}][alt_text]" value="{{ old("blocks.$index.alt_text", $b['alt_text'] ?? '') }}"
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
</div>
