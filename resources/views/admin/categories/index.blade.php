@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', ['items' => [['label' => 'Categories']]])
    <div class="flex gap-6 mt-4">
    {{-- Main: category tree --}}
    <div class="flex-1 min-w-0">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Categories</h1>
                <p class="text-sm text-gray-500 mt-0.5">Parent categories with sub-categories (機種), groups and filter options. Shop listing tabs: max {{ \App\Services\Admin\CategoryService::MAX_SHOP_LISTING_TABS }} active roots.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="shrink-0 px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-700">New category</a>
        </div>

        {{-- Parent → sub list (sortable) --}}
        <div id="sortable-categories" class="border border-gray-200 rounded-lg divide-y divide-gray-100 overflow-hidden bg-white">
        @forelse($categories as $index => $parent)
            @php
                $parentGroupsCount = $parent->categoryGroups->count();
                $parentOptionsCount = $parent->categoryGroups->sum(fn ($g) => $g->filterOptions->count());
                $parentSubCount = $parent->children->count();
            @endphp
            <div class="category-sortable-item" data-id="{{ $parent->id }}">
            {{-- Parent row: sort column + groups & options belong to parent --}}
            <div class="flex items-center justify-between gap-4 px-4 py-3 bg-gray-50/80 hover:bg-gray-50">
                <div class="flex items-center gap-3 min-w-0">
                    {{-- Sort column: drag handle --}}
                    <div class="category-drag-handle flex items-center shrink-0 cursor-grab active:cursor-grabbing text-gray-400 hover:text-gray-600" title="Drag to reorder">
                        <i class="fas fa-grip-vertical text-sm"></i>
                    </div>
                    <span class="text-gray-400 shrink-0">
                        <i class="fas fa-folder text-sm"></i>
                    </span>
                    <span class="font-medium text-gray-900 truncate">{{ $parent->label }}</span>
                    @if($parent->is_active)
                        <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Active</span>
                    @else
                        <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">Inactive</span>
                    @endif
                    @if($parent->show_in_shop_listing_tab)
                        <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-[#f2f9ff] text-[#0075de] border border-[#0075de]/20">Listing tab</span>
                    @endif
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.categories.listing-page.edit', $parent) }}" class="inline-flex items-center px-3 py-1.5 text-sm text-[#0075de] border border-[#0075de]/25 bg-[#f2f9ff] rounded-md hover:bg-[#e6f3ff]">Listing page</a>
                    <a href="{{ route('admin.categories.edit', $parent) }}" class="inline-flex items-center px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-md hover:bg-gray-100">Edit</a>
                </div>
            </div>
            {{-- Expand: parent's groups/options (accordion) + sub-categories list --}}
            <details class="group/parent border-t border-gray-100">
                <summary class="flex items-center gap-2 px-4 py-2 pl-12 cursor-pointer list-none hover:bg-gray-50/50 text-sm text-gray-600 [&::-webkit-details-marker]:hidden">
                    <span class="shrink-0 transition-transform group-open/parent:rotate-90"><i class="fas fa-chevron-right text-xs"></i></span>
                    <span>{{ $parentSubCount }} sub-categories, {{ $parentGroupsCount }} groups, {{ $parentOptionsCount }} options</span>
                </summary>
                <div class="bg-gray-50/50 border-t border-gray-100">
                    {{-- Sub-categories (no groups; they belong to parent) --}}
                    <div class="px-4 py-3 pl-16 border-t border-gray-100">
                        <p class="text-xs font-medium text-gray-500 mb-2">Sub-categories</p>
                        @if($parent->children->isEmpty())
                        <p class="text-sm text-gray-500">No sub-categories.</p>
                        @else
                        <ul class="space-y-1">
                            @foreach($parent->children as $child)
                            <li class="flex items-center justify-between gap-4 py-1.5">
                                <span class="text-gray-700">{{ $child->label }}</span>
                                <div class="flex items-center gap-3">
                                    @if($child->is_active)
                                    <span
                                        class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Active</span>
                                    @else
                                    <span
                                        class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">Inactive</span>
                                    @endif
                                    <span class="text-xs text-gray-500">{{ $child->shops_count }} shops</span>
                                    <a href="{{ route('admin.categories.edit', $child) }}"
                                        class="text-sm text-gray-600 hover:text-gray-800">Edit</a>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                    {{-- Parent's groups & filter options (accordion) --}}
                    <div class="px-4 pt-3 pb-2 pl-16">
                        <p class="text-xs font-medium text-gray-500 mb-2">Groups & filter options</p>
                        @if($parent->categoryGroups->isEmpty())
                            <p class="text-sm text-gray-500">No groups. Edit this category to add groups and options.</p>
                        @else
                            @foreach($parent->categoryGroups as $group)
                                <details class="group/grp border border-gray-200 rounded-md mb-2 bg-white overflow-hidden">
                                    <summary class="flex items-center gap-2 px-3 py-2 cursor-pointer list-none hover:bg-gray-50 text-sm [&::-webkit-details-marker]:hidden">
                                        <span class="text-gray-500 shrink-0 transition-transform group-open/grp:rotate-90"><i class="fas fa-chevron-right text-xs"></i></span>
                                        <span class="font-medium text-gray-700">{{ $group->label }}</span>
                                        <span class="text-gray-400">({{ $group->filterOptions->count() }} options)</span>
                                    </summary>
                                    <div class="px-3 pb-3 pt-1 border-t border-gray-100">
                                        @if($group->filterOptions->isEmpty())
                                            <p class="text-xs text-gray-400">No options</p>
                                        @else
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach($group->filterOptions as $opt)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-xs bg-gray-50 border border-gray-200 text-gray-600">{{ $opt->label }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </details>
                            @endforeach
                        @endif
                    </div>
                </div>
            </details>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-gray-500 text-sm">
                No categories yet. Add a category to get started.
            </div>
        @endforelse
        </div>

        @if($categories->hasPages())
            <div class="mt-4 flex justify-center">
                {{ $categories->links('pagination.custom') }}
            </div>
        @endif
    </div>

    {{-- Right: category stats --}}
    <aside class="w-72 shrink-0 space-y-4">
        <div class="border border-gray-200 rounded-lg bg-white overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-800">Overview</h2>
            </div>
            <ul class="divide-y divide-gray-100">
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Parent categories</span>
                    <span class="text-sm font-medium text-gray-900">{{ $stats['parent_categories'] ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Sub-categories</span>
                    <span class="text-sm font-medium text-gray-900">{{ $stats['sub_categories'] ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Groups</span>
                    <span class="text-sm font-medium text-gray-900">{{ $stats['groups'] ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Filter options</span>
                    <span class="text-sm font-medium text-gray-900">{{ $stats['filter_options'] ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Shops</span>
                    <span class="text-sm font-medium text-gray-900">{{ $stats['shops'] ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Shop listing tabs</span>
                    <span class="text-sm font-medium text-[#0075de]">{{ $stats['shop_listing_tabs'] ?? 0 }} / {{ \App\Services\Admin\CategoryService::MAX_SHOP_LISTING_TABS }}</span>
                </li>
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Active categories</span>
                    <span class="text-sm font-medium text-green-600">{{ $stats['active_categories'] ?? 0 }}</span>
                </li>
            </ul>
        </div>
        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
            <p class="text-xs text-gray-500">Groups and options belong to parent categories. Sub-categories are used as <strong>機種</strong> filters under each listing tab. Enable <strong>Shop listing tab</strong> on root categories (max {{ \App\Services\Admin\CategoryService::MAX_SHOP_LISTING_TABS }}) and drag to reorder tabs.</p>
        </div>
    </aside>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
(function () {
    var container = document.getElementById('sortable-categories');
    if (!container || !container.querySelectorAll('.category-sortable-item').length) return;

    var reorderUrl = @json(route('admin.categories.reorder'));
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    new Sortable(container, {
        handle: '.category-drag-handle',
        animation: 150,
        ghostClass: 'opacity-50',
        dragClass: 'bg-gray-100',
        onEnd: function (evt) {
            var items = container.querySelectorAll('.category-sortable-item');
            var order = Array.prototype.map.call(items, function (el) { return parseInt(el.getAttribute('data-id'), 10); });
            fetch(reorderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ order: order })
            })
            .then(function (r) { return r.json(); })
            .then(function (data) { if (data.success) { /* order saved */ } })
            .catch(function () {
                evt.target.sortable.option('disabled', false);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to save order.' });
                } else {
                    alert('Failed to save order.');
                }
            });
        }
    });
})();
</script>
@endpush
