<?php

namespace App\Services\Admin;

use App\Models\InviteBanner;
use App\Repositories\Admin\InviteBannerRepository;
use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InviteBannerService
{
    protected $inviteBannerRepository;

    protected ActivityLogService $activityLogService;

    public function __construct(InviteBannerRepository $inviteBannerRepository, ActivityLogService $activityLogService)
    {
        $this->inviteBannerRepository = $inviteBannerRepository;
        $this->activityLogService = $activityLogService;
    }

    /**
     * Create a new invite banner
     */
    public function createInviteBanner(array $data, ?Request $request = null): InviteBanner
    {
        // Add admin_id to the data
        $data['admin_id'] = auth()->id();

        // Set sort order for new invite banner
        $data['sort_order'] = $this->inviteBannerRepository->getNextSortOrder();

        // Handle image upload - files must be accessed from request, not validated data
        // First, remove background_image from validated data if it exists (it shouldn't be there)
        unset($data['background_image']);

        // Then check for file upload from request - check multiple ways to ensure we catch it
        if ($request) {
            $file = null;

            // Try hasFile first
            if ($request->hasFile('background_image')) {
                $file = $request->file('background_image');
            }
            // Also check allFiles as fallback
            elseif ($request->has('background_image') && $request->file('background_image')) {
                $file = $request->file('background_image');
            }
            // Check allFiles array directly
            elseif (isset($request->allFiles()['background_image'])) {
                $file = $request->allFiles()['background_image'];
            }

            if ($file && $file->isValid()) {
                try {
                    $imagePath = $file->store('invite_banners', 'public');
                    $data['background_image'] = $imagePath;
                    \Log::info('Background image stored successfully', ['path' => $imagePath]);
                } catch (\Exception $e) {
                    \Log::error('Failed to store background_image: '.$e->getMessage(), [
                        'file_name' => $file->getClientOriginalName(),
                        'file_size' => $file->getSize(),
                        'error' => $e->getMessage(),
                    ]);
                    throw new \Exception('Failed to upload background image: '.$e->getMessage());
                }
            } elseif ($request->filled('background_image_url')) {
                $data['background_image'] = $request->input('background_image_url');
            } else {
                \Log::info('No background_image file found in request', [
                    'hasFile' => $request->hasFile('background_image'),
                    'hasInput' => $request->has('background_image'),
                    'allFiles' => array_keys($request->allFiles()),
                ]);
            }
        }

        unset($data['background_image_url']);

        $inviteBanner = $this->inviteBannerRepository->createInviteBanner($data);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logCreated(
                Auth::user(),
                $inviteBanner,
                $request
            );
        }

        return $inviteBanner;
    }

    /**
     * Update an existing invite banner
     */
    public function updateInviteBanner(InviteBanner $inviteBanner, array $data, ?Request $request = null): InviteBanner
    {
        // Handle image upload - files must be accessed from request, not validated data
        // First, handle current_background_image if provided
        $currentBackgroundImage = $data['current_background_image'] ?? null;
        unset($data['background_image'], $data['current_background_image']);

        // Then check for file upload from request - check multiple ways to ensure we catch it
        if ($request) {
            $file = null;

            // Try hasFile first
            if ($request->hasFile('background_image')) {
                $file = $request->file('background_image');
            }
            // Also check allFiles as fallback
            elseif ($request->has('background_image') && $request->file('background_image')) {
                $file = $request->file('background_image');
            }
            // Check allFiles array directly
            elseif (isset($request->allFiles()['background_image'])) {
                $file = $request->allFiles()['background_image'];
            }

            if ($file && $file->isValid()) {
                try {
                    // Delete old image if exists
                    if ($inviteBanner->background_image && Storage::disk('public')->exists($inviteBanner->background_image)) {
                        Storage::disk('public')->delete($inviteBanner->background_image);
                    }

                    // Store new image
                    $imagePath = $file->store('invite_banners', 'public');
                    $data['background_image'] = $imagePath;
                    \Log::info('Background image updated successfully', ['path' => $imagePath]);
                } catch (\Exception $e) {
                    \Log::error('Failed to store background_image: '.$e->getMessage(), [
                        'file_name' => $file->getClientOriginalName(),
                        'file_size' => $file->getSize(),
                        'error' => $e->getMessage(),
                    ]);
                    throw new \Exception('Failed to upload background image: '.$e->getMessage());
                }
            } elseif ($request->filled('background_image_url')) {
                if ($inviteBanner->background_image && ! str_starts_with((string) $inviteBanner->background_image, 'http') && Storage::disk('public')->exists($inviteBanner->background_image)) {
                    Storage::disk('public')->delete($inviteBanner->background_image);
                }
                $data['background_image'] = $request->input('background_image_url');
            } elseif ($currentBackgroundImage && ! empty($currentBackgroundImage)) {
                // Keep current image if no new image uploaded
                $data['background_image'] = $currentBackgroundImage;
            }
            // If no new file and no current_background_image, don't include background_image in data
            // This preserves the existing image value
        }

        unset($data['background_image_url']);

        $originalData = $inviteBanner->toArray();
        $updatedInviteBanner = $this->inviteBannerRepository->updateInviteBanner($inviteBanner, $data);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logUpdated(
                Auth::user(),
                $updatedInviteBanner,
                $originalData,
                $request
            );
        }

        return $updatedInviteBanner;
    }

    /**
     * Delete an invite banner
     */
    public function deleteInviteBanner(InviteBanner $inviteBanner, ?Request $request = null): bool
    {
        // Delete associated image file if exists
        if ($inviteBanner->background_image && ! str_starts_with((string) $inviteBanner->background_image, 'http') && Storage::disk('public')->exists($inviteBanner->background_image)) {
            Storage::disk('public')->delete($inviteBanner->background_image);
        }

        $result = $this->inviteBannerRepository->deleteInviteBanner($inviteBanner);

        // Log activity if user is authenticated
        if (Auth::check() && $result && $request) {
            $this->activityLogService->logDeleted(
                Auth::user(),
                $inviteBanner,
                $request
            );
        }

        return $result;
    }

    /**
     * Toggle invite banner status
     */
    public function toggleInviteBannerStatus(InviteBanner $inviteBanner, ?Request $request = null): InviteBanner
    {
        $oldStatus = $inviteBanner->is_active;
        $updatedInviteBanner = $this->inviteBannerRepository->toggleInviteBannerStatus($inviteBanner);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logAction(
                Auth::user(),
                'status_toggled',
                'Invite banner status toggled',
                $updatedInviteBanner,
                ['old_status' => $oldStatus, 'new_status' => $updatedInviteBanner->is_active],
                $request
            );
        }

        return $updatedInviteBanner;
    }

    /**
     * Bulk delete invite banners
     */
    public function bulkDeleteInviteBanners(array $inviteBannerIds): int
    {
        // Get invite banners before deletion to delete their images
        $inviteBanners = InviteBanner::whereIn('id', $inviteBannerIds)->get();

        // Delete associated image files
        foreach ($inviteBanners as $inviteBanner) {
            if ($inviteBanner->background_image && Storage::disk('public')->exists($inviteBanner->background_image)) {
                Storage::disk('public')->delete($inviteBanner->background_image);
            }
        }

        return $this->inviteBannerRepository->bulkDeleteInviteBanners($inviteBannerIds);
    }

    /**
     * Bulk toggle invite banner status
     */
    public function bulkToggleInviteBannerStatus(array $inviteBannerIds, bool $status): int
    {
        return $this->inviteBannerRepository->bulkToggleInviteBannerStatus($inviteBannerIds, $status);
    }

    /**
     * Get invite banner statistics
     */
    public function getInviteBannerStatistics(): array
    {
        return $this->inviteBannerRepository->getInviteBannerStatistics();
    }

    /**
     * Get paginated invite banners with filters
     */
    public function getPaginatedInviteBanners(array $filters = [], int $perPage = 15, ?Request $request = null): LengthAwarePaginator
    {
        $inviteBanners = $this->inviteBannerRepository->getPaginatedInviteBanners($filters, $perPage);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logAction(
                Auth::user(),
                'viewed',
                'Viewed invite banners list',
                null,
                ['filters' => $filters, 'total' => $inviteBanners->total()],
                $request
            );
        }

        return $inviteBanners;
    }

    /**
     * Get all invite banners
     */
    public function getAllInviteBanners(): Collection
    {
        return $this->inviteBannerRepository->getAllInviteBanners();
    }

    /**
     * Get active invite banners
     */
    public function getActiveInviteBanners(): Collection
    {
        return $this->inviteBannerRepository->getActiveInviteBanners();
    }

    /**
     * Update invite banner order
     */
    public function updateInviteBannerOrder(int $inviteBannerId, int $newOrder): bool
    {
        return $this->inviteBannerRepository->updateInviteBannerOrder($inviteBannerId, $newOrder);
    }

    /**
     * Update multiple invite banner orders
     */
    public function updateMultipleInviteBannerOrders(array $inviteBannerOrders): bool
    {
        return $this->inviteBannerRepository->updateMultipleInviteBannerOrders($inviteBannerOrders);
    }

    /**
     * Delete invite banner and reorder remaining invite banners
     */
    public function deleteInviteBannerWithReorder(InviteBanner $inviteBanner): bool
    {
        // Delete associated image file if exists
        if ($inviteBanner->background_image && Storage::disk('public')->exists($inviteBanner->background_image)) {
            Storage::disk('public')->delete($inviteBanner->background_image);
        }

        $deletedSortOrder = $inviteBanner->sort_order;
        $deleted = $this->inviteBannerRepository->deleteInviteBanner($inviteBanner);

        if ($deleted) {
            $this->inviteBannerRepository->reorderAfterDelete($deletedSortOrder);
        }

        return $deleted;
    }
}
