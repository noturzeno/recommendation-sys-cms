@php
    $type = $block['type'] ?? 'hero';
    if (! is_string($type) || ! in_array($type, config('promotion_landing_blocks.types', []), true)) {
        $type = 'hero';
    }
    $type = old("blocks.{$index}.type", $type);
    if (! is_string($type) || ! in_array($type, config('promotion_landing_blocks.types', []), true)) {
        $type = 'hero';
    }
    $blockLabels = config('promotion_landing_blocks.labels', []);
    $blockLabel = $blockLabels[$type] ?? str_replace('_', ' ', $type);
    $showCtaControl = in_array($type, ['hero', 'richtext_cta', 'page_intro'], true);
@endphp
<div class="promo-block border border-black/10 rounded-xl p-4 bg-[#f6f5f4]" data-promo-block>
    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
        <span class="text-xs font-semibold uppercase tracking-wide text-[#615d59]">Block: {{ $blockLabel }}</span>
        <input type="hidden" name="blocks[{{ $index }}][type]" value="{{ $type }}">
        <div class="flex flex-wrap gap-2">
            <button type="button" data-move-up class="text-xs px-2 py-1 rounded border border-black/10 bg-white text-[rgba(0,0,0,0.95)] hover:bg-black/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">Up</button>
            <button type="button" data-move-down class="text-xs px-2 py-1 rounded border border-black/10 bg-white text-[rgba(0,0,0,0.95)] hover:bg-black/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">Down</button>
            <button type="button" data-remove-block class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 bg-white hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400">Remove</button>
        </div>
    </div>
    <div class="promo-block-body bg-white rounded-lg border border-black/10 p-4">
        @include('admin.promotion_landings.partials.block_meta', [
            'index' => $index,
            'block' => $block,
            'showCtaControl' => $showCtaControl,
        ])
        @include('admin.promotion_landings.partials.blocks.'.$type, ['index' => $index, 'block' => $block])
    </div>
</div>
