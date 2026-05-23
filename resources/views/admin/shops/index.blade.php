@extends('admin.layouts.app')

@section('title', 'Shops')
@section('page-title', 'Shops')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
/* Override DataTables defaults – enhance table design */
#shops-table_wrapper { padding: 0; }
#shops-table_wrapper .dataTables_length,
#shops-table_wrapper .dataTables_filter { padding: 0.875rem 1.25rem; }
#shops-table_wrapper .dataTables_length { float: left; }
#shops-table_wrapper .dataTables_filter { float: right; }
#shops-table_wrapper .dataTables_filter label { display: flex; align-items: center; gap: 0.5rem; }
#shops-table_wrapper .dataTables_filter input {
    padding: 0.5rem 0.75rem; padding-left: 2.25rem;
    border: 1px solid #e5e7eb; border-radius: 0.5rem;
    font-size: 0.875rem; width: 14rem;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: 0.5rem center; background-size: 1.125rem;
}
#shops-table_wrapper .dataTables_length select {
    padding: 0.375rem 2rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;
    font-size: 0.875rem; background: white;
}
#shops-table_wrapper .dataTables_info { padding: 0.75rem 1.25rem; font-size: 0.8125rem; color: #6b7280; }
#shops-table_wrapper .dataTables_paginate { padding: 0.75rem 1.25rem; }
#shops-table_wrapper .dataTables_paginate .paginate_button {
    padding: 0.375rem 0.75rem; margin: 0 0.125rem;
    border: 1px solid #e5e7eb; border-radius: 0.375rem; background: white;
    font-size: 0.8125rem; color: #374151 !important;
}
#shops-table_wrapper .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) {
    background: #e5e7eb !important; border-color: #d1d5db !important;
    color: #111827 !important;
}
#shops-table_wrapper .dataTables_paginate .paginate_button.current,
#shops-table_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: #1f2937 !important; border-color: #1f2937 !important; color: #ffffff !important;
}
#shops-table_wrapper .dataTables_paginate .paginate_button.disabled { opacity: 0.5; cursor: not-allowed; }
#shops-table_wrapper .dataTables_processing {
    padding: 1.5rem; font-size: 0.875rem; color: #6b7280;
    background: #f9fafb; border-radius: 0.5rem;
}

/* Enhanced table */
#shops-table { border-collapse: collapse; width: 100%; }
#shops-table thead th {
    padding: 0.875rem 1.25rem; text-align: left;
    font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.05em;
    text-transform: uppercase; color: #6b7280;
    background: #f9fafb; border-bottom: 1px solid #e5e7eb;
}
#shops-table thead th:first-child { padding-left: 1.5rem; }
#shops-table thead th:last-child { padding-right: 1.5rem; text-align: right; }
#shops-table tbody td {
    padding: 1rem 1.25rem; font-size: 0.875rem; color: #374151;
    border-bottom: 1px solid #f3f4f6; background: white;
    transition: background 0.15s ease;
}
#shops-table tbody tr { cursor: pointer; }
#shops-table tbody tr:nth-child(even) td { background: #fafafa; }
#shops-table tbody tr:hover td { background: #f3f4f6 !important; }
#shops-table tbody td:first-child { padding-left: 1.5rem; font-weight: 500; color: #111827; }
#shops-table tbody td:last-child { padding-right: 1.5rem; text-align: right; }
#shops-table tbody tr:last-child td { border-bottom: none; }

/* Actions – inline links */
#shops-table tbody td .table-actions { display: flex; align-items: center; justify-content: flex-end; gap: 0.75rem; flex-wrap: wrap; }
#shops-table tbody td .table-actions a { text-decoration: none; font-weight: 500; }
#shops-table tbody td .table-actions form { display: inline; margin: 0; }
#shops-table tbody td .table-actions button { background: none; border: none; cursor: pointer; font-weight: 500; padding: 0; }
</style>
@endpush

@section('content')
<div class="p-6 w-full">
    @include('admin.partials.breadcrumb', ['items' => [['label' => 'Shops']]])
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Shops</h1>
            <p class="text-sm text-gray-500 mt-0.5">Manage shops, listing card fields, and storefront display data.</p>
        </div>
        <a href="{{ route('admin.shops.create') }}" class="shrink-0 px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-700">New shop</a>
    </div>

    <div class="mb-4 p-3 rounded-lg border border-gray-200 bg-gray-50 text-xs text-gray-600 max-w-2xl">
        Storefront tabs and 機種 filters are managed under <a href="{{ route('admin.categories.index') }}" class="text-[#0075de] font-medium hover:underline">Categories</a> — enable <strong>Shop listing tab</strong> on root categories and use sub-categories as 機種 options.
    </div>

    {{-- Category & Status filters (live - no button) --}}
    <div class="mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label for="category_filter" class="block text-xs font-medium text-gray-500 mb-1">Category</label>
            <select id="category_filter" class="px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
                <option value="">— All —</option>
                @foreach($formData['filter_categories'] ?? [] as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status_filter" class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select id="status_filter" class="px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
                <option value="">— All —</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
        <div>
            <label for="recommended_filter" class="block text-xs font-medium text-gray-500 mb-1">Recommended</label>
            <select id="recommended_filter" class="px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
                <option value="">— All —</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
        </div>
        <div>
            <label for="sponsored_filter" class="block text-xs font-medium text-gray-500 mb-1">Sponsored</label>
            <select id="sponsored_filter" class="px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
                <option value="">— All —</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-md">{{ session('success') }}</div>
    @endif

    {{-- Overview --}}
    <div class="grid grid-cols-3 gap-4 mb-4">
        <div class="border border-gray-200 rounded-lg bg-white px-4 py-3 flex items-center justify-between">
            <span class="text-sm text-gray-600">Total shops</span>
            <span class="text-sm font-semibold text-gray-900" id="stat-total">{{ $stats['total'] ?? 0 }}</span>
        </div>
        <div class="border border-gray-200 rounded-lg bg-white px-4 py-3 flex items-center justify-between">
            <span class="text-sm text-gray-600">Active</span>
            <span class="text-sm font-semibold text-green-600" id="stat-active">{{ $stats['active'] ?? 0 }}</span>
        </div>
        <div class="border border-gray-200 rounded-lg bg-white px-4 py-3 flex items-center justify-between">
            <span class="text-sm text-gray-600">Inactive</span>
            <span class="text-sm font-semibold text-gray-500" id="stat-inactive">{{ $stats['inactive'] ?? 0 }}</span>
        </div>
    </div>

    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white w-full shadow-sm">
        <table id="shops-table" class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-14">Image</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-16">Sort</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Shop</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Badge</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Promo</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
(function() {
    var dt = $('#shops-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.shops.index') }}',
            data: function(d) {
                d.category_id = $('#category_filter').val();
                d.is_active = $('#status_filter').val();
                d.is_recommended = $('#recommended_filter').val();
                d.is_sponsored = $('#sponsored_filter').val();
            }
        },
        columns: [
            {
                data: 'thumbnail_html',
                name: 'thumbnail',
                orderable: false,
                searchable: false,
                render: function(data) { return data; }
            },
            { data: 'listing_sort_order', name: 'listing_sort_order' },
            {
                data: 'label',
                name: 'label',
                render: function(data, type, row) {
                    var html = data;
                    if (row.is_sponsored) {
                        html += ' <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-blue-100 text-blue-800 ml-1">Sponsored</span>';
                    }
                    if (row.is_recommended) {
                        html += ' <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-100 text-amber-800 ml-1">Rec</span>';
                    }
                    return html;
                }
            },
            { data: 'card_badge', name: 'card_badge' },
            { data: 'category', name: 'category' },
            {
                data: 'promo_highlights',
                name: 'promo_highlight',
                orderable: false,
                render: function(data) { return data; }
            },
            {
                data: 'is_active',
                name: 'is_active',
                render: function(data) {
                    return data
                        ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Active</span>'
                        : '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">Inactive</span>';
                }
            },
            {
                data: 'actions',
                name: 'actions',
                orderable: false,
                searchable: false,
                render: function(data) { return data; }
            }
        ],
        order: [[1, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            search: '',
            searchPlaceholder: 'Search name, badge or promo...',
            processing: 'Loading...',
            emptyTable: 'No shops yet.',
            zeroRecords: 'No matching shops.',
            paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
        },
        createdRow: function(row, data) {
            $(row).attr('data-href', data.show_url || '');
        },
        drawCallback: function() {
            $('#shops-table_filter label').contents().filter(function() {
                return this.nodeType === 3;
            }).remove();
        }
    });

    $('#shops-table tbody').on('click', 'tr', function(e) {
        if ($(e.target).closest('.table-actions').length) return;
        var href = $(this).attr('data-href');
        if (href) window.location = href;
    });

    $('#category_filter, #status_filter, #recommended_filter, #sponsored_filter').on('change', function() {
        dt.ajax.reload();
    });
})();
</script>
@endpush
