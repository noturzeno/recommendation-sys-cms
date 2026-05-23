<?php

namespace App\Repositories\Admin;

use App\Models\InviteBanner;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class InviteBannerRepository
{
    protected $model;

    public function __construct(InviteBanner $model)
    {
        $this->model = $model;
    }

    /**
     * Get paginated invite banners with filters
     */
    public function getPaginatedInviteBanners(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with('admin');

        // Apply search filter
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('text_en', 'like', "%{$search}%")
                    ->orWhere('text_tc', 'like', "%{$search}%")
                    ->orWhere('btntext_en', 'like', "%{$search}%")
                    ->orWhere('btntext_tc', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('is_active', $filters['status']);
        }

        // Order by is_active desc (active first), then by sort_order asc, then by created_at desc
        $query->orderBy('is_active', 'desc')
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Get all invite banners
     */
    public function getAllInviteBanners(): Collection
    {
        return $this->model->with('admin')->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get invite banner by ID
     */
    public function getInviteBannerById(int $id): ?InviteBanner
    {
        return $this->model->with('admin')->find($id);
    }

    /**
     * Get active invite banners
     */
    public function getActiveInviteBanners(): Collection
    {
        return $this->model->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Create a new invite banner
     */
    public function createInviteBanner(array $data): InviteBanner
    {
        $data['admin_id'] = auth()->id();

        return $this->model->create($data);
    }

    /**
     * Update invite banner
     */
    public function updateInviteBanner(InviteBanner $inviteBanner, array $data): InviteBanner
    {
        $inviteBanner->update($data);

        return $inviteBanner->fresh();
    }

    /**
     * Delete invite banner
     */
    public function deleteInviteBanner(InviteBanner $inviteBanner): bool
    {
        return $inviteBanner->delete();
    }

    /**
     * Toggle invite banner status
     */
    public function toggleInviteBannerStatus(InviteBanner $inviteBanner): InviteBanner
    {
        $inviteBanner->update(['is_active' => ! $inviteBanner->is_active]);

        return $inviteBanner->fresh();
    }

    /**
     * Bulk delete invite banners
     */
    public function bulkDeleteInviteBanners(array $inviteBannerIds): int
    {
        return $this->model->whereIn('id', $inviteBannerIds)->delete();
    }

    /**
     * Bulk toggle invite banner status
     */
    public function bulkToggleInviteBannerStatus(array $inviteBannerIds, bool $status): int
    {
        return $this->model->whereIn('id', $inviteBannerIds)->update(['is_active' => $status]);
    }

    /**
     * Get invite banner statistics
     */
    public function getInviteBannerStatistics(): array
    {
        $total = $this->model->count();
        $active = $this->model->where('is_active', true)->count();
        $inactive = $this->model->where('is_active', false)->count();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
        ];
    }

    /**
     * Update invite banner sort order
     */
    public function updateInviteBannerOrder(int $inviteBannerId, int $newOrder): bool
    {
        return $this->model->where('id', $inviteBannerId)->update(['sort_order' => $newOrder]);
    }

    /**
     * Update multiple invite banner orders
     */
    public function updateMultipleInviteBannerOrders(array $inviteBannerOrders): bool
    {
        foreach ($inviteBannerOrders as $inviteBannerId => $sortOrder) {
            $this->model->where('id', $inviteBannerId)->update(['sort_order' => $sortOrder]);
        }

        return true;
    }

    /**
     * Get next sort order for new invite banner
     */
    public function getNextSortOrder(): int
    {
        $maxOrder = $this->model->max('sort_order') ?? 0;

        return $maxOrder + 1;
    }

    /**
     * Reorder invite banners when one is deleted
     */
    public function reorderAfterDelete(int $deletedSortOrder): void
    {
        $this->model->where('sort_order', '>', $deletedSortOrder)
            ->decrement('sort_order');
    }
}
