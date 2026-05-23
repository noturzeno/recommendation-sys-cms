@php $b = is_array($block) ? $block : []; @endphp
<div class="space-y-3">
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Section title</label>
        <input type="text" name="blocks[{{ $index }}][section_title]" value="{{ old("blocks.$index.section_title", $b['section_title'] ?? '') }}" required
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Video URL (YouTube, Vimeo, or embed URL)</label>
        <input type="text" name="blocks[{{ $index }}][video_url]" value="{{ old("blocks.$index.video_url", $b['video_url'] ?? '') }}" required
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
    @include('admin.promotion_landings.partials.lfm_image_field', [
        'name' => "blocks[{$index}][poster_image]",
        'label' => 'Poster image (optional)',
        'value' => old("blocks.$index.poster_image", $b['poster_image'] ?? ''),
    ])
</div>
