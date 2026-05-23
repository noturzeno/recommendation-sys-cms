@extends('admin.layouts.app')

@section('title', 'Legal Documents')
@section('page-title', 'Legal Documents')

@php
    $typeLabels = $formData['fixed_type_labels'] ?? [];
    foreach (($formData['custom_types'] ?? []) as $customType) {
        $typeLabels[$customType] = ucwords(str_replace('_', ' ', $customType));
    }
    ksort($typeLabels);
@endphp

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
#legal-documents-table_wrapper { padding: 0; }
#legal-documents-table_wrapper .dataTables_length,
#legal-documents-table_wrapper .dataTables_filter { padding: 0.875rem 1.25rem; }
#legal-documents-table_wrapper .dataTables_length { float: left; }
#legal-documents-table_wrapper .dataTables_filter { float: right; }
#legal-documents-table_wrapper .dataTables_filter label { display: flex; align-items: center; gap: 0.5rem; }
#legal-documents-table_wrapper .dataTables_filter input {
    padding: 0.5rem 0.75rem;
    padding-left: 2.25rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    width: 14rem;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: 0.5rem center;
    background-size: 1.125rem;
}
#legal-documents-table_wrapper .dataTables_length select {
    padding: 0.375rem 2rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    background: white;
}
#legal-documents-table_wrapper .dataTables_info { padding: 0.75rem 1.25rem; font-size: 0.8125rem; color: #6b7280; }
#legal-documents-table_wrapper .dataTables_paginate { padding: 0.75rem 1.25rem; }
#legal-documents-table_wrapper .dataTables_paginate .paginate_button {
    padding: 0.375rem 0.75rem;
    margin: 0 0.125rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.375rem;
    background: white;
    font-size: 0.8125rem;
    color: #374151 !important;
}
#legal-documents-table_wrapper .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) {
    background: #e5e7eb !important;
    border-color: #d1d5db !important;
    color: #111827 !important;
}
#legal-documents-table_wrapper .dataTables_paginate .paginate_button.current,
#legal-documents-table_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: #1f2937 !important;
    border-color: #1f2937 !important;
    color: #ffffff !important;
}
#legal-documents-table_wrapper .dataTables_paginate .paginate_button.disabled { opacity: 0.5; cursor: not-allowed; }

#legal-documents-table { border-collapse: collapse; width: 100%; }
#legal-documents-table thead th {
    padding: 0.875rem 1.25rem;
    text-align: left;
    font-size: 0.6875rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: #6b7280;
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}
#legal-documents-table thead th:first-child { padding-left: 1.5rem; }
#legal-documents-table thead th:last-child { padding-right: 1.5rem; text-align: right; }
#legal-documents-table tbody td {
    padding: 1rem 1.25rem;
    font-size: 0.875rem;
    color: #374151;
    border-bottom: 1px solid #f3f4f6;
    background: white;
}
#legal-documents-table tbody tr:nth-child(even) td { background: #fafafa; }
#legal-documents-table tbody tr:hover td { background: #f3f4f6 !important; }
#legal-documents-table tbody td:first-child { padding-left: 1.5rem; color: #111827; }
#legal-documents-table tbody td:last-child { padding-right: 1.5rem; text-align: right; }
#legal-documents-table tbody tr:last-child td { border-bottom: none; }
</style>
@endpush

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Contents', 'url' => null],
            ['label' => 'Legal Documents', 'url' => null],
        ],
    ])

    @if(session('success'))
        <div class="mb-4 p-4 text-sm rounded-lg border border-black/10 bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 text-sm rounded-lg border border-red-200 bg-red-50 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <p class="text-sm text-[#615d59] max-w-2xl">Manage fixed legal documents and custom legal pages with independent active/inactive controls.</p>
        <a href="{{ route('admin.content.legal-documents.create') }}"
            class="inline-flex items-center px-4 py-2.5 rounded-lg bg-[#0075de] text-white text-sm font-semibold hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
            <i class="fas fa-plus mr-2"></i> New document
        </a>
    </div>

    <div class="mb-4 bg-white rounded-xl border border-black/10 p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <h3 class="text-sm font-semibold text-[#31302e] mb-3">Search and filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5 text-xs text-[#615d59]">
                Use table search for keyword search in document key and content.
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-[#615d59] mb-1">Type</label>
                <select id="type_filter"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    <option value="">All types</option>
                    @foreach($typeLabels as $typeKey => $typeLabel)
                        <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-[#615d59] mb-1">Status</label>
                <select id="status_filter"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    <option value="">All statuses</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="md:col-span-1">
                <button type="button" id="legal-documents-filters-reset"
                    class="inline-flex w-full justify-center items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white w-full shadow-sm">
        <table id="legal-documents-table" class="min-w-full">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Updated Date</th>
                    <th>TC Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <div id="legal-document-delete-modal" class="fixed inset-0 z-[80] hidden">
        <button type="button" id="legal-document-delete-backdrop" class="absolute inset-0 bg-black/55" aria-label="Close delete confirmation"></button>
        <div class="relative z-[81] mx-auto mt-24 w-[92%] max-w-md">
            <div class="rounded-xl bg-white border border-black/10 shadow-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-black/10">
                    <h3 class="text-base font-semibold text-[rgba(0,0,0,0.95)]">Delete legal document</h3>
                    <p class="mt-1 text-sm text-[#615d59]">This action cannot be undone.</p>
                </div>
                <div class="px-5 py-4">
                    <p class="text-sm text-[#31302e]">Are you sure you want to delete this document?</p>
                </div>
                <div class="px-5 py-4 border-t border-black/10 flex justify-end gap-2">
                    <button type="button" id="legal-document-delete-cancel"
                        class="inline-flex items-center rounded-lg border border-black/10 px-3 py-2 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">
                        Cancel
                    </button>
                    <button type="button" id="legal-document-delete-confirm"
                        class="inline-flex items-center rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeFilter = document.getElementById('type_filter');
    const statusFilter = document.getElementById('status_filter');
    const resetButton = document.getElementById('legal-documents-filters-reset');
    const deleteModal = document.getElementById('legal-document-delete-modal');
    const deleteBackdrop = document.getElementById('legal-document-delete-backdrop');
    const deleteCancel = document.getElementById('legal-document-delete-cancel');
    const deleteConfirm = document.getElementById('legal-document-delete-confirm');
    let pendingDeleteForm = null;
    let deleteInFlight = false;

    const dt = $('#legal-documents-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.content.legal-documents.index') }}',
            data: function (d) {
                d.type = typeFilter ? typeFilter.value : '';
                d.is_active = statusFilter ? statusFilter.value : '';
            },
        },
        columns: [
            { data: 'type_html', name: 'type', orderable: true, searchable: true },
            { data: 'updated_date_display', name: 'updated_date', orderable: true, searchable: false },
            { data: 'tc_description', name: 'tc_description', orderable: false, searchable: false },
            { data: 'status_html', name: 'is_active', orderable: true, searchable: false },
            { data: 'actions_html', name: 'actions', orderable: false, searchable: false },
        ],
        order: [[1, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            search: '',
            searchPlaceholder: 'Search type or content...',
            processing: 'Loading...',
            emptyTable: 'No legal documents yet.',
            zeroRecords: 'No matching legal documents.',
            paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' },
        },
        drawCallback: function () {
            $('#legal-documents-table_filter label').contents().filter(function () {
                return this.nodeType === 3;
            }).remove();
        },
    });

    if (typeFilter) {
        typeFilter.addEventListener('change', function () {
            dt.ajax.reload();
        });
    }
    if (statusFilter) {
        statusFilter.addEventListener('change', function () {
            dt.ajax.reload();
        });
    }
    if (resetButton) {
        resetButton.addEventListener('click', function () {
            if (typeFilter) {
                typeFilter.value = '';
            }
            if (statusFilter) {
                statusFilter.value = '';
            }
            dt.search('').ajax.reload();
        });
    }

    $('#legal-documents-table tbody').on('click', '.js-legal-toggle', function (event) {
        event.preventDefault();
        const button = event.currentTarget;
        const url = button.getAttribute('data-url');
        if (!url) {
            return;
        }

        button.setAttribute('disabled', 'disabled');
        window.fetch(url, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Unable to toggle status');
                }
                return response.json();
            })
            .then(function () {
                dt.ajax.reload(null, false);
            })
            .catch(function () {
                window.alert('Failed to update document status.');
            })
            .finally(function () {
                button.removeAttribute('disabled');
            });
    });

    const closeDeleteConfirm = function () {
        if (!deleteModal) {
            return;
        }
        deleteModal.classList.add('hidden');
        pendingDeleteForm = null;
        document.body.classList.remove('overflow-hidden');
    };

    $('#legal-documents-table tbody').on('submit', '.js-delete-legal-document-form', function (event) {
        if (!deleteModal) {
            return;
        }
        event.preventDefault();
        pendingDeleteForm = event.currentTarget;
        deleteModal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    });

    if (deleteBackdrop) {
        deleteBackdrop.addEventListener('click', closeDeleteConfirm);
    }
    if (deleteCancel) {
        deleteCancel.addEventListener('click', closeDeleteConfirm);
    }
    if (deleteConfirm) {
        deleteConfirm.addEventListener('click', function () {
            if (deleteInFlight) {
                return;
            }
            if (!pendingDeleteForm) {
                closeDeleteConfirm();
                return;
            }

            const actionUrl = pendingDeleteForm.getAttribute('action');
            if (!actionUrl) {
                closeDeleteConfirm();
                return;
            }

            deleteInFlight = true;
            deleteConfirm.disabled = true;
            deleteConfirm.classList.add('opacity-60', 'cursor-not-allowed');

            const formData = new FormData(pendingDeleteForm);
            window.fetch(actionUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Delete failed');
                    }
                    return response.json();
                })
                .then(function () {
                    closeDeleteConfirm();
                    dt.ajax.reload(null, false);
                })
                .catch(function () {
                    window.location.href = actionUrl;
                })
                .finally(function () {
                    deleteInFlight = false;
                    deleteConfirm.disabled = false;
                    deleteConfirm.classList.remove('opacity-60', 'cursor-not-allowed');
                });
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDeleteConfirm();
        }
    });
});
</script>
@endpush
