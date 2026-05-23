@extends('admin.layouts.app')

@section('title', 'Permission Overview')
@section('page-title', 'Permission Overview')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Permission Overview</h1>
            <p class="mt-1 text-sm font-medium text-[#615d59]">Manage system permissions and their assignments</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <form method="POST" action="{{ route('admin.system.permissions.sync') }}" class="inline">
                @csrf
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 border border-black/10 rounded-[8px] text-sm font-semibold text-[#615d59] bg-white hover:bg-[#f6f5f4] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                    <i class="fas fa-sync mr-2"></i>
                    Sync Permissions
                </button>
            </form>
            <button onclick="window.location.href='{{ route('admin.system.roles.index') }}'" 
                    class="inline-flex items-center px-4 py-2 bg-[#0075de] border border-transparent rounded-[8px] text-sm font-semibold text-white hover:bg-[#005bab] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#097fe8]">
                <i class="fas fa-user-shield mr-2"></i>
                Manage Roles
            </button>
        </div>
    </div>

    <!-- Role-Permission Matrix -->
    <div class="admin-system-card">
        <div class="admin-system-card-header px-6 py-4">
            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Role-Permission Matrix</h3>
            <p class="text-sm font-medium text-[#615d59] mt-1">Overview of which permissions are assigned to each role</p>
        </div>

        <div class="p-6">
            <div class="overflow-x-auto -mx-6 px-6">
                <div class="inline-block min-w-full align-middle">
                    <table class="min-w-full divide-y divide-black/10">
                        <thead class="bg-[#fafafa]">
                            <tr>
                                <th scope="col" class="sticky left-0 z-10 bg-[#fafafa] px-6 py-4 text-left text-sm font-semibold text-[rgba(0,0,0,0.95)] whitespace-nowrap min-w-[200px]">
                                    Role
                                </th>
                                @foreach($permissions->flatten()->unique('name') as $permission)
                                <th scope="col" class="px-5 py-4 text-center text-xs font-semibold text-[#615d59] uppercase tracking-wider whitespace-nowrap min-w-[140px]">
                                    <div class="flex flex-col items-center justify-center space-y-1">
                                        <span class="leading-tight">{{ str_replace('_', ' ', $permission->name) }}</span>
                                    </div>
                                </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-black/10">
                            @foreach($roles as $role)
                            @if(!in_array(strtolower($role->name), ['customer', 'vendor']))
                            <tr class="hover:bg-[#f6f5f4] transition-colors">
                                <td class="sticky left-0 z-10 bg-white px-6 py-5 whitespace-nowrap border-r border-black/10">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-[#f2f9ff] rounded-lg flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-user-shield text-[#0075de] text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">{{ ucfirst(str_replace('-', ' ', $role->name)) }}</p>
                                            <p class="text-xs font-medium text-[#a39e98] mt-0.5">{{ $role->users_count }} {{ Str::plural('user', $role->users_count) }}</p>
                                        </div>
                                    </div>
                                </td>
                                @foreach($permissions->flatten()->unique('name') as $permission)
                                <td class="px-5 py-5 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center">
                                        @if($role->hasPermissionTo($permission->name))
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-[#e8f7eb] border border-[#1aae39]/20">
                                            <i class="fas fa-check text-[#1aae39] text-sm"></i>
                                        </span>
                                        @else
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-[#fafafa] border border-black/10">
                                            <i class="fas fa-times text-[#a39e98] text-xs"></i>
                                        </span>
                                        @endif
                                    </div>
                                </td>
                                @endforeach
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Permissions by Guard -->
    @foreach($permissions as $guardName => $guardPermissions)
    @php
        // Group permissions by module for web guard
        $groupedPermissions = [];
        if (strtolower($guardName) === 'web') {
            foreach ($guardPermissions as $permission) {
                $permissionName = $permission->name;
                $moduleName = 'other';
                
                // Extract module name from permission
                // Pattern: action module_name or action module_name submodule
                $parts = explode(' ', $permissionName);
                
                if (count($parts) >= 2) {
                    // Remove action verbs (view, manage, create, edit, delete, approve, reject, export)
                    $verbs = ['view', 'manage', 'create', 'edit', 'delete', 'approve', 'reject', 'export'];
                    
                    if (in_array(strtolower($parts[0]), $verbs)) {
                        array_shift($parts); // Remove verb
                    }
                    
                    // Handle special cases
                    if (strtolower($parts[0]) === 'admin' && isset($parts[1])) {
                        // "view admin dashboard" -> "dashboard"
                        if (strtolower($parts[1]) === 'dashboard') {
                            $moduleName = 'dashboard';
                        } elseif (strtolower($parts[1]) === 'analytics') {
                            $moduleName = 'analytics';
                        } else {
                            $moduleName = implode(' ', array_slice($parts, 1));
                        }
                    } elseif (strpos(strtolower($permissionName), 'course') !== false) {
                        // All course-related permissions
                        if (strpos(strtolower($permissionName), 'course category') !== false) {
                            $moduleName = 'course categories';
                        } elseif (strpos(strtolower($permissionName), 'course tag') !== false) {
                            $moduleName = 'course tags';
                        } elseif (strpos(strtolower($permissionName), 'course series') !== false) {
                            $moduleName = 'course series';
                        } elseif (strpos(strtolower($permissionName), 'course image') !== false) {
                            $moduleName = 'course images';
                        } elseif (strpos(strtolower($permissionName), 'course location') !== false) {
                            $moduleName = 'course locations';
                        } elseif (strpos(strtolower($permissionName), 'course timeslot') !== false) {
                            $moduleName = 'course timeslots';
                        } else {
                            $moduleName = 'courses';
                        }
                    } elseif (strtolower($parts[0]) === 'dashboard') {
                        $moduleName = 'dashboard';
                    } elseif (strtolower($parts[0]) === 'analytics') {
                        $moduleName = 'analytics';
                    } else {
                        // Use the first significant word as module
                        $moduleName = strtolower($parts[0]);
                        if (count($parts) > 1 && strtolower($parts[1]) !== 'data') {
                            $moduleName = strtolower($parts[0]) . ' ' . strtolower($parts[1]);
                        }
                    }
                }
                
                if (!isset($groupedPermissions[$moduleName])) {
                    $groupedPermissions[$moduleName] = [];
                }
                $groupedPermissions[$moduleName][] = $permission;
            }
            
            // Sort modules alphabetically
            ksort($groupedPermissions);
        } else {
            // For non-web guards, keep as is
            $groupedPermissions['all'] = $guardPermissions;
        }
    @endphp
    
    <div class="admin-system-card">
        <div class="admin-system-card-header px-6 py-4">
            <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">
                {{ ucfirst($guardName) }} Permissions
                <span class="text-sm font-medium text-[#615d59]">({{ $guardPermissions->count() }} permissions)</span>
            </h3>
        </div>

        <div class="p-6 space-y-8">
            @foreach($groupedPermissions as $moduleName => $modulePermissions)
            @if(strtolower($guardName) === 'web')
            <div>
                <h4 class="text-base font-semibold text-[rgba(0,0,0,0.95)] mb-4 pb-2 border-b border-black/10">
                    <i class="fas fa-folder-open text-[#0075de] mr-2"></i>
                    {{ ucwords(str_replace('_', ' ', $moduleName)) }}
                    <span class="text-sm font-medium text-[#615d59] ml-2">({{ count($modulePermissions) }} permissions)</span>
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
                    @foreach($modulePermissions as $permission)
                    <div class="border border-black/10 rounded-[8px] p-4 bg-white hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)] transition-shadow">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">{{ $permission->name }}</h4>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-[#f2f9ff] text-[#097fe8]">
                                {{ $permission->roles->count() }} roles
                            </span>
                        </div>
                        
                        @if($permission->roles->count() > 0)
                        <div class="space-y-1">
                            <p class="text-xs font-medium text-[#a39e98]">Assigned to:</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach($permission->roles->take(3) as $role)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-[#e8f7eb] text-[#1aae39] border border-[#1aae39]/20">
                                    {{ $role->name }}
                                </span>
                                @endforeach
                                @if($permission->roles->count() > 3)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-[#fafafa] text-[#615d59] border border-black/10">
                                    +{{ $permission->roles->count() - 3 }} more
                                </span>
                                @endif
                            </div>
                        </div>
                        @else
                        <p class="text-xs font-medium text-[#a39e98]">Not assigned to any roles</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($modulePermissions as $permission)
                <div class="border border-black/10 rounded-[8px] p-4 bg-white hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)] transition-shadow">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">{{ $permission->name }}</h4>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-[#f2f9ff] text-[#097fe8]">
                            {{ $permission->roles->count() }} roles
                        </span>
                    </div>
                    
                    @if($permission->roles->count() > 0)
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-[#a39e98]">Assigned to:</p>
                        <div class="flex flex-wrap gap-1">
                            @foreach($permission->roles->take(3) as $role)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-[#e8f7eb] text-[#1aae39] border border-[#1aae39]/20">
                                {{ $role->name }}
                            </span>
                            @endforeach
                            @if($permission->roles->count() > 3)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-[#fafafa] text-[#615d59] border border-black/10">
                                +{{ $permission->roles->count() - 3 }} more
                            </span>
                            @endif
                        </div>
                    </div>
                    @else
                    <p class="text-xs font-medium text-[#a39e98]">Not assigned to any roles</p>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
            @endforeach
        </div>
    </div>
    @endforeach

</div>
@endsection
