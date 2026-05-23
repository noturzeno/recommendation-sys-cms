<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ClickTrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClickTrackingController extends Controller
{
    protected $clickTrackingService;

    public function __construct(ClickTrackingService $clickTrackingService)
    {
        $this->clickTrackingService = $clickTrackingService;
    }

    /**
     * Record a course click
     */
    public function recordCourseClick(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|integer',
            'element_type' => 'string|in:course_card,course_title,course_image,course_price,course_category',
            'element_name' => 'string|nullable',
            'metadata' => 'array|nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $click = $this->clickTrackingService->recordCourseClick(
                $request,
                $request->course_id,
                $request->element_type ?? 'course_card',
                $request->element_name,
                $request->metadata ?? []
            );

            return response()->json([
                'success' => true,
                'message' => 'Course click recorded successfully',
                'data' => $click,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record course click',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Record a timeslot click
     */
    public function recordTimeslotClick(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'timeslot_id' => 'required|integer|exists:course_timeslots,id',
            'course_id' => 'integer|exists:courses,id',
            'metadata' => 'array|nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $click = $this->clickTrackingService->recordTimeslotClick(
                $request,
                $request->timeslot_id,
                $request->course_id,
                $request->metadata ?? []
            );

            return response()->json([
                'success' => true,
                'message' => 'Timeslot click recorded successfully',
                'data' => $click,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record timeslot click',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Record a vendor click
     */
    public function recordVendorClick(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'vendor_id' => 'required|integer|exists:users,id',
            'element_type' => 'string|in:vendor_name,vendor_info,vendor_company,vendor_email',
            'metadata' => 'array|nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $click = $this->clickTrackingService->recordVendorClick(
                $request,
                $request->vendor_id,
                $request->element_type ?? 'vendor_name',
                $request->metadata ?? []
            );

            return response()->json([
                'success' => true,
                'message' => 'Vendor click recorded successfully',
                'data' => $click,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record vendor click',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Record a filter option click
     */
    public function recordFilterClick(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'filter_type' => 'required|string',
            'filter_value' => 'required|string',
            'metadata' => 'array|nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $click = $this->clickTrackingService->recordFilterClick(
                $request,
                $request->filter_type,
                $request->filter_value,
                $request->metadata ?? []
            );

            return response()->json([
                'success' => true,
                'message' => 'Filter click recorded successfully',
                'data' => $click,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record filter click',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Record a shop detail view
     */
    public function recordShopView(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'shop_id' => 'required|integer|exists:shops,id',
            'category_id' => 'nullable|integer|exists:categories,id',
            'metadata' => 'array|nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $click = $this->clickTrackingService->recordShopView(
                $request,
                (int) $request->shop_id,
                $request->filled('category_id') ? (int) $request->category_id : null,
                $request->metadata ?? []
            );

            return response()->json([
                'success' => true,
                'message' => 'Shop view recorded successfully',
                'data' => $click,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record shop view',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Record a page view
     */
    public function recordPageView(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'page_url' => 'required|url',
            'element_type' => 'string|nullable',
            'element_name' => 'string|nullable',
            'metadata' => 'array|nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $pageView = $this->clickTrackingService->recordPageView(
                $request,
                $request->page_url,
                $request->element_type ?? 'page_view',
                $request->element_name,
                $request->metadata ?? []
            );

            return response()->json([
                'success' => true,
                'message' => 'Page view recorded successfully',
                'data' => $pageView,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record page view',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get click analytics dashboard data
     */
    public function getDashboardData(Request $request): JsonResponse
    {
        $days = $request->get('days', 30);

        try {
            $data = $this->clickTrackingService->getDashboardData($days);

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get dashboard data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get popular courses
     */
    public function getPopularCourses(Request $request): JsonResponse
    {
        $days = $request->get('days', 30);
        $limit = $request->get('limit', 20);

        try {
            $courses = $this->clickTrackingService->getPopularCourses($days, $limit);

            return response()->json([
                'success' => true,
                'data' => $courses,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get popular courses',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get popular timeslots
     */
    public function getPopularTimeslots(Request $request): JsonResponse
    {
        $days = $request->get('days', 30);
        $limit = $request->get('limit', 20);

        try {
            $timeslots = $this->clickTrackingService->getPopularTimeslots($days, $limit);

            return response()->json([
                'success' => true,
                'data' => $timeslots,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get popular timeslots',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get popular vendors
     */
    public function getPopularVendors(Request $request): JsonResponse
    {
        $days = $request->get('days', 30);
        $limit = $request->get('limit', 20);

        try {
            $vendors = $this->clickTrackingService->getPopularVendors($days, $limit);

            return response()->json([
                'success' => true,
                'data' => $vendors,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get popular vendors',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get popular filter options
     */
    public function getPopularFilters(Request $request): JsonResponse
    {
        $days = $request->get('days', 30);
        $limit = $request->get('limit', 20);

        try {
            $filters = $this->clickTrackingService->getPopularFilters($days, $limit);

            return response()->json([
                'success' => true,
                'data' => $filters,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get popular filters',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
