@php $b = is_array($block) ? $block : []; @endphp
<div class="space-y-3">
    <p class="text-xs text-[#a39e98]">Renders the store locator (分店網絡) from shop data on the storefront. Only the section title is editable here.</p>
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Section title</label>
        <input type="text" name="blocks[{{ $index }}][section_title]" value="{{ old("blocks.$index.section_title", $b['section_title'] ?? '分店網絡') }}"
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
</div>
