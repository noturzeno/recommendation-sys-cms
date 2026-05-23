@extends('admin.layouts.app')

@section('title', 'Assign Roles')
@section('page-title', 'Assign Roles')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Assign Roles</h1>
            <p class="mt-1 text-sm text-gray-600">Assign roles to users and manage role assignments</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button onclick="window.location.href='{{ route('admin.system.roles.index') }}'" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Roles
            </button>
        </div>
    </div>

    <!-- Assign Role Form -->
    <div class="admin-system-card">
        <div class="admin-system-card-header px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Assign Role to User</h3>
        </div>

        <form method="POST" action="{{ route('admin.system.roles.assign.store') }}" class="p-6 space-y-6">
            @csrf
            
            <!-- User Selection -->
            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Select User <span class="text-red-500">*</span>
                </label>
                <select id="user_id" 
                        name="user_id" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#097fe8] focus:border-transparent @error('user_id') border-red-500 @enderror"
                        required>
                    <option value="">Choose a user...</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }}) - {{ ucfirst($user->account_status) }}
                    </option>
                    @endforeach
                </select>
                @error('user_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role Selection -->
            <div>
                <label for="role_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Select Role <span class="text-red-500">*</span>
                </label>
                <select id="role_id" 
                        name="role_id" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#097fe8] focus:border-transparent @error('role_id') border-red-500 @enderror"
                        required>
                    <option value="">Choose a role...</option>
                    @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }} ({{ $role->users_count }} users)
                    </option>
                    @endforeach
                </select>
                @error('role_id')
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
                    <i class="fas fa-user -plus mr-2"></i>
                    Assign Role
                </button>
            </div>
        </form>
    </div>

    <!-- Current Role Assignments -->
    <div class="admin-system-card">
        <div class="admin-system-card-header px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Current Role Assignments</h3>
            <p class="text-sm text-gray-500 mt-1">Overview of users and their assigned roles</p>
        </div>
        
        <div class="p-6">
            <div class="space-y-4">
                @foreach($roles as $role)
                @if($role->users->count() > 0)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-medium text-gray-900">{{ ucfirst($role->name) }} Role</h4>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-[#f2f9ff] text-[#097fe8]">
                            {{ $role->users_count }} users
                        </span>
                    </div>
                    
                    <div class="space-y-2">
                        @foreach($role->users->take(3) as $user)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                            <div class="flex items-center space-x-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=31302e&color=fff" 
                                     alt="User" class="w-6 h-6 rounded-full">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                    @if($user->account_status === 'active') bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($user->account_status) }}
                                </span>
                                <button onclick="removeRole({{ $user->id }}, {{ $role->id }})" 
                                        class="p-1 text-gray-400 hover:text-red-600" title="Remove Role">
                                    <i class="fas fa-times text-sm"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                        
                        @if($role->users->count() > 3)
                        <div class="text-center pt-2">
                            <button onclick="window.location.href='{{ route('admin.system.roles.users', $role->name) }}'" 
                                    class="text-sm text-primary hover:text-[#097fe8]">
                                View {{ $role->users->count() - 3 }} more users
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
                @endforeach
            </div>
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
                Are you sure you want to remove this role from the user?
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

function removeRole(userId, roleId) {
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
