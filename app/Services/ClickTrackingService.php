<?php

namespace App\Services;

use App\Models\ClickTracking;
use App\Models\Customer;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ClickTrackingService
{
    /**
     * Record a click event
     */
    public function recordClick(array $data): ClickTracking
    {
        try {
            $clickData = [
                'event_type' => $data['event_type'],
                'element_type' => $data['element_type'],
                'element_id' => $data['element_id'] ?? null,
                'element_name' => $data['element_name'] ?? null,
                'page_url' => $data['page_url'],
                'referrer_url' => $data['referrer_url'] ?? null,
                'user_agent' => $data['user_agent'] ?? null,
                'ip_address' => $data['ip_address'] ?? null,
                'session_id' => $data['session_id'] ?? null,
                'user_id' => $data['user_id'] ?? null,
                'customer_id' => $data['customer_id'] ?? null,
                'metadata' => $data['metadata'] ?? null,
                'clicked_at' => $data['clicked_at'] ?? now(),
            ];

            return ClickTracking::create($clickData);
        } catch (\Exception $e) {
            Log::error('Failed to record click tracking: '.$e->getMessage(), [
                'data' => $data,
                'exception' => $e,
            ]);
            throw $e;
        }
    }

    /**
     * Record a course click (course module removed - records generic click).
     */
    public function recordCourseClick(Request $request, $courseId, $elementType = 'course_card', $elementName = null, $metadata = []): ClickTracking
    {
        $elementName = $elementName ?? "Item #{$courseId}";

        return $this->recordClick(array_merge([
            'event_type' => 'course_click',
            'element_type' => $elementType,
            'element_id' => $courseId,
            'element_name' => $elementName,
            'page_url' => $request->fullUrl(),
            'referrer_url' => $request->header('referer'),
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
            'session_id' => $this->getSessionId($request),
            'metadata' => $metadata,
        ], $this->actorIdsFromRequest($request)));
    }

    /**
     * Record a timeslot click (course module removed - records generic click).
     */
    public function recordTimeslotClick(Request $request, $timeslotId, $courseId = null, $metadata = []): ClickTracking
    {
        return $this->recordClick(array_merge([
            'event_type' => 'timeslot_click',
            'element_type' => 'timeslot',
            'element_id' => $timeslotId,
            'element_name' => "Timeslot #{$timeslotId}",
            'page_url' => $request->fullUrl(),
            'referrer_url' => $request->header('referer'),
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
            'session_id' => $this->getSessionId($request),
            'metadata' => $metadata,
        ], $this->actorIdsFromRequest($request)));
    }

    /**
     * Record a vendor click
     */
    public function recordVendorClick(Request $request, $vendorId, $elementType = 'vendor_name', $metadata = []): ClickTracking
    {
        $vendor = User::find($vendorId);
        $elementName = $vendor ? $vendor->name : "Vendor #{$vendorId}";

        return $this->recordClick(array_merge([
            'event_type' => 'vendor_click',
            'element_type' => $elementType,
            'element_id' => $vendorId,
            'element_name' => $elementName,
            'page_url' => $request->fullUrl(),
            'referrer_url' => $request->header('referer'),
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
            'session_id' => $this->getSessionId($request),
            'metadata' => array_merge($metadata, [
                'vendor_email' => $vendor?->email,
                'vendor_company' => $vendor?->company_name,
            ]),
        ], $this->actorIdsFromRequest($request)));
    }

    /**
     * Record a filter option click
     */
    public function recordFilterClick(Request $request, $filterType, $filterValue, $metadata = []): ClickTracking
    {
        return $this->recordClick(array_merge([
            'event_type' => 'filter_click',
            'element_type' => 'filter_option',
            'element_id' => $filterValue,
            'element_name' => "{$filterType}: {$filterValue}",
            'page_url' => $request->fullUrl(),
            'referrer_url' => $request->header('referer'),
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
            'session_id' => $this->getSessionId($request),
            'metadata' => array_merge($metadata, [
                'filter_type' => $filterType,
                'filter_value' => $filterValue,
                'search_query' => $request->get('query'),
                'all_filters' => $request->except(['_token', 'page']),
            ]),
        ], $this->actorIdsFromRequest($request)));
    }

    /**
     * Record a shop detail view for homepage top-ranking analytics.
     */
    public function recordShopView(Request $request, int $shopId, ?int $categoryId = null, array $metadata = []): ClickTracking
    {
        $shop = Shop::query()->find($shopId);
        $elementName = $shop ? $shop->label : "Shop #{$shopId}";

        return $this->recordClick(array_merge([
            'event_type' => 'shop_view',
            'element_type' => 'shop_detail',
            'element_id' => $shopId,
            'element_name' => $elementName,
            'page_url' => $request->fullUrl(),
            'referrer_url' => $request->header('referer'),
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
            'session_id' => $this->getSessionId($request),
            'metadata' => array_merge($metadata, array_filter([
                'category_id' => $categoryId,
                'shop_slug' => $shop?->slug,
            ])),
        ], $this->actorIdsFromRequest($request)));
    }

    /**
     * Shop view counts for the last N days, optionally scoped to a root category.
     *
     * @return Collection<int, object{shop_id: int, view_count: int}>
     */
    public function getShopViewCounts(int $days = 30, ?int $categoryId = null, int $limit = 50): Collection
    {
        $query = ClickTracking::byEventType('shop_view')
            ->recent($days)
            ->selectRaw('element_id as shop_id, COUNT(*) as view_count')
            ->groupBy('element_id')
            ->orderByDesc('view_count');

        if ($categoryId !== null) {
            $shopIds = Shop::query()
                ->where('is_active', true)
                ->where(function ($q) use ($categoryId) {
                    $q->where('category_id', $categoryId)
                        ->orWhereHas('categories', fn ($cq) => $cq->where('categories.id', $categoryId));
                })
                ->pluck('id');

            if ($shopIds->isEmpty()) {
                return collect();
            }

            $query->whereIn('element_id', $shopIds);
        }

        return $query->limit($limit)->get();
    }

    /**
     * Record a page view
     */
    public function recordPageView(Request $request, $pageUrl, $elementType = 'page_view', $elementName = null, $metadata = []): ClickTracking
    {
        return $this->recordClick(array_merge([
            'event_type' => 'page_view',
            'element_type' => $elementType,
            'element_id' => $pageUrl,
            'element_name' => $elementName ?? $pageUrl,
            'page_url' => $pageUrl,
            'referrer_url' => $request->header('referer'),
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
            'session_id' => $this->getSessionId($request),
            'metadata' => $metadata,
        ], $this->actorIdsFromRequest($request)));
    }

    /**
     * Safely retrieve session id if a session exists on the request
     */
    private function getSessionId(Request $request): ?string
    {
        return $request->hasSession() ? $request->session()->getId() : null;
    }

    /**
     * @return array{user_id: int|null, customer_id: int|null}
     */
    private function actorIdsFromRequest(Request $request): array
    {
        $actor = $request->user();

        if ($actor instanceof Customer) {
            return ['user_id' => null, 'customer_id' => $actor->id];
        }

        if ($actor instanceof User) {
            return ['user_id' => $actor->id, 'customer_id' => null];
        }

        return ['user_id' => null, 'customer_id' => null];
    }

    /**
     * Get click statistics
     */
    public function getClickStats($eventType = null, $days = 30, $limit = 50)
    {
        return ClickTracking::getClickStats($eventType, $days)->take($limit);
    }

    /**
     * Get popular courses based on clicks
     */
    public function getPopularCourses($days = 30, $limit = 20)
    {
        return ClickTracking::byEventType('course_click')
            ->recent($days)
            ->selectRaw('
                element_id as course_id,
                element_name as course_name,
                COUNT(*) as click_count,
                COUNT(DISTINCT COALESCE(user_id, customer_id)) as unique_users,
                COUNT(DISTINCT session_id) as unique_sessions
            ')
            ->groupBy(['element_id', 'element_name'])
            ->orderBy('click_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get popular timeslots based on clicks
     */
    public function getPopularTimeslots($days = 30, $limit = 20)
    {
        return ClickTracking::byEventType('timeslot_click')
            ->recent($days)
            ->selectRaw('
                element_id as timeslot_id,
                element_name as timeslot_name,
                COUNT(*) as click_count,
                COUNT(DISTINCT COALESCE(user_id, customer_id)) as unique_users,
                COUNT(DISTINCT session_id) as unique_sessions
            ')
            ->groupBy(['element_id', 'element_name'])
            ->orderBy('click_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get popular vendors based on clicks
     */
    public function getPopularVendors($days = 30, $limit = 20)
    {
        return ClickTracking::byEventType('vendor_click')
            ->recent($days)
            ->selectRaw('
                element_id as vendor_id,
                element_name as vendor_name,
                COUNT(*) as click_count,
                COUNT(DISTINCT COALESCE(user_id, customer_id)) as unique_users,
                COUNT(DISTINCT session_id) as unique_sessions
            ')
            ->groupBy(['element_id', 'element_name'])
            ->orderBy('click_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get popular filter options based on clicks
     */
    public function getPopularFilters($days = 30, $limit = 20)
    {
        return ClickTracking::byEventType('filter_click')
            ->recent($days)
            ->selectRaw('
                JSON_EXTRACT(metadata, "$.filter_type") as filter_type,
                element_id as filter_value,
                element_name as filter_name,
                COUNT(*) as click_count,
                COUNT(DISTINCT COALESCE(user_id, customer_id)) as unique_users,
                COUNT(DISTINCT session_id) as unique_sessions
            ')
            ->groupBy(['filter_type', 'element_id', 'element_name'])
            ->orderBy('click_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get popular shops based on detail-page views
     */
    public function getPopularShops($days = 30, $limit = 20)
    {
        return ClickTracking::byEventType('shop_view')
            ->recent($days)
            ->selectRaw('
                element_id as shop_id,
                element_name as shop_name,
                COUNT(*) as view_count,
                COUNT(DISTINCT COALESCE(user_id, customer_id)) as unique_users,
                COUNT(DISTINCT session_id) as unique_sessions
            ')
            ->groupBy(['element_id', 'element_name'])
            ->orderBy('view_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get click analytics dashboard data
     */
    public function getDashboardData($days = 30)
    {
        return [
            'total_clicks' => ClickTracking::recent($days)->count(),
            'unique_users' => (int) ClickTracking::recent($days)
                ->whereRaw('COALESCE(user_id, customer_id) IS NOT NULL')
                ->selectRaw('COUNT(DISTINCT COALESCE(user_id, customer_id)) as aggregate')
                ->value('aggregate'),
            'unique_sessions' => ClickTracking::recent($days)->distinct('session_id')->count('session_id'),
            'shop_views' => ClickTracking::byEventType('shop_view')->recent($days)->count(),
            'page_views' => ClickTracking::byEventType('page_view')->recent($days)->count(),
            'popular_shops' => $this->getPopularShops($days, 10),
        ];
    }
}
