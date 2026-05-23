@php
    $b = is_array($block) ? $block : [];
@endphp
<div class="space-y-3">
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Title</label>
        <input type="text" name="blocks[{{ $index }}][title]" value="{{ old("blocks.$index.title", $b['title'] ?? '') }}" required
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Subtitle</label>
        <input type="text" name="blocks[{{ $index }}][subtitle]" value="{{ old("blocks.$index.subtitle", $b['subtitle'] ?? '') }}"
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">CTA label</label>
            <input type="text" name="blocks[{{ $index }}][cta_label]" value="{{ old("blocks.$index.cta_label", $b['cta_label'] ?? '') }}"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        </div>
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">CTA URL</label>
            <input type="text" name="blocks[{{ $index }}][cta_url]" value="{{ old("blocks.$index.cta_url", $b['cta_url'] ?? '') }}"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        </div>
    </div>
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Alt text (images)</label>
        <input type="text" name="blocks[{{ $index }}][alt_text]" value="{{ old("blocks.$index.alt_text", $b['alt_text'] ?? '') }}"
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        @foreach(['image_desktop' => 'Desktop image', 'image_tablet' => 'Tablet image', 'image_mobile' => 'Mobile image'] as $field => $labelText)
            @include('admin.promotion_landings.partials.lfm_image_field', [
                'name' => "blocks[{$index}][{$field}]",
                'label' => $labelText,
                'value' => old("blocks.$index.$field", $b[$field] ?? ''),
            ])
        @endforeach
    </div>
</div>
