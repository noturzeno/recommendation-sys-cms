@extends('admin.layouts.app')

@section('title', 'Popup Management')
@section('page-title', 'Popup Management')

@section('content')
<style>
    /* Pagination Styles */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
        padding: 1rem;
    }

    .pagination-wrapper nav {
        background: white;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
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
        border-color: #FDA203;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        transform: scale(1.05);
    }

    .custom-checkbox input:checked+.checkbox-visual {
        background-color: #FDA203;
        border-color: #FDA203;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    }

    .custom-checkbox input:focus+.checkbox-visual {
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
    }

    .checkbox-checkmark {
        opacity: 0;
        transform: scale(0.3);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        color: white;
        font-weight: bold;
    }

    .custom-checkbox input:checked+.checkbox-visual .checkbox-checkmark {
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

    .custom-checkbox input:checked+.checkbox-visual .checkbox-checkmark {
        animation: checkmark-bounce 0.3s ease-out;
    }

    /* Enhanced hover effects for table rows */
    .popup-row:hover .checkbox-visual {
        border-color: #FDA203;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
    }

    /* Focus styles for accessibility */
    .custom-checkbox input:focus-visible+.checkbox-visual {
        outline: 2px solid #FDA203;
        outline-offset: 2px;
    }

    /* Disabled state */
    .custom-checkbox input:disabled+.checkbox-visual {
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

        .custom-checkbox input:checked+.checkbox-visual {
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

        .custom-checkbox input:checked+.checkbox-visual .checkbox-checkmark {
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
        background-color: rgba(49, 48, 46, 0.4);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 40;
    }

    /* Content preview styles */
    .content-preview {
        max-height: 100px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }

    /* Image preview styles */
    .image-preview {
        width: 60px;
        height: 40px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #e5e7eb;
    }

    /* Status badge styles */
    .status-badge {
        display: inline-flex;
        align-items: center;
        px: 2.5;
        py: 0.5;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    /* Sortable styles */
    .sortable-ghost {
        opacity: 0.4;
        background-color: #f3f4f6;
    }

    .sortable-chosen {
        background-color: #dbeafe;
    }

    .sortable-drag {
        background-color: #ffffff;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        transform: rotate(2deg);
    }

    .drag-handle {
        transition: color 0.2s ease-in-out;
    }

    .drag-handle:hover {
        color: #6b7280 !important;
    }

    /* Disable text selection during drag */
    .sortable-drag * {
        user-select: none;
    }

    .promote-admin-page {
        color: rgba(0, 0, 0, 0.95);
    }

    .promote-soft-shadow {
        box-shadow: rgba(0, 0, 0, 0.04) 0px 4px 18px,
            rgba(0, 0, 0, 0.027) 0px 2.025px 7.84688px,
            rgba(0, 0, 0, 0.02) 0px 0.8px 2.925px,
            rgba(0, 0, 0, 0.01) 0px 0.175px 1.04062px;
    }

    /* Restore modal radius inside #main-content (master.css flattens rounded-xl/lg/[12px]) */
    #main-content .popup-modal-card {
        border-radius: 12px !important;
    }

    /* Add/Edit popup modal — DESIGN.md deep elevation + breathing room */
    .popup-modal-card {
        box-shadow:
            rgba(0, 0, 0, 0.01) 0px 1px 3px,
            rgba(0, 0, 0, 0.02) 0px 3px 7px,
            rgba(0, 0, 0, 0.02) 0px 7px 15px,
            rgba(0, 0, 0, 0.04) 0px 14px 28px,
            rgba(0, 0, 0, 0.05) 0px 23px 52px;
    }

    .popup-form-section-title {
        font-size: 0.94rem;
        font-weight: 600;
        line-height: 1.33;
        letter-spacing: normal;
        color: rgba(0, 0, 0, 0.95);
    }

    .popup-form-section-desc {
        font-size: 0.875rem;
        font-weight: 500;
        line-height: 1.43;
        color: #615d59;
        margin-top: 0.25rem;
        max-width: 42rem;
    }

    .popup-form-input {
        width: 100%;
        padding: 0.375rem 0.5rem;
        font-size: 1rem;
        line-height: 1.5;
        color: rgba(0, 0, 0, 0.9);
        background: #ffffff;
        border: 1px solid #dddddd;
        border-radius: 4px;
    }

    .popup-form-input::placeholder {
        color: #a39e98;
    }

    .popup-form-input:focus {
        outline: none;
        border-color: #097fe8;
        box-shadow: 0 0 0 2px rgba(9, 127, 232, 0.25);
    }

    .popup-form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        line-height: 1.43;
        color: rgba(0, 0, 0, 0.95);
        margin-bottom: 0.5rem;
    }

    .popup-editor-shell {
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        background: #fafafa;
        padding: 0.75rem;
    }

    .popup-editor-shell .tox-tinymce {
        border-radius: 4px !important;
    }

    /* Translations tabs — DESIGN.md (underline tabs, Notion blue active) */
    .popup-translations-card {
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        background: #ffffff;
        overflow: hidden;
    }

    .popup-translation-tablist {
        display: flex;
        flex-wrap: wrap;
        gap: 0.25rem;
        padding: 0 0.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        background: #fafafa;
    }

    .popup-translation-tab {
        appearance: none;
        border: none;
        background: transparent;
        cursor: pointer;
        padding: 0.75rem 1rem 0.625rem;
        margin-bottom: -1px;
        font-size: 0.875rem;
        font-weight: 600;
        line-height: 1.25rem;
        color: #615d59;
        border-bottom: 2px solid transparent;
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .popup-translation-tab:hover {
        color: rgba(0, 0, 0, 0.95);
    }

    .popup-translation-tab:focus {
        outline: none;
    }

    .popup-translation-tab:focus-visible {
        box-shadow: 0 0 0 2px rgba(9, 127, 232, 0.35);
        border-radius: 4px;
    }

    .popup-translation-tab.is-active {
        color: #0075de;
        border-bottom-color: #0075de;
        background: #ffffff;
    }

    .popup-translation-panels {
        padding: 1.25rem 1.25rem 1.5rem;
        background: #ffffff;
    }
</style>

<div class="p-6 promote-admin-page">
<div id="popup-content-root" class="max-w-7xl mx-auto space-y-6">
    <!-- Header Section -->
    <div class="bg-white rounded-xl border border-black/10 promote-soft-shadow">
        <div class="px-6 py-5 border-b border-black/10">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">Popups</h2>
                    <p class="mt-1 text-sm text-[#615d59]">Manage promotional popups and announcements</p>
                </div>
                <div class="mt-4 sm:mt-0 flex items-center space-x-3">
                    <!-- Bulk Delete Button (hidden by default) -->
                    <button id="bulk-delete-btn"
                        class="hidden inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors duration-200"
                        style="display: none;">
                        <i class="fas fa-trash mr-2"></i>
                        <span id="bulk-delete-text">Delete Selected</span>
                    </button>

                    <button id="add-popup-btn"
                        class="inline-flex items-center px-4 py-2.5 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab] focus:outline-none focus:ring-2 focus:ring-[#097fe8] focus:ring-offset-2 transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Add Popup
                    </button>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa]">
            <div class="flex flex-col sm:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" id="search-input" placeholder="Search popups..."
                            class="w-full pl-10 pr-4 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="sm:w-48">
                    <select id="status-filter"
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <!-- Date Range Filter -->
                <div class="sm:w-48">
                    <select id="date-range-filter"
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                        <option value="">All Time</option>
                        <option value="active">Currently Active</option>
                        <option value="upcoming">Upcoming</option>
                        <option value="expired">Expired</option>
                        <option value="today">Today</option>
                        <option value="this_week">This Week</option>
                        <option value="this_month">This Month</option>
                    </select>
                </div>

                <!-- Clear Filters -->
                <button id="clear-filters"
                    class="px-4 py-2 text-[#615d59] border border-black/10 rounded-md bg-white hover:bg-[#f6f5f4] focus:outline-none focus:ring-2 focus:ring-[#097fe8] focus:ring-offset-2">
                    <i class="fas fa-times mr-2"></i>
                    Clear
                </button>
            </div>
        </div>
    </div>

    <!-- Popups Table -->
    <div class="bg-white rounded-xl border border-black/10 promote-soft-shadow">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <label class="custom-checkbox">
                                    <input type="checkbox" id="select-all" aria-label="Select all popups">
                                    <div class="checkbox-visual">
                                        <div class="checkbox-checkmark">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"
                                                aria-hidden="true">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <span class="ml-2 text-sm font-medium text-gray-700"></span>
                                </label>
                            </div>
                        </th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <i class="fas fa-grip-vertical text-gray-400"></i>
                        </th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Popup</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Image</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date Range</th>
                        <th class="px-1 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-1 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Created</th>
                        <th class="px-10 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody id="popups-table-body" class="bg-white divide-y divide-gray-200">
                    <!-- Popups will be loaded here via AJAX -->
                </tbody>
            </table>
        </div>

        <!-- Loading State -->
        <div id="loading-state" class="hidden text-center py-8">
            <div class="inline-flex items-center">
                <i class="fas fa-spinner fa-spin mr-2 text-primary"></i>
                <span class="text-gray-600">Loading popups...</span>
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="hidden text-center py-12">
            <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-window-restore text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No popups found</h3>
            <p class="text-gray-600 mb-4">Get started by creating your first popup.</p>
            <button id="add-first-popup"
                class="inline-flex items-center px-4 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab] focus:outline-none focus:ring-2 focus:ring-[#097fe8] focus:ring-offset-2">
                <i class="fas fa-plus mr-2"></i>
                Add Popup
            </button>
        </div>
    </div>

    <!-- Pagination -->
    <div id="pagination-container" class="hidden">
        <!-- Pagination will be loaded here -->
    </div>
</div>
</div>

<!-- Add/Edit Popup Modal -->
<div id="popup-modal" class="admin-modal-overlay z-50 hidden">
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6 md:p-8">
        <div class="admin-system-card popup-modal-card max-w-[min(1200px,calc(100vw-2rem))] w-full max-h-[min(90vh,calc(100vh-2rem))] overflow-y-auto rounded-[12px]">
            <div class="px-6 sm:px-8 py-5 border-b border-black/10 bg-[#fafafa]">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0 pr-2">
                        <h3 id="modal-title" class="text-[1.375rem] font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px] leading-snug">Add Popup</h3>
                        <p class="mt-1.5 text-sm font-medium text-[#615d59] max-w-xl">Bilingual copy, optional image, and schedule when the popup appears.</p>
                    </div>
                    <button type="button" id="close-modal" class="shrink-0 text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" aria-label="Close">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form id="popup-form" class="px-6 sm:px-8 py-8 space-y-10" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="popup-id" name="id">

                <!-- Translations (tabbed) -->
                <section class="space-y-5" aria-label="Popup translations">
                    <header>
                        <h4 class="popup-form-section-title">Translations</h4>
                        <p class="popup-form-section-desc">Title and body for each language. English is required; Traditional Chinese is optional.</p>
                    </header>
                    <div class="popup-translations-card">
                        <div class="popup-translation-tablist" role="tablist" aria-label="Translation language">
                            <button type="button" role="tab" id="popup-translation-tab-en" class="popup-translation-tab is-active"
                                aria-selected="true" aria-controls="popup-translation-panel-en" tabindex="0">
                                English<span class="text-red-500 font-semibold ml-0.5" aria-hidden="true">*</span>
                            </button>
                            <button type="button" role="tab" id="popup-translation-tab-tc" class="popup-translation-tab"
                                aria-selected="false" aria-controls="popup-translation-panel-tc" tabindex="-1">
                                繁體中文
                            </button>
                        </div>
                        <div class="popup-translation-panels">
                            <div id="popup-translation-panel-en" role="tabpanel" aria-labelledby="popup-translation-tab-en" class="space-y-6" aria-hidden="false">
                                <div class="popup-field-group">
                                    <label for="title_en" class="popup-form-label">
                                        Title <span class="text-red-500 font-semibold">*</span>
                                    </label>
                                    <input type="text" id="title_en" name="title_en"
                                        class="popup-form-input mt-1"
                                        placeholder="Enter popup title in English" required>
                                    <div class="error-message text-red-500 text-sm mt-2 hidden"></div>
                                </div>
                                <div class="popup-field-group">
                                    <label for="content_en" class="popup-form-label">
                                        Content <span class="text-red-500 font-semibold">*</span>
                                    </label>
                                    <div class="popup-editor-shell mt-2">
                                        <textarea id="content_en" name="content_en" rows="5"
                                            data-placeholder="Enter popup content in English"
                                            class="w-full px-3 py-2 border border-[#dddddd] rounded-[4px] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]"
                                            placeholder="Enter popup content in English" required></textarea>
                                    </div>
                                    <div class="error-message text-red-500 text-sm mt-2 hidden"></div>
                                </div>
                            </div>
                            <div id="popup-translation-panel-tc" role="tabpanel" aria-labelledby="popup-translation-tab-tc" class="space-y-6 hidden" aria-hidden="true">
                                <div class="popup-field-group">
                                    <label for="title_tc" class="popup-form-label">
                                        標題
                                    </label>
                                    <input type="text" id="title_tc" name="title_tc"
                                        class="popup-form-input mt-1"
                                        placeholder="輸入繁體中文標題">
                                    <div class="error-message text-red-500 text-sm mt-2 hidden"></div>
                                </div>
                                <div class="popup-field-group">
                                    <label for="content_tc" class="popup-form-label">
                                        內容
                                    </label>
                                    <div class="popup-editor-shell mt-2">
                                        <textarea id="content_tc" name="content_tc" rows="5"
                                            data-placeholder="Enter popup content in Traditional Chinese"
                                            class="w-full px-3 py-2 border border-[#dddddd] rounded-[4px] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]"
                                            placeholder="輸入繁體中文內容"></textarea>
                                    </div>
                                    <div class="error-message text-red-500 text-sm mt-2 hidden"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="border-t border-black/10" role="presentation"></div>

                <!-- Image & link -->
                <section class="space-y-5">
                    <header>
                        <h4 class="popup-form-section-title">Media &amp; link</h4>
                        <p class="popup-form-section-desc">Optional hero image and a URL when visitors click through.</p>
                    </header>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 items-start">
                        <div class="popup-field-group">
                            <label for="image" class="popup-form-label">
                                Image
                            </label>
                            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif"
                                class="popup-form-input file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-[#f6f5f4] file:text-[rgba(0,0,0,0.95)] hover:file:bg-[#eae8e6]">
                            <input type="hidden" name="picked_image_url" id="picked_image_url" value="">
                            <p class="text-sm font-medium text-[#615d59] mt-3">
                                <button type="button" id="popup_image_lfm" class="text-[#0075de] font-semibold hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 rounded">Choose from file manager</button>
                            </p>
                            <div class="error-message text-red-500 text-sm mt-2 hidden"></div>
                            <div id="image-preview-container" class="mt-4 hidden">
                                <img id="image-preview" src="" alt="Image preview" class="max-w-full h-auto max-h-48 rounded-[8px] border border-black/10">
                                <button type="button" id="remove-image" class="mt-3 text-sm font-semibold text-red-600 hover:text-red-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] rounded">
                                    <i class="fas fa-times mr-1"></i>Remove Image
                                </button>
                            </div>
                            <div id="current-image-container" class="mt-4 hidden">
                                <p class="text-sm font-medium text-[#615d59] mb-2">Current image</p>
                                <img id="current-image" src="" alt="Current image" class="max-w-full h-auto max-h-48 rounded-[8px] border border-black/10">
                                <input type="hidden" id="current-image-url" name="current_image_url">
                            </div>
                        </div>

                        <div class="popup-field-group">
                            <label for="external_link" class="popup-form-label">
                                External link
                            </label>
                            <input type="url" id="external_link" name="external_link"
                                class="popup-form-input"
                                placeholder="https://example.com">
                            <p class="mt-2 text-sm font-medium text-[#a39e98]">Opens when users interact with the popup, if your template supports it.</p>
                            <div class="error-message text-red-500 text-sm mt-2 hidden"></div>
                        </div>
                    </div>
                </section>

                <div class="border-t border-black/10" role="presentation"></div>

                <!-- Schedule -->
                <section class="space-y-5">
                    <header>
                        <h4 class="popup-form-section-title">Schedule</h4>
                        <p class="popup-form-section-desc">The popup is eligible to show between these dates (site timezone).</p>
                    </header>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">
                        <div class="popup-field-group">
                            <label for="start_date" class="popup-form-label">
                                Start date <span class="text-red-500 font-semibold">*</span>
                            </label>
                            <input type="datetime-local" id="start_date" name="start_date"
                                class="popup-form-input"
                                required>
                            <div class="error-message text-red-500 text-sm mt-2 hidden"></div>
                        </div>

                        <div class="popup-field-group">
                            <label for="end_date" class="popup-form-label">
                                End date <span class="text-red-500 font-semibold">*</span>
                            </label>
                            <input type="datetime-local" id="end_date" name="end_date"
                                class="popup-form-input"
                                required>
                            <div class="error-message text-red-500 text-sm mt-2 hidden"></div>
                        </div>
                    </div>
                </section>

                <div class="border-t border-black/10" role="presentation"></div>

                <!-- Status -->
                <section class="rounded-[8px] border border-black/10 bg-[#f6f5f4] px-5 py-5">
                    <h4 class="popup-form-section-title">Visibility</h4>
                    <p class="popup-form-section-desc mb-4">Inactive popups stay in the list but are not shown to visitors.</p>
                    <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                            class="h-4 w-4 rounded border-[#dddddd] text-[#0075de] focus:ring-2 focus:ring-[#097fe8]">
                        <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Active</span>
                    </label>
                </section>
            </form>

            <div class="px-6 sm:px-8 py-4 border-t border-black/10 bg-[#fafafa] flex justify-end gap-3">
                <button type="button" id="cancel-btn"
                    class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    Cancel
                </button>
                <button type="button" id="save-btn"
                    class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    <span id="save-btn-text">Save Popup</span>
                    <i id="save-btn-spinner" class="fas fa-spinner fa-spin ml-2 hidden" style="display: none"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="admin-modal-overlay z-50 hidden">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="admin-system-card max-w-md w-full overflow-hidden">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa]">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-[#fff8f0] border border-[#dd5b00]/25 flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-[#dd5b00] text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Delete Popup</h3>
                </div>
            </div>

            <div class="px-6 py-4 bg-white">
                <p class="text-sm font-medium text-[#615d59]">
                    Are you sure you want to delete this popup? This action cannot be undone.
                </p>
                <div id="delete-popup-info" class="mt-3 p-3 bg-[#fafafa] border border-black/10 rounded-[8px]">
                    <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">
                        Popup to delete:
                    </p>
                    <div id="delete-popup-title" class="mt-1 text-sm font-medium text-[#615d59]"></div>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-black/10 bg-[#fafafa] flex justify-end gap-3">
                <button type="button" id="cancel-delete"
                    class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    Cancel
                </button>
                <button type="button" id="confirm-delete"
                    class="px-4 py-2.5 text-sm font-semibold text-white bg-red-600 border border-transparent rounded-[8px] hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    <span id="delete-btn-text">Delete</span>
                    <i id="delete-btn-spinner" class="fas fa-spinner fa-spin ml-2 hidden" style="display:none"></i>
                </button>
            </div>
        </div>
    </div>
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
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Delete Selected Popups</h3>
                </div>
            </div>

            <div class="px-6 py-4 bg-white">
                <p class="text-sm font-medium text-[#615d59]">
                    Are you sure you want to delete <span id="bulk-delete-count"
                        class="font-semibold text-red-600">0</span> selected popups? This action cannot be undone.
                </p>
                <div id="bulk-delete-popups-info" class="mt-3 p-3 bg-[#fafafa] border border-black/10 rounded-[8px]">
                    <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">
                        Popups to delete:
                    </p>
                    <ul id="bulk-delete-popup-titles" class="mt-2 text-sm font-medium text-[#615d59] list-disc list-inside"></ul>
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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SortableJS CDN -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let popupTcEditorInitPromise = null;

        function getPopupTinyMceConfig() {
            return {
                menubar: 'file edit view insert format tools table help',
                height: 300,
                toolbar_mode: 'sliding',
                plugins: 'advlist autolink lists link image charmap preview searchreplace visualblocks code fullscreen insertdatetime table wordcount help',
                toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image table | removeformat code fullscreen help',
                branding: false,
                file_picker_types: 'image media file',
                file_picker_callback: typeof window.getTinyMceLfmFilePickerCallback === 'function' ? window.getTinyMceLfmFilePickerCallback() : undefined
            };
        }

        function ensurePopupTcEditor() {
            if (tinymce.get('content_tc')) {
                return Promise.resolve(tinymce.get('content_tc'));
            }
            if (popupTcEditorInitPromise) {
                return popupTcEditorInitPromise;
            }
            popupTcEditorInitPromise = tinymce.init({
                ...getPopupTinyMceConfig(),
                selector: '#content_tc',
            }).then(function(editors) {
                return (editors && editors[0]) ? editors[0] : tinymce.get('content_tc');
            });
            return popupTcEditorInitPromise;
        }

        function resizePopupEditor(editorId) {
            requestAnimationFrame(function() {
                var ed = tinymce.get(editorId);
                if (ed && typeof ed.dispatch === 'function') {
                    ed.dispatch('ResizeEditor');
                }
            });
        }

        function selectPopupTranslationTab(lang) {
            var enPanel = document.getElementById('popup-translation-panel-en');
            var tcPanel = document.getElementById('popup-translation-panel-tc');
            var enTab = document.getElementById('popup-translation-tab-en');
            var tcTab = document.getElementById('popup-translation-tab-tc');
            if (!enPanel || !tcPanel || !enTab || !tcTab) return;

            var showEn = lang === 'en';

            if (showEn) {
                enPanel.classList.remove('hidden');
                tcPanel.classList.add('hidden');
                enPanel.setAttribute('aria-hidden', 'false');
                tcPanel.setAttribute('aria-hidden', 'true');
                enTab.classList.add('is-active');
                tcTab.classList.remove('is-active');
                enTab.setAttribute('aria-selected', 'true');
                tcTab.setAttribute('aria-selected', 'false');
                enTab.setAttribute('tabindex', '0');
                tcTab.setAttribute('tabindex', '-1');
                resizePopupEditor('content_en');
            } else {
                enPanel.classList.add('hidden');
                tcPanel.classList.remove('hidden');
                enPanel.setAttribute('aria-hidden', 'true');
                tcPanel.setAttribute('aria-hidden', 'false');
                enTab.classList.remove('is-active');
                tcTab.classList.add('is-active');
                enTab.setAttribute('aria-selected', 'false');
                tcTab.setAttribute('aria-selected', 'true');
                enTab.setAttribute('tabindex', '-1');
                tcTab.setAttribute('tabindex', '0');
                requestAnimationFrame(function() {
                    ensurePopupTcEditor().then(function() {
                        resizePopupEditor('content_tc');
                    });
                });
            }
        }

        tinymce.init({
            ...getPopupTinyMceConfig(),
            selector: '#content_en',
        });

        // Global variables
        let popups = [];
        let currentPage = 1;
        let currentFilters = {};
        let selectedPopups = [];
        let deletePopupId = null;
        let scrollPosition = 0;

        // Ensure bulk delete button is hidden on page load
        const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
        bulkDeleteBtn.classList.add('hidden');
        bulkDeleteBtn.style.display = 'none';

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
            selectedPopups = [];
            
            // Force hide the bulk delete button
            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            bulkDeleteBtn.classList.add('hidden');
            bulkDeleteBtn.style.display = 'none';
            
            // Ensure spinner is hidden on page load
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            updateBulkDeleteButton();
            
            loadPopups();
            setupEventListeners();
        }

        function setupEventListeners() {
            // Add popup button
            document.getElementById('add-popup-btn').addEventListener('click', openAddModal);
            document.getElementById('add-first-popup').addEventListener('click', openAddModal);

            // Modal controls
            document.getElementById('close-modal').addEventListener('click', closeModal);
            document.getElementById('cancel-btn').addEventListener('click', closeModal);
            document.getElementById('save-btn').addEventListener('click', savePopup);

            const tabEn = document.getElementById('popup-translation-tab-en');
            const tabTc = document.getElementById('popup-translation-tab-tc');
            if (tabEn) tabEn.addEventListener('click', function() { selectPopupTranslationTab('en'); });
            if (tabTc) tabTc.addEventListener('click', function() { selectPopupTranslationTab('tc'); });

            const tablist = document.querySelector('#popup-modal .popup-translation-tablist');
            if (tablist) {
                tablist.addEventListener('keydown', function(e) {
                    if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
                    e.preventDefault();
                    if (e.key === 'ArrowRight') selectPopupTranslationTab('tc');
                    else selectPopupTranslationTab('en');
                });
            }

            // Image upload preview
            document.getElementById('image').addEventListener('change', handleImagePreview);
            document.getElementById('remove-image').addEventListener('click', removeImagePreview);
            const popupLfmBtn = document.getElementById('popup_image_lfm');
            if (popupLfmBtn && typeof window.openAdminLfmImagePicker === 'function') {
                popupLfmBtn.addEventListener('click', function () {
                    window.openAdminLfmImagePicker(function (url) {
                        const picked = document.getElementById('picked_image_url');
                        const fileIn = document.getElementById('image');
                        const previewContainer = document.getElementById('image-preview-container');
                        const preview = document.getElementById('image-preview');
                        const currentImageContainer = document.getElementById('current-image-container');
                        if (picked) picked.value = url;
                        if (fileIn) fileIn.value = '';
                        if (currentImageContainer) currentImageContainer.classList.add('hidden');
                        if (preview && previewContainer) {
                            preview.src = url;
                            previewContainer.classList.remove('hidden');
                        }
                    });
                });
            }

            // Delete modal controls
            document.getElementById('cancel-delete').addEventListener('click', closeDeleteModal);
            document.getElementById('confirm-delete').addEventListener('click', confirmDelete);

            // Bulk delete modal controls
            document.getElementById('bulk-delete-btn').addEventListener('click', openBulkDeleteModal);
            document.getElementById('cancel-bulk-delete').addEventListener('click', closeBulkDeleteModal);
            document.getElementById('confirm-bulk-delete').addEventListener('click', confirmBulkDelete);

            // Filters
            document.getElementById('search-input').addEventListener('input', debounce(applyFilters, 300));
            document.getElementById('status-filter').addEventListener('change', applyFilters);
            document.getElementById('date-range-filter').addEventListener('change', applyFilters);
            document.getElementById('clear-filters').addEventListener('click', clearFilters);

            // Select all checkbox
            document.getElementById('select-all').addEventListener('change', toggleSelectAll);

            // Close modals on outside click
            document.getElementById('popup-modal').addEventListener('click', function(e) {
                if (e.target === this) closeModal();
            });
            document.getElementById('delete-modal').addEventListener('click', function(e) {
                if (e.target === this) closeDeleteModal();
            });
        }

        // Handle image preview
        function handleImagePreview(event) {
            const file = event.target.files[0];
            const previewContainer = document.getElementById('image-preview-container');
            const preview = document.getElementById('image-preview');
            const currentImageContainer = document.getElementById('current-image-container');
            
            if (file) {
                const picked = document.getElementById('picked_image_url');
                if (picked) picked.value = '';
                // Hide current image if showing
                currentImageContainer.classList.add('hidden');
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('hidden');
            }
        }

        // Remove image preview
        function removeImagePreview() {
            document.getElementById('image').value = '';
            const picked = document.getElementById('picked_image_url');
            if (picked) picked.value = '';
            document.getElementById('image-preview-container').classList.add('hidden');
        }

        // Load popups via AJAX
        async function loadPopups() {
            try {
                showLoading();
                const response = await fetch(`/admin/promote/popups?${new URLSearchParams(currentFilters)}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                
                if (!response.ok) {
                    throw new Error('Failed to load popups');
                }
                
                const data = await response.json();
                popups = data.popups.data || [];
                renderPopups(popups);
                renderPagination(data.popups);
                hideLoading();
            } catch (error) {
                console.error('Error loading popups:', error);
                showError('Failed to load popups');
                hideLoading();
            }
        }

        // Utility function to truncate text to specified number of words
        function truncateText(text, wordLimit) {
            if (!text) return '';
            const words = text.trim().split(/\s+/);
            if (words.length <= wordLimit) {
                return text;
            }
            return words.slice(0, wordLimit).join(' ') + '...';
        }

        // Show popup limit message
        function showPopupLimitMessage() {
            let limitMessage = document.getElementById('popup-limit-message');
            if (!limitMessage) {
                limitMessage = document.createElement('div');
                limitMessage.id = 'popup-limit-message';
                limitMessage.className = 'bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4';
                limitMessage.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>
                        <div>
                            <h4 class="text-sm font-medium text-yellow-800">Popup Limit Reached</h4>
                            <p class="text-sm text-yellow-700 mt-1">You have reached the maximum limit of 5 popups. Please delete an existing popup before creating a new one.</p>
                        </div>
                    </div>
                `;
                // Insert after the header section
                const headerSection = document.querySelector('#popup-content-root > .bg-white.rounded-xl.border');
                if (headerSection) {
                    headerSection.parentNode.insertBefore(limitMessage, headerSection.nextSibling);
                } else {
                    // Fallback: insert at the beginning of the main content area
                    const mainContent = document.getElementById('popup-content-root');
                    if (mainContent) {
                        mainContent.insertBefore(limitMessage, mainContent.firstChild);
                    }
                }
            }
            limitMessage.classList.remove('hidden');
        }

        // Hide popup limit message
        function hidePopupLimitMessage() {
            const limitMessage = document.getElementById('popup-limit-message');
            if (limitMessage) {
                limitMessage.classList.add('hidden');
            }
        }

        // Initialize sortable functionality
        function initializeSortable() {
            const tbody = document.getElementById('popups-table-body');
            if (!tbody || tbody.children.length === 0) return;

            // Destroy existing sortable instance if it exists
            if (window.popupSortable) {
                window.popupSortable.destroy();
            }

            window.popupSortable = new Sortable(tbody, {
                handle: '.drag-handle',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                onEnd: function(evt) {
                    updatePopupOrder();
                }
            });
        }

        // Update popup order after drag and drop
        async function updatePopupOrder() {
            const tbody = document.getElementById('popups-table-body');
            const rows = Array.from(tbody.querySelectorAll('tr[data-popup-id]'));
            
            const popupOrders = {};
            rows.forEach((row, index) => {
                const popupId = row.getAttribute('data-popup-id');
                popupOrders[popupId] = index + 1;
            });

            try {
                const response = await fetch('/admin/promote/popups/update-order', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        popup_orders: popupOrders
                    })
                });

                const data = await response.json();
                
                if (response.ok) {
                    // Update the data-sort-order attributes
                    rows.forEach((row, index) => {
                        row.setAttribute('data-sort-order', index + 1);
                    });
                    
                    // Show success message briefly
                    showSuccess('Popup order updated successfully');
                } else {
                    showError(data.message || 'Failed to update popup order');
                    // Reload popups to restore original order
                    loadPopups();
                }
            } catch (error) {
                console.error('Error updating popup order:', error);
                showError('An error occurred while updating popup order');
                // Reload popups to restore original order
                loadPopups();
            }
        }

        function renderPopups(popups) {
            const tbody = document.getElementById('popups-table-body');
            const emptyState = document.getElementById('empty-state');
            const addPopupBtn = document.getElementById('add-popup-btn');
            const addFirstPopupBtn = document.getElementById('add-first-popup');
            
            if (popups.length === 0) {
                tbody.innerHTML = '';
                emptyState.classList.remove('hidden');
                // Reset selection state when no popups
                selectedPopups = [];
                updateBulkDeleteButton();
                // Show add button when no popups
                addPopupBtn.classList.remove('hidden');
                addFirstPopupBtn.classList.remove('hidden');
                return;
            }
            
            emptyState.classList.add('hidden');
            
            // Hide add button if we have 5 or more popups
            if (popups.length >= 5) {
                addPopupBtn.classList.add('hidden');
                addFirstPopupBtn.classList.add('hidden');
                showPopupLimitMessage();
            } else {
                addPopupBtn.classList.remove('hidden');
                addFirstPopupBtn.classList.remove('hidden');
                hidePopupLimitMessage();
            }
            
            tbody.innerHTML = popups.map(popup => `
                <tr class="hover:bg-gray-50 popup-row" data-popup-id="${popup.id}" data-sort-order="${popup.sort_order}">
                    <td class="px-3 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <label class="custom-checkbox">
                                <input type="checkbox" class="popup-checkbox" value="${popup.id}" onchange="updateSelectedPopups()" aria-label="Select ${popup.title_en}">
                                <div class="checkbox-visual">
                                    <div class="checkbox-checkmark">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </td>
                    <td class="px-3 py-4 whitespace-nowrap">
                        <div class="drag-handle cursor-move text-gray-400 hover:text-gray-600" title="Drag to reorder">
                            <i class="fas fa-grip-vertical"></i>
                        </div>
                    </td>
                    <td class="px-3 py-4 whitespace-nowrap">
                        <div>
                            <div class="text-sm font-medium text-gray-900">${popup.title_en}</div>
                            ${popup.title_tc ? `<div class="text-sm text-gray-500">${popup.title_tc}</div>` : ''}
                            <div class="content-preview text-xs text-gray-400 mt-1">${truncateText(popup.content_en, 5)}</div>
                        </div>
                    </td>
                    <td class="px-3 py-4 whitespace-nowrap">
                        ${popup.image_url ? 
                            `<img src="${popup.image_url.startsWith('http') ? popup.image_url : `/storage/${popup.image_url}`}" alt="Popup image" class="image-preview" onerror="this.style.display='none'">` : 
                            '<span class="text-gray-400 text-sm">No image</span>'
                        }
                    </td>
                    <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                        <div>
                            <div class="text-xs text-gray-500">Start: ${new Date(popup.start_date).toLocaleDateString()}</div>
                            <div class="text-xs text-gray-500">End: ${new Date(popup.end_date).toLocaleDateString()}</div>
                        </div>
                    </td>
                    <td class="px-1 py-4 whitespace-nowrap">
                        <span class="status-badge ${getStatusBadgeClass(popup)}">
                            ${getStatusText(popup)}
                        </span>
                    </td>
                    <td class="px-1 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${new Date(popup.created_at).toLocaleDateString()}
                    </td>
                    <td class="px-1 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-center space-x-3">
                            <button onclick="editPopup(${popup.id})" 
                                    class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200" 
                                    title="Edit Popup">
                                <i class="fas fa-edit mr-1"></i>
                                Edit
                            </button>
                            <button onclick="togglePopupStatus(${popup.id})" style="min-width: 116px;"
                                    class="inline-flex items-center px-3 py-2 ${popup.is_active ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700'} text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-colors duration-200" 
                                    title="${popup.is_active ? 'Deactivate' : 'Activate'} Popup">
                                <i class="fas fa-toggle-${popup.is_active ? 'on' : 'off'} mr-1"></i>
                                ${popup.is_active ? 'Deactivate' : 'Activate'}
                            </button>
                            <button onclick="deletePopup(${popup.id})" 
                                    class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors duration-200" 
                                    title="Delete Popup">
                                <i class="fas fa-trash mr-1"></i>
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
            
            // Reset selection state after rendering
            selectedPopups = [];
            updateBulkDeleteButton();
            
            // Initialize sortable functionality
            initializeSortable();
        }

        function getStatusText(popup) {
            if (!popup.is_active) return 'Inactive';
            
            const now = new Date();
            const startDate = new Date(popup.start_date);
            const endDate = new Date(popup.end_date);
            
            if (startDate > now) return 'Upcoming';
            if (endDate < now) return 'Expired';
            return 'Active';
        }

        function getStatusBadgeClass(popup) {
            if (!popup.is_active) return 'bg-gray-100 text-gray-800';
            
            const now = new Date();
            const startDate = new Date(popup.start_date);
            const endDate = new Date(popup.end_date);
            
            if (startDate > now) return 'bg-blue-100 text-blue-800';
            if (endDate < now) return 'bg-red-100 text-red-800';
            return 'bg-green-100 text-green-800';
        }

        function renderPagination(pagination) {
            const container = document.getElementById('pagination-container');
            if (!pagination || !pagination.links) {
                container.classList.add('hidden');
                return;
            }
            
            const currentPage = pagination.current_page;
            const lastPage = pagination.last_page;
            const totalPages = lastPage;
            
            if (totalPages <= 1) {
                container.classList.add('hidden');
                return;
            }
            
            container.classList.remove('hidden');
            
            let html = '<nav class="flex items-center justify-center space-x-1">';
            
            // Previous button
            if (currentPage > 1) {
                html += `<button onclick="changePage(${currentPage - 1})" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 transition-colors">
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
                html += `<button onclick="changePage(1)" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 transition-colors">1</button>`;
                if (startPage > 2) {
                    html += `<span class="px-3 py-2 text-sm font-medium text-gray-500">...</span>`;
                }
            }
            
            // Page numbers in range
            for (let i = startPage; i <= endPage; i++) {
                if (i === currentPage) {
                    html += `<span class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-md">${i}</span>`;
                } else {
                    html += `<button onclick="changePage(${i})" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 transition-colors">${i}</button>`;
                }
            }
            
            // Last page
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    html += `<span class="px-3 py-2 text-sm font-medium text-gray-500">...</span>`;
                }
                html += `<button onclick="changePage(${totalPages})" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 transition-colors">${totalPages}</button>`;
            }
            
            // Next button
            if (currentPage < totalPages) {
                html += `<button onclick="changePage(${currentPage + 1})" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 transition-colors">
                    Next<i class="fas fa-chevron-right ml-1"></i>
                </button>`;
            }
            
            // Page info
            html += `<div class="ml-4 text-sm text-gray-500">
                Page ${currentPage} of ${totalPages} (${pagination.total || 0} total popups)
            </div>`;
            
            html += '</nav>';
            container.innerHTML = html;
        }

        // Modal functions
        function openAddModal() {
            selectPopupTranslationTab('en');
            document.getElementById('modal-title').textContent = 'Add Popup';
            document.getElementById('save-btn-text').textContent = 'Save Popup';
            document.getElementById('popup-form').reset();
            document.getElementById('popup-id').value = '';
            setEditorContent('content_en', '');
            setEditorContent('content_tc', '');
            clearFormErrors();
            
            // Reset image preview
            document.getElementById('image-preview-container').classList.add('hidden');
            document.getElementById('current-image-container').classList.add('hidden');
            document.getElementById('image').value = '';
            const pickedAdd = document.getElementById('picked_image_url');
            if (pickedAdd) pickedAdd.value = '';
            
            // Reset spinner state
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            lockBodyScroll();
            document.getElementById('popup-modal').classList.remove('hidden');
        }

        function openEditModal(popup) {
            selectPopupTranslationTab('en');
            document.getElementById('modal-title').textContent = 'Edit Popup';
            document.getElementById('save-btn-text').textContent = 'Update Popup';

            // Populate form with popup data
            document.getElementById('popup-id').value = popup.id;
            document.getElementById('title_en').value = popup.title_en || '';
            document.getElementById('title_tc').value = popup.title_tc || '';
            setEditorContent('content_en', popup.content_en || '');
            setEditorContent('content_tc', popup.content_tc || '');
            document.getElementById('external_link').value = popup.external_link || '';
            document.getElementById('start_date').value = popup.start_date ? popup.start_date.substring(0, 16) : '';
            document.getElementById('end_date').value = popup.end_date ? popup.end_date.substring(0, 16) : '';
            document.getElementById('is_active').checked = popup.is_active;
            
            // Handle image display
            const imageInput = document.getElementById('image');
            const imagePreviewContainer = document.getElementById('image-preview-container');
            const currentImageContainer = document.getElementById('current-image-container');
            const currentImage = document.getElementById('current-image');
            const currentImageUrl = document.getElementById('current-image-url');
            
            // Reset image preview
            imageInput.value = '';
            imagePreviewContainer.classList.add('hidden');
            const pickedEdit = document.getElementById('picked_image_url');
            if (pickedEdit) pickedEdit.value = '';
            
            // Show current image if exists
            if (popup.image_url) {
                currentImageUrl.value = popup.image_url;
                currentImage.src = popup.image_url.startsWith('http') ? popup.image_url : `/storage/${popup.image_url}`;
                currentImageContainer.classList.remove('hidden');
            } else {
                currentImageContainer.classList.add('hidden');
            }
            
            clearFormErrors();
            
            // Reset spinner state
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            lockBodyScroll();
            document.getElementById('popup-modal').classList.remove('hidden');
        }

        function closeModal() {
            selectPopupTranslationTab('en');
            document.getElementById('popup-modal').classList.add('hidden');
            clearFormErrors();
            
            // Reset image preview
            document.getElementById('image-preview-container').classList.add('hidden');
            document.getElementById('current-image-container').classList.add('hidden');
            document.getElementById('image').value = '';
            const pickedClose = document.getElementById('picked_image_url');
            if (pickedClose) pickedClose.value = '';
            
            // Reset spinner state when closing modal
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            unlockBodyScroll();
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            deletePopupId = null;
            unlockBodyScroll();
        }

        // Save popup
        async function savePopup() {
            tinymce.triggerSave();
            const form = document.getElementById('popup-form');
            const formData = new FormData(form);
            const popupId = document.getElementById('popup-id').value;
            
            // Handle checkbox properly - if unchecked, explicitly set to 0
            const isActiveCheckbox = document.getElementById('is_active');
            if (!isActiveCheckbox.checked) {
                formData.set('is_active', '0');
            }
            
            // For PUT requests with FormData, Laravel needs _method override
            if (popupId) {
                formData.append('_method', 'PUT');
            }
            
            const saveBtn = document.getElementById('save-btn');
            const saveBtnText = document.getElementById('save-btn-text');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            
            // Show loading state
            saveBtn.disabled = true;
            saveBtnText.textContent = popupId ? 'Updating...' : 'Saving...';
            saveBtnSpinner.classList.remove('hidden');
            
            try {
                clearFormErrors();
                
                const url = popupId ? 
                    `/admin/promote/popups/${popupId}` : 
                    `/admin/promote/popups`;
                
                const method = popupId ? 'POST' : 'POST'; // Use POST for both, with _method override for PUT
                
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                        // Don't set Content-Type header - let browser set it with boundary for FormData
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showSuccess(data.message);
                    closeModal();
                    loadPopups();
                } else {
                    if (data.errors) {
                        displayFormErrors(data.errors);
                    } else {
                        showError(data.message || 'An error occurred');
                    }
                }
            } catch (error) {
                console.error('Error saving popup:', error);
                showError('An error occurred while saving the popup');
            } finally {
                // Hide loading state
                saveBtn.disabled = false;
                saveBtnText.textContent = popupId ? 'Update Popup' : 'Save Popup';
                saveBtnSpinner.classList.add('hidden');
            }
        }

        // Delete popup
        async function deletePopup(id) {
            deletePopupId = id;
            
            // Find the popup title from the current popups array
            const popup = popups.find(p => p.id == id);
            let popupTitle = 'Unknown Popup';
            
            if (popup) {
                popupTitle = popup.title_en;
                if (popup.title_tc) {
                    popupTitle += ` (${popup.title_tc})`;
                }
            }
            
            // Update the modal with popup title
            document.getElementById('delete-popup-title').textContent = popupTitle;
            
            lockBodyScroll();
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        async function confirmDelete() {
            if (!deletePopupId) return;
            
            const deleteBtn = document.getElementById('confirm-delete');
            const deleteBtnText = document.getElementById('delete-btn-text');
            const deleteBtnSpinner = document.getElementById('delete-btn-spinner');
            
            deleteBtn.disabled = true;
            deleteBtnText.textContent = 'Deleting...';
            deleteBtnSpinner.classList.remove('hidden');
            
            try {
                const response = await fetch(`/admin/promote/popups/${deletePopupId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showSuccess(data.message);
                    closeDeleteModal();
                    loadPopups();
                } else {
                    showError(data.message || 'Failed to delete popup');
                }
            } catch (error) {
                console.error('Error deleting popup:', error);
                showError('An error occurred while deleting the popup');
            } finally {
                deleteBtn.disabled = false;
                deleteBtnText.textContent = 'Delete';
                deleteBtnSpinner.classList.add('hidden');
            }
        }

        // Toggle popup status
        async function togglePopupStatus(id) {
            try {
                const response = await fetch(`/admin/promote/popups/${id}/toggle-status`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showSuccess(data.message);
                    loadPopups();
                } else {
                    showError(data.message || 'Failed to toggle status');
                }
            } catch (error) {
                console.error('Error toggling status:', error);
                showError('An error occurred while toggling status');
            }
        }

        // Edit popup
        async function editPopup(id) {
            // Ensure spinner is hidden before making the request
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            try {
                const response = await fetch(`/admin/promote/popups/${id}/edit`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    openEditModal(data.popup);
                } else {
                    const errorData = await response.json();
                    showError(errorData.message || 'Failed to load popup data');
                }
            } catch (error) {
                console.error('Error loading popup:', error);
                showError('An error occurred while loading popup data');
            }
        }

        // Filter functions
        function applyFilters() {
            currentFilters = {
                search: document.getElementById('search-input').value,
                status: document.getElementById('status-filter').value,
                date_range: document.getElementById('date-range-filter').value
            };
            
            // Remove empty filters
            Object.keys(currentFilters).forEach(key => {
                if (!currentFilters[key]) {
                    delete currentFilters[key];
                }
            });
            
            loadPopups();
        }

        function clearFilters() {
            document.getElementById('search-input').value = '';
            document.getElementById('status-filter').value = '';
            document.getElementById('date-range-filter').value = '';
            currentFilters = {};
            loadPopups();
        }

        function changePage(page) {
            currentFilters.page = page;
            loadPopups();
        }

        // Utility functions
        function showLoading() {
            document.getElementById('loading-state').classList.remove('hidden');
            document.getElementById('popups-table-body').innerHTML = '';
            document.getElementById('empty-state').classList.add('hidden');
        }

        function hideLoading() {
            document.getElementById('loading-state').classList.add('hidden');
        }

        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc2626'
            });
        }

        function showSuccess(message) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: message,
                confirmButtonText: 'OK',
                confirmButtonColor: '#d68a05'
            });
        }

        function displayFormErrors(errors) {
            const hasEn = errors.title_en || errors.content_en;
            const hasTc = errors.title_tc || errors.content_tc;
            if (hasEn) selectPopupTranslationTab('en');
            else if (hasTc) selectPopupTranslationTab('tc');

            Object.keys(errors).forEach(field => {
                const input = document.getElementById(field);
                if (!input) return;
                const group = input.closest('.popup-field-group') || input.parentNode;
                const errorDiv = group.querySelector('.error-message');
                if (errorDiv) {
                    errorDiv.textContent = errors[field][0];
                    errorDiv.classList.remove('hidden');
                    input.classList.add('border-red-500');
                    const shell = input.closest('.popup-editor-shell');
                    if (shell) shell.classList.add('ring-2', 'ring-red-200');
                }
            });
        }

        function clearFormErrors() {
            document.querySelectorAll('.error-message').forEach(error => {
                error.classList.add('hidden');
            });
            document.querySelectorAll('input, select, textarea').forEach(input => {
                input.classList.remove('border-red-500');
            });
            document.querySelectorAll('.popup-editor-shell').forEach(shell => {
                shell.classList.remove('ring-2', 'ring-red-200');
            });
        }

        function toggleSelectAll() {
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.popup-checkbox');
            
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
            
            updateSelectedPopups();
        }

        function updateSelectedPopups() {
            selectedPopups = Array.from(document.querySelectorAll('.popup-checkbox:checked')).map(cb => cb.value);
            updateBulkDeleteButton();
        }

        function updateBulkDeleteButton() {
            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            const bulkDeleteText = document.getElementById('bulk-delete-text');
            const selectAll = document.getElementById('select-all');
            const totalCheckboxes = document.querySelectorAll('.popup-checkbox').length;
            
            // Always hide the button first
            bulkDeleteBtn.classList.add('hidden');
            bulkDeleteBtn.style.display = 'none';
            
            if (selectedPopups.length > 0) {
                // Only show button if there are selected popups
                bulkDeleteBtn.classList.remove('hidden');
                bulkDeleteBtn.style.display = 'inline-flex';
                bulkDeleteText.textContent = `Delete Selected (${selectedPopups.length})`;
            }
            
            // Update select all checkbox state
            if (totalCheckboxes > 0) {
                selectAll.checked = selectedPopups.length === totalCheckboxes;
            } else {
                selectAll.checked = false;
            }
        }

        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        function setEditorContent(editorId, content) {
            const editor = tinymce.get(editorId);
            if (editor) {
                editor.setContent(content || '');
                return;
            }

            const textarea = document.getElementById(editorId);
            if (textarea) {
                textarea.value = content || '';
            }
        }

        // Bulk delete functions
        function openBulkDeleteModal() {
            if (selectedPopups.length === 0) {
                showError('Please select popups to delete');
                return;
            }
            
            document.getElementById('bulk-delete-count').textContent = selectedPopups.length;
            
            // Get popup titles for selected popups
            const selectedPopupTitles = selectedPopups.map(id => {
                const popup = popups.find(p => p.id == id);
                if (!popup) return 'Unknown Popup';
                
                let popupTitle = popup.title_en;
                if (popup.title_tc) {
                    popupTitle += ` (${popup.title_tc})`;
                }
                return popupTitle;
            });
            
            // Update the modal with popup titles
            const popupTitlesList = document.getElementById('bulk-delete-popup-titles');
            popupTitlesList.innerHTML = selectedPopupTitles.map(title => `<li>${title}</li>`).join('');
            
            lockBodyScroll();
            document.getElementById('bulk-delete-modal').classList.remove('hidden');
        }

        function closeBulkDeleteModal() {
            document.getElementById('bulk-delete-modal').classList.add('hidden');
            unlockBodyScroll();
        }

        async function confirmBulkDelete() {
            if (selectedPopups.length === 0) {
                showError('No popups selected');
                return;
            }
            
            const bulkDeleteBtn = document.getElementById('confirm-bulk-delete');
            const bulkDeleteBtnText = document.getElementById('bulk-delete-btn-text');
            const bulkDeleteBtnSpinner = document.getElementById('bulk-delete-btn-spinner');
            
            bulkDeleteBtn.disabled = true;
            bulkDeleteBtnText.textContent = 'Deleting...';
            bulkDeleteBtnSpinner.classList.remove('hidden');
            
            try {
                const response = await fetch(`/admin/promote/popups/bulk-delete`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        popup_ids: selectedPopups
                    })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showSuccess(data.message);
                    closeBulkDeleteModal();
                    selectedPopups = [];
                    updateBulkDeleteButton();
                    loadPopups();
                } else {
                    showError(data.message || 'Failed to delete popups');
                }
            } catch (error) {
                console.error('Error deleting popups:', error);
                showError('An error occurred while deleting popups');
            } finally {
                bulkDeleteBtn.disabled = false;
                bulkDeleteBtnText.textContent = 'Delete Selected';
                bulkDeleteBtnSpinner.classList.add('hidden');
            }
        }

        // Global functions for inline event handlers
        window.editPopup = editPopup;
        window.deletePopup = deletePopup;
        window.togglePopupStatus = togglePopupStatus;
        window.changePage = changePage;
        window.updateSelectedPopups = updateSelectedPopups;
    });
</script>
@endpush