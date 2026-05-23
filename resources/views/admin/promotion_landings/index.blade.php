@extends('admin.layouts.app')

@section('title', 'Promotion landings')
@section('page-title', 'Promotion landings')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
#promotion-landings-table_wrapper { padding: 0; }
#promotion-landings-table_wrapper .dataTables_length,
#promotion-landings-table_wrapper .dataTables_filter { padding: 0.875rem 1.25rem; }
#promotion-landings-table_wrapper .dataTables_length { float: left; }
#promotion-landings-table_wrapper .dataTables_filter { float: right; }
#promotion-landings-table_wrapper .dataTables_filter label { display: flex; align-items: center; gap: 0.5rem; }
#promotion-landings-table_wrapper .dataTables_filter input {
    padding: 0.5rem 0.75rem; padding-left: 2.25rem;
    border: 1px solid rgba(0,0,0,0.1); border-radius: 0.5rem;
    font-size: 0.875rem; width: 14rem;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23a39e98'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: 0.5rem center; background-size: 1.125rem;
}
#promotion-landings-table_wrapper .dataTables_length select {
    padding: 0.375rem 2rem; border: 1px solid rgba(0,0,0,0.1); border-radius: 0.375rem;
    font-size: 0.875rem; background: white;
}
#promotion-landings-table_wrapper .dataTables_info { padding: 0.75rem 1.25rem; font-size: 0.8125rem; color: #615d59; }
#promotion-landings-table_wrapper .dataTables_paginate { padding: 0.75rem 1.25rem; }
#promotion-landings-table_wrapper .dataTables_paginate .paginate_button {
    padding: 0.375rem 0.75rem; margin: 0 0.125rem;
    border: 1px solid rgba(0,0,0,0.1); border-radius: 0.375rem; background: white;
    font-size: 0.8125rem; color: #31302e !important;
}
#promotion-landings-table_wrapper .dataTables_paginate .paginate_button.current,
#promotion-landings-table_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: #0075de !important; border-color: #0075de !important; color: #fff !important;
}
#promotion-landings-table { border-collapse: collapse; width: 100%; }
#promotion-landings-table thead th {
    padding: 0.875rem 1.25rem; text-align: left;
    font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.05em;
    text-transform: uppercase; color: #615d59;
    background: #f6f5f4; border-bottom: 1px solid rgba(0,0,0,0.1);
}
#promotion-landings-table tbody td {
    padding: 1rem 1.25rem; font-size: 0.875rem; color: #31302e;
    border-bottom: 1px solid rgba(0,0,0,0.06); background: white;
}
#promotion-landings-table tbody tr:nth-child(even) td { background: #fafafa; }
#promotion-landings-table tbody tr:hover td { background: rgba(0,0,0,0.02) !important; }
#promotion-landings-table tbody td:first-child { font-weight: 500; color: rgba(0,0,0,0.95); }
#promotion-landings-table tbody td:last-child { text-align: right; }
#promotion-landings-table tbody td .table-actions { display: flex; align-items: center; justify-content: flex-end; gap: 0.75rem; flex-wrap: wrap; }
#promotion-landings-table tbody td .table-actions form { display: inline; margin: 0; }
#promotion-landings-table tbody td .table-actions button { background: none; border: none; cursor: pointer; padding: 0; }
</style>
@endpush

@section('content')
<div class="p-6 w-full">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Page', 'url' => null],
            ['label' => 'Promotion landings', 'url' => null],
        ],
    ])

    @if(session('success'))
        <div class="mb-4 p-4 text-sm rounded-lg border border-black/10 bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <p class="text-sm text-[#615d59] max-w-2xl">Create and edit campaign landing pages with blocks aligned to the Featured Promotion detail design (hero, vouchers, sliders, video, store locator, and more).</p>
        <a href="{{ route('admin.promotion_landings.create') }}"
            class="shrink-0 inline-flex items-center px-4 py-2.5 rounded-lg bg-[#0075de] text-white text-sm font-semibold hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
            <i class="fas fa-plus mr-2"></i> New page
        </a>
    </div>

    <div class="mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label for="promo_status_filter" class="block text-xs font-medium text-[#615d59] mb-1">Status</label>
            <select id="promo_status_filter" class="rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] min-w-[10rem]">
                <option value="">All</option>
                <option value="{{ \App\Models\PromotionLandingPage::STATUS_PUBLISHED }}">Published</option>
                <option value="{{ \App\Models\PromotionLandingPage::STATUS_DRAFT }}">Draft</option>
            </select>
        </div>
        <button type="button" id="promo_filters_reset"
            class="px-3 py-2 text-sm border border-black/10 rounded-lg text-[#615d59] hover:bg-[#f6f5f4]">Reset</button>
    </div>

    <div class="bg-white rounded-xl border border-black/10 overflow-hidden shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <table id="promotion-landings-table" class="min-w-full">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th>Actions</th>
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
    var statusFilter = document.getElementById('promo_status_filter');
    var resetButton = document.getElementById('promo_filters_reset');

    var dt = $('#promotion-landings-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.promotion_landings.index') }}',
            data: function (d) {
                d.status = statusFilter ? statusFilter.value : '';
            },
        },
        columns: [
            { data: 'title', orderable: true, searchable: true },
            { data: 'slug', orderable: true, searchable: true },
            { data: 'status_html', orderable: true, searchable: false },
            { data: 'updated_at', orderable: true, searchable: false },
            { data: 'actions_html', orderable: false, searchable: false },
        ],
        order: [[3, 'desc']],
        pageLength: 20,
        lengthMenu: [[10, 20, 50], [10, 20, 50]],
        language: {
            search: '',
            searchPlaceholder: 'Search title or slug...',
            processing: 'Loading...',
            emptyTable: 'No promotion landing pages yet.',
            zeroRecords: 'No matching pages.',
        },
        drawCallback: function () {
            $('#promotion-landings-table_filter label').contents().filter(function () {
                return this.nodeType === 3;
            }).remove();
        },
    });

    if (statusFilter) {
        statusFilter.addEventListener('change', function () { dt.ajax.reload(); });
    }
    if (resetButton) {
        resetButton.addEventListener('click', function () {
            if (statusFilter) statusFilter.value = '';
            dt.search('').ajax.reload();
        });
    }

    $('#promotion-landings-table tbody').on('submit', '.js-delete-promotion-landing-form', function (event) {
        if (!window.confirm('Delete this promotion landing page?')) {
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
