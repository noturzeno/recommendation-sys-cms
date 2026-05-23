@extends('admin.layouts.app')

@section('title', 'New Category')
@section('page-title', 'New Category')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', ['items' => [['label' => 'Categories', 'url' => route('admin.categories.index')], ['label' => 'New category']]])
    <div class="flex gap-6 mt-4">
    <div class="flex-1 min-w-0 max-w-4xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">New Category</h1>
            <p class="text-sm text-gray-500 mt-0.5">@if(old('parent_id', $preselectedParentId ?? null))Create a sub-category. Groups and options are set on the parent.@else Create a category with groups and filter options.@endif</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Back to list</a>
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

    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-8" enctype="multipart/form-data">
        @csrf

        {{-- Category --}}
        <div class="border border-gray-200 rounded-lg p-4 bg-white">
            <h2 class="text-sm font-medium text-gray-700 mb-4">Category</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="parent_id" class="block text-xs font-medium text-gray-500 mb-1">Parent (optional)</label>
                    <select id="parent_id" name="parent_id" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
                        <option value="">— None (root) —</option>
                        @foreach($formData['parent_categories'] ?? [] as $p)
                            <option value="{{ $p->id }}" {{ old('parent_id', $preselectedParentId ?? null) == $p->id ? 'selected' : '' }}>{{ $p->label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="label" class="block text-xs font-medium text-gray-500 mb-1">Name <span class="text-red-500">*</span></label>
                    <input type="text" id="label" name="label" value="{{ old('label') }}" required
                        class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
                        placeholder="e.g. Food & Dining">
                </div>
                @include('admin.categories.partials.shop-listing-taxonomy-fields', ['preselectedParentId' => $preselectedParentId ?? null])
                <div class="md:col-span-2">
                    @include('admin.categories.partials.thumbnail-upload', ['name' => 'thumbnail', 'existingUrl' => null, 'label' => 'Thumbnail (optional)'])
                </div>
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                        class="form-checkbox-admin">
                    <label for="is_active" class="text-sm text-gray-600">Active</label>
                </div>
            </div>
        </div>

        {{-- Groups & options (only for parent/root categories; sub-categories do not have groups) --}}
        @php $isSubCategory = !empty(old('parent_id', $preselectedParentId ?? null)); @endphp
        <div id="groups-section-wrap" class="{{ $isSubCategory ? 'hidden' : '' }}">
        <div class="border border-gray-200 rounded-lg p-4 bg-white">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-medium text-gray-700">Groups & filter options</h2>
                <button type="button" id="add-group" class="text-sm px-3 py-1.5 border border-gray-200 rounded-md hover:bg-gray-50">+ Add group</button>
            </div>
            <div id="groups-container" class="space-y-6">
                {{-- One initial group --}}
                <div class="group-block border border-gray-100 rounded-lg p-4 bg-gray-50/50 transition-shadow" data-index="0">
                    <input type="hidden" name="groups[0][sort_order]" value="0" class="group-sort-order">
                    <div class="flex items-start justify-between gap-4 mb-3">
                        <div class="group-drag-handle shrink-0 cursor-grab active:cursor-grabbing flex items-center justify-center w-9 h-10 rounded border border-transparent hover:border-gray-200 hover:bg-gray-100/80 text-gray-400 hover:text-gray-600" title="Drag to reorder">
                            <i class="fas fa-grip-vertical text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Group name</label>
                            <input type="text" name="groups[0][label]" value="{{ old('groups.0.label') }}"
                                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
                                placeholder="e.g. Amenities">
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <label class="flex items-center gap-1 text-sm text-gray-600">
                                <input type="hidden" name="groups[0][is_active]" value="0">
                                <input type="checkbox" name="groups[0][is_active]" value="1" {{ old('groups.0.is_active', true) ? 'checked' : '' }} class="form-checkbox-admin">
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
                            <div class="option-row flex gap-2 items-center">
                                <div class="option-drag-handle shrink-0 cursor-grab active:cursor-grabbing flex items-center justify-center w-7 h-8 rounded border border-transparent hover:border-gray-200 hover:bg-gray-100/80 text-gray-400 hover:text-gray-600" title="Drag to reorder">
                                    <i class="fas fa-grip-vertical text-xs"></i>
                                </div>
                                <input type="hidden" name="groups[0][options][0][sort_order]" value="0" class="option-sort-order">
                                <input type="text" name="groups[0][options][0][label]" value="{{ old('groups.0.options.0.label') }}"
                                    class="flex-1 px-3 py-1.5 text-sm border border-gray-200 rounded-md"
                                    placeholder="Option label">
                                <input type="hidden" name="groups[0][options][0][is_active]" value="0">
                                <input type="checkbox" name="groups[0][options][0][is_active]" value="1" {{ old('groups.0.options.0.is_active', true) ? 'checked' : '' }} class="form-checkbox-admin" title="Active">
                                <button type="button" class="remove-option text-gray-400 hover:text-red-600 shrink-0">×</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <div id="subcategory-groups-message" class="border border-gray-200 rounded-lg p-4 bg-white {{ $isSubCategory ? '' : 'hidden' }}">
            <p class="text-sm text-gray-500">Groups and filter options are only for parent categories. This sub-category will use the parent’s groups and options.</p>
        </div>
        <script>
        document.getElementById('parent_id') && document.getElementById('parent_id').addEventListener('change', function() {
            var hasParent = !!this.value;
            var wrap = document.getElementById('groups-section-wrap');
            var msg = document.getElementById('subcategory-groups-message');
            var tabField = document.getElementById('shop-listing-tab-field');
            if (wrap) wrap.classList.toggle('hidden', hasParent);
            if (msg) msg.classList.toggle('hidden', !hasParent);
            if (tabField) tabField.classList.toggle('hidden', hasParent);
        });
        </script>

        <div class="flex gap-3">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-700">Create category</button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-md hover:bg-gray-50">Cancel</a>
        </div>
    </form>
    </div>

    {{-- Right sidebar --}}
    <aside class="w-72 shrink-0 space-y-4">
        <div class="border border-gray-200 rounded-lg bg-white overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-800">About categories</h2>
            </div>
            <ul class="divide-y divide-gray-100 p-4 space-y-2 text-sm text-gray-600">
                <li><strong class="text-gray-800">Parent (root):</strong> No parent selected. You can add groups and filter options.</li>
                <li><strong class="text-gray-800">Sub-category:</strong> Choose a parent. Groups and options are managed on the parent.</li>
            </ul>
        </div>
        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
            <p class="text-xs text-gray-500">After creating, you can edit the category to add or reorder groups and options (parent categories only).</p>
        </div>
    </aside>
    </div>
</div>

@push('scripts')
<script>
(function() {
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
        var rows = optionRowsEl.querySelectorAll('.option-row');
        rows.forEach(function(row, i) {
            row.querySelectorAll('[name]').forEach(function(el) {
                if (el.name && el.name.indexOf('options][') !== -1) el.name = el.name.replace(/options\]\[\d+\]/, 'options][' + i + ']');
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
        handle.addEventListener('dragend', function() { optionRow.classList.remove('opacity-50'); draggedOptionRow = null; });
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
            '<input type="text" name="groups[0][options][0][label]" class="flex-1 px-3 py-1.5 text-sm border border-gray-200 rounded-md" placeholder="Option label">' +
            '<input type="hidden" name="groups[0][options][0][is_active]" value="0">' +
            '<input type="checkbox" name="groups[0][options][0][is_active]" value="1" checked class="form-checkbox-admin" title="Active">' +
            '<button type="button" class="remove-option text-gray-400 hover:text-red-600 shrink-0">×</button>';
        clone.querySelector('.option-rows').appendChild(optRow);
        container.appendChild(clone);
        reindexGroups();
        var blocks = container.querySelectorAll('.group-block');
        attachDrag(blocks[blocks.length - 1]);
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
                '<input type="text" name="groups[' + idx + '][options][' + optIdx + '][label]" class="flex-1 px-3 py-1.5 text-sm border border-gray-200 rounded-md" placeholder="Option label">' +
                '<input type="hidden" name="groups[' + idx + '][options][' + optIdx + '][is_active]" value="0">' +
                '<input type="checkbox" name="groups[' + idx + '][options][' + optIdx + '][is_active]" value="1" checked class="form-checkbox-admin" title="Active">' +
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
