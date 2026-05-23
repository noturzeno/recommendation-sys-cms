@extends('admin.layouts.app')

@section('title', 'CMS Pages')
@section('page-title', 'CMS Pages')

@push('styles')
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
    .page-row:hover .checkbox-visual {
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
</style>
@endpush

@section('content')

<div class="space-y-6">

    <!-- Page Header -->
    <div class="z-40 bg-white rounded-xl border-b border-gray-200 mb-6 -mx-6 px-6 py-4">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">CMS Pages</h1>
                <p class="text-gray-600 mt-1">Manage and monitor all CMS pages in the system</p>
            </div>
            <div class="flex space-x-3">
                <button id="add-page-btn" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white text-sm font-medium rounded-lg hover:from-orange-600 hover:to-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i>Add Page
                </button>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-grey-200 p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
            <div>
                <p class="mt-1 text-sm text-gray-600">Find the perfect pages</p>
            </div>
            <div class="mt-4 sm:mt-0 flex items-center space-x-3">
                <!-- Bulk Delete Button (hidden by default) -->
                <button id="bulk-delete-btn"
                    class="hidden inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors duration-200"
                    style="display: none;">
                    <i class="fas fa-trash mr-2"></i>
                    <span id="bulk-delete-text">Delete Selected</span>
                </button>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="flex flex-col sm:flex-row gap-4">
            <!-- Search -->
            <div class="flex-1">
                <div class="relative">
                    <input type="text" id="search-input" placeholder="Search pages by title or slug..."
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-purple-100 focus:border-purple-300 transition-all duration-300 text-gray-700 placeholder-gray-400 bg-white shadow-sm hover:shadow-md font-medium">
                    <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>

            <!-- Status Filter -->
            <div class="sm:w-48 relative">
                <select id="status-filter"
                    class="w-full px-4 py-3 pr-10 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-purple-100 focus:border-purple-300 transition-all duration-300 text-gray-700 bg-white shadow-sm hover:shadow-md appearance-none cursor-pointer font-medium">
                    <option value="">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                    <i class="fas fa-chevron-down text-gray-400"></i>
                </div>
            </div>

            <!-- Template Filter -->
            <div class="sm:w-48 relative">
                <select id="template-filter"
                    class="w-full px-4 py-3 pr-10 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-purple-100 focus:border-purple-300 transition-all duration-300 text-gray-700 bg-white shadow-sm hover:shadow-md appearance-none cursor-pointer font-medium">
                    <option value="">All Templates</option>
                    @foreach($templates as $template)
                        <option value="{{ $template->id }}">{{ $template->name }}</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                    <i class="fas fa-chevron-down text-gray-400"></i>
                </div>
            </div>

        </div>
    </div>

    <!-- Pages Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <label class="custom-checkbox">
                                    <input type="checkbox" id="select-all" aria-label="Select all pages">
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
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Template</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="px-10 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="pages-table-body" class="bg-white divide-y divide-gray-200">
                    <!-- Pages will be loaded here via AJAX -->
                </tbody>
            </table>
        </div>

        <!-- Loading State -->
        <div id="loading-state" class="hidden text-center py-8">
            <div class="inline-flex items-center">
                <i class="fas fa-spinner fa-spin mr-2 text-primary"></i>
                <span class="text-gray-600">Loading pages...</span>
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="hidden text-center py-12">
            <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-file-alt text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No pages found</h3>
            <p class="text-gray-600 mb-4">Get started by creating your first page.</p>
            <button id="add-first-page" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white text-sm font-medium rounded-lg hover:from-orange-600 hover:to-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                <i class="fas fa-plus mr-2"></i>
                Add Page
            </button>
        </div>
    </div>

    <!-- Pagination -->
    <div id="pagination-container" class="hidden">
        <!-- Pagination will be loaded here -->
    </div>
</div>

<!-- Add/Edit Page Modal -->
<div id="page-modal" class="admin-modal-overlay z-50 hidden">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="admin-system-card max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa]">
                <div class="flex items-center justify-between gap-3">
                    <h3 id="modal-title" class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Add Page</h3>
                    <button type="button" id="close-modal" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form id="page-form" class="p-6 space-y-6">
                @csrf
                <input type="hidden" id="page-id" name="id">
                <input type="hidden" id="page-slug" name="slug_value">
                <input type="hidden" id="duplicate-mode" name="duplicate_mode" value="0">
                <input type="hidden" id="source-page-slug" name="source_page_slug" value="">

                <!-- Title and Template Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            placeholder="Enter page title" required>
                        <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                    </div>

                    <!-- Template -->
                    <div id="template-field">
                        <label for="template_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Template
                        </label>
                        <select id="template_id" name="template_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">Select a template (optional)</option>
                        </select>
                        <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                    </div>
                </div>

                <!-- Slug Field -->
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                        Slug <span class="text-gray-500 text-xs">(Auto-generated from title)</span>
                    </label>
                    <input type="text" id="slug" name="slug"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        placeholder="Auto-generated slug" readonly>
                    <div class="text-xs text-gray-500 mt-1">This will be automatically generated from the title</div>
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>


                <!-- Publish Schedule -->
                <div id="publish-schedule-section" class="pt-2 border-t border-gray-200">
                    <div class="flex items-center mb-3">
                        <input type="checkbox" id="schedule-publish" name="schedule_publish" value="1"
                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                        <label for="schedule-publish" class="ml-2 text-sm font-medium text-gray-700">
                            Schedule Publish Date & Time
                        </label>
                    </div>
                    <div id="publish-schedule-fields" class="hidden space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="publish_date" class="block text-sm font-medium text-gray-700 mb-2">
                                    Publish Date
                                </label>
                                <input type="date" id="publish_date" name="publish_date" min=""
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>
                            <div>
                                <label for="publish_time" class="block text-sm font-medium text-gray-700 mb-2">
                                    Publish Time
                                </label>
                                <input type="time" id="publish_time" name="publish_time"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>
                        </div>
                        <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                            <p class="text-xs text-blue-800">
                                <i class="fas fa-info-circle mr-1"></i>
                                <strong>Note:</strong> The page will automatically be published at the scheduled date and time. 
                                Please select a future date and time (past dates are not allowed).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- SEO Fields -->
                <div class="space-y-4 pt-2 border-t border-gray-200">
                    <h4 class="text-md font-semibold text-gray-900">SEO Settings</h4>
                    <p class="text-xs text-gray-500 -mt-2">Optional fields for search engine optimization</p>

                    <!-- SEO Title and Status Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="seo_title" class="block text-sm font-medium text-gray-700 mb-2">
                                SEO Title
                            </label>
                            <input type="text" id="seo_title" name="seo_title"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                placeholder="SEO title">
                            <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <!-- Status (only for edit) -->
                        <div id="status-field" class="hidden">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select id="status" name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                            <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                        </div>
                    </div>

                    <!-- SEO Description -->
                    <div>
                        <label for="seo_description" class="block text-sm font-medium text-gray-700 mb-2">
                            SEO Description
                        </label>
                        <textarea id="seo_description" name="seo_description" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                            placeholder="SEO description"></textarea>
                        <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                    </div>
                </div>
            </form>

            <div class="px-6 py-4 border-t border-black/10 bg-[#fafafa] flex justify-end gap-3">
                <button type="button" id="cancel-btn"
                    class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    Cancel
                </button>
                <button type="button" id="save-btn"
                    class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    <span id="save-btn-text">Save Page</span>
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
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Delete Page</h3>
                </div>
            </div>

            <div class="px-6 py-4 bg-white">
                <p class="text-sm font-medium text-[#615d59]">
                    Are you sure you want to delete this page? This action cannot be undone.
                </p>
                <div id="delete-page-info" class="mt-3 p-3 bg-[#fafafa] border border-black/10 rounded-[8px]">
                    <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">
                        Page to delete:
                    </p>
                    <div id="delete-page-name" class="mt-1 text-sm font-medium text-[#615d59]"></div>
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
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Delete Selected Pages</h3>
                </div>
            </div>

            <div class="px-6 py-4 bg-white">
                <p class="text-sm font-medium text-[#615d59]">
                    Are you sure you want to delete <span id="bulk-delete-count"
                        class="font-semibold text-red-600">0</span> selected pages? This action cannot be undone.
                </p>
                <div id="bulk-delete-pages-info" class="mt-3 p-3 bg-[#fafafa] border border-black/10 rounded-[8px]">
                    <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">
                        Pages to delete:
                    </p>
                    <ul id="bulk-delete-page-names" class="mt-2 text-sm font-medium text-[#615d59] list-disc list-inside"></ul>
                </div>
                <div class="mt-3 p-3 bg-[#fff8f0] border border-[#dd5b00]/25 rounded-[8px]">
                    <p class="text-sm font-medium text-[#dd5b00]">
                        <strong>Warning:</strong> Deleting pages will permanently remove all associated content.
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

@endsection

@push('scripts')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Utility function for escaping HTML
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Global variables
    let pages = [];
    let currentPage = 1;
    let currentFilters = {};
    let deletePageId = null;
    let scrollPosition = 0;
    let templates = [];
    let selectedPages = [];

    // Initialize the page
    init();

    // Ensure bulk delete button is hidden on page load
    const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
    bulkDeleteBtn.classList.add('hidden');
    bulkDeleteBtn.style.display = 'none';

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
        // Ensure spinner is hidden on page load
        const saveBtn = document.getElementById('save-btn');
        const saveBtnSpinner = document.getElementById('save-btn-spinner');
        saveBtn.disabled = false;
        saveBtnSpinner.classList.add('hidden');
        
        loadPages();
        setupEventListeners();
        loadTemplates();
    }

    function setupEventListeners() {
        // Add page button
        document.getElementById('add-page-btn').addEventListener('click', openAddModal);
        document.getElementById('add-first-page').addEventListener('click', openAddModal);

        // Modal controls
        document.getElementById('close-modal').addEventListener('click', closeModal);
        document.getElementById('cancel-btn').addEventListener('click', closeModal);
        document.getElementById('save-btn').addEventListener('click', savePage);

        // Delete modal controls
        document.getElementById('cancel-delete').addEventListener('click', closeDeleteModal);
        document.getElementById('confirm-delete').addEventListener('click', confirmDelete);

        // Filters
        document.getElementById('search-input').addEventListener('input', debounce(applyFilters, 300));
        document.getElementById('status-filter').addEventListener('change', applyFilters);
        document.getElementById('template-filter').addEventListener('change', applyFilters);

        // Select all checkbox
        document.getElementById('select-all').addEventListener('change', toggleSelectAll);

        // Bulk delete modal controls
        document.getElementById('bulk-delete-btn').addEventListener('click', openBulkDeleteModal);
        document.getElementById('cancel-bulk-delete').addEventListener('click', closeBulkDeleteModal);
        document.getElementById('confirm-bulk-delete').addEventListener('click', confirmBulkDelete);

        // Auto-generate slug from title
        document.getElementById('title').addEventListener('input', function() {
            const slug = this.value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '') // Remove special characters
                .replace(/\s+/g, '-') // Replace spaces with hyphens
                .replace(/-+/g, '-') // Replace multiple hyphens with single hyphen
                .trim();
            document.getElementById('slug').value = slug;
        });

        // Set minimum date to today for publish_date input
        const publishDateInput = document.getElementById('publish_date');
        const today = new Date().toISOString().split('T')[0];
        publishDateInput.setAttribute('min', today);

        // Toggle publish schedule fields
        document.getElementById('schedule-publish').addEventListener('change', function() {
            const scheduleFields = document.getElementById('publish-schedule-fields');
            if (this.checked) {
                scheduleFields.classList.remove('hidden');
                // Update min date to today (in case date changed)
                const today = new Date().toISOString().split('T')[0];
                publishDateInput.setAttribute('min', today);
                
                // If date is set but in the past, reset it
                if (publishDateInput.value && publishDateInput.value < today) {
                    publishDateInput.value = today;
                }
            } else {
                scheduleFields.classList.add('hidden');
                document.getElementById('publish_date').value = '';
                document.getElementById('publish_time').value = '';
            }
        });

        // Validate date and time combination to ensure it's not in the past
        function validatePublishDateTime() {
            const publishDate = document.getElementById('publish_date').value;
            const publishTime = document.getElementById('publish_time').value;
            const schedulePublish = document.getElementById('schedule-publish').checked;
            
            if (schedulePublish && publishDate && publishTime) {
                const publishDateTime = new Date(`${publishDate}T${publishTime}:00`);
                const now = new Date();
                
                // If the scheduled date/time is in the past, show error
                if (publishDateTime < now) {
                    const errorMessage = document.getElementById('publish_date').parentNode.querySelector('.error-message');
                    if (errorMessage) {
                        errorMessage.textContent = 'The scheduled date and time must be in the future';
                        errorMessage.classList.remove('hidden');
                        document.getElementById('publish_date').classList.add('border-red-500');
                    }
                    return false;
                } else {
                    // Clear error if valid
                    const errorMessage = document.getElementById('publish_date').parentNode.querySelector('.error-message');
                    if (errorMessage) {
                        errorMessage.classList.add('hidden');
                        document.getElementById('publish_date').classList.remove('border-red-500');
                    }
                }
            }
            return true;
        }

        // Validate when date changes
        document.getElementById('publish_date').addEventListener('change', function() {
            // Update min date to today (in case we're on a new day)
            const today = new Date().toISOString().split('T')[0];
            if (this.value < today) {
                this.value = today;
            }
            validatePublishDateTime();
        });

        // Validate when time changes
        document.getElementById('publish_time').addEventListener('change', function() {
            validatePublishDateTime();
            
            // Additional validation: if date is today, ensure time is in the future
            const publishDate = document.getElementById('publish_date').value;
            const today = new Date().toISOString().split('T')[0];
            
            if (publishDate === today && this.value) {
                const now = new Date();
                const selectedTime = new Date(`${today}T${this.value}:00`);
                
                if (selectedTime <= now) {
                    const errorMessage = this.parentNode.querySelector('.error-message');
                    if (errorMessage) {
                        errorMessage.textContent = 'The scheduled time must be in the future';
                        errorMessage.classList.remove('hidden');
                        this.classList.add('border-red-500');
                    }
                } else {
                    const errorMessage = this.parentNode.querySelector('.error-message');
                    if (errorMessage) {
                        errorMessage.classList.add('hidden');
                        this.classList.remove('border-red-500');
                    }
                }
            }
        });

        // Close modals on outside click
        document.getElementById('page-modal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
        document.getElementById('delete-modal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    }

    // Load pages via AJAX
    async function loadPages() {
        try {
            showLoading();
            const params = new URLSearchParams(currentFilters);
            if (currentPage > 1) {
                params.set('page', currentPage);
            }
            
            const response = await fetch(`{{ route('admin.cms.pages.index') }}?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error('Failed to load pages');
            }
            
            const data = await response.json();
            pages = data.pages.data || [];
            if (data.templates) {
                templates = data.templates;
                updateTemplateFilter(data.templates);
            }
            renderPages(pages);
            renderPagination(data.pages);
            hideLoading();
        } catch (error) {
            console.error('Error loading pages:', error);
            showError('Failed to load pages');
            hideLoading();
        }
    }

    function updateTemplateFilter(templates) {
        const templateFilter = document.getElementById('template-filter');
        const existingOptions = templateFilter.querySelectorAll('option:not(:first-child)');
        existingOptions.forEach(opt => opt.remove());
        
        templates.forEach(template => {
            const option = document.createElement('option');
            option.value = template.id;
            option.textContent = template.name;
            templateFilter.appendChild(option);
        });
    }

    // Load templates for dropdown
    async function loadTemplates() {
        try {
            const response = await fetch(`{{ route('admin.cms.pages.create') }}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                templates = data.templates || [];
                populateTemplateDropdown(templates);
            }
        } catch (error) {
            console.error('Error loading templates:', error);
        }
    }

    function populateTemplateDropdown(templates) {
        const templateSelect = document.getElementById('template_id');
        templateSelect.innerHTML = '<option value="">Select a template</option>';
        
        templates.forEach(template => {
            const option = document.createElement('option');
            option.value = template.id;
            option.textContent = template.name;
            templateSelect.appendChild(option);
        });
    }

    function renderPages(pages) {
        const tbody = document.getElementById('pages-table-body');
        const emptyState = document.getElementById('empty-state');
        
        if (pages.length === 0) {
            tbody.innerHTML = '';
            emptyState.classList.remove('hidden');
            return;
        }
        
        emptyState.classList.add('hidden');
        
        // Reset selection state when rendering
        selectedPages = [];
        
        tbody.innerHTML = pages.map(page => `
            <tr class="hover:bg-gray-50 page-row">
                <td class="px-3 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <label class="custom-checkbox">
                            <input type="checkbox" class="page-checkbox" value="${escapeHtml(page.slug)}" onchange="updateSelectedPages()" aria-label="Select ${escapeHtml(page.title)}">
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
                <td class="px-4 py-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <a href="/admin/cms/pages/${escapeHtml(page.slug)}/preview" target="_blank"
                                    class="flex-shrink-0 inline-flex items-center justify-center w-7 h-7 text-gray-500 bg-white border border-gray-200 rounded-md hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 transition-all duration-150 ease-in-out shadow-sm hover:shadow"
                                    title="Preview Page">
                                    <i class="fas fa-arrow-up-right-from-square text-[10px]"></i>
                                </a>
                                <h3 class="text-sm font-semibold text-gray-900 truncate">
                                    ${escapeHtml(page.title)}
                                </h3>
                            </div>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                    <span class="font-mono">/${escapeHtml(page.slug)}</span>
                </td>
                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                    ${page.template ? escapeHtml(page.template.name) : '-'}
                </td>
                <td class="px-4 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusClasses(page.status)}">
                        ${escapeHtml(page.status.charAt(0).toUpperCase() + page.status.slice(1))}
                    </span>
                </td>
                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                    ${new Date(page.created_at).toLocaleDateString()}
                </td>
                <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-center space-x-2">
                        <a href="/admin/cms/pages/${escapeHtml(page.slug)}/builder" 
                                class="inline-flex items-center justify-center w-9 h-9" 
                                title="Open Builder">
                            <img src="/assets/admin/images/builder/builder_icon.png" alt="Builder">
                        </a>
                        <button onclick="duplicatePage('${escapeHtml(page.slug)}')"
                            class="inline-flex items-center justify-center w-9 h-9 text-gray-600 bg-transparent border border-gray-300 rounded-md hover:bg-gray-50 hover:border-gray-400 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 transition-all duration-150 ease-in-out"
                            title="Duplicate Page">
                            <i class="fas fa-copy text-xs"></i>
                        </button>
                        <button onclick="editPage('${escapeHtml(page.slug)}')" 
                                class="inline-flex items-center justify-center w-9 h-9 text-gray-600 bg-transparent border border-gray-300 rounded-md hover:bg-gray-50 hover:border-gray-400 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 transition-all duration-150 ease-in-out" 
                                title="Edit Page">
                            <i class="fas fa-edit text-xs"></i>
                        </button>
                        <button onclick="deletePage('${escapeHtml(page.slug)}')" 
                                class="inline-flex items-center justify-center w-9 h-9 text-red-500 bg-transparent border border-gray-300 rounded-md hover:bg-gray-50 hover:border-gray-400 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 transition-all duration-150 ease-in-out" 
                                title="Delete Page">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        
        // Update bulk delete button after rendering
        updateBulkDeleteButton();
    }

    function getStatusClasses(status) {
        switch(status) {
            case 'published':
                return 'bg-green-100 text-green-800';
            case 'archived':
                return 'bg-gray-100 text-gray-800';
            case 'draft':
            default:
                return 'bg-yellow-100 text-yellow-800';
        }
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
            Page ${currentPage} of ${totalPages} (${pagination.total || 0} total pages)
        </div>`;
        
        html += '</nav>';
        container.innerHTML = html;
    }

    // Modal functions
    function openAddModal() {
        document.getElementById('modal-title').textContent = 'Add Page';
        document.getElementById('save-btn-text').textContent = 'Save Page';
        document.getElementById('page-form').reset();
        document.getElementById('page-id').value = '';
        document.getElementById('page-slug').value = '';
        document.getElementById('duplicate-mode').value = '0';
        document.getElementById('source-page-slug').value = '';
        document.getElementById('status-field').classList.add('hidden');
        document.getElementById('template-field').classList.remove('hidden');
        document.getElementById('publish-schedule-section').classList.remove('hidden');
        document.getElementById('publish-schedule-fields').classList.add('hidden');
        document.getElementById('schedule-publish').checked = false;
        clearFormErrors();
        
        // Reset spinner state
        const saveBtn = document.getElementById('save-btn');
        const saveBtnSpinner = document.getElementById('save-btn-spinner');
        saveBtn.disabled = false;
        saveBtnSpinner.classList.add('hidden');
        
        lockBodyScroll();
        document.getElementById('page-modal').classList.remove('hidden');
    }

    function duplicatePage(sourceSlug) {
        document.getElementById('modal-title').textContent = 'Duplicate Page';
        document.getElementById('save-btn-text').textContent = 'Duplicate';
        document.getElementById('page-form').reset();
        document.getElementById('page-id').value = '';
        document.getElementById('page-slug').value = '';
        document.getElementById('duplicate-mode').value = '1';
        document.getElementById('source-page-slug').value = sourceSlug;
        document.getElementById('status-field').classList.add('hidden');
        document.getElementById('template-field').classList.remove('hidden');
        document.getElementById('publish-schedule-section').classList.remove('hidden');
        document.getElementById('publish-schedule-fields').classList.add('hidden');
        document.getElementById('schedule-publish').checked = false;
        clearFormErrors();
        
        // Reset spinner state
        const saveBtn = document.getElementById('save-btn');
        const saveBtnSpinner = document.getElementById('save-btn-spinner');
        saveBtn.disabled = false;
        saveBtnSpinner.classList.add('hidden');
        
        lockBodyScroll();
        document.getElementById('page-modal').classList.remove('hidden');
    }

    function openEditModal(page) {
        document.getElementById('modal-title').textContent = 'Edit Page';
        document.getElementById('save-btn-text').textContent = 'Update Page';
        document.getElementById('status-field').classList.remove('hidden');
        document.getElementById('template-field').classList.add('hidden');
        
        // Populate form with page data
        document.getElementById('page-id').value = page.id;
        document.getElementById('page-slug').value = page.slug || '';
        document.getElementById('title').value = page.title || '';
        document.getElementById('slug').value = page.slug || '';
        document.getElementById('template_id').value = page.template_id || '';
        document.getElementById('status').value = page.status || 'draft';
        document.getElementById('seo_title').value = page.seo_title || '';
        document.getElementById('seo_description').value = page.seo_description || '';
        
        // Handle publish schedule section visibility based on status
        const publishScheduleSection = document.getElementById('publish-schedule-section');
        const publishScheduleCheckbox = document.getElementById('schedule-publish');
        const publishScheduleFields = document.getElementById('publish-schedule-fields');
        const today = new Date().toISOString().split('T')[0];
        
        // Hide schedule section if page is already published
        if (page.status === 'published') {
            publishScheduleSection.classList.add('hidden');
            publishScheduleCheckbox.checked = false;
            publishScheduleFields.classList.add('hidden');
            document.getElementById('publish_date').value = '';
            document.getElementById('publish_time').value = '';
        } else {
            // Show schedule section for draft/archived pages
            publishScheduleSection.classList.remove('hidden');
            
            // Handle publish date/time
            if (page.published_at) {
                // Parse the published_at date (handles both UTC and local time)
                const publishDate = new Date(page.published_at);
                const now = new Date();
                
                // Only show scheduled future dates
                if (publishDate > now) {
                    // Format date in local timezone (YYYY-MM-DD)
                    const year = publishDate.getFullYear();
                    const month = String(publishDate.getMonth() + 1).padStart(2, '0');
                    const day = String(publishDate.getDate()).padStart(2, '0');
                    const dateStr = `${year}-${month}-${day}`;
                    
                    // Ensure date is not in the past (shouldn't happen but just in case)
                    if (dateStr < today) {
                        document.getElementById('publish_date').value = today;
                    } else {
                        document.getElementById('publish_date').value = dateStr;
                    }
                    
                    // Format time in local timezone (HH:MM)
                    const hours = String(publishDate.getHours()).padStart(2, '0');
                    const minutes = String(publishDate.getMinutes()).padStart(2, '0');
                    const timeStr = `${hours}:${minutes}`;
                    
                    document.getElementById('publish_time').value = timeStr;
                    publishScheduleCheckbox.checked = true;
                    publishScheduleFields.classList.remove('hidden');
                } else {
                    // If published_at is in the past, don't show schedule fields
                    publishScheduleCheckbox.checked = false;
                    publishScheduleFields.classList.add('hidden');
                    document.getElementById('publish_date').value = '';
                    document.getElementById('publish_time').value = '';
                }
            } else {
                publishScheduleCheckbox.checked = false;
                publishScheduleFields.classList.add('hidden');
                document.getElementById('publish_date').value = '';
                document.getElementById('publish_time').value = '';
            }
        }
        
        clearFormErrors();
        
        // Reset spinner state
        const saveBtn = document.getElementById('save-btn');
        const saveBtnSpinner = document.getElementById('save-btn-spinner');
        saveBtn.disabled = false;
        saveBtnSpinner.classList.add('hidden');
        
        lockBodyScroll();
        document.getElementById('page-modal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('page-modal').classList.add('hidden');
        clearFormErrors();
        
        // Reset duplicate mode when closing modal
        document.getElementById('duplicate-mode').value = '0';
        document.getElementById('source-page-slug').value = '';
        
        // Reset publish schedule fields
        document.getElementById('publish-schedule-section').classList.remove('hidden');
        document.getElementById('publish-schedule-fields').classList.add('hidden');
        document.getElementById('schedule-publish').checked = false;
        document.getElementById('publish_date').value = '';
        document.getElementById('publish_time').value = '';
        
        // Reset spinner state when closing modal
        const saveBtn = document.getElementById('save-btn');
        const saveBtnSpinner = document.getElementById('save-btn-spinner');
        saveBtn.disabled = false;
        saveBtnSpinner.classList.add('hidden');
        
        unlockBodyScroll();
    }

    function closeDeleteModal() {
        document.getElementById('delete-modal').classList.add('hidden');
        deletePageId = null;
        unlockBodyScroll();
    }

    // Save page
    async function savePage() {
        const form = document.getElementById('page-form');
        const formData = new FormData(form);
        const pageId = document.getElementById('page-id').value;
        const pageSlug = document.getElementById('page-slug').value;
        const duplicateMode = document.getElementById('duplicate-mode').value === '1';
        const sourcePageSlug = document.getElementById('source-page-slug').value;
        
        // Handle publish date/time if scheduled
        const schedulePublish = document.getElementById('schedule-publish').checked;
        const publishDate = document.getElementById('publish_date').value;
        const publishTime = document.getElementById('publish_time').value;
        
        if (schedulePublish && publishDate && publishTime) {
            // Validate that the scheduled date/time is not in the past
            const publishDateTimeObj = new Date(`${publishDate}T${publishTime}:00`);
            const now = new Date();
            
            if (publishDateTimeObj < now) {
                showError('The scheduled date and time must be in the future. Please select a future date and time.');
                saveBtn.disabled = false;
                saveBtnText.textContent = pageId ? 'Update Page' : 'Save Page';
                saveBtnSpinner.classList.add('hidden');
                return;
            }
            
            // Combine date and time into datetime string
            // Format: YYYY-MM-DD HH:MM:SS (Carbon can parse this format)
            const publishDateTime = `${publishDate} ${publishTime}:00`;
            formData.set('published_at', publishDateTime);
        } else if (schedulePublish && (!publishDate || !publishTime)) {
            // If checkbox is checked but fields are incomplete, show error
            showError('Please provide both publish date and time to schedule publishing.');
            saveBtn.disabled = false;
            saveBtnText.textContent = pageId ? 'Update Page' : 'Save Page';
            saveBtnSpinner.classList.add('hidden');
            return;
        } else if (!schedulePublish) {
            // If checkbox is unchecked, clear published_at
            formData.delete('published_at');
        }
        
        const saveBtn = document.getElementById('save-btn');
        const saveBtnText = document.getElementById('save-btn-text');
        const saveBtnSpinner = document.getElementById('save-btn-spinner');
        
        // Show loading state
        saveBtn.disabled = true;
        if (duplicateMode) {
            saveBtnText.textContent = 'Duplicating...';
        } else {
            saveBtnText.textContent = pageId ? 'Updating...' : 'Saving...';
        }
        saveBtnSpinner.classList.remove('hidden');
        
        try {
            clearFormErrors();
            
            // Use slug for update URLs, ID for create
            const url = pageId && pageSlug ? 
                `/admin/cms/pages/${pageSlug}` : 
                `/admin/cms/pages`;
            
            const method = pageId ? 'PUT' : 'POST';
            
            const response = await fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(Object.fromEntries(formData))
            });
            
            const data = await response.json();
            
            if (response.ok) {
                // If in duplicate mode, clone the blocks after creating the page
                if (duplicateMode && !pageId && data.page && sourcePageSlug) {
                    try {
                        const duplicateResponse = await fetch(`/admin/cms/pages/${data.page.slug}/duplicate-blocks`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                source_page_slug: sourcePageSlug
                            })
                        });
                        
                        const duplicateData = await duplicateResponse.json();
                        
                        if (duplicateResponse.ok) {
                            showSuccess(data.message || 'Page duplicated successfully with all blocks');
                            closeModal();
                            window.location.href = `/admin/cms/pages/${data.page.slug}/builder`;
                        } else {
                            showError(duplicateData.message || 'Page created but failed to duplicate blocks');
                            closeModal();
                            window.location.href = `/admin/cms/pages/${data.page.slug}/builder`;
                        }
                    } catch (duplicateError) {
                        console.error('Error duplicating blocks:', duplicateError);
                        showError('Page created but failed to duplicate blocks');
                        closeModal();
                        window.location.href = `/admin/cms/pages/${data.page.slug}/builder`;
                    }
                } else {
                    showSuccess(data.message || 'Page saved successfully');
                    closeModal();
                    // If creating, redirect to builder
                    if (!pageId && data.page) {
                        window.location.href = `/admin/cms/pages/${data.page.slug}/builder`;
                    } else {
                        loadPages();
                    }
                }
            } else {
                if (data.errors) {
                    displayFormErrors(data.errors);
                } else {
                    showError(data.message || 'An error occurred');
                }
            }
        } catch (error) {
            console.error('Error saving page:', error);
            showError('An error occurred while saving the page');
        } finally {
            // Hide loading state
            saveBtn.disabled = false;
            if (duplicateMode) {
                saveBtnText.textContent = 'Duplicate';
            } else {
                saveBtnText.textContent = pageId ? 'Update Page' : 'Save Page';
            }
            saveBtnSpinner.classList.add('hidden');
        }
    }

    // Delete page
    async function deletePage(slug) {
        deletePageId = slug;
        
        // Find the page name from the current pages array
        const page = pages.find(p => p.slug === slug);
        let pageName = 'Unknown Page';
        
        if (page) {
            pageName = page.title;
        }
        
        // Update the modal with page name
        document.getElementById('delete-page-name').textContent = pageName;
        
        lockBodyScroll();
        document.getElementById('delete-modal').classList.remove('hidden');
    }

    async function confirmDelete() {
        if (!deletePageId) return;
        
        const deleteBtn = document.getElementById('confirm-delete');
        const deleteBtnText = document.getElementById('delete-btn-text');
        const deleteBtnSpinner = document.getElementById('delete-btn-spinner');
        
        deleteBtn.disabled = true;
        deleteBtnText.textContent = 'Deleting...';
        deleteBtnSpinner.classList.remove('hidden');
        
        try {
            const response = await fetch(`/admin/cms/pages/${deletePageId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            
            if (response.ok) {
                showSuccess(data.message || 'Page deleted successfully');
                closeDeleteModal();
                loadPages();
            } else {
                showError(data.message || 'Failed to delete page');
            }
        } catch (error) {
            console.error('Error deleting page:', error);
            showError('An error occurred while deleting the page');
        } finally {
            deleteBtn.disabled = false;
            deleteBtnText.textContent = 'Delete';
            deleteBtnSpinner.classList.add('hidden');
        }
    }

    // Edit page
    async function editPage(slug) {
        // Ensure spinner is hidden before making the request
        const saveBtn = document.getElementById('save-btn');
        const saveBtnSpinner = document.getElementById('save-btn-spinner');
        saveBtn.disabled = false;
        saveBtnSpinner.classList.add('hidden');
        
        try {
            const response = await fetch(`/admin/cms/pages/${slug}/edit`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                if (data.templates) {
                    templates = data.templates;
                    populateTemplateDropdown(templates);
                }
                openEditModal(data.page);
            } else {
                const errorData = await response.json();
                showError(errorData.message || 'Failed to load page data');
            }
        } catch (error) {
            console.error('Error loading page:', error);
            showError('An error occurred while loading page data');
        }
    }

    // Filter functions
    function applyFilters() {
        currentFilters = {
            search: document.getElementById('search-input').value,
            status: document.getElementById('status-filter').value,
            template_id: document.getElementById('template-filter').value
        };
        
        // Remove empty filters
        Object.keys(currentFilters).forEach(key => {
            if (!currentFilters[key]) {
                delete currentFilters[key];
            }
        });
        
        currentPage = 1;
        loadPages();
    }

    function changePage(page) {
        currentPage = page;
        loadPages();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Utility functions
    function showLoading() {
        document.getElementById('loading-state').classList.remove('hidden');
        document.getElementById('pages-table-body').innerHTML = '';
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
        Object.keys(errors).forEach(field => {
            const input = document.getElementById(field);
            if (input) {
                const errorDiv = input.parentNode.querySelector('.error-message');
                if (errorDiv) {
                    errorDiv.textContent = errors[field][0];
                    errorDiv.classList.remove('hidden');
                    input.classList.add('border-red-500');
                }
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

    // Select all checkbox functions
    function toggleSelectAll() {
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.page-checkbox');
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });
        
        updateSelectedPages();
    }

    function updateSelectedPages() {
        selectedPages = Array.from(document.querySelectorAll('.page-checkbox:checked')).map(cb => cb.value);
        updateBulkDeleteButton();
    }

    function updateBulkDeleteButton() {
        const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
        const bulkDeleteText = document.getElementById('bulk-delete-text');
        const selectAll = document.getElementById('select-all');
        const totalCheckboxes = document.querySelectorAll('.page-checkbox').length;
        
        // Always hide the button first
        bulkDeleteBtn.classList.add('hidden');
        bulkDeleteBtn.style.display = 'none';
        
        if (selectedPages.length > 0) {
            // Only show button if there are selected pages
            bulkDeleteBtn.classList.remove('hidden');
            bulkDeleteBtn.style.display = 'inline-flex';
            bulkDeleteText.textContent = `Delete Selected (${selectedPages.length})`;
        }
        
        // Update select all checkbox state
        if (totalCheckboxes > 0) {
            selectAll.checked = selectedPages.length === totalCheckboxes;
        } else {
            selectAll.checked = false;
        }
    }

    // Bulk delete functions
    function openBulkDeleteModal() {
        if (selectedPages.length === 0) {
            showError('Please select pages to delete');
            return;
        }
        
        document.getElementById('bulk-delete-count').textContent = selectedPages.length;
        
        // Get page titles for selected pages
        const selectedPageNames = selectedPages.map(slug => {
            const page = pages.find(p => p.slug === slug);
            if (!page) return 'Unknown Page';
            return page.title;
        });
        
        // Update the modal with page names
        const pageNamesList = document.getElementById('bulk-delete-page-names');
        pageNamesList.innerHTML = selectedPageNames.map(name => `<li>${escapeHtml(name)}</li>`).join('');
        
        lockBodyScroll();
        document.getElementById('bulk-delete-modal').classList.remove('hidden');
    }

    function closeBulkDeleteModal() {
        document.getElementById('bulk-delete-modal').classList.add('hidden');
        unlockBodyScroll();
    }

    async function confirmBulkDelete() {
        if (selectedPages.length === 0) {
            showError('No pages selected');
            return;
        }
        
        const bulkDeleteBtn = document.getElementById('confirm-bulk-delete');
        const bulkDeleteBtnText = document.getElementById('bulk-delete-btn-text');
        const bulkDeleteBtnSpinner = document.getElementById('bulk-delete-btn-spinner');
        
        bulkDeleteBtn.disabled = true;
        bulkDeleteBtnText.textContent = 'Deleting...';
        bulkDeleteBtnSpinner.classList.remove('hidden');
        
        try {
            const response = await fetch(`/admin/cms/pages/bulk-delete`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    page_slugs: selectedPages
                })
            });
            
            const data = await response.json();
            
            if (response.ok) {
                showSuccess(data.message || 'Pages deleted successfully');
                closeBulkDeleteModal();
                selectedPages = [];
                updateBulkDeleteButton();
                loadPages();
            } else {
                showError(data.message || 'Failed to delete pages');
            }
        } catch (error) {
            console.error('Error deleting pages:', error);
            showError('An error occurred while deleting pages');
        } finally {
            bulkDeleteBtn.disabled = false;
            bulkDeleteBtnText.textContent = 'Delete Selected';
            bulkDeleteBtnSpinner.classList.add('hidden');
        }
    }

    // Global functions for inline event handlers
    window.editPage = editPage;
    window.deletePage = deletePage;
    window.changePage = changePage;
    window.updateSelectedPages = updateSelectedPages;
    window.duplicatePage = duplicatePage;
});
</script>
@endpush
