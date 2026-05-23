@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Top bar: primary CTA + actions -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('admin.analytics.index') }}"
           class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[4px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-all duration-200 shadow-[0px_4px_18px_rgba(0,0,0,0.04)] active:scale-[0.98] w-fit">
            <i class="fas fa-chart-line mr-2"></i>
            <span class="hidden sm:inline">View Analytics Dashboard</span>
            <span class="sm:hidden">Analytics</span>
        </a>
        <div class="flex flex-wrap gap-3">
            <button type="button" id="refreshBtn" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-[rgba(0,0,0,0.95)] bg-black/[0.05] border border-black/10 rounded-[4px] hover:bg-black/[0.08] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-all duration-200">
                <i class="fas fa-sync-alt mr-2 text-[#615d59]"></i>
                <span class="hidden sm:inline">Refresh</span>
            </button>
            <button type="button" id="exportBtn" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-[rgba(0,0,0,0.95)] bg-black/[0.05] border border-black/10 rounded-[4px] hover:bg-black/[0.08] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-all duration-200">
                <i class="fas fa-download mr-2 text-[#615d59]"></i>
                Export
            </button>
        </div>
    </div>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
        <div>
            <h1 class="text-[26px] font-bold text-[rgba(0,0,0,0.95)] tracking-tight leading-tight">Data overview</h1>
            <p class="mt-2 text-sm font-medium text-[#615d59] max-w-xl">Monitor your platform performance and analytics</p>
        </div>
    </div>

     <!-- Quick Stats Grid -->
     <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="dashboard-card p-6 transition-all duration-300 cursor-pointer group transform hover:-translate-y-0.5" onclick="window.location.href='{{ route('admin.users.customers.index') }}'">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-[#615d59]">Customers</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tabular-nums">{{ number_format($stats['total_customers']) }}</p>
                </div>
                <div class="w-12 h-12 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center group-hover:brightness-[0.98] transition-all duration-300">
                    <i class="fas fa-users text-[#0075de] text-lg"></i>
                </div>
            </div>
            <div class="flex items-center mt-4">
                @if($stats['customer_growth_delta'] >= 0)
                    <i class="fas fa-arrow-up text-[#1aae39] text-sm mr-1"></i>
                    <span class="text-sm text-[#1aae39] font-semibold tabular-nums">+{{ $stats['new_customers_today'] }}</span>
                @else
                    <i class="fas fa-arrow-down text-[#dd5b00] text-sm mr-1"></i>
                    <span class="text-sm text-[#dd5b00] font-semibold tabular-nums">{{ $stats['new_customers_today'] }}</span>
                @endif
                <span class="text-sm text-[#a39e98] ml-1">today · {{ number_format($stats['active_customers']) }} active</span>
            </div>
        </div>

        <div class="dashboard-card p-6 transition-all duration-300 cursor-pointer group transform hover:-translate-y-0.5" onclick="window.location.href='{{ route('admin.shops.index') }}'">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-[#615d59]">Shops</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tabular-nums">{{ number_format($stats['total_shops']) }}</p>
                </div>
                <div class="w-12 h-12 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center group-hover:brightness-[0.98] transition-all duration-300">
                    <i class="fas fa-store text-[#0075de] text-lg"></i>
                </div>
            </div>
            <div class="flex items-center mt-4">
                <span class="text-sm text-[#1aae39] font-semibold tabular-nums">{{ number_format($stats['active_shops']) }}</span>
                <span class="text-sm text-[#a39e98] ml-1">active · {{ number_format($stats['sponsored_shops']) }} sponsored</span>
            </div>
        </div>

        <div class="dashboard-card p-6 transition-all duration-300 cursor-pointer group transform hover:-translate-y-0.5" onclick="window.location.href='{{ route('admin.categories.index') }}'">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-[#615d59]">Categories</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tabular-nums">{{ number_format($stats['total_categories']) }}</p>
                </div>
                <div class="w-12 h-12 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center group-hover:brightness-[0.98] transition-all duration-300">
                    <i class="fas fa-tags text-[#0075de] text-lg"></i>
                </div>
            </div>
            <div class="flex items-center mt-4">
                <span class="text-sm text-[#615d59] font-semibold tabular-nums">{{ number_format($stats['active_categories']) }}</span>
                <span class="text-sm text-[#a39e98] ml-1">active listing tabs</span>
            </div>
        </div>

        <div class="dashboard-card p-6 transition-all duration-300 cursor-pointer group transform hover:-translate-y-0.5" onclick="window.location.href='{{ route('admin.shops.index') }}'">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-[#615d59]">Shop Reviews</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tabular-nums">{{ number_format($stats['pending_reviews']) }}</p>
                </div>
                <div class="w-12 h-12 {{ $stats['pending_reviews'] > 0 ? 'bg-[#fff4e6]' : 'bg-[#f2f9ff]' }} rounded-[8px] border border-black/10 flex items-center justify-center group-hover:brightness-[0.98] transition-all duration-300">
                    <i class="fas fa-star {{ $stats['pending_reviews'] > 0 ? 'text-[#dd5b00]' : 'text-[#0075de]' }} text-lg"></i>
                </div>
            </div>
            <div class="flex items-center mt-4">
                @if($stats['pending_reviews'] > 0)
                    <span class="text-sm text-[#dd5b00] font-semibold">Needs moderation</span>
                @else
                    <span class="text-sm text-[#1aae39] font-semibold">All caught up</span>
                @endif
                <span class="text-sm text-[#a39e98] ml-1">· {{ number_format($stats['approved_reviews']) }} approved</span>
            </div>
        </div>

        <div class="dashboard-card p-6 transition-all duration-300 cursor-pointer group transform hover:-translate-y-0.5" onclick="window.location.href='{{ route('admin.simple_coupons.index') }}'">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-[#615d59]">Coupons</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tabular-nums">{{ number_format($stats['published_coupons']) }}</p>
                </div>
                <div class="w-12 h-12 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center group-hover:brightness-[0.98] transition-all duration-300">
                    <i class="fas fa-ticket-alt text-[#0075de] text-lg"></i>
                </div>
            </div>
            <div class="flex items-center mt-4">
                <span class="text-sm text-[#615d59] font-semibold tabular-nums">{{ number_format($stats['draft_coupons']) }}</span>
                <span class="text-sm text-[#a39e98] ml-1">drafts</span>
            </div>
        </div>

        <div class="dashboard-card p-6 transition-all duration-300 cursor-pointer group transform hover:-translate-y-0.5" onclick="window.location.href='{{ route('admin.content.blog-posts.index') }}'">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-[#615d59]">Blog Posts</p>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mt-1 tabular-nums">{{ number_format($stats['published_posts']) }}</p>
                </div>
                <div class="w-12 h-12 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center group-hover:brightness-[0.98] transition-all duration-300">
                    <i class="fas fa-newspaper text-[#0075de] text-lg"></i>
                </div>
            </div>
            <div class="flex items-center mt-4">
                <span class="text-sm text-[#615d59] font-semibold tabular-nums">{{ number_format($stats['draft_posts']) }}</span>
                <span class="text-sm text-[#a39e98] ml-1">drafts</span>
            </div>
        </div>
    </div>

    @if($stats['contacts_have_status'] && $stats['unread_contacts'] > 0)
    <div class="dashboard-card p-4 flex items-center justify-between border-[#dd5b00]/20 bg-[#fffaf5]">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-[#fff4e6] rounded-[8px] border border-black/10 flex items-center justify-center">
                <i class="fas fa-envelope text-[#dd5b00]"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">{{ number_format($stats['unread_contacts']) }} unread contact {{ Str::plural('message', $stats['unread_contacts']) }}</p>
                <p class="text-xs font-medium text-[#615d59]">Waiting for a response in the inbox</p>
            </div>
        </div>
        <a href="{{ route('admin.content.contact-submissions.index') }}" class="text-sm font-semibold text-[#0075de] hover:underline shrink-0">View inbox →</a>
    </div>
    @elseif($stats['total_contacts'] > 0)
    <div class="dashboard-card p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center">
                <i class="fas fa-envelope text-[#0075de]"></i>
            </div>
            <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">{{ number_format($stats['total_contacts']) }} contact {{ Str::plural('submission', $stats['total_contacts']) }}</p>
        </div>
        <a href="{{ route('admin.content.contact-submissions.index') }}" class="text-sm font-semibold text-[#0075de] hover:underline shrink-0">View inbox →</a>
    </div>
    @endif

    @if(($analytics['total_clicks'] ?? 0) > 0)
    <div class="dashboard-card p-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Engagement (30 days)</h2>
                <p class="text-sm font-medium text-[#615d59]">Click tracking across the storefront</p>
            </div>
            <a href="{{ route('admin.analytics.index') }}" class="text-sm font-semibold text-[#0075de] hover:underline">Full analytics →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ number_format($analytics['total_clicks']) }}</div>
                <div class="text-xs font-medium text-[#615d59]">Total Clicks</div>
            </div>
            <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ number_format($analytics['unique_users'] ?? 0) }}</div>
                <div class="text-xs font-medium text-[#615d59]">Unique Users</div>
            </div>
            <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ number_format($analytics['vendor_clicks'] ?? 0) }}</div>
                <div class="text-xs font-medium text-[#615d59]">Shop Clicks</div>
            </div>
            <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ number_format($analytics['filter_clicks'] ?? 0) }}</div>
                <div class="text-xs font-medium text-[#615d59]">Filter Clicks</div>
            </div>
        </div>
    </div>
    @endif

     <!-- Overview Section -->
     <div class="dashboard-card p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
            <h2 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Overview</h2>
            <div class="dashboard-segment">
                <button type="button" class="overview-tab-btn px-3 py-2 text-sm font-semibold rounded-[5px] transition-all duration-200 active" data-period="today">
                    Today
                </button>
                <button type="button" class="overview-tab-btn px-3 py-2 text-sm font-semibold rounded-[5px] transition-all duration-200" data-period="week">
                    This Week
                </button>
                <button type="button" class="overview-tab-btn px-3 py-2 text-sm font-semibold rounded-[5px] transition-all duration-200" data-period="month">
                    This Month
                </button>
                <button type="button" class="overview-tab-btn px-3 py-2 text-sm font-semibold rounded-[5px] transition-all duration-200" data-period="year">
                    This Year
                </button>
            </div>
        </div>
        
        <!-- Today Overview -->
        <div id="overview-today" class="overview-content">
            <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
                <!-- Activity Card -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-10 h-10 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center">
                                <i class="fas fa-chart-line text-[#0075de]"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-[#615d59]">Today's Activity</h3>
                                <p class="text-xs font-medium text-[#a39e98]">{{ $dateStats['date_ranges']['today'] }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['today']['new_customers'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Customers</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['today']['new_shops'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Shops</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['today']['new_reviews'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Reviews</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['recent_activity']['active_sessions'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">Active Sessions</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['recent_activity']['recent_logins'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">Logins (7d)</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold {{ $dateStats['recent_activity']['pending_reviews'] > 0 ? 'text-[#dd5b00]' : 'text-[rgba(0,0,0,0.95)]' }} tabular-nums">{{ $dateStats['recent_activity']['pending_reviews'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">Pending Reviews</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Week Overview -->
        <div id="overview-week" class="overview-content hidden">
            <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
                <!-- Activity Card -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-10 h-10 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center">
                                <i class="fas fa-chart-line text-[#0075de]"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-[#615d59]">This Week's Activity</h3>
                                <p class="text-xs font-medium text-[#a39e98]">{{ $dateStats['date_ranges']['this_week'] }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_week']['new_customers'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Customers</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_week']['new_shops'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Shops</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_week']['new_reviews'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Reviews</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_week']['approved_reviews'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">Approved Reviews</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Month Overview -->
        <div id="overview-month" class="overview-content hidden">
            <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
                <!-- Activity Card -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-10 h-10 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center">
                                <i class="fas fa-chart-line text-[#0075de]"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-[#615d59]">This Month's Activity</h3>
                                <p class="text-xs font-medium text-[#a39e98]">{{ $dateStats['date_ranges']['this_month'] }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_month']['new_customers'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Customers</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_month']['new_shops'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Shops</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_month']['new_reviews'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Reviews</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_month']['approved_reviews'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">Approved Reviews</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Year Overview -->
        <div id="overview-year" class="overview-content hidden">
            <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
                <!-- Activity Card -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-10 h-10 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center">
                                <i class="fas fa-chart-line text-[#0075de]"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-[#615d59]">This Year's Activity</h3>
                                <p class="text-xs font-medium text-[#a39e98]">{{ $dateStats['date_ranges']['this_year'] }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_year']['new_customers'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Customers</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_year']['new_shops'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Shops</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ $dateStats['this_year']['new_reviews'] }}</div>
                            <div class="text-xs font-medium text-[#615d59]">New Reviews</div>
                        </div>
                        <div class="bg-[#f6f5f4] rounded-[8px] border border-black/[0.06] p-3 text-center">
                            <div class="text-lg font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ number_format($stats['total_shops']) }}</div>
                            <div class="text-xs font-medium text-[#615d59]">Total Shops</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Activity Section -->
    <!-- <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-900">Product activity</h2>
            <div class="flex space-x-2">
                <button class="px-3 py-1 text-sm text-gray-600 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-300">
                    Today
                </button>
                <button class="px-3 py-1 text-sm text-primary border-b-2 border-blue-600">
                    This Week
                </button>
                <button class="px-3 py-1 text-sm text-gray-600 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-300">
                    This Month
                </button>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-medium text-gray-600 text-sm">Course</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-600 text-sm">Status</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-600 text-sm">Students</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-600 text-sm">Revenue</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-600 text-sm">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=40&h=40&fit=crop&crop=center" 
                                     alt="Course" class="w-10 h-10 rounded-lg object-cover">
                                <div>
                                    <p class="font-medium text-gray-900">Web Development Fundamentals</p>
                                    <p class="text-sm text-gray-500">Programming</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Active
                            </span>
                        </td>
                        <td class="py-4 px-4 text-gray-900">142</td>
                        <td class="py-4 px-4 text-gray-900 font-medium">$12,450</td>
                        <td class="py-4 px-4">
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=40&h=40&fit=crop&crop=center" 
                                     alt="Course" class="w-10 h-10 rounded-lg object-cover">
                                <div>
                                    <p class="font-medium text-gray-900">Digital Marketing Mastery</p>
                                    <p class="text-sm text-gray-500">Marketing</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Pending
                            </span>
                        </td>
                        <td class="py-4 px-4 text-gray-900">89</td>
                        <td class="py-4 px-4 text-gray-900 font-medium">$8,920</td>
                        <td class="py-4 px-4">
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=40&h=40&fit=crop&crop=center" 
                                     alt="Course" class="w-10 h-10 rounded-lg object-cover">
                                <div>
                                    <p class="font-medium text-gray-900">Data Science Bootcamp</p>
                                    <p class="text-sm text-gray-500">Technology</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Active
                            </span>
                        </td>
                        <td class="py-4 px-4 text-gray-900">203</td>
                        <td class="py-4 px-4 text-gray-900 font-medium">$18,750</td>
                        <td class="py-4 px-4">
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=40&h=40&fit=crop&crop=center" 
                                     alt="Course" class="w-10 h-10 rounded-lg object-cover">
                                <div>
                                    <p class="font-medium text-gray-900">UI/UX Design Principles</p>
                                    <p class="text-sm text-gray-500">Design</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Draft
                            </span>
                        </td>
                        <td class="py-4 px-4 text-gray-900">67</td>
                        <td class="py-4 px-4 text-gray-900 font-medium">$5,340</td>
                        <td class="py-4 px-4">
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="flex items-center justify-between mt-6 pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600">Showing 1 to 4 of 12 results</p>
            <div class="flex space-x-2">
                <button class="px-3 py-1 text-sm text-gray-500 hover:text-gray-700 disabled:opacity-50" disabled>
                    Previous
                </button>
                <button class="px-3 py-1 text-sm bg-blue-600 text-white rounded">1</button>
                <button class="px-3 py-1 text-sm text-gray-700 hover:text-gray-900">2</button>
                <button class="px-3 py-1 text-sm text-gray-700 hover:text-gray-900">3</button>
                <button class="px-3 py-1 text-sm text-gray-700 hover:text-gray-900">
                    Next
                </button>
            </div>
        </div>
    </div> -->

    <!-- Recent Activities Section - Combined Card with Tabs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="dashboard-card overflow-hidden">
        <!-- Card Header with Tabs -->
        <div class="border-b border-black/10 bg-[#fafafa]">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between px-6 py-4">
                <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Recent</h3>
                <div class="dashboard-segment sm:ml-auto">
                    <button type="button" class="tab-btn flex flex-col items-center px-3 py-3 text-sm font-semibold rounded-[5px] transition-all duration-200 active" data-tab="shops">
                        <i class="fas fa-store mb-1 text-[15px]"></i>
                        <span>Shops</span>
                    </button>
                    <button type="button" class="tab-btn flex flex-col items-center px-3 py-3 text-sm font-semibold rounded-[5px] transition-all duration-200" data-tab="customers">
                        <i class="fas fa-user mb-1 text-[15px]"></i>
                        <span>Customers</span>
                    </button>
                    <button type="button" class="tab-btn flex flex-col items-center px-3 py-3 text-sm font-semibold rounded-[5px] transition-all duration-200" data-tab="reviews">
                        <i class="fas fa-star mb-1 text-[15px]"></i>
                        <span>Reviews</span>
                    </button>
                    <button type="button" class="tab-btn flex flex-col items-center px-3 py-3 text-sm font-semibold rounded-[5px] transition-all duration-200" data-tab="sessions">
                        <i class="fas fa-sign-in-alt mb-1 text-[15px]"></i>
                        <span>Sessions</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
            <!-- Shops Tab -->
            <div id="tab-shops" class="tab-content">
                <div class="space-y-3">
                    @forelse($recent_shops as $shop)
                    <a href="{{ route('admin.shops.edit', $shop) }}" class="flex items-center justify-between py-3 border-b border-black/[0.06] last:border-b-0 hover:bg-[#f6f5f4]/50 -mx-2 px-2 rounded-[8px] transition-colors">
                        <div class="flex items-center space-x-3 min-w-0">
                            <div class="w-9 h-9 bg-[#f2f9ff] rounded-full border border-black/[0.06] flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-store text-[#0075de] text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)] truncate">{{ $shop->label }}</p>
                                <p class="text-xs font-medium text-[#a39e98] truncate">{{ $shop->category?->label ?? 'Uncategorized' }}</p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0 pl-2">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[12px] font-semibold tracking-wide
                                {{ $shop->is_active ? 'text-[#1aae39] bg-[#1aae39]/10' : 'text-[#615d59] bg-[#f6f5f4]' }}">
                                {{ $shop->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <p class="text-xs font-medium text-[#a39e98] mt-1">{{ $shop->created_at->diffForHumans() }}</p>
                        </div>
                    </a>
                    @empty
                    <div class="text-center py-10">
                        <i class="fas fa-store text-[#a39e98] text-3xl mb-2 opacity-60"></i>
                        <p class="text-[#615d59] text-sm font-medium">No shops yet</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Customers Tab -->
            <div id="tab-customers" class="tab-content hidden">
                <div class="space-y-3">
                    @forelse($recent_users as $user)
                    <div class="flex items-center justify-between py-3 border-b border-black/[0.06] last:border-b-0 hover:bg-[#f6f5f4]/50 -mx-2 px-2 rounded-[8px] transition-colors">
                        <div class="flex items-center space-x-3 min-w-0">
                            <div class="w-9 h-9 bg-[#2a9d99]/12 rounded-full border border-black/[0.06] flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user text-[#2a9d99] text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)] truncate">{{ $user->name }}</p>
                                <p class="text-xs font-medium text-[#a39e98] truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0 pl-2">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[12px] font-semibold tracking-wide text-[#097fe8] bg-[#f2f9ff]">
                                Customer
                            </span>
                            <p class="text-xs font-medium text-[#a39e98] mt-1">{{ $user->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10">
                        <i class="fas fa-user text-[#a39e98] text-3xl mb-2 opacity-60"></i>
                        <p class="text-[#615d59] text-sm font-medium">No recent customers</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Reviews Tab -->
            <div id="tab-reviews" class="tab-content hidden">
                <div class="space-y-3">
                    @forelse($recent_reviews as $review)
                    <a href="{{ $review->shop ? route('admin.shops.reviews.index', $review->shop) : route('admin.shops.index') }}" class="flex items-center justify-between py-3 border-b border-black/[0.06] last:border-b-0 hover:bg-[#f6f5f4]/50 -mx-2 px-2 rounded-[8px] transition-colors">
                        <div class="flex items-center space-x-3 min-w-0">
                            <div class="w-9 h-9 bg-[#f6f5f4] rounded-full border border-black/[0.06] flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-star text-[#dd5b00] text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)] truncate">{{ $review->customer->name ?? 'Anonymous' }}</p>
                                <p class="text-xs font-medium text-[#a39e98] truncate">{{ $review->shop?->label ?? 'Unknown shop' }}</p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0 pl-2">
                            <div class="flex items-center justify-end space-x-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-xs {{ $i <= $review->rating ? 'text-[#dd5b00]' : 'text-[#a39e98]/40' }}"></i>
                                @endfor
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded-full text-[11px] font-semibold
                                @if($review->status === 'pending') text-[#dd5b00] bg-[#fff4e6]
                                @elseif($review->status === 'approved') text-[#1aae39] bg-[#1aae39]/10
                                @else text-[#615d59] bg-[#f6f5f4] @endif">
                                {{ $review->statusDisplayLabel() }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <div class="text-center py-10">
                        <i class="fas fa-star text-[#a39e98] text-3xl mb-2 opacity-60"></i>
                        <p class="text-[#615d59] text-sm font-medium">No recent reviews</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Sessions Tab -->
            <div id="tab-sessions" class="tab-content hidden">
                <div class="space-y-3">
                    @forelse($recent_login_sessions as $session)
                    <div class="flex items-center justify-between py-3 border-b border-black/[0.06] last:border-b-0 hover:bg-[#f6f5f4]/50 -mx-2 px-2 rounded-[8px] transition-colors">
                        <div class="flex items-center space-x-3 min-w-0">
                            <div class="w-9 h-9 bg-[#f2f9ff] rounded-full border border-black/[0.06] flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-sign-in-alt text-[#0075de] text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)] truncate">{{ $session->user->name ?? 'Unknown User' }}</p>
                                <p class="text-xs font-medium text-[#a39e98] truncate">{{ $session->device_type }} • {{ $session->browser }}</p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0 pl-2">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[12px] font-semibold tracking-wide
                                @if($session->is_active) text-[#1aae39] bg-[#1aae39]/10
                                @else text-[#615d59] bg-[#f6f5f4] @endif">
                                {{ $session->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <p class="text-xs font-medium text-[#a39e98] mt-1">{{ $session->login_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10">
                        <i class="fas fa-sign-in-alt text-[#a39e98] text-3xl mb-2 opacity-60"></i>
                        <p class="text-[#615d59] text-sm font-medium">No recent login sessions</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <!-- Popular Shops Card -->
    <div class="dashboard-card overflow-hidden">
        <div class="border-b border-black/10 bg-[#fafafa] px-6 py-4">
            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Popular Shops</h3>
            <p class="text-xs font-medium text-[#a39e98] mt-1">Most clicked shop listings (last 30 days)</p>
        </div>
        <div class="p-6">
            <div class="space-y-3">
                @forelse($popular_vendors as $vendor)
                <div class="flex items-center justify-between py-3 border-b border-black/[0.06] last:border-b-0 hover:bg-[#f6f5f4]/50 -mx-2 px-2 rounded-[8px] transition-colors">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-9 h-9 bg-[#f2f9ff] rounded-full border border-black/[0.06] flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-store text-[#0075de] text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)] truncate">{{ $vendor->vendor_name }}</p>
                            <p class="text-xs font-medium text-[#a39e98]">Shop listing clicks</p>
                        </div>
                    </div>
                    <div class="text-right flex-shrink-0 pl-2">
                        <p class="text-sm font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ number_format($vendor->click_count) }}</p>
                        <p class="text-xs font-medium text-[#615d59]">{{ $vendor->unique_users }} users</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-10">
                    <i class="fas fa-store text-[#a39e98] text-3xl mb-2 opacity-60"></i>
                    <p class="text-[#615d59] text-sm font-medium">No shop clicks recorded</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="dashboard-card p-6">
        <h2 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight mb-6">Quick Actions</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.shops.create') }}" class="flex flex-col items-center justify-center p-6 border border-black/10 rounded-[12px] bg-white hover:bg-[#f6f5f4] hover:border-black/15 transition-all duration-200 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shadow-[0px_1px_3px_rgba(0,0,0,0.01)] hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
                <div class="w-16 h-16 bg-[#f2f9ff] rounded-[12px] border border-black/10 flex items-center justify-center mb-3 group-hover:brightness-[0.98] transition-all">
                    <i class="fas fa-store text-[#0075de] text-xl"></i>
                </div>
                <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)] group-hover:text-[#0075de] transition-colors">New Shop</span>
            </a>
            <a href="{{ route('admin.simple_coupons.create') }}" class="flex flex-col items-center justify-center p-6 border border-black/10 rounded-[12px] bg-white hover:bg-[#f6f5f4] hover:border-black/15 transition-all duration-200 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shadow-[0px_1px_3px_rgba(0,0,0,0.01)] hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
                <div class="w-16 h-16 bg-[#f2f9ff] rounded-[12px] border border-black/10 flex items-center justify-center mb-3 group-hover:brightness-[0.98] transition-all">
                    <i class="fas fa-ticket-alt text-[#0075de] text-xl"></i>
                </div>
                <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)] group-hover:text-[#0075de] transition-colors">New Coupon</span>
            </a>
            <a href="{{ route('admin.content.blog-posts.create') }}" class="flex flex-col items-center justify-center p-6 border border-black/10 rounded-[12px] bg-white hover:bg-[#f6f5f4] hover:border-black/15 transition-all duration-200 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shadow-[0px_1px_3px_rgba(0,0,0,0.01)] hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
                <div class="w-16 h-16 bg-[#f2f9ff] rounded-[12px] border border-black/10 flex items-center justify-center mb-3 group-hover:brightness-[0.98] transition-all">
                    <i class="fas fa-pen text-[#0075de] text-xl"></i>
                </div>
                <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)] group-hover:text-[#0075de] transition-colors">New Blog Post</span>
            </a>
            <a href="{{ route('admin.analytics.index') }}" class="flex flex-col items-center justify-center p-6 border border-black/10 rounded-[12px] bg-white hover:bg-[#f6f5f4] hover:border-black/15 transition-all duration-200 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shadow-[0px_1px_3px_rgba(0,0,0,0.01)] hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
                <div class="w-16 h-16 bg-[#f2f9ff] rounded-[12px] border border-black/10 flex items-center justify-center mb-3 group-hover:brightness-[0.98] transition-all">
                    <i class="fas fa-chart-line text-[#0075de] text-xl"></i>
                </div>
                <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)] group-hover:text-[#0075de] transition-colors">View Analytics</span>
            </a>
        </div>
    </div>
   
</div>
@endsection

@push('styles')
<style>
    /* DESIGN.md — cards, whisper borders, soft elevation */
    .dashboard-card {
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        box-shadow:
            0px 4px 18px rgba(0, 0, 0, 0.04),
            0px 2.025px 7.84688px rgba(0, 0, 0, 0.027),
            0px 0.8px 2.925px rgba(0, 0, 0, 0.02),
            0px 0.175px 1.04062px rgba(0, 0, 0, 0.01);
    }

    .dashboard-segment {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        padding: 4px;
        background: #f6f5f4;
        border-radius: 8px;
        border: 1px solid rgba(0, 0, 0, 0.06);
        gap: 4px;
    }

    .tab-btn {
        transition: all 0.2s ease-in-out;
        min-height: 60px;
        border: 1px solid transparent;
        background: transparent;
        color: #615d59;
        cursor: pointer;
    }

    .tab-btn.active {
        background: #ffffff;
        color: rgba(0, 0, 0, 0.95);
        border-color: rgba(0, 0, 0, 0.1);
        box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.01);
    }

    .tab-btn:not(.active):hover {
        color: rgba(0, 0, 0, 0.95);
        background: rgba(0, 0, 0, 0.04);
    }

    .overview-tab-btn {
        transition: all 0.2s ease-in-out;
        min-height: 40px;
        border: 1px solid transparent;
        background: transparent;
        color: #615d59;
        cursor: pointer;
    }

    .overview-tab-btn.active {
        background: #ffffff;
        color: rgba(0, 0, 0, 0.95);
        border-color: rgba(0, 0, 0, 0.1);
        box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.01);
    }

    .overview-tab-btn:not(.active):hover {
        color: rgba(0, 0, 0, 0.95);
        background: rgba(0, 0, 0, 0.04);
    }

    /* Loading animation */
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    .loading {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    /* Smooth transitions for stat cards */
    .stat-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Chart container styling */
    canvas {
        max-height: 100%;
    }
</style>
@endpush

@push('scripts')
<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Add any dashboard-specific JavaScript here
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize any charts or interactive elements
        
        // Initialize charts
        initializeCharts();
        
        // Tab switching functionality
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetTab = this.getAttribute('data-tab');
                
                tabButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                // Hide all tab contents
                tabContents.forEach(content => {
                    content.classList.add('hidden');
                });
                
                // Show target tab content
                const targetContent = document.getElementById('tab-' + targetTab);
                if (targetContent) {
                    targetContent.classList.remove('hidden');
                }
            });
        });
        
        // Overview tab switching functionality
        const overviewTabButtons = document.querySelectorAll('.overview-tab-btn');
        const overviewTabContents = document.querySelectorAll('.overview-content');
        
        overviewTabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetPeriod = this.getAttribute('data-period');
                
                overviewTabButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                // Hide all overview tab contents
                overviewTabContents.forEach(content => {
                    content.classList.add('hidden');
                });
                
                // Show target overview tab content
                const targetContent = document.getElementById('overview-' + targetPeriod);
                if (targetContent) {
                    targetContent.classList.remove('hidden');
                }
            });
        });
        
        // Export button functionality
        const exportBtn = document.getElementById('exportBtn');
        if (exportBtn) {
            exportBtn.addEventListener('click', function() {
                // Show loading state
                const originalContent = exportBtn.innerHTML;
                exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Exporting...';
                exportBtn.disabled = true;
                
                // Create a temporary link to trigger download
                const link = document.createElement('a');
                link.href = '{{ route("admin.dashboard.export") }}';
                link.download = 'dashboard_export_' + new Date().toISOString().slice(0, 19).replace(/:/g, '-') + '.csv';
                
                // Append to body, click, and remove
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                // Reset button state after a short delay
                setTimeout(() => {
                    exportBtn.innerHTML = originalContent;
                    exportBtn.disabled = false;
                }, 1000);
            });
        }
        
        // Refresh button functionality
        const refreshBtn = document.getElementById('refreshBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function() {
                const icon = refreshBtn.querySelector('i');
                icon.classList.add('fa-spin');
                refreshBtn.disabled = true;
                
                // Reload the page after a short delay to show the animation
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            });
        }
        
    });
    
    // Initialize all charts
    function initializeCharts() {
        // Charts removed - courses and orders modules removed
    }
    
</script>
@endpush