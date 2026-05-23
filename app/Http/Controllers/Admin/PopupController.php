<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PopupRequest;
use App\Models\Popup;
use App\Repositories\Admin\PopupRepository;
use App\Services\ActivityLogService;
use App\Services\Admin\PopupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PopupController extends Controller
{
    protected $popupRepository;

    protected $popupService;

    protected ActivityLogService $activityLogService;

    public function __construct(
        PopupRepository $popupRepository,
        PopupService $popupService,
        ActivityLogService $activityLogService
    ) {
        $this->popupRepository = $popupRepository;
        $this->popupService = $popupService;
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display a listing of popups
     */
    public function index(Request $request): JsonResponse|View
    {
        try {
            $filters = $request->only(['search', 'status', 'date_range']);
            $popups = $this->popupService->getPaginatedPopups($filters, 15, $request);

            if ($request->ajax()) {
                return response()->json([
                    'popups' => $popups,
                    'success' => true,
                ]);
            }

            return view('admin.promote.popup', compact('popups'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'message' => 'Failed to load popups',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Failed to load popups');
        }
    }

    /**
     * Show the form for creating a new popup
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
     * Store a newly created popup
     */
    public function store(PopupRequest $request): JsonResponse
    {
        try {
            $popup = $this->popupService->createPopup($request->validated(), $request);

            return response()->json([
                'message' => 'Popup created successfully',
                'popup' => $popup,
                'success' => true,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create popup',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified popup
     */
    public function show(Popup $popup, Request $request): JsonResponse
    {
        try {
            $popup->load('admin');

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logViewed(
                    Auth::user(),
                    $popup,
                    $request
                );
            }

            return response()->json([
                'popup' => $popup,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to load popup',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified popup
     */
    public function edit(Popup $popup, Request $request): JsonResponse
    {
        try {
            $popup->load('admin');

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logViewed(
                    Auth::user(),
                    $popup,
                    $request
                );
            }

            return response()->json([
                'popup' => $popup,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to load popup for editing',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified popup
     */
    public function update(PopupRequest $request, Popup $popup): JsonResponse
    {
        try {
            $popup = $this->popupService->updatePopup($popup, $request->validated(), $request);

            return response()->json([
                'message' => 'Popup updated successfully',
                'popup' => $popup,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update popup',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified popup
     */
    public function destroy(Popup $popup, Request $request): JsonResponse
    {
        try {
            // Log activity before deletion
            if (Auth::check()) {
                $this->activityLogService->logDeleted(
                    Auth::user(),
                    $popup,
                    $request
                );
            }

            $this->popupService->deletePopupWithReorder($popup);

            return response()->json([
                'message' => 'Popup deleted successfully',
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete popup',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Toggle popup status
     */
    public function toggleStatus(Popup $popup): JsonResponse
    {
        try {
            $popup = $this->popupService->togglePopupStatus($popup, request());

            return response()->json([
                'message' => 'Popup status updated successfully',
                'popup' => $popup,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to toggle popup status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk delete popups
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $request->validate([
            'popup_ids' => 'required|array|min:1',
            'popup_ids.*' => 'integer|exists:popups,id',
        ]);

        try {
            $deletedCount = $this->popupService->bulkDeletePopups($request->popup_ids);

            // Log bulk delete activity
            if (Auth::check() && $deletedCount > 0) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'bulk_deleted',
                    'Bulk deleted popups',
                    null,
                    ['count' => $deletedCount, 'popup_ids' => $request->popup_ids],
                    $request
                );
            }

            return response()->json([
                'message' => "Successfully deleted {$deletedCount} popup(s)",
                'deleted_count' => $deletedCount,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete popups',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk toggle popup status
     */
    public function bulkToggleStatus(Request $request): JsonResponse
    {
        $request->validate([
            'popup_ids' => 'required|array|min:1',
            'popup_ids.*' => 'integer|exists:popups,id',
            'status' => 'required|boolean',
        ]);

        try {
            $updatedCount = $this->popupService->bulkTogglePopupStatus($request->popup_ids, $request->status);

            // Log bulk toggle activity
            if (Auth::check() && $updatedCount > 0) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'bulk_status_toggled',
                    'Bulk toggled popup status',
                    null,
                    ['count' => $updatedCount, 'status' => $request->status, 'popup_ids' => $request->popup_ids],
                    $request
                );
            }

            return response()->json([
                'message' => "Successfully updated {$updatedCount} popup(s)",
                'updated_count' => $updatedCount,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update popup status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get popup statistics
     */
    public function statistics(): JsonResponse
    {
        try {
            $stats = $this->popupService->getPopupStatistics();

            return response()->json([
                'statistics' => $stats,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to load popup statistics',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update popup order
     */
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'popup_orders' => 'required|array',
            'popup_orders.*' => 'integer|min:0',
        ]);

        try {
            $this->popupService->updateMultiplePopupOrders($request->popup_orders);

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'reordered',
                    'Reordered popups',
                    null,
                    ['popup_orders' => $request->popup_orders],
                    $request
                );
            }

            return response()->json([
                'message' => 'Popup order updated successfully',
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update popup order',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
