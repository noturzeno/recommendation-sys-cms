<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\System\PermissionAssignRequest;
use App\Http\Requests\Admin\System\RoleStoreRequest;
use App\Http\Requests\Admin\System\RoleUpdateRequest;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display a listing of roles
     */
    public function index(Request $request)
    {
        try {
            $roles = Role::with('permissions')
                ->withCount('users')
                ->whereNotIn('name', ['customer', 'vendor'])
                ->get();
            $permissions = Permission::all()->groupBy('guard_name');

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'viewed',
                    'Viewed roles list',
                    null,
                    ['total_roles' => $roles->count()],
                    $request
                );
            }

            $response = response()->view('admin.system.roles.index', compact('roles', 'permissions'));

            // Disable caching to ensure fresh data on every load
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
            $response->headers->set('ETag', md5('roles_index_'.time()));

            return $response;
        } catch (\Exception $e) {
            Log::error('Role listing error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to load roles.');
        }
    }

    /**
     * Show the form for creating a new role
     */
    public function create()
    {
        try {
            $permissions = Permission::where('guard_name', 'web')->get();
            $permissionsByModule = $this->groupPermissionsByModule($permissions);
            $existingRoles = Role::pluck('name')->toArray();

            $response = response()->view('admin.system.roles.create', compact('permissionsByModule', 'existingRoles'));

            // Disable caching to ensure fresh data on every load
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
            $response->headers->set('ETag', md5('roles_create_'.time()));

            return $response;
        } catch (\Exception $e) {
            Log::error('Role creation form error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to load role creation form.');
        }
    }

    /**
     * Group permissions by module for better organization
     */
    private function groupPermissionsByModule($permissions)
    {
        $modules = [
            'Dashboard & Analytics' => ['view admin dashboard', 'view analytics', 'export dashboard data'],
            'Course Management' => ['view courses', 'view course drafts', 'view published courses', 'view scheduled courses', 'create courses', 'edit courses', 'delete courses', 'bulk delete courses', 'toggle course status', 'approve courses', 'reject courses', 'duplicate courses', 'generate course timetable', 'export courses', 'import courses', 'download course sample'],
            'Course Categories' => ['view course categories', 'view category hierarchy', 'create course categories', 'edit course categories', 'delete course categories', 'bulk delete course categories', 'toggle category status', 'export course categories', 'import course categories', 'download category sample'],
            'Course Tags' => ['view course tags', 'create course tags', 'edit course tags', 'delete course tags', 'bulk delete course tags', 'search course tags'],
            'Course Series' => ['view course series', 'create course series', 'edit course series', 'delete course series', 'toggle series status', 'export course series', 'import course series', 'download series sample'],
            'Course Images' => ['manage course images', 'upload course images', 'delete course images', 'set primary course image', 'bulk upload course images'],
            'Course Locations' => ['manage course locations'],
            'Course Timeslots' => ['manage course timeslots', 'create course timeslots', 'edit course timeslots', 'delete course timeslots', 'toggle timeslot availability', 'bulk create timeslots'],
            'User Management' => ['manage users', 'manage customers', 'manage vendors', 'approve vendors', 'suspend users', 'blacklist users'],
            'Marketing & Promote' => ['manage marketing', 'manage discounts', 'manage popups', 'manage mailing', 'send marketing emails'],
            'Content Management' => ['manage content', 'manage blog posts', 'publish blog posts', 'manage contact submissions'],
            'CMS' => ['manage cms', 'manage cms pages', 'publish cms pages', 'manage cms templates', 'use cms builder'],
            'Reviews' => ['view reviews', 'view pending reviews', 'view approved reviews', 'view rejected reviews', 'create reviews', 'edit reviews', 'delete reviews', 'approve reviews', 'unapprove reviews', 'reject reviews', 'bulk approve reviews', 'bulk reject reviews'],
            'Wishlists' => ['manage wishlists', 'view wishlists', 'delete wishlists', 'view wishlist analytics'],
            'System Settings' => ['manage system settings', 'manage admins', 'create admins', 'edit admins', 'delete admins', 'view user sessions', 'manage user sessions', 'force logout sessions', 'manage roles', 'manage permissions', 'assign roles', 'view activity logs', 'view system information', 'export system data'],
        ];

        $grouped = [];
        $permissionNames = $permissions->pluck('name')->toArray();

        foreach ($modules as $moduleName => $modulePermissions) {
            $modulePerms = $permissions->filter(function ($permission) use ($modulePermissions) {
                return in_array($permission->name, $modulePermissions);
            });

            if ($modulePerms->count() > 0) {
                $grouped[$moduleName] = $modulePerms->values();
            }
        }

        // Add any remaining permissions that don't match any module to "Other"
        $assignedPermissions = collect($grouped)->flatten()->pluck('name')->toArray();
        $remainingPermissions = $permissions->filter(function ($permission) use ($assignedPermissions) {
            return ! in_array($permission->name, $assignedPermissions);
        });

        if ($remainingPermissions->count() > 0) {
            $grouped['Other'] = $remainingPermissions->values();
        }

        return $grouped;
    }

    /**
     * Store a newly created role
     */
    public function store(RoleStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $role = Role::create([
                'name' => $request->name,
                'guard_name' => 'web',
                'description' => $request->description,
            ]);

            if ($request->has('permissions')) {
                $role->syncPermissions($request->permissions);
            }

            DB::commit();

            Log::info('Role created successfully', ['role' => $role->name]);

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logCreated(
                    Auth::user(),
                    $role,
                    $request
                );
            }

            return redirect()->route('admin.system.roles.index')
                ->with('success', 'Role created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Role creation error: '.$e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create role: '.$e->getMessage());
        }
    }

    /**
     * Display the specified role
     */
    public function show(Role $role, Request $request)
    {
        try {
            $role->load(['permissions', 'users']);
            $permissions = Permission::all()->groupBy('guard_name');

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logViewed(
                    Auth::user(),
                    $role,
                    $request
                );
            }

            $response = response()->view('admin.system.roles.show', compact('role', 'permissions'));

            // Disable caching to ensure fresh data on every load
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
            $response->headers->set('ETag', md5($role->id.$role->updated_at));

            return $response;
        } catch (\Exception $e) {
            Log::error('Role show error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to load role details.');
        }
    }

    /**
     * Show the form for editing the specified role
     */
    public function edit(Role $role)
    {
        try {
            $permissions = Permission::where('guard_name', 'web')->get();
            $permissionsByModule = $this->groupPermissionsByModule($permissions);
            $rolePermissions = $role->permissions->pluck('name')->toArray();

            $response = response()->view('admin.system.roles.edit', compact('role', 'permissionsByModule', 'rolePermissions'));

            // Disable caching to ensure fresh data on every load
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
            $response->headers->set('ETag', md5($role->id.$role->updated_at));

            return $response;
        } catch (\Exception $e) {
            Log::error('Role edit form error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to load role edit form.');
        }
    }

    /**
     * Update the specified role
     */
    public function update(RoleUpdateRequest $request, Role $role)
    {
        try {
            DB::beginTransaction();

            // Capture original data before update
            $originalData = [
                'name' => $role->name,
                'description' => $role->description,
            ];
            $originalPermissions = $role->permissions->pluck('name')->toArray();

            $role->update([
                'name' => $request->name,
                'description' => $request->description,
            ]);

            $newPermissions = [];
            if ($request->has('permissions')) {
                $role->syncPermissions($request->permissions);
                $newPermissions = $request->permissions;
            } else {
                $role->syncPermissions([]);
            }

            DB::commit();

            Log::info('Role updated successfully', ['role' => $role->name]);

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logUpdated(
                    Auth::user(),
                    $role,
                    array_merge($originalData, ['permissions' => $originalPermissions]),
                    $request
                );

                // Also log permission changes separately if they changed
                if ($originalPermissions != $newPermissions) {
                    $this->activityLogService->logAction(
                        Auth::user(),
                        'permissions_updated',
                        'Role permissions updated',
                        $role,
                        [
                            'old_permissions' => $originalPermissions,
                            'new_permissions' => $newPermissions,
                        ],
                        $request
                    );
                }
            }

            return redirect()->route('admin.system.roles.index')
                ->with('success', 'Role updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Role update error: '.$e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update role: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified role
     */
    public function destroy(Role $role)
    {
        try {
            // Check if role has users
            if ($role->users()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Cannot delete role that has assigned users.');
            }

            // Prevent deletion of system roles
            $systemRoles = ['admin', 'super-admin'];
            if (in_array($role->name, $systemRoles)) {
                return redirect()->back()
                    ->with('error', 'Cannot delete system roles.');
            }

            $roleName = $role->name;
            $roleData = $role->toArray();
            $role->delete();

            Log::info('Role deleted successfully', ['role' => $roleName]);

            // Log activity if user is authenticated
            if (Auth::check()) {
                // Create a temporary role object for logging
                $tempRole = new Role;
                $tempRole->fill($roleData);
                $tempRole->id = $roleData['id'];

                $this->activityLogService->logDeleted(
                    Auth::user(),
                    $tempRole,
                    request()
                );
            }

            return redirect()->route('admin.system.roles.index')
                ->with('success', 'Role deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Role deletion error: '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to delete role: '.$e->getMessage());
        }
    }

    /**
     * Display users with a specific role
     */
    public function roleUsers(Request $request, $roleName)
    {
        try {
            $role = Role::where('name', $roleName)->firstOrFail();

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'viewed',
                    'Viewed role users',
                    $role,
                    ['role_name' => $roleName],
                    $request
                );
            }

            // Map Spatie role names to users table role column values
            $roleMapping = [
                'super-admin' => 'admin',
                'editor-admin' => 'admin',
                'staff-admin' => 'admin',
                'vendor' => 'vendor',
                'customer' => 'customer',
            ];

            // Also get users from role column if mapping exists
            $mappedRoleValue = $roleMapping[$roleName] ?? null;

            if ($mappedRoleValue) {
                // Get users who have the Spatie role assigned OR users with role column matching
                // but no Spatie roles assigned (fallback for unsynced users)
                $users = User::where(function ($query) use ($role, $mappedRoleValue) {
                    // Users assigned via Spatie (by checking model_has_roles table)
                    $query->whereHas('roles', function ($q) use ($role) {
                        $q->where('roles.id', $role->id);
                    })
                    // OR users with role column matching who have no Spatie roles at all
                        ->orWhere(function ($q) use ($mappedRoleValue) {
                            $q->where('role', $mappedRoleValue)
                                ->whereDoesntHave('roles');
                        });
                })->distinct()->paginate(15);
            } else {
                // Fallback to Spatie roles only
                $users = $role->users()->paginate(15);
            }

            $response = response()->view('admin.system.roles.users', compact('role', 'users'));

            // Disable caching to ensure fresh data on every load
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
            $response->headers->set('ETag', md5($role->id.$role->updated_at));

            return $response;
        } catch (\Exception $e) {
            Log::error('Role users error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to load role users.');
        }
    }

    /**
     * Show role assignment form
     */
    public function assign()
    {
        try {
            $roles = Role::all();
            $users = User::where('account_status', 'active')->get();

            return view('admin.system.roles.assign', compact('roles', 'users'));
        } catch (\Exception $e) {
            Log::error('Role assignment form error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to load role assignment form.');
        }
    }

    /**
     * Assign role to user
     */
    public function assignRole(PermissionAssignRequest $request)
    {
        try {
            $user = User::findOrFail($request->user_id);
            $role = Role::findOrFail($request->role_id);

            $user->assignRole($role);

            Log::info('Role assigned to user', [
                'user' => $user->name,
                'role' => $role->name,
            ]);

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'role_assigned',
                    'Role assigned to user',
                    $user,
                    ['role_id' => $role->id, 'role_name' => $role->name],
                    $request
                );
            }

            return redirect()->route('admin.system.roles.assign')
                ->with('success', 'Role assigned successfully.');
        } catch (\Exception $e) {
            Log::error('Role assignment error: '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to assign role: '.$e->getMessage());
        }
    }

    /**
     * Remove role from user
     */
    public function removeRole(Request $request)
    {
        try {
            $user = User::findOrFail($request->user_id);
            $role = Role::findOrFail($request->role_id);

            $user->removeRole($role);

            Log::info('Role removed from user', [
                'user' => $user->name,
                'role' => $role->name,
            ]);

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'role_removed',
                    'Role removed from user',
                    $user,
                    ['role_id' => $role->id, 'role_name' => $role->name],
                    $request
                );
            }

            return redirect()->back()
                ->with('success', 'Role removed successfully.');
        } catch (\Exception $e) {
            Log::error('Role removal error: '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to remove role: '.$e->getMessage());
        }
    }

    /**
     * Display permissions management
     */
    public function permissionsIndex(Request $request)
    {
        try {
            $permissions = Permission::all()->groupBy('guard_name');
            $roles = Role::with('permissions')->get();

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'viewed',
                    'Viewed permissions list',
                    null,
                    ['total_permissions' => $permissions->flatten()->count(), 'total_roles' => $roles->count()],
                    $request
                );
            }

            $response = response()->view('admin.system.permissions.index', compact('permissions', 'roles'));

            // Disable caching to ensure fresh data on every load
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
            $response->headers->set('ETag', md5('permissions_index_'.time()));

            return $response;
        } catch (\Exception $e) {
            Log::error('Permissions listing error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to load permissions.');
        }
    }

    /**
     * Sync permissions from config
     */
    public function syncPermissions()
    {
        try {
            DB::beginTransaction();

            // Get permissions from config or define them
            $permissions = [
                'view admin dashboard',
                'manage users',
                'manage courses',
                'manage orders',
                'view analytics',
                'manage marketing',
                'manage content',
                'manage system settings',
                'view user sessions',
                'manage roles',
                'manage permissions',
            ];

            foreach ($permissions as $permission) {
                Permission::firstOrCreate([
                    'name' => $permission,
                    'guard_name' => 'web',
                ]);
            }

            DB::commit();

            Log::info('Permissions synced successfully');

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'permissions_synced',
                    'Permissions synced from config',
                    null,
                    ['permissions_count' => count($permissions), 'permissions' => $permissions],
                    request()
                );
            }

            return redirect()->route('admin.system.permissions.index')
                ->with('success', 'Permissions synced successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Permission sync error: '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to sync permissions: '.$e->getMessage());
        }
    }

    /**
     * Get role statistics for dashboard
     */
    public function getRoleStatistics()
    {
        try {
            $stats = [];

            $roles = Role::withCount('users')->get();

            foreach ($roles as $role) {
                $stats[strtolower(str_replace('-', '_', $role->name)).'_count'] = $role->users_count;
            }

            return response()->json([
                'success' => true,
                'stats' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get role statistics: '.$e->getMessage(),
            ], 500);
        }
    }
}
