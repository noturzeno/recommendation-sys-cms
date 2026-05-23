@php
    $section = is_array($section ?? null) ? $section : [];
@endphp

<div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
    <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">至 Top 排行榜</h2>
    <p class="text-sm text-[#615d59] mb-6">Section header only. Top 3 shops per listing tab category are resolved at API time: manual overrides from category listing page admin, otherwise last-30-day shop detail views.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Section title</label>
            <input type="text" name="top_ranking_section[title]" maxlength="512"
                value="{{ old('top_ranking_section.title', $section['title'] ?? '') }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Subtitle</label>
            <textarea name="top_ranking_section[subtitle]" rows="2" maxlength="512"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">{{ old('top_ranking_section.subtitle', $section['subtitle'] ?? '') }}</textarea>
        </div>
    </div>

    <div class="rounded-lg border border-[#0075de]/20 bg-[#f2f9ff] p-4 text-sm text-[#615d59]">
        <p class="font-semibold text-[rgba(0,0,0,0.95)] mb-2">Manual top rankings</p>
        <p class="mb-2">To pin specific shops per category, open each root category’s <strong>Listing page</strong> settings and configure top rankings there.</p>
        <a href="{{ route('admin.categories.index') }}" class="inline-flex text-sm font-semibold text-[#0075de] hover:underline">Manage categories →</a>
    </div>
</div>
