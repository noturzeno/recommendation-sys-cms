@extends('admin.layouts.app')

@section('title', 'Invite Banner Management')
@section('page-title', 'Invite Banner Management')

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

    /* Image preview styles */
    .image-preview {
        width: 100px;
        height: 60px;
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

    .promote-admin-page {
        color: rgba(0, 0, 0, 0.95);
    }

    .promote-soft-shadow {
        box-shadow: rgba(0, 0, 0, 0.04) 0px 4px 18px,
            rgba(0, 0, 0, 0.027) 0px 2.025px 7.84688px,
            rgba(0, 0, 0, 0.02) 0px 0.8px 2.925px,
            rgba(0, 0, 0, 0.01) 0px 0.175px 1.04062px;
    }
</style>

<div class="p-6 promote-admin-page">
<div id="invite-banner-content-root" class="max-w-7xl mx-auto space-y-6">
    <!-- Header Section -->
    <div class="bg-white rounded-xl border border-black/10 promote-soft-shadow">
        <div class="px-6 py-5 border-b border-black/10">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">Invite Banners</h2>
                    <p class="mt-1 text-sm text-[#615d59]">Manage promotional invite banners</p>
                </div>
                <div class="mt-4 sm:mt-0 flex items-center space-x-3">
                    <!-- Bulk Delete Button (hidden by default) -->
                    <button id="bulk-delete-btn"
                        class="hidden inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors duration-200"
                        style="display: none;">
                        <i class="fas fa-trash mr-2"></i>
                        <span id="bulk-delete-text">Delete Selected</span>
                    </button>

                    <button id="add-invite-banner-btn"
                        class="inline-flex items-center px-4 py-2.5 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab] focus:outline-none focus:ring-2 focus:ring-[#097fe8] focus:ring-offset-2 transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Add Invite Banner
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
                        <input type="text" id="search-input" placeholder="Search invite banners..."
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

                <!-- Clear Filters -->
                <button id="clear-filters"
                    class="px-4 py-2 text-[#615d59] border border-black/10 rounded-md bg-white hover:bg-[#f6f5f4] focus:outline-none focus:ring-2 focus:ring-[#097fe8] focus:ring-offset-2">
                    <i class="fas fa-times mr-2"></i>
                    Clear
                </button>
            </div>
        </div>
    </div>

    <!-- Invite Banners Table -->
    <div class="bg-white rounded-xl border border-black/10 promote-soft-shadow">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <label class="custom-checkbox">
                                    <input type="checkbox" id="select-all" aria-label="Select all invite banners">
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
                            Background Image</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Text</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Button Text</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            URL</th>
                        <th class="px-1 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-1 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Created</th>
                        <th class="px-10 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody id="invite-banners-table-body" class="bg-white divide-y divide-gray-200">
                    <!-- Invite banners will be loaded here via AJAX -->
                </tbody>
            </table>
        </div>

        <!-- Loading State -->
        <div id="loading-state" class="hidden text-center py-8">
            <div class="inline-flex items-center">
                <i class="fas fa-spinner fa-spin mr-2 text-primary"></i>
                <span class="text-gray-600">Loading invite banners...</span>
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="hidden text-center py-12">
            <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-image text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No invite banners found</h3>
            <p class="text-gray-600 mb-4">Get started by creating your first invite banner.</p>
            <button id="add-first-invite-banner"
                class="inline-flex items-center px-4 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab] focus:outline-none focus:ring-2 focus:ring-[#097fe8] focus:ring-offset-2">
                <i class="fas fa-plus mr-2"></i>
                Add Invite Banner
            </button>
        </div>
    </div>

    <!-- Pagination -->
    <div id="pagination-container" class="hidden">
        <!-- Pagination will be loaded here -->
    </div>
</div>
</div>

<!-- Add/Edit Invite Banner Modal -->
<div id="invite-banner-modal" class="admin-modal-overlay z-50 hidden">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="admin-system-card max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa]">
                <div class="flex items-center justify-between gap-3">
                    <h3 id="modal-title" class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Add Invite Banner</h3>
                    <button type="button" id="close-modal" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form id="invite-banner-form" class="p-6 space-y-6" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="invite-banner-id" name="id">

                <!-- Background Image -->
                <div>
                    <label for="background_image" class="block text-sm font-medium text-gray-700 mb-2">
                        Background Image
                    </label>
                    <input type="file" id="background_image" name="background_image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <input type="hidden" name="background_image_url" id="invite_banner_background_image_url" value="">
                    <p class="text-xs mt-1"><button type="button" id="invite_banner_lfm" class="text-[#0075de] font-semibold hover:underline">Choose from file manager</button></p>
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                    <!-- Image Preview -->
                    <div id="image-preview-container" class="mt-3 hidden">
                        <img id="image-preview" src="" alt="Image preview" class="max-w-full h-auto max-h-48 rounded-lg border border-gray-300">
                        <button type="button" id="remove-image" class="mt-2 text-sm text-red-600 hover:text-red-800">
                            <i class="fas fa-times mr-1"></i>Remove Image
                        </button>
                    </div>
                    <!-- Current Image Display (for edit mode) -->
                    <div id="current-image-container" class="mt-3 hidden">
                        <p class="text-sm text-gray-600 mb-2">Current Image:</p>
                        <img id="current-image" src="" alt="Current image" class="max-w-full h-auto max-h-48 rounded-lg border border-gray-300">
                        <input type="hidden" id="current-background-image" name="current_background_image">
                    </div>
                </div>

                <!-- Text Fields -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="text_en" class="block text-sm font-medium text-gray-700 mb-2">
                            Text (English)
                        </label>
                        <input type="text" id="text_en" name="text_en"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Enter text in English">
                        <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                    </div>

                    <div>
                        <label for="text_tc" class="block text-sm font-medium text-gray-700 mb-2">
                            Text (Traditional Chinese)
                        </label>
                        <input type="text" id="text_tc" name="text_tc"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Enter text in Traditional Chinese">
                        <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                    </div>
                </div>

                <!-- Button Text Fields -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="btntext_en" class="block text-sm font-medium text-gray-700 mb-2">
                            Button Text (English)
                        </label>
                        <input type="text" id="btntext_en" name="btntext_en"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Enter button text in English">
                        <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                    </div>

                    <div>
                        <label for="btntext_tc" class="block text-sm font-medium text-gray-700 mb-2">
                            Button Text (Traditional Chinese)
                        </label>
                        <input type="text" id="btntext_tc" name="btntext_tc"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Enter button text in Traditional Chinese">
                        <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                    </div>
                </div>

                <!-- URL -->
                <div>
                    <label for="url" class="block text-sm font-medium text-gray-700 mb-2">
                        URL
                    </label>
                    <input type="url" id="url" name="url"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="https://example.com">
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>

                <!-- Status -->
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                            class="rounded border-gray-300 text-primary focus:ring-blue-500">
                        <span class="ml-2 text-sm font-medium text-gray-700">Active</span>
                    </label>
                </div>
            </form>

            <div class="px-6 py-4 border-t border-black/10 bg-[#fafafa] flex justify-end gap-3">
                <button type="button" id="cancel-btn"
                    class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    Cancel
                </button>
                <button type="button" id="save-btn"
                    class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    <span id="save-btn-text">Save Invite Banner</span>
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
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Delete Invite Banner</h3>
                </div>
            </div>

            <div class="px-6 py-4 bg-white">
                <p class="text-sm font-medium text-[#615d59]">
                    Are you sure you want to delete this invite banner? This action cannot be undone.
                </p>
                <div id="delete-invite-banner-info" class="mt-3 p-3 bg-[#fafafa] border border-black/10 rounded-[8px]">
                    <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">
                        Invite Banner to delete:
                    </p>
                    <div id="delete-invite-banner-text" class="mt-1 text-sm font-medium text-[#615d59]"></div>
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
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Delete Selected Invite Banners</h3>
                </div>
            </div>

            <div class="px-6 py-4 bg-white">
                <p class="text-sm font-medium text-[#615d59]">
                    Are you sure you want to delete <span id="bulk-delete-count"
                        class="font-semibold text-red-600">0</span> selected invite banners? This action cannot be undone.
                </p>
                <div id="bulk-delete-invite-banners-info" class="mt-3 p-3 bg-[#fafafa] border border-black/10 rounded-[8px]">
                    <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">
                        Invite Banners to delete:
                    </p>
                    <ul id="bulk-delete-invite-banner-texts" class="mt-2 text-sm font-medium text-[#615d59] list-disc list-inside"></ul>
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
        // Global variables
        let inviteBanners = [];
        let currentPage = 1;
        let currentFilters = {};
        let selectedInviteBanners = [];
        let deleteInviteBannerId = null;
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
            selectedInviteBanners = [];
            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            bulkDeleteBtn.classList.add('hidden');
            bulkDeleteBtn.style.display = 'none';
            
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            updateBulkDeleteButton();
            loadInviteBanners();
            setupEventListeners();
        }

        function setupEventListeners() {
            document.getElementById('add-invite-banner-btn').addEventListener('click', openAddModal);
            document.getElementById('add-first-invite-banner').addEventListener('click', openAddModal);
            document.getElementById('close-modal').addEventListener('click', closeModal);
            document.getElementById('cancel-btn').addEventListener('click', closeModal);
            document.getElementById('save-btn').addEventListener('click', saveInviteBanner);
            document.getElementById('background_image').addEventListener('change', handleImagePreview);
            document.getElementById('remove-image').addEventListener('click', removeImagePreview);
            const invLfm = document.getElementById('invite_banner_lfm');
            if (invLfm && typeof window.openAdminLfmImagePicker === 'function') {
                invLfm.addEventListener('click', function () {
                    window.openAdminLfmImagePicker(function (url) {
                        const hid = document.getElementById('invite_banner_background_image_url');
                        const fileIn = document.getElementById('background_image');
                        const previewContainer = document.getElementById('image-preview-container');
                        const preview = document.getElementById('image-preview');
                        const currentImageContainer = document.getElementById('current-image-container');
                        if (hid) hid.value = url;
                        if (fileIn) fileIn.value = '';
                        if (currentImageContainer) currentImageContainer.classList.add('hidden');
                        if (preview && previewContainer) {
                            preview.src = url;
                            previewContainer.classList.remove('hidden');
                        }
                    });
                });
            }
            document.getElementById('cancel-delete').addEventListener('click', closeDeleteModal);
            document.getElementById('confirm-delete').addEventListener('click', confirmDelete);
            document.getElementById('bulk-delete-btn').addEventListener('click', openBulkDeleteModal);
            document.getElementById('cancel-bulk-delete').addEventListener('click', closeBulkDeleteModal);
            document.getElementById('confirm-bulk-delete').addEventListener('click', confirmBulkDelete);
            document.getElementById('search-input').addEventListener('input', debounce(applyFilters, 300));
            document.getElementById('status-filter').addEventListener('change', applyFilters);
            document.getElementById('clear-filters').addEventListener('click', clearFilters);
            document.getElementById('select-all').addEventListener('change', toggleSelectAll);

            document.getElementById('invite-banner-modal').addEventListener('click', function(e) {
                if (e.target === this) closeModal();
            });
            document.getElementById('delete-modal').addEventListener('click', function(e) {
                if (e.target === this) closeDeleteModal();
            });
        }

        function handleImagePreview(event) {
            const file = event.target.files[0];
            const previewContainer = document.getElementById('image-preview-container');
            const preview = document.getElementById('image-preview');
            const currentImageContainer = document.getElementById('current-image-container');
            
            if (file) {
                const hid = document.getElementById('invite_banner_background_image_url');
                if (hid) hid.value = '';
                currentImageContainer.classList.add('hidden');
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

        function removeImagePreview() {
            document.getElementById('background_image').value = '';
            const hid = document.getElementById('invite_banner_background_image_url');
            if (hid) hid.value = '';
            document.getElementById('image-preview-container').classList.add('hidden');
        }

        async function loadInviteBanners() {
            try {
                showLoading();
                const response = await fetch(`/admin/promote/invite-banners?${new URLSearchParams(currentFilters)}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                
                if (!response.ok) {
                    throw new Error('Failed to load invite banners');
                }
                
                const data = await response.json();
                inviteBanners = data.invite_banners.data || [];
                renderInviteBanners(inviteBanners);
                renderPagination(data.invite_banners);
                hideLoading();
            } catch (error) {
                console.error('Error loading invite banners:', error);
                showError('Failed to load invite banners');
                hideLoading();
            }
        }

        function renderInviteBanners(inviteBanners) {
            const tbody = document.getElementById('invite-banners-table-body');
            const emptyState = document.getElementById('empty-state');
            
            if (inviteBanners.length === 0) {
                tbody.innerHTML = '';
                emptyState.classList.remove('hidden');
                selectedInviteBanners = [];
                updateBulkDeleteButton();
                return;
            }
            
            emptyState.classList.add('hidden');
            
            tbody.innerHTML = inviteBanners.map(banner => `
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <label class="custom-checkbox">
                                <input type="checkbox" class="invite-banner-checkbox" value="${banner.id}" onchange="updateSelectedInviteBanners()">
                                <div class="checkbox-visual">
                                    <div class="checkbox-checkmark">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </td>
                    <td class="px-3 py-4 whitespace-nowrap">
                        ${banner.background_image ? 
                            `<img src="${banner.background_image.startsWith('http') ? banner.background_image : `/storage/${banner.background_image}`}" alt="Background" class="image-preview" onerror="this.style.display='none'">` : 
                            '<span class="text-gray-400 text-sm">No image</span>'
                        }
                    </td>
                    <td class="px-3 py-4">
                        <div>
                            ${banner.text_en ? `<div class="text-sm font-medium text-gray-900">${banner.text_en}</div>` : ''}
                            ${banner.text_tc ? `<div class="text-sm text-gray-500">${banner.text_tc}</div>` : ''}
                        </div>
                    </td>
                    <td class="px-3 py-4">
                        <div>
                            ${banner.btntext_en ? `<div class="text-sm font-medium text-gray-900">${banner.btntext_en}</div>` : ''}
                            ${banner.btntext_tc ? `<div class="text-sm text-gray-500">${banner.btntext_tc}</div>` : ''}
                        </div>
                    </td>
                    <td class="px-3 py-4 whitespace-nowrap">
                        ${banner.url ? `<a href="${banner.url}" target="_blank" class="text-blue-600 hover:underline text-sm">${banner.url.length > 30 ? banner.url.substring(0, 30) + '...' : banner.url}</a>` : '<span class="text-gray-400 text-sm">No URL</span>'}
                    </td>
                    <td class="px-1 py-4 whitespace-nowrap">
                        <span class="status-badge ${banner.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">
                            ${banner.is_active ? 'Active' : 'Inactive'}
                        </span>
                    </td>
                    <td class="px-1 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${new Date(banner.created_at).toLocaleDateString()}
                    </td>
                    <td class="px-1 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-center space-x-3">
                            <button onclick="editInviteBanner(${banner.id})" 
                                    class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200">
                                <i class="fas fa-edit mr-1"></i>
                                Edit
                            </button>
                            <button onclick="toggleInviteBannerStatus(${banner.id})"
                                    class="inline-flex items-center px-3 py-2 ${banner.is_active ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700'} text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-colors duration-200">
                                <i class="fas fa-toggle-${banner.is_active ? 'on' : 'off'} mr-1"></i>
                                ${banner.is_active ? 'Deactivate' : 'Activate'}
                            </button>
                            <button onclick="deleteInviteBanner(${banner.id})"
                                    class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors duration-200">
                                <i class="fas fa-trash mr-1"></i>
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function renderPagination(pagination) {
            const container = document.getElementById('pagination-container');
            if (!pagination || pagination.last_page <= 1) {
                container.classList.add('hidden');
                return;
            }

            container.classList.remove('hidden');
            container.innerHTML = pagination.links.map(link => {
                if (link.url === null) {
                    return `<span class="px-3 py-2 text-gray-400">${link.label}</span>`;
                }
                const isActive = link.active;
                return `<button onclick="changePage(${link.url.split('page=')[1] || 1})" 
                        class="px-3 py-2 ${isActive ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'} rounded-lg border border-gray-300">
                        ${link.label}
                    </button>`;
            }).join('');
        }

        function openAddModal() {
            document.getElementById('modal-title').textContent = 'Add Invite Banner';
            document.getElementById('invite-banner-form').reset();
            document.getElementById('invite-banner-id').value = '';
            document.getElementById('image-preview-container').classList.add('hidden');
            document.getElementById('current-image-container').classList.add('hidden');
            document.getElementById('is_active').checked = true;
            lockBodyScroll();
            document.getElementById('invite-banner-modal').classList.remove('hidden');
        }

        async function editInviteBanner(id) {
            try {
                const response = await fetch(`/admin/promote/invite-banners/${id}/edit`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Failed to load invite banner');
                }

                const data = await response.json();
                const banner = data.invite_banner;

                document.getElementById('modal-title').textContent = 'Edit Invite Banner';
                document.getElementById('invite-banner-id').value = banner.id;
                document.getElementById('text_en').value = banner.text_en || '';
                document.getElementById('text_tc').value = banner.text_tc || '';
                document.getElementById('btntext_en').value = banner.btntext_en || '';
                document.getElementById('btntext_tc').value = banner.btntext_tc || '';
                document.getElementById('url').value = banner.url || '';
                document.getElementById('is_active').checked = banner.is_active;

                if (banner.background_image) {
                    const imageUrl = banner.background_image.startsWith('http') ? banner.background_image : `/storage/${banner.background_image}`;
                    document.getElementById('current-image').src = imageUrl;
                    document.getElementById('current-background-image').value = banner.background_image;
                    document.getElementById('current-image-container').classList.remove('hidden');
                    document.getElementById('image-preview-container').classList.add('hidden');
                } else {
                    document.getElementById('current-image-container').classList.add('hidden');
                }

                lockBodyScroll();
                document.getElementById('invite-banner-modal').classList.remove('hidden');
            } catch (error) {
                console.error('Error loading invite banner:', error);
                showError('Failed to load invite banner');
            }
        }

        function closeModal() {
            document.getElementById('invite-banner-modal').classList.add('hidden');
            unlockBodyScroll();
        }

        async function saveInviteBanner() {
            const form = document.getElementById('invite-banner-form');
            const formData = new FormData(form);
            const id = document.getElementById('invite-banner-id').value;
            // Use POST route for updates to handle file uploads properly
            const url = id ? `/admin/promote/invite-banners/${id}/update` : '/admin/promote/invite-banners';

            const saveBtn = document.getElementById('save-btn');
            const saveBtnText = document.getElementById('save-btn-text');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');

            saveBtn.disabled = true;
            saveBtnText.textContent = 'Saving...';
            saveBtnSpinner.classList.remove('hidden');

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok) {
                    showSuccess(data.message);
                    closeModal();
                    loadInviteBanners();
                } else {
                    if (data.errors) {
                        displayErrors(data.errors);
                    } else {
                        showError(data.message || 'Failed to save invite banner');
                    }
                }
            } catch (error) {
                console.error('Error saving invite banner:', error);
                showError('An error occurred while saving invite banner');
            } finally {
                saveBtn.disabled = false;
                saveBtnText.textContent = 'Save Invite Banner';
                saveBtnSpinner.classList.add('hidden');
            }
        }

        function displayErrors(errors) {
            Object.keys(errors).forEach(field => {
                const input = document.querySelector(`[name="${field}"]`);
                if (input) {
                    const errorDiv = input.parentElement.querySelector('.error-message');
                    if (errorDiv) {
                        errorDiv.textContent = errors[field][0];
                        errorDiv.classList.remove('hidden');
                    }
                }
            });
        }

        function openDeleteModal(id) {
            const banner = inviteBanners.find(b => b.id == id);
            if (banner) {
                document.getElementById('delete-invite-banner-text').textContent = banner.text_en || banner.text_tc || 'Invite Banner';
            }
            deleteInviteBannerId = id;
            lockBodyScroll();
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            unlockBodyScroll();
            deleteInviteBannerId = null;
        }

        async function confirmDelete() {
            if (!deleteInviteBannerId) return;

            const deleteBtn = document.getElementById('confirm-delete');
            const deleteBtnText = document.getElementById('delete-btn-text');
            const deleteBtnSpinner = document.getElementById('delete-btn-spinner');

            deleteBtn.disabled = true;
            deleteBtnText.textContent = 'Deleting...';
            deleteBtnSpinner.classList.remove('hidden');

            try {
                const response = await fetch(`/admin/promote/invite-banners/${deleteInviteBannerId}`, {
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
                    loadInviteBanners();
                } else {
                    showError(data.message || 'Failed to delete invite banner');
                }
            } catch (error) {
                console.error('Error deleting invite banner:', error);
                showError('An error occurred while deleting invite banner');
            } finally {
                deleteBtn.disabled = false;
                deleteBtnText.textContent = 'Delete';
                deleteBtnSpinner.classList.add('hidden');
            }
        }

        async function toggleInviteBannerStatus(id) {
            try {
                const response = await fetch(`/admin/promote/invite-banners/${id}/toggle-status`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    showSuccess(data.message);
                    loadInviteBanners();
                } else {
                    showError(data.message || 'Failed to toggle invite banner status');
                }
            } catch (error) {
                console.error('Error toggling invite banner status:', error);
                showError('An error occurred while toggling invite banner status');
            }
        }

        function toggleSelectAll() {
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.invite-banner-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
            updateSelectedInviteBanners();
        }

        function updateSelectedInviteBanners() {
            selectedInviteBanners = Array.from(document.querySelectorAll('.invite-banner-checkbox:checked'))
                .map(cb => parseInt(cb.value));
            updateBulkDeleteButton();
        }

        function updateBulkDeleteButton() {
            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            const bulkDeleteText = document.getElementById('bulk-delete-text');
            const selectAll = document.getElementById('select-all');
            const totalCheckboxes = document.querySelectorAll('.invite-banner-checkbox').length;
            
            bulkDeleteBtn.classList.add('hidden');
            bulkDeleteBtn.style.display = 'none';
            
            if (selectedInviteBanners.length > 0) {
                bulkDeleteBtn.classList.remove('hidden');
                bulkDeleteBtn.style.display = 'inline-flex';
                bulkDeleteText.textContent = `Delete Selected (${selectedInviteBanners.length})`;
            }
            
            if (totalCheckboxes > 0) {
                selectAll.checked = selectedInviteBanners.length === totalCheckboxes;
            } else {
                selectAll.checked = false;
            }
        }

        function openBulkDeleteModal() {
            if (selectedInviteBanners.length === 0) {
                showError('Please select invite banners to delete');
                return;
            }
            
            document.getElementById('bulk-delete-count').textContent = selectedInviteBanners.length;
            
            const selectedBannerTexts = selectedInviteBanners.map(id => {
                const banner = inviteBanners.find(b => b.id == id);
                if (!banner) return 'Unknown Invite Banner';
                return banner.text_en || banner.text_tc || 'Invite Banner';
            });
            
            const bannerTextsList = document.getElementById('bulk-delete-invite-banner-texts');
            bannerTextsList.innerHTML = selectedBannerTexts.map(text => `<li>${text}</li>`).join('');
            
            lockBodyScroll();
            document.getElementById('bulk-delete-modal').classList.remove('hidden');
        }

        function closeBulkDeleteModal() {
            document.getElementById('bulk-delete-modal').classList.add('hidden');
            unlockBodyScroll();
        }

        async function confirmBulkDelete() {
            if (selectedInviteBanners.length === 0) {
                showError('No invite banners selected');
                return;
            }
            
            const bulkDeleteBtn = document.getElementById('confirm-bulk-delete');
            const bulkDeleteBtnText = document.getElementById('bulk-delete-btn-text');
            const bulkDeleteBtnSpinner = document.getElementById('bulk-delete-btn-spinner');
            
            bulkDeleteBtn.disabled = true;
            bulkDeleteBtnText.textContent = 'Deleting...';
            bulkDeleteBtnSpinner.classList.remove('hidden');
            
            try {
                const response = await fetch(`/admin/promote/invite-banners/bulk-delete`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        invite_banner_ids: selectedInviteBanners
                    })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showSuccess(data.message);
                    closeBulkDeleteModal();
                    selectedInviteBanners = [];
                    updateBulkDeleteButton();
                    loadInviteBanners();
                } else {
                    showError(data.message || 'Failed to delete invite banners');
                }
            } catch (error) {
                console.error('Error deleting invite banners:', error);
                showError('An error occurred while deleting invite banners');
            } finally {
                bulkDeleteBtn.disabled = false;
                bulkDeleteBtnText.textContent = 'Delete Selected';
                bulkDeleteBtnSpinner.classList.add('hidden');
            }
        }

        function applyFilters() {
            currentFilters = {
                search: document.getElementById('search-input').value,
                status: document.getElementById('status-filter').value
            };
            currentPage = 1;
            loadInviteBanners();
        }

        function clearFilters() {
            document.getElementById('search-input').value = '';
            document.getElementById('status-filter').value = '';
            currentFilters = {};
            currentPage = 1;
            loadInviteBanners();
        }

        function changePage(page) {
            currentPage = page;
            loadInviteBanners();
        }

        function showLoading() {
            document.getElementById('loading-state').classList.remove('hidden');
        }

        function hideLoading() {
            document.getElementById('loading-state').classList.add('hidden');
        }

        function showSuccess(message) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: message,
                timer: 2000,
                showConfirmButton: false
            });
        }

        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
                timer: 3000,
                showConfirmButton: false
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

        // Global functions for inline event handlers
        window.editInviteBanner = editInviteBanner;
        window.deleteInviteBanner = openDeleteModal;
        window.toggleInviteBannerStatus = toggleInviteBannerStatus;
        window.changePage = changePage;
        window.updateSelectedInviteBanners = updateSelectedInviteBanners;
    });
</script>
@endpush

