@extends('admin.layouts.app')

@section('title', 'System Administration')
@section('page-title', 'System Administration')

@section('content')
<div class="space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-[26px] font-bold text-[rgba(0,0,0,0.95)] tracking-tight">System Administration</h1>
            <p class="mt-2 text-sm font-medium text-[#615d59] max-w-2xl">Manage system settings, admin users, and system health</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button type="button" class="inline-flex items-center px-4 py-2 border border-black/10 rounded-[4px] text-sm font-semibold text-[rgba(0,0,0,0.95)] bg-black/[0.05] hover:bg-black/[0.08] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors">
                <i class="fas fa-download mr-2 text-[#615d59]"></i>
                Export System Data
            </button>
            <button type="button" id="add-admin-user-btn" class="inline-flex items-center px-4 py-2 bg-[#0075de] border border-transparent rounded-[4px] text-sm font-semibold text-white hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors active:scale-[0.98]">
                <i class="fas fa-plus mr-2"></i>
                Add Admin User
            </button>
        </div>
    </div>

    <!-- System Overview Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="admin-system-card p-6 transition-shadow hover:shadow-[0px_7px_15px_rgba(0,0,0,0.02),0px_14px_28px_rgba(0,0,0,0.04)]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#615d59]">Total Admin Users</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tabular-nums">{{ $adminStats['total_admins'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center">
                    <i class="fas fa-user-shield text-[#0075de]"></i>
                </div>
            </div>
            <div class="flex items-center mt-4">
                <i class="fas fa-arrow-up text-[#1aae39] text-sm mr-1"></i>
                <span class="text-sm text-[#1aae39] font-semibold tabular-nums">{{ $adminStats['active_admins'] ?? 0 }}</span>
                <span class="text-sm text-[#a39e98] ml-1">active admins</span>
            </div>
        </div>

        <div class="admin-system-card p-6 transition-shadow hover:shadow-[0px_7px_15px_rgba(0,0,0,0.02),0px_14px_28px_rgba(0,0,0,0.04)]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#615d59]">System Health</p>
                    @php
                        $healthPercentage = $systemHealthSummary['percentage'] ?? 0;
                        $healthStatus = $systemHealthSummary['status'] ?? 'unknown';
                        $healthMessage = $systemHealthSummary['message'] ?? 'Unknown status';
                        $healthColor = match($healthStatus) {
                            'healthy' => 'green',
                            'warning' => 'yellow',
                            'critical' => 'red',
                            default => 'gray'
                        };
                    @endphp
                    <p class="text-2xl font-bold mt-1 
                        @if($healthStatus === 'healthy') text-green-600
                        @elseif($healthStatus === 'warning') text-yellow-600
                        @elseif($healthStatus === 'critical') text-red-600
                        @else text-gray-600 @endif">
                        {{ $healthPercentage }}%
                    </p>
                </div>
                <div class="w-12 h-12 rounded-lg flex items-center justify-center
                    @if($healthStatus === 'healthy') bg-green-100
                    @elseif($healthStatus === 'warning') bg-yellow-100
                    @elseif($healthStatus === 'critical') bg-red-100
                    @else bg-gray-100 @endif">
                    <i class="fas fa-heartbeat 
                        @if($healthStatus === 'healthy') text-green-600
                        @elseif($healthStatus === 'warning') text-yellow-600
                        @elseif($healthStatus === 'critical') text-red-600
                        @else text-gray-600 @endif">
                    </i>
                </div>
            </div>
            <div class="flex items-center mt-4">
                @if($healthStatus === 'healthy')
                    <i class="fas fa-check-circle text-green-500 text-sm mr-1"></i>
                @elseif($healthStatus === 'warning')
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-sm mr-1"></i>
                @elseif($healthStatus === 'critical')
                    <i class="fas fa-times-circle text-red-500 text-sm mr-1"></i>
                @else
                    <i class="fas fa-question-circle text-gray-500 text-sm mr-1"></i>
                @endif
                <span class="text-sm font-medium
                    @if($healthStatus === 'healthy') text-green-600
                    @elseif($healthStatus === 'warning') text-yellow-600
                    @elseif($healthStatus === 'critical') text-red-600
                    @else text-gray-600 @endif">
                    {{ $healthMessage }}
                </span>
            </div>
        </div>

        <div class="admin-system-card p-6 transition-shadow hover:shadow-[0px_7px_15px_rgba(0,0,0,0.02),0px_14px_28px_rgba(0,0,0,0.04)]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#615d59]">Active Sessions</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tabular-nums">{{ $adminStats['active_sessions'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center">
                    <i class="fas fa-sign-in-alt text-[#0075de]"></i>
                </div>
            </div>
            <div class="flex items-center mt-4">
                <i class="fas fa-clock text-[#0075de] text-sm mr-1"></i>
                <span class="text-sm text-[#0075de] font-semibold tabular-nums">{{ $adminStats['recent_logins'] ?? 0 }}</span>
                <span class="text-sm text-[#a39e98] ml-1">recent logins</span>
            </div>
        </div>

        <div class="admin-system-card p-6 transition-shadow hover:shadow-[0px_7px_15px_rgba(0,0,0,0.02),0px_14px_28px_rgba(0,0,0,0.04)]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#615d59]">System Uptime</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1">{{ $adminStats['uptime'] ?? '99.9%' }}</p>
                </div>
                <div class="w-12 h-12 bg-[#f6f5f4] rounded-[8px] border border-black/10 flex items-center justify-center">
                    <i class="fas fa-server text-[#615d59]"></i>
                </div>
            </div>
            <div class="flex items-center mt-4">
                <i class="fas fa-arrow-up text-[#1aae39] text-sm mr-1"></i>
                <span class="text-sm text-[#1aae39] font-semibold">Last 30 days</span>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Admin Users Management -->
        <div class="lg:col-span-2 admin-system-card">
            <div class="admin-system-card-header px-6 py-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Admin Users</h3>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <!-- Search Input -->
                        <div class="relative">
                            <input type="text" id="admin-search-input" 
                                   placeholder="Search by name or email..." 
                                   value="{{ request('search') }}"
                                   class="w-full sm:w-64 px-4 py-2 pl-10 border border-[#dddddd] rounded-[4px] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] text-sm text-[rgba(0,0,0,0.9)] placeholder:text-[#a39e98] bg-white">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-[#a39e98]"></i>
                        </div>
                        <!-- Filter Tabs -->
                    <div class="flex flex-wrap gap-1 p-1 bg-[#f6f5f4] rounded-[8px] border border-black/[0.06]">
                        <button type="button" data-filter="all" class="admin-filter-tab is-active px-3 py-1.5 text-sm font-semibold rounded-[5px] transition-colors hover:bg-black/[0.04]">
                            All
                        </button>
                        <button type="button" data-filter="active" class="admin-filter-tab px-3 py-1.5 text-sm font-semibold rounded-[5px] transition-colors hover:bg-black/[0.04]">
                            Active
                        </button>
                            <button type="button" data-filter="suspended" class="admin-filter-tab px-3 py-1.5 text-sm font-semibold rounded-[5px] transition-colors hover:bg-black/[0.04]">
                                Suspended
                        </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div id="admin-users-list" class="space-y-4">
                    @forelse($adminUsers ?? [] as $admin)
                    <div class="admin-user-item" data-status="{{ $admin->account_status ?? 'active' }}">
                        <div class="flex items-center justify-between py-3 border-b border-black/[0.06] last:border-b-0">
                            <div class="flex items-center space-x-4">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($admin->name) }}&background=31302e&color=fff" 
                                     alt="Admin" class="w-10 h-10 rounded-full">
                                <div class="admin-basic-info cursor-pointer hover:bg-[#f6f5f4] rounded-[8px] px-2 py-1 -mx-2 -my-1 transition-all duration-200 group"
                                     data-admin-id="{{ $admin->id }}"
                                     data-admin-name="{{ $admin->name }}"
                                     data-admin-email="{{ $admin->email }}"
                                     data-admin-phone="{{ $admin->phone ?? '' }}"
                                     data-admin-status="{{ $admin->account_status ?? 'active' }}"
                                     data-admin-role="{{ $admin->role ?? 'admin' }}"
                                     data-admin-created="{{ $admin->created_at ? $admin->created_at->format('M d, Y') : '' }}">
                                    <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)] group-hover:text-[#0075de] transition-colors">{{ $admin->name }}</p>
                                    <p class="text-xs font-medium text-[#a39e98] group-hover:text-[#615d59] transition-colors">{{ $admin->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    @if($admin->account_status === 'active') bg-green-100 text-green-800
                                    @elseif($admin->account_status === 'suspended') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($admin->account_status ?? 'active') }}
                                </span>
                                <div class="flex space-x-2">
                                    <button type="button" class="edit-admin-btn group inline-flex items-center justify-center px-4 py-2 bg-[#0075de] text-white hover:bg-[#005bab] rounded-[4px] transition-all duration-200 text-sm font-semibold border border-transparent shadow-[0px_1px_3px_rgba(0,0,0,0.01)] hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 active:scale-[0.98]" 
                                            title="Edit Admin" 
                                            data-admin-id="{{ $admin->id }}"
                                            data-admin-name="{{ $admin->name }}"
                                            data-admin-email="{{ $admin->email }}"
                                            data-admin-phone="{{ $admin->phone ?? '' }}"
                                            data-admin-status="{{ $admin->account_status ?? 'active' }}"
                                            data-admin-role="{{ $admin->role ?? 'admin' }}">
                                        <i class="fas fa-edit mr-2 text-sm"></i>
                                        <span>Edit</span>
                                    </button>
                                    {{-- <button class="p-1 text-gray-400 hover:text-red-600" title="Suspend">
                                        <i class="fas fa-ban text-sm"></i>
                                    </button> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10">
                        <i class="fas fa-user-shield text-[#a39e98] text-3xl mb-2 opacity-60"></i>
                        <p class="text-[#615d59] text-sm font-medium">No admin users found</p>
                    </div>
                    @endforelse
                </div>
                
                <!-- Pagination -->
                @if(isset($adminUsers) && method_exists($adminUsers, 'hasPages') && $adminUsers->hasPages())
                <div class="mt-6 flex flex-col sm:flex-row items-center justify-between border-t border-black/10 pt-4 gap-4">
                    <div class="flex items-center text-sm font-medium text-[#615d59]">
                        <span>Showing {{ $adminUsers->firstItem() }} to {{ $adminUsers->lastItem() }} of {{ $adminUsers->total() }} results</span>
                    </div>
                    <div class="flex items-center">
                        {{ $adminUsers->links('pagination::tailwind') }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- System Settings -->
        <div class="admin-system-card">
            <div class="admin-system-card-header px-6 py-4">
                <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">System Settings</h3>
            </div>

            <form id="system-settings-form" class="p-6 space-y-4">
                @csrf
                <!-- Maintenance Mode -->
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Maintenance Mode</p>
                        <p class="text-xs font-medium text-[#a39e98]">Enable maintenance mode for system updates</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="maintenance_mode" value="1" class="sr-only peer setting-toggle"
                               {{ ($systemSettings['maintenance_mode'] ?? false) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#097fe8]/35 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0075de]"></div>
                    </label>
                </div>

                <!-- Email Notifications -->
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Email Notifications</p>
                        <p class="text-xs font-medium text-[#a39e98]">Send system alerts via email</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="email_notifications" value="1" class="sr-only peer setting-toggle"
                               {{ ($systemSettings['email_notifications'] ?? true) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#097fe8]/35 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0075de]"></div>
                    </label>
                </div>

                <!-- Auto Backup -->
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Auto Backup</p>
                        <p class="text-xs font-medium text-[#a39e98]">Automatically backup system data</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="auto_backup" value="1" class="sr-only peer setting-toggle"
                               {{ ($systemSettings['auto_backup'] ?? true) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#097fe8]/35 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0075de]"></div>
                    </label>
                </div>

                <!-- Security Logging -->
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Security Logging</p>
                        <p class="text-xs font-medium text-[#a39e98]">Log all security events</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="security_logging" value="1" class="sr-only peer setting-toggle"
                               {{ ($systemSettings['security_logging'] ?? true) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#097fe8]/35 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0075de]"></div>
                    </label>
                </div>

                <div class="pt-6 border-t border-black/10">
                    <p class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide mb-3">Storefront customer login</p>
                    <p class="text-xs font-medium text-[#615d59] mb-4">Control which sign-in methods are offered to customers on the storefront. Admin login is not affected.</p>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Email &amp; password</p>
                        <p class="text-xs font-medium text-[#a39e98]">Email registration and email/password login</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="customer_login_email_enabled" value="1" class="sr-only peer setting-toggle"
                               {{ ($systemSettings['customer_login_email_enabled'] ?? true) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#097fe8]/35 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0075de]"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Google</p>
                        <p class="text-xs font-medium text-[#a39e98]">Google OAuth (when implemented)</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="customer_login_google_enabled" value="1" class="sr-only peer setting-toggle"
                               {{ ($systemSettings['customer_login_google_enabled'] ?? false) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#097fe8]/35 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0075de]"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Facebook</p>
                        <p class="text-xs font-medium text-[#a39e98]">Facebook OAuth (when implemented)</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="customer_login_facebook_enabled" value="1" class="sr-only peer setting-toggle"
                               {{ ($systemSettings['customer_login_facebook_enabled'] ?? false) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#097fe8]/35 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0075de]"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Phone / SMS</p>
                        <p class="text-xs font-medium text-[#a39e98]">OTP or phone verification (when implemented)</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="customer_login_phone_enabled" value="1" class="sr-only peer setting-toggle"
                               {{ ($systemSettings['customer_login_phone_enabled'] ?? false) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#097fe8]/35 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0075de]"></div>
                    </label>
                </div>

                <div class="pt-4 border-t border-black/10">
                    <button type="submit" id="save-settings-btn" class="w-full bg-[#0075de] text-white text-sm font-semibold py-2 px-4 rounded-[4px] border border-transparent hover:bg-[#005bab] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed active:scale-[0.99]">
                        <span id="save-settings-text">Save Settings</span>
                        <span id="save-settings-loading" class="hidden">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Saving...
                        </span>
                    </button>
                    <div id="settings-message" class="mt-2 text-sm text-center hidden"></div>
                </div>
            </form>
        </div>
    </div>

    <!-- System Health & Logs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- System Health -->
        <div class="admin-system-card">
            <div class="admin-system-card-header px-6 py-4">
                <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">System Health</h3>
            </div>

            <div class="p-6 space-y-4">
                @php
                    $healthComponents = [
                        'database' => ['label' => 'Database', 'health' => $systemHealth['database'] ?? null],
                        'cache' => ['label' => 'Cache', 'health' => $systemHealth['cache'] ?? null],
                        'storage' => ['label' => 'Storage', 'health' => $systemHealth['storage'] ?? null],
                        'memory' => ['label' => 'Memory', 'health' => $systemHealth['memory'] ?? null],
                        'cpu' => ['label' => 'CPU', 'health' => $systemHealth['cpu'] ?? null],
                    ];
                @endphp

                @foreach($healthComponents as $key => $component)
                    @php
                        $health = $component['health'];
                        $statusColor = $health['status_color'] ?? 'gray';
                        $statusText = $health['status_text'] ?? 'Unknown';
                        $colorClasses = [
                            'green' => ['bg' => 'bg-green-500', 'text' => 'text-green-600'],
                            'yellow' => ['bg' => 'bg-yellow-500', 'text' => 'text-yellow-600'],
                            'red' => ['bg' => 'bg-red-500', 'text' => 'text-red-600'],
                            'gray' => ['bg' => 'bg-[#a39e98]', 'text' => 'text-[#615d59]'],
                        ];
                        $colorClass = $colorClasses[$statusColor] ?? $colorClasses['gray'];
                    @endphp
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 {{ $colorClass['bg'] }} rounded-full"></div>
                            <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">{{ $component['label'] }}</span>
                        </div>
                        <span class="text-sm {{ $colorClass['text'] }} font-medium">{{ $statusText }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent System Logs -->
        <div class="admin-system-card">
            <div class="admin-system-card-header px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Recent System Logs</h3>
                    {{-- <a href="{{ route('admin.system.activity-log.index') }}" class="text-sm text-primary hover:text-[#097fe8]">View All</a> --}}
                </div>
            </div>

            <div class="p-6">
                <div class="space-y-3">
                    @forelse($systemLogs ?? [] as $log)
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            @if($log->level === 'error')
                                <i class="fas fa-times-circle text-red-500 text-sm"></i>
                            @elseif($log->level === 'warning')
                                <i class="fas fa-exclamation-triangle text-yellow-500 text-sm"></i>
                            @else
                                <i class="fas fa-info-circle text-green-500 text-sm"></i>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-[rgba(0,0,0,0.95)] truncate">{{ $log->message ?? 'System log entry' }}</p>
                            <p class="text-xs font-medium text-[#a39e98]">{{ $log->created_at ? $log->created_at->diffForHumans() : now()->diffForHumans() }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="fas fa-clipboard-list text-[#a39e98] text-2xl mb-2 opacity-70"></i>
                        <p class="text-[#615d59] text-sm font-medium">No recent logs</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- @include('admin.system.role-permission') --}}
</div>

<!-- Admin Detail View Modal -->
<div id="admin-detail-modal" class="hidden admin-modal-overlay overflow-y-auto h-full w-full z-50 transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="admin-system-card admin-system-modal-panel w-full max-w-2xl transform transition-all duration-300 scale-95 opacity-0 overflow-hidden" id="admin-detail-modal-content">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa]">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-[8px] bg-[#f2f9ff] border border-black/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-user-circle text-[#0075de] text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Admin User Details</h3>
                            <p class="text-sm font-medium text-[#615d59] mt-0.5">View administrator information</p>
                        </div>
                    </div>
                    <button type="button" id="close-admin-detail-modal" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shrink-0">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="px-6 py-6 bg-white">
                <div class="space-y-6">
                    <div class="flex items-center gap-4 pb-4 border-b border-black/10">
                        <div id="admin-detail-avatar" class="w-20 h-20 rounded-full bg-[#f2f9ff] border border-black/10 flex items-center justify-center text-[#0075de] text-2xl font-bold shrink-0">
                        </div>
                        <div class="min-w-0">
                            <h2 id="admin-detail-name" class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-tight truncate"></h2>
                            <p id="admin-detail-email" class="text-sm font-medium text-[#615d59] mt-1 truncate"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-[#fafafa] rounded-[8px] p-4 border border-black/10">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-phone text-[#0075de] mr-2 text-sm"></i>
                                <label class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide">Phone Number</label>
                            </div>
                            <p id="admin-detail-phone" class="text-[rgba(0,0,0,0.95)] font-medium">-</p>
                        </div>

                        <div class="bg-[#fafafa] rounded-[8px] p-4 border border-black/10">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-shield-alt text-[#0075de] mr-2 text-sm"></i>
                                <label class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide">Role</label>
                            </div>
                            <p id="admin-detail-role" class="text-[rgba(0,0,0,0.95)] font-medium">Administrator</p>
                        </div>

                        <div class="bg-[#fafafa] rounded-[8px] p-4 border border-black/10">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-toggle-on text-[#0075de] mr-2 text-sm"></i>
                                <label class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide">Account Status</label>
                            </div>
                            <span id="admin-detail-status" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold"></span>
                        </div>

                        <div class="bg-[#fafafa] rounded-[8px] p-4 border border-black/10">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-calendar-alt text-[#0075de] mr-2 text-sm"></i>
                                <label class="text-xs font-semibold text-[#a39e98] uppercase tracking-wide">Created Date</label>
                            </div>
                            <p id="admin-detail-created" class="text-[rgba(0,0,0,0.95)] font-medium">-</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-[#fafafa] border-t border-black/10">
                <div class="flex justify-end gap-3">
                    <button type="button" id="close-admin-detail-btn"
                            class="px-5 py-2.5 bg-white border border-black/10 text-[#615d59] font-semibold rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors text-sm">
                        <i class="fas fa-times mr-2"></i>Close
                    </button>
                    <button type="button" id="edit-from-detail-btn"
                            class="px-5 py-2.5 bg-[#0075de] text-white font-semibold rounded-[8px] border border-transparent hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors text-sm shadow-[0px_1px_3px_rgba(0,0,0,0.01)]">
                        <i class="fas fa-edit mr-2"></i>Edit Admin
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Admin User Modal -->
<div id="edit-admin-modal" class="hidden admin-modal-overlay overflow-y-auto h-full w-full z-50 transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="admin-system-card admin-system-modal-panel w-full max-w-2xl transform transition-all duration-300 scale-95 opacity-0 overflow-hidden" id="edit-admin-modal-content">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa]">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-[8px] bg-[#f2f9ff] border border-black/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-user-edit text-[#0075de] text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Edit Admin User</h3>
                            <p class="text-sm font-medium text-[#615d59] mt-0.5">Update administrator information</p>
                        </div>
                    </div>
                    <button type="button" id="close-edit-admin-modal" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shrink-0">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="px-6 py-6 bg-white">
                <form id="edit-admin-form" class="space-y-6">
                    @csrf
                    <input type="hidden" id="edit-admin-id" name="id">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="edit-admin-name" class="block text-sm font-semibold text-[#615d59] mb-2">
                                Full Name <span class="text-red-600">*</span>
                            </label>
                            <input type="text" id="edit-admin-name" name="name" required
                                   placeholder="Enter full name"
                                   class="w-full px-3 py-2.5 border border-black/10 rounded-[8px] focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] transition-all duration-200 text-sm placeholder-[#a39e98] bg-white">
                        </div>
                        
                        <div>
                            <label for="edit-admin-email" class="block text-sm font-semibold text-[#615d59] mb-2">
                                Email Address
                            </label>
                            <input type="email" id="edit-admin-email" name="email" readonly
                                   class="w-full px-3 py-2.5 border border-black/10 rounded-[8px] bg-[#fafafa] text-[#615d59] cursor-not-allowed text-sm">
                            <p class="text-xs font-medium text-[#a39e98] mt-1">Email cannot be changed</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="edit-admin-phone" class="block text-sm font-semibold text-[#615d59] mb-2">
                                Phone Number <span class="text-[#a39e98] font-medium">(Optional)</span>
                            </label>
                            <input type="tel" id="edit-admin-phone" name="phone"
                                   placeholder="+1 (555) 000-0000"
                                   class="w-full px-3 py-2.5 border border-black/10 rounded-[8px] focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] transition-all duration-200 text-sm placeholder-[#a39e98] bg-white">
                        </div>
                        
                        <div>
                            <label for="edit-admin-role" class="block text-sm font-semibold text-[#615d59] mb-2">
                                Role <span class="text-red-600">*</span>
                            </label>
                            <select id="edit-admin-role" name="role" required
                                    class="w-full px-3 py-2.5 border border-black/10 rounded-[8px] focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] transition-all duration-200 text-sm appearance-none bg-white cursor-pointer">
                                @if(isset($adminRoles) && $adminRoles->isNotEmpty())
                                    @foreach($adminRoles as $adminRole)
                                        @php
                                            $roleDisplayName = match($adminRole->name) {
                                                'super-admin' => 'Super Administrator',
                                                'editor-admin' => 'Editor Administrator',
                                                'staff-admin' => 'Staff Administrator',
                                                default => ucfirst(str_replace('-', ' ', $adminRole->name))
                                            };
                                        @endphp
                                        <option value="{{ $adminRole->name }}">{{ $roleDisplayName }}</option>
                                    @endforeach
                                @else
                                    <option value="super-admin">Super Administrator</option>
                                    <option value="editor-admin">Editor Administrator</option>
                                    <option value="staff-admin">Staff Administrator</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label for="edit-admin-status" class="block text-sm font-semibold text-[#615d59] mb-2">
                            Account Status <span class="text-red-600">*</span>
                        </label>
                        <select id="edit-admin-status" name="account_status" required
                                class="w-full px-3 py-2.5 border border-black/10 rounded-[8px] focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] transition-all duration-200 text-sm appearance-none bg-white cursor-pointer">
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    
                    <!-- Message Display -->
                    <div id="edit-admin-form-message" class="hidden text-sm px-4 py-3 rounded-lg"></div>
                </form>
            </div>

            <div class="bg-[#fafafa] px-6 py-4 border-t border-black/10">
                <div class="flex items-center justify-end gap-3">
                    <button type="button" id="cancel-edit-admin-modal"
                            class="px-5 py-2.5 text-sm font-semibold text-[#615d59] bg-white hover:bg-[#f6f5f4] border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" id="submit-edit-admin-btn" form="edit-admin-form"
                            class="px-5 py-2.5 text-sm font-semibold text-white bg-[#0075de] hover:bg-[#005bab] border border-transparent rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-[0px_1px_3px_rgba(0,0,0,0.01)]">
                        <i class="fas fa-save mr-2"></i>
                        <span id="submit-edit-admin-text">Update Admin</span>
                        <span id="submit-edit-admin-loading" class="hidden">
                            <i class="fas fa-spinner fa-spin ml-2"></i>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Admin User Modal -->
<div id="add-admin-modal" class="hidden admin-modal-overlay overflow-y-auto h-full w-full z-50 transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="admin-system-card admin-system-modal-panel w-full max-w-2xl transform transition-all duration-300 scale-95 opacity-0 overflow-hidden" id="admin-modal-content">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa]">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-[8px] bg-[#f2f9ff] border border-black/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-user-plus text-[#0075de] text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Add Admin User</h3>
                            <p class="text-sm font-medium text-[#615d59] mt-0.5">Create a new administrator account</p>
                        </div>
                    </div>
                    <button type="button" id="close-admin-modal" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shrink-0">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="px-6 py-6 bg-white">
                <form id="add-admin-form" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="admin-name" class="block text-sm font-semibold text-[#615d59] mb-2">
                                Full Name <span class="text-red-600">*</span>
                            </label>
                            <input type="text" id="admin-name" name="name" required
                                   placeholder="Enter full name"
                                   class="w-full px-3 py-2.5 border border-black/10 rounded-[8px] focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] transition-all duration-200 text-sm placeholder-[#a39e98] bg-white">
                        </div>
                        
                        <div>
                            <label for="admin-email" class="block text-sm font-semibold text-[#615d59] mb-2">
                                Email Address <span class="text-red-600">*</span>
                            </label>
                            <input type="email" id="admin-email" name="email" required
                                   placeholder="admin@example.com"
                                   class="w-full px-3 py-2.5 border border-black/10 rounded-[8px] focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] transition-all duration-200 text-sm placeholder-[#a39e98] bg-white">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="admin-phone" class="block text-sm font-semibold text-[#615d59] mb-2">
                                Phone Number <span class="text-[#a39e98] font-medium">(Optional)</span>
                            </label>
                            <input type="tel" id="admin-phone" name="phone"
                                   placeholder="+1 (555) 000-0000"
                                   class="w-full px-3 py-2.5 border border-black/10 rounded-[8px] focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] transition-all duration-200 text-sm placeholder-[#a39e98] bg-white">
                        </div>
                        
                        <div>
                            <label for="admin-role" class="block text-sm font-semibold text-[#615d59] mb-2">
                                Role <span class="text-red-600">*</span>
                            </label>
                            <select id="admin-role" name="role" required
                                    class="w-full px-3 py-2.5 border border-black/10 rounded-[8px] focus:ring-2 focus:ring-[#097fe8]/35 focus:border-[#0075de] transition-all duration-200 text-sm appearance-none bg-white cursor-pointer">
                                @if(isset($adminRoles) && $adminRoles->isNotEmpty())
                                    @foreach($adminRoles as $role)
                                        @php
                                            $roleDisplayName = match($role->name) {
                                                'super-admin' => 'Super Administrator',
                                                'editor-admin' => 'Editor Administrator',
                                                'staff-admin' => 'Staff Administrator',
                                                default => ucfirst(str_replace('-', ' ', $role->name))
                                            };
                                        @endphp
                                        <option value="{{ $role->name }}" {{ $loop->first ? 'selected' : '' }}>{{ $roleDisplayName }}</option>
                                    @endforeach
                                @else
                                    <option value="super-admin" selected>Super Administrator</option>
                                    <option value="editor-admin">Editor Administrator</option>
                                    <option value="staff-admin">Staff Administrator</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    
                    <!-- Message Display -->
                    <div id="admin-form-message" class="hidden text-sm px-4 py-3 rounded-lg"></div>
                </form>
            </div>

            <div class="bg-[#fafafa] px-6 py-4 border-t border-black/10">
                <div class="flex items-center justify-end gap-3">
                    <button type="button" id="cancel-admin-modal"
                            class="px-5 py-2.5 text-sm font-semibold text-[#615d59] bg-white hover:bg-[#f6f5f4] border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" id="submit-admin-btn" form="add-admin-form"
                            class="px-5 py-2.5 text-sm font-semibold text-white bg-[#0075de] hover:bg-[#005bab] border border-transparent rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-[0px_1px_3px_rgba(0,0,0,0.01)]">
                        <i class="fas fa-paper-plane mr-2"></i>
                        <span id="submit-admin-text">Send Invitation</span>
                        <span id="submit-admin-loading" class="hidden">
                            <i class="fas fa-spinner fa-spin ml-2"></i>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Custom styles for system administration page */
    .system-health-indicator {
        transition: all 0.3s ease;
    }
    
    .log-entry {
        transition: background-color 0.2s ease;
    }
    
    .log-entry:hover {
        background-color: #f6f5f4;
    }
    
    /* Modal panel motion (class on shell in master.css) */
    #admin-modal-content,
    #edit-admin-modal-content,
    #admin-detail-modal-content {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
    }
    
    #add-admin-form input:focus,
    #add-admin-form select:focus,
    #edit-admin-form input:focus,
    #edit-admin-form select:focus {
        box-shadow: 0 0 0 3px rgba(0, 117, 222, 0.12);
    }
    
    #add-admin-form select,
    #edit-admin-form select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%230075de' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.75rem center;
        background-repeat: no-repeat;
        background-size: 1.25em 1.25em;
        padding-right: 2.5rem;
        transition: all 0.2s ease-in-out;
    }
    
    #add-admin-form select:hover,
    #edit-admin-form select:hover {
        border-color: rgba(0, 117, 222, 0.45);
        background-color: #f2f9ff;
    }
    
    #add-admin-form select:focus,
    #edit-admin-form select:focus {
        border-color: #0075de;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23005bab' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    }
    
    #add-admin-form select option,
    #edit-admin-form select option {
        padding: 0.75rem 1rem;
        background-color: white;
        color: #31302e;
        font-size: 0.875rem;
    }
    
    #add-admin-form select option:hover,
    #edit-admin-form select option:hover {
        background-color: #f2f9ff;
        color: #0075de;
    }
    
    #add-admin-form select option:checked,
    #edit-admin-form select option:checked {
        background-color: #f2f9ff;
        color: #0075de;
        font-weight: 500;
    }
    
    #add-admin-form select:active,
    #edit-admin-form select:active {
        border-color: #0075de;
        box-shadow: 0 0 0 3px rgba(0, 117, 222, 0.12);
    }
    
    /* Better visual feedback for select elements */
    #add-admin-form select:not([disabled]):hover,
    #edit-admin-form select:not([disabled]):hover {
        cursor: pointer;
    }
    
    /* Status-specific option styling hints (limited browser support) */
    #edit-admin-status option[value="active"] {
        color: #059669;
        background-color: #ffffff;
    }
    
    #edit-admin-status option[value="suspended"] {
        color: #dc2626;
        background-color: #ffffff;
    }
    
    /* Enhanced select with better visual hierarchy */
    #add-admin-form select,
    #edit-admin-form select {
        font-weight: 400;
        line-height: 1.5;
    }
    
    #add-admin-form select:focus,
    #edit-admin-form select:focus {
        font-weight: 500;
    }
    
    /* Better select element appearance */
    #add-admin-form select,
    #edit-admin-form select {
        min-height: 42px;
    }
    
    /* Select element active state styling */
    #add-admin-form select:not(:disabled),
    #edit-admin-form select:not(:disabled) {
        cursor: pointer;
    }
    
    /* Improved select background on interaction */
    #add-admin-form select:not(:disabled):hover,
    #edit-admin-form select:not(:disabled):hover {
        background-color: #f2f9ff;
        border-color: rgba(0, 117, 222, 0.45);
    }
    
    #add-admin-form select:not(:disabled):focus,
    #edit-admin-form select:not(:disabled):focus {
        background-color: #ffffff;
        border-color: #0075de;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // System health monitoring
        console.log('System Administration page loaded');
        
        // System Settings Form Submission
        const settingsForm = document.getElementById('system-settings-form');
        const saveBtn = document.getElementById('save-settings-btn');
        const saveText = document.getElementById('save-settings-text');
        const saveLoading = document.getElementById('save-settings-loading');
        const settingsMessage = document.getElementById('settings-message');
        
        if (settingsForm) {
            settingsForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Disable submit button
                saveBtn.disabled = true;
                saveText.classList.add('hidden');
                saveLoading.classList.remove('hidden');
                settingsMessage.classList.add('hidden');
                
                // Collect form data
                const formData = new FormData(settingsForm);
                const data = {
                    maintenance_mode: formData.get('maintenance_mode') === '1',
                    email_notifications: formData.get('email_notifications') === '1',
                    auto_backup: formData.get('auto_backup') === '1',
                    security_logging: formData.get('security_logging') === '1',
                    customer_login_email_enabled: formData.get('customer_login_email_enabled') === '1',
                    customer_login_google_enabled: formData.get('customer_login_google_enabled') === '1',
                    customer_login_facebook_enabled: formData.get('customer_login_facebook_enabled') === '1',
                    customer_login_phone_enabled: formData.get('customer_login_phone_enabled') === '1',
                };
                
                // Send AJAX request
                fetch('{{ route('admin.system.settings.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(data),
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        settingsMessage.textContent = data.message || 'Settings saved successfully!';
                        settingsMessage.classList.remove('hidden', 'text-red-600');
                        settingsMessage.classList.add('text-green-600');
                        
                        // Hide message after 3 seconds
                        setTimeout(() => {
                            settingsMessage.classList.add('hidden');
                        }, 3000);
                    } else {
                        throw new Error(data.message || 'Failed to save settings');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    settingsMessage.textContent = error.message || 'An error occurred while saving settings.';
                    settingsMessage.classList.remove('hidden', 'text-green-600');
                    settingsMessage.classList.add('text-red-600');
                })
                .finally(() => {
                    // Re-enable submit button
                    saveBtn.disabled = false;
                    saveText.classList.remove('hidden');
                    saveLoading.classList.add('hidden');
                });
            });
        }
        
        // Auto-refresh system health every 30 seconds
        setInterval(function() {
            // In a real implementation, this would fetch updated health data
            console.log('Refreshing system health...');
        }, 30000);
        
        // Admin User Search and Filtering with Pagination
        const adminSearchInput = document.getElementById('admin-search-input');
        const filterTabs = document.querySelectorAll('.admin-filter-tab');
        let currentFilter = 'all';
        let searchTimeout;
        
        // Function to load admin users via AJAX
        function loadAdminUsers(page = 1, search = '', filter = 'all') {
            const url = new URL(window.location.href);
            url.searchParams.set('page', page);
            if (search) {
                url.searchParams.set('search', search);
            } else {
                url.searchParams.delete('search');
            }
            if (filter !== 'all') {
                url.searchParams.set('status', filter);
            } else {
                url.searchParams.delete('status');
            }
            
            // Show loading state
            const adminUsersList = document.getElementById('admin-users-list');
            const adminUsersContainer = adminUsersList ? adminUsersList.closest('.p-6') : null;
            const originalContent = adminUsersContainer ? adminUsersContainer.innerHTML : '';
            
            if (adminUsersContainer) {
                adminUsersContainer.innerHTML = '<div id="admin-users-list" class="space-y-4"><div class="text-center py-8"><i class="fas fa-spinner fa-spin text-[#0075de] text-3xl mb-2"></i><p class="text-gray-500 text-sm">Loading...</p></div></div>';
            }
            
            fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                cache: 'no-store'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.html && adminUsersContainer) {
                    // Parse the HTML and replace list and pagination separately
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = data.html;
                    
                    // Get fresh reference to admin-users-list after loading state
                    let currentAdminUsersList = document.getElementById('admin-users-list');
                    if (!currentAdminUsersList) {
                        // Recreate if it doesn't exist
                        currentAdminUsersList = document.createElement('div');
                        currentAdminUsersList.id = 'admin-users-list';
                        currentAdminUsersList.className = 'space-y-4';
                        adminUsersContainer.insertBefore(currentAdminUsersList, adminUsersContainer.firstChild);
                    }
                    
                    // Replace list content
                    const listContent = tempDiv.querySelector('#admin-users-list-content');
                    if (listContent) {
                        currentAdminUsersList.innerHTML = listContent.innerHTML;
                    } else {
                        // Fallback: try to get all admin-user-item elements
                        const items = tempDiv.querySelectorAll('.admin-user-item, .text-center');
                        if (items.length > 0) {
                            currentAdminUsersList.innerHTML = '';
                            items.forEach(item => currentAdminUsersList.appendChild(item.cloneNode(true)));
                        } else {
                            currentAdminUsersList.innerHTML = '<div class="text-center py-10"><i class="fas fa-user-shield text-[#a39e98] text-3xl mb-2 opacity-60"></i><p class="text-[#615d59] text-sm font-medium">No admin users found</p></div>';
                        }
                    }
                    
                    // Replace pagination
                    const pagination = tempDiv.querySelector('#admin-users-pagination');
                    const oldPagination = adminUsersContainer.querySelector('#admin-users-pagination');
                    if (pagination) {
                        if (oldPagination) {
                            oldPagination.replaceWith(pagination.cloneNode(true));
                        } else {
                            adminUsersContainer.appendChild(pagination.cloneNode(true));
                        }
                    } else if (oldPagination) {
                        oldPagination.remove();
                    }
                    
                    // Re-attach event listeners
                    attachEditButtonListeners();
                    attachDetailModalListeners();
                } else {
                    // Fallback: reload page
                    console.warn('Admin users load failed, reloading page');
                    window.location.href = url.toString();
                }
            })
            .catch(error => {
                console.error('Error loading admin users:', error);
                if (adminUsersContainer) {
                    adminUsersContainer.innerHTML = originalContent;
                    // Show error message
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'mb-4 p-4 bg-red-50 border border-red-200 rounded-lg';
                    errorDiv.innerHTML = '<div class="flex items-center"><i class="fas fa-exclamation-circle text-red-500 mr-2"></i><span class="text-sm text-red-700">Failed to load admin users. Please try again.</span></div>';
                    adminUsersContainer.insertBefore(errorDiv, adminUsersContainer.firstChild);
                }
            });
        }
        
        // Search functionality with debounce
        if (adminSearchInput) {
            adminSearchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const searchValue = this.value.trim();
                
                searchTimeout = setTimeout(() => {
                    loadAdminUsers(1, searchValue, currentFilter);
                }, 500); // Wait 500ms after user stops typing
            });
        }
        
        // Filter tab functionality
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');
                currentFilter = filter;
                
                filterTabs.forEach(t => t.classList.remove('is-active'));
                this.classList.add('is-active');
                
                // Load filtered results
                const searchValue = adminSearchInput ? adminSearchInput.value.trim() : '';
                loadAdminUsers(1, searchValue, filter);
            });
        });
        
        // Handle pagination clicks (delegated event listener)
        document.addEventListener('click', function(e) {
            const paginationLink = e.target.closest('.pagination a, [data-page]');
            if (paginationLink && paginationLink.href) {
                e.preventDefault();
                const url = new URL(paginationLink.href);
                const page = url.searchParams.get('page') || 1;
                const searchValue = adminSearchInput ? adminSearchInput.value.trim() : '';
                loadAdminUsers(page, searchValue, currentFilter);
            }
        });
        
        // Function to re-attach edit button listeners after AJAX load
        function attachEditButtonListeners() {
            // Event listeners will be re-attached by the existing code below
        }
        
        // Function to re-attach detail modal listeners after AJAX load
        function attachDetailModalListeners() {
            // Event listeners will be re-attached by the existing code below
        }
        
        // Add Admin User Modal
        const addAdminBtn = document.getElementById('add-admin-user-btn');
        const addAdminModal = document.getElementById('add-admin-modal');
        const modalContent = document.getElementById('admin-modal-content');
        const closeAdminModal = document.getElementById('close-admin-modal');
        const cancelAdminModal = document.getElementById('cancel-admin-modal');
        const addAdminForm = document.getElementById('add-admin-form');
        const submitAdminBtn = document.getElementById('submit-admin-btn');
        const submitAdminText = document.getElementById('submit-admin-text');
        const submitAdminLoading = document.getElementById('submit-admin-loading');
        const adminFormMessage = document.getElementById('admin-form-message');
        
        if (addAdminBtn && addAdminModal) {
            // Open modal with animation
            const openModal = function() {
                addAdminModal.classList.remove('hidden');
                // Trigger animation
                setTimeout(() => {
                    if (modalContent) {
                        modalContent.classList.remove('scale-95', 'opacity-0');
                        modalContent.classList.add('scale-100', 'opacity-100');
                    }
                }, 10);
                addAdminForm.reset();
                adminFormMessage.classList.add('hidden');
                // Prevent body scroll
                document.body.style.overflow = 'hidden';
            };
            
            // Close modal with animation
            const closeModal = function() {
                if (modalContent) {
                    modalContent.classList.remove('scale-100', 'opacity-100');
                    modalContent.classList.add('scale-95', 'opacity-0');
                }
                setTimeout(() => {
                    addAdminModal.classList.add('hidden');
                    addAdminForm.reset();
                    adminFormMessage.classList.add('hidden');
                    // Restore body scroll
                    document.body.style.overflow = '';
                }, 300);
            };
            
            // Open modal
            addAdminBtn.addEventListener('click', openModal);
            
            // Close modal handlers
            if (closeAdminModal) closeAdminModal.addEventListener('click', closeModal);
            if (cancelAdminModal) cancelAdminModal.addEventListener('click', closeModal);
            
            // Close on outside click
            addAdminModal.addEventListener('click', function(e) {
                if (e.target === addAdminModal) {
                    closeModal();
                }
            });
            
            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !addAdminModal.classList.contains('hidden')) {
                    closeModal();
                }
            });
            
            // Form submission
            if (addAdminForm) {
                addAdminForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Disable submit button
                    submitAdminBtn.disabled = true;
                    submitAdminText.classList.add('hidden');
                    submitAdminLoading.classList.remove('hidden');
                    adminFormMessage.classList.add('hidden');
                    
                    // Collect form data
                    const formData = new FormData(addAdminForm);
                    const data = {
                        name: formData.get('name'),
                        email: formData.get('email'),
                        phone: formData.get('phone'),
                        role: formData.get('role'),
                        account_status: 'active', // Default to active for new admin users
                    };
                    
                    // Send AJAX request
                    fetch('{{ route('admin.system.admin.create') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(data),
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Check if there's a warning about email
                            if (data.warning) {
                                adminFormMessage.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i><strong>Warning:</strong> ' + data.message + '<br><small>' + data.warning + '</small>';
                                adminFormMessage.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200');
                                adminFormMessage.classList.add('bg-yellow-50', 'text-yellow-800', 'border', 'border-yellow-200');
                            } else {
                                adminFormMessage.innerHTML = '<i class="fas fa-check-circle mr-2"></i>' + (data.message || 'Invitation sent successfully!');
                                adminFormMessage.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'border-red-200', 'bg-yellow-50', 'text-yellow-800', 'border-yellow-200');
                                adminFormMessage.classList.add('bg-green-50', 'text-green-700', 'border', 'border-green-200');
                            }
                            
                            // Close modal after 3 seconds and reload
                            setTimeout(() => {
                                closeModal();
                                window.location.reload();
                            }, 3000);
                        } else {
                            throw new Error(data.message || 'Failed to send invitation');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        adminFormMessage.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i>' + (error.message || 'An error occurred while sending the invitation.');
                        adminFormMessage.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200');
                        adminFormMessage.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
                    })
                    .finally(() => {
                        // Re-enable submit button
                        submitAdminBtn.disabled = false;
                        submitAdminText.classList.remove('hidden');
                        submitAdminLoading.classList.add('hidden');
                    });
                });
            }
        }

        // Admin Detail View Modal
        const adminBasicInfos = document.querySelectorAll('.admin-basic-info');
        const adminDetailModal = document.getElementById('admin-detail-modal');
        const adminDetailModalContent = document.getElementById('admin-detail-modal-content');
        const closeAdminDetailModal = document.getElementById('close-admin-detail-modal');
        const closeAdminDetailBtn = document.getElementById('close-admin-detail-btn');
        const editFromDetailBtn = document.getElementById('edit-from-detail-btn');
        
        if (adminBasicInfos.length > 0 && adminDetailModal) {
            // Function to open detail modal
            const openDetailModal = function(adminId, adminName, adminEmail, adminPhone, adminStatus, adminRole, adminCreated) {
                // Update name and email
                document.getElementById('admin-detail-name').textContent = adminName;
                document.getElementById('admin-detail-email').textContent = adminEmail;
                
                // Update avatar with initials
                const avatar = document.getElementById('admin-detail-avatar');
                const initials = adminName.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
                avatar.textContent = initials;
                
                // Update phone
                document.getElementById('admin-detail-phone').textContent = adminPhone || 'Not provided';
                
                // Update role with proper display name
                const roleDisplayNames = {
                    'super-admin': 'Super Administrator',
                    'editor-admin': 'Editor Administrator',
                    'staff-admin': 'Staff Administrator'
                };
                const roleDisplay = roleDisplayNames[adminRole] || 'Administrator';
                document.getElementById('admin-detail-role').textContent = roleDisplay;
                
                // Update created date
                document.getElementById('admin-detail-created').textContent = adminCreated || 'Not available';
                
                // Update status badge
                const statusBadge = document.getElementById('admin-detail-status');
                let statusClass, statusText;
                
                if (adminStatus === 'active') {
                    statusClass = 'bg-[#e8f7eb] text-[#1aae39] border border-[#1aae39]/20';
                    statusText = 'Active';
                } else if (adminStatus === 'suspended') {
                    statusClass = 'bg-[#fff8f0] text-[#dd5b00] border border-[#dd5b00]/25';
                    statusText = 'Suspended';
                } else {
                    statusClass = 'bg-[#fafafa] text-[#615d59] border border-black/10';
                    statusText = 'Suspended';
                }
                
                statusBadge.className = `inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ${statusClass}`;
                statusBadge.textContent = statusText;
                
                // Store admin data for edit button
                if (editFromDetailBtn) {
                    editFromDetailBtn.setAttribute('data-admin-id', adminId);
                    editFromDetailBtn.setAttribute('data-admin-name', adminName);
                    editFromDetailBtn.setAttribute('data-admin-email', adminEmail);
                    editFromDetailBtn.setAttribute('data-admin-phone', adminPhone || '');
                    editFromDetailBtn.setAttribute('data-admin-status', adminStatus);
                    editFromDetailBtn.setAttribute('data-admin-role', adminRole);
                }
                
                // Show modal with animation
                adminDetailModal.classList.remove('hidden');
                setTimeout(() => {
                    if (adminDetailModalContent) {
                        adminDetailModalContent.classList.remove('scale-95', 'opacity-0');
                        adminDetailModalContent.classList.add('scale-100', 'opacity-100');
                    }
                }, 10);
                document.body.style.overflow = 'hidden';
            };
            
            // Function to close detail modal
            const closeDetailModal = function() {
                if (adminDetailModalContent) {
                    adminDetailModalContent.classList.remove('scale-100', 'opacity-100');
                    adminDetailModalContent.classList.add('scale-95', 'opacity-0');
                }
                setTimeout(() => {
                    adminDetailModal.classList.add('hidden');
                    document.body.style.overflow = '';
                }, 300);
            };
            
            // Attach click handlers to admin basic info divs
            adminBasicInfos.forEach(infoDiv => {
                infoDiv.addEventListener('click', function(e) {
                    // Don't trigger if clicking inside an interactive element
                    if (e.target.closest('button') || e.target.closest('a')) {
                        return;
                    }
                    
                    const adminId = this.getAttribute('data-admin-id');
                    const adminName = this.getAttribute('data-admin-name');
                    const adminEmail = this.getAttribute('data-admin-email');
                    const adminPhone = this.getAttribute('data-admin-phone');
                    const adminStatus = this.getAttribute('data-admin-status');
                    const adminRole = this.getAttribute('data-admin-role');
                    const adminCreated = this.getAttribute('data-admin-created');
                    
                    openDetailModal(adminId, adminName, adminEmail, adminPhone, adminStatus, adminRole, adminCreated);
                });
            });
            
            // Close modal handlers
            if (closeAdminDetailModal) closeAdminDetailModal.addEventListener('click', closeDetailModal);
            if (closeAdminDetailBtn) closeAdminDetailBtn.addEventListener('click', closeDetailModal);
            
            // Close on outside click
            adminDetailModal.addEventListener('click', function(e) {
                if (e.target === adminDetailModal) {
                    closeDetailModal();
                }
            });
            
            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !adminDetailModal.classList.contains('hidden')) {
                    closeDetailModal();
                }
            });
            
            // Edit from detail modal
            if (editFromDetailBtn) {
                editFromDetailBtn.addEventListener('click', function() {
                    const adminId = this.getAttribute('data-admin-id');
                    const adminName = this.getAttribute('data-admin-name');
                    const adminEmail = this.getAttribute('data-admin-email');
                    const adminPhone = this.getAttribute('data-admin-phone');
                    const adminStatus = this.getAttribute('data-admin-status');
                    const adminRole = this.getAttribute('data-admin-role');
                    
                    // Close detail modal first
                    closeDetailModal();
                    
                    // Find and trigger the edit button click
                    setTimeout(() => {
                        const editBtn = document.querySelector(`.edit-admin-btn[data-admin-id="${adminId}"]`);
                        if (editBtn) {
                            editBtn.click();
                        } else {
                            // Manually open edit modal if button not found
                            if (typeof openEditModal === 'function') {
                                openEditModal(adminId, adminName, adminEmail, adminPhone, adminStatus, adminRole);
                            }
                        }
                    }, 350);
                });
            }
        }

        // Edit Admin User Modal
        const editAdminBtns = document.querySelectorAll('.edit-admin-btn');
        const editAdminModal = document.getElementById('edit-admin-modal');
        const editModalContent = document.getElementById('edit-admin-modal-content');
        const closeEditAdminModal = document.getElementById('close-edit-admin-modal');
        const cancelEditAdminModal = document.getElementById('cancel-edit-admin-modal');
        const editAdminForm = document.getElementById('edit-admin-form');
        const submitEditAdminBtn = document.getElementById('submit-edit-admin-btn');
        const submitEditAdminText = document.getElementById('submit-edit-admin-text');
        const submitEditAdminLoading = document.getElementById('submit-edit-admin-loading');
        const editAdminFormMessage = document.getElementById('edit-admin-form-message');
        
        if (editAdminBtns.length > 0 && editAdminModal) {
            // Open modal with animation
            const openEditModal = function(adminId, adminName, adminEmail, adminPhone, adminStatus, adminRole) {
                // Populate form fields
                document.getElementById('edit-admin-id').value = adminId;
                document.getElementById('edit-admin-name').value = adminName || '';
                document.getElementById('edit-admin-email').value = adminEmail || '';
                document.getElementById('edit-admin-phone').value = adminPhone || '';
                document.getElementById('edit-admin-role').value = adminRole || 'super-admin';
                document.getElementById('edit-admin-status').value = adminStatus || 'active';
                
                editAdminModal.classList.remove('hidden');
                // Trigger animation
                setTimeout(() => {
                    if (editModalContent) {
                        editModalContent.classList.remove('scale-95', 'opacity-0');
                        editModalContent.classList.add('scale-100', 'opacity-100');
                    }
                }, 10);
                editAdminFormMessage.classList.add('hidden');
                // Prevent body scroll
                document.body.style.overflow = 'hidden';
            };
            
            // Close modal with animation
            const closeEditModal = function() {
                if (editModalContent) {
                    editModalContent.classList.remove('scale-100', 'opacity-100');
                    editModalContent.classList.add('scale-95', 'opacity-0');
                }
                setTimeout(() => {
                    editAdminModal.classList.add('hidden');
                    editAdminForm.reset();
                    editAdminFormMessage.classList.add('hidden');
                    // Restore body scroll
                    document.body.style.overflow = '';
                }, 300);
            };
            
            // Attach click handlers to all edit buttons
            editAdminBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const adminId = this.getAttribute('data-admin-id');
                    const adminName = this.getAttribute('data-admin-name');
                    const adminEmail = this.getAttribute('data-admin-email');
                    const adminPhone = this.getAttribute('data-admin-phone');
                    const adminStatus = this.getAttribute('data-admin-status');
                    const adminRole = this.getAttribute('data-admin-role');
                    
                    openEditModal(adminId, adminName, adminEmail, adminPhone, adminStatus, adminRole);
                });
            });
            
            // Close modal handlers
            if (closeEditAdminModal) closeEditAdminModal.addEventListener('click', closeEditModal);
            if (cancelEditAdminModal) cancelEditAdminModal.addEventListener('click', closeEditModal);
            
            // Close on outside click
            editAdminModal.addEventListener('click', function(e) {
                if (e.target === editAdminModal) {
                    closeEditModal();
                }
            });
            
            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !editAdminModal.classList.contains('hidden')) {
                    closeEditModal();
                }
            });
            
            // Form submission
            if (editAdminForm) {
                editAdminForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const adminId = document.getElementById('edit-admin-id').value;
                    
                    // Disable submit button
                    submitEditAdminBtn.disabled = true;
                    submitEditAdminText.classList.add('hidden');
                    submitEditAdminLoading.classList.remove('hidden');
                    editAdminFormMessage.classList.add('hidden');
                    
                    // Collect form data
                    const formData = new FormData(editAdminForm);
                    const data = {
                        name: formData.get('name'),
                        phone: formData.get('phone'),
                        role: formData.get('role'),
                        account_status: formData.get('account_status'),
                    };
                    
                    // Send AJAX request
                    const updateUrl = '{{ url('/admin/system/admin') }}/' + adminId;
                    fetch(updateUrl, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(data),
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            editAdminFormMessage.innerHTML = '<i class="fas fa-check-circle mr-2"></i>' + (data.message || 'Admin updated successfully!');
                            editAdminFormMessage.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'border-red-200');
                            editAdminFormMessage.classList.add('bg-green-50', 'text-green-700', 'border', 'border-green-200');
                            
                            // Close modal after 2 seconds and reload
                            setTimeout(() => {
                                closeEditModal();
                                window.location.reload();
                            }, 2000);
                        } else {
                            throw new Error(data.message || 'Failed to update admin');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        editAdminFormMessage.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i>' + (error.message || 'An error occurred while updating the admin.');
                        editAdminFormMessage.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200');
                        editAdminFormMessage.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
                    })
                    .finally(() => {
                        // Re-enable submit button
                        submitEditAdminBtn.disabled = false;
                        submitEditAdminText.classList.remove('hidden');
                        submitEditAdminLoading.classList.add('hidden');
                    });
                });
            }
        }
    });
</script>
@endpush
