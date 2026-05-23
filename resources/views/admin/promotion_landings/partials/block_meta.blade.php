@php
    $b = is_array($block) ? $block : [];
    $visible = filter_var(old("blocks.$index.visible", $b['visible'] ?? true), FILTER_VALIDATE_BOOLEAN);
    $showCta = filter_var(old("blocks.$index.show_cta", $b['show_cta'] ?? true), FILTER_VALIDATE_BOOLEAN);
@endphp
<div class="flex flex-wrap gap-x-6 gap-y-2 mb-3 pb-3 border-b border-black/10">
    <label class="inline-flex items-center gap-2 text-xs font-medium text-[#615d59] cursor-pointer">
        <input type="hidden" name="blocks[{{ $index }}][visible]" value="0">
        <input type="checkbox" name="blocks[{{ $index }}][visible]" value="1" @checked($visible)
            class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]">
        Show section on site
    </label>
    @if(!empty($showCtaControl))
        <label class="inline-flex items-center gap-2 text-xs font-medium text-[#615d59] cursor-pointer">
            <input type="hidden" name="blocks[{{ $index }}][show_cta]" value="0">
            <input type="checkbox" name="blocks[{{ $index }}][show_cta]" value="1" @checked($showCta)
                class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]">
            Show CTA button
        </label>
    @endif
</div>
