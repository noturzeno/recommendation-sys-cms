@extends('admin.layouts.app')

@section('title', 'Coupons')
@section('page-title', 'Coupons')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
#coupons-table_wrapper { padding: 0; }
#coupons-table_wrapper .dataTables_length,
#coupons-table_wrapper .dataTables_filter { padding: 0.875rem 1.25rem; }
#coupons-table_wrapper .dataTables_length { float: left; }
#coupons-table_wrapper .dataTables_filter { float: right; }
#coupons-table_wrapper .dataTables_filter label { display: flex; align-items: center; gap: 0.5rem; }
#coupons-table_wrapper .dataTables_filter input {
    padding: 0.5rem 0.75rem; padding-left: 2.25rem;
    border: 1px solid #e5e7eb; border-radius: 0.5rem;
    font-size: 0.875rem; width: 14rem;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: 0.5rem center; background-size: 1.125rem;
}
#coupons-table_wrapper .dataTables_length select {
    padding: 0.375rem 2rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;
    font-size: 0.875rem; background: white;
}
#coupons-table_wrapper .dataTables_info { padding: 0.75rem 1.25rem; font-size: 0.8125rem; color: #6b7280; }
#coupons-table_wrapper .dataTables_paginate { padding: 0.75rem 1.25rem; }
#coupons-table_wrapper .dataTables_paginate .paginate_button {
    padding: 0.375rem 0.75rem; margin: 0 0.125rem;
    border: 1px solid #e5e7eb; border-radius: 0.375rem; background: white;
    font-size: 0.8125rem; color: #374151 !important;
}
#coupons-table_wrapper .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) {
    background: #e5e7eb !important; border-color: #d1d5db !important; color: #111827 !important;
}
#coupons-table_wrapper .dataTables_paginate .paginate_button.current,
#coupons-table_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: #1f2937 !important; border-color: #1f2937 !important; color: #ffffff !important;
}
#coupons-table_wrapper .dataTables_paginate .paginate_button.disabled { opacity: 0.5; cursor: not-allowed; }

#coupons-table { border-collapse: collapse; width: 100%; }
#coupons-table thead th {
    padding: 0.875rem 1.25rem; text-align: left;
    font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.05em;
    text-transform: uppercase; color: #6b7280;
    background: #f9fafb; border-bottom: 1px solid #e5e7eb;
}
#coupons-table thead th:first-child { padding-left: 1.5rem; }
#coupons-table thead th:last-child { padding-right: 1.5rem; text-align: right; }
#coupons-table tbody td {
    padding: 1rem 1.25rem; font-size: 0.875rem; color: #374151;
    border-bottom: 1px solid #f3f4f6; background: white;
}
#coupons-table tbody tr:nth-child(even) td { background: #fafafa; }
#coupons-table tbody tr:hover td { background: #f3f4f6 !important; }
#coupons-table tbody td:first-child { padding-left: 1.5rem; color: #111827; vertical-align: top; }
#coupons-table tbody td:last-child { padding-right: 1.5rem; text-align: right; }
#coupons-table tbody tr:last-child td { border-bottom: none; }
</style>
@endpush

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Promote', 'url' => null],
            ['label' => 'Coupons', 'url' => null],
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

    <div class="mb-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
        <a href="{{ route('admin.page.coupons.edit') }}" class="rounded-xl border border-black/10 bg-white p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)] hover:bg-[#f6f5f4] transition-colors">
            <p class="text-xs font-semibold uppercase tracking-wide text-[#615d59]">Listing page</p>
            <p class="mt-1 text-sm font-medium text-[rgba(0,0,0,0.95)]">Hero & FAQ header</p>
        </a>
        <a href="{{ route('admin.promote.ad-placements.index') }}" class="rounded-xl border border-black/10 bg-white p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)] hover:bg-[#f6f5f4] transition-colors">
            <p class="text-xs font-semibold uppercase tracking-wide text-[#615d59]">Ad placements</p>
            <p class="mt-1 text-sm font-medium text-[rgba(0,0,0,0.95)]">Coupon page GDN slots</p>
        </a>
        <a href="{{ route('admin.coupon_listing_faq_sections.index') }}" class="rounded-xl border border-black/10 bg-white p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)] hover:bg-[#f6f5f4] transition-colors">
            <p class="text-xs font-semibold uppercase tracking-wide text-[#615d59]">FAQ sections</p>
            <p class="mt-1 text-sm font-medium text-[rgba(0,0,0,0.95)]">常見問題 content</p>
        </a>
        <a href="{{ route('admin.simple_coupons.create') }}" class="rounded-xl border border-[#0075de]/20 bg-[#f2f9ff] p-4 hover:bg-[#e8f3ff] transition-colors">
            <p class="text-xs font-semibold uppercase tracking-wide text-[#0075de]">New coupon</p>
            <p class="mt-1 text-sm font-medium text-[rgba(0,0,0,0.95)]">Add voucher card</p>
        </a>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <p class="text-sm text-[#615d59] max-w-2xl">Manage coupon cards: sort order, HIT score, CTA style, and categories (機種).</p>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.coupon_listing_faq_sections.index') }}"
                class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">
                Manage FAQ sections
            </a>
            <a href="{{ route('admin.simple_coupons.export') }}" id="coupon-export-link" data-base-url="{{ route('admin.simple_coupons.export') }}"
                class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">
                Export CSV
            </a>
            <a href="{{ route('admin.simple_coupons.import.sample') }}"
                class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">
                Download sample
            </a>
            <a href="{{ route('admin.simple_coupons.create') }}"
                class="inline-flex items-center px-4 py-2.5 rounded-lg bg-[#0075de] text-white text-sm font-semibold hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                <i class="fas fa-plus mr-2"></i> New coupon
            </a>
        </div>
    </div>

    <form action="{{ route('admin.simple_coupons.import') }}" method="post" enctype="multipart/form-data"
        class="mb-4 bg-white rounded-xl border border-black/10 p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        @csrf
        <h3 class="text-sm font-semibold text-[#31302e] mb-3">Import coupons</h3>
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label for="import_file" class="block text-xs font-medium text-[#615d59] mb-1">Import CSV</label>
                <input id="import_file" type="file" name="import_file" accept=".csv,.txt"
                    class="block text-sm text-[#31302e] file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border file:border-black/10 file:bg-white file:text-xs file:font-semibold file:text-[#615d59] hover:file:bg-[#f6f5f4]">
            </div>
            <button type="submit"
                class="inline-flex items-center px-3 py-2 rounded-lg bg-[#0075de] text-white text-xs font-semibold hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                Import CSV
            </button>
            @error('import_file')
                <p class="text-xs text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </form>

    <div
        class="mb-4 bg-white rounded-xl border border-black/10 p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <h3 class="text-sm font-semibold text-[#31302e] mb-3">Search and filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5 text-xs text-[#615d59]">
                Use table search box for keyword search.
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-[#615d59] mb-1">Status</label>
                <select id="status_filter"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    <option value="">All statuses</option>
                    <option value="{{ \App\Models\SimpleCoupon::STATUS_DRAFT }}">Draft</option>
                    <option value="{{ \App\Models\SimpleCoupon::STATUS_PUBLISHED }}">Published</option>
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-[#615d59] mb-1">機種 (category)</label>
                <select id="category_filter"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    <option value="">All categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-1">
                <button type="button" id="coupon-filters-reset"
                    class="inline-flex w-full justify-center items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">
                    Reset
                </button>
            </div>
        </div>
    </div>

    @include('admin.simple_coupons.partials.card-grid-preview', ['previewCoupons' => $previewCoupons ?? collect()])

    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white w-full shadow-sm">
        <table id="coupons-table" class="min-w-full">
            <thead>
                <tr>
                    <th>Sort</th>
                    <th>Thumb</th>
                    <th>Title</th>
                    <th>機種</th>
                    <th>Listing</th>
                    <th>Status</th>
                    <th>Expires</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <div class="mt-6 bg-white rounded-xl border border-black/10 p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <div>
                <h3 class="text-sm font-semibold text-[#31302e]">Coupon listing FAQ sections</h3>
                <p class="text-xs text-[#615d59] mt-1">Additional FAQ content shown on coupon listing pages.</p>
            </div>
            <a href="{{ route('admin.coupon_listing_faq_sections.create') }}"
                class="inline-flex items-center px-3 py-2 rounded-lg bg-[#0075de] text-white text-xs font-semibold hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                <i class="fas fa-plus mr-1.5"></i> Add FAQ section
            </a>
        </div>
        <div class="overflow-x-auto border border-black/10 rounded-lg">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-[#f6f5f4]">
                        <th class="px-3 py-2 text-left text-xs uppercase tracking-wide text-[#615d59]">Sort</th>
                        <th class="px-3 py-2 text-left text-xs uppercase tracking-wide text-[#615d59]">Question</th>
                        <th class="px-3 py-2 text-left text-xs uppercase tracking-wide text-[#615d59]">Layout</th>
                        <th class="px-3 py-2 text-left text-xs uppercase tracking-wide text-[#615d59]">Status</th>
                        <th class="px-3 py-2 text-right text-xs uppercase tracking-wide text-[#615d59]">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faqSections as $faqSection)
                        <tr class="border-t border-black/10">
                            <td class="px-3 py-2 text-[#31302e]">{{ (int) $faqSection->sort_order }}</td>
                            <td class="px-3 py-2 text-[#31302e]">{{ $faqSection->question }}</td>
                            <td class="px-3 py-2 text-[#615d59]">{{ ucwords(str_replace('_', ' ', $faqSection->layout_mode)) }}</td>
                            <td class="px-3 py-2">
                                @if($faqSection->is_active)
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">Active</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-200 text-gray-700">Inactive</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-right">
                                <a href="{{ route('admin.coupon_listing_faq_sections.edit', $faqSection) }}"
                                    class="inline-flex items-center rounded-md px-2 py-1 text-[#0075de] font-medium hover:bg-[#e8f3ff] transition-colors">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t border-black/10">
                            <td colspan="5" class="px-3 py-4 text-center text-xs text-[#a39e98]">No FAQ sections yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4 bg-white rounded-xl border border-black/10 p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <h3 class="text-sm font-semibold text-[#31302e] mb-1">FAQ layout preview</h3>
        <p class="text-xs text-[#615d59] mb-3">Preview how each configured FAQ section behaves in collapsed and expanded states.</p>
        <div class="space-y-2" id="coupon-faq-preview-accordion">
            @forelse($faqSections as $faqSection)
                @php
                    $previewImages = is_array($faqSection->preview_images ?? null) ? $faqSection->preview_images : [];
                    $expandedImages = is_array($faqSection->expanded_images ?? null) ? $faqSection->expanded_images : [];
                    $allImages = array_values(array_filter(array_unique(array_merge($previewImages, $expandedImages))));
                @endphp
                <div class="border border-black/10 rounded-lg overflow-hidden" data-faq-preview-item>
                    <button type="button"
                        class="w-full text-left px-3 py-2 bg-[#f6f5f4] hover:bg-[#f2f9ff] transition-colors flex items-center justify-between gap-2"
                        data-faq-preview-toggle>
                        <span class="text-sm font-medium text-[rgba(0,0,0,0.95)]">{{ $faqSection->question }}</span>
                        <span class="text-xs text-[#615d59]">{{ ucwords(str_replace('_', ' ', $faqSection->layout_mode)) }}</span>
                    </button>
                    <div class="px-3 py-3 border-t border-black/10 hidden" data-faq-preview-panel>
                        @if($faqSection->layout_mode === \App\Models\CouponListingFaqSection::LAYOUT_COLLAPSED)
                            <p class="text-xs text-[#615d59] mb-2">Collapsed row — answer shown when expanded on the listing page.</p>
                        @endif
                        @if($faqSection->layout_mode === \App\Models\CouponListingFaqSection::LAYOUT_EXPANDED_SINGLE && count($allImages) > 0)
                            <img src="{{ $allImages[0] }}" alt="" class="w-full max-h-64 rounded border border-black/10 object-cover mb-3 bg-[#f6f5f4]">
                        @elseif($faqSection->layout_mode === \App\Models\CouponListingFaqSection::LAYOUT_EXPANDED_CAROUSEL && count($allImages) > 0)
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mb-3">
                                @foreach(array_slice($allImages, 0, 6) as $image)
                                    <img src="{{ $image }}" alt="" class="h-20 w-full rounded border border-black/10 object-cover bg-[#f6f5f4]">
                                @endforeach
                            </div>
                        @endif
                        <div class="prose prose-sm max-w-none text-[rgba(0,0,0,0.95)]">{!! $faqSection->answer_html !!}</div>
                        @if($faqSection->cta_label && $faqSection->cta_url)
                            <a href="{{ $faqSection->cta_url }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex mt-3 items-center px-3 py-2 rounded-lg bg-[#0075de] text-white text-xs font-semibold hover:bg-[#005bab]">
                                {{ $faqSection->cta_label }}
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-[#a39e98]">Add FAQ sections to preview layout behavior here.</p>
            @endforelse
        </div>
    </div>

    <div id="coupon-preview-modal" class="fixed inset-0 z-[70] hidden">
        <button type="button" id="coupon-preview-backdrop" class="absolute inset-0 bg-black/55" aria-label="Close preview"></button>
        <div class="relative z-[71] mx-auto mt-10 w-[95%] max-w-3xl">
            <div class="rounded-xl bg-white border border-black/10 shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 border-b border-black/10">
                    <h3 id="coupon-preview-title" class="text-base font-semibold text-[rgba(0,0,0,0.95)]">Coupon preview</h3>
                    <button type="button" id="coupon-preview-close" class="text-[#615d59] hover:text-black text-xl leading-none" aria-label="Close preview">&times;</button>
                </div>
                <div class="p-4 max-h-[75vh] overflow-y-auto">
                    <div id="coupon-preview-image-wrap" class="mb-3 hidden">
                        <img id="coupon-preview-image" src="" alt="Coupon image" class="w-full rounded-lg border border-black/10 object-cover max-h-80">
                    </div>
                    <div class="mb-3 text-xs text-[#615d59]">
                        <span id="coupon-preview-status"></span>
                        <span class="mx-1">|</span>
                        <span id="coupon-preview-expires"></span>
                    </div>
                    <p id="coupon-preview-short-description" class="mb-3 text-sm text-[#31302e] hidden"></p>
                    <div id="coupon-preview-content" class="prose prose-sm max-w-none text-[rgba(0,0,0,0.95)]"></div>
                </div>
            </div>
        </div>
    </div>

    <div id="coupon-delete-modal" class="fixed inset-0 z-[80] hidden">
        <button type="button" id="coupon-delete-backdrop" class="absolute inset-0 bg-black/55" aria-label="Close delete confirmation"></button>
        <div class="relative z-[81] mx-auto mt-24 w-[92%] max-w-md">
            <div class="rounded-xl bg-white border border-black/10 shadow-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-black/10">
                    <h3 class="text-base font-semibold text-[rgba(0,0,0,0.95)]">Delete coupon</h3>
                    <p class="mt-1 text-sm text-[#615d59]">This action cannot be undone.</p>
                </div>
                <div class="px-5 py-4">
                    <p class="text-sm text-[#31302e]">Are you sure you want to delete this coupon?</p>
                </div>
                <div class="px-5 py-4 border-t border-black/10 flex justify-end gap-2">
                    <button type="button" id="coupon-delete-cancel"
                        class="inline-flex items-center rounded-lg border border-black/10 px-3 py-2 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">
                        Cancel
                    </button>
                    <button type="button" id="coupon-delete-confirm"
                        class="inline-flex items-center rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusFilter = document.getElementById('status_filter');
    const categoryFilter = document.getElementById('category_filter');
    const resetButton = document.getElementById('coupon-filters-reset');
    const exportLink = document.getElementById('coupon-export-link');

    const previewModal = document.getElementById('coupon-preview-modal');
    const previewBackdrop = document.getElementById('coupon-preview-backdrop');
    const previewClose = document.getElementById('coupon-preview-close');
    const previewTitle = document.getElementById('coupon-preview-title');
    const previewImageWrap = document.getElementById('coupon-preview-image-wrap');
    const previewImage = document.getElementById('coupon-preview-image');
    const previewContent = document.getElementById('coupon-preview-content');
    const previewStatus = document.getElementById('coupon-preview-status');
    const previewExpires = document.getElementById('coupon-preview-expires');
    const previewShortDescription = document.getElementById('coupon-preview-short-description');
    const deleteModal = document.getElementById('coupon-delete-modal');
    const deleteBackdrop = document.getElementById('coupon-delete-backdrop');
    const deleteCancel = document.getElementById('coupon-delete-cancel');
    const deleteConfirm = document.getElementById('coupon-delete-confirm');
    let pendingDeleteForm = null;
    let deleteInFlight = false;
    let dt = null;

    const normalizePreviewImageUrl = function (value) {
        if (typeof value !== 'string') {
            return '';
        }

        const trimmed = value.trim();
        if (!trimmed) {
            return '';
        }

        const localMatch = trimmed.match(/^https?:\/\/(?:127\.0\.0\.1|localhost)(?::\d+)?(\/storage\/.+)$/i);
        if (localMatch) {
            return localMatch[1];
        }

        if (trimmed.startsWith('/')) {
            return trimmed;
        }

        if (trimmed.startsWith('storage/')) {
            return '/' + trimmed;
        }

        return trimmed;
    };

    dt = $('#coupons-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.simple_coupons.index') }}',
            data: function (d) {
                d.status = statusFilter ? statusFilter.value : '';
                d.category_id = categoryFilter ? categoryFilter.value : '';
            },
        },
        columns: [
            { data: 'sort_order', name: 'sort_order', orderable: true, searchable: false },
            { data: 'thumbnail_html', name: 'thumbnail', orderable: false, searchable: false },
            { data: 'title_html', name: 'title', orderable: true, searchable: true },
            { data: 'categories', name: 'categories', orderable: false, searchable: false },
            { data: 'listing_meta_html', name: 'hit_score', orderable: true, searchable: false },
            { data: 'status_html', name: 'status', orderable: true, searchable: false },
            { data: 'expires_display', name: 'expires_at', orderable: true, searchable: false },
            { data: 'actions_html', name: 'actions', orderable: false, searchable: false },
        ],
        order: [[0, 'asc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            search: '',
            searchPlaceholder: 'Search title, detail, or content...',
            processing: 'Loading...',
            emptyTable: 'No coupons yet.',
            zeroRecords: 'No matching coupons.',
            paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' },
        },
        drawCallback: function () {
            $('#coupons-table_filter label').contents().filter(function () {
                return this.nodeType === 3;
            }).remove();
        },
    });

    if (statusFilter) {
        statusFilter.addEventListener('change', function () {
            dt.ajax.reload();
        });
    }
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function () {
            dt.ajax.reload();
        });
    }
    if (resetButton) {
        resetButton.addEventListener('click', function () {
            if (statusFilter) {
                statusFilter.value = '';
            }
            if (categoryFilter) {
                categoryFilter.value = '';
            }
            dt.search('').ajax.reload();
        });
    }
    if (exportLink) {
        exportLink.addEventListener('click', function (event) {
            event.preventDefault();
            const baseUrl = exportLink.getAttribute('data-base-url') || exportLink.getAttribute('href') || '';
            if (!baseUrl) {
                return;
            }
            const url = new URL(baseUrl, window.location.origin);
            const searchTerm = dt ? dt.search() : '';
            if (searchTerm) {
                url.searchParams.set('search', searchTerm);
            }
            if (statusFilter && statusFilter.value) {
                url.searchParams.set('status', statusFilter.value);
            }
            if (categoryFilter && categoryFilter.value) {
                url.searchParams.set('category_id', categoryFilter.value);
            }
            window.location.href = url.toString();
        });
    }

    $('#coupons-table tbody').on('click', '[data-coupon-preview]', function (event) {
        event.preventDefault();
        const row = event.target.closest('td');
        const payloadNode = row ? row.querySelector('[data-coupon-preview-payload]') : null;
        if (!payloadNode || !previewModal) {
            return;
        }

        let payload = null;
        try {
            payload = JSON.parse(payloadNode.textContent || '{}');
        } catch (_error) {
            payload = null;
        }
        if (!payload) {
            return;
        }

        previewTitle.textContent = payload.title || 'Coupon preview';
        previewContent.innerHTML = payload.content_html || '<p>No details available.</p>';
        previewStatus.textContent = 'Status: ' + (payload.status || 'draft');
        previewExpires.textContent = 'Expires: ' + (payload.expires_at || '—');
        if (previewShortDescription) {
            if (payload.short_description) {
                previewShortDescription.textContent = payload.short_description;
                previewShortDescription.classList.remove('hidden');
            } else {
                previewShortDescription.textContent = '';
                previewShortDescription.classList.add('hidden');
            }
        }

        const imageUrl = normalizePreviewImageUrl(payload.thumbnail_image);
        if (imageUrl) {
            previewImage.src = imageUrl;
            previewImageWrap.classList.remove('hidden');
        } else {
            previewImage.src = '';
            previewImageWrap.classList.add('hidden');
        }

        previewModal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    });

    $('#coupons-table tbody').on('submit', '.js-delete-coupon-form', function (event) {
        if (!deleteModal) {
            return;
        }
        event.preventDefault();
        pendingDeleteForm = event.currentTarget;
        deleteModal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    });

    const closePreview = function () {
        if (!previewModal) {
            return;
        }
        previewModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    if (previewBackdrop) {
        previewBackdrop.addEventListener('click', closePreview);
    }
    if (previewClose) {
        previewClose.addEventListener('click', closePreview);
    }
    if (previewImage && previewImageWrap) {
        previewImage.addEventListener('error', function () {
            previewImage.src = '';
            previewImageWrap.classList.add('hidden');
        });
    }
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closePreview();
            closeDeleteConfirm();
        }
    });

    const closeDeleteConfirm = function () {
        if (!deleteModal) {
            return;
        }
        deleteModal.classList.add('hidden');
        pendingDeleteForm = null;
        if (previewModal && !previewModal.classList.contains('hidden')) {
            return;
        }
        document.body.classList.remove('overflow-hidden');
    };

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
            const targetForm = pendingDeleteForm;
            const actionUrl = targetForm.getAttribute('action');
            if (!actionUrl) {
                closeDeleteConfirm();
                return;
            }

            deleteInFlight = true;
            deleteConfirm.disabled = true;
            deleteConfirm.classList.add('opacity-60', 'cursor-not-allowed');

            const formData = new FormData(targetForm);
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
                    pendingDeleteForm = null;
                    closeDeleteConfirm();
                    if (dt) {
                        dt.ajax.reload(null, false);
                    }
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

    document.querySelectorAll('[data-faq-preview-toggle]').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            var item = toggle.closest('[data-faq-preview-item]');
            var panel = item ? item.querySelector('[data-faq-preview-panel]') : null;
            if (!panel) return;
            panel.classList.toggle('hidden');
        });
    });

});
</script>
@endpush
@endsection
