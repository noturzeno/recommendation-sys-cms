<?php

namespace App\Repositories\Admin;

use App\Models\Popup;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PopupRepository
{
    protected $model;

    public function __construct(Popup $model)
    {
        $this->model = $model;
    }

    /**
     * Get paginated popups with filters
     */
    public function getPaginatedPopups(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with('admin');

        // Apply search filter
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title_en', 'like', "%{$search}%")
                    ->orWhere('title_tc', 'like', "%{$search}%")
                    ->orWhere('content_en', 'like', "%{$search}%")
                    ->orWhere('content_tc', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('is_active', $filters['status']);
        }

        // Apply date range filter
        if (! empty($filters['date_range'])) {
            $dateRange = $filters['date_range'];
            switch ($dateRange) {
                case 'active':
                    $query->where('start_date', '<=', now())
                        ->where('end_date', '>=', now());
                    break;
                case 'upcoming':
                    $query->where('start_date', '>', now());
                    break;
                case 'expired':
                    $query->where('end_date', '<', now());
                    break;
                case 'today':
                    $query->whereDate('start_date', '<=', now())
                        ->whereDate('end_date', '>=', now());
                    break;
                case 'this_week':
                    $query->whereBetween('start_date', [now()->startOfWeek(), now()->endOfWeek()])
                        ->orWhereBetween('end_date', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'this_month':
                    $query->whereBetween('start_date', [now()->startOfMonth(), now()->endOfMonth()])
                        ->orWhereBetween('end_date', [now()->startOfMonth(), now()->endOfMonth()]);
                    break;
            }
        }

        // Order by is_active desc (active first), then by sort_order asc, then by created_at desc
        $query->orderBy('is_active', 'desc')
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Get all popups
     */
    public function getAllPopups(): Collection
    {
        return $this->model->with('admin')->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get popup by ID
     */
    public function getPopupById(int $id): ?Popup
    {
        return $this->model->with('admin')->find($id);
    }

    /**
     * Get active popups
     */
    public function getActivePopups(): Collection
    {
        return $this->model->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get upcoming popups
     */
    public function getUpcomingPopups(): Collection
    {
        return $this->model->where('is_active', true)
            ->where('start_date', '>', now())
            ->orderBy('start_date', 'asc')
            ->get();
    }

    /**
     * Get expired popups
     */
    public function getExpiredPopups(): Collection
    {
        return $this->model->where('end_date', '<', now())
            ->orderBy('end_date', 'desc')
            ->get();
    }

    /**
     * Create a new popup
     */
    public function createPopup(array $data): Popup
    {
        $data['admin_id'] = auth()->id();

        return $this->model->create($data);
    }

    /**
     * Update popup
     */
    public function updatePopup(Popup $popup, array $data): Popup
    {
        $popup->update($data);

        return $popup->fresh();
    }

    /**
     * Delete popup
     */
    public function deletePopup(Popup $popup): bool
    {
        return $popup->delete();
    }

    /**
     * Toggle popup status
     */
    public function togglePopupStatus(Popup $popup): Popup
    {
        $popup->update(['is_active' => ! $popup->is_active]);

        return $popup->fresh();
    }

    /**
     * Bulk delete popups
     */
    public function bulkDeletePopups(array $popupIds): int
    {
        return $this->model->whereIn('id', $popupIds)->delete();
    }

    /**
     * Bulk toggle popup status
     */
    public function bulkTogglePopupStatus(array $popupIds, bool $status): int
    {
        return $this->model->whereIn('id', $popupIds)->update(['is_active' => $status]);
    }

    /**
     * Get popup statistics
     */
    public function getPopupStatistics(): array
    {
        $total = $this->model->count();
        $active = $this->model->where('is_active', true)->count();
        $inactive = $this->model->where('is_active', false)->count();
        $upcoming = $this->model->where('start_date', '>', now())->count();
        $expired = $this->model->where('end_date', '<', now())->count();
        $current = $this->model->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->count();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'upcoming' => $upcoming,
            'expired' => $expired,
            'current' => $current,
        ];
    }

    /**
     * Get popups by date range
     */
    public function getPopupsByDateRange(string $startDate, string $endDate): Collection
    {
        return $this->model->whereBetween('start_date', [$startDate, $endDate])
            ->orWhereBetween('end_date', [$startDate, $endDate])
            ->orderBy('start_date', 'asc')
            ->get();
    }

    /**
     * Get popups expiring soon (within specified days)
     */
    public function getPopupsExpiringSoon(int $days = 7): Collection
    {
        $expiryDate = now()->addDays($days);

        return $this->model->where('is_active', true)
            ->where('end_date', '<=', $expiryDate)
            ->where('end_date', '>=', now())
            ->orderBy('end_date', 'asc')
            ->get();
    }

    /**
     * Update popup sort order
     */
    public function updatePopupOrder(int $popupId, int $newOrder): bool
    {
        return $this->model->where('id', $popupId)->update(['sort_order' => $newOrder]);
    }

    /**
     * Update multiple popup orders
     */
    public function updateMultiplePopupOrders(array $popupOrders): bool
    {
        foreach ($popupOrders as $popupId => $sortOrder) {
            $this->model->where('id', $popupId)->update(['sort_order' => $sortOrder]);
        }

        return true;
    }

    /**
     * Get next sort order for new popup
     */
    public function getNextSortOrder(): int
    {
        $maxOrder = $this->model->max('sort_order') ?? 0;

        return $maxOrder + 1;
    }

    /**
     * Reorder popups when one is deleted
     */
    public function reorderAfterDelete(int $deletedSortOrder): void
    {
        $this->model->where('sort_order', '>', $deletedSortOrder)
            ->decrement('sort_order');
    }
}
