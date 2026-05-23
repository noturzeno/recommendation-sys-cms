@php
    $section = is_array($section ?? null) ? $section : [];
@endphp

<div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
    <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">優惠劵</h2>
    <p class="text-sm text-[#615d59] mb-6">Section header and see-more link. Coupon cards are resolved automatically from published, non-expired coupons (Admin → Simple coupons).</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Section title</label>
            <input type="text" name="coupons_section[title]" maxlength="512"
                value="{{ old('coupons_section.title', $section['title'] ?? '') }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Subtitle</label>
            <textarea name="coupons_section[subtitle]" rows="2" maxlength="512"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">{{ old('coupons_section.subtitle', $section['subtitle'] ?? '') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-[#31302e] mb-1">See more label</label>
            <input type="text" name="coupons_section[see_more_label]" maxlength="120"
                value="{{ old('coupons_section.see_more_label', $section['see_more_label'] ?? '查看更多') }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
        <div>
            <label class="block text-sm font-medium text-[#31302e] mb-1">See more URL</label>
            <input type="text" name="coupons_section[see_more_url]" maxlength="2048"
                value="{{ old('coupons_section.see_more_url', $section['see_more_url'] ?? '/coupons') }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
    </div>
</div>
