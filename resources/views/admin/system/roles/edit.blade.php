@extends('admin.layouts.app')

@section('title', 'Edit Role')
@section('page-title', 'Edit Role')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Role: {{ ucfirst($role->name) }}</h1>
            <p class="mt-1 text-sm text-gray-600">Modify role permissions and settings</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <button onclick="window.location.href='{{ route('admin.system.roles.show', $role) }}'" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-eye mr-2"></i>
                View Role
            </button>
            <button onclick="window.location.href='{{ route('admin.system.roles.index') }}'" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Roles
            </button>
        </div>
    </div>

    <!-- Edit Role Form -->
    <div class="admin-system-card">
        <div class="admin-system-card-header px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Role Information</h3>
        </div>

        <form method="POST" action="{{ route('admin.system.roles.update', $role) }}" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Role Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Role Name <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', $role->name) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#097fe8] focus:border-transparent @error('name') border-red-500 @enderror"
                       placeholder="e.g., content-manager, support-agent"
                       required>
                @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Use lowercase letters, numbers, hyphens, and underscores only</p>
            </div>

            <!-- Role Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#097fe8] focus:border-transparent @error('description') border-red-500 @enderror"
                          placeholder="Describe the role's responsibilities and purpose">{{ old('description', $role->description) }}</textarea>
                @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Role Info -->
            <div class="bg-[#f2f9ff] border border-[#0075de]/30 rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-primary mr-2"></i>
                    <div>
                        <h4 class="text-sm font-medium text-[#31302e]">Role Statistics</h4>
                        <p class="text-sm text-[#005bab]">
                            This role is currently assigned to <strong>{{ $role->users_count }}</strong> users 
                            and has <strong>{{ $role->permissions->count() }}</strong> permissions.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Permissions -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <label class="block text-sm font-medium text-gray-700">
                        Permissions <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-3">
                        <button type="button" 
                                id="expand-all-modules"
                                class="text-xs text-[#0075de] hover:text-[#097fe8] font-medium">
                            Expand All
                        </button>
                        <button type="button" 
                                id="collapse-all-modules"
                                class="text-xs text-gray-600 hover:text-gray-800 font-medium">
                            Collapse All
                        </button>
                    </div>
                </div>

                <!-- Search Box -->
                <div class="mb-4">
                    <input type="text" 
                           id="permission-search"
                           placeholder="Search permissions..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#097fe8] focus:border-transparent">
                </div>

                <!-- Permissions by Module -->
                <div class="space-y-4" id="permissions-container">
                    @foreach($permissionsByModule as $moduleName => $modulePermissions)
                    <div class="permission-module border border-gray-200 rounded-lg overflow-hidden" data-module="{{ strtolower($moduleName) }}">
                        <!-- Module Header -->
                        <div class="module-header bg-gray-50 px-4 py-3 cursor-pointer hover:bg-gray-100 transition-colors" 
                             data-module-toggle="{{ strtolower(str_replace(' ', '-', $moduleName)) }}">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform rotate-180" 
                                       id="icon-{{ strtolower(str_replace(' ', '-', $moduleName)) }}"></i>
                                    <h4 class="text-sm font-semibold text-gray-900">{{ $moduleName }}</h4>
                                    <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                                        {{ count($modulePermissions) }} permission{{ count($modulePermissions) !== 1 ? 's' : '' }}
                                    </span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button type="button" 
                                            class="module-select-all text-xs text-[#0075de] hover:text-[#097fe8] font-medium"
                                            data-module="{{ strtolower(str_replace(' ', '-', $moduleName)) }}">
                                        Select All
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Module Permissions -->
                        <div class="module-content px-4 py-4 bg-white" 
                             id="content-{{ strtolower(str_replace(' ', '-', $moduleName)) }}">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                @foreach($modulePermissions as $permission)
                                <label class="permission-item flex items-start space-x-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'bg-[#f2f9ff] border-[#0075de]/30' : '' }}"
                                       data-permission-name="{{ strtolower($permission->name) }}">
                                    <input type="checkbox" 
                                           name="permissions[]" 
                                           value="{{ $permission->name }}"
                                           {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                           class="mt-1 h-4 w-4 text-primary focus:ring-[#097fe8] border-gray-300 rounded permission-checkbox">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 permission-name">{{ $permission->name }}</p>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- No Results Message -->
                <div id="no-results" class="hidden text-center py-8 text-gray-500">
                    <i class="fas fa-search text-3xl mb-2"></i>
                    <p>No permissions found matching your search.</p>
                </div>
                
                @error('permissions')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <button type="button" 
                        onclick="window.location.href='{{ route('admin.system.roles.index') }}'"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-[#0075de] border border-transparent rounded-lg text-sm font-medium text-white hover:bg-[#005bab] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                    <i class="fas fa-save mr-2"></i>
                    Update Role
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update select all button text based on checked state
    function updateSelectAllButtons() {
        document.querySelectorAll('.permission-module').forEach(module => {
            const checkboxes = module.querySelectorAll('.permission-checkbox');
            const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
            const selectAllBtn = module.querySelector('.module-select-all');
            
            if (checkedCount === 0) {
                selectAllBtn.textContent = 'Select All';
            } else if (checkedCount === checkboxes.length) {
                selectAllBtn.textContent = 'Deselect All';
            } else {
                selectAllBtn.textContent = `Select All (${checkedCount}/${checkboxes.length})`;
            }
        });
    }

    // Module toggle functionality
    document.querySelectorAll('.module-header').forEach(header => {
        header.addEventListener('click', function() {
            const moduleId = this.getAttribute('data-module-toggle');
            const content = document.getElementById('content-' + moduleId);
            const icon = document.getElementById('icon-' + moduleId);
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.classList.add('rotate-180');
            } else {
                content.classList.add('hidden');
                icon.classList.remove('rotate-180');
            }
        });
    });

    // Select all for a module
    document.querySelectorAll('.module-select-all').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const module = this.closest('.permission-module');
            const checkboxes = module.querySelectorAll('.permission-checkbox');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            
            checkboxes.forEach(cb => {
                cb.checked = !allChecked;
            });
            
            updateSelectAllButtons();
        });
    });

    // Expand/Collapse All
    document.getElementById('expand-all-modules').addEventListener('click', function() {
        document.querySelectorAll('.module-content').forEach(content => {
            content.classList.remove('hidden');
        });
        document.querySelectorAll('[id^="icon-"]').forEach(icon => {
            icon.classList.add('rotate-180');
        });
    });

    document.getElementById('collapse-all-modules').addEventListener('click', function() {
        document.querySelectorAll('.module-content').forEach(content => {
            content.classList.add('hidden');
        });
        document.querySelectorAll('[id^="icon-"]').forEach(icon => {
            icon.classList.remove('rotate-180');
        });
    });

    // Search functionality
    const searchInput = document.getElementById('permission-search');
    const permissionsContainer = document.getElementById('permissions-container');
    const noResults = document.getElementById('no-results');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        let hasVisibleItems = false;

        if (searchTerm === '') {
            // Show all modules and permissions (expanded by default)
            document.querySelectorAll('.permission-module').forEach(module => {
                module.style.display = '';
                const content = module.querySelector('.module-content');
                content.classList.remove('hidden');
                module.querySelector('[id^="icon-"]').classList.add('rotate-180');
            });
            document.querySelectorAll('.permission-item').forEach(item => {
                item.style.display = '';
            });
            permissionsContainer.style.display = '';
            noResults.classList.add('hidden');
            return;
        }

        // Search through permissions
        document.querySelectorAll('.permission-item').forEach(item => {
            const permissionName = item.getAttribute('data-permission-name');
            if (permissionName.includes(searchTerm)) {
                item.style.display = '';
                hasVisibleItems = true;
                
                // Show parent module and expand it
                const module = item.closest('.permission-module');
                module.style.display = '';
                const moduleId = module.getAttribute('data-module');
                const content = module.querySelector('.module-content');
                const icon = module.querySelector('[id^="icon-"]');
                
                if (content.classList.contains('hidden')) {
                    content.classList.remove('hidden');
                    icon.classList.add('rotate-180');
                }
            } else {
                item.style.display = 'none';
            }
        });

        // Hide modules with no visible permissions
        document.querySelectorAll('.permission-module').forEach(module => {
            const visibleItems = module.querySelectorAll('.permission-item:not([style*="display: none"])');
            if (visibleItems.length === 0) {
                module.style.display = 'none';
            }
        });

        // Show/hide no results message
        if (hasVisibleItems) {
            permissionsContainer.style.display = '';
            noResults.classList.add('hidden');
        } else {
            permissionsContainer.style.display = 'none';
            noResults.classList.remove('hidden');
        }
    });

    // Update select all buttons when checkboxes change
    document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectAllButtons);
    });

    // Initial update
    updateSelectAllButtons();
});
</script>
@endpush
