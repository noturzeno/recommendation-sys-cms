<!-- Sidebar Toggle Button -->
<button id="sidebar-toggle"
    type="button"
    class="fixed left-4 top-4 z-60 p-2 bg-white border border-black/10 rounded-[8px] shadow-[0px_4px_18px_rgba(0,0,0,0.04),0px_0.8px_2.9px_rgba(0,0,0,0.02)] hover:shadow-[0px_7px_15px_rgba(0,0,0,0.02),0px_14px_28px_rgba(0,0,0,0.04)] transition-all duration-300 text-[#615d59] hover:text-[rgba(0,0,0,0.95)] lg:hidden sidebar-toggle-btn focus:outline-none">
    <i class="fas fa-bars text-lg"></i>
</button>

<!-- Desktop Sidebar Toggle Button -->
<button id="desktop-sidebar-toggle"
    type="button"
    class="fixed left-4 top-20 z-60 p-2 bg-white border border-black/10 rounded-[8px] shadow-[0px_4px_18px_rgba(0,0,0,0.04),0px_0.8px_2.9px_rgba(0,0,0,0.02)] hover:shadow-[0px_7px_15px_rgba(0,0,0,0.02),0px_14px_28px_rgba(0,0,0,0.04)] transition-all duration-300 text-[#615d59] hover:text-[rgba(0,0,0,0.95)] hidden lg:block sidebar-toggle-btn focus:outline-none">
    <i class="fas fa-bars text-lg sidebar-toggle-icon"></i>
</button>

<aside id="admin-sidebar"
    class="fixed left-0 top-0 z-50 h-screen w-72 bg-white border-r border-black/10 sidebar-transition -translate-x-full lg:translate-x-0 sidebar-expanded invisible overflow-x-hidden">
    <div class="flex flex-col h-full overflow-x-hidden">
        <!-- Logo/Brand -->
        <div class="flex items-center justify-between p-6 border-b border-black/10 flex-shrink-0 bg-white">
            <div class="flex items-center space-x-3 sidebar-brand">
                <div
                    class="sidebar-brand-icon w-10 h-10 bg-[#31302e] rounded-[8px] flex items-center justify-center border border-black/10 shadow-[0px_1px_3px_rgba(0,0,0,0.01),0px_3px_7px_rgba(0,0,0,0.02)] hover:brightness-110 transition-all duration-300">
                    <i class="fas fa-user text-white text-lg"></i>
                </div>
                <div class="sidebar-brand-text">
                    <h2 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">{{ config('app.name', 'Keystone') }}</h2>
                    <p class="text-xs font-medium text-[#615d59]">Admin Portal</p>
                </div>
            </div>
            <!-- Close button for mobile -->
            <button id="sidebar-close" type="button" class="lg:hidden p-1 rounded-[4px] text-[#a39e98] hover:text-[rgba(0,0,0,0.95)] focus:outline-none">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-6 overflow-y-auto overflow-x-hidden sidebar-scroll sidebar-nav min-h-0" data-onboarding="navigation-menu">
            <div class="space-y-2 max-w-full">

                <!-- Overview -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-link flex items-center px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.dashboard.index') ? 'bg-[#f2f9ff] active' : '' }}"
                    data-tooltip="Dashboard"
                    data-onboarding="dashboard-overview">
                    <i class="fas fa-chart-pie w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.dashboard.index') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                    <span class="font-medium sidebar-text">Dashboard</span>
                    <div class="sidebar-tooltip">Dashboard</div>
                </a>
                @endif

                <!-- Commerce -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <p class="px-4 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-[0.08em] text-[#a39e98]">Commerce</p>
                @endif

                <!-- Shops -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <a href="{{ route('admin.shops.index') }}"
                    class="sidebar-link flex items-center px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.shops.*') ? 'bg-[#f2f9ff] active' : '' }}"
                    data-tooltip="Shops">
                    <i class="fas fa-store w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.shops.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                    <span class="font-medium sidebar-text">Shops</span>
                    <div class="sidebar-tooltip">Shops</div>
                </a>
                @endif

                <!-- Customers -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <a href="{{ route('admin.users.customers.index') }}"
                    class="sidebar-link flex items-center px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.users.customers.*') ? 'bg-[#f2f9ff] active' : '' }}"
                    data-tooltip="Customers">
                    <i class="fas fa-users w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.users.customers.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                    <span class="font-medium sidebar-text">Customers</span>
                    <div class="sidebar-tooltip">Customers</div>
                </a>
                @endif

                <!-- Categories -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <a href="{{ route('admin.categories.index') }}"
                    class="sidebar-link flex items-center px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.categories.*') ? 'bg-[#f2f9ff] active' : '' }}"
                    data-tooltip="Categories">
                    <i class="fas fa-folder-tree w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.categories.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                    <span class="font-medium sidebar-text">Categories</span>
                    <div class="sidebar-tooltip">Categories</div>
                </a>
                @endif

                <!-- Marketing -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <p class="px-4 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-[0.08em] text-[#a39e98]">Marketing</p>
                <div class="space-y-1" data-onboarding="promote-management">
                    <button type="button"
                        class="submenu-toggle sidebar-link w-full flex items-center justify-between px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out border-0 bg-transparent focus:outline-none {{ request()->routeIs('admin.promote.*', 'admin.simple_coupons.*', 'admin.coupon_listing_faq_sections.*', 'admin.page.coupons.*') ? 'bg-[#f2f9ff]' : '' }}">
                        <div class="flex items-center">
                            <i class="fas fa-bullhorn w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.promote.*', 'admin.simple_coupons.*', 'admin.coupon_listing_faq_sections.*', 'admin.page.coupons.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="font-medium sidebar-text">Promote</span>
                            <span
                                class="sidebar-beta-badge ml-2 inline-flex items-center px-2 py-0.5 text-[12px] font-semibold tracking-[0.0125em] text-[#097fe8] bg-[#f2f9ff] rounded-full">BETA</span>
                        </div>
                        <i
                            class="fas fa-chevron-down submenu-icon transition-all duration-300 ease-in-out text-xs text-[#615d59]"></i>
                    </button>

                    <div class="submenu ml-4 space-y-1 {{ request()->routeIs('admin.promote.*', 'admin.simple_coupons.*', 'admin.coupon_listing_faq_sections.*', 'admin.page.coupons.*') ? '' : 'hidden' }}">
                        <a href="{{ route('admin.promote.popups.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.promote.popups.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-window-maximize w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.promote.popups.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Popups</span>
                        </a>
                        <a href="{{ route('admin.promote.invite-banners.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.promote.invite-banners.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-image w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.promote.invite-banners.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Invite Banners</span>
                        </a>
                        <a href="{{ route('admin.promote.ad-placements.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.promote.ad-placements.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-rectangle-ad w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.promote.ad-placements.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Ad placements</span>
                        </a>
                        <a href="{{ route('admin.simple_coupons.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.simple_coupons.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-ticket-alt w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.simple_coupons.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Coupons</span>
                        </a>
                        <a href="{{ route('admin.page.coupons.edit') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.page.coupons.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-image w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.page.coupons.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Coupon listing page</span>
                        </a>
                        <a href="{{ route('admin.coupon_listing_faq_sections.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.coupon_listing_faq_sections.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-circle-question w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.coupon_listing_faq_sections.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Coupon FAQs</span>
                        </a>
                        <a href="{{ route('admin.promote.mailing.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.promote.mailing.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-envelope w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.promote.mailing.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Mailing</span>
                        </a>
                    </div>
                </div>
                @endif

                <!-- Content & Site -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <p class="px-4 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-[0.08em] text-[#a39e98]">Content & Site</p>
                <div class="space-y-1" data-onboarding="content-management">
                    <button type="button"
                        class="submenu-toggle sidebar-link w-full flex items-center justify-between px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out border-0 bg-transparent focus:outline-none {{ request()->routeIs('admin.content.*') ? 'bg-[#f2f9ff]' : '' }}">
                        <div class="flex items-center">
                            <i class="fas fa-file-alt w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.content.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="font-medium sidebar-text">Contents</span>
                        </div>
                        <i
                            class="fas fa-chevron-down submenu-icon transition-all duration-300 ease-in-out text-xs text-[#615d59]"></i>
                    </button>

                    <div class="submenu ml-4 space-y-1 {{ request()->routeIs('admin.content.*') ? '' : 'hidden' }}">
                        <a href="{{ route('admin.content.blog-categories.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.content.blog-categories.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-folder w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.content.blog-categories.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Blog Categories</span>
                        </a>
                        <a href="{{ route('admin.content.blog-posts.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.content.blog-posts.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-blog w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.content.blog-posts.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Blog Posts</span>
                        </a>
                        <a href="{{ route('admin.content.legal-documents.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.content.legal-documents.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-file-lines w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.content.legal-documents.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Legal Documents</span>
                        </a>
                    </div>
                </div>
                @endif

                @php
                    $pageMenuOpen = request()->routeIs(
                        'admin.page.*',
                        'admin.promotion_landings.*',
                        'admin.faq.*',
                        'admin.merchant-profiles.*',
                    );
                @endphp

                <!-- Page (storefront chrome: per-page banner, notification bar, etc.) -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <div class="space-y-1">
                    <button type="button"
                        class="submenu-toggle sidebar-link w-full flex items-center justify-between px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out border-0 bg-transparent focus:outline-none {{ $pageMenuOpen ? 'bg-[#f2f9ff]' : '' }}">
                        <div class="flex items-center">
                            <i class="fas fa-file-alt w-5 h-5 mr-3 sidebar-icon {{ $pageMenuOpen ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="font-medium sidebar-text">Page</span>
                        </div>
                        <i class="fas fa-chevron-down submenu-icon transition-all duration-300 ease-in-out text-xs text-[#615d59] {{ $pageMenuOpen ? 'rotate-180' : '' }}"></i>
                    </button>
                    <div class="submenu ml-4 space-y-1 {{ $pageMenuOpen ? '' : 'hidden' }}">
                        <a href="{{ route('admin.page.home.edit') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.page.home.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-home w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.page.home.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Home Page</span>
                        </a>
                        <a href="{{ route('admin.page.about-us.edit') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.page.about-us.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-info-circle w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.page.about-us.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">About Us</span>
                        </a>
                        <a href="{{ route('admin.page.faq.edit') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.page.faq.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-circle-question w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.page.faq.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">FAQ page</span>
                        </a>
                        <a href="{{ route('admin.page.guide.edit') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.page.guide.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-map-signs w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.page.guide.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Guide page</span>
                        </a>
                        <a href="{{ route('admin.page.search-result.edit') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.page.search-result.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-search w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.page.search-result.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Search result page</span>
                        </a>
                        <a href="{{ route('admin.page.collaboration.edit') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.page.collaboration.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-handshake w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.page.collaboration.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Collaboration page</span>
                        </a>
                        <a href="{{ route('admin.merchant-profiles.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.merchant-profiles.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)] active' : '' }}">
                            <i class="fas fa-clipboard-list w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.merchant-profiles.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Merchant submissions</span>
                        </a>
                        <a href="{{ route('admin.faq.categories.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.faq.categories.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-list w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.faq.categories.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">FAQ categories</span>
                        </a>
                        <a href="{{ route('admin.faq.items.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.faq.items.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-comments w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.faq.items.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">FAQ items</span>
                        </a>
                        <a href="{{ route('admin.page.notifications.edit', ['pageKey' => (collect(config('site_page_layout.notification_pages', []))->first() ?? [])['key'] ?? 'home']) }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.page.notifications.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-bell w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.page.notifications.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Site pages</span>
                            <div class="sidebar-tooltip">Notification bar per page</div>
                        </a>
                        <a href="{{ route('admin.promotion_landings.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.promotion_landings.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-tags w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.promotion_landings.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Promotion landings</span>
                            <div class="sidebar-tooltip">Campaign landing page CMS</div>
                        </a>
                    </div>
                </div>
                @endif

                <!-- CMS Page Builder -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <div class="space-y-1" data-onboarding="cms-management">
                    <button type="button"
                        class="submenu-toggle sidebar-link w-full flex items-center justify-between px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out border-0 bg-transparent focus:outline-none {{ request()->routeIs('admin.cms.*') ? 'bg-[#f2f9ff]' : '' }}">
                        <div class="flex items-center">
                            <i class="fas fa-layer-group w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.cms.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="font-medium sidebar-text">CMS</span>
                            <span
                                class="sidebar-beta-badge ml-2 inline-flex items-center px-2 py-0.5 text-[12px] font-semibold tracking-[0.0125em] text-[#097fe8] bg-[#f2f9ff] rounded-full">BETA</span>
                        </div>
                        <i
                            class="fas fa-chevron-down submenu-icon transition-all duration-300 ease-in-out text-xs text-[#615d59]"></i>
                    </button>

                    <div class="submenu ml-4 space-y-1 {{ request()->routeIs('admin.cms.*') ? '' : 'hidden' }}">
                        <a href="{{ route('admin.cms.pages.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.cms.pages.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-file w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.cms.pages.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Pages</span>
                            <div class="sidebar-tooltip">CMS Pages</div>
                        </a>
                        <a href="{{ route('admin.cms.templates.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.cms.templates.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i class="fas fa-layer-group w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.cms.templates.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Templates</span>
                            <div class="sidebar-tooltip">CMS Templates</div>
                        </a>
                    </div>
                </div>
                @endif

                <!-- File Manager -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <a href="{{ route('admin.filemanager.index') }}"
                    class="sidebar-link flex items-center px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.filemanager.*') ? 'bg-[#f2f9ff] active' : '' }}"
                    data-tooltip="File Manager">
                    <i class="fas fa-images w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.filemanager.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                    <span class="font-medium sidebar-text">File Manager</span>
                    <div class="sidebar-tooltip">File Manager</div>
                </a>
                @endif

                <!-- Insights -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <p class="px-4 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-[0.08em] text-[#a39e98]">Insights</p>
                <div class="space-y-1">
                    <button type="button"
                        class="submenu-toggle sidebar-link w-full flex items-center justify-between px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out border-0 bg-transparent focus:outline-none {{ request()->routeIs('admin.analytics.*') || request()->routeIs('admin.onboarding.*') ? 'bg-[#f2f9ff]' : '' }}">
                        <div class="flex items-center">
                            <i
                                class="fas fa-chart-line w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.analytics.*') || request()->routeIs('admin.onboarding.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="font-medium sidebar-text">Insights & Growth</span>
                        </div>
                        <i class="fas fa-chevron-down submenu-icon transition-all duration-300 ease-in-out text-xs text-[#615d59]"></i>
                    </button>
                
                    <div
                        class="submenu ml-4 space-y-1 {{ request()->routeIs('admin.analytics.*') || request()->routeIs('admin.onboarding.*') ? '' : 'hidden' }}">
                        <a href="{{ route('admin.analytics.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.analytics.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i
                                class="fas fa-chart-line w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.analytics.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Analytics</span>
                        </a>
                        <a href="{{ route('admin.onboarding.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.onboarding.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}">
                            <i
                                class="fas fa-road w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.onboarding.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Onboarding</span>
                        </a>
                    </div>
                </div>
                @endif

                <!-- Settings -->
                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <p class="px-4 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-[0.08em] text-[#a39e98]">Settings</p>
                <div class="space-y-1" data-onboarding="account-settings">
                    <button type="button"
                        class="submenu-toggle sidebar-link w-full flex items-center justify-between px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out border-0 bg-transparent focus:outline-none {{ request()->routeIs('admin.account.*') ? 'bg-[#f2f9ff]' : '' }}">
                        <div class="flex items-center">
                            <i class="fas fa-user-cog w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.account.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="font-medium sidebar-text">Account Settings</span>
                        </div>
                        <i
                            class="fas fa-chevron-down submenu-icon transition-all duration-300 ease-in-out text-xs text-[#615d59]"></i>
                    </button>

                    <div class="submenu ml-4 space-y-1 {{ request()->routeIs('admin.account.*') ? '' : 'hidden' }}">
                        <a href="{{ route('admin.account.profile') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.account.profile') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}"
                            data-onboarding="my-profile">
                            <i class="fas fa-user w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.account.profile') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">My Profile</span>
                        </a>
                        <a href="{{ route('admin.account.activity-log') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.account.activity-log') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}"
                            data-onboarding="my-activity-log">
                            <i class="fas fa-history w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.account.activity-log') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">My Activity Log</span>
                        </a>
                        <a href="{{ route('admin.account.preferences') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.account.preferences') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}"
                            data-onboarding="my-preferences">
                            <i class="fas fa-cog w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.account.preferences') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">My Preferences</span>
                            <span
                                class="sidebar-beta-badge ml-2 inline-flex items-center px-2 py-0.5 text-[12px] font-semibold tracking-[0.0125em] text-[#097fe8] bg-[#f2f9ff] rounded-full">BETA</span>
                        </a>
                    </div>
                </div>
                @endif

                @if(auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'editor-admin', 'staff-admin']))
                <div class="space-y-1" data-onboarding="system-settings">
                    <button type="button"
                        class="submenu-toggle sidebar-link w-full flex items-center justify-between px-4 py-3 text-[15px] font-semibold leading-snug text-[rgba(0,0,0,0.95)] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out border-0 bg-transparent focus:outline-none {{ request()->routeIs('admin.system.*') ? 'bg-[#f2f9ff]' : '' }}">
                        <div class="flex items-center">
                            <i class="fas fa-cogs w-5 h-5 mr-3 sidebar-icon {{ request()->routeIs('admin.system.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="font-medium sidebar-text">System Settings</span>
                        </div>
                        <i
                            class="fas fa-chevron-down submenu-icon transition-all duration-300 ease-in-out text-xs text-[#615d59]"></i>
                    </button>

                    <div class="submenu ml-4 space-y-1 {{ request()->routeIs('admin.system.*') ? '' : 'hidden' }}">
                        <a href="{{ route('admin.system.admin.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.system.admin.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}"
                            data-onboarding="admin-management">
                            <i class="fas fa-user-shield w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.system.admin.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Setting & Admins</span>
                        </a>
                        <a href="{{ route('admin.system.roles.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.system.roles.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}"
                            data-onboarding="manage-roles">
                            <i class="fas fa-key w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.system.roles.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Manage Roles</span>
                        </a>
                        <a href="{{ route('admin.system.permissions.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.system.permissions.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}"
                            data-onboarding="permissions-overview">
                            <i class="fas fa-shield-alt w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.system.permissions.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Permissions Overview</span>
                        </a>
                        <a href="{{ route('admin.system.sessions.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.system.sessions.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}"
                            data-onboarding="login-sessions">
                            <i class="fas fa-user-shield w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.system.sessions.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">Login Sessions</span>
                        </a>
                        <a href="{{ route('admin.system.activity-log.index') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.system.activity-log.*') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}"
                            data-onboarding="system-activity-log">
                            <i class="fas fa-history w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.system.activity-log.*') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">System Activity Log</span>
                        </a>
                        <a href="{{ route('admin.system.information') }}"
                            class="sidebar-link flex items-center px-4 py-2 text-[14px] font-medium leading-[1.43] text-[#615d59] rounded-[5px] hover:bg-black/[0.05] transition-all duration-300 ease-in-out focus:outline-none {{ request()->routeIs('admin.system.information') ? 'bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]' : '' }}"
                            data-onboarding="system-information">
                            <i class="fas fa-info-circle w-4 h-4 mr-3 sidebar-icon {{ request()->routeIs('admin.system.information') ? 'text-[#0075de]' : 'text-[#615d59]' }}"></i>
                            <span class="sidebar-text">System Information</span>
                        </a>
                    </div>
                </div>
                @endif

            </div>
        </nav>

        @if(config('app.env') === 'development')
        <!-- Bottom Section -->
        <div class="p-4 border-t border-black/10 flex-shrink-0 overflow-x-hidden bg-[#f6f5f4]/50">
            <!-- Expanded State -->
            <div class="sidebar-expanded-content bg-white border border-black/10 rounded-[12px] p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04),0px_2.025px_7.85px_rgba(0,0,0,0.027),0px_0.8px_2.93px_rgba(0,0,0,0.02),0px_0.175px_1.04px_rgba(0,0,0,0.01)]">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 bg-[#0075de] rounded-[8px] flex items-center justify-center border border-black/10 shadow-[0px_1px_3px_rgba(0,0,0,0.01)]">
                        <i class="fas fa-comments text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Contact Support</h4>
                        <p class="text-xs font-medium text-[#615d59]">If you need help, please contact our support team.</p>
                    </div>
                </div>
                <button type="button"
                    class="w-full mt-3 bg-[#0075de] text-white text-sm font-semibold py-2 px-4 rounded-[4px] border border-transparent hover:bg-[#005bab] active:scale-[0.98] transition-all duration-200 focus:outline-none"
                    onclick="openBugReportModal()">
                    Report Bug
                </button>
            </div>

            <!-- Collapsed State -->
            <div class="sidebar-collapsed-content hidden">
                <button type="button"
                    class="sidebar-link w-full flex items-center justify-center px-4 py-3 text-white rounded-[5px] bg-[#0075de] hover:bg-[#005bab] border border-transparent transition-all duration-300 ease-in-out focus:outline-none active:scale-[0.98]"
                    data-tooltip="Report Bug" onclick="openBugReportModal()">
                    <i class="fas fa-bug w-5 h-5 sidebar-icon"></i>
                    <div class="sidebar-tooltip">Report Bug</div>
                </button>
            </div>
        </div>
        @endif
    </div>
</aside>

@if(config('app.env') === 'development')
<!-- Bug Report Modal -->
<div id="bugReportModal" class="admin-modal-overlay z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-[12px] border border-black/10 max-w-6xl w-full max-h-[90vh] overflow-y-auto shadow-[0px_23px_52px_rgba(0,0,0,0.05),0px_14px_28px_rgba(0,0,0,0.04),0px_7px_15px_rgba(0,0,0,0.02),0px_3px_7px_rgba(0,0,0,0.02),0px_1px_3px_rgba(0,0,0,0.01)]">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-black/10">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-[#f2f9ff] rounded-[8px] flex items-center justify-center border border-black/10">
                    <i class="fas fa-bug text-[#097fe8] text-lg"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)]">Report a Bug</h3>
                    <p class="text-sm font-medium text-[#615d59]">Help us improve by reporting any issues you encounter</p>
                </div>
            </div>
            <button type="button" onclick="closeBugReportModal()" class="text-[#615d59] hover:text-[rgba(0,0,0,0.95)] p-2 rounded-[4px] hover:bg-black/[0.05] transition-all duration-200 focus:outline-none" aria-label="Close">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form id="bugReportForm" class="p-6">
            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Side - Screenshot Upload Area -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-sm font-medium text-[rgba(0,0,0,0.95)]">
                            Screenshot (Optional)
                        </label>
                        <button type="button" onclick="initiateScreenshotCapture()"
                            class="flex items-center space-x-2 px-3 py-1.5 text-sm font-semibold bg-[#0075de] text-white rounded-[4px] border border-transparent hover:bg-[#005bab] transition-colors focus:outline-none">
                            <i class="fas fa-camera"></i>
                            <span>Take Screenshot</span>
                        </button>
                    </div>
                    <div id="imageDropZone"
                        class="border-2 border-dashed border-[#dddddd] rounded-[12px] p-8 text-center hover:border-[#a39e98] transition-colors cursor-pointer hover:bg-[#f6f5f4] h-80">
                        <div id="dropZoneContent">
                            <i class="fas fa-cloud-upload-alt text-4xl text-[#a39e98] mb-4"></i>
                            <p class="text-[#615d59] mb-2">Drag and drop an image here, or click to select</p>
                            <p class="text-sm text-[#a39e98]">PNG, JPG, GIF up to 10MB</p>
                        </div>
                        <div id="imagePreview" class="hidden h-full">
                            <div
                                class="relative w-full h-full bg-[#f6f5f4] rounded-[12px] border-2 border-dashed border-black/10 overflow-hidden">
                                <div class="absolute inset-0 overflow-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100 screenshot-preview-container"
                                    style="padding: 0; margin: 0;">
                                    <img id="previewImg" class="w-full h-auto block" alt="Screenshot preview"
                                        style="margin: 0; padding: 0; border: none; display: block; width: 100%; height: auto;">
                                </div>
                                <div
                                    class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm rounded-full p-1 shadow-md z-10">
                                    <button type="button" onclick="removeImage(); event.stopPropagation();"
                                        class="text-[#dd5b00] hover:text-[#c24f00] text-sm p-1 rounded-full hover:bg-[#dd5b00]/10 transition-colors focus:outline-none">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>
                                <div
                                    class="absolute bottom-2 left-2 bg-white/90 backdrop-blur-sm rounded-[8px] px-2 py-1 text-xs font-medium text-[#615d59] shadow-[0px_4px_18px_rgba(0,0,0,0.04)] scroll-hint z-10 border border-black/10">
                                    <i class="fas fa-arrows-alt-v mr-1"></i>Scroll to view full image
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="file" id="imageInput" accept="image/*" class="hidden">
                </div>

                <!-- Right Side - Form Fields -->
                <div class="space-y-6">
                    <!-- Bug Description -->
                    <div>
                        <label for="bugDescription" class="block text-sm font-medium text-[rgba(0,0,0,0.95)] mb-2">
                            Bug Description *
                        </label>
                        <textarea id="bugDescription" name="description" rows="6"
                            class="w-full px-3 py-2 border border-[#dddddd] rounded-[4px] text-[rgba(0,0,0,0.9)] placeholder:text-[#a39e98] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] resize-none"
                            placeholder="Please describe the bug in detail. Include steps to reproduce, expected behavior, and actual behavior..."
                            required></textarea>
                    </div>

                    <!-- Bug Severity -->
                    <div>
                        <label for="bugSeverity" class="block text-sm font-medium text-[rgba(0,0,0,0.95)] mb-2">
                            Severity Level
                        </label>
                        <select id="bugSeverity" name="severity"
                            class="w-full px-3 py-2 border border-[#dddddd] rounded-[4px] text-[rgba(0,0,0,0.9)] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                            <option value="low">Low - Minor issue, workaround available</option>
                            <option value="medium" selected>Medium - Moderate issue, affects functionality</option>
                            <option value="high">High - Major issue, significantly impacts usage</option>
                            <option value="critical">Critical - System breaking, urgent fix needed</option>
                        </select>
                    </div>

                    <!-- Browser/Environment Info -->
                    <div>
                        <label for="browserInfo" class="block text-sm font-medium text-[rgba(0,0,0,0.95)] mb-2">
                            Browser & Environment
                        </label>
                        <input type="text" id="browserInfo" name="browser_info"
                            class="w-full px-3 py-2 border border-[#dddddd] rounded-[4px] text-[rgba(0,0,0,0.9)] placeholder:text-[#a39e98] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]"
                            placeholder="e.g., Chrome 120.0, Windows 11, 1920x1080">
                    </div>
                </div>
            </div>
        </form>

        <!-- Modal Footer -->
        <div class="flex items-center justify-end space-x-3 p-6 border-t border-black/10 bg-[#f6f5f4]">
            <button type="button" onclick="closeBugReportModal()"
                class="px-4 py-2 text-[rgba(0,0,0,0.95)] font-semibold bg-black/[0.05] border border-black/10 rounded-[4px] hover:bg-black/[0.08] transition-colors focus:outline-none">
                Cancel
            </button>
            <button type="button" onclick="submitBugReport()"
                class="px-6 py-2 bg-[#0075de] text-white font-semibold rounded-[4px] border border-transparent hover:bg-[#005bab] transition-colors flex items-center space-x-2 focus:outline-none active:scale-[0.98]">
                <i class="fas fa-paper-plane"></i>
                <span>Submit Report</span>
            </button>
        </div>
    </div>
</div>

<!-- Floating Screenshot Button -->
<div id="floatingScreenshotBtn" class="fixed bottom-6 right-6 z-50 hidden">
    <button type="button" onclick="captureScreenshotFromFloating()"
        class="flex items-center space-x-2 px-4 py-3 bg-[#0075de] text-white rounded-full border border-black/10 shadow-[0px_14px_28px_rgba(0,0,0,0.04),0px_7px_15px_rgba(0,0,0,0.02)] hover:bg-[#005bab] transition-all duration-300 transform hover:scale-105 focus:outline-none">
        <i class="fas fa-camera text-lg"></i>
        <span class="text-sm font-semibold">Capture Screenshot</span>
    </button>
    <div class="absolute -top-2 -right-2 w-6 h-6 bg-[#31302e] rounded-full flex items-center justify-center border border-black/10 shadow-sm">
        <i class="fas fa-times text-white text-xs cursor-pointer" onclick="cancelScreenshotCapture()"></i>
    </div>
</div>
@endif