@extends('admin.layouts.app')

@section('title', 'Merchant Submissions')
@section('page-title', 'Merchant Submissions')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
#mp-table_wrapper { padding: 0; }
#mp-table_wrapper .dataTables_length,
#mp-table_wrapper .dataTables_filter { padding: 0.875rem 1.25rem; }
#mp-table_wrapper .dataTables_length { float: left; }
#mp-table_wrapper .dataTables_filter { float: right; }
#mp-table_wrapper .dataTables_filter label { display: flex; align-items: center; gap: 0.5rem; }
#mp-table_wrapper .dataTables_filter input {
    padding: 0.5rem 0.75rem; padding-left: 2.25rem;
    border: 1px solid #e5e7eb; border-radius: 0.5rem;
    font-size: 0.875rem; width: 14rem;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: 0.5rem center; background-size: 1.125rem;
}
#mp-table_wrapper .dataTables_length select {
    padding: 0.375rem 2rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;
    font-size: 0.875rem; background: white;
}
#mp-table_wrapper .dataTables_info { padding: 0.75rem 1.25rem; font-size: 0.8125rem; color: #6b7280; }
#mp-table_wrapper .dataTables_paginate { padding: 0.75rem 1.25rem; }
#mp-table_wrapper .dataTables_paginate .paginate_button {
    padding: 0.375rem 0.75rem; margin: 0 0.125rem;
    border: 1px solid #e5e7eb; border-radius: 0.375rem; background: white;
    font-size: 0.8125rem; color: #374151 !important;
}
#mp-table_wrapper .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) {
    background: #e5e7eb !important; border-color: #d1d5db !important; color: #111827 !important;
}
#mp-table_wrapper .dataTables_paginate .paginate_button.current,
#mp-table_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: #1f2937 !important; border-color: #1f2937 !important; color: #ffffff !important;
}
#mp-table_wrapper .dataTables_paginate .paginate_button.disabled { opacity: 0.5; cursor: not-allowed; }

#mp-table { border-collapse: collapse; width: 100%; }
#mp-table thead th {
    padding: 0.875rem 1.25rem; text-align: left;
    font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.05em;
    text-transform: uppercase; color: #6b7280;
    background: #f9fafb; border-bottom: 1px solid #e5e7eb;
}
#mp-table thead th:last-child { padding-right: 1.5rem; text-align: right; }
#mp-table tbody td {
    padding: 1rem 1.25rem; font-size: 0.875rem; color: #374151;
    border-bottom: 1px solid #f3f4f6; background: white;
}
#mp-table tbody tr:nth-child(even) td { background: #fafafa; }
#mp-table tbody tr:hover td { background: #f3f4f6 !important; }
#mp-table tbody td:last-child { padding-right: 1.5rem; text-align: right; }
#mp-table tbody tr:last-child td { border-bottom: none; }
</style>
@endpush

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Merchant Submissions', 'url' => null],
        ],
    ])

    @if(session('success'))
        <div class="mb-4 p-4 text-sm rounded-lg border border-black/10 bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-sm text-[#615d59]">Public-submitted merchant data requests. Review and follow up as needed.</p>
            <p class="text-xs text-[#a39e98] mt-1">
                Public form URL:
                <a href="{{ route('merchant-submission.create') }}" target="_blank" class="text-[#0075de] hover:underline">{{ route('merchant-submission.create') }}</a>
            </p>
        </div>
    </div>

    <div class="mb-4 bg-white rounded-xl border border-black/10 p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <h3 class="text-sm font-semibold text-[#31302e] mb-3">Filters</h3>
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-[#615d59] mb-1">Status</label>
                <select id="mp-status-filter"
                    class="rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    <option value="">All statuses</option>
                    <option value="pending">Pending</option>
                    <option value="reviewed">Reviewed</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
            <button type="button" id="mp-filters-reset"
                class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">
                Reset
            </button>
        </div>
    </div>

    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white w-full shadow-sm">
        <table id="mp-table" class="min-w-full">
            <thead>
                <tr>
                    <th>Submitted</th>
                    <th>Shop name</th>
                    <th>Type</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Actions</th>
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
document.addEventListener('DOMContentLoaded', function () {
    var statusFilter = document.getElementById('mp-status-filter');
    var resetBtn = document.getElementById('mp-filters-reset');

    var table = $('#mp-table').DataTable({
        processing: true,
        serverSide: true,
        order: [[0, 'desc']],
        pageLength: 15,
        ajax: {
            url: '{{ route('admin.merchant-profiles.index') }}',
            data: function (d) {
                d.status = statusFilter.value;
            },
        },
        columns: [
            { data: 0 },
            { data: 1 },
            { data: 2 },
            { data: 3 },
            { data: 4 },
            { data: 5, orderable: false, searchable: false },
        ],
        language: {
            processing: '<span class="text-sm text-[#615d59]">Loading&hellip;</span>',
            emptyTable: '<span class="text-sm text-[#a39e98]">No submissions yet.</span>',
            zeroRecords: '<span class="text-sm text-[#a39e98]">No matching submissions found.</span>',
        },
    });

    statusFilter.addEventListener('change', function () { table.ajax.reload(null, false); });

    resetBtn.addEventListener('click', function () {
        statusFilter.value = '';
        table.search('').ajax.reload(null, false);
    });
});
</script>
@endpush
