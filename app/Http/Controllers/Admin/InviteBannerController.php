<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InviteBannerRequest;
use App\Models\InviteBanner;
use App\Repositories\Admin\InviteBannerRepository;
use App\Services\ActivityLogService;
use App\Services\Admin\InviteBannerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InviteBannerController extends Controller
{
    protected $inviteBannerRepository;

    protected $inviteBannerService;

    protected ActivityLogService $activityLogService;

    public function __construct(
        InviteBannerRepository $inviteBannerRepository,
        InviteBannerService $inviteBannerService,
        ActivityLogService $activityLogService
    ) {
        $this->inviteBannerRepository = $inviteBannerRepository;
        $this->inviteBannerService = $inviteBannerService;
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display a listing of invite banners
     */
    public function index(Request $request): JsonResponse|View
    {
        try {
            $filters = $request->only(['search', 'status']);
            $inviteBanners = $this->inviteBannerService->getPaginatedInviteBanners($filters, 15, $request);

            if ($request->ajax()) {
                return response()->json([
                    'invite_banners' => $inviteBanners,
                    'success' => true,
                ]);
            }

            return view('admin.promote.invite_banner', compact('inviteBanners'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'message' => 'Failed to load invite banners',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Failed to load invite banners');
        }
    }

    /**
     * Show the form for creating a new invite banner
     */
    public function create(): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Create form loaded successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to load create form',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created invite banner
     */
    public function store(InviteBannerRequest $request): JsonResponse
    {
        try {
            // Debug: Log file upload status
            \Log::info('InviteBanner Store - File check', [
                'hasFile' => $request->hasFile('background_image'),
                'allFiles' => array_keys($request->allFiles()),
                'allInput' => array_keys($request->all()),
            ]);

            $inviteBanner = $this->inviteBannerService->createInviteBanner($request->validated(), $request);

            return response()->json([
                'message' => 'Invite banner created successfully',
                'invite_banner' => $inviteBanner,
                'success' => true,
            ], 201);
        } catch (\Exception $e) {
            \Log::error('InviteBanner Store Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => 'Failed to create invite banner',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified invite banner
     */
    public function show(InviteBanner $inviteBanner, Request $request): JsonResponse
    {
        try {
            $inviteBanner->load('admin');

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logViewed(
                    Auth::user(),
                    $inviteBanner,
                    $request
                );
            }

            return response()->json([
                'invite_banner' => $inviteBanner,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to load invite banner',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified invite banner
     */
    public function edit(InviteBanner $inviteBanner, Request $request): JsonResponse
    {
        try {
            $inviteBanner->load('admin');

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logViewed(
                    Auth::user(),
                    $inviteBanner,
                    $request
                );
            }

            return response()->json([
                'invite_banner' => $inviteBanner,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to load invite banner for editing',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified invite banner
     */
    public function update(InviteBannerRequest $request, InviteBanner $inviteBanner): JsonResponse
    {
        try {
            $inviteBanner = $this->inviteBannerService->updateInviteBanner($inviteBanner, $request->validated(), $request);

            return response()->json([
                'message' => 'Invite banner updated successfully',
                'invite_banner' => $inviteBanner,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update invite banner',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified invite banner
     */
    public function destroy(InviteBanner $inviteBanner, Request $request): JsonResponse
    {
        try {
            // Log activity before deletion
            if (Auth::check()) {
                $this->activityLogService->logDeleted(
                    Auth::user(),
                    $inviteBanner,
                    $request
                );
            }

            $this->inviteBannerService->deleteInviteBannerWithReorder($inviteBanner);

            return response()->json([
                'message' => 'Invite banner deleted successfully',
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete invite banner',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Toggle invite banner status
     */
    public function toggleStatus(InviteBanner $inviteBanner): JsonResponse
    {
        try {
            $inviteBanner = $this->inviteBannerService->toggleInviteBannerStatus($inviteBanner, request());

            return response()->json([
                'message' => 'Invite banner status updated successfully',
                'invite_banner' => $inviteBanner,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to toggle invite banner status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk delete invite banners
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $request->validate([
            'invite_banner_ids' => 'required|array|min:1',
            'invite_banner_ids.*' => 'integer|exists:invite_banners,id',
        ]);

        try {
            $deletedCount = $this->inviteBannerService->bulkDeleteInviteBanners($request->invite_banner_ids);

            // Log bulk delete activity
            if (Auth::check() && $deletedCount > 0) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'bulk_deleted',
                    'Bulk deleted invite banners',
                    null,
                    ['count' => $deletedCount, 'invite_banner_ids' => $request->invite_banner_ids],
                    $request
                );
            }

            return response()->json([
                'message' => "Successfully deleted {$deletedCount} invite banner(s)",
                'deleted_count' => $deletedCount,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete invite banners',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk toggle invite banner status
     */
    public function bulkToggleStatus(Request $request): JsonResponse
    {
        $request->validate([
            'invite_banner_ids' => 'required|array|min:1',
            'invite_banner_ids.*' => 'integer|exists:invite_banners,id',
            'status' => 'required|boolean',
        ]);

        try {
            $updatedCount = $this->inviteBannerService->bulkToggleInviteBannerStatus($request->invite_banner_ids, $request->status);

            // Log bulk toggle activity
            if (Auth::check() && $updatedCount > 0) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'bulk_status_toggled',
                    'Bulk toggled invite banner status',
                    null,
                    ['count' => $updatedCount, 'status' => $request->status, 'invite_banner_ids' => $request->invite_banner_ids],
                    $request
                );
            }

            return response()->json([
                'message' => "Successfully updated {$updatedCount} invite banner(s)",
                'updated_count' => $updatedCount,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update invite banner status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get invite banner statistics
     */
    public function statistics(): JsonResponse
    {
        try {
            $stats = $this->inviteBannerService->getInviteBannerStatistics();

            return response()->json([
                'statistics' => $stats,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to load invite banner statistics',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update invite banner order
     */
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'invite_banner_orders' => 'required|array',
            'invite_banner_orders.*' => 'integer|min:0',
        ]);

        try {
            $this->inviteBannerService->updateMultipleInviteBannerOrders($request->invite_banner_orders);

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'reordered',
                    'Reordered invite banners',
                    null,
                    ['invite_banner_orders' => $request->invite_banner_orders],
                    $request
                );
            }

            return response()->json([
                'message' => 'Invite banner order updated successfully',
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update invite banner order',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
