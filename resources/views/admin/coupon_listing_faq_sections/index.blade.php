@extends('admin.layouts.app')

@section('title', 'Coupon FAQ sections')
@section('page-title', 'Coupon FAQ sections')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
/* Match admin/shops + simple-coupons DataTables chrome */
#faq-sections-table_wrapper { padding: 0; }
#faq-sections-table_wrapper .dataTables_length,
#faq-sections-table_wrapper .dataTables_filter { padding: 0.875rem 1.25rem; }
#faq-sections-table_wrapper .dataTables_length { float: left; }
#faq-sections-table_wrapper .dataTables_filter { float: right; }
#faq-sections-table_wrapper .dataTables_filter label { display: flex; align-items: center; gap: 0.5rem; }
#faq-sections-table_wrapper .dataTables_filter input {
    padding: 0.5rem 0.75rem; padding-left: 2.25rem;
    border: 1px solid #e5e7eb; border-radius: 0.5rem;
    font-size: 0.875rem; width: 14rem;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: 0.5rem center; background-size: 1.125rem;
}
#faq-sections-table_wrapper .dataTables_length select {
    padding: 0.375rem 2rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;
    font-size: 0.875rem; background: white;
}
#faq-sections-table_wrapper .dataTables_info { padding: 0.75rem 1.25rem; font-size: 0.8125rem; color: #6b7280; }
#faq-sections-table_wrapper .dataTables_paginate { padding: 0.75rem 1.25rem; }
#faq-sections-table_wrapper .dataTables_paginate .paginate_button {
    padding: 0.375rem 0.75rem; margin: 0 0.125rem;
    border: 1px solid #e5e7eb; border-radius: 0.375rem; background: white;
    font-size: 0.8125rem; color: #374151 !important;
}
#faq-sections-table_wrapper .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) {
    background: #e5e7eb !important; border-color: #d1d5db !important;
    color: #111827 !important;
}
#faq-sections-table_wrapper .dataTables_paginate .paginate_button.current,
#faq-sections-table_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: #1f2937 !important; border-color: #1f2937 !important; color: #ffffff !important;
}
#faq-sections-table_wrapper .dataTables_paginate .paginate_button.disabled { opacity: 0.5; cursor: not-allowed; }
#faq-sections-table_wrapper .dataTables_processing {
    padding: 1.5rem; font-size: 0.875rem; color: #6b7280;
    background: #f9fafb; border-radius: 0.5rem;
}

#faq-sections-table { border-collapse: collapse; width: 100%; }
#faq-sections-table thead th {
    padding: 0.875rem 1.25rem; text-align: left;
    font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.05em;
    text-transform: uppercase; color: #6b7280;
    background: #f9fafb; border-bottom: 1px solid #e5e7eb;
}
#faq-sections-table thead th:first-child { padding-left: 1.5rem; }
#faq-sections-table thead th:last-child { padding-right: 1.5rem; text-align: right; }
#faq-sections-table tbody td {
    padding: 1rem 1.25rem; font-size: 0.875rem; color: #374151;
    border-bottom: 1px solid #f3f4f6; background: white;
    transition: background 0.15s ease;
}
#faq-sections-table tbody tr:nth-child(even) td { background: #fafafa; }
#faq-sections-table tbody tr:hover td { background: #f3f4f6 !important; }
#faq-sections-table tbody td:first-child { padding-left: 1.5rem; }
#faq-sections-table tbody td:nth-child(2) { font-weight: 500; color: #111827; }
#faq-sections-table tbody td:last-child { padding-right: 1.5rem; text-align: right; }
#faq-sections-table tbody tr:last-child td { border-bottom: none; }

#faq-sections-table tbody td .table-actions { display: flex; align-items: center; justify-content: flex-end; gap: 0.75rem; flex-wrap: wrap; }
#faq-sections-table tbody td .table-actions a { text-decoration: none; font-weight: 500; }
#faq-sections-table tbody td .table-actions form { display: inline; margin: 0; }
#faq-sections-table tbody td .table-actions button { cursor: pointer; }
</style>
@endpush

@section('content')
<div class="p-6 w-full">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Promote', 'url' => null],
            ['label' => 'Coupons', 'url' => route('admin.simple_coupons.index')],
            ['label' => 'FAQ Sections', 'url' => null],
        ],
    ])

    @if(session('success'))
        <div class="mb-4 p-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-md">{{ session('success') }}</div>
    @endif

    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <p class="text-sm text-gray-500 max-w-2xl">Manage FAQ entries shown in the coupons listing FAQ section. Use the table search for question or answer keywords.</p>
        </div>
        <a href="{{ route('admin.coupon_listing_faq_sections.create') }}"
            class="shrink-0 inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-700">
            <i class="fas fa-plus mr-2"></i> New FAQ section
        </a>
    </div>

    <div class="mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label for="faq_status_filter" class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select id="faq_status_filter" class="px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400 min-w-[10rem]">
                <option value="">— All —</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
        <div>
            <label for="faq_layout_filter" class="block text-xs font-medium text-gray-500 mb-1">Layout</label>
            <select id="faq_layout_filter" class="px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400 min-w-[12rem]">
                <option value="">— All —</option>
                @foreach($layoutModes as $layoutMode)
                    <option value="{{ $layoutMode }}">{{ ucwords(str_replace('_', ' ', $layoutMode)) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="button" id="faq-filters-reset"
                class="px-3 py-2 text-sm border border-gray-200 rounded-md text-gray-600 hover:bg-gray-50">
                Reset
            </button>
        </div>
    </div>

    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white w-full shadow-sm">
        <table id="faq-sections-table" class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sort</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Question</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Layout</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Updated</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var statusFilter = document.getElementById('faq_status_filter');
    var layoutFilter = document.getElementById('faq_layout_filter');
    var resetButton = document.getElementById('faq-filters-reset');

    var dt = $('#faq-sections-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.coupon_listing_faq_sections.index') }}',
            data: function (d) {
                d.is_active = statusFilter ? statusFilter.value : '';
                d.layout_mode = layoutFilter ? layoutFilter.value : '';
            },
        },
        columns: [
            { data: 'sort_order', name: 'sort_order', orderable: true, searchable: false },
            { data: 'question', name: 'question', orderable: true, searchable: true },
            { data: 'layout_mode', name: 'layout_mode', orderable: true, searchable: false },
            { data: 'status_html', name: 'is_active', orderable: true, searchable: false },
            { data: 'updated_at', name: 'updated_at', orderable: true, searchable: false },
            { data: 'actions_html', name: 'actions', orderable: false, searchable: false },
        ],
        order: [[0, 'asc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            search: '',
            searchPlaceholder: 'Search question or answer...',
            processing: 'Loading...',
            emptyTable: 'No FAQ sections yet.',
            zeroRecords: 'No matching FAQ sections.',
            paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' },
        },
        drawCallback: function () {
            $('#faq-sections-table_filter label').contents().filter(function () {
                return this.nodeType === 3;
            }).remove();
        },
    });

    if (statusFilter) {
        statusFilter.addEventListener('change', function () { dt.ajax.reload(); });
    }
    if (layoutFilter) {
        layoutFilter.addEventListener('change', function () { dt.ajax.reload(); });
    }
    if (resetButton) {
        resetButton.addEventListener('click', function () {
            if (statusFilter) statusFilter.value = '';
            if (layoutFilter) layoutFilter.value = '';
            dt.search('').ajax.reload();
        });
    }

    $('#faq-sections-table tbody').on('submit', '.js-delete-faq-form', function (event) {
        if (!window.confirm('Delete this FAQ section?')) {
            event.preventDefault();
            return;
        }
        event.preventDefault();
        var form = event.currentTarget;
        var actionUrl = form.getAttribute('action');
        if (!actionUrl) return;
        var formData = new FormData(form);
        window.fetch(actionUrl, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        })
            .then(function (response) {
                if (!response.ok) throw new Error('Delete failed');
                return response.json();
            })
            .then(function () {
                dt.ajax.reload(null, false);
            })
            .catch(function () {
                window.location.href = actionUrl;
            });
    });
});
</script>
@endpush
@endsection
