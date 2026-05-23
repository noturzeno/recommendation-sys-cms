@extends('admin.layouts.app')

@section('title', 'Activity Log')
@section('page-title', 'My Activity Log')

@push('styles')
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    .admin-activity-item {
        padding: 0.875rem 1.25rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        transition: background-color 0.15s ease;
        cursor: pointer;
    }

    .admin-activity-item:hover {
        background: #f6f5f4;
    }

    .admin-activity-item:last-child {
        border-bottom: none;
    }

    .admin-activity-item.expanded {
        background: #fafafa;
    }

    .activity-main {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .activity-content {
        flex: 1;
        min-width: 0;
    }

    .activity-meta {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 0.5rem;
        font-size: 0.75rem;
        color: #615d59;
    }

    .activity-details {
        display: none;
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid rgba(0, 0, 0, 0.08);
        font-size: 0.75rem;
        color: #615d59;
    }

    .admin-activity-item.expanded .activity-details {
        display: block;
    }

    .admin-activity-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.125rem 0.5rem;
        border-radius: 6px;
        font-size: 0.625rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .loading-spinner {
        display: none;
        text-align: center;
        padding: 2.5rem 1rem;
    }

    .meta-item {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .meta-item i {
        font-size: 0.625rem;
        opacity: 0.75;
        color: #a39e98;
    }

    .time-relative {
        font-weight: 600;
        color: rgba(0, 0, 0, 0.95);
    }

    .truncate-text {
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: inline-block;
        vertical-align: bottom;
    }

    @media (max-width: 640px) {
        .activity-main {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')
<div class="space-y-8 max-w-[1200px]">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <h1 class="admin-account-page-title">Activity Log</h1>
            <p class="admin-account-page-sub">Review sign-ins and account actions with quick filters and export.</p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <button type="button" id="refreshActivityLog"
                class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                <i class="fas fa-sync-alt mr-2 text-[#a39e98]"></i>
                Refresh
            </button>
            <button type="button" id="exportActivityLog"
                class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-white bg-[#1aae39] border border-transparent rounded-[8px] hover:opacity-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                <i class="fas fa-download mr-2"></i>
                Export
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="admin-system-card p-4">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="admin-account-stat-label">Total</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tracking-tight" id="totalActivities">{{ $activityStats['total_activities'] ?? 0 }}</p>
                </div>
                <span class="w-10 h-10 rounded-[10px] bg-[#f2f9ff] border border-black/10 flex items-center justify-center shrink-0">
                    <i class="fas fa-history text-[#0075de]"></i>
                </span>
            </div>
        </div>

        <div class="admin-system-card p-4">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="admin-account-stat-label">Today</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tracking-tight" id="todayActivities">{{ $activityStats['today_activities'] ?? 0 }}</p>
                </div>
                <span class="w-10 h-10 rounded-[10px] bg-[#e8f7eb] border border-black/10 flex items-center justify-center shrink-0">
                    <i class="fas fa-calendar-day text-[#1aae39]"></i>
                </span>
            </div>
        </div>

        <div class="admin-system-card p-4">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="admin-account-stat-label">This week</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tracking-tight" id="weekActivities">{{ $activityStats['this_week_activities'] ?? 0 }}</p>
                </div>
                <span class="w-10 h-10 rounded-[10px] bg-[#faf5ff] border border-black/10 flex items-center justify-center shrink-0">
                    <i class="fas fa-calendar-week text-[#391c57]"></i>
                </span>
            </div>
        </div>

        <div class="admin-system-card p-4">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="admin-account-stat-label">This month</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tracking-tight" id="monthActivities">{{ $activityStats['this_month_activities'] ?? 0 }}</p>
                </div>
                <span class="w-10 h-10 rounded-[10px] bg-[#fff8f0] border border-black/10 flex items-center justify-center shrink-0">
                    <i class="fas fa-calendar-alt text-[#dd5b00]"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="admin-system-card overflow-hidden admin-account-filter-panel" id="filterSection">
        <div class="admin-account-filter-toggle" onclick="toggleFilters()" role="button" tabindex="0">
            <div class="flex items-center gap-2">
                <span class="admin-account-section-icon" style="width:2rem;height:2rem;"><i class="fas fa-filter"></i></span>
                <h3 class="text-sm font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Filters</h3>
            </div>
            <i class="fas fa-chevron-down text-[#a39e98] text-xs transition-transform" id="filterToggleIcon"></i>
        </div>
        <div class="admin-account-filter-body">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label for="actionFilter" class="block text-xs font-semibold text-[#615d59] mb-1.5">Action</label>
                    <select id="actionFilter" class="w-full px-3 py-2 text-sm border border-black/10 rounded-[8px] bg-white text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                        <option value="">All Actions</option>
                        <option value="created">Created</option>
                        <option value="updated">Updated</option>
                        <option value="deleted">Deleted</option>
                        <option value="viewed">Viewed</option>
                        <option value="logged_in">Logged In</option>
                        <option value="logged_out">Logged Out</option>
                        <option value="password_changed">Password Changed</option>
                        <option value="profile_updated">Profile Updated</option>
                        <option value="exported">Exported</option>
                        <option value="imported">Imported</option>
                    </select>
                </div>
                <div>
                    <label for="modelFilter" class="block text-xs font-semibold text-[#615d59] mb-1.5">Model</label>
                    <select id="modelFilter" class="w-full px-3 py-2 text-sm border border-black/10 rounded-[8px] bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                        <option value="">All Models</option>
                        <option value="App\Models\User">User</option>
                        <option value="App\Models\Course">Course</option>
                        <option value="App\Models\Order">Order</option>
                        <option value="App\Models\Booking">Booking</option>
                        <option value="App\Models\Review">Review</option>
                        <option value="App\Models\BlogPost">Blog Post</option>
                        <option value="App\Models\Popup">Popup</option>
                    </select>
                </div>
                <div>
                    <label for="dateFrom" class="block text-xs font-semibold text-[#615d59] mb-1.5">From</label>
                    <input type="date" id="dateFrom" class="w-full px-3 py-2 text-sm border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                </div>
                <div>
                    <label for="dateTo" class="block text-xs font-semibold text-[#615d59] mb-1.5">To</label>
                    <input type="date" id="dateTo" class="w-full px-3 py-2 text-sm border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                </div>
            </div>
            <div class="mt-4 flex flex-col sm:flex-row gap-2">
                <input type="text" id="searchFilter" placeholder="Search activities..." class="flex-1 px-3 py-2 text-sm border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                <button type="button" id="applyFilters" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shrink-0">
                    <i class="fas fa-search mr-2"></i>
                    Apply
                </button>
            </div>
        </div>
    </div>

    <!-- Activity Log Content -->
    <div class="admin-system-card overflow-hidden">
        <div class="admin-account-section-head">
            <span class="admin-account-section-icon"><i class="fas fa-stream"></i></span>
            <span>Activity feed</span>
        </div>
        
        <div id="activityLogContent">
            <div class="loading-spinner" id="loadingSpinner">
                <i class="fas fa-spinner fa-spin text-2xl text-[#0075de]"></i>
                <p class="mt-2 text-sm font-medium text-[#615d59]">Loading activity log…</p>
            </div>
            
            <div id="activityLogList">
                <!-- Activity items will be loaded here -->
            </div>
            
            <div class="text-center py-12 px-4 text-[#615d59]" id="emptyState" style="display: none;">
                <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-[#fafafa] border border-black/10 flex items-center justify-center">
                    <i class="fas fa-history text-xl text-[#a39e98]"></i>
                </div>
                <p class="text-sm font-medium">No activity found</p>
            </div>
        </div>
        
        <div class="flex justify-center py-3 px-2 border-t border-black/[0.06]" id="paginationWrapper">
            <!-- Pagination will be loaded here -->
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let currentPage = 1;
    let currentFilters = {};

    // Load activity log on page load
    loadActivityLog();

    // Event listeners
    document.getElementById('refreshActivityLog').addEventListener('click', function() {
        loadActivityLog();
    });

    document.getElementById('exportActivityLog').addEventListener('click', function() {
        exportActivityLog();
    });

    document.getElementById('applyFilters').addEventListener('click', function() {
        applyFilters();
    });

    // Load activity log data
    function loadActivityLog(page = 1) {
        showLoading();
        
        const params = new URLSearchParams({
            page: page,
            per_page: 15,
            ...currentFilters
        });

        fetch(`{{ route('admin.account.api.activity-log') }}?${params}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayActivityLog(data.activities);
                currentPage = page;
            } else {
                showError('Failed to load activity log');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('An error occurred while loading activity log');
        })
        .finally(() => {
            hideLoading();
        });
    }

    // Display activity log data
    function displayActivityLog(activities) {
        const container = document.getElementById('activityLogList');
        const emptyState = document.getElementById('emptyState');
        const paginationWrapper = document.getElementById('paginationWrapper');

        if (activities.data.length === 0) {
            container.innerHTML = '';
            emptyState.style.display = 'block';
            paginationWrapper.innerHTML = '';
            return;
        }

        emptyState.style.display = 'none';
        
        let html = '';
        activities.data.forEach((activity, index) => {
            const actionIcon = getActionIcon(activity.action);
            const createdAt = new Date(activity.created_at);
            const relativeTime = getRelativeTime(createdAt);
            const absoluteTime = createdAt.toLocaleString();
            const modelName = activity.model_type ? activity.model_type.split('\\').pop() : 'N/A';
            const modelId = activity.model_id || 'N/A';
            const itemId = `activity-${index}`;
            
            html += `
                <div class="admin-activity-item" onclick="toggleActivityDetails('${itemId}')">
                    <div class="activity-main">
                        <div class="activity-content">
                            <div class="flex items-center gap-2 flex-wrap">
                                <i class="${actionIcon} text-sm"></i>
                                <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">${activity.description}</span>
                                <span class="admin-activity-badge ${getActionBadgeClasses(activity.action)}">${activity.action.replace(/_/g, ' ').toUpperCase()}</span>
                            </div>
                            <div class="activity-meta">
                                <span class="meta-item time-relative" title="${absoluteTime}">
                                    <i class="fas fa-clock"></i>
                                    ${relativeTime}
                                </span>
                                ${modelName !== 'N/A' ? `
                                    <span class="meta-item">
                                        <i class="fas fa-tag"></i>
                                        ${modelName}${modelId !== 'N/A' ? ` #${modelId}` : ''}
                                    </span>
                                ` : ''}
                                ${activity.ip_address ? `
                                    <span class="meta-item" title="${activity.ip_address}">
                                        <i class="fas fa-network-wired"></i>
                                        ${activity.ip_address}
                                    </span>
                                ` : ''}
                            </div>
                        </div>
                        <i class="fas fa-chevron-down text-[#a39e98] text-xs transition-transform shrink-0" id="icon-${itemId}"></i>
                    </div>
                    <div class="activity-details" id="details-${itemId}">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            ${activity.url ? `
                                <div>
                                    <span class="font-semibold text-[rgba(0,0,0,0.95)]">URL:</span>
                                    <span class="truncate-text ml-1" title="${activity.url}">${activity.url}</span>
                                </div>
                            ` : ''}
                            ${activity.method ? `
                                <div>
                                    <span class="font-semibold text-[rgba(0,0,0,0.95)]">Method:</span>
                                    <span class="ml-1">${activity.method}</span>
                                </div>
                            ` : ''}
                            ${activity.user_agent ? `
                                <div class="md:col-span-2">
                                    <span class="font-semibold text-[rgba(0,0,0,0.95)]">User Agent:</span>
                                    <span class="truncate-text ml-1" title="${activity.user_agent}">${activity.user_agent}</span>
                                </div>
                            ` : ''}
                            <div>
                                <span class="font-semibold text-[rgba(0,0,0,0.95)]">Absolute time:</span>
                                <span class="ml-1">${absoluteTime}</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        
        // Display pagination
        if (activities.last_page > 1) {
            displayPagination(activities);
        } else {
            paginationWrapper.innerHTML = '';
        }
    }

    function getActionBadgeClasses(action) {
        const map = {
            created: 'bg-[#e8f7eb] text-[#1aae39]',
            updated: 'bg-[#f2f9ff] text-[#097fe8]',
            deleted: 'bg-[#fee2e2] text-[#991b1b]',
            viewed: 'bg-[#f6f5f4] text-[#615d59]',
            logged_in: 'bg-[#e8f7eb] text-[#1aae39]',
            logged_out: 'bg-[#fee2e2] text-[#991b1b]',
            password_changed: 'bg-[#fff8f0] text-[#dd5b00]',
            profile_updated: 'bg-[#f2f9ff] text-[#0075de]',
            file_uploaded: 'bg-[#faf5ff] text-[#391c57]',
            file_deleted: 'bg-[#fee2e2] text-[#991b1b]',
            exported: 'bg-[#e8f7eb] text-[#1aae39]',
            imported: 'bg-[#f2f9ff] text-[#0075de]'
        };
        return map[action] || 'bg-[#f6f5f4] text-[#615d59]';
    }

    // Toggle activity details
    function toggleActivityDetails(itemId) {
        const item = document.querySelector(`[onclick="toggleActivityDetails('${itemId}')"]`);
        const details = document.getElementById(`details-${itemId}`);
        const icon = document.getElementById(`icon-${itemId}`);
        
        if (item && details && icon) {
            item.classList.toggle('expanded');
            const isExpanded = item.classList.contains('expanded');
            icon.style.transform = isExpanded ? 'rotate(180deg)' : 'rotate(0deg)';
        }
    }

    // Get relative time
    function getRelativeTime(date) {
        const now = new Date();
        const diff = now - date;
        const seconds = Math.floor(diff / 1000);
        const minutes = Math.floor(seconds / 60);
        const hours = Math.floor(minutes / 60);
        const days = Math.floor(hours / 24);
        const weeks = Math.floor(days / 7);
        const months = Math.floor(days / 30);
        const years = Math.floor(days / 365);

        if (seconds < 60) return 'just now';
        if (minutes < 60) return `${minutes}m ago`;
        if (hours < 24) return `${hours}h ago`;
        if (days < 7) return `${days}d ago`;
        if (weeks < 4) return `${weeks}w ago`;
        if (months < 12) return `${months}mo ago`;
        return `${years}y ago`;
    }

    // Toggle filters section
    function toggleFilters() {
        const filterSection = document.getElementById('filterSection');
        const filterIcon = document.getElementById('filterToggleIcon');
        
        if (filterSection && filterIcon) {
            filterSection.classList.toggle('expanded');
            const isExpanded = filterSection.classList.contains('expanded');
            filterIcon.style.transform = isExpanded ? 'rotate(180deg)' : 'rotate(0deg)';
        }
    }

    // Display pagination
    function displayPagination(activities) {
        const paginationWrapper = document.getElementById('paginationWrapper');
        const currentPage = activities.current_page;
        const lastPage = activities.last_page;
        const totalPages = lastPage;
        
        if (totalPages <= 1) {
            paginationWrapper.innerHTML = '';
            return;
        }
        
        let html = '<nav class="flex items-center justify-center gap-1">';
        
        // Previous button
        if (currentPage > 1) {
            html += `<button type="button" onclick="loadActivityLog(${currentPage - 1})" class="px-2 py-1.5 text-xs font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] transition-colors">
                <i class="fas fa-chevron-left"></i>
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
            html += `<button type="button" onclick="loadActivityLog(1)" class="px-2 py-1.5 text-xs font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] transition-colors">1</button>`;
            if (startPage > 2) {
                html += `<span class="px-2 py-1.5 text-xs font-semibold text-[#a39e98]">…</span>`;
            }
        }
        
        // Page numbers in range
        for (let i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
                html += `<span class="px-2 py-1.5 text-xs font-semibold text-white bg-[#0075de] border border-[#0075de] rounded-[8px]">${i}</span>`;
            } else {
                html += `<button type="button" onclick="loadActivityLog(${i})" class="px-2 py-1.5 text-xs font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] transition-colors">${i}</button>`;
            }
        }
        
        // Last page
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                html += `<span class="px-2 py-1.5 text-xs font-semibold text-[#a39e98]">…</span>`;
            }
            html += `<button type="button" onclick="loadActivityLog(${totalPages})" class="px-2 py-1.5 text-xs font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] transition-colors">${totalPages}</button>`;
        }
        
        // Next button
        if (currentPage < totalPages) {
            html += `<button type="button" onclick="loadActivityLog(${currentPage + 1})" class="px-2 py-1.5 text-xs font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] transition-colors">
                <i class="fas fa-chevron-right"></i>
            </button>`;
        }
        
        // Page info
        html += `<div class="ml-3 text-xs font-medium text-[#615d59]">
            ${currentPage}/${totalPages} (${activities.total})
        </div>`;
        
        html += '</nav>';
        paginationWrapper.innerHTML = html;
    }

    // Get action icon
    function getActionIcon(action) {
        switch (action) {
            case 'created':
                return 'fas fa-plus-circle text-green-600';
            case 'updated':
                return 'fas fa-edit text-[#0075de]';
            case 'deleted':
                return 'fas fa-trash text-red-600';
            case 'viewed':
                return 'fas fa-eye text-gray-600';
            case 'logged_in':
                return 'fas fa-sign-in-alt text-green-600';
            case 'logged_out':
                return 'fas fa-sign-out-alt text-red-600';
            case 'password_changed':
                return 'fas fa-key text-orange-600';
            case 'profile_updated':
                return 'fas fa-user-edit text-[#0075de]';
            case 'file_uploaded':
                return 'fas fa-upload text-purple-600';
            case 'file_deleted':
                return 'fas fa-trash text-red-600';
            case 'exported':
                return 'fas fa-download text-green-600';
            case 'imported':
                return 'fas fa-upload text-[#0075de]';
            default:
                return 'fas fa-circle text-gray-600';
        }
    }

    // Apply filters
    function applyFilters() {
        currentFilters = {
            action: document.getElementById('actionFilter').value,
            model_type: document.getElementById('modelFilter').value,
            date_from: document.getElementById('dateFrom').value,
            date_to: document.getElementById('dateTo').value,
            search: document.getElementById('searchFilter').value
        };
        
        // Remove empty filters
        Object.keys(currentFilters).forEach(key => {
            if (!currentFilters[key]) {
                delete currentFilters[key];
            }
        });
        
        loadActivityLog(1);
    }

    // Export activity log
    function exportActivityLog() {
        const params = new URLSearchParams(currentFilters);
        const exportUrl = `{{ route('admin.account.api.activity-log') }}?${params}&export=1`;
        
        // Create a temporary link to download the file
        const link = document.createElement('a');
        link.href = exportUrl;
        link.download = 'activity-log.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // Show loading state
    function showLoading() {
        document.getElementById('loadingSpinner').style.display = 'block';
        document.getElementById('activityLogList').innerHTML = '';
        document.getElementById('emptyState').style.display = 'none';
    }

    // Hide loading state
    function hideLoading() {
        document.getElementById('loadingSpinner').style.display = 'none';
    }

    // Show error message
    function showError(message) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: message
        });
    }

    // Make functions globally available
    window.loadActivityLog = loadActivityLog;
    window.toggleActivityDetails = toggleActivityDetails;
    window.toggleFilters = toggleFilters;
});
</script>
@endpush

