@extends('admin.layouts.app')

@section('title', 'Login Sessions')
@section('page-title', 'User Login Sessions')

@push('styles')
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
        padding: 1rem;
    }

    .pagination-wrapper nav {
        background: white;
        border-radius: 12px;
        border: 1px solid rgba(0, 0, 0, 0.1);
        box-shadow:
            0px 4px 18px rgba(0, 0, 0, 0.04),
            0px 2.025px 7.84688px rgba(0, 0, 0, 0.027),
            0px 0.8px 2.925px rgba(0, 0, 0, 0.02),
            0px 0.175px 1.04062px rgba(0, 0, 0, 0.01);
        padding: 0.5rem;
    }

    .pagination-wrapper button {
        transition: all 0.2s ease-in-out;
    }

    .pagination-wrapper button:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.1);
    }

    .pagination-wrapper span {
        cursor: default;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Login Sessions</h1>
            <p class="mt-1 text-sm font-medium text-[#615d59]">Monitor user login activity and session information</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <button id="exportSessions" class="inline-flex items-center px-4 py-2 border border-black/10 rounded-[8px] text-sm font-semibold text-[#615d59] bg-white hover:bg-[#f6f5f4] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                <i class="fas fa-download mr-2"></i>
                Export CSV
            </button>
            <button id="refreshSessions" class="inline-flex items-center px-4 py-2 border border-transparent rounded-[8px] text-sm font-semibold text-white bg-[#0075de] hover:bg-[#005bab] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                <i class="fas fa-sync-alt mr-2"></i>
                Refresh
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <div class="admin-system-card overflow-hidden">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-10 h-10 rounded-[8px] bg-[#f2f9ff] flex items-center justify-center">
                        <i class="fas fa-users text-xl text-[#0075de]"></i>
                    </div>
                    <div class="ml-4 w-0 flex-1 min-w-0">
                        <dl>
                            <dt class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide truncate">Total Sessions</dt>
                            <dd class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums mt-0.5" id="total-sessions">{{ $stats['total_sessions'] ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-system-card overflow-hidden">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-10 h-10 rounded-[8px] bg-[#e8f7eb] flex items-center justify-center">
                        <i class="fas fa-circle text-xl text-[#1aae39]"></i>
                    </div>
                    <div class="ml-4 w-0 flex-1 min-w-0">
                        <dl>
                            <dt class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide truncate">Active Sessions</dt>
                            <dd class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums mt-0.5" id="active-sessions">{{ $stats['active_sessions'] ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-system-card overflow-hidden">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-10 h-10 rounded-[8px] bg-[#f2f9ff] flex items-center justify-center">
                        <i class="fas fa-calendar-day text-xl text-[#0075de]"></i>
                    </div>
                    <div class="ml-4 w-0 flex-1 min-w-0">
                        <dl>
                            <dt class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide truncate">Today</dt>
                            <dd class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums mt-0.5" id="today-sessions">{{ $stats['today_sessions'] ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-system-card overflow-hidden">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-10 h-10 rounded-[8px] bg-[#f3eef8] flex items-center justify-center">
                        <i class="fas fa-calendar-week text-xl text-[#391c57]"></i>
                    </div>
                    <div class="ml-4 w-0 flex-1 min-w-0">
                        <dl>
                            <dt class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide truncate">This Week</dt>
                            <dd class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums mt-0.5" id="week-sessions">{{ $stats['this_week_sessions'] ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-system-card overflow-hidden">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-10 h-10 rounded-[8px] bg-[#f2f9ff] flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-xl text-[#0075de]"></i>
                    </div>
                    <div class="ml-4 w-0 flex-1 min-w-0">
                        <dl>
                            <dt class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide truncate">This Month</dt>
                            <dd class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums mt-0.5" id="month-sessions">{{ $stats['this_month_sessions'] ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="admin-system-card p-6">
        <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight mb-4">Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-sm font-semibold text-[#615d59]">Search User</label>
                <input type="text" id="search" name="search" placeholder="Name or email..." class="mt-1 block w-full border border-black/10 rounded-[8px] shadow-sm focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] sm:text-sm px-3 py-2 bg-white">
            </div>
            <div>
                <label for="role" class="block text-sm font-semibold text-[#615d59]">Role</label>
                <select id="role" name="role" class="mt-1 block w-full border border-black/10 rounded-[8px] shadow-sm focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] sm:text-sm px-3 py-2 bg-white">
                    <option value="">All Roles</option>
                    <option value="admin">Admin</option>
                    <option value="vendor">Vendor</option>
                    <option value="customer">Customer</option>
                </select>
            </div>
            <div>
                <label for="status" class="block text-sm font-semibold text-[#615d59]">Status</label>
                <select id="status" name="status" class="mt-1 block w-full border border-black/10 rounded-[8px] shadow-sm focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] sm:text-sm px-3 py-2 bg-white">
                    <option value="">All Sessions</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div>
                <label for="date_range" class="block text-sm font-semibold text-[#615d59]">Date Range</label>
                <select id="date_range" name="date_range" class="mt-1 block w-full border border-black/10 rounded-[8px] shadow-sm focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] sm:text-sm px-3 py-2 bg-white">
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                    <option value="custom">Custom Range</option>
                </select>
            </div>
        </div>
        <div class="mt-4 flex space-x-3">
            <button id="applyFilters" class="inline-flex items-center px-4 py-2 border border-transparent rounded-[8px] shadow-sm text-sm font-semibold text-white bg-[#0075de] hover:bg-[#005bab] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                Apply Filters
            </button>
            <button id="clearFilters" class="inline-flex items-center px-4 py-2 border border-black/10 rounded-[8px] shadow-sm text-sm font-semibold text-[#615d59] bg-white hover:bg-[#f6f5f4] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                Clear Filters
            </button>
        </div>
    </div>

    <!-- Sessions Table -->
    <div class="admin-system-card overflow-hidden">
        <div class="admin-system-card-header px-4 py-3">
            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Login Sessions</h3>
        </div>
        <div class="overflow-hidden">
            <table class="w-full divide-y divide-black/10">
                <thead class="bg-[#fafafa]">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#615d59] uppercase tracking-wider w-1/4">User</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#615d59] uppercase tracking-wider w-1/6 hidden md:table-cell">Device</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#615d59] uppercase tracking-wider w-1/6 hidden lg:table-cell">Location</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#615d59] uppercase tracking-wider w-1/6">Login Time</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#615d59] uppercase tracking-wider w-1/12">Status</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-[#615d59] uppercase tracking-wider w-1/12">Actions</th>
                    </tr>
                </thead>
                <tbody id="sessionsTableBody" class="bg-white divide-y divide-black/10">
                    <!-- Sessions will be loaded here via AJAX -->
                </tbody>
            </table>
        </div>
        <div id="sessionsPagination" class="px-4 py-3 border-t border-black/10">
            <!-- Pagination will be loaded here -->
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="hidden text-center py-8">
        <i class="fas fa-spinner fa-spin text-2xl text-[#a39e98]"></i>
        <p class="mt-2 text-sm font-medium text-[#615d59]">Loading sessions...</p>
    </div>
</div>

<!-- Session Details Modal -->
<div id="sessionModal" class="hidden admin-modal-overlay overflow-y-auto h-full w-full z-50">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="w-11/12 md:w-3/4 lg:w-1/2 admin-system-card p-6">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-black/10">
                <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Session Details</h3>
                <button type="button" id="closeModal" class="text-[#a39e98] hover:text-[#615d59] rounded-[4px] p-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="sessionDetails" class="space-y-4">
                <!-- Session details will be loaded here -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentPage = 1;
    let currentFilters = {};

    // Load sessions on page load
    loadSessions();

    // Event listeners
    document.getElementById('applyFilters').addEventListener('click', function() {
        currentFilters = {
            search: document.getElementById('search').value,
            role: document.getElementById('role').value,
            status: document.getElementById('status').value,
            date_range: document.getElementById('date_range').value
        };
        currentPage = 1;
        loadSessions();
        
        // Show success notification
        Swal.fire({
            icon: 'success',
            title: 'Filters Applied',
            text: 'Sessions have been filtered successfully',
            timer: 1500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    });

    document.getElementById('clearFilters').addEventListener('click', function() {
        document.getElementById('search').value = '';
        document.getElementById('role').value = '';
        document.getElementById('status').value = '';
        document.getElementById('date_range').value = '';
        currentFilters = {};
        currentPage = 1;
        loadSessions();
        
        // Show success notification
        Swal.fire({
            icon: 'success',
            title: 'Filters Cleared',
            text: 'All filters have been cleared',
            timer: 1500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    });

    document.getElementById('refreshSessions').addEventListener('click', function() {
        // Show loading notification
        Swal.fire({
            title: 'Refreshing...',
            text: 'Loading latest sessions',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        loadSessions();
    });

    document.getElementById('exportSessions').addEventListener('click', function() {
        // Show confirmation dialog
        Swal.fire({
            title: 'Export Sessions',
            text: 'Do you want to export the current filtered sessions to CSV?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Export!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                exportSessions();
            }
        });
    });

    document.getElementById('closeModal').addEventListener('click', function() {
        document.getElementById('sessionModal').classList.add('hidden');
    });

    function loadSessions() {
        showLoading();
        
        const params = new URLSearchParams({
            page: currentPage,
            per_page: 15,
            ...currentFilters
        });

        fetch(`/admin/system/sessions/api?${params}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderSessions(data.data.data);
                    renderPagination(data.data);
                    updateStatistics();
                    
                    // Close any loading alerts
                    if (Swal.isLoading()) {
                        Swal.close();
                    }
                } else {
                    console.error('Error loading sessions:', data.message);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to load sessions',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Failed to load sessions. Please check your connection.',
                    confirmButtonText: 'OK'
                });
            })
            .finally(() => {
                hideLoading();
            });
    }

    function renderSessions(sessions) {
        const tbody = document.getElementById('sessionsTableBody');
        tbody.innerHTML = '';

        sessions.forEach(session => {
            const row = document.createElement('tr');
            row.className = 'hover:bg-[#f6f5f4] transition-colors';
            row.innerHTML = `
                <td class="px-3 py-2">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-8 w-8">
                            <div class="h-8 w-8 rounded-full bg-[#f2f9ff] border border-black/10 flex items-center justify-center">
                                <span class="text-xs font-semibold text-[#0075de]">${session.user.name.charAt(0)}</span>
                            </div>
                        </div>
                        <div class="ml-3 min-w-0 flex-1">
                            <div class="flex items-center space-x-1">
                                <div class="text-sm font-semibold text-[rgba(0,0,0,0.95)] truncate">${session.user.name}</div>
                                ${session.session_id === '{{ session()->getId() }}' && session.is_active ? '<span class="inline-flex items-center px-1.5 py-0.5 text-xs font-semibold rounded-full bg-[#f2f9ff] text-[#097fe8]">You</span>' : ''}
                            </div>
                            <div class="text-xs font-medium text-[#615d59] truncate">${session.user.email}</div>
                            <div class="text-xs font-medium text-[#a39e98]">${session.user.role}</div>
                        </div>
                    </div>
                </td>
                <td class="px-3 py-2 hidden md:table-cell">
                    <div class="text-xs font-medium text-[rgba(0,0,0,0.95)] truncate">${session.device_type || 'Unknown'}</div>
                    <div class="text-xs font-medium text-[#615d59] truncate">${session.browser || 'Unknown'}</div>
                </td>
                <td class="px-3 py-2 hidden lg:table-cell">
                    <div class="text-xs font-medium text-[rgba(0,0,0,0.95)] truncate">${session.city || 'Unknown'}</div>
                    <div class="text-xs font-medium text-[#615d59] truncate">${session.ip_address}</div>
                </td>
                <td class="px-3 py-2">
                    <div class="text-xs font-medium text-[rgba(0,0,0,0.95)]">${new Date(session.login_at).toLocaleDateString()}</div>
                    <div class="text-xs font-medium text-[#615d59]">${new Date(session.login_at).toLocaleTimeString()}</div>
                </td>
                <td class="px-3 py-2">
                    <span class="inline-flex px-1.5 py-0.5 text-xs font-semibold rounded-full ${session.is_active ? 'bg-[#e8f7eb] text-[#1aae39] border border-[#1aae39]/20' : 'bg-[#fafafa] text-[#615d59] border border-black/10'}">
                        ${session.is_active ? 'Active' : 'Inactive'}
                    </span>
                </td>
                <td class="px-3 py-2 text-xs font-medium">
                    <div class="flex flex-col space-y-1">
                        <button onclick="viewSession(${session.id})" class="text-primary hover:text-[#31302e]">View</button>
                        ${session.is_active ? `<button onclick="forceLogout(${session.id})" class="text-red-600 hover:text-red-900">Logout</button>` : ''}
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    function renderPagination(pagination) {
        const container = document.getElementById('sessionsPagination');
        const currentPage = pagination.current_page;
        const lastPage = pagination.last_page;
        const totalPages = lastPage;
        
        if (totalPages <= 1) {
            container.innerHTML = '';
            return;
        }
        
        let html = '<nav class="flex items-center justify-center space-x-1">';
        
        // Previous button
        if (currentPage > 1) {
            html += `<button onclick="changePage(${currentPage - 1})" class="px-3 py-2 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] hover:text-[rgba(0,0,0,0.95)] transition-colors">
                <i class="fas fa-chevron-left mr-1"></i>Previous
            </button>`;
        }
        
        // Calculate page range to show
        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(totalPages, currentPage + 2);
        
        // Adjust range if we're near the beginning or end
        if (currentPage <= 3) {
            endPage = Math.min(5, totalPages);
        }
        if (currentPage >= totalPages - 2) {
            startPage = Math.max(1, totalPages - 4);
        }
        
        // First page
        if (startPage > 1) {
            html += `<button onclick="changePage(1)" class="px-3 py-2 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] hover:text-[rgba(0,0,0,0.95)] transition-colors">1</button>`;
            if (startPage > 2) {
                html += `<span class="px-3 py-2 text-sm font-semibold text-[#a39e98]">...</span>`;
            }
        }
        
        // Page numbers in range
        for (let i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
                html += `<span class="px-3 py-2 text-sm font-medium text-white bg-[#0075de] border border-[#0075de] rounded-md">${i}</span>`;
            } else {
                html += `<button onclick="changePage(${i})" class="px-3 py-2 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] hover:text-[rgba(0,0,0,0.95)] transition-colors">${i}</button>`;
            }
        }
        
        // Last page
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                html += `<span class="px-3 py-2 text-sm font-semibold text-[#a39e98]">...</span>`;
            }
            html += `<button onclick="changePage(${totalPages})" class="px-3 py-2 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] hover:text-[rgba(0,0,0,0.95)] transition-colors">${totalPages}</button>`;
        }
        
        // Next button
        if (currentPage < totalPages) {
            html += `<button onclick="changePage(${currentPage + 1})" class="px-3 py-2 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] hover:text-[rgba(0,0,0,0.95)] transition-colors">
                Next<i class="fas fa-chevron-right ml-1"></i>
            </button>`;
        }
        
        // Page info
        html += `<div class="ml-4 text-sm font-medium text-[#615d59]">
            Page ${currentPage} of ${totalPages} (${pagination.total} total sessions)
        </div>`;
        
        html += '</nav>';
        container.innerHTML = html;
    }

    function updateStatistics() {
        fetch('/admin/system/sessions/api/statistics')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const stats = data.data.session_stats;
                    document.getElementById('total-sessions').textContent = stats.total_sessions;
                    document.getElementById('active-sessions').textContent = stats.active_sessions;
                    document.getElementById('today-sessions').textContent = stats.today_sessions;
                    document.getElementById('week-sessions').textContent = stats.this_week_sessions;
                    document.getElementById('month-sessions').textContent = stats.this_month_sessions;
                }
            });
    }

    function showLoading() {
        document.getElementById('loadingSpinner').classList.remove('hidden');
    }

    function hideLoading() {
        document.getElementById('loadingSpinner').classList.add('hidden');
    }

    function exportSessions() {
        // Show loading notification
        Swal.fire({
            title: 'Exporting...',
            text: 'Preparing your CSV file',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        const params = new URLSearchParams(currentFilters);
        const exportUrl = `/admin/system/sessions/api/export?${params}`;
        
        // Create a temporary link to trigger download
        const link = document.createElement('a');
        link.href = exportUrl;
        link.download = `sessions_export_${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Show success notification
        setTimeout(() => {
            Swal.fire({
                icon: 'success',
                title: 'Export Complete',
                text: 'Your sessions data has been exported successfully',
                timer: 2000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        }, 1000);
    }

    // Global functions for pagination and actions
    window.changePage = function(page) {
        currentPage = page;
        loadSessions();
    };

    window.viewSession = function(sessionId) {
        // Show loading notification
        Swal.fire({
            title: 'Loading...',
            text: 'Fetching session details',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        fetch(`/admin/system/sessions/api/${sessionId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const session = data.data;
                    document.getElementById('sessionDetails').innerHTML = `
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">User</label>
                                <div class="flex items-center space-x-2">
                                    <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${session.user.name} (${session.user.email})</p>
                                    ${session.session_id === '{{ session()->getId() }}' && session.is_active ? '<span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-[#f2f9ff] text-[#097fe8]">You</span>' : ''}
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">Role</label>
                                <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${session.user.role}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">IP Address</label>
                                <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${session.ip_address}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">Device</label>
                                <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${session.device_type || 'Unknown'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">Browser</label>
                                <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${session.browser || 'Unknown'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">Operating System</label>
                                <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${session.operating_system || 'Unknown'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">Location</label>
                                <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${session.city || 'Unknown'}, ${session.country || 'Unknown'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">Status</label>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${session.is_active ? 'bg-[#e8f7eb] text-[#1aae39] border border-[#1aae39]/20' : 'bg-[#fafafa] text-[#615d59] border border-black/10'}">
                                    ${session.is_active ? 'Active' : 'Inactive'}
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">Login Time</label>
                                <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${new Date(session.login_at).toLocaleString()}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">Logout Time</label>
                                <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${session.logout_at ? new Date(session.logout_at).toLocaleString() : 'Still active'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">Last Activity</label>
                                <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${session.last_activity_at ? new Date(session.last_activity_at).toLocaleString() : 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#615d59]">Duration</label>
                                <p class="text-sm font-medium text-[rgba(0,0,0,0.95)]">${session.duration ? session.duration + ' minutes' : 'N/A'}</p>
                            </div>
                        </div>
                    `;
                    document.getElementById('sessionModal').classList.remove('hidden');
                    
                    // Close loading alert
                    Swal.close();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to load session details',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Failed to load session details. Please check your connection.',
                    confirmButtonText: 'OK'
                });
            });
    };

    window.forceLogout = function(sessionId) {
        Swal.fire({
            title: 'Force Logout',
            text: 'Are you sure you want to force logout this session? The user will be logged out immediately.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, Force Logout!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading notification
                Swal.fire({
                    title: 'Terminating Session...',
                    text: 'Please wait while we log out the user',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                fetch(`/admin/system/sessions/api/${sessionId}/force-logout`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Session Terminated',
                            text: 'The user has been logged out successfully',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                        loadSessions();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to terminate session',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'An error occurred while terminating the session.',
                        confirmButtonText: 'OK'
                    });
                });
            }
        });
    };
});
</script>
@endpush
@endsection
