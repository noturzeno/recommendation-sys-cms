@php
    $b = is_array($block) ? $block : [];
@endphp
<div class="space-y-3">
    <p class="text-xs text-[#a39e98]">Headline, intro copy, share control, and primary CTA below the hero (Figma detail header).</p>
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Headline</label>
        <input type="text" name="blocks[{{ $index }}][headline]" value="{{ old("blocks.$index.headline", $b['headline'] ?? '') }}" required
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Intro body</label>
        <textarea name="blocks[{{ $index }}][intro_html]" rows="4" required
            class="js-promo-richtext-editor w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">{{ old("blocks.$index.intro_html", $b['intro_html'] ?? '') }}</textarea>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Primary CTA label</label>
            <input type="text" name="blocks[{{ $index }}][cta_label]" value="{{ old("blocks.$index.cta_label", $b['cta_label'] ?? '') }}"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
                placeholder="按此前往購買">
        </div>
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Primary CTA URL</label>
            <input type="text" name="blocks[{{ $index }}][cta_url]" value="{{ old("blocks.$index.cta_url", $b['cta_url'] ?? '') }}"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        </div>
    </div>
    <label class="inline-flex items-center gap-2 text-xs font-medium text-[#615d59] cursor-pointer">
        <input type="hidden" name="blocks[{{ $index }}][show_share]" value="0">
        <input type="checkbox" name="blocks[{{ $index }}][show_share]" value="1"
            @checked(filter_var(old("blocks.$index.show_share", $b['show_share'] ?? true), FILTER_VALIDATE_BOOLEAN))
            class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]">
        Show share button
    </label>
</div>
