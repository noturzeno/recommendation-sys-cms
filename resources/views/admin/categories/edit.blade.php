@extends('admin.layouts.app')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', ['items' => [['label' => 'Categories', 'url' => route('admin.categories.index')], ['label' => 'Edit: ' . $category->label]]])
    <div class="flex gap-6 mt-4">
    {{-- Main form --}}
    <div class="flex-1 min-w-0 max-w-4xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Edit Category</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $category->label }}</p>
        </div>
        <div class="flex flex-col items-end gap-1 shrink-0">
            @if($category->parent_id === null)
                <a href="{{ route('admin.categories.listing-page.edit', $category) }}" class="text-sm font-semibold text-[#0075de] hover:underline">Listing page settings →</a>
            @endif
            <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Back to list</a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-md">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 p-3 text-sm text-red-700 bg-red-50 border border-red-200 rounded-md">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-8" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Category --}}
        <div class="border border-gray-200 rounded-lg p-4 bg-white">
            <h2 class="text-sm font-medium text-gray-700 mb-4">Category</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="parent_id" class="block text-xs font-medium text-gray-500 mb-1">Parent (optional)</label>
                    <select id="parent_id" name="parent_id" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
                        <option value="">— None (root) —</option>
                        @foreach($formData['parent_categories'] ?? [] as $p)
                            @if($p->id !== $category->id)
                                <option value="{{ $p->id }}" {{ old('parent_id', $category->parent_id) == $p->id ? 'selected' : '' }}>{{ $p->label }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="label" class="block text-xs font-medium text-gray-500 mb-1">Name <span class="text-red-500">*</span></label>
                    <input type="text" id="label" name="label" value="{{ old('label', $category->label) }}" required
                        class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
                </div>
                @include('admin.categories.partials.shop-listing-taxonomy-fields', ['category' => $category])
                <div class="md:col-span-2">
                    @php
                        $thumbUrl = old('thumbnail_url', $category->thumbnail_url);
                        if ($thumbUrl && !str_starts_with($thumbUrl, 'http') && !str_starts_with($thumbUrl, '/')) {
                            $thumbUrl = asset('storage/' . $thumbUrl);
                        }
                    @endphp
                    @include('admin.categories.partials.thumbnail-upload', ['name' => 'thumbnail', 'existingUrl' => $thumbUrl, 'label' => 'Thumbnail (optional)'])
                </div>
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                        class="form-checkbox-admin">
                    <label for="is_active" class="text-sm text-gray-600">Active</label>
                </div>
            </div>
        </div>

        {{-- Groups & options (only for parent categories; sub-categories do not have groups) --}}
        <div class="border border-gray-200 rounded-lg p-4 bg-white">
            <h2 class="text-sm font-medium text-gray-700 mb-4">Groups & filter options</h2>
            @if($category->parent_id === null)
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs text-gray-500">Groups and options belong to this parent category.</span>
                <button type="button" id="add-group" class="text-sm px-3 py-1.5 border border-gray-200 rounded-md hover:bg-gray-50">+ Add group</button>
            </div>
            <div id="groups-container" class="space-y-6">
                @php
                    $groupsForEdit = $groupsForEdit ?? $category->categoryGroups->values()->all();
                @endphp
                @forelse($groupsForEdit as $gIndex => $groupData)
                    @php
                        $group = is_object($groupData) ? $groupData : null;
                        $options = $group ? $group->filterOptions->all() : (isset($groupData['options']) ? $groupData['options'] : []);
                    @endphp
                    <div class="group-block border border-gray-100 rounded-lg p-4 bg-gray-50/50 transition-shadow" data-index="{{ $gIndex }}">
                        @if($group)
                            <input type="hidden" name="groups[{{ $gIndex }}][id]" value="{{ $group->id }}">
                        @elseif(isset($groupData['id']))
                            <input type="hidden" name="groups[{{ $gIndex }}][id]" value="{{ $groupData['id'] }}">
                        @endif
                        <input type="hidden" name="groups[{{ $gIndex }}][sort_order]" value="{{ $gIndex }}" class="group-sort-order">
                        <div class="flex items-start justify-between gap-4 mb-3">
                            <div class="group-drag-handle shrink-0 cursor-grab active:cursor-grabbing flex items-center justify-center w-9 h-10 rounded border border-transparent hover:border-gray-200 hover:bg-gray-100/80 text-gray-400 hover:text-gray-600" title="Drag to reorder">
                                <i class="fas fa-grip-vertical text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0 grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Group name (EN)</label>
                                    <input type="text" name="groups[{{ $gIndex }}][label]" value="{{ old("groups.{$gIndex}.label", $group->label ?? $groupData['label'] ?? '') }}"
                                        class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
                                        placeholder="e.g. Location">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Group name (TC)</label>
                                    <input type="text" name="groups[{{ $gIndex }}][label_tc]" value="{{ old("groups.{$gIndex}.label_tc", $group->label_tc ?? $groupData['label_tc'] ?? '') }}"
                                        class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
                                        placeholder="e.g. 地點">
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <label class="flex items-center gap-1 text-sm text-gray-600">
                                    <input type="hidden" name="groups[{{ $gIndex }}][is_active]" value="0">
                                    <input type="checkbox" name="groups[{{ $gIndex }}][is_active]" value="1" {{ old("groups.{$gIndex}.is_active", $group->is_active ?? ($groupData['is_active'] ?? true)) ? 'checked' : '' }} class="form-checkbox-admin">
                                    Active
                                </label>
                                <button type="button" class="remove-group text-gray-400 hover:text-red-600 p-1" title="Remove group">×</button>
                            </div>
                        </div>
                        <div class="options-list pl-2 border-l-2 border-gray-200 space-y-2">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-gray-500">Options</span>
                                <button type="button" class="add-option text-xs px-2 py-1 border border-gray-200 rounded hover:bg-gray-100">+ Option</button>
                            </div>
                            <div class="option-rows space-y-2">
                                @forelse($options as $oIndex => $optData)
                                    @php
                                        $opt = is_object($optData) ? $optData : null;
                                        $optId = $opt ? $opt->id : ($optData['id'] ?? null);
                                        $optLabel = $opt ? $opt->label : ($optData['label'] ?? '');
                                        $optActive = $opt ? $opt->is_active : ($optData['is_active'] ?? true);
                                    @endphp
                                    <div class="option-row flex gap-2 items-center">
                                        <div class="option-drag-handle shrink-0 cursor-grab active:cursor-grabbing flex items-center justify-center w-7 h-8 rounded border border-transparent hover:border-gray-200 hover:bg-gray-100/80 text-gray-400 hover:text-gray-600" title="Drag to reorder">
                                            <i class="fas fa-grip-vertical text-xs"></i>
                                        </div>
                                        @if($optId)
                                            <input type="hidden" name="groups[{{ $gIndex }}][options][{{ $oIndex }}][id]" value="{{ $optId }}">
                                        @endif
                                        <input type="hidden" name="groups[{{ $gIndex }}][options][{{ $oIndex }}][sort_order]" value="{{ old("groups.{$gIndex}.options.{$oIndex}.sort_order", $opt->sort_order ?? $optData['sort_order'] ?? $oIndex) }}" class="option-sort-order">
                                        <input type="text" name="groups[{{ $gIndex }}][options][{{ $oIndex }}][label]" value="{{ old("groups.{$gIndex}.options.{$oIndex}.label", $optLabel) }}"
                                            class="flex-1 min-w-[8rem] px-3 py-1.5 text-sm border border-gray-200 rounded-md"
                                            placeholder="Option label (EN)">
                                        <input type="text" name="groups[{{ $gIndex }}][options][{{ $oIndex }}][label_tc]" value="{{ old("groups.{$gIndex}.options.{$oIndex}.label_tc", $opt ? $opt->label_tc : ($optData['label_tc'] ?? '')) }}"
                                            class="flex-1 min-w-[8rem] px-3 py-1.5 text-sm border border-gray-200 rounded-md"
                                            placeholder="TC label">
                                        <input type="text" name="groups[{{ $gIndex }}][options][{{ $oIndex }}][thumbnail_url]" value="{{ old("groups.{$gIndex}.options.{$oIndex}.thumbnail_url", $opt ? $opt->thumbnail_url : ($optData['thumbnail_url'] ?? '')) }}"
                                            class="w-40 px-2 py-1.5 text-xs border border-gray-200 rounded-md font-mono"
                                            placeholder="Icon URL (optional)" title="Filter option icon">
                                        <input type="hidden" name="groups[{{ $gIndex }}][options][{{ $oIndex }}][is_active]" value="0">
                                        <input type="checkbox" name="groups[{{ $gIndex }}][options][{{ $oIndex }}][is_active]" value="1" {{ old("groups.{$gIndex}.options.{$oIndex}.is_active", $optActive) ? 'checked' : '' }} class="form-checkbox-admin" title="Active">
                                        <button type="button" class="remove-option text-gray-400 hover:text-red-600 shrink-0">×</button>
                                    </div>
                                @empty
                                    <div class="option-row flex gap-2 items-center">
                                        <div class="option-drag-handle shrink-0 cursor-grab active:cursor-grabbing flex items-center justify-center w-7 h-8 rounded border border-transparent hover:border-gray-200 hover:bg-gray-100/80 text-gray-400 hover:text-gray-600" title="Drag to reorder">
                                            <i class="fas fa-grip-vertical text-xs"></i>
                                        </div>
                                        <input type="hidden" name="groups[{{ $gIndex }}][options][0][sort_order]" value="0" class="option-sort-order">
                                        <input type="text" name="groups[{{ $gIndex }}][options][0][label]" value="{{ old("groups.{$gIndex}.options.0.label") }}"
                                            class="flex-1 px-3 py-1.5 text-sm border border-gray-200 rounded-md"
                                            placeholder="Option label">
                                        <input type="hidden" name="groups[{{ $gIndex }}][options][0][is_active]" value="0">
                                        <input type="checkbox" name="groups[{{ $gIndex }}][options][0][is_active]" value="1" checked class="form-checkbox-admin" title="Active">
                                        <button type="button" class="remove-option text-gray-400 hover:text-red-600 shrink-0">×</button>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- One empty group when category has none --}}
                    <div class="group-block border border-gray-100 rounded-lg p-4 bg-gray-50/50 transition-shadow" data-index="0">
                        <input type="hidden" name="groups[0][sort_order]" value="0" class="group-sort-order">
                        <div class="flex items-start justify-between gap-4 mb-3">
                            <div class="group-drag-handle shrink-0 cursor-grab active:cursor-grabbing flex items-center justify-center w-9 h-10 rounded border border-transparent hover:border-gray-200 hover:bg-gray-100/80 text-gray-400 hover:text-gray-600" title="Drag to reorder">
                                <i class="fas fa-grip-vertical text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Group name</label>
                                <input type="text" name="groups[0][label]" value="{{ old('groups.0.label') }}"
                                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md"
                                    placeholder="e.g. Amenities">
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <label class="flex items-center gap-1 text-sm text-gray-600">
                                    <input type="hidden" name="groups[0][is_active]" value="0">
                                    <input type="checkbox" name="groups[0][is_active]" value="1" checked class="form-checkbox-admin">
                                    Active
                                </label>
                                <button type="button" class="remove-group text-gray-400 hover:text-red-600 p-1">×</button>
                            </div>
                        </div>
                        <div class="options-list pl-2 border-l-2 border-gray-200 space-y-2">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-gray-500">Options</span>
                                <button type="button" class="add-option text-xs px-2 py-1 border border-gray-200 rounded hover:bg-gray-100">+ Option</button>
                            </div>
                            <div class="option-rows space-y-2">
                                <div class="option-row flex gap-2 items-center">
                                    <div class="option-drag-handle shrink-0 cursor-grab active:cursor-grabbing flex items-center justify-center w-7 h-8 rounded border border-transparent hover:border-gray-200 hover:bg-gray-100/80 text-gray-400 hover:text-gray-600" title="Drag to reorder">
                                        <i class="fas fa-grip-vertical text-xs"></i>
                                    </div>
                                    <input type="hidden" name="groups[0][options][0][sort_order]" value="0" class="option-sort-order">
                                    <input type="text" name="groups[0][options][0][label]" value="{{ old('groups.0.options.0.label') }}"
                                        class="flex-1 px-3 py-1.5 text-sm border border-gray-200 rounded-md"
                                        placeholder="Option label">
                                    <input type="hidden" name="groups[0][options][0][is_active]" value="0">
                                    <input type="checkbox" name="groups[0][options][0][is_active]" value="1" checked class="form-checkbox-admin">
                                    <button type="button" class="remove-option text-gray-400 hover:text-red-600 shrink-0">×</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            @else
            <p class="text-sm text-gray-500">Groups and filter options are set on the parent category. Edit the parent to manage groups and options.</p>
            @endif
        </div>

        <div class="flex gap-3 flex-wrap">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-700">Update</button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-md hover:bg-gray-50">Cancel</a>
            <button type="button" id="open-delete-modal" class="px-4 py-2 text-sm font-medium text-red-600 border border-red-200 rounded-md hover:bg-red-50 ml-auto">Delete category</button>
        </div>
    </form>
    </div>

    {{-- Delete confirmation modal --}}
    <div id="delete-category-modal" class="admin-modal-overlay z-50 hidden overflow-y-auto" aria-modal="true" role="dialog">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="admin-system-card relative max-w-md w-full overflow-hidden">
                <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa]">
                    <h3 class="text-base font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Delete category?</h3>
                </div>
                <div class="p-6 bg-white">
                    <p class="text-sm font-medium text-[#615d59] mb-4">This cannot be undone. Type the category name <strong class="text-[rgba(0,0,0,0.95)]">{{ $category->label }}</strong> below to confirm.</p>
                    <input type="hidden" id="delete-expected-name" value="{{ e($category->label) }}">
                    <input type="text" id="delete-confirm-name" value="" placeholder="Type category name" autocomplete="off"
                        class="w-full px-3 py-2 text-sm border border-black/10 rounded-[8px] focus:ring-2 focus:ring-[#097fe8]/30 focus:border-[#097fe8] mb-4">
                    <div class="flex justify-end gap-3">
                        <button type="button" id="delete-modal-cancel" class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">Cancel</button>
                        <form id="delete-category-form" action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" id="delete-modal-confirm" disabled class="px-4 py-2.5 text-sm font-semibold text-white bg-red-600 border border-transparent rounded-[8px] hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right sidebar: overview & related --}}
    <aside class="w-72 shrink-0 space-y-4">
        <div class="border border-gray-200 rounded-lg bg-white overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-800">Overview</h2>
            </div>
            <ul class="divide-y divide-gray-100">
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Type</span>
                    <span class="text-sm font-medium text-gray-900">{{ $category->parent_id === null ? 'Parent' : 'Sub-category' }}</span>
                </li>
                @if($category->parent_id === null)
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Groups</span>
                    <span class="text-sm font-medium text-gray-900">{{ $sidebar['groups_count'] ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Filter options</span>
                    <span class="text-sm font-medium text-gray-900">{{ $sidebar['options_count'] ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Sub-categories</span>
                    <span class="text-sm font-medium text-gray-900">{{ $sidebar['sub_categories_count'] ?? 0 }}</span>
                </li>
                @else
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Parent</span>
                    @if($category->parent)
                    <a href="{{ route('admin.categories.edit', $category->parent) }}" class="text-sm font-medium text-gray-800 hover:underline">{{ $category->parent->label }}</a>
                    @else
                    <span class="text-sm text-gray-500">—</span>
                    @endif
                </li>
                @endif
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Shops</span>
                    <span class="text-sm font-medium text-gray-900">{{ $sidebar['shops_count'] ?? 0 }}</span>
                </li>
            </ul>
        </div>

        @if($category->parent_id === null)
        <div class="border border-gray-200 rounded-lg bg-white overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50 flex items-center justify-between gap-2">
                <h2 class="text-sm font-semibold text-gray-800">Sub-categories</h2>
                <a href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}" class="text-xs px-2 py-1.5 font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-200 rounded-md shrink-0">+ Add sub-category</a>
            </div>
            @if($category->children->isEmpty())
            <p class="px-4 py-3 text-sm text-gray-500">No sub-categories yet.</p>
            @else
            <ul class="divide-y divide-gray-100">
                @foreach($category->children as $child)
                <li class="flex items-center justify-between px-4 py-2.5">
                    <span class="text-sm text-gray-700 truncate">{{ $child->label }}</span>
                    <a href="{{ route('admin.categories.edit', $child) }}" class="text-xs text-gray-500 hover:text-gray-700 shrink-0">Edit</a>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
        @endif

        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
            <p class="text-xs text-gray-500">Groups and filter options are only available on parent categories. Sub-categories inherit the parent’s filters.</p>
        </div>
    </aside>
    </div>
</div>

@push('scripts')
<script>
(function() {
    var deleteModal = document.getElementById('delete-category-modal');
    var openDeleteBtn = document.getElementById('open-delete-modal');
    var deleteConfirmInput = document.getElementById('delete-confirm-name');
    var deleteExpectedInput = document.getElementById('delete-expected-name');
    var deleteConfirmBtn = document.getElementById('delete-modal-confirm');
    var deleteCancelBtn = document.getElementById('delete-modal-cancel');

    if (openDeleteBtn && deleteModal) {
        openDeleteBtn.addEventListener('click', function() {
            deleteModal.classList.remove('hidden');
            deleteConfirmInput.value = '';
            deleteConfirmBtn.disabled = true;
            deleteConfirmInput.focus();
        });
        function closeDeleteModal() {
            deleteModal.classList.add('hidden');
            deleteConfirmInput.value = '';
            deleteConfirmBtn.disabled = true;
        }
        if (deleteCancelBtn) deleteCancelBtn.addEventListener('click', closeDeleteModal);
        deleteModal.addEventListener('click', function(e) {
            if (!e.target.closest('.admin-system-card')) closeDeleteModal();
        });
        if (deleteConfirmInput && deleteExpectedInput && deleteConfirmBtn) {
            deleteConfirmInput.addEventListener('input', function() {
                var expected = deleteExpectedInput.value;
                deleteConfirmBtn.disabled = this.value !== expected;
            });
        }
    }

    const container = document.getElementById('groups-container');
    const addGroupBtn = document.getElementById('add-group');
    if (!container || !addGroupBtn) return;

    let draggedBlock = null;

    function reindexGroups() {
        var blocks = container.querySelectorAll('.group-block');
        blocks.forEach(function(block, i) {
            block.dataset.index = i;
            block.querySelectorAll('.group-sort-order').forEach(function(el) { el.value = i; });
            block.querySelectorAll('[name]').forEach(function(el) {
                if (el.name && el.name.indexOf('groups[') === 0)
                    el.name = el.name.replace(/^groups\[\d+\]/, 'groups[' + i + ']');
            });
        });
    }

    function attachDrag(block) {
        var handle = block.querySelector('.group-drag-handle');
        if (!handle) return;
        handle.setAttribute('draggable', 'true');
        handle.addEventListener('dragstart', function(ev) {
            draggedBlock = block;
            ev.dataTransfer.effectAllowed = 'move';
            ev.dataTransfer.setData('text/plain', '');
            try { ev.dataTransfer.setDragImage(block, 0, 0); } catch (_) {}
            block.classList.add('opacity-50');
        });
        handle.addEventListener('dragend', function() {
            block.classList.remove('opacity-50');
            draggedBlock = null;
        });
        block.addEventListener('dragover', function(ev) {
            ev.preventDefault();
            if (draggedBlock && draggedBlock !== block) ev.dataTransfer.dropEffect = 'move';
        });
        block.addEventListener('drop', function(ev) {
            ev.preventDefault();
            if (draggedBlock && draggedBlock !== block) {
                container.insertBefore(draggedBlock, block);
                reindexGroups();
            }
        });
    }

    container.querySelectorAll('.group-block').forEach(attachDrag);

    var draggedOptionRow = null;

    function reindexOptions(optionRowsEl) {
        var groupBlock = optionRowsEl.closest('.group-block');
        var gIdx = groupBlock ? groupBlock.dataset.index : '0';
        var rows = optionRowsEl.querySelectorAll('.option-row');
        rows.forEach(function(row, i) {
            row.querySelectorAll('[name]').forEach(function(el) {
                if (el.name && el.name.indexOf('options][') !== -1) {
                    el.name = el.name.replace(/options\]\[\d+\]/, 'options][' + i + ']');
                }
            });
            var sortInput = row.querySelector('.option-sort-order');
            if (sortInput) sortInput.value = i;
        });
    }

    function attachOptionDrag(optionRow) {
        var handle = optionRow.querySelector('.option-drag-handle');
        if (!handle) return;
        var optionRows = optionRow.parentElement;
        handle.setAttribute('draggable', 'true');
        handle.addEventListener('dragstart', function(ev) {
            draggedOptionRow = optionRow;
            ev.dataTransfer.effectAllowed = 'move';
            ev.dataTransfer.setData('text/plain', '');
            try { ev.dataTransfer.setDragImage(optionRow, 0, 0); } catch (_) {}
            optionRow.classList.add('opacity-50');
        });
        handle.addEventListener('dragend', function() {
            optionRow.classList.remove('opacity-50');
            draggedOptionRow = null;
        });
        optionRow.addEventListener('dragover', function(ev) {
            ev.preventDefault();
            if (draggedOptionRow && draggedOptionRow !== optionRow && draggedOptionRow.parentElement === optionRows) ev.dataTransfer.dropEffect = 'move';
        });
        optionRow.addEventListener('drop', function(ev) {
            ev.preventDefault();
            if (draggedOptionRow && draggedOptionRow !== optionRow && draggedOptionRow.parentElement === optionRows) {
                optionRows.insertBefore(draggedOptionRow, optionRow);
                reindexOptions(optionRows);
            }
        });
    }

    container.querySelectorAll('.option-row').forEach(attachOptionDrag);

    addGroupBtn.addEventListener('click', function() {
        var firstBlock = container.querySelector('.group-block');
        var clone = firstBlock.cloneNode(true);
        clone.querySelectorAll('input[name*="[id]"]').forEach(function(el) { el.remove(); });
        clone.querySelector('.option-rows').innerHTML = '';
        var optRow = document.createElement('div');
        optRow.className = 'option-row flex gap-2 items-center';
        optRow.innerHTML = '<div class="option-drag-handle shrink-0 cursor-grab active:cursor-grabbing flex items-center justify-center w-7 h-8 rounded border border-transparent hover:border-gray-200 hover:bg-gray-100/80 text-gray-400 hover:text-gray-600" title="Drag to reorder"><i class="fas fa-grip-vertical text-xs"></i></div>' +
            '<input type="hidden" name="groups[0][options][0][sort_order]" value="0" class="option-sort-order">' +
            '<input type="text" name="groups[0][options][0][label]" class="flex-1 min-w-[8rem] px-3 py-1.5 text-sm border border-gray-200 rounded-md" placeholder="Option label (EN)">' +
            '<input type="text" name="groups[0][options][0][label_tc]" class="flex-1 min-w-[8rem] px-3 py-1.5 text-sm border border-gray-200 rounded-md" placeholder="TC label">' +
            '<input type="text" name="groups[0][options][0][thumbnail_url]" class="w-40 px-2 py-1.5 text-xs border border-gray-200 rounded-md font-mono" placeholder="Icon URL (optional)">' +
            '<input type="hidden" name="groups[0][options][0][is_active]" value="0">' +
            '<input type="checkbox" name="groups[0][options][0][is_active]" value="1" checked class="form-checkbox-admin">' +
            '<button type="button" class="remove-option text-gray-400 hover:text-red-600 shrink-0">×</button>';
        clone.querySelector('.option-rows').appendChild(optRow);
        container.appendChild(clone);
        reindexGroups();
        attachDrag(container.querySelectorAll('.group-block')[container.querySelectorAll('.group-block').length - 1]);
        attachOptionDrag(optRow);
    });

    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-group')) {
            var block = e.target.closest('.group-block');
            if (container.querySelectorAll('.group-block').length > 1) { block.remove(); reindexGroups(); }
        }
        if (e.target.classList.contains('add-option')) {
            const groupBlock = e.target.closest('.group-block');
            const idx = groupBlock.dataset.index;
            const optionRows = groupBlock.querySelector('.option-rows');
            const optIdx = optionRows.querySelectorAll('.option-row').length;
            const row = document.createElement('div');
            row.className = 'option-row flex gap-2 items-center';
            row.innerHTML = '<div class="option-drag-handle shrink-0 cursor-grab active:cursor-grabbing flex items-center justify-center w-7 h-8 rounded border border-transparent hover:border-gray-200 hover:bg-gray-100/80 text-gray-400 hover:text-gray-600" title="Drag to reorder"><i class="fas fa-grip-vertical text-xs"></i></div>' +
                '<input type="hidden" name="groups[' + idx + '][options][' + optIdx + '][sort_order]" value="' + optIdx + '" class="option-sort-order">' +
                '<input type="text" name="groups[' + idx + '][options][' + optIdx + '][label]" class="flex-1 min-w-[8rem] px-3 py-1.5 text-sm border border-gray-200 rounded-md" placeholder="Option label (EN)">' +
                '<input type="text" name="groups[' + idx + '][options][' + optIdx + '][label_tc]" class="flex-1 min-w-[8rem] px-3 py-1.5 text-sm border border-gray-200 rounded-md" placeholder="TC label">' +
                '<input type="text" name="groups[' + idx + '][options][' + optIdx + '][thumbnail_url]" class="w-40 px-2 py-1.5 text-xs border border-gray-200 rounded-md font-mono" placeholder="Icon URL (optional)">' +
                '<input type="hidden" name="groups[' + idx + '][options][' + optIdx + '][is_active]" value="0">' +
                '<input type="checkbox" name="groups[' + idx + '][options][' + optIdx + '][is_active]" value="1" checked class="form-checkbox-admin">' +
                '<button type="button" class="remove-option text-gray-400 hover:text-red-600 shrink-0">×</button>';
            optionRows.appendChild(row);
            attachOptionDrag(row);
        }
        if (e.target.classList.contains('remove-option')) {
            const row = e.target.closest('.option-row');
            const optionRows = row.parentElement;
            if (optionRows.querySelectorAll('.option-row').length > 1) {
                row.remove();
                reindexOptions(optionRows);
            }
        }
    });
})();
</script>
@endpush
@endsection
