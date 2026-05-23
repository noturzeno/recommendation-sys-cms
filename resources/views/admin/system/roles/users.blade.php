@extends('admin.layouts.app')

@section('title', 'Role Users')
@section('page-title', 'Role Users')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ ucfirst($role->name) }} Role Users</h1>
            <p class="mt-1 text-sm text-gray-600">Users assigned to the {{ ucfirst($role->name) }} role</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <button onclick="window.location.href='{{ route('admin.system.roles.assign') }}'" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-user -plus mr-2"></i>
                Assign Role
            </button>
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

    <!-- Role Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="admin-system-card p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-[#f2f9ff] rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-primary"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $users->total() }}</p>
                </div>
            </div>
        </div>

        <div class="admin-system-card p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user -check text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $users->where('account_status', 'active')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="admin-system-card p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user -clock text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Inactive Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $users->where('account_status', 'inactive')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="admin-system-card p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user -times text-red-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Suspended Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $users->where('account_status', 'suspended')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Users List -->
    <div class="admin-system-card">
        <div class="admin-system-card-header px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Users with {{ ucfirst($role->name) }} Role</h3>
        </div>
        
        <div class="p-6">
            @if($users->count() > 0)
            <div class="space-y-4">
                @foreach($users as $user)
                <div class="flex items-center justify-between py-4 border-b border-gray-100 last:border-b-0">
                    <div class="flex items-center space-x-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=31302e&color=fff" 
                             alt="User" class="w-12 h-12 rounded-full">
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">{{ $user->name }}</h4>
                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            <p class="text-xs text-gray-400">Joined {{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                @if($user->account_status === 'active') bg-green-100 text-green-800
                                @elseif($user->account_status === 'inactive') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($user->account_status) }}
                            </span>
                            <p class="text-xs text-gray-500 mt-1">{{ $user->role ?? 'No role' }}</p>
                        </div>
                        
                        <div class="flex space-x-1">
                            <button onclick="window.location.href='{{ route('admin.users.show', $user) }}'" 
                                    class="p-1 text-gray-400 hover:text-primary" title="View User">
                                <i class="fas fa-eye text-sm"></i>
                            </button>
                            <button onclick="removeUserRole({{ $user->id }}, {{ $role->id }})" 
                                    class="p-1 text-gray-400 hover:text-red-600" title="Remove Role">
                                <i class="fas fa-user -minus text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            @if($users->hasPages())
            <div class="mt-6">
                {{ $users->links() }}
            </div>
            @endif
            @else
            <div class="text-center py-12">
                <i class="fas fa-users text-gray-300 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No users found</h3>
                <p class="text-gray-500 mb-4">No users are currently assigned to the {{ ucfirst($role->name) }} role.</p>
                <button onclick="window.location.href='{{ route('admin.system.roles.assign') }}'" 
                        class="inline-flex items-center px-4 py-2 bg-[#0075de] border border-transparent rounded-lg text-sm font-medium text-white hover:bg-[#005bab]">
                    <i class="fas fa-user -plus mr-2"></i>
                    Assign Role
                </button>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Remove Role Modal -->
<div id="removeRoleModal" class="admin-modal-overlay overflow-y-auto h-full w-full hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="admin-system-card w-full max-w-md p-6 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-[#fff8f0] border border-[#dd5b00]/25">
                <i class="fas fa-exclamation-triangle text-[#dd5b00]"></i>
            </div>
            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight mt-3">Remove Role</h3>
            <p class="text-sm font-medium text-[#615d59] mt-2 px-2">
                Are you sure you want to remove the {{ ucfirst($role->name) }} role from this user?
            </p>
            <div class="flex justify-center gap-3 mt-6">
                <button type="button" onclick="closeRemoveModal()" 
                        class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    Cancel
                </button>
                <button type="button" onclick="confirmRemoveRole()" 
                        class="px-4 py-2.5 text-sm font-semibold text-white bg-[#dd5b00] border border-transparent rounded-[8px] hover:brightness-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    Remove
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let userToRemove = null;
let roleToRemove = null;

function removeUserRole(userId, roleId) {
    userToRemove = userId;
    roleToRemove = roleId;
    document.getElementById('removeRoleModal').classList.remove('hidden');
}

function closeRemoveModal() {
    document.getElementById('removeRoleModal').classList.add('hidden');
    userToRemove = null;
    roleToRemove = null;
}

function confirmRemoveRole() {
    if (userToRemove && roleToRemove) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.system.roles.remove") }}';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        const userIdField = document.createElement('input');
        userIdField.type = 'hidden';
        userIdField.name = 'user_id';
        userIdField.value = userToRemove;
        
        const roleIdField = document.createElement('input');
        roleIdField.type = 'hidden';
        roleIdField.name = 'role_id';
        roleIdField.value = roleToRemove;
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        form.appendChild(userIdField);
        form.appendChild(roleIdField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
