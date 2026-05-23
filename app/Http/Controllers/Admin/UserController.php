<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Users\UserStoreRequest;
use App\Http\Requests\Admin\Users\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of all users with pagination and filtering
     * Supports search by name, email, and role filtering
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Apply search filter
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Apply role filter
        if ($request->has('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // Apply status filter
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(15);

        return response()->json($users);
    }

    /**
     * Show the form for creating a new user
     * Returns validation rules and form structure
     */
    public function create()
    {
        $roles = ['admin', 'vendor', 'customer'];
        $statuses = ['active', 'inactive', 'suspended'];

        return response()->json([
            'roles' => $roles,
            'statuses' => $statuses,
        ]);
    }

    /**
     * Store a newly created user in the database
     * Validates input and creates user with hashed password
     */
    public function store(UserStoreRequest $request)
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);
        $validated['email_verified_at'] = now();

        $user = User::create($validated);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user,
        ], 201);
    }

    /**
     * Display the specified user with related data
     * Shows user details, courses (if vendor), orders, etc.
     */
    public function show(User $user)
    {
        // Additional statistics for the user
        $stats = [];

        return response()->json([
            'user' => $user,
            'stats' => $stats,
        ]);
    }

    /**
     * Show the form for editing the specified user
     * Returns user data and available options
     */
    public function edit(User $user)
    {
        $roles = ['admin', 'vendor', 'customer'];
        $statuses = ['active', 'inactive', 'suspended'];

        return response()->json([
            'user' => $user,
            'roles' => $roles,
            'statuses' => $statuses,
        ]);
    }

    /**
     * Update the specified user in the database
     * Validates input and updates user information
     */
    public function update(UserUpdateRequest $request, User $user)
    {
        $validated = $request->validated();

        // Only update password if provided
        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user,
        ]);
    }

    /**
     * Remove the specified user from the database
     * Soft deletes the user to maintain data integrity
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }

    /**
     * Toggle user status between active and inactive
     * Quick action for enabling/disabling user accounts
     */
    public function toggleStatus(User $user)
    {
        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        return response()->json([
            'message' => "User status changed to {$newStatus}",
            'user' => $user,
        ]);
    }

    /**
     * Blacklist a user (suspend account)
     * Prevents user from accessing the platform
     */
    public function blacklist(User $user)
    {
        $user->update([
            'status' => 'suspended',
            'suspended_at' => now(),
            'suspension_reason' => request('reason', 'Blacklisted by admin'),
        ]);

        return response()->json([
            'message' => 'User has been blacklisted',
            'user' => $user,
        ]);
    }

    /**
     * Remove user from blacklist (reactivate account)
     * Restores user access to the platform
     */
    public function unblacklist(User $user)
    {
        $user->update([
            'status' => 'active',
            'suspended_at' => null,
            'suspension_reason' => null,
        ]);

        return response()->json([
            'message' => 'User has been removed from blacklist',
            'user' => $user,
        ]);
    }

    /**
     * Search users for AJAX requests
     * Returns filtered user list for autocomplete or selection
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $users = User::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'name', 'email', 'role']);

        return response()->json($users);
    }

    /**
     * Filter users based on criteria for mailing
     * Returns filtered user list based on role, status, member level, etc.
     */
    public function filter(Request $request)
    {
        try {
            $filters = $request->only([
                'role',
                'status',
                'email_notifications',
                'date_range',
            ]);

            $query = User::query();

            // Apply filters
            if (! empty($filters['role'])) {
                $query->where('role', $filters['role']);
            }

            if (! empty($filters['status'])) {
                $query->where('account_status', $filters['status']);
            }

            if (! empty($filters['email_notifications'])) {
                $query->where('email_notifications', $filters['email_notifications'] === 'enabled');
            }

            if (! empty($filters['date_range'])) {
                $this->applyDateRangeFilter($query, $filters['date_range']);
            }

            // Only include users with email notifications enabled
            $query->where('email_notifications', true);

            $users = $query->select('id', 'name', 'email', 'role', 'account_status')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $users,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to filter users',
            ], 500);
        }
    }

    /**
     * Apply date range filter to query
     */
    private function applyDateRangeFilter($query, string $dateRange): void
    {
        switch ($dateRange) {
            case 'last_7_days':
                $query->where('created_at', '>=', now()->subDays(7));
                break;
            case 'last_30_days':
                $query->where('created_at', '>=', now()->subDays(30));
                break;
            case 'last_90_days':
                $query->where('created_at', '>=', now()->subDays(90));
                break;
            case 'last_year':
                $query->where('created_at', '>=', now()->subYear());
                break;
        }
    }
}
