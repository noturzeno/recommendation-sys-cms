@php
    $sectionKey = $sectionKey ?? 'info_section';
    $section = is_array($section ?? null) ? $section : [];
    $pinnedIds = old($sectionKey.'.pinned_post_ids', $section['pinned_post_ids'] ?? []);
    if (! is_array($pinnedIds)) {
        $pinnedIds = [];
    }
    $pinnedIds = array_values(array_filter(array_map('intval', $pinnedIds)));
    if (count($pinnedIds) === 0) {
        $pinnedIds = [''];
    }
    $listId = str_replace('_', '-', $sectionKey).'-pinned-list';
@endphp

<div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
    <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">{{ $heading ?? 'Blog section' }}</h2>
    <p class="text-sm text-[#615d59] mb-6">{{ $description ?? 'Configure blog cards for this homepage section.' }}</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Section title</label>
            <input type="text" name="{{ $sectionKey }}[title]" maxlength="512"
                value="{{ old($sectionKey.'.title', $section['title'] ?? '') }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Subtitle</label>
            <textarea name="{{ $sectionKey }}[subtitle]" rows="2" maxlength="512"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">{{ old($sectionKey.'.subtitle', $section['subtitle'] ?? '') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-[#31302e] mb-1">See more label</label>
            <input type="text" name="{{ $sectionKey }}[see_more_label]" maxlength="120"
                value="{{ old($sectionKey.'.see_more_label', $section['see_more_label'] ?? '查看更多') }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
        <div>
            <label class="block text-sm font-medium text-[#31302e] mb-1">See more URL</label>
            <input type="text" name="{{ $sectionKey }}[see_more_url]" maxlength="2048"
                value="{{ old($sectionKey.'.see_more_url', $section['see_more_url'] ?? '/blog') }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
        <div>
            <label class="block text-sm font-medium text-[#31302e] mb-1">Blog category filter (optional)</label>
            <select name="{{ $sectionKey }}[blog_category_id]" class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
                <option value="">— All published posts —</option>
                @foreach($blogCategories as $cat)
                    <option value="{{ $cat->id }}" @selected((int) old($sectionKey.'.blog_category_id', $section['blog_category_id'] ?? 0) === (int) $cat->id)>
                        {{ $cat->name_en }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-[#31302e] mb-1">Limit (when not pinned)</label>
            <input type="number" name="{{ $sectionKey }}[limit]" min="1" max="24"
                value="{{ old($sectionKey.'.limit', $section['limit'] ?? 12) }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
    </div>

    <div class="border-t border-black/10 pt-4">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Pinned posts (optional)</h3>
                <p class="text-xs text-[#615d59]">When set, only these posts appear (in order). Leave empty to use category filter + limit.</p>
            </div>
        </div>
        <div id="{{ $listId }}" class="space-y-2" data-blog-pinned-list data-section-key="{{ $sectionKey }}">
            @foreach($pinnedIds as $idx => $postId)
                <div class="blog-pinned-row flex flex-wrap gap-2 items-center" data-blog-pinned-row>
                    <span class="text-xs text-[#615d59] w-8 shrink-0 blog-pinned-index">{{ $loop->iteration }}.</span>
                    <select name="{{ $sectionKey }}[pinned_post_ids][]" data-blog-pinned-field="pinned_post_ids"
                        class="flex-1 min-w-[12rem] px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
                        <option value="">— Select post —</option>
                        @foreach($blogPosts as $post)
                            @php $postTitle = $post->title_tc ?: $post->title_en; @endphp
                            <option value="{{ $post->id }}" @selected((int) $postId === (int) $post->id)>{{ $postTitle }}</option>
                        @endforeach
                    </select>
                    <button type="button" class="blog-pinned-move-up px-2 py-1 text-xs rounded border border-black/10 bg-white">Up</button>
                    <button type="button" class="blog-pinned-move-down px-2 py-1 text-xs rounded border border-black/10 bg-white">Down</button>
                    <button type="button" class="blog-pinned-remove px-2 py-1 text-xs rounded border border-red-200 text-red-700 bg-white">Remove</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="blog-pinned-add mt-3 px-3 py-1.5 text-sm font-semibold rounded-md border border-black/10 bg-white text-[#0075de] hover:bg-[#f2f9ff]"
            data-blog-pinned-add data-list-id="{{ $listId }}" data-section-key="{{ $sectionKey }}">+ Add pinned post</button>
    </div>
</div>
