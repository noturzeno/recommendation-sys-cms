@extends('admin.layouts.app')

@section('title', 'System Activity Log')
@section('page-title', 'System Activity Log')

@push('styles')
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    .activity-item {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        transition: all 0.2s;
        cursor: pointer;
        position: relative;
    }

    .activity-item:hover {
        background-color: #f6f5f4;
        border-left: 3px solid #0075de;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-item.expanded {
        background-color: #f6f5f4;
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
        border-top: 1px solid rgba(0, 0, 0, 0.1);
        font-size: 0.75rem;
        color: #615d59;
    }

    .activity-item.expanded .activity-details {
        display: block;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.125rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.625rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .stats-card {
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        box-shadow:
            0px 4px 18px rgba(0, 0, 0, 0.04),
            0px 2.025px 7.84688px rgba(0, 0, 0, 0.027),
            0px 0.8px 2.925px rgba(0, 0, 0, 0.02),
            0px 0.175px 1.04062px rgba(0, 0, 0, 0.01);
        padding: 1rem;
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }

    .stats-card:hover {
        box-shadow:
            0px 6px 22px rgba(0, 0, 0, 0.05),
            0px 2.025px 7.84688px rgba(0, 0, 0, 0.027),
            0px 0.8px 2.925px rgba(0, 0, 0, 0.02);
        transform: translateY(-1px);
    }

    .filter-section {
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        box-shadow:
            0px 4px 18px rgba(0, 0, 0, 0.04),
            0px 2.025px 7.84688px rgba(0, 0, 0, 0.027),
            0px 0.8px 2.925px rgba(0, 0, 0, 0.02),
            0px 0.175px 1.04062px rgba(0, 0, 0, 0.01);
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .filter-header {
        padding: 0.75rem 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background-color: #fafafa;
        transition: background-color 0.2s;
    }

    .filter-header:hover {
        background-color: #f6f5f4;
    }

    .filter-content {
        padding: 1rem;
        display: none;
    }

    .filter-section.expanded .filter-content {
        display: block;
    }

    .device-icon {
        width: 1rem;
        height: 1rem;
    }

    .loading-spinner {
        display: none;
        text-align: center;
        padding: 2rem;
    }

    .empty-state {
        text-align: center;
        padding: 2rem;
        color: #615d59;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 0;
        padding: 0.75rem 1rem 1rem;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
        background: #fafafa;
    }

    .pagination-wrapper nav {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .pagination-wrapper button {
        transition: all 0.2s ease-in-out;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }

    .pagination-wrapper button:hover {
        transform: translateY(-1px);
    }

    .pagination-wrapper span {
        cursor: default;
    }

    .meta-item {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .meta-item i {
        font-size: 0.625rem;
        opacity: 0.7;
    }

    .time-relative {
        font-weight: 500;
        color: #374151;
    }

    .truncate-text {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: inline-block;
    }

    .compact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.5rem;
    }

    @media (max-width: 640px) {
        .activity-main {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .stats-card {
            padding: 0.75rem;
        }
    }
</style>
@endpush

@section('content')
<div class="space-y-4">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-[rgba(0,0,0,0.95)] tracking-tight">System Activity Log</h1>
            <p class="mt-0.5 text-xs font-medium text-[#615d59]">View all system activities and user actions across the platform</p>
        </div>
        <div class="flex gap-2">
            <button type="button" id="refreshActivityLog"
                class="inline-flex items-center px-3 py-1.5 border border-black/10 rounded-[8px] text-xs font-semibold text-[#615d59] bg-white hover:bg-[#f6f5f4] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                <i class="fas fa-sync-alt mr-1.5"></i>
                Refresh
            </button>
            <button type="button" id="exportActivityLog"
                class="inline-flex items-center px-3 py-1.5 bg-[#1aae39] border border-[#1aae39]/90 rounded-[8px] text-xs font-semibold text-white hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                <i class="fas fa-download mr-1.5"></i>
                Export
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="stats-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide">Total</p>
                    <p class="text-xl font-bold text-[rgba(0,0,0,0.95)] tabular-nums mt-1" id="totalActivities">{{ $activityStats['total_activities'] ?? 0 }}</p>
                </div>
                <i class="fas fa-history text-primary text-xl opacity-60"></i>
            </div>
        </div>

        <div class="stats-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide">Today</p>
                    <p class="text-xl font-bold text-[rgba(0,0,0,0.95)] tabular-nums mt-1" id="todayActivities">{{ $activityStats['today_activities'] ?? 0 }}</p>
                </div>
                <i class="fas fa-calendar-day text-[#1aae39] text-xl opacity-70"></i>
            </div>
        </div>

        <div class="stats-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide">This Week</p>
                    <p class="text-xl font-bold text-[rgba(0,0,0,0.95)] tabular-nums mt-1" id="weekActivities">{{ $activityStats['this_week_activities'] ?? 0 }}</p>
                </div>
                <i class="fas fa-calendar-week text-[#391c57] text-xl opacity-70"></i>
            </div>
        </div>

        <div class="stats-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide">This Month</p>
                    <p class="text-xl font-bold text-[rgba(0,0,0,0.95)] tabular-nums mt-1" id="monthActivities">{{ $activityStats['this_month_activities'] ?? 0 }}</p>
                </div>
                <i class="fas fa-calendar-alt text-[#dd5b00] text-xl opacity-70"></i>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="filter-section" id="filterSection">
        <div class="filter-header" onclick="toggleFilters()">
            <div class="flex items-center">
                <i class="fas fa-filter mr-2 text-[#615d59]"></i>
                <h3 class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Filters</h3>
            </div>
            <i class="fas fa-chevron-down text-[#a39e98] text-xs transition-transform" id="filterToggleIcon"></i>
        </div>
        <div class="filter-content">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <div>
                    <label for="userFilter" class="block text-xs font-semibold text-[#615d59] mb-1">User</label>
                    <select id="userFilter" class="w-full px-2 py-1.5 text-sm border border-black/10 rounded-[8px] bg-white focus:outline-none focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de]">
                    <option value="">All Users</option>
                    <!-- Users will be loaded dynamically -->
                </select>
            </div>
            <div>
                    <label for="actionFilter" class="block text-xs font-semibold text-[#615d59] mb-1">Action</label>
                    <select id="actionFilter" class="w-full px-2 py-1.5 text-sm border border-black/10 rounded-[8px] bg-white focus:outline-none focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de]">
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
                    <label for="modelFilter" class="block text-xs font-semibold text-[#615d59] mb-1">Model</label>
                    <select id="modelFilter" class="w-full px-2 py-1.5 text-sm border border-black/10 rounded-[8px] bg-white focus:outline-none focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de]">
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
                    <label for="dateFrom" class="block text-xs font-semibold text-[#615d59] mb-1">From</label>
                    <input type="date" id="dateFrom" class="w-full px-2 py-1.5 text-sm border border-black/10 rounded-[8px] bg-white focus:outline-none focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de]">
                </div>
                <div>
                    <label for="dateTo" class="block text-xs font-semibold text-[#615d59] mb-1">To</label>
                    <input type="date" id="dateTo" class="w-full px-2 py-1.5 text-sm border border-black/10 rounded-[8px] bg-white focus:outline-none focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de]">
                </div>
            </div>
            <div class="mt-3 flex gap-2">
                <input type="text" id="searchFilter" placeholder="Search activities..." class="flex-1 px-2 py-1.5 text-sm border border-black/10 rounded-[8px] bg-white focus:outline-none focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de]">
                <button type="button" id="applyFilters" class="inline-flex items-center px-3 py-1.5 bg-[#0075de] border border-transparent rounded-[8px] text-sm font-semibold text-white hover:bg-[#005bab] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                    <i class="fas fa-search mr-1.5"></i>
                    Apply
                </button>
            </div>
        </div>
    </div>

    <!-- Activity Log Content -->
    <div class="admin-system-card overflow-hidden">
        <div class="admin-system-card-header px-4 py-3">
            <h3 class="text-sm font-bold text-[rgba(0,0,0,0.95)] uppercase tracking-wide">
                <i class="fas fa-history mr-2 text-[#615d59]"></i>Activities
            </h3>
        </div>
        
        <div id="activityLogContent">
            <div class="loading-spinner" id="loadingSpinner">
                <i class="fas fa-spinner fa-spin text-2xl text-primary"></i>
                <p class="mt-2 text-sm font-medium text-[#615d59]">Loading activity log...</p>
            </div>
            
            <div id="activityLogList" class="divide-y divide-black/10">
                <!-- Activity items will be loaded here -->
            </div>
            
            <div class="empty-state" id="emptyState" style="display: none;">
                <i class="fas fa-history text-4xl mb-2"></i>
                <p>No activity found</p>
            </div>
        </div>
        
        <div class="pagination-wrapper" id="paginationWrapper">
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
    loadUsers();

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

        fetch(`{{ route('admin.system.activity-log.api.index') }}?${params}`, {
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
            const actionColor = getActionColor(activity.action);
            const createdAt = new Date(activity.created_at);
            const relativeTime = getRelativeTime(createdAt);
            const absoluteTime = createdAt.toLocaleString();
            const modelName = activity.model_type ? activity.model_type.split('\\').pop() : 'N/A';
            const modelId = activity.model_id || 'N/A';
            const userName = activity.user ? activity.user.name : 'Unknown User';
            const userEmail = activity.user ? activity.user.email : 'N/A';
            const itemId = `activity-${index}`;
            
            html += `
                <div class="activity-item" onclick="toggleActivityDetails('${itemId}')">
                    <div class="activity-main">
                        <div class="activity-content">
                            <div class="flex items-center gap-2 flex-wrap">
                                <i class="${actionIcon} text-sm"></i>
                                <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">${activity.description}</span>
                                <span class="status-badge bg-${actionColor}-100 text-${actionColor}-800">${activity.action.replace(/_/g, ' ').toUpperCase()}</span>
                            </div>
                            <div class="activity-meta">
                                <span class="meta-item time-relative" title="${absoluteTime}">
                                    <i class="fas fa-clock"></i>
                                    ${relativeTime}
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-user "></i>
                                    ${userName}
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
                        <i class="fas fa-chevron-down text-[#a39e98] text-xs transition-transform" id="icon-${itemId}"></i>
                    </div>
                    <div class="activity-details" id="details-${itemId}">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            <div>
                                <span class="font-semibold text-[#615d59]">User:</span>
                                <span class="ml-1">${userName} (${userEmail})</span>
                            </div>
                            ${activity.url ? `
                                <div>
                                    <span class="font-semibold text-[#615d59]">URL:</span>
                                    <span class="truncate-text ml-1" title="${activity.url}">${activity.url}</span>
                                </div>
                            ` : ''}
                            ${activity.method ? `
                                <div>
                                    <span class="font-semibold text-[#615d59]">Method:</span>
                                    <span class="ml-1">${activity.method}</span>
                                </div>
                            ` : ''}
                            ${activity.user_agent ? `
                                <div class="md:col-span-2">
                                    <span class="font-semibold text-[#615d59]">User Agent:</span>
                                    <span class="truncate-text ml-1" title="${activity.user_agent}">${activity.user_agent}</span>
                                </div>
                            ` : ''}
                            <div>
                                <span class="font-semibold text-[#615d59]">Absolute Time:</span>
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
            html += `<button onclick="loadActivityLog(${currentPage - 1})" class="px-2 py-1.5 text-xs font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] hover:text-[rgba(0,0,0,0.95)] transition-colors">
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
            html += `<button onclick="loadActivityLog(1)" class="px-2 py-1.5 text-xs font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] hover:text-[rgba(0,0,0,0.95)] transition-colors">1</button>`;
            if (startPage > 2) {
                html += `<span class="px-2 py-1.5 text-xs font-semibold text-[#a39e98]">...</span>`;
            }
        }
        
        // Page numbers in range
        for (let i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
                html += `<span class="px-2 py-1.5 text-xs font-medium text-white bg-[#0075de] border border-[#0075de] rounded-md">${i}</span>`;
            } else {
                html += `<button onclick="loadActivityLog(${i})" class="px-2 py-1.5 text-xs font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] hover:text-[rgba(0,0,0,0.95)] transition-colors">${i}</button>`;
            }
        }
        
        // Last page
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                html += `<span class="px-2 py-1.5 text-xs font-semibold text-[#a39e98]">...</span>`;
            }
            html += `<button onclick="loadActivityLog(${totalPages})" class="px-2 py-1.5 text-xs font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] hover:text-[rgba(0,0,0,0.95)] transition-colors">${totalPages}</button>`;
        }
        
        // Next button
        if (currentPage < totalPages) {
            html += `<button onclick="loadActivityLog(${currentPage + 1})" class="px-2 py-1.5 text-xs font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] hover:text-[rgba(0,0,0,0.95)] transition-colors">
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
                return 'fas fa-edit text-primary';
            case 'deleted':
                return 'fas fa-trash text-red-600';
            case 'viewed':
                return 'fas fa-eye text-[#615d59]';
            case 'logged_in':
                return 'fas fa-sign-in-alt text-green-600';
            case 'logged_out':
                return 'fas fa-sign-out-alt text-red-600';
            case 'password_changed':
                return 'fas fa-key text-orange-600';
            case 'profile_updated':
                return 'fas fa-user-edit text-primary';
            case 'file_uploaded':
                return 'fas fa-upload text-purple-600';
            case 'file_deleted':
                return 'fas fa-trash text-red-600';
            case 'exported':
                return 'fas fa-download text-green-600';
            case 'imported':
                return 'fas fa-upload text-primary';
            default:
                return 'fas fa-circle text-[#615d59]';
        }
    }

    // Get action color
    function getActionColor(action) {
        switch (action) {
            case 'created':
                return 'green';
            case 'updated':
                return 'blue';
            case 'deleted':
                return 'red';
            case 'viewed':
                return 'gray';
            case 'logged_in':
                return 'green';
            case 'logged_out':
                return 'red';
            case 'password_changed':
                return 'orange';
            case 'profile_updated':
                return 'blue';
            case 'file_uploaded':
                return 'purple';
            case 'file_deleted':
                return 'red';
            case 'exported':
                return 'green';
            case 'imported':
                return 'blue';
            default:
                return 'gray';
        }
    }

    // Apply filters
    function applyFilters() {
        currentFilters = {
            user_id: document.getElementById('userFilter').value,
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
        const exportUrl = `{{ route('admin.system.activity-log.api.index') }}?${params}&export=1`;
        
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

    // Load users for filter dropdown
    function loadUsers() {
        fetch(`{{ route('admin.system.activity-log.api.index') }}?users=1`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.users) {
                const userFilter = document.getElementById('userFilter');
                data.users.forEach(user => {
                    const option = document.createElement('option');
                    option.value = user.id;
                    option.textContent = `${user.name} (${user.email})`;
                    userFilter.appendChild(option);
                });
            }
        })
        .catch(error => {
            console.error('Error loading users:', error);
        });
    }

    // Make functions globally available
    window.loadActivityLog = loadActivityLog;
    window.toggleActivityDetails = toggleActivityDetails;
    window.toggleFilters = toggleFilters;
});
</script>
@endpush

