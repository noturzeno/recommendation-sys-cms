@extends('admin.layouts.app')

@section('title', 'Role Management')
@section('page-title', 'Role Management')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Role Management</h1>
            <p class="mt-1 text-sm text-gray-600">Manage user roles and their permissions</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <button onclick="window.location.href='{{ route('admin.system.permissions.index') }}'" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-shield-alt mr-2"></i>
                Permissions Overview
            </button>
            <button onclick="window.location.href='{{ route('admin.system.roles.create') }}'" 
                    class="inline-flex items-center px-4 py-2 bg-[#0075de] border border-transparent rounded-lg text-sm font-medium text-white hover:bg-[#005bab]">
                <i class="fas fa-plus mr-2"></i>
                Create Role
            </button>
        </div>
    </div>

    <!-- Roles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($roles as $role)
        <div class="admin-system-card p-6 transition-shadow hover:shadow-[0px_7px_15px_rgba(0,0,0,0.02),0px_14px_28px_rgba(0,0,0,0.04)]">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-[#f2f9ff] rounded-lg flex items-center justify-center">
                        <i class="fas fa-user-shield text-primary"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ ucfirst($role->name) }}</h3>
                        <p class="text-sm text-gray-500">{{ $role->users_count }} users</p>
                    </div>
                </div>
                <div class="flex space-x-1">
                    <button onclick="window.location.href='{{ route('admin.system.roles.show', $role) }}'" 
                            class="p-1 text-gray-400 hover:text-primary" title="View">
                        <i class="fas fa-eye text-sm"></i>
                    </button>
                    <button onclick="window.location.href='{{ route('admin.system.roles.edit', $role) }}'" 
                            class="p-1 text-gray-400 hover:text-green-600" title="Edit">
                        <i class="fas fa-edit text-sm"></i>
                    </button>
                    @if(!in_array($role->name, ['admin', 'super-admin']))
                    <button onclick="deleteRole({{ $role->id }})" 
                            class="p-1 text-gray-400 hover:text-red-600" title="Delete">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                    @endif
                </div>
            </div>

            @if($role->description)
            <p class="text-sm text-gray-600 mb-4">{{ $role->description }}</p>
            @endif

            <!-- Permissions -->
            <div class="space-y-2">
                <h4 class="text-sm font-medium text-gray-900">Permissions:</h4>
                <div class="flex flex-wrap gap-1">
                    @forelse($role->permissions->take(3) as $permission)
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        {{ $permission->name }}
                    </span>
                    @empty
                    <span class="text-xs text-gray-500">No permissions assigned</span>
                    @endforelse
                    @if($role->permissions->count() > 3)
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        +{{ $role->permissions->count() - 3 }} more
                    </span>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex space-x-2">
                    <button onclick="window.location.href='{{ route('admin.system.roles.users', $role->name) }}'" 
                            class="flex-1 text-sm text-primary hover:text-[#097fe8] font-medium">
                        <i class="fas fa-users mr-1"></i>
                        View Users
                    </button>
                    <button onclick="window.location.href='{{ route('admin.system.roles.assign') }}'" 
                            class="flex-1 text-sm text-green-600 hover:text-green-800 font-medium">
                        <i class="fas fa-user -plus mr-1"></i>
                        Assign Role
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="text-center py-12">
                <i class="fas fa-user-shield text-gray-300 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No roles found</h3>
                <p class="text-gray-500 mb-4">Get started by creating your first role.</p>
                <button onclick="window.location.href='{{ route('admin.system.roles.create') }}'" 
                        class="inline-flex items-center px-4 py-2 bg-[#0075de] border border-transparent rounded-lg text-sm font-medium text-white hover:bg-[#005bab]">
                    <i class="fas fa-plus mr-2"></i>
                    Create Role
                </button>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Delete Role Modal -->
<div id="deleteRoleModal" class="admin-modal-overlay overflow-y-auto h-full w-full hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="admin-system-card w-full max-w-md p-6 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-50 border border-red-200/80">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight mt-3">Delete Role</h3>
            <p class="text-sm font-medium text-[#615d59] mt-2 px-2">
                Are you sure you want to delete this role? This action cannot be undone.
            </p>
            <div class="flex justify-center gap-3 mt-6">
                <button type="button" onclick="closeDeleteModal()" 
                        class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteRole()" 
                        class="px-4 py-2.5 text-sm font-semibold text-white bg-red-600 border border-transparent rounded-[8px] hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let roleToDelete = null;

function deleteRole(roleId) {
    roleToDelete = roleId;
    document.getElementById('deleteRoleModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteRoleModal').classList.add('hidden');
    roleToDelete = null;
}

function confirmDeleteRole() {
    if (roleToDelete) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/system/roles/${roleToDelete}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
