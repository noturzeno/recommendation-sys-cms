@extends('admin.layouts.app')

@section('title', 'Role Details')
@section('page-title', 'Role Details')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ ucfirst($role->name) }} Role</h1>
            <p class="mt-1 text-sm text-gray-600">Role details and permissions overview</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <button onclick="window.location.href='{{ route('admin.system.roles.edit', $role) }}'" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-edit mr-2"></i>
                Edit Role
            </button>
            <button onclick="window.location.href='{{ route('admin.system.roles.index') }}'" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Roles
            </button>
        </div>
    </div>

    <!-- Role Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Role Information -->
        <div class="lg:col-span-2 admin-system-card">
            <div class="admin-system-card-header px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">Role Information</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Role Name</label>
                    <p class="text-lg font-semibold text-gray-900">{{ ucfirst($role->name) }}</p>
                </div>
                
                @if($role->description)
                <div>
                    <label class="text-sm font-medium text-gray-500">Description</label>
                    <p class="text-gray-900">{{ $role->description }}</p>
                </div>
                @endif
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Users Count</label>
                        <p class="text-2xl font-bold text-primary">{{ $role->users_count }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Permissions Count</label>
                        <p class="text-2xl font-bold text-green-600">{{ $role->permissions->count() }}</p>
                    </div>
                </div>
                
                <div>
                    <label class="text-sm font-medium text-gray-500">Created</label>
                    <p class="text-gray-900">{{ $role->created_at->format('M d, Y \a\t g:i A') }}</p>
                </div>
                
                <div>
                    <label class="text-sm font-medium text-gray-500">Last Updated</label>
                    <p class="text-gray-900">{{ $role->updated_at->format('M d, Y \a\t g:i A') }}</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="admin-system-card">
            <div class="admin-system-card-header px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
            </div>
            <div class="p-6 space-y-3">
                <button onclick="window.location.href='{{ route('admin.system.roles.users', $role->name) }}'" 
                        class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <i class="fas fa-users mr-2"></i>
                    View Users ({{ $role->users_count }})
                </button>
                
                <button onclick="window.location.href='{{ route('admin.system.roles.assign') }}'" 
                        class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <i class="fas fa-user -plus mr-2"></i>
                    Assign Role
                </button>
                
                <button onclick="window.location.href='{{ route('admin.system.roles.edit', $role) }}'" 
                        class="w-full flex items-center justify-center px-4 py-2 bg-[#0075de] border border-transparent rounded-lg text-sm font-medium text-white hover:bg-[#005bab]">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Permissions
                </button>
                
                @if(!in_array($role->name, ['admin', 'super-admin']))
                <button onclick="deleteRole({{ $role->id }})" 
                        class="w-full flex items-center justify-center px-4 py-2 border border-red-300 rounded-lg text-sm font-medium text-red-700 bg-white hover:bg-red-50">
                    <i class="fas fa-trash mr-2"></i>
                    Delete Role
                </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Permissions -->
    <div class="admin-system-card">
        <div class="admin-system-card-header px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Assigned Permissions</h3>
            <p class="text-sm text-gray-500 mt-1">{{ $role->permissions->count() }} permissions assigned</p>
        </div>
        
        <div class="p-6">
            @if($role->permissions->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($role->permissions as $permission)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">{{ $permission->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $permission->guard_name }}</p>
                        </div>
                        <i class="fas fa-check-circle text-green-500"></i>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <i class="fas fa-key text-gray-300 text-3xl mb-2"></i>
                <p class="text-gray-500">No permissions assigned to this role</p>
                <button onclick="window.location.href='{{ route('admin.system.roles.edit', $role) }}'" 
                        class="mt-2 inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-lg text-primary hover:text-[#097fe8]">
                    <i class="fas fa-plus mr-1"></i>
                    Add Permissions
                </button>
            </div>
            @endif
        </div>
    </div>

    <!-- Users with this Role -->
    @if($role->users->count() > 0)
    <div class="admin-system-card">
        <div class="admin-system-card-header px-6 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Users with this Role</h3>
                <button onclick="window.location.href='{{ route('admin.system.roles.users', $role->name) }}'" 
                        class="text-sm text-primary hover:text-[#097fe8]">
                    View All
                </button>
            </div>
        </div>
        
        <div class="p-6">
            <div class="space-y-3">
                @foreach($role->users->take(5) as $user)
                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                    <div class="flex items-center space-x-3">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=31302e&color=fff" 
                             alt="User" class="w-8 h-8 rounded-full">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                        @if($user->account_status === 'active') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($user->account_status) }}
                    </span>
                </div>
                @endforeach
                
                @if($role->users->count() > 5)
                <div class="text-center pt-2">
                    <button onclick="window.location.href='{{ route('admin.system.roles.users', $role->name) }}'" 
                            class="text-sm text-primary hover:text-[#097fe8]">
                        View {{ $role->users->count() - 5 }} more users
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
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
                Are you sure you want to delete the "{{ ucfirst($role->name) }}" role?
                This action cannot be undone and will affect {{ $role->users_count }} users.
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
function deleteRole(roleId) {
    document.getElementById('deleteRoleModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteRoleModal').classList.add('hidden');
}

function confirmDeleteRole() {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.system.roles.destroy", $role) }}';
    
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
</script>
@endpush
