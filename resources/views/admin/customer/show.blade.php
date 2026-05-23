@extends('admin.layouts.app')

@section('title', 'Customer Details')
@section('page-title', 'Customer Details')

@push('styles')
<style>
    .customer-detail-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #615d59;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }
    .customer-detail-value {
        font-size: 0.875rem;
        font-weight: 500;
        color: rgba(0, 0, 0, 0.95);
        margin-top: 0.125rem;
    }
    .loading-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 50;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .spinner {
        width: 3rem;
        height: 3rem;
        border: 4px solid #fff;
        border-top-color: transparent;
        border-radius: 9999px;
        animation: customer-detail-spin 0.75s linear infinite;
    }
    @keyframes customer-detail-spin {
        to { transform: rotate(360deg); }
    }
    .fade-in {
        animation: fadeIn 0.3s ease-in;
    }
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* SweetAlert2 — DESIGN.md (customer detail actions) */
    .customer-swal-popup {
        border-radius: 12px !important;
        border: 1px solid rgba(0, 0, 0, 0.1) !important;
        padding: 1.5rem 1.5rem 1.25rem !important;
        box-shadow:
            0px 14px 28px rgba(0, 0, 0, 0.04),
            0px 7px 15px rgba(0, 0, 0, 0.02),
            0px 3px 7px rgba(0, 0, 0, 0.02) !important;
    }
    .customer-swal-title {
        font-size: 1.125rem !important;
        font-weight: 700 !important;
        color: rgba(0, 0, 0, 0.95) !important;
        letter-spacing: -0.02em !important;
        line-height: 1.3 !important;
    }
    .customer-swal-html {
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        color: #615d59 !important;
        line-height: 1.5 !important;
        margin-top: 0.5rem !important;
    }
    .customer-swal-actions {
        gap: 0.5rem !important;
        margin-top: 1.35rem !important;
    }
    .customer-swal-confirm,
    .customer-swal-cancel {
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        padding: 0.5rem 1.15rem !important;
        border-radius: 6px !important;
        margin: 0 !important;
        transition: background-color 0.15s ease, filter 0.15s ease !important;
    }
    .customer-swal-confirm {
        background: #0075de !important;
        color: #fff !important;
        border: 1px solid transparent !important;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
    }
    .customer-swal-confirm:hover {
        background: #005bab !important;
    }
    .customer-swal-confirm--danger {
        background: #dc2626 !important;
    }
    .customer-swal-confirm--danger:hover {
        background: #b91c1c !important;
    }
    .customer-swal-confirm--success {
        background: #1aae39 !important;
    }
    .customer-swal-confirm--success:hover {
        filter: brightness(0.95);
    }
    .customer-swal-cancel {
        background: rgba(0, 0, 0, 0.05) !important;
        color: rgba(0, 0, 0, 0.95) !important;
        border: 1px solid rgba(0, 0, 0, 0.1) !important;
    }
    .customer-swal-cancel:hover {
        background: rgba(0, 0, 0, 0.08) !important;
    }
    .customer-swal-icon {
        border-color: rgba(0, 0, 0, 0.08) !important;
    }
</style>
@endpush

@section('content')
<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay hidden">
    <div class="spinner"></div>
</div>

<div class="min-h-screen bg-[#f6f5f4]">
    <!-- Header -->
    <div class="bg-white border-b border-black/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Breadcrumb -->
                <div class="flex items-center space-x-2 text-sm text-[#615d59]">
                    <a href="{{ route('admin.users.customers.index') }}"
                        class="hover:text-[rgba(0,0,0,0.95)] transition-colors duration-200 font-medium">
                        <i class="fas fa-arrow-left mr-1"></i>Back to Customers
                    </a>
                    <span>/</span>
                    <span class="text-[rgba(0,0,0,0.95)] font-semibold">{{ $customer->name }}</span>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center space-x-3">
                    <button type="button" onclick="openEditModal('{{ $customer->username }}')"
                        class="px-4 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab] transition-colors duration-200 flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                        <i class="fas fa-edit mr-2"></i>Edit Customer
                    </button>
                    <div class="relative">
                        <button type="button" id="actionMenuBtn"
                            class="px-4 py-2 bg-white border border-black/10 text-[rgba(0,0,0,0.95)] text-sm font-semibold rounded-md hover:bg-black/[0.03] transition-colors duration-200 flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                            Actions
                            <i class="fas fa-chevron-down ml-2 text-xs"></i>
                        </button>
                        <div id="actionMenu"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg border border-black/10 shadow-[0px_4px_18px_rgba(0,0,0,0.04),0px_2px_8px_rgba(0,0,0,0.02)] opacity-0 invisible transition-all duration-200 z-50">
                            <div class="py-1">
                                @if($customer->account_status !== 'suspended' && $customer->account_status !== 'expired' && $customer->account_status
                                !== 'invited')
                                <button type="button"
                                    class="w-full text-left px-4 py-2.5 text-sm font-medium text-[rgba(0,0,0,0.95)] hover:bg-[#f6f5f4] rounded-md mx-1"
                                    onclick="toggleStatus('{{ $customer->username }}')">
                                    <i class="fas fa-toggle-{{ $customer->account_status === 'active' ? 'on' : 'off' }} mr-2 text-[#615d59]"></i>
                                    {{ $customer->account_status === 'active' ? 'Deactivate' : 'Activate' }}
                                </button>
                                @endif
                                @if($customer->is_blacklisted)
                                <button type="button"
                                    class="w-full text-left px-4 py-2.5 text-sm font-medium text-[#1aae39] hover:bg-[#f6f5f4] rounded-md mx-1"
                                    onclick="unblacklistCustomer('{{ $customer->username }}')">
                                    <i class="fas fa-user-check mr-2"></i>Remove from blacklist
                                </button>
                                @else
                                <button type="button"
                                    class="w-full text-left px-4 py-2.5 text-sm font-medium text-red-700 hover:bg-red-50/80 rounded-md mx-1"
                                    onclick="blacklistCustomer('{{ $customer->username }}')">
                                    <i class="fas fa-user-slash mr-2"></i>Add to blacklist
                                </button>
                                @endif
                                <div class="border-t border-black/10 my-1"></div>
                                <button type="button"
                                    class="w-full text-left px-4 py-2.5 text-sm font-medium text-red-700 hover:bg-red-50/80 rounded-md mx-1"
                                    onclick="deleteCustomer('{{ $customer->username }}')">
                                    <i class="fas fa-trash-alt mr-2"></i>Delete customer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Profile hero -->
        <div class="bg-white rounded-xl border border-black/10 p-6 sm:p-8 mb-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04),0px_2px_8px_rgba(0,0,0,0.02)]">
            <div class="flex flex-col lg:flex-row lg:items-stretch gap-8 lg:gap-10">
                <div class="flex flex-col sm:flex-row sm:items-center gap-5 min-w-0 lg:flex-1">
                    <div class="flex-shrink-0">
                        <img class="h-20 w-20 rounded-full border-2 border-black/10 shadow-sm"
                             src="https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=0075de&color=fff&size=128"
                             alt="{{ $customer->name }}">
                    </div>
                    <div class="min-w-0 flex-1">
                        <h1 class="text-2xl sm:text-[1.625rem] font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px] leading-tight">{{ $customer->name }}</h1>
                        <p class="text-[#615d59] font-medium mt-1 truncate" title="{{ $customer->email }}">{{ $customer->email }}</p>
                        @if($customer->username)
                        <p class="text-sm text-[#a39e98] mt-1.5 font-mono">
                            <i class="fas fa-at text-[#615d59] mr-1" aria-hidden="true"></i>{{ $customer->username }}
                        </p>
                        @endif
                        <div class="flex flex-wrap items-center gap-2 mt-4">
                            @include('admin.customer.partials.account-status-pill', ['blacklisted' => $customer->is_blacklisted, 'status' => $customer->account_status])
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-auto lg:min-w-[16.5rem] lg:max-w-xs shrink-0 border-t border-black/10 lg:border-t-0 lg:border-l lg:pl-8 pt-6 lg:pt-0">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-black/10 bg-[#f2f9ff] text-[#0075de]">
                            <i class="fas fa-history text-sm" aria-hidden="true"></i>
                        </span>
                        <h3 class="text-base font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Timeline</h3>
                    </div>
                    <ol class="space-y-5">
                        <li class="relative pl-9">
                            <span class="absolute left-0 top-0.5 flex h-7 w-7 items-center justify-center rounded-full border border-black/10 bg-[#f2f9ff] text-[#0075de] text-xs">
                                <i class="fas fa-user-plus" aria-hidden="true"></i>
                            </span>
                            <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Account created</p>
                            <p class="text-xs text-[#615d59] mt-0.5">{{ $customer->created_at->format('M d, Y · H:i') }}</p>
                        </li>
                        @if($customer->email_verified_at)
                        <li class="relative pl-9">
                            <span class="absolute left-0 top-0.5 flex h-7 w-7 items-center justify-center rounded-full border border-black/10 bg-[#f2f9ff] text-[#0075de] text-xs">
                                <i class="fas fa-envelope-open-text" aria-hidden="true"></i>
                            </span>
                            <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Email verified</p>
                            <p class="text-xs text-[#615d59] mt-0.5">{{ $customer->email_verified_at->format('M d, Y · H:i') }}</p>
                        </li>
                        @endif
                        @if($customer->updated_at && $customer->updated_at != $customer->created_at)
                        <li class="relative pl-9">
                            <span class="absolute left-0 top-0.5 flex h-7 w-7 items-center justify-center rounded-full border border-black/10 bg-[#fafafa] text-[#615d59] text-xs">
                                <i class="fas fa-pen" aria-hidden="true"></i>
                            </span>
                            <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Last updated</p>
                            <p class="text-xs text-[#615d59] mt-0.5">{{ $customer->updated_at->format('M d, Y · H:i') }}</p>
                        </li>
                        @endif
                    </ol>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Main column -->
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white rounded-xl border border-black/10 p-6 sm:p-8 shadow-[0px_4px_18px_rgba(0,0,0,0.04),0px_2px_8px_rgba(0,0,0,0.02)]">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6 pb-6 border-b border-black/10">
                        <div class="flex items-start gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-black/10 bg-[#f2f9ff] text-[#0075de]">
                                <i class="fas fa-id-card" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Customer information</h2>
                                <p class="text-sm text-[#615d59] mt-0.5">Email, phone, and date of birth</p>
                            </div>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                        <div class="border-b border-black/[0.06] sm:border-0 pb-5 sm:pb-0 sm:col-span-2">
                            <dt class="customer-detail-label">Email</dt>
                            <dd class="customer-detail-value space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span>{{ $customer->email }}</span>
                                    @if($customer->email_verified_at)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#f2f9ff] px-2 py-0.5 text-[11px] font-semibold tracking-wide text-[#097fe8]">
                                        <i class="fas fa-check-circle text-[10px]" aria-hidden="true"></i> Verified
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-700 border border-red-100">
                                        <i class="fas fa-times-circle text-[10px]" aria-hidden="true"></i> Unverified
                                    </span>
                                    @endif
                                </div>
                                @unless($customer->email_verified_at)
                                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                    <span class="text-[#dd5b00] text-sm font-medium"><i class="fas fa-exclamation-circle mr-1" aria-hidden="true"></i>Verification pending</span>
                                    <button type="button" onclick="sendVerificationEmail('{{ $customer->username }}')"
                                        class="inline-flex items-center w-fit px-3 py-1.5 text-xs font-semibold bg-[#0075de] text-white rounded-md hover:bg-[#005bab] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                                        <i class="fas fa-envelope mr-1.5" aria-hidden="true"></i>{{ $customer->account_status === 'invited' ? 'Resend verification' : 'Send verification' }}
                                    </button>
                                </div>
                                @endunless
                            </dd>
                        </div>
                        <div class="border-b border-black/[0.06] sm:border-0 pb-5 sm:pb-0">
                            <dt class="customer-detail-label">Phone</dt>
                            <dd class="customer-detail-value">{{ $customer->phone ?: '—' }}</dd>
                        </div>
                        <div class="border-b border-black/[0.06] sm:border-0 pb-5 sm:pb-0">
                            <dt class="customer-detail-label">Date of birth</dt>
                            <dd class="customer-detail-value">{{ $customer->dob ? $customer->dob->format('M d, Y') : 'Not provided' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04),0px_2px_8px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-black/10 bg-[#f2f9ff] text-[#0075de]">
                            <i class="fas fa-chart-pie text-sm" aria-hidden="true"></i>
                        </span>
                        <h3 class="text-base font-bold text-[rgba(0,0,0,0.95)] tracking-tight">At a glance</h3>
                    </div>
                    <ul class="divide-y divide-black/10 rounded-lg border border-black/10 overflow-hidden">
                        <li class="flex items-center justify-between gap-3 bg-[#fafafa] px-4 py-3">
                            <span class="text-xs font-semibold text-[#615d59]">User ID</span>
                            <span class="text-sm font-mono font-semibold text-[rgba(0,0,0,0.95)]">#{{ $customer->id }}</span>
                        </li>
                        <li class="flex items-center justify-between gap-3 px-4 py-3">
                            <span class="text-xs font-semibold text-[#615d59]">Status</span>
                            @include('admin.customer.partials.account-status-pill', ['blacklisted' => $customer->is_blacklisted, 'status' => $customer->account_status])
                        </li>
                        <li class="flex items-center justify-between gap-3 px-4 py-3 bg-[#fafafa]">
                            <span class="text-xs font-semibold text-[#615d59]">Member since</span>
                            <span class="text-xs font-semibold text-[rgba(0,0,0,0.95)]">{{ $customer->created_at->format('M Y') }}</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04),0px_2px_8px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-black/10 bg-[#f2f9ff] text-[#0075de]">
                            <i class="fas fa-bolt text-sm" aria-hidden="true"></i>
                        </span>
                        <h3 class="text-base font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Quick actions</h3>
                    </div>
                    <p class="text-xs text-[#615d59] mb-4">Edit lives in the top bar. Use these for status and moderation.</p>
                    <div class="space-y-2">
                        @if($customer->account_status !== 'suspended' && $customer->account_status !== 'expired' && $customer->account_status !== 'invited')
                        <button type="button" onclick="toggleStatus('{{ $customer->username }}')"
                            class="w-full flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-md border border-black/10 bg-black/[0.04] text-[rgba(0,0,0,0.95)] hover:bg-black/[0.07] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                            <i class="fas fa-toggle-{{ $customer->account_status === 'active' ? 'on' : 'off' }} mr-2" aria-hidden="true"></i>
                            {{ $customer->account_status === 'active' ? 'Deactivate account' : 'Activate account' }}
                        </button>
                        @endif
                        @if($customer->is_blacklisted)
                        <button type="button" onclick="unblacklistCustomer('{{ $customer->username }}')"
                            class="w-full flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-md bg-[#1aae39] text-white hover:brightness-95 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                            <i class="fas fa-user-check mr-2" aria-hidden="true"></i>Remove from blacklist
                        </button>
                        @else
                        <button type="button" onclick="blacklistCustomer('{{ $customer->username }}')"
                            class="w-full flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-md bg-red-600 text-white hover:bg-red-700 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                            <i class="fas fa-user-slash mr-2" aria-hidden="true"></i>Add to blacklist
                        </button>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

<!-- Edit Customer Modal -->
<div id="editCustomerModal" class="admin-modal-overlay z-50 hidden overflow-y-auto fade-in">
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
        <div class="admin-system-card max-w-lg w-full my-6 sm:my-10 fade-in overflow-hidden shadow-[0px_14px_28px_rgba(0,0,0,0.04),0px_7px_15px_rgba(0,0,0,0.02)]">
            <!-- Modal Header -->
            <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-black/10 bg-white flex items-start justify-between gap-4">
                <div class="flex items-start gap-3 min-w-0">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-black/10 bg-[#f2f9ff] text-[#0075de]">
                        <i class="fas fa-user-edit text-lg" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0 pt-0.5">
                        <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px] leading-tight">Edit customer</h3>
                        <p class="text-sm text-[#615d59] font-medium mt-1">Update profile fields and account status.</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditModal()" aria-label="Close"
                    class="shrink-0 text-[#a39e98] hover:text-[#615d59] p-2 rounded-lg hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors">
                    <i class="fas fa-times text-lg" aria-hidden="true"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="flex-1 overflow-y-auto px-5 sm:px-6 py-5 bg-[#fafafa] max-h-[min(70vh,32rem)]">
                <div id="edit-customer-errors" class="hidden mb-4 rounded-xl border border-red-200/90 bg-red-50/90 p-4">
                    <div class="flex items-start gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-700">
                            <i class="fas fa-exclamation-circle text-sm" aria-hidden="true"></i>
                        </span>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-bold text-red-900">Fix the following</h4>
                            <ul id="edit-customer-error-list" class="mt-2 text-sm text-red-800/90 list-disc list-inside space-y-1"></ul>
                        </div>
                    </div>
                </div>

                <div id="edit-customer-success" class="hidden mb-4 rounded-xl border border-emerald-200/90 bg-emerald-50/90 p-4">
                    <div class="flex items-start gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                            <i class="fas fa-check text-sm" aria-hidden="true"></i>
                        </span>
                        <p id="edit-customer-success-message" class="text-sm font-medium text-emerald-900 pt-1"></p>
                    </div>
                </div>

                <form id="edit-customer-form" class="rounded-xl border border-black/10 bg-white p-5 sm:p-6 shadow-[0px_1px_3px_rgba(0,0,0,0.04)]">
                    <input type="hidden" id="edit_customer_id" name="customer_id">

                    <div class="flex items-center gap-2 pb-4 mb-5 border-b border-black/10">
                        <i class="fas fa-id-card text-[#0075de] text-sm" aria-hidden="true"></i>
                        <span class="text-sm font-bold text-[rgba(0,0,0,0.95)]">Basic information</span>
                    </div>

                    <div class="grid grid-cols-1 gap-5">
                        <div>
                            <label for="edit_name" class="block text-xs font-semibold text-[#615d59] uppercase tracking-wide mb-1.5">Full name <span class="text-red-600 normal-case">*</span></label>
                            <input type="text" id="edit_name" name="name" required autocomplete="name"
                                class="w-full px-3 py-2.5 text-sm bg-white border border-[#dddddd] rounded-md text-[rgba(0,0,0,0.95)] placeholder-[#a39e98] focus:outline-none focus:ring-2 focus:ring-[#097fe8]/30 focus:border-[#097fe8] transition-shadow">
                            <span class="text-red-600 text-xs mt-1 block hidden" id="error_name"></span>
                        </div>
                        <div>
                            <label for="edit_email" class="block text-xs font-semibold text-[#615d59] uppercase tracking-wide mb-1.5">Email <span class="text-red-600 normal-case">*</span></label>
                            <input type="email" id="edit_email" name="email" required autocomplete="email"
                                class="w-full px-3 py-2.5 text-sm bg-white border border-[#dddddd] rounded-md text-[rgba(0,0,0,0.95)] placeholder-[#a39e98] focus:outline-none focus:ring-2 focus:ring-[#097fe8]/30 focus:border-[#097fe8] transition-shadow">
                            <span class="text-red-600 text-xs mt-1 block hidden" id="error_email"></span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="edit_phone" class="block text-xs font-semibold text-[#615d59] uppercase tracking-wide mb-1.5">Phone</label>
                                <input type="text" id="edit_phone" name="phone" autocomplete="tel"
                                    class="w-full px-3 py-2.5 text-sm bg-white border border-[#dddddd] rounded-md text-[rgba(0,0,0,0.95)] placeholder-[#a39e98] focus:outline-none focus:ring-2 focus:ring-[#097fe8]/30 focus:border-[#097fe8] transition-shadow">
                                <span class="text-red-600 text-xs mt-1 block hidden" id="error_phone"></span>
                            </div>
                            <div>
                                <label for="edit_dob" class="block text-xs font-semibold text-[#615d59] uppercase tracking-wide mb-1.5">Date of birth</label>
                                <input type="date" id="edit_dob" name="dob"
                                    class="w-full px-3 py-2.5 text-sm bg-white border border-[#dddddd] rounded-md text-[rgba(0,0,0,0.95)] focus:outline-none focus:ring-2 focus:ring-[#097fe8]/30 focus:border-[#097fe8] transition-shadow">
                                <span class="text-red-600 text-xs mt-1 block hidden" id="error_dob"></span>
                            </div>
                        </div>
                        <div>
                            <label for="edit_account_status" class="block text-xs font-semibold text-[#615d59] uppercase tracking-wide mb-1.5">Account status <span class="text-red-600 normal-case">*</span></label>
                            <select id="edit_account_status" name="account_status" required
                                class="w-full px-3 py-2.5 text-sm bg-white border border-[#dddddd] rounded-md text-[rgba(0,0,0,0.95)] focus:outline-none focus:ring-2 focus:ring-[#097fe8]/30 focus:border-[#097fe8] disabled:bg-[#f6f5f4] disabled:cursor-not-allowed disabled:text-[#a39e98] transition-shadow"
                                disabled>
                                <option value="pending">Pending</option>
                                <option value="invited">Invited</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                            <span class="text-red-600 text-xs mt-1 block hidden" id="error_account_status"></span>
                            <div id="account_status_help" role="status" class="mt-3 flex items-start gap-2.5 rounded-lg border px-3 py-2.5 text-xs font-medium bg-[#fff8f0] border-[#dd5b00]/25 text-[#615d59]">
                                <i class="fas fa-info-circle mt-0.5 text-[#dd5b00]" aria-hidden="true"></i>
                                <span>Account status can only be changed after the email is verified.</span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="px-5 sm:px-6 py-4 border-t border-black/10 bg-white flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-3">
                <button type="button" onclick="closeEditModal()"
                    class="w-full sm:w-auto px-4 py-2.5 text-sm font-semibold text-[rgba(0,0,0,0.95)] bg-black/[0.04] border border-black/10 rounded-md hover:bg-black/[0.07] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors">
                    Cancel
                </button>
                <button type="button" id="edit-customer-submit" onclick="submitEditForm()"
                    class="w-full sm:w-auto px-5 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-md hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors shadow-sm">
                    <i class="fas fa-check mr-2" aria-hidden="true"></i>Save changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Action Menu Script -->
@push('scripts')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const actionMenuBtn = document.getElementById('actionMenuBtn');
    const actionMenu = document.getElementById('actionMenu');

    actionMenuBtn.addEventListener('click', function() {
        actionMenu.classList.toggle('opacity-0');
        actionMenu.classList.toggle('invisible');
    });

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!actionMenuBtn.contains(event.target) && !actionMenu.contains(event.target)) {
            actionMenu.classList.add('opacity-0', 'invisible');
        }
    });
});

/** SweetAlert2 options aligned with admin DESIGN.md */
function customerSwalDialog(options) {
    const confirmVariant = options.confirmVariant || 'primary';
    const { confirmVariant: _cv, ...swalOpts } = options;
    const confirmClass =
        confirmVariant === 'danger'
            ? 'customer-swal-confirm customer-swal-confirm--danger'
            : confirmVariant === 'success'
                ? 'customer-swal-confirm customer-swal-confirm--success'
                : 'customer-swal-confirm';
    return {
        buttonsStyling: false,
        width: '28rem',
        customClass: {
            popup: 'customer-swal-popup',
            title: 'customer-swal-title',
            htmlContainer: 'customer-swal-html',
            actions: 'customer-swal-actions',
            confirmButton: confirmClass,
            cancelButton: 'customer-swal-cancel',
            icon: 'customer-swal-icon',
        },
        ...swalOpts,
    };
}

// Action functions
async function toggleStatus(customerUsername) {
    const result = await Swal.fire(customerSwalDialog({
        title: 'Toggle account status?',
        text: 'This switches the customer between active and inactive. Continue?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, update status',
        cancelButtonText: 'Cancel',
        focusCancel: true,
        showLoaderOnConfirm: true,
        preConfirm: async () => {
            try {
                const response = await fetch(`/admin/users/customers/${encodeURIComponent(customerUsername)}/toggle-status`, {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || data.message || 'Failed to toggle status');
                }

                return data;
            } catch (error) {
                Swal.showValidationMessage(`Error: ${error.message}`);
                return false;
            }
        },
        allowOutsideClick: () => !Swal.isLoading()
    }));

    if (result.isConfirmed && result.value) {
        Swal.fire(customerSwalDialog({
            icon: 'success',
            title: 'Status updated',
            text: result.value.message || 'Customer status was updated.',
            confirmButtonText: 'Done',
            confirmVariant: 'success',
            showCancelButton: false,
        })).then(() => {
            window.location.reload();
        });
    }
}

async function blacklistCustomer(customerUsername) {
    const result = await Swal.fire(customerSwalDialog({
        title: 'Blacklist this customer?',
        text: 'They will not be able to access the platform until removed from the blacklist.',
        icon: 'warning',
        showCancelButton: true,
        confirmVariant: 'danger',
        confirmButtonText: 'Yes, blacklist',
        cancelButtonText: 'Cancel',
        focusCancel: true,
        showLoaderOnConfirm: true,
        preConfirm: async () => {
            try {
                const response = await fetch(`/admin/users/${encodeURIComponent(customerUsername)}/blacklist`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || data.message || 'Failed to blacklist customer');
                }

                return data;
            } catch (error) {
                Swal.showValidationMessage(`Error: ${error.message}`);
                return false;
            }
        },
        allowOutsideClick: () => !Swal.isLoading()
    }));

    if (result.isConfirmed && result.value) {
        Swal.fire(customerSwalDialog({
            icon: 'success',
            title: 'Customer blacklisted',
            text: result.value.message || 'This customer has been blacklisted.',
            confirmButtonText: 'Done',
            confirmVariant: 'success',
            showCancelButton: false,
        })).then(() => {
            window.location.reload();
        });
    }
}

async function unblacklistCustomer(customerUsername) {
    const result = await Swal.fire(customerSwalDialog({
        title: 'Remove from blacklist?',
        text: 'They will regain access to the platform according to their account status.',
        icon: 'question',
        showCancelButton: true,
        confirmVariant: 'success',
        confirmButtonText: 'Yes, remove',
        cancelButtonText: 'Cancel',
        focusCancel: true,
        showLoaderOnConfirm: true,
        preConfirm: async () => {
            try {
                const response = await fetch(`/admin/users/${encodeURIComponent(customerUsername)}/unblacklist`, {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || data.message || 'Failed to remove from blacklist');
                }

                return data;
            } catch (error) {
                Swal.showValidationMessage(`Error: ${error.message}`);
                return false;
            }
        },
        allowOutsideClick: () => !Swal.isLoading()
    }));

    if (result.isConfirmed && result.value) {
        Swal.fire(customerSwalDialog({
            icon: 'success',
            title: 'Blacklist removed',
            text: result.value.message || 'This customer can access the platform again.',
            confirmButtonText: 'Done',
            confirmVariant: 'success',
            showCancelButton: false,
        })).then(() => {
            window.location.reload();
        });
    }
}

async function deleteCustomer(customerUsername) {
    const result = await Swal.fire(customerSwalDialog({
        title: 'Delete this customer?',
        text: 'This cannot be undone. Customers with active orders may be blocked.',
        icon: 'warning',
        showCancelButton: true,
        confirmVariant: 'danger',
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel',
        focusCancel: true,
        showLoaderOnConfirm: true,
        preConfirm: async () => {
            try {
                const response = await fetch(`/admin/users/customers/${encodeURIComponent(customerUsername)}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || data.message || 'Failed to delete customer');
                }

                return data;
            } catch (error) {
                Swal.showValidationMessage(`Error: ${error.message}`);
                return false;
            }
        },
        allowOutsideClick: () => !Swal.isLoading()
    }));

    if (result.isConfirmed && result.value) {
        Swal.fire(customerSwalDialog({
            icon: 'success',
            title: 'Customer deleted',
            text: result.value.message || 'The customer record was removed.',
            confirmButtonText: 'Back to list',
            confirmVariant: 'primary',
            showCancelButton: false,
        })).then(() => {
            window.location.href = '{{ route("admin.users.customers.index") }}';
        });
    }
}

// Edit Customer Modal Functions
async function openEditModal(customerUsername) {
    const modal = document.getElementById('editCustomerModal');
    const form = document.getElementById('edit-customer-form');
    const errorContainer = document.getElementById('edit-customer-errors');
    const successContainer = document.getElementById('edit-customer-success');
    
    // Hide messages
    errorContainer.classList.add('hidden');
    successContainer.classList.add('hidden');
    
    // Show loading state
    form.style.opacity = '0.5';
    form.style.pointerEvents = 'none';
    
    try {
        const editUrl = `/admin/users/customers/${encodeURIComponent(customerUsername)}/edit`;
        const response = await fetch(editUrl, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        if (response.ok) {
            const data = await response.json();
            const customer = data.customer;

            // Populate form fields
            document.getElementById('edit_customer_id').value = customer.id;
            document.getElementById('edit_name').value = customer.name || '';
            document.getElementById('edit_email').value = customer.email || '';
            document.getElementById('edit_phone').value = customer.phone || '';
            document.getElementById('edit_dob').value = customer.dob ? customer.dob.split(' ')[0] : '';
            
            // Handle account status field based on email verification
            const accountStatusField = document.getElementById('edit_account_status');
            const accountStatusHelp = document.getElementById('account_status_help');
            const isEmailVerified = customer.email_verified_at !== null && customer.email_verified_at !== undefined;
            
            const hintVerified = 'mt-3 flex items-start gap-2.5 rounded-lg border px-3 py-2.5 text-xs font-medium bg-emerald-50/95 border-emerald-200/90 text-emerald-900';
            const hintPending = 'mt-3 flex items-start gap-2.5 rounded-lg border px-3 py-2.5 text-xs font-medium bg-[#fff8f0] border-[#dd5b00]/25 text-[#615d59]';
            if (isEmailVerified) {
                accountStatusField.disabled = false;
                accountStatusField.value = customer.account_status || 'active';
                accountStatusHelp.className = hintVerified;
                accountStatusHelp.innerHTML = '<i class="fas fa-check-circle mt-0.5 text-emerald-600" aria-hidden="true"></i><span>Email verified — you can update account status.</span>';
            } else {
                accountStatusField.disabled = true;
                accountStatusField.value = customer.account_status || 'pending';
                accountStatusHelp.className = hintPending;
                accountStatusHelp.innerHTML = '<i class="fas fa-info-circle mt-0.5 text-[#dd5b00]" aria-hidden="true"></i><span>Account status can only be changed after the email is verified.</span>';
            }

            // Store username for form submission
            form.dataset.customerUsername = customer.username || customerUsername;

            // Show modal
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        } else {
            const error = await response.json();
            Swal.fire(customerSwalDialog({
                icon: 'error',
                title: 'Couldn’t load customer',
                text: error.error || 'Unknown error',
                confirmButtonText: 'Close',
                confirmVariant: 'primary',
                showCancelButton: false,
            }));
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire(customerSwalDialog({
            icon: 'error',
            title: 'Something went wrong',
            text: 'We couldn’t load this customer. Please try again.',
            confirmButtonText: 'Close',
            confirmVariant: 'primary',
            showCancelButton: false,
        }));
    } finally {
        // Restore form state
        form.style.opacity = '1';
        form.style.pointerEvents = 'auto';
    }
}

function closeEditModal() {
    const modal = document.getElementById('editCustomerModal');
    const form = document.getElementById('edit-customer-form');
    const errorContainer = document.getElementById('edit-customer-errors');
    const successContainer = document.getElementById('edit-customer-success');
    
    modal.classList.add('hidden');
    document.body.style.overflow = '';
    
    // Reset form
    form.reset();
    errorContainer.classList.add('hidden');
    successContainer.classList.add('hidden');
    
    // Clear error messages
    document.querySelectorAll('[id^="error_"]').forEach(el => {
        el.classList.add('hidden');
        el.textContent = '';
    });
}

async function submitEditForm() {
    const form = document.getElementById('edit-customer-form');
    const customerId = document.getElementById('edit_customer_id').value;
    const customerUsername = form.dataset.customerUsername || '{{ $customer->username }}';
    const errorContainer = document.getElementById('edit-customer-errors');
    const errorList = document.getElementById('edit-customer-error-list');
    const successContainer = document.getElementById('edit-customer-success');
    const successMessage = document.getElementById('edit-customer-success-message');
    const submitButton = document.getElementById('edit-customer-submit');

    // Hide previous messages
    errorContainer.classList.add('hidden');
    successContainer.classList.add('hidden');
    
    // Clear previous error messages
    document.querySelectorAll('[id^="error_"]').forEach(el => {
        el.classList.add('hidden');
        el.textContent = '';
    });
    
    // Get form data
    const formData = new FormData(form);
    const data = {};
    const accountStatusField = document.getElementById('edit_account_status');
    
    formData.forEach((value, key) => {
        if (key !== 'customer_id') {
            // Only include account_status if the field is enabled (email verified)
            if (key === 'account_status' && accountStatusField.disabled) {
                // Skip account_status if disabled (email not verified)
                return;
            }
            data[key] = value;
        }
    });
    
    const originalButtonText = submitButton ? submitButton.innerHTML : '';
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i>Saving…';
    }
    
    try {
        const updateUrl = `/admin/users/customers/${encodeURIComponent(customerUsername)}`;
        const response = await fetch(updateUrl, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (response.ok) {
            // Show success message
            successMessage.textContent = result.message || 'Customer updated successfully';
            successContainer.classList.remove('hidden');
            
            // Reload page after 1.5 seconds to show updated data
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            // Show error messages
            if (result.errors) {
                const errors = [];
                Object.keys(result.errors).forEach(field => {
                    const fieldErrors = result.errors[field];
                    fieldErrors.forEach(error => {
                        errors.push(error);
                    });
                    
                    // Show field-specific error
                    const errorElement = document.getElementById(`error_${field}`);
                    if (errorElement) {
                        errorElement.textContent = fieldErrors[0];
                        errorElement.classList.remove('hidden');
                    }
                });
                
                errorList.innerHTML = errors.map(error => `<li>${error}</li>`).join('');
                errorContainer.classList.remove('hidden');
            } else {
                errorList.innerHTML = `<li>${result.error || result.message || 'An error occurred while updating the customer'}</li>`;
                errorContainer.classList.remove('hidden');
            }
        }
    } catch (error) {
        console.error('Error:', error);
        errorList.innerHTML = '<li>An error occurred while updating the customer. Please try again.</li>';
        errorContainer.classList.remove('hidden');
    } finally {
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonText;
        }
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('editCustomerModal');
    if (event.target === modal) {
        closeEditModal();
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modal = document.getElementById('editCustomerModal');
        if (!modal.classList.contains('hidden')) {
            closeEditModal();
        }
    }
});

// Loading Overlay Helper Functions
function showLoadingOverlay() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.classList.remove('hidden');
    }
}

function hideLoadingOverlay() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.classList.add('hidden');
    }
}

// Send Verification Email Function
async function sendVerificationEmail(customerUsername) {
    const result = await Swal.fire(customerSwalDialog({
        title: 'Send verification email?',
        text: 'The customer will get a link to verify their email and set a password.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Send email',
        cancelButtonText: 'Cancel',
        focusCancel: true,
        showLoaderOnConfirm: true,
        preConfirm: async () => {
            try {
                const response = await fetch(`/admin/users/customers/${encodeURIComponent(customerUsername)}/send-verification`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || data.message || 'Failed to send verification email');
                }

                return data;
            } catch (error) {
                Swal.showValidationMessage(`Error: ${error.message}`);
                return false;
            }
        },
        allowOutsideClick: () => !Swal.isLoading()
    }));

    if (result.isConfirmed && result.value) {
        Swal.fire(customerSwalDialog({
            icon: 'success',
            title: 'Email sent',
            text: result.value.message || 'Verification email was sent.',
            confirmButtonText: 'Done',
            confirmVariant: 'success',
            showCancelButton: false,
        })).then(() => {
            window.location.reload();
        });
    }
}
</script>
@endpush
@endsection
