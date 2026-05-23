@php
    $b = is_array($block) ? $block : [];
@endphp
<div class="space-y-3">
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Section title (optional)</label>
        <input type="text" name="blocks[{{ $index }}][section_title]" value="{{ old("blocks.$index.section_title", $b['section_title'] ?? '') }}"
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Body content</label>
        <textarea name="blocks[{{ $index }}][body_html]" rows="6" required
            class="js-promo-richtext-editor w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">{{ old("blocks.$index.body_html", $b['body_html'] ?? '') }}</textarea>
        <p class="text-xs text-[#a39e98] mt-1">Use the editor for paragraphs, lists, links, colors, and basic formatting.</p>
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
</div>
