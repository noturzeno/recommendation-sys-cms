@extends('admin.layouts.app')

@section('title', 'CMS Templates')
@section('page-title', 'CMS Templates')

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
                <h1 class="text-2xl font-bold text-gray-900">CMS Templates</h1>
                <p class="text-gray-600 mt-1">Manage and monitor all CMS templates in the system</p>
            </div>
            <div class="flex space-x-3">
                <button id="add-template-btn" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white text-sm font-medium rounded-lg hover:from-orange-600 hover:to-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i>Add Template
                </button>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-white rounded-lg shadow-sm border border-grey-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="mt-1 text-sm text-gray-600">Find the perfect templates</p>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="px-6 py-4 border-b border-gray-200 bg-white">
            <div class="flex flex-col sm:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" id="search-input" placeholder="Search templates by name..."
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-purple-100 focus:border-purple-300 transition-all duration-300 text-gray-700 placeholder-gray-400 bg-white shadow-sm hover:shadow-md font-medium">
                        <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Templates Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Blocks</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pages</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="px-10 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="templates-table-body" class="bg-white divide-y divide-gray-200">
                    @forelse($templates as $template)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $template->name }}</div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-sm text-gray-600">{{ Str::limit($template->description ?? 'N/A', 50) }}</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">{{ $template->blocks_count ?? 0 }}</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">{{ $template->pages_count ?? 0 }}</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">{{ $template->created_at->format('M d, Y') }}</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.cms.templates.builder', $template) }}" 
                                    class="inline-flex items-center justify-center w-9 h-9" 
                                    title="Open Builder">
                                    <img src="/assets/admin/images/builder/builder_icon.png" alt="Builder">
                                </a>
                                <button onclick="editTemplate('{{ $template->slug }}')" 
                                    class="inline-flex items-center justify-center w-9 h-9 text-gray-600 bg-transparent border border-gray-300 rounded-md hover:bg-gray-50 hover:border-gray-400 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 transition-all duration-150 ease-in-out" 
                                    title="Edit Template">
                                    <i class="fas fa-edit text-xs"></i>
                                </button>
                                <button onclick="deleteTemplate('{{ $template->slug }}')" 
                                    class="inline-flex items-center justify-center w-9 h-9 text-red-500 bg-transparent border border-gray-300 rounded-md hover:bg-gray-50 hover:border-gray-400 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 transition-all duration-150 ease-in-out" 
                                    title="Delete Template">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            No templates found. <button onclick="document.getElementById('add-template-btn').click()" class="text-blue-600 hover:text-blue-900 underline">Create your first template</button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $templates->links() }}
        </div>
    </div>
</div>

<!-- Add/Edit Template Modal -->
<div id="template-modal" class="admin-modal-overlay z-50 hidden">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="admin-system-card max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa]">
                <div class="flex items-center justify-between gap-3">
                    <h3 id="modal-title" class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Add Template</h3>
                    <button type="button" id="close-modal" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form id="template-form" class="p-6 space-y-6">
                @csrf
                <input type="hidden" id="template-id" name="id">
                <input type="hidden" id="template-slug" name="slug_value">

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        placeholder="Enter template name" required>
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea id="description" name="description" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                        placeholder="Enter template description"></textarea>
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
            </form>

            <div class="px-6 py-4 border-t border-black/10 bg-[#fafafa] flex justify-end gap-3">
                <button type="button" id="cancel-btn"
                    class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    Cancel
                </button>
                <button type="button" id="save-btn"
                    class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    <span id="save-btn-text">Save Template</span>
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
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Delete Template</h3>
                </div>
            </div>

            <div class="px-6 py-4 bg-white">
                <p class="text-sm font-medium text-[#615d59]">
                    Are you sure you want to delete this template? This action cannot be undone.
                </p>
                <div id="delete-template-info" class="mt-3 p-3 bg-[#fafafa] border border-black/10 rounded-[8px]">
                    <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">
                        Template to delete:
                    </p>
                    <div id="delete-template-name" class="mt-1 text-sm font-medium text-[#615d59]"></div>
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
        let templates = [];
        let deleteTemplateSlug = null;
        let scrollPosition = 0;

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
            // Ensure spinner is hidden on page load
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            setupEventListeners();
        }

        function setupEventListeners() {
            // Add template button
            document.getElementById('add-template-btn').addEventListener('click', openAddModal);

            // Modal controls
            document.getElementById('close-modal').addEventListener('click', closeModal);
            document.getElementById('cancel-btn').addEventListener('click', closeModal);
            document.getElementById('save-btn').addEventListener('click', saveTemplate);

            // Delete modal controls
            document.getElementById('cancel-delete').addEventListener('click', closeDeleteModal);
            document.getElementById('confirm-delete').addEventListener('click', confirmDelete);


            // Close modals on outside click
            document.getElementById('template-modal').addEventListener('click', function(e) {
                if (e.target === this) closeModal();
            });
            document.getElementById('delete-modal').addEventListener('click', function(e) {
                if (e.target === this) closeDeleteModal();
            });
        }

        // Modal functions
        function openAddModal() {
            document.getElementById('modal-title').textContent = 'Add Template';
            document.getElementById('save-btn-text').textContent = 'Save Template';
            document.getElementById('template-form').reset();
            document.getElementById('template-id').value = '';
            document.getElementById('template-slug').value = '';
            clearFormErrors();
            
            // Reset spinner state
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            lockBodyScroll();
            document.getElementById('template-modal').classList.remove('hidden');
        }

        function openEditModal(template) {
            document.getElementById('modal-title').textContent = 'Edit Template';
            document.getElementById('save-btn-text').textContent = 'Update Template';
            
            // Populate form with template data
            document.getElementById('template-id').value = template.id;
            document.getElementById('template-slug').value = template.slug || '';
            document.getElementById('name').value = template.name || '';
            document.getElementById('description').value = template.description || '';
            
            clearFormErrors();
            
            // Reset spinner state
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            lockBodyScroll();
            document.getElementById('template-modal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('template-modal').classList.add('hidden');
            clearFormErrors();
            
            // Reset spinner state when closing modal
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            unlockBodyScroll();
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            deleteTemplateSlug = null;
            unlockBodyScroll();
        }

        // Save template
        async function saveTemplate() {
            const form = document.getElementById('template-form');
            const formData = new FormData(form);
            const templateId = document.getElementById('template-id').value;
            const templateSlug = document.getElementById('template-slug').value;
            
            const saveBtn = document.getElementById('save-btn');
            const saveBtnText = document.getElementById('save-btn-text');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            
            // Show loading state
            saveBtn.disabled = true;
            saveBtnText.textContent = templateId ? 'Updating...' : 'Saving...';
            saveBtnSpinner.classList.remove('hidden');
            
            try {
                clearFormErrors();
                
                // Use slug for update URLs, ID for create
                const url = templateId && templateSlug ? 
                    `/admin/cms/templates/${templateSlug}` : 
                    `/admin/cms/templates`;
                
                const method = templateId ? 'PUT' : 'POST';
                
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
                    showSuccess(data.message || 'Template saved successfully');
                    closeModal();
                    // If creating, redirect to builder
                    if (!templateId && data.template) {
                        window.location.href = `/admin/cms/templates/${data.template.slug}/builder`;
                    } else {
                        window.location.reload();
                    }
                } else {
                    if (data.errors) {
                        displayFormErrors(data.errors);
                    } else {
                        showError(data.message || 'An error occurred');
                    }
                }
            } catch (error) {
                console.error('Error saving template:', error);
                showError('An error occurred while saving the template');
            } finally {
                // Hide loading state
                saveBtn.disabled = false;
                saveBtnText.textContent = templateId ? 'Update Template' : 'Save Template';
                saveBtnSpinner.classList.add('hidden');
            }
        }

        // Delete template
        async function deleteTemplate(slug) {
            deleteTemplateSlug = slug;
            
            // Find the template name from the table
            const row = document.querySelector(`button[onclick="deleteTemplate('${slug}')"]`)?.closest('tr');
            let templateName = 'Unknown Template';
            
            if (row) {
                const nameCell = row.querySelector('td:first-child .text-sm');
                if (nameCell) {
                    templateName = nameCell.textContent.trim();
                }
            }
            
            // Update the modal with template name
            document.getElementById('delete-template-name').textContent = templateName;
            
            lockBodyScroll();
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        async function confirmDelete() {
            if (!deleteTemplateSlug) return;
            
            const deleteBtn = document.getElementById('confirm-delete');
            const deleteBtnText = document.getElementById('delete-btn-text');
            const deleteBtnSpinner = document.getElementById('delete-btn-spinner');
            
            deleteBtn.disabled = true;
            deleteBtnText.textContent = 'Deleting...';
            deleteBtnSpinner.classList.remove('hidden');
            
            try {
                const response = await fetch(`/admin/cms/templates/${deleteTemplateSlug}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showSuccess(data.message || 'Template deleted successfully');
                    closeDeleteModal();
                    window.location.reload();
                } else {
                    showError(data.message || 'Failed to delete template');
                }
            } catch (error) {
                console.error('Error deleting template:', error);
                showError('An error occurred while deleting the template');
            } finally {
                deleteBtn.disabled = false;
                deleteBtnText.textContent = 'Delete';
                deleteBtnSpinner.classList.add('hidden');
            }
        }

        // Edit template
        async function editTemplate(slug) {
            // Ensure spinner is hidden before making the request
            const saveBtn = document.getElementById('save-btn');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            saveBtn.disabled = false;
            saveBtnSpinner.classList.add('hidden');
            
            try {
                const response = await fetch(`/admin/cms/templates/${slug}/edit`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    openEditModal(data.template);
                } else {
                    const errorData = await response.json();
                    showError(errorData.message || 'Failed to load template data');
                }
            } catch (error) {
                console.error('Error loading template:', error);
                showError('An error occurred while loading template data');
            }
        }

        // Search functionality
        document.getElementById('search-input')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#templates-table-body tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Utility functions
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

        // Global functions for inline event handlers
        window.editTemplate = editTemplate;
        window.deleteTemplate = deleteTemplate;
    });
</script>
@endpush

