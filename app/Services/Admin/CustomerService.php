<?php

namespace App\Services\Admin;

use App\Models\Customer;
use App\Repositories\Admin\CustomerRepository;
use App\Services\ActivityLogService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CustomerService
{
    protected CustomerRepository $customerRepository;

    protected ActivityLogService $activityLogService;

    public function __construct(CustomerRepository $customerRepository, ActivityLogService $activityLogService)
    {
        $this->customerRepository = $customerRepository;
        $this->activityLogService = $activityLogService;
    }

    public function getAllCustomers(array $filters = [], int $perPage = 15, ?Request $request = null): LengthAwarePaginator
    {
        $customers = $this->customerRepository->getAll($filters, $perPage);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logAction(
                Auth::user(),
                'viewed',
                'Viewed customers list',
                null,
                ['filters' => $filters, 'total' => $customers->total()],
                $request
            );
        }

        return $customers;
    }

    /**
     * @return LazyCollection<int, Customer>
     */
    public function cursorCustomersForExport(array $filters = []): LazyCollection
    {
        return $this->customerRepository->cursorForExport($filters);
    }

    public function getCustomerById(int $id, ?Request $request = null): Customer
    {
        $customer = $this->customerRepository->findById($id);

        if (! $customer) {
            throw new \Exception('Customer not found');
        }

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logViewed(
                Auth::user(),
                $customer,
                $request
            );
        }

        return $customer;
    }

    public function getCustomerWithDetails(int $id, ?Request $request = null): array
    {
        $customer = $this->customerRepository->findByIdWithRelations($id);

        if (! $customer) {
            throw new \Exception('Customer not found');
        }

        $stats = $this->customerRepository->getCustomerStatistics($id);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logViewed(
                Auth::user(),
                $customer,
                $request
            );
        }

        return [
            'customer' => $customer,
            'stats' => $stats,
        ];
    }

    public function createCustomer(array $data, ?Request $request = null): Customer
    {
        // Generate a temporary random password if not provided
        // Customer will set their own password when verifying email
        if (! isset($data['password']) || empty($data['password'])) {
            $data['password'] = Hash::make(Str::random(32)); // Generate secure random password
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $customer = $this->customerRepository->create($data);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logCreated(
                Auth::user(),
                $customer,
                $request
            );
        }

        return $customer;
    }

    public function updateCustomer(int $id, array $data, ?Request $request = null): Customer
    {
        $customer = $this->getCustomerById($id, null);
        $originalData = $customer->toArray();

        if (isset($data['password']) && ! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $updated = $this->customerRepository->update($id, $data);

        if (! $updated) {
            throw new \Exception('Failed to update customer');
        }

        $updatedCustomer = $this->getCustomerById($id, null);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logUpdated(
                Auth::user(),
                $updatedCustomer,
                $originalData,
                $request
            );
        }

        return $updatedCustomer;
    }

    public function deleteCustomer(int $id, ?Request $request = null): bool
    {
        $customer = $this->getCustomerById($id, null);

        // Check if customer has active orders
        if ($this->customerRepository->hasActiveOrders($id)) {
            throw ValidationException::withMessages([
                'customer' => 'Cannot delete customer with active orders',
            ]);
        }

        $result = $this->customerRepository->delete($id);

        // Log activity if user is authenticated
        if (Auth::check() && $result && $request) {
            $this->activityLogService->logDeleted(
                Auth::user(),
                $customer,
                $request
            );
        }

        return $result;
    }

    public function toggleCustomerStatus(int $id, ?Request $request = null): Customer
    {
        $customer = $this->getCustomerById($id, null);
        $oldStatus = $customer->account_status ?? null;

        $toggled = $this->customerRepository->toggleStatus($id);

        if (! $toggled) {
            throw new \Exception('Failed to toggle customer status');
        }

        $updatedCustomer = $this->getCustomerById($id, null);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logAction(
                Auth::user(),
                'status_toggled',
                'Customer status toggled',
                $updatedCustomer,
                ['old_status' => $oldStatus, 'new_status' => $updatedCustomer->account_status],
                $request
            );
        }

        return $updatedCustomer;
    }

    public function getFormOptions(): array
    {
        return [
            'statuses' => $this->customerRepository->getStatuses(),
        ];
    }
}
