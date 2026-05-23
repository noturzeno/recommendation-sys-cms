<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Repositories\Admin\UserRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * UserService contains business logic for user management
 * This service uses UserRepository for data operations and implements
 * business rules, validation, and user-related workflows
 */
class UserService
{
    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Get paginated users with filtering
     */
    public function getUsers(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->getAll($filters, $perPage);
    }

    /**
     * Get user by ID
     */
    public function getUserById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    /**
     * Create new user with business logic
     */
    public function createUser(array $data): User
    {
        // Business logic: Hash password
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // Business logic: Set default status
        $data['status'] = $data['status'] ?? 'active';

        // Business logic: Set default role if not provided
        $data['role'] = $data['role'] ?? 'customer';

        return $this->userRepository->create($data);
    }

    /**
     * Update user with business logic
     */
    public function updateUser(int $id, array $data): bool
    {
        // Business logic: Hash password if provided
        if (isset($data['password']) && ! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->userRepository->update($id, $data);
    }

    /**
     * Delete user with business logic
     */
    public function deleteUser(int $id): bool
    {
        $user = $this->userRepository->findById($id);

        if (! $user) {
            throw new ValidationException('User not found');
        }

        // Business logic: Prevent deletion of admin users
        if ($user->role === 'admin') {
            throw new ValidationException('Cannot delete admin users');
        }

        return $this->userRepository->delete($id);
    }

    /**
     * Get users by role
     */
    public function getUsersByRole(string $role): Collection
    {
        return $this->userRepository->getByRole($role);
    }

    /**
     * Get user statistics for dashboard
     */
    public function getUserStatistics(): array
    {
        return $this->userRepository->getStatistics();
    }

    /**
     * Activate user
     */
    public function activateUser(int $id): bool
    {
        return $this->userRepository->update($id, ['status' => 'active']);
    }

    /**
     * Deactivate user
     */
    public function deactivateUser(int $id): bool
    {
        return $this->userRepository->update($id, ['status' => 'inactive']);
    }
}
