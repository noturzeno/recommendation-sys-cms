<?php

namespace App\Repositories\Admin;

use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\LazyCollection;

class CustomerRepository
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->filteredCustomersQuery($filters)->latest()->paginate($perPage);
    }

    /**
     * Cursor over all customers matching filters (for CSV export; memory-efficient).
     *
     * @return LazyCollection<int, Customer>
     */
    public function cursorForExport(array $filters = [])
    {
        return $this->filteredCustomersQuery($filters)->latest('id')->cursor();
    }

    protected function filteredCustomersQuery(array $filters): Builder
    {
        $query = Customer::query();

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            if ($filters['status'] === 'blacklisted') {
                $query->where('is_blacklisted', true);
            } else {
                $query->where('is_blacklisted', false);
                $query->where('account_status', $filters['status']);
            }
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query;
    }

    public function findById(int $id): ?Customer
    {
        return Customer::find($id);
    }

    public function findByIdWithRelations(int $id): ?Customer
    {
        return Customer::find($id);
    }

    public function create(array $data): Customer
    {
        unset($data['role']);

        $data['account_status'] = $data['account_status'] ?? 'pending';

        return Customer::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $customer = $this->findById($id);

        if (! $customer) {
            return false;
        }

        return $customer->update($data);
    }

    public function delete(int $id): bool
    {
        $customer = $this->findById($id);

        if (! $customer) {
            return false;
        }

        return (bool) $customer->delete();
    }

    public function toggleStatus(int $id): bool
    {
        $customer = $this->findById($id);

        if (! $customer) {
            return false;
        }

        $newStatus = $customer->account_status === 'active' ? 'inactive' : 'active';

        return $customer->update(['account_status' => $newStatus]);
    }

    public function getCustomerStatistics(int $id): array
    {
        $customer = $this->findById($id);

        if (! $customer) {
            return [];
        }

        return [];
    }

    /**
     * No orders module linkage in this codebase; keep hook for future use.
     */
    public function hasActiveOrders(int $id): bool
    {
        return false;
    }

    /**
     * @return string[]
     */
    public function getStatuses(): array
    {
        return ['active', 'inactive', 'suspended'];
    }
}
