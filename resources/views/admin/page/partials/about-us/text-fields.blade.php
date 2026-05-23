@php
    $prefix = $prefix ?? '';
    $title = $title ?? '';
    $subtitle = $subtitle ?? '';
@endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block text-sm font-medium text-[#615d59] mb-1">Section title</label>
        <input type="text" name="{{ $prefix }}[title]" value="{{ $title }}"
            maxlength="200"
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
    <div>
        <label class="block text-sm font-medium text-[#615d59] mb-1">Section subtitle</label>
        <input type="text" name="{{ $prefix }}[subtitle]" value="{{ $subtitle }}"
            maxlength="1000"
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
    </div>
</div>
