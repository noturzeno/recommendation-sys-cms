<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    @stack('meta')

    <!-- CSRF Token Handler - Must load synchronously to intercept all fetch requests -->
    <script src="{{ asset('js/csrf-handler.js') }}"></script>
    <title>@yield('title', 'Admin Dashboard') - {{ config('app.name', 'Keystone') }}</title>


    <!-- Google Fonts - Inter (admin panel) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome - Critical Icons Only -->
    <link rel="preload" href="{{ asset('assets/fontawesome/webfonts/fa-solid-900.woff2') }}" as="font"
        type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.css') }}" media="print"
        onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">
    </noscript>
    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Critical Styles - Inline -->
    <style>
        /* Critical Tailwind Classes */
        .min-h-screen {
            min-height: 100vh
        }

        /* Warm canvas — DESIGN.md warm white */
        .bg-gray-50 {
            background-color: #f6f5f4
        }

        .font-sans {
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-feature-settings: "lnum" 1, "locl" 1;
        }

        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale
        }

        .flex {
            display: flex
        }

        .items-center {
            align-items: center
        }

        .justify-between {
            justify-content: space-between
        }

        .h-16 {
            height: 4rem
        }

        .px-4 {
            padding-left: 1rem;
            padding-right: 1rem
        }

        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem
        }

        .text-xl {
            font-size: 1.25rem;
            line-height: 1.75rem
        }

        .font-semibold {
            font-weight: 600
        }

        .text-gray-900 {
            color: rgba(0, 0, 0, 0.95)
        }

        .bg-white {
            background-color: #ffffff
        }

        .shadow-sm {
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05)
        }

        .border-b {
            border-bottom-width: 1px
        }

        .border-gray-200 {
            border-color: rgba(0, 0, 0, 0.1)
        }

        .sticky {
            position: sticky
        }

        .top-0 {
            top: 0px
        }

        .z-30 {
            z-index: 30
        }

        .overflow-visible {
            overflow: visible
        }

        .p-4 {
            padding: 1rem
        }

        .sm\:p-6 {
            padding: 1.5rem
        }

        .lg\:p-8 {
            padding: 2rem
        }

        @media (min-width: 640px) {
            .sm\:p-6 {
                padding: 1.5rem
            }
        }

        @media (min-width: 1024px) {
            .lg\:p-8 {
                padding: 2rem
            }
        }

        /* Critical Sidebar Styles */
        :root {
            --sidebar-width: 288px;
            --sidebar-collapsed-width: 80px;
            --header-height: 64px
        }

        .content-shift {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.4s cubic-bezier(0.4, 0, 0.2, 1)
        }

        .content-shift.sidebar-collapsed {
            margin-left: var(--sidebar-collapsed-width)
        }

        @media (max-width: 1024px) {
            .content-shift {
                margin-left: 0
            }

            .content-shift.sidebar-collapsed {
                margin-left: 0
            }
        }

        /* Critical Sidebar Classes */
        .space-y-1>*+* {
            margin-top: 0.25rem
        }

        .space-y-2>*+* {
            margin-top: 0.5rem
        }

        /* Sidebar Layout Fixes */
        .sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(0, 0, 0, 0.2) #f6f5f4;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: #f6f5f4;
            border-radius: 3px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.15);
            border-radius: 3px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.25);
        }

        /* Admin form checkbox - custom style */
        .form-checkbox-admin {
            appearance: none;
            -webkit-appearance: none;
            width: 1.125rem;
            height: 1.125rem;
            border: 1px solid #dddddd;
            border-radius: 4px;
            background: #fff;
            cursor: pointer;
            flex-shrink: 0;
            transition: border-color 0.15s, background-color 0.15s, box-shadow 0.15s;
            vertical-align: middle;
        }
        .form-checkbox-admin:hover {
            border-color: #a39e98;
        }
        .form-checkbox-admin:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 1), 0 0 0 4px rgba(9, 127, 232, 0.35);
        }
        .form-checkbox-admin:checked {
            border-color: #0075de;
            background-color: #0075de;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' fill='none' stroke='white' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M2 6l3 3 5-6'/%3E%3C/svg%3E");
            background-size: 0.75rem 0.75rem;
            background-position: center;
            background-repeat: no-repeat;
        }
        .form-checkbox-admin:checked:hover {
            background-color: #005bab;
            border-color: #005bab;
        }

        /* Ensure proper flex behavior */
        .min-h-0 {
            min-height: 0;
        }

        .flex-shrink-0 {
            flex-shrink: 0;
        }

        .ml-4 {
            margin-left: 1rem
        }

        .py-3 {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem
        }

        .py-6 {
            padding-top: 1.5rem;
            padding-bottom: 1.5rem
        }

        .w-5 {
            width: 1.25rem
        }

        .h-5 {
            height: 1.25rem
        }

        .w-4 {
            width: 1rem
        }

        .h-4 {
            height: 1rem
        }

        .mr-3 {
            margin-right: 0.75rem
        }

        .text-gray-700 {
            color: rgba(0, 0, 0, 0.95)
        }

        .text-gray-600 {
            color: #615d59
        }

        .text-sm {
            font-size: 0.875rem;
            line-height: 1.25rem
        }

        .font-medium {
            font-weight: 500
        }

        .rounded-lg {
            border-radius: 0.2rem
        }

        .hover\:bg-gray-100:hover {
            background-color: #f3f4f6
        }

        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms
        }

        .duration-300 {
            transition-duration: 300ms
        }

        .ease-in-out {
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1)
        }

        .bg-blue-50 {
            background-color: #f2f9ff
        }

        .text-blue-700 {
            color: #0075de
        }

        .border-r-2 {
            border-right-width: 2px
        }

        .border-blue-700 {
            border-color: #0075de
        }

        .hidden {
            display: none
        }

        /* Loading Indicator */
        #page-loader {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: white;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
            visibility: visible;
            transition: opacity 0.5s ease-out, visibility 0.5s ease-out
        }

        #page-loader.hidden {
            opacity: 0;
            visibility: hidden;
            z-index: -1;
            display: none
        }

        .animate-spin {
            animation: spin 1s linear infinite
        }

        .admin-loader-ring {
            width: 3rem;
            height: 3rem;
            border-radius: 9999px;
            border: 2px solid rgba(0, 0, 0, 0.06);
            border-top-color: #0075de;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg)
            }

            to {
                transform: rotate(360deg)
            }
        }

        /* Back to Top Button Styles */
        #back-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 48px;
            height: 48px;
            background-color: #0075de;
            color: white;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0px 4px 18px rgba(0, 0, 0, 0.04), 0px 7px 15px rgba(0, 0, 0, 0.02);
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.3s ease-in-out;
            z-index: 1000;
        }

        #back-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        #back-to-top:hover {
            background-color: #005bab;
            box-shadow: 0px 7px 15px rgba(0, 0, 0, 0.02), 0px 14px 28px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
        }

        #back-to-top:focus {
            outline: none;
            box-shadow: 0 0 0 2px #ffffff, 0 0 0 4px #097fe8;
        }

        #back-to-top:active {
            transform: translateY(0);
        }

        #back-to-top i {
            font-size: 1.25rem;
        }

        @media (max-width: 768px) {
            #back-to-top {
                bottom: 1.5rem;
                right: 1.5rem;
                width: 44px;
                height: 44px;
            }
        }

        /* Mute persistent sidebar toggles when a modal is active */
        body.ui-modal-active .sidebar-toggle-btn,
        body.ui-modal-active #mobile-menu-button {
            opacity: 0.2;
            filter: grayscale(100%);
            pointer-events: none;
            transform: none !important;
            box-shadow: none !important;
        }
    </style>

    <!-- Tailwind CSS - Async Loading -->
    <script src="https://cdn.tailwindcss.com" defer></script>

    <!-- Non-Critical Styles - Deferred -->
    <link rel="preload" href="{{ asset('css/index.css') }}" as="style"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    </noscript>
    <link rel="preload" href="{{ asset('assets/admin/css/master.css') }}" as="style"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('assets/admin/css/master.css') }}">
    </noscript>

    @stack('styles')
</head>

<body class="bg-gray-50 font-sans antialiased">
    <!-- Loading Indicator -->
    <div id="page-loader" class="fixed inset-0 bg-white z-[9999] flex items-center justify-center"
        style="display: flex;">
        <div class="text-center">
            <div class="admin-loader-ring mx-auto mb-4" role="status" aria-label="Loading"></div>
            <div class="text-gray-600 font-semibold text-sm">Loading…</div>
        </div>
    </div>

    <div class="min-h-screen">
        <!-- Sidebar -->
        @include('admin.partial.sidebar')

        <!-- Mobile Sidebar Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden sidebar-overlay">
        </div>

        <!-- Main Content -->
        <div id="main-content" class="content-shift transition-all duration-300 overflow-visible invisible">
            <!-- Top Navigation Bar -->
            <header class="bg-white sticky top-0 z-30 overflow-visible border-b border-black/10 shadow-[0px_1px_3px_rgba(0,0,0,0.01),0px_4px_18px_rgba(0,0,0,0.02)]">
                <div class="px-4 sm:px-6 lg:px-8 overflow-visible">
                    <div class="flex justify-between items-center h-16">
                        <!-- Mobile Menu Button -->
                        <button type="button" id="mobile-menu-button"
                            class="lg:hidden p-2 rounded-[5px] text-[#615d59] hover:text-[rgba(0,0,0,0.95)] hover:bg-black/[0.05] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors">
                            <i class="fas fa-bars text-xl"></i>
                        </button>

                        <!-- Page Title -->
                        <div class="flex-1 lg:flex-none min-w-0">
                            <h1 class="text-lg sm:text-xl font-semibold text-[rgba(0,0,0,0.95)] tracking-tight ml-4 lg:ml-0 truncate">
                                @yield('page-title', 'Dashboard')
                            </h1>
                        </div>

                        <!-- Right Side Navigation -->
                        <div class="flex items-center space-x-2 sm:space-x-4">
                            <!-- Notifications -->
                            <!-- <button class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg relative">
                                <i class="fas fa-bell text-lg"></i>
                                <span class="absolute -top-1 -right-1 h-4 w-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                            </button> -->

                            <!-- Search -->
                            <!-- <div class="hidden md:block relative">
                                <input type="text" placeholder="Search..." class="w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div> -->

                            <!-- User Menu -->
                            <div class="relative group">
                                <button type="button" class="flex items-center space-x-2 sm:space-x-3 p-2 rounded-[8px] border border-transparent hover:bg-black/[0.05] hover:border-black/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-all">
                                    <img @if (auth()->user()->profile_image) src="{{ auth()->user()->profile_image_url }}"
                                    @else
                                    src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=31302e&color=fff" @endif
                                        alt="Profile" class="w-8 h-8 rounded-full ring-1 ring-black/10 object-cover">
                                    <span
                                        class="hidden md:block text-sm font-semibold text-[rgba(0,0,0,0.95)] max-w-[10rem] truncate">{{ auth()->user()->name ?? 'Admin' }}</span>
                                    <i class="fas fa-chevron-down text-xs text-[#a39e98]"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <div
                                    class="absolute right-0 mt-2 w-52 bg-white rounded-[12px] border border-black/10 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[9999] shadow-[0px_14px_28px_rgba(0,0,0,0.04),0px_7px_15px_rgba(0,0,0,0.02),0px_3px_7px_rgba(0,0,0,0.02)]">
                                    <div class="py-2">
                                        <a href="{{ route('admin.account.profile') }}"
                                            class="block px-4 py-2 text-sm font-medium text-[rgba(0,0,0,0.95)] hover:bg-[#f6f5f4] transition-colors">
                                            <i class="fas fa-user mr-2 text-[#615d59] w-4 inline-block text-center"></i>Profile
                                        </a>
                                        <a href="{{ route('admin.account.activity-log') }}"
                                            class="block px-4 py-2 text-sm font-medium text-[rgba(0,0,0,0.95)] hover:bg-[#f6f5f4] transition-colors">
                                            <i class="fas fa-history mr-2 text-[#615d59] w-4 inline-block text-center"></i>Activity Log
                                        </a>
                                        <div class="border-t border-black/10 my-1"></div>
                                        <form method="POST" action="{{ route('auth.logout') }}" class="logout-form">
                                            @csrf
                                            <button type="submit"
                                                class="w-full text-left px-4 py-2 text-sm font-semibold text-[#dd5b00] hover:bg-[#dd5b00]/10 transition-colors">
                                                <i class="fas fa-sign-out-alt mr-2 w-4 inline-block text-center"></i>Logout
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4 sm:p-6 lg:p-8 min-h-[calc(100vh-4rem)]">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button id="back-to-top" aria-label="Back to top" title="Back to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Scripts - Optimized Loading -->
    <script src="{{ asset('assets/admin/js/performance-light.js') }}" defer></script>
    <script src="{{ asset('assets/admin/js/master.js') }}" defer></script>
    <script src="{{ asset('assets/admin/js/sidebar.js') }}" defer></script>
    <!-- Load html2canvas library for better screenshot capture -->
    <script src="{{ asset('assets/admin/js/html2canvas.min.js') }}" defer></script>

    <!-- Custom styles for enhanced screenshot preview -->
    <style>
        /* Custom scrollbar styling for screenshot preview */

        .primary-color {
            color: #0075de;
        }

        .border-primary-color {
            border-color: #0075de;
        }

        .bg-primary-color {
            background-color: #0075de;
        }

        .text-primary {
            color: #0075de;
        }

        .secondary-color {
            color: #005bab;
        }

        .bg-secondary-color {
            background-color: #005bab;
        }

        .scrollbar-thin {
            scrollbar-width: thin;
        }

        .scrollbar-thin::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .scrollbar-thumb-gray-300::-webkit-scrollbar-thumb {
            background-color: #d1d5db;
            border-radius: 4px;
        }

        .scrollbar-thumb-gray-300::-webkit-scrollbar-thumb:hover {
            background-color: #9ca3af;
        }

        .scrollbar-track-gray-100::-webkit-scrollbar-track {
            background-color: #f3f4f6;
            border-radius: 4px;
        }

        /* Smooth scrolling for preview container */
        .screenshot-preview-container {
            scroll-behavior: smooth;
        }

        /* Enhanced backdrop blur for better visual separation */
        .backdrop-blur-sm {
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        /* Subtle animation for scroll indicator */
        @keyframes scrollHint {

            0%,
            100% {
                opacity: 0.6;
            }

            50% {
                opacity: 1;
            }
        }

        .scroll-hint {
            animation: scrollHint 2s ease-in-out infinite;
        }

        /* Force image to fill container completely with no gaps - Multiple specificity levels */
        #imagePreview #previewImg,
        #imagePreview img#previewImg,
        .screenshot-preview-container #previewImg,
        .screenshot-preview-container img#previewImg,
        #previewImg {
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            display: block !important;
            width: 100% !important;
            height: auto !important;
            max-width: none !important;
            max-height: none !important;
            min-width: 0 !important;
            min-height: 0 !important;
            object-fit: contain !important;
            object-position: top left !important;
            vertical-align: top !important;
            line-height: 0 !important;
            font-size: 0 !important;
        }

        /* Ensure scroll container has no padding - Multiple specificity levels */
        #imagePreview .screenshot-preview-container,
        .screenshot-preview-container {
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            box-sizing: border-box !important;
        }

        /* Remove any default image spacing - Multiple specificity levels */
        #imagePreview .screenshot-preview-container img,
        .screenshot-preview-container img,
        #imagePreview img {
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            outline: none !important;
            vertical-align: top !important;
            line-height: 0 !important;
            font-size: 0 !important;
            box-sizing: border-box !important;
        }

        /* Override any Tailwind or framework styles */
        .w-full.h-auto.block {
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        /* Force container to have no spacing */
        #imagePreview {
            padding: 0 !important;
            margin: 0 !important;
        }

        #imagePreview>div {
            padding: 0 !important;
            margin: 0 !important;
        }
    </style>

    <!-- Load bug report functionality -->
    <script src="{{ asset('assets/admin/js/bug-report.js') }}"></script>

    @include('admin.partials.lfm-picker-script')

    @stack('scripts')

    {{-- Performance Monitor (Debug Mode Only) --}}
    {{-- <x-performance-monitor /> --}}

    {{-- Include Onboarding System --}}
    <link rel="stylesheet" href="{{ asset('css/onboarding.css') }}">
    <x-onboarding-scripts :auto-start="true" flow="admin" />

    <!-- Page Load Handler -->
    <script>
        // Reveal UI only after full window load to avoid FOUC/border flashes
        window.addEventListener('load', function() {
            const loader = document.getElementById('page-loader');
            const sidebar = document.getElementById('admin-sidebar');
            const main = document.getElementById('main-content');

            if (sidebar) sidebar.classList.remove('invisible');
            if (main) main.classList.remove('invisible');

            if (loader) {
                loader.classList.add('hidden');
                loader.style.opacity = '0';
                loader.style.visibility = 'hidden';
                loader.style.display = 'none';
            }
        });
    </script>

    <!-- Logout confirm dialog (SweetAlert2 + DESIGN.md tokens) -->
    <style>
        .swal2-popup.admin-logout-dialog {
            width: 26rem;
            max-width: calc(100vw - 2rem);
            padding: 2rem 1.75rem 1.75rem !important;
            border-radius: 12px !important;
            border: 1px solid rgba(0, 0, 0, 0.1) !important;
            box-shadow: rgba(0, 0, 0, 0.01) 0px 1px 3px, rgba(0, 0, 0, 0.02) 0px 3px 7px, rgba(0, 0, 0, 0.02) 0px 7px 15px, rgba(0, 0, 0, 0.04) 0px 14px 28px, rgba(0, 0, 0, 0.05) 0px 23px 52px !important;
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
        }

        .swal2-popup.admin-logout-dialog .swal2-title {
            padding: 0 0 0.5rem !important;
            margin: 0 !important;
            color: rgba(0, 0, 0, 0.95) !important;
            font-size: 1.375rem !important;
            font-weight: 700 !important;
            line-height: 1.27 !important;
            letter-spacing: -0.015em !important;
        }

        .swal2-popup.admin-logout-dialog .admin-logout-html {
            margin: 0;
            padding: 0 0.25rem;
            color: #615d59;
            font-size: 0.9375rem;
            font-weight: 400;
            line-height: 1.5;
        }

        .swal2-popup.admin-logout-dialog .swal2-icon.admin-logout-icon-shell {
            margin: 0 auto 1.25rem !important;
            width: 4.25rem !important;
            height: 4.25rem !important;
            border: none !important;
            background: transparent !important;
            color: #0075de !important;
        }

        .swal2-popup.admin-logout-dialog .admin-logout-icon-circle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 4.25rem;
            height: 4.25rem;
            border-radius: 9999px;
            background: #f2f9ff;
            color: inherit;
        }

        .swal2-popup.admin-logout-dialog .swal2-actions {
            margin: 1.5rem 0 0 !important;
            gap: 0.625rem !important;
            width: 100% !important;
        }

        .swal2-popup.admin-logout-dialog .swal2-actions button {
            margin: 0 !important;
            flex: 1 1 0;
            min-width: 0;
            border-radius: 6px !important;
            font-size: 0.9375rem !important;
            font-weight: 600 !important;
            padding: 0.5rem 1rem !important;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease, transform 0.1s ease !important;
        }

        .swal2-popup.admin-logout-dialog .admin-logout-btn-cancel {
            background: rgba(0, 0, 0, 0.05) !important;
            color: rgba(0, 0, 0, 0.95) !important;
            border: 1px solid rgba(0, 0, 0, 0.1) !important;
        }

        .swal2-popup.admin-logout-dialog .admin-logout-btn-cancel:hover {
            background: rgba(0, 0, 0, 0.08) !important;
        }

        .swal2-popup.admin-logout-dialog .admin-logout-btn-confirm {
            background: #0075de !important;
            color: #ffffff !important;
            border: 1px solid transparent !important;
        }

        .swal2-popup.admin-logout-dialog .admin-logout-btn-confirm:hover {
            background: #005bab !important;
        }

        .swal2-container.admin-logout-swal-wrap.swal2-backdrop-show {
            background: rgba(49, 48, 46, 0.38) !important;
        }
    </style>
    <!-- SweetAlert2 (for nicer confirmations) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <script>
        // SweetAlert2 logout confirmation
        window.addEventListener('DOMContentLoaded', function() {
            var logoutIconSvg = '<div class="admin-logout-icon-circle" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.65" stroke="currentColor" width="28" height="28"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" /></svg></div>';

            document.querySelectorAll('form.logout-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (typeof Swal === 'undefined') {
                        if (confirm('Sign out? You will need to log in again to access the admin portal.')) {
                            form.submit();
                        }
                        return;
                    }
                    Swal.fire({
                        icon: 'info',
                        title: 'Sign out?',
                        html: '<p class="admin-logout-html">You will be signed out of the admin portal. Unsaved changes on open pages may be lost.</p>',
                        iconHtml: logoutIconSvg,
                        customClass: {
                            container: 'admin-logout-swal-wrap',
                            popup: 'admin-logout-dialog',
                            icon: 'admin-logout-icon-shell',
                            confirmButton: 'admin-logout-btn-confirm',
                            cancelButton: 'admin-logout-btn-cancel'
                        },
                        buttonsStyling: false,
                        showCancelButton: true,
                        focusCancel: true,
                        reverseButtons: true,
                        confirmButtonText: 'Sign out',
                        cancelButtonText: 'Stay signed in'
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    <!-- Back to Top Button Script -->
    <script>
        (function() {
            const backToTopButton = document.getElementById('back-to-top');

            if (!backToTopButton) return;

            // Show/hide button based on scroll position
            function toggleBackToTopButton() {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.add('show');
                } else {
                    backToTopButton.classList.remove('show');
                }
            }

            // Smooth scroll to top
            function scrollToTop() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            // Event listeners
            window.addEventListener('scroll', toggleBackToTopButton);
            backToTopButton.addEventListener('click', scrollToTop);

            // Initial check on page load
            toggleBackToTopButton();
        })();
    </script>
    <script>
        (function() {
            function syncModalUiState() {
                const hasCustomModal = !!document.querySelector('.admin-modal-overlay:not(.hidden)');
                const hasSweetAlertModal = !!document.querySelector('.swal2-container.swal2-shown');
                document.body.classList.toggle('ui-modal-active', hasCustomModal || hasSweetAlertModal);
            }

            window.addEventListener('DOMContentLoaded', function() {
                syncModalUiState();

                const observer = new MutationObserver(syncModalUiState);
                observer.observe(document.body, {
                    attributes: true,
                    subtree: true,
                    attributeFilter: ['class']
                });
            });
        })();
    </script>
</body>

</html>
