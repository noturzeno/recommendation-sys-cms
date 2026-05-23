<?php

namespace App\Services\Admin;

use App\Models\Popup;
use App\Repositories\Admin\PopupRepository;
use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PopupService
{
    protected $popupRepository;

    protected ActivityLogService $activityLogService;

    public function __construct(PopupRepository $popupRepository, ActivityLogService $activityLogService)
    {
        $this->popupRepository = $popupRepository;
        $this->activityLogService = $activityLogService;
    }

    /**
     * Create a new popup
     */
    public function createPopup(array $data, ?Request $request = null): Popup
    {
        // Add admin_id to the data
        $data['admin_id'] = auth()->id();

        // Set sort order for new popup
        $data['sort_order'] = $this->popupRepository->getNextSortOrder();

        // Validate date range
        $this->validateDateRange($data['start_date'], $data['end_date']);

        // Handle image upload
        if ($request && $request->hasFile('image')) {
            $imagePath = $request->file('image')->store('popups', 'public');
            $data['image_url'] = $imagePath;
        } elseif ($request && $request->filled('picked_image_url')) {
            $data['image_url'] = $request->input('picked_image_url');
        } elseif (isset($data['image'])) {
            // Handle if image is passed directly in data array
            $imagePath = $data['image']->store('popups', 'public');
            $data['image_url'] = $imagePath;
            unset($data['image']);
        }

        // Remove image from data if not uploaded
        unset($data['image'], $data['picked_image_url']);

        $popup = $this->popupRepository->createPopup($data);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logCreated(
                Auth::user(),
                $popup,
                $request
            );
        }

        return $popup;
    }

    /**
     * Update an existing popup
     */
    public function updatePopup(Popup $popup, array $data, ?Request $request = null): Popup
    {
        // Validate date range if dates are being updated
        if (isset($data['start_date']) || isset($data['end_date'])) {
            $startDate = $data['start_date'] ?? $popup->start_date;
            $endDate = $data['end_date'] ?? $popup->end_date;
            $this->validateDateRange($startDate, $endDate);
        }

        // Handle image upload
        if ($request && $request->hasFile('image')) {
            // Delete old image if exists
            if ($popup->image_url && Storage::disk('public')->exists($popup->image_url)) {
                Storage::disk('public')->delete($popup->image_url);
            }

            // Store new image
            $imagePath = $request->file('image')->store('popups', 'public');
            $data['image_url'] = $imagePath;
        } elseif (isset($data['image'])) {
            // Handle if image is passed directly in data array
            // Delete old image if exists
            if ($popup->image_url && Storage::disk('public')->exists($popup->image_url)) {
                Storage::disk('public')->delete($popup->image_url);
            }

            // Store new image
            $imagePath = $data['image']->store('popups', 'public');
            $data['image_url'] = $imagePath;
            unset($data['image']);
        } elseif ($request && $request->filled('picked_image_url')) {
            if ($popup->image_url && ! str_starts_with((string) $popup->image_url, 'http') && Storage::disk('public')->exists($popup->image_url)) {
                Storage::disk('public')->delete($popup->image_url);
            }
            $data['image_url'] = $request->input('picked_image_url');
        } elseif (isset($data['current_image_url'])) {
            // Keep current image if no new image uploaded
            $data['image_url'] = $data['current_image_url'];
            unset($data['current_image_url']);
        }

        // Remove image from data if not uploaded
        unset($data['image'], $data['picked_image_url']);

        $originalData = $popup->toArray();
        $updatedPopup = $this->popupRepository->updatePopup($popup, $data);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logUpdated(
                Auth::user(),
                $updatedPopup,
                $originalData,
                $request
            );
        }

        return $updatedPopup;
    }

    /**
     * Delete a popup
     */
    public function deletePopup(Popup $popup, ?Request $request = null): bool
    {
        // Delete associated image file if exists
        if ($popup->image_url && Storage::disk('public')->exists($popup->image_url)) {
            Storage::disk('public')->delete($popup->image_url);
        }

        $result = $this->popupRepository->deletePopup($popup);

        // Log activity if user is authenticated
        if (Auth::check() && $result && $request) {
            $this->activityLogService->logDeleted(
                Auth::user(),
                $popup,
                $request
            );
        }

        return $result;
    }

    /**
     * Toggle popup status
     */
    public function togglePopupStatus(Popup $popup, ?Request $request = null): Popup
    {
        $oldStatus = $popup->is_active;
        $updatedPopup = $this->popupRepository->togglePopupStatus($popup);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logAction(
                Auth::user(),
                'status_toggled',
                'Popup status toggled',
                $updatedPopup,
                ['old_status' => $oldStatus, 'new_status' => $updatedPopup->is_active],
                $request
            );
        }

        return $updatedPopup;
    }

    /**
     * Bulk delete popups
     */
    public function bulkDeletePopups(array $popupIds): int
    {
        // Get popups before deletion to delete their images
        $popups = Popup::whereIn('id', $popupIds)->get();

        // Delete associated image files
        foreach ($popups as $popup) {
            if ($popup->image_url && Storage::disk('public')->exists($popup->image_url)) {
                Storage::disk('public')->delete($popup->image_url);
            }
        }

        return $this->popupRepository->bulkDeletePopups($popupIds);
    }

    /**
     * Bulk toggle popup status
     */
    public function bulkTogglePopupStatus(array $popupIds, bool $status): int
    {
        return $this->popupRepository->bulkTogglePopupStatus($popupIds, $status);
    }

    /**
     * Get popup statistics
     */
    public function getPopupStatistics(): array
    {
        return $this->popupRepository->getPopupStatistics();
    }

    /**
     * Get paginated popups with filters
     */
    public function getPaginatedPopups(array $filters = [], int $perPage = 15, ?Request $request = null): LengthAwarePaginator
    {
        $popups = $this->popupRepository->getPaginatedPopups($filters, $perPage);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logAction(
                Auth::user(),
                'viewed',
                'Viewed popups list',
                null,
                ['filters' => $filters, 'total' => $popups->total()],
                $request
            );
        }

        return $popups;
    }

    /**
     * Get all popups
     */
    public function getAllPopups(): Collection
    {
        return $this->popupRepository->getAllPopups();
    }

    /**
     * Get active popups
     */
    public function getActivePopups(): Collection
    {
        return $this->popupRepository->getActivePopups();
    }

    /**
     * Get upcoming popups
     */
    public function getUpcomingPopups(): Collection
    {
        return $this->popupRepository->getUpcomingPopups();
    }

    /**
     * Get expired popups
     */
    public function getExpiredPopups(): Collection
    {
        return $this->popupRepository->getExpiredPopups();
    }

    /**
     * Get popups by date range
     */
    public function getPopupsByDateRange(string $startDate, string $endDate): Collection
    {
        return $this->popupRepository->getPopupsByDateRange($startDate, $endDate);
    }

    /**
     * Get popups expiring soon
     */
    public function getPopupsExpiringSoon(int $days = 7): Collection
    {
        return $this->popupRepository->getPopupsExpiringSoon($days);
    }

    /**
     * Validate date range
     */
    protected function validateDateRange(string $startDate, string $endDate): void
    {
        if (strtotime($startDate) > strtotime($endDate)) {
            throw new \InvalidArgumentException('Start date must be before or equal to end date.');
        }
    }

    /**
     * Check if popup is currently active
     */
    public function isPopupActive(Popup $popup): bool
    {
        $now = now();

        return $popup->is_active &&
               $popup->start_date <= $now &&
               $popup->end_date >= $now;
    }

    /**
     * Get popup status
     */
    public function getPopupStatus(Popup $popup): string
    {
        if (! $popup->is_active) {
            return 'inactive';
        }

        $now = now();

        if ($popup->start_date > $now) {
            return 'upcoming';
        }

        if ($popup->end_date < $now) {
            return 'expired';
        }

        return 'active';
    }

    /**
     * Get popup status badge class
     */
    public function getPopupStatusBadgeClass(Popup $popup): string
    {
        $status = $this->getPopupStatus($popup);

        return match ($status) {
            'active' => 'bg-green-100 text-green-800',
            'upcoming' => 'bg-blue-100 text-blue-800',
            'expired' => 'bg-red-100 text-red-800',
            'inactive' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Get popup status text
     */
    public function getPopupStatusText(Popup $popup): string
    {
        $status = $this->getPopupStatus($popup);

        return match ($status) {
            'active' => 'Active',
            'upcoming' => 'Upcoming',
            'expired' => 'Expired',
            'inactive' => 'Inactive',
            default => 'Unknown'
        };
    }

    /**
     * Update popup order
     */
    public function updatePopupOrder(int $popupId, int $newOrder): bool
    {
        return $this->popupRepository->updatePopupOrder($popupId, $newOrder);
    }

    /**
     * Update multiple popup orders
     */
    public function updateMultiplePopupOrders(array $popupOrders): bool
    {
        return $this->popupRepository->updateMultiplePopupOrders($popupOrders);
    }

    /**
     * Delete popup and reorder remaining popups
     */
    public function deletePopupWithReorder(Popup $popup): bool
    {
        // Delete associated image file if exists
        if ($popup->image_url && Storage::disk('public')->exists($popup->image_url)) {
            Storage::disk('public')->delete($popup->image_url);
        }

        $deletedSortOrder = $popup->sort_order;
        $deleted = $this->popupRepository->deletePopup($popup);

        if ($deleted) {
            $this->popupRepository->reorderAfterDelete($deletedSortOrder);
        }

        return $deleted;
    }
}
