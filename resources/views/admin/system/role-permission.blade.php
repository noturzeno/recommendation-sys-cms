<!-- Role & Permission Management -->
<div class="admin-system-card">
    <div class="admin-system-card-header px-6 py-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Role & Permission Management</h3>
            <div class="flex space-x-2">
                <button type="button" onclick="window.location.href='{{ route('admin.system.roles.create') }}'" 
                        class="inline-flex items-center px-3 py-2 border border-black/10 rounded-[8px] text-sm font-semibold text-[#615d59] bg-white hover:bg-[#f6f5f4] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                    <i class="fas fa-plus mr-2"></i>
                    Add Role
                </button>
                <button type="button" onclick="window.location.href='{{ route('admin.system.permissions.index') }}'" 
                        class="inline-flex items-center px-3 py-2 bg-[#0075de] border border-transparent rounded-[8px] text-sm font-semibold text-white hover:bg-[#005bab] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                    <i class="fas fa-cog mr-2"></i>
                    Manage Permissions
                </button>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Admin Role -->
            <div class="border border-black/10 rounded-[8px] p-4 bg-white hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)] transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Admin</h4>
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-[#f2f9ff] text-[#097fe8]">
                            {{ $roleStats['admin_count'] ?? 0 }} users
                        </span>
                        <div class="flex space-x-1">
                            <button type="button" onclick="editRole('admin')" class="p-1 text-[#a39e98] hover:text-[#0075de] rounded-[4px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]" title="Edit Role">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <button type="button" onclick="viewRoleUsers('admin')" class="p-1 text-[#a39e98] hover:text-[#1aae39] rounded-[4px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]" title="View Users">
                                <i class="fas fa-users text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center text-xs font-medium text-[#615d59]">
                        <i class="fas fa-check text-[#1aae39] mr-2"></i>
                        Full system access
                    </div>
                    <div class="flex items-center text-xs font-medium text-[#615d59]">
                        <i class="fas fa-check text-[#1aae39] mr-2"></i>
                        User management
                    </div>
                    <div class="flex items-center text-xs font-medium text-[#615d59]">
                        <i class="fas fa-check text-[#1aae39] mr-2"></i>
                        System settings
                    </div>
                </div>
            </div>

            <!-- Moderator Role -->
            <div class="border border-black/10 rounded-[8px] p-4 bg-white hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)] transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Moderator</h4>
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-[#e8f7eb] text-[#1aae39] border border-[#1aae39]/20">
                            {{ $roleStats['moderator_count'] ?? 0 }} users
                        </span>
                        <div class="flex space-x-1">
                            <button type="button" onclick="editRole('moderator')" class="p-1 text-[#a39e98] hover:text-[#0075de] rounded-[4px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]" title="Edit Role">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <button type="button" onclick="viewRoleUsers('moderator')" class="p-1 text-[#a39e98] hover:text-[#1aae39] rounded-[4px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]" title="View Users">
                                <i class="fas fa-users text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center text-xs font-medium text-[#615d59]">
                        <i class="fas fa-check text-[#1aae39] mr-2"></i>
                        Content management
                    </div>
                    <div class="flex items-center text-xs font-medium text-[#615d59]">
                        <i class="fas fa-check text-[#1aae39] mr-2"></i>
                        User reviews
                    </div>
                    <div class="flex items-center text-xs font-medium text-[#615d59]">
                        <i class="fas fa-times text-red-600 mr-2"></i>
                        System settings
                    </div>
                </div>
            </div>

            <!-- Support Role -->
            <div class="border border-black/10 rounded-[8px] p-4 bg-white hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)] transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Support</h4>
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-[#fff8f0] text-[#dd5b00] border border-[#dd5b00]/25">
                            {{ $roleStats['support_count'] ?? 0 }} users
                        </span>
                        <div class="flex space-x-1">
                            <button type="button" onclick="editRole('support')" class="p-1 text-[#a39e98] hover:text-[#0075de] rounded-[4px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]" title="Edit Role">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <button type="button" onclick="viewRoleUsers('support')" class="p-1 text-[#a39e98] hover:text-[#1aae39] rounded-[4px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]" title="View Users">
                                <i class="fas fa-users text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center text-xs font-medium text-[#615d59]">
                        <i class="fas fa-check text-[#1aae39] mr-2"></i>
                        Customer support
                    </div>
                    <div class="flex items-center text-xs font-medium text-[#615d59]">
                        <i class="fas fa-check text-[#1aae39] mr-2"></i>
                        View reports
                    </div>
                    <div class="flex items-center text-xs font-medium text-[#615d59]">
                        <i class="fas fa-times text-red-600 mr-2"></i>
                        User management
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Role Management Actions -->
        <div class="mt-6 pt-6 border-t border-black/10">
            <div class="flex flex-wrap gap-4">
                <button type="button" onclick="window.location.href='{{ route('admin.system.roles.index') }}'" 
                        class="inline-flex items-center px-4 py-2 border border-black/10 rounded-[8px] text-sm font-semibold text-[#615d59] bg-white hover:bg-[#f6f5f4] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                    <i class="fas fa-list mr-2"></i>
                    View All Roles
                </button>
                <button type="button" onclick="window.location.href='{{ route('admin.system.roles.assign') }}'" 
                        class="inline-flex items-center px-4 py-2 border border-black/10 rounded-[8px] text-sm font-semibold text-[#615d59] bg-white hover:bg-[#f6f5f4] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                    <i class="fas fa-user-plus mr-2"></i>
                    Assign Roles
                </button>
                <button type="button" onclick="window.location.href='{{ route('admin.system.permissions.sync') }}'" 
                        class="inline-flex items-center px-4 py-2 border border-black/10 rounded-[8px] text-sm font-semibold text-[#615d59] bg-white hover:bg-[#f6f5f4] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                    <i class="fas fa-sync mr-2"></i>
                    Sync Permissions
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function editRole(roleName) {
    // For now, redirect to roles index since we need the actual role model
    window.location.href = '{{ route('admin.system.roles.index') }}';
}

function viewRoleUsers(roleName) {
    window.location.href = `/admin/system/roles/users/${roleName}`;
}
</script>
