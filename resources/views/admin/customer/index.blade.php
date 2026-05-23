@extends('admin.layouts.app')

@section('title', 'Customer Management')
@section('page-title', 'Customer Management')

@push('styles')
<style>
    .sticky-header {
        transition: all 0.3s ease-in-out;
        backdrop-filter: blur(10px);
    }

    .sticky-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.8);
        z-index: -1;
    }

    /* Enhanced Checkbox Styles */
    .custom-checkbox {
        position: relative;
        display: inline-flex;
        align-items: center;
        cursor: pointer;
    }

    .custom-checkbox input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    .checkbox-visual {
        position: relative;
        width: 20px;
        height: 20px;
        background: white;
        border: 2px solid #d1d5db;
        border-radius: 6px;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .custom-checkbox:hover .checkbox-visual {
        border-color: #0075de;
        box-shadow: 0 0 0 3px rgba(0, 117, 222, 0.12);
        transform: scale(1.05);
    }

    .custom-checkbox input:checked + .checkbox-visual {
        background-color: #0075de;
        border-color: #0075de;
        box-shadow: 0 0 0 3px rgba(0, 117, 222, 0.22);
    }

    .custom-checkbox input:focus + .checkbox-visual {
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 117, 222, 0.28);
    }

    .checkbox-checkmark {
        opacity: 0;
        transform: scale(0.3);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        color: white;
        font-weight: bold;
    }

    .custom-checkbox input:checked + .checkbox-visual .checkbox-checkmark {
        opacity: 1;
        transform: scale(1);
    }

    /* Animation for checkmark */
    @keyframes checkmark-bounce {
        0% {
            transform: scale(0.3);
        }
        50% {
            transform: scale(1.2);
        }
        100% {
            transform: scale(1);
        }
    }

    .custom-checkbox input:checked + .checkbox-visual .checkbox-checkmark {
        animation: checkmark-bounce 0.3s ease-out;
    }

    /* Enhanced hover effects for table rows */
    .customer-row:hover .checkbox-visual {
        border-color: #0075de;
        box-shadow: 0 0 0 2px rgba(0, 117, 222, 0.1);
    }

    /* Focus styles for accessibility */
    .custom-checkbox input:focus-visible + .checkbox-visual {
        outline: 2px solid #0075de;
        outline-offset: 2px;
    }

    /* Disabled state */
    .custom-checkbox input:disabled + .checkbox-visual {
        opacity: 0.5;
        cursor: not-allowed;
        background-color: #f3f4f6;
        border-color: #d1d5db;
    }

    /* High contrast mode support */
    @media (prefers-contrast: high) {
        .checkbox-visual {
            border-width: 3px;
        }
        
        .custom-checkbox input:checked + .checkbox-visual {
            background-color: #d68a05;
            border-color: #d68a05;
        }
    }

    /* Reduced motion support */
    @media (prefers-reduced-motion: reduce) {
        .checkbox-visual,
        .checkbox-checkmark {
            transition: none;
        }
        
        .custom-checkbox input:checked + .checkbox-visual .checkbox-checkmark {
            animation: none;
        }
    }

    /* Screen reader only text */
    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    /* Modal backdrop and body scroll lock */
    .modal-open {
        overflow: hidden;
        position: fixed;
        width: 100%;
        height: 100%;
    }

    .modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 40;
    }

    /* Clickable rows — hover via cell backgrounds (matches shops table) */
    .customer-row {
        cursor: pointer;
    }

    .customer-admin-shadow {
        box-shadow: rgba(0, 0, 0, 0.04) 0px 4px 18px, rgba(0, 0, 0, 0.027) 0px 2.025px 7.84688px,
            rgba(0, 0, 0, 0.02) 0px 0.8px 2.925px, rgba(0, 0, 0, 0.01) 0px 0.175px 1.04062px;
    }

    /* Customer table — same structure as admin/shops #shops-table */
    #customers-table {
        border-collapse: collapse;
        width: 100%;
    }

    #customers-table thead th {
        padding: 0.875rem 1.25rem;
        text-align: left;
        font-size: 0.6875rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #6b7280;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
        white-space: nowrap;
    }

    #customers-table thead th:first-child {
        padding-left: 1.5rem;
        width: 3rem;
    }

    #customers-table thead th:last-child {
        padding-right: 1.5rem;
        text-align: right;
    }

    #customers-table tbody td {
        padding: 1rem 1.25rem;
        font-size: 0.875rem;
        color: #374151;
        border-bottom: 1px solid #f3f4f6;
        background: #fff;
        transition: background 0.15s ease;
        vertical-align: middle;
    }

    #customers-table tbody tr:nth-child(even) td {
        background: #fafafa;
    }

    #customers-table tbody tr:hover td {
        background: #f3f4f6 !important;
    }

    #customers-table tbody td:first-child {
        padding-left: 1.5rem;
    }

    #customers-table tbody td:nth-child(2) .customer-cell-name {
        color: #111827;
    }

    #customers-table tbody td:last-child {
        padding-right: 1.5rem;
        text-align: right;
    }

    #customers-table tbody tr:last-child td {
        border-bottom: none;
    }

    #customers-table .customer-cell-name {
        font-size: 0.875rem;
        font-weight: 600;
        line-height: 1.35;
        color: #111827;
    }

    #customers-table .customer-cell-meta {
        font-size: 0.8125rem;
        font-weight: 400;
        color: #6b7280;
        line-height: 1.4;
        margin-top: 0.125rem;
    }

    #customers-table .customer-cell-date {
        font-size: 0.875rem;
        font-weight: 400;
        font-variant-numeric: tabular-nums;
        color: #374151;
    }

    #customers-table .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 1px solid #e5e7eb;
        object-fit: cover;
        flex-shrink: 0;
    }

    /* Pagination — shops-style footer strip */
    .customer-table-foot {
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
    }

    .customer-table-foot .text-gray-700 {
        color: #374151 !important;
    }

    .customer-table-foot .text-gray-500 {
        color: #6b7280 !important;
    }

    .customer-table-foot .border-gray-300 {
        border-color: #e5e7eb !important;
    }

    .customer-table-foot a:hover {
        color: #111827 !important;
        background-color: #f3f4f6 !important;
    }

    .customer-table-foot [aria-current="page"] span {
        background-color: #1f2937 !important;
        color: #ffffff !important;
        border-color: #1f2937 !important;
        font-weight: 600;
    }

    /* Compact filters — single height, lining numerals for counts */
    .customer-filters-toolbar .customer-filter-input {
        min-height: 2.25rem;
    }

    .customer-filters-toolbar .customer-filter-date {
        color-scheme: light;
    }
</style>
@endpush

@section('content')
<div class="p-6 w-full customer-admin-page">
    <div class="space-y-4">
    <!-- Page Header -->
    <div class="z-40 bg-white rounded-xl border border-black/10 px-6 py-5 customer-admin-shadow sticky-header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">Customers</h1>
                <p class="text-[#615d59] mt-1 text-sm font-medium">Manage accounts with role <span class="inline-flex items-center px-2 py-0.5 text-[12px] font-semibold tracking-[0.0125em] text-[#097fe8] bg-[#f2f9ff] rounded-full">customer</span> in users.</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap justify-end">
                <a href="{{ route('admin.users.customers.import.sample') }}"
                    class="inline-flex items-center px-4 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] text-sm font-semibold rounded-md border border-black/10 hover:bg-black/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors"
                    download>
                    <i class="fas fa-file-csv mr-2"></i>Sample CSV
                </a>
                <input type="file" id="customerImportFile" name="file" accept=".csv,.txt,text/csv" class="hidden" aria-hidden="true">
                <button type="button" id="importCsvBtn"
                    class="inline-flex items-center px-4 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] text-sm font-semibold rounded-md border border-black/10 hover:bg-black/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors">
                    <i class="fas fa-file-upload mr-2"></i>Import CSV
                </button>
                <button type="button" id="exportBtn" class="inline-flex items-center px-4 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] text-sm font-semibold rounded-md border border-black/10 hover:bg-black/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors" onclick="exportCustomers()">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
                <button type="button" class="inline-flex items-center px-4 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors" onclick="openCreateModal(); return false;">
                    <i class="fas fa-plus mr-2"></i>Add Customer
                </button>
            </div>
        </div>
    </div>

    <!-- Filters — one-line toolbar (scroll on narrow viewports) -->
    <div class="bg-white rounded-xl border border-black/10 overflow-hidden customer-admin-shadow">
        <form method="GET" action="{{ route('admin.users.customers.index') }}" id="filterForm"
            class="customer-filters-toolbar px-4 py-2.5 sm:px-5 sm:py-3 bg-[#fafafa]/80 border-b border-black/10">
            <div class="flex flex-nowrap items-center gap-2 sm:gap-3 overflow-x-auto pb-0.5 -mx-0.5 px-0.5 [scrollbar-width:thin]">
                <div class="relative flex-1 min-w-[10.5rem] max-w-xl shrink">
                    <label for="search" class="sr-only">Search by name, email, or phone</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                        placeholder="Name, email, phone…"
                        class="customer-filter-input w-full min-w-0 pl-9 pr-9 py-2 text-sm border border-[#dddddd] rounded-[4px] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] bg-white text-[rgba(0,0,0,0.9)] placeholder-[#a39e98]">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                        <i class="fas fa-search text-[#a39e98] text-xs"></i>
                    </div>
                    <div id="searchClearBtn" class="absolute inset-y-0 right-0 pr-2.5 flex items-center cursor-pointer hidden text-[#a39e98] hover:text-[#615d59]">
                        <i class="fas fa-times text-sm"></i>
                    </div>
                </div>

                <div class="w-[8.25rem] sm:w-[8.5rem] shrink-0">
                    <label for="status" class="sr-only">Account status</label>
                    <select name="status" id="status" title="Account status"
                        class="customer-filter-input w-full py-2 px-2.5 text-sm border border-[#dddddd] rounded-[4px] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] bg-white text-[rgba(0,0,0,0.9)]">
                        <option value="">All statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="blacklisted" {{ request('status') == 'blacklisted' ? 'selected' : '' }}>Blacklisted</option>
                    </select>
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <label for="date_from" class="sr-only">Registered from date</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" title="Registered from"
                        class="customer-filter-input customer-filter-date w-[9.25rem] min-w-[9.25rem] py-2 px-2 text-sm border border-[#dddddd] rounded-[4px] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] bg-white text-[rgba(0,0,0,0.9)]">
                    <span class="text-xs text-[#a39e98] px-0.5 select-none shrink-0" aria-hidden="true">–</span>
                    <label for="date_to" class="sr-only">Registered to date</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" title="Registered to"
                        class="customer-filter-input customer-filter-date w-[9.25rem] min-w-[9.25rem] py-2 px-2 text-sm border border-[#dddddd] rounded-[4px] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] bg-white text-[rgba(0,0,0,0.9)]">
                </div>

                <button type="button" onclick="clearAllFilters()"
                    class="inline-flex items-center px-3 py-2 ml-auto pl-1 shrink-0 bg-black/5 text-[rgba(0,0,0,0.95)] text-xs sm:text-sm font-semibold rounded-[4px] border border-black/10 hover:bg-black/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-1 transition-colors whitespace-nowrap">
                    <i class="fas fa-times mr-1.5 text-[11px] sm:text-sm" aria-hidden="true"></i>Clear
                </button>
            </div>
        </form>
    </div>

    <!-- Customers Table (chrome matches admin/shops index table) -->
    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white w-full shadow-sm">
        <div class="overflow-x-auto">
            <table id="customers-table" class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            <div class="flex items-center justify-start">
                                <label class="custom-checkbox">
                                    <input type="checkbox" id="select-all" aria-label="Select all customers">
                                    <div class="checkbox-visual">
                                        <div class="checkbox-checkmark">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Joined</th>
                    </tr>
                </thead>
                @include('admin.customer.partials.table')
            </table>
        </div>

        <!-- Pagination -->
        @include('admin.customer.partials.pagination')
    </div>
    </div>
</div>

<!-- Fixed Position Bulk Delete Button -->
<div id="bulk-actions" class="fixed bottom-6 right-6 z-50 hidden">
    <button id="bulk-delete-btn"
        class="inline-flex items-center px-6 py-3 bg-red-600 text-white text-sm font-medium rounded-lg shadow-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105">
        <i class="fas fa-trash mr-2"></i>
        <span id="bulk-delete-text">Delete Selected</span>
    </button>
</div>

<!-- Bulk Delete Confirmation Modal -->
<div id="bulk-delete-modal" class="admin-modal-overlay z-50 hidden">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="admin-system-card max-w-md w-full overflow-hidden">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa]">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-red-50 border border-red-200/80 flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Delete Selected Customers</h3>
                </div>
            </div>

            <div class="px-6 py-4 bg-white">
                <p class="text-sm font-medium text-[#615d59]">
                    Are you sure you want to delete <span id="bulk-delete-count"
                        class="font-semibold text-red-600">0</span> selected customers? This action cannot be undone.
                </p>
                <div id="bulk-delete-customers-info" class="mt-3 p-3 bg-[#fafafa] border border-black/10 rounded-[8px]">
                    <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">
                        Customers to delete:
                    </p>
                    <ul id="bulk-delete-customer-names" class="mt-2 text-sm font-medium text-[#615d59] list-disc list-inside"></ul>
                </div>
                <div class="mt-3 p-3 bg-[#fff8f0] border border-[#dd5b00]/25 rounded-[8px]">
                    <p class="text-sm font-medium text-[#615d59]">
                        <strong class="text-[#dd5b00]">Warning:</strong> Customers with active orders cannot be deleted.
                    </p>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-black/10 bg-[#fafafa] flex justify-end gap-3">
                <button type="button" id="cancel-bulk-delete"
                    class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    Cancel
                </button>
                <button type="button" id="confirm-bulk-delete"
                    class="px-4 py-2.5 text-sm font-semibold text-white bg-red-600 border border-transparent rounded-[8px] hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    <span id="bulk-delete-btn-text">Delete Selected</span>
                    <i id="bulk-delete-btn-spinner" class="fas fa-spinner fa-spin ml-2 hidden" style="display:none"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Create Customer Modal -->
<div id="create-customer-modal" class="admin-modal-overlay z-50 hidden">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="admin-system-card max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa] sticky top-0 z-10">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg border border-black/10 bg-white flex items-center justify-center">
                            <i class="fas fa-user-plus text-[#0075de] text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Add New Customer</h3>
                            <p class="text-sm font-medium text-[#615d59] mt-0.5">Create a new customer account</p>
                        </div>
                    </div>
                    <button type="button" id="close-create-modal" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form id="create-customer-form" class="px-6 py-4">
                <!-- Error Messages Container -->
                <div id="create-customer-errors" class="hidden mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle text-red-500 mt-0.5 mr-2"></i>
                        <div class="flex-1">
                            <h4 class="text-sm font-semibold text-red-800 mb-2">Please fix the following errors:</h4>
                            <ul id="create-customer-error-list" class="text-sm text-red-700 list-disc list-inside space-y-1"></ul>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name Field -->
                    <div class="md:col-span-2">
                        <label for="customer_name" class="block text-sm font-semibold text-[#615d59] mb-2">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" id="customer_name" name="name" required
                                class="w-full pl-10 pr-4 py-2.5 text-sm border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] bg-white text-[rgba(0,0,0,0.9)]"
                                placeholder="Enter customer full name">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user  text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Customer's full legal name</p>
                    </div>

                    <!-- Email Field -->
                    <div class="md:col-span-2">
                        <label for="customer_email" class="block text-sm font-semibold text-[#615d59] mb-2">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="email" id="customer_email" name="email" required
                                class="w-full pl-10 pr-4 py-2.5 text-sm border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] bg-white text-[rgba(0,0,0,0.9)]"
                                placeholder="customer@example.com">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Unique email address for login</p>
                    </div>

                    <!-- Phone Field -->
                    <div>
                        <label for="customer_phone" class="block text-sm font-semibold text-[#615d59] mb-2">
                            Phone Number
                        </label>
                        <div class="relative">
                            <input type="tel" id="customer_phone" name="phone"
                                class="w-full pl-10 pr-4 py-2.5 text-sm border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] bg-white text-[rgba(0,0,0,0.9)]"
                                placeholder="+1 (555) 123-4567">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Optional contact number</p>
                    </div>

                    <!-- Date of Birth Field -->
                    <div>
                        <label for="customer_dob" class="block text-sm font-semibold text-[#615d59] mb-2">
                            Date of Birth
                        </label>
                        <div class="relative">
                            <input type="date" id="customer_dob" name="dob"
                                class="w-full pl-10 pr-4 py-2.5 text-sm border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] bg-white text-[rgba(0,0,0,0.9)]"
                                max="{{ date('Y-m-d', strtotime('-18 years')) }}">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Optional date of birth</p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-8 pt-6 border-t border-black/10 bg-[#fafafa] -mx-6 px-6 py-4 flex justify-end gap-3">
                    <button type="button" id="cancel-create-customer"
                        class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                        Cancel
                    </button>
                    <button type="submit" id="submit-create-customer"
                        class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                        <span id="create-customer-btn-text">Create Customer</span>
                        <i id="create-customer-btn-spinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/admin/js/customer.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Global variables
        let selectedCustomers = [];
        let scrollPosition = 0;

        // Ensure bulk delete button container is hidden on page load
        const bulkActions = document.getElementById('bulk-actions');
        if (bulkActions) {
            bulkActions.classList.add('hidden');
        }

        // Initialize the page
        init();

        // Modal scroll lock functions
        function lockBodyScroll() {
            scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
            document.body.style.position = 'fixed';
            document.body.style.top = `-${scrollPosition}px`;
            document.body.style.width = '100%';
            document.body.classList.add('modal-open');
        }

        function unlockBodyScroll() {
            document.body.style.position = '';
            document.body.style.top = '';
            document.body.style.width = '';
            document.body.classList.remove('modal-open');
            window.scrollTo(0, scrollPosition);
        }

        function init() {
            // Initialize bulk delete button state first
            selectedCustomers = [];
            
            // Force hide the bulk delete button container
            const bulkActions = document.getElementById('bulk-actions');
            if (bulkActions) {
                bulkActions.classList.add('hidden');
            }
            
            updateBulkDeleteButton();
            setupEventListeners();
        }

        function setupEventListeners() {
            // Bulk delete modal controls
            document.getElementById('bulk-delete-btn').addEventListener('click', openBulkDeleteModal);
            document.getElementById('cancel-bulk-delete').addEventListener('click', closeBulkDeleteModal);
            document.getElementById('confirm-bulk-delete').addEventListener('click', confirmBulkDelete);

            // Create customer modal controls
            document.getElementById('close-create-modal').addEventListener('click', closeCreateModal);
            document.getElementById('cancel-create-customer').addEventListener('click', closeCreateModal);
            document.getElementById('create-customer-form').addEventListener('submit', handleCreateCustomer);

            const importCsvBtn = document.getElementById('importCsvBtn');
            const customerImportFile = document.getElementById('customerImportFile');
            if (importCsvBtn && customerImportFile) {
                importCsvBtn.addEventListener('click', function() {
                    customerImportFile.click();
                });
                customerImportFile.addEventListener('change', handleCustomerCsvImport);
            }

            // Select all checkbox
            document.getElementById('select-all').addEventListener('change', toggleSelectAll);

            // Search functionality
            const searchInput = document.getElementById('search');
            const searchClearBtn = document.getElementById('searchClearBtn');

            // Show/hide clear button
            searchInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    searchClearBtn.classList.remove('hidden');
                } else {
                    searchClearBtn.classList.add('hidden');
                }
            });

            // Clear search
            searchClearBtn.addEventListener('click', function() {
                searchInput.value = '';
                this.classList.add('hidden');
                document.getElementById('filterForm').submit();
            });

            // Close modal on outside click
            document.getElementById('bulk-delete-modal').addEventListener('click', function(e) {
                if (e.target === this) closeBulkDeleteModal();
            });
            document.getElementById('create-customer-modal').addEventListener('click', function(e) {
                if (e.target === this) closeCreateModal();
            });
        }

        // Go to customer detail page (slug normalized to avoid // in path)
        function goToCustomerDetail(username) {
            const slug = String(username ?? '').trim().replace(/^\/+|\/+$/g, '');
            if (!slug) {
                return;
            }
            window.location.href = @json(url('/admin/users/customers')).replace(/\/$/, '') + '/' + encodeURIComponent(slug);
        }

        // Toggle select all
        function toggleSelectAll() {
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.customer-checkbox');
            
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
            
            updateSelectedCustomers();
        }

        function updateSelectedCustomers() {
            selectedCustomers = Array.from(document.querySelectorAll('.customer-checkbox:checked')).map(cb => cb.value);
            updateBulkDeleteButton();
        }

        function updateBulkDeleteButton() {
            const bulkActions = document.getElementById('bulk-actions');
            const bulkDeleteText = document.getElementById('bulk-delete-text');
            const selectAll = document.getElementById('select-all');
            const totalCheckboxes = document.querySelectorAll('.customer-checkbox').length;
            
            // Always hide the button container first
            if (bulkActions) {
                bulkActions.classList.add('hidden');
            }
            
            if (selectedCustomers.length > 0) {
                // Only show button container if there are selected customers
                if (bulkActions) {
                    bulkActions.classList.remove('hidden');
                }
                if (bulkDeleteText) {
                bulkDeleteText.textContent = `Delete Selected (${selectedCustomers.length})`;
                }
            }
            
            // Update select all checkbox state
            if (selectAll && totalCheckboxes > 0) {
                selectAll.checked = selectedCustomers.length === totalCheckboxes;
            } else if (selectAll) {
                selectAll.checked = false;
            }
        }

        // Bulk delete functions
        function openBulkDeleteModal() {
            if (selectedCustomers.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'No Selection',
                    text: 'Please select customers to delete',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc2626'
                });
                return;
            }
            
            document.getElementById('bulk-delete-count').textContent = selectedCustomers.length;
            
            // Get customer names for selected customers
            const selectedCustomerNames = selectedCustomers.map(id => {
                const checkbox = document.querySelector(`input[value="${id}"]`);
                const row = checkbox.closest('tr');
                const nameCell = row.querySelector('td:nth-child(2) .customer-cell-name');
                return nameCell ? nameCell.textContent : 'Unknown Customer';
            });
            
            // Update the modal with customer names
            const customerNamesList = document.getElementById('bulk-delete-customer-names');
            customerNamesList.innerHTML = selectedCustomerNames.map(name => `<li>${name}</li>`).join('');
            
            lockBodyScroll();
            document.getElementById('bulk-delete-modal').classList.remove('hidden');
        }

        function closeBulkDeleteModal() {
            document.getElementById('bulk-delete-modal').classList.add('hidden');
            unlockBodyScroll();
        }

        async function confirmBulkDelete() {
            if (selectedCustomers.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'No Selection',
                    text: 'No customers selected',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc2626'
                });
                return;
            }
            
            const bulkDeleteBtn = document.getElementById('confirm-bulk-delete');
            const bulkDeleteBtnText = document.getElementById('bulk-delete-btn-text');
            const bulkDeleteBtnSpinner = document.getElementById('bulk-delete-btn-spinner');
            
            bulkDeleteBtn.disabled = true;
            bulkDeleteBtnText.textContent = 'Deleting...';
            bulkDeleteBtnSpinner.classList.remove('hidden');
            
            try {
                const response = await fetch(`/admin/users/customers/bulk-delete`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'Cache-Control': 'no-cache, no-store, must-revalidate',
                        'Pragma': 'no-cache'
                    },
                    cache: 'no-store',
                    body: JSON.stringify({
                        customer_ids: selectedCustomers
                    })
                });
                
                let data;
                try {
                    data = await response.json();
                } catch (jsonError) {
                    // If response is not JSON, get text
                    const text = await response.text();
                    throw new Error(text || 'Invalid response from server');
                }
                
                if (response.ok && data.success) {
                    // Check if there are any errors to show in a more detailed way
                    if (data.errors && data.errors.length > 0) {
                        // Partial success - show success with error details
                        let errorHtml = '<div style="text-align: left; margin-top: 15px;">';
                        errorHtml += '<p style="font-weight: 600; margin-bottom: 10px; color: #dc2626;">Customers that could not be deleted:</p>';
                        errorHtml += '<ul style="list-style: none; padding: 0; margin: 0;">';
                        
                        data.errors.forEach(error => {
                            const customerName = error.customer_name || `Customer ID ${error.customer_id}`;
                            let message = error.message || 'Unable to delete';
                            
                            // Make message more user-friendly
                            if (message.includes('active orders')) {
                                message = 'This customer has active orders. Please complete or cancel all orders before deleting.';
                            }
                            
                            errorHtml += `<li style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">`;
                            errorHtml += `<strong style="color: #1f2937;">${customerName}</strong><br>`;
                            errorHtml += `<span style="color: #6b7280; font-size: 0.9em;">${message}</span>`;
                            errorHtml += `</li>`;
                        });
                        
                        errorHtml += '</ul></div>';
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Partially Successful',
                            html: `<p style="margin-bottom: 0;">${data.message}</p>${errorHtml}`,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#d68a05',
                            width: '600px'
                        }).then(() => {
                            closeBulkDeleteModal();
                            selectedCustomers = [];
                            updateBulkDeleteButton();
                            location.reload();
                        });
                    } else {
                        // Full success
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: data.message,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#d68a05'
                        }).then(() => {
                            closeBulkDeleteModal();
                            selectedCustomers = [];
                            updateBulkDeleteButton();
                            location.reload();
                        });
                    }
                } else {
                    // Complete failure - show all errors
                    let errorHtml = '<div style="text-align: left; margin-top: 15px;">';
                    errorHtml += '<p style="margin-bottom: 15px;">' + (data.message || 'Failed to delete customers') + '</p>';
                    
                    if (data.errors && Array.isArray(data.errors) && data.errors.length > 0) {
                        errorHtml += '<p style="font-weight: 600; margin-bottom: 10px; color: #dc2626;">Details:</p>';
                        errorHtml += '<ul style="list-style: none; padding: 0; margin: 0;">';
                        
                        data.errors.forEach(error => {
                            const customerName = error.customer_name || `Customer ID ${error.customer_id}`;
                            let message = error.message || 'Unable to delete';
                            
                            // Make message more user-friendly
                            if (message.includes('active orders')) {
                                message = 'This customer has active orders. Please complete or cancel all orders before deleting.';
                            }
                            
                            errorHtml += `<li style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">`;
                            errorHtml += `<strong style="color: #1f2937;">${customerName}</strong><br>`;
                            errorHtml += `<span style="color: #6b7280; font-size: 0.9em;">${message}</span>`;
                            errorHtml += `</li>`;
                        });
                        
                        errorHtml += '</ul>';
                    }
                    
                    errorHtml += '</div>';
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Unable to Delete Customers',
                        html: errorHtml,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#dc2626',
                        width: '600px'
                    }).then(() => {
                        closeBulkDeleteModal();
                    });
                }
            } catch (error) {
                console.error('Error deleting customers:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'An error occurred while deleting customers',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc2626'
                }).then(() => {
                    closeBulkDeleteModal();
                });
            } finally {
                bulkDeleteBtn.disabled = false;
                bulkDeleteBtnText.textContent = 'Delete Selected';
                bulkDeleteBtnSpinner.classList.add('hidden');
            }
        }

        async function handleCustomerCsvImport() {
            const input = document.getElementById('customerImportFile');
            const btn = document.getElementById('importCsvBtn');
            if (!input || !input.files || !input.files.length) {
                return;
            }
            const file = input.files[0];
            input.value = '';

            const originalHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Importing…';
            }

            const formData = new FormData();
            formData.append('file', file);

            try {
                const response = await fetch('{{ route('admin.users.customers.import') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                let data = {};
                try {
                    data = await response.json();
                } catch (e) {
                    throw new Error('Invalid response from server');
                }

                if (!response.ok) {
                    const msg = data.message || (data.errors && data.errors.file && data.errors.file[0]) || 'Import failed';
                    Swal.fire({
                        icon: 'error',
                        title: 'Import failed',
                        text: msg,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#dc2626',
                    });
                    return;
                }

                let html = '<p class="text-left">' + (data.message || 'Done.') + '</p>';
                if (data.errors && data.errors.length) {
                    html += '<ul class="text-left text-sm mt-3 max-h-48 overflow-y-auto space-y-1 list-disc pl-5">';
                    const cap = 15;
                    data.errors.slice(0, cap).forEach(function(err) {
                        html += '<li>Row ' + err.row + ': ' + err.message + '</li>';
                    });
                    if (data.errors.length > cap) {
                        html += '<li>… and ' + (data.errors.length - cap) + ' more</li>';
                    }
                    html += '</ul>';
                }

                Swal.fire({
                    icon: data.imported > 0 ? 'success' : 'warning',
                    title: 'Import finished',
                    html: html,
                    confirmButtonText: 'OK',
                    confirmButtonColor: data.imported > 0 ? '#0075de' : '#d68a05',
                    width: '32rem',
                }).then(function() {
                    if (typeof window.applyCustomerFilters === 'function') {
                        window.applyCustomerFilters(1);
                    }
                });
            } catch (err) {
                console.error('Import error:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Import failed',
                    text: err.message || 'Could not upload the file.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc2626',
                });
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            }
        }

        // Export customers (fetch + blob — avoids cancelled navigation when removing a synthetic <a> after click)
        async function exportCustomers() {
            const exportBtn = document.getElementById('exportBtn');
            const originalText = exportBtn.innerHTML;

            exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Exporting...';
            exportBtn.disabled = true;

            const form = document.getElementById('filterForm');
            const formData = new FormData(form);
            const params = new URLSearchParams();
            for (const [key, value] of formData.entries()) {
                if (value !== null && String(value).trim() !== '') {
                    params.append(key, value);
                }
            }
            params.set('export', '1');

            const exportUrl = `{{ route('admin.users.customers.index') }}?${params.toString()}`;

            try {
                const response = await fetch(exportUrl, {
                    method: 'GET',
                    credentials: 'same-origin',
                    cache: 'no-store',
                    headers: {
                        'Accept': 'text/csv,*/*;q=0.8',
                    },
                });

                if (!response.ok) {
                    throw new Error('Server returned ' + response.status);
                }

                const contentType = (response.headers.get('content-type') || '').toLowerCase();
                if (contentType.includes('text/html')) {
                    throw new Error('You may need to sign in again. Refresh the page and try Export.');
                }

                const disposition = response.headers.get('content-disposition') || '';
                let filename = 'customers-' + new Date().toISOString().slice(0, 19).replace(/[:T]/g, '-') + '.csv';
                const match = disposition.match(/filename\*?=(?:UTF-8'')?["']?([^"';]+)/i);
                if (match && match[1]) {
                    filename = decodeURIComponent(match[1].trim());
                }

                const blob = await response.blob();
                const blobUrl = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = blobUrl;
                link.download = filename;
                link.rel = 'noopener';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(blobUrl);
            } catch (err) {
                console.error('Export failed:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Export failed',
                    text: err.message || 'Could not download the export.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc2626',
                });
            } finally {
                exportBtn.innerHTML = originalText;
                exportBtn.disabled = false;
            }
        }

        // Create customer modal functions
        function openCreateModal() {
            // Reset form
            document.getElementById('create-customer-form').reset();
            hideCreateCustomerErrors();
            
            // Show modal
            lockBodyScroll();
            document.getElementById('create-customer-modal').classList.remove('hidden');
            
            // Focus on first input
            setTimeout(() => {
                document.getElementById('customer_name').focus();
            }, 100);
        }

        function closeCreateModal() {
            document.getElementById('create-customer-modal').classList.add('hidden');
            unlockBodyScroll();
            hideCreateCustomerErrors();
            document.getElementById('create-customer-form').reset();
        }

        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function showCreateCustomerErrors(errors) {
            const errorContainer = document.getElementById('create-customer-errors');
            const errorList = document.getElementById('create-customer-error-list');
            
            errorList.innerHTML = '';
            
            if (typeof errors === 'string') {
                errorList.innerHTML = `<li>${errors}</li>`;
            } else if (typeof errors === 'object') {
                Object.keys(errors).forEach(key => {
                    const fieldErrors = Array.isArray(errors[key]) ? errors[key] : [errors[key]];
                    fieldErrors.forEach(error => {
                        const li = document.createElement('li');
                        li.textContent = `${key}: ${error}`;
                        errorList.appendChild(li);
                    });
                });
            }
            
            errorContainer.classList.remove('hidden');
            
            // Scroll to error
            errorContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function hideCreateCustomerErrors() {
            document.getElementById('create-customer-errors').classList.add('hidden');
            document.getElementById('create-customer-error-list').innerHTML = '';
        }

        async function handleCreateCustomer(e) {
            e.preventDefault();
            
            hideCreateCustomerErrors();
            
            const form = e.target;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('submit-create-customer');
            const submitBtnText = document.getElementById('create-customer-btn-text');
            const submitBtnSpinner = document.getElementById('create-customer-btn-spinner');
            
            // Disable submit button
            submitBtn.disabled = true;
            submitBtnText.textContent = 'Creating...';
            submitBtnSpinner.classList.remove('hidden');
            
            try {
                const response = await fetch('{{ route("admin.users.customers.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'Cache-Control': 'no-cache, no-store, must-revalidate',
                        'Pragma': 'no-cache'
                    },
                    cache: 'no-store',
                    body: JSON.stringify({
                        name: formData.get('name'),
                        email: formData.get('email'),
                        phone: formData.get('phone') || null,
                        dob: formData.get('dob') || null
                    })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.message || 'Customer created successfully',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#d68a05'
                    }).then(() => {
                        closeCreateModal();
                        location.reload();
                    });
                } else {
                    // Handle validation errors
                    if (data.errors) {
                        showCreateCustomerErrors(data.errors);
                    } else {
                        showCreateCustomerErrors(data.message || 'Failed to create customer');
                    }
                }
            } catch (error) {
                console.error('Error creating customer:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while creating the customer',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc2626'
                });
            } finally {
                submitBtn.disabled = false;
                submitBtnText.textContent = 'Create Customer';
                submitBtnSpinner.classList.add('hidden');
            }
        }

        // Global functions for inline event handlers
        window.goToCustomerDetail = goToCustomerDetail;
        window.updateSelectedCustomers = updateSelectedCustomers;
        window.exportCustomers = exportCustomers;
        window.openCreateModal = openCreateModal;
    });
</script>
@endpush
