<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\ContactUsSubmission;
use App\Models\Customer;
use App\Models\Shop;
use App\Models\ShopReview;
use App\Models\SimpleCoupon;
use App\Models\UserLoginSession;
use App\Services\ClickTrackingService;
use App\Services\LoginSessionService;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with key statistics
     */
    public function index(): Response
    {
        $clickTrackingService = new ClickTrackingService;

        $stats = $this->buildStats();
        $dateStats = $this->getDateSpecificStats();
        $analytics = $clickTrackingService->getDashboardData(30);

        $recent_users = Customer::latest()->take(5)->get();
        $recent_shops = Shop::with('category')->latest()->take(5)->get();
        $recent_reviews = ShopReview::with(['customer', 'shop'])->latest()->take(5)->get();
        $recent_contacts = ContactUsSubmission::orderByDesc('created_at')->take(5)->get();

        $loginSessionService = new LoginSessionService;
        $recent_login_sessions = $loginSessionService->getRecentSessions(5);

        $popular_vendors = $clickTrackingService->getPopularVendors(30, 5);

        $response = response()->view('admin.dashboard.index', compact(
            'stats',
            'dateStats',
            'analytics',
            'recent_users',
            'recent_shops',
            'recent_reviews',
            'recent_contacts',
            'recent_login_sessions',
            'popular_vendors',
        ));

        return $this->withNoCacheHeaders($response, 'dashboard_index');
    }

    /**
     * Get statistics data for AJAX requests
     */
    public function getStats()
    {
        return response()->json([
            'platform' => $this->buildStats(),
            'periods' => $this->getDateSpecificStats(),
        ]);
    }

    /**
     * Get chart data for dashboard analytics
     */
    public function getChartData()
    {
        $customerRegistrations = Customer::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $shopRegistrations = Shop::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'customer_registrations' => $customerRegistrations,
            'shop_registrations' => $shopRegistrations,
        ]);
    }

    /**
     * Export dashboard data as CSV
     */
    public function export()
    {
        $stats = $this->buildStats();
        $recent_users = Customer::latest()->take(10)->get();
        $recent_shops = Shop::latest()->take(10)->get();
        $recent_reviews = ShopReview::with(['customer', 'shop'])->latest()->take(10)->get();

        $loginSessionService = new LoginSessionService;
        $recent_login_sessions = $loginSessionService->getRecentSessions(10);

        $csvContent = 'Dashboard Export - '.now()->format('Y-m-d H:i:s')."\n\n";

        $csvContent .= "PLATFORM STATISTICS\n";
        $csvContent .= "Metric,Value\n";
        foreach ($stats as $key => $value) {
            $csvContent .= str_replace('_', ' ', ucwords($key, '_')).','.$value."\n";
        }
        $csvContent .= "\n";

        $csvContent .= "RECENT CUSTOMERS\n";
        $csvContent .= "Name,Email,Created At\n";
        foreach ($recent_users as $user) {
            $csvContent .= '"'.$user->name.'","'.$user->email.'",'.$user->created_at->format('Y-m-d H:i:s')."\n";
        }
        $csvContent .= "\n";

        $csvContent .= "RECENT SHOPS\n";
        $csvContent .= "Name,Category,Active,Created At\n";
        foreach ($recent_shops as $shop) {
            $csvContent .= '"'.$shop->label.'",';
            $csvContent .= '"'.($shop->category?->label ?? '').'",';
            $csvContent .= ($shop->is_active ? 'Yes' : 'No').',';
            $csvContent .= $shop->created_at->format('Y-m-d H:i:s')."\n";
        }
        $csvContent .= "\n";

        $csvContent .= "RECENT REVIEWS\n";
        $csvContent .= "Shop,Customer,Rating,Status,Created At\n";
        foreach ($recent_reviews as $review) {
            $csvContent .= '"'.($review->shop?->label ?? '').'",';
            $csvContent .= '"'.($review->customer?->name ?? 'Anonymous').'",';
            $csvContent .= $review->rating.',';
            $csvContent .= $review->status.',';
            $csvContent .= $review->created_at->format('Y-m-d H:i:s')."\n";
        }
        $csvContent .= "\n";

        $csvContent .= "RECENT LOGIN SESSIONS\n";
        $csvContent .= "User,Device,Browser,IP Address,Status,Login At\n";
        foreach ($recent_login_sessions as $session) {
            $csvContent .= '"'.($session->user->name ?? 'Unknown User').'",';
            $csvContent .= $session->device_type.',';
            $csvContent .= $session->browser.',';
            $csvContent .= $session->ip_address.',';
            $csvContent .= ($session->is_active ? 'Active' : 'Inactive').',';
            $csvContent .= $session->login_at->format('Y-m-d H:i:s')."\n";
        }

        $filename = 'dashboard_export_'.now()->format('Y-m-d_H-i-s').'.csv';

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * @return array<string, int|float>
     */
    private function buildStats(): array
    {
        $newCustomersToday = Customer::whereDate('created_at', today())->count();
        $newCustomersYesterday = Customer::whereDate('created_at', today()->subDay())->count();

        return [
            'total_customers' => Customer::count(),
            'active_customers' => Customer::where('account_status', 'active')->count(),
            'new_customers_today' => $newCustomersToday,
            'customer_growth_delta' => $newCustomersToday - $newCustomersYesterday,
            'total_shops' => Shop::count(),
            'active_shops' => Shop::where('is_active', true)->count(),
            'sponsored_shops' => Shop::where('is_sponsored', true)->count(),
            'total_categories' => Category::count(),
            'active_categories' => Category::where('is_active', true)->count(),
            'pending_reviews' => ShopReview::where('status', ShopReview::STATUS_PENDING)->count(),
            'approved_reviews' => ShopReview::where('status', ShopReview::STATUS_APPROVED)->count(),
            'published_coupons' => SimpleCoupon::where('status', SimpleCoupon::STATUS_PUBLISHED)->count(),
            'draft_coupons' => SimpleCoupon::where('status', SimpleCoupon::STATUS_DRAFT)->count(),
            'published_posts' => BlogPost::where('status', BlogPost::STATUS_PUBLISHED)->count(),
            'draft_posts' => BlogPost::where('status', BlogPost::STATUS_DRAFT)->count(),
            'unread_contacts' => $this->unreadContactCount(),
            'total_contacts' => ContactUsSubmission::count(),
            'contacts_have_status' => Schema::hasColumn('contact_us_submissions', 'status'),
        ];
    }

    private function unreadContactCount(): int
    {
        if (! Schema::hasColumn('contact_us_submissions', 'status')) {
            return 0;
        }

        return ContactUsSubmission::where('status', 'unread')->count();
    }

    /**
     * Period-based activity metrics for the overview tabs
     */
    private function getDateSpecificStats(): array
    {
        $now = now();
        $today = $now->copy()->startOfDay();
        $yesterday = $now->copy()->subDay()->startOfDay();
        $yesterdayEnd = $yesterday->copy()->endOfDay();
        $thisWeek = $now->copy()->startOfWeek();
        $lastWeekStart = $now->copy()->subWeek()->startOfWeek();
        $lastWeekEnd = $thisWeek->copy()->subSecond();
        $thisMonth = $now->copy()->startOfMonth();
        $lastMonthStart = $now->copy()->subMonth()->startOfMonth();
        $lastMonthEnd = $thisMonth->copy()->subSecond();
        $thisYear = $now->copy()->startOfYear();
        $sevenDaysAgo = $now->copy()->subDays(7);

        return [
            'today' => $this->periodMetrics($today, $now),
            'yesterday' => $this->periodMetrics($yesterday, $yesterdayEnd),
            'this_week' => $this->periodMetrics($thisWeek, $now),
            'last_week' => $this->periodMetrics($lastWeekStart, $lastWeekEnd),
            'this_month' => $this->periodMetrics($thisMonth, $now),
            'last_month' => $this->periodMetrics($lastMonthStart, $lastMonthEnd),
            'this_year' => $this->periodMetrics($thisYear, $now),
            'recent_activity' => [
                'recent_logins' => UserLoginSession::where('login_at', '>=', $sevenDaysAgo)->count(),
                'active_sessions' => UserLoginSession::where('is_active', true)->count(),
                'pending_reviews' => ShopReview::where('status', ShopReview::STATUS_PENDING)->count(),
            ],
            'date_ranges' => [
                'today' => $today->format('M d, Y'),
                'yesterday' => $yesterday->format('M d, Y'),
                'this_week' => $thisWeek->format('M d').' - '.$now->format('M d, Y'),
                'last_week' => $lastWeekStart->format('M d').' - '.$lastWeekEnd->format('M d, Y'),
                'this_month' => $thisMonth->format('M Y'),
                'last_month' => $lastMonthStart->format('M Y'),
                'this_year' => $thisYear->format('Y'),
            ],
        ];
    }

    /**
     * @return array<string, int>
     */
    private function periodMetrics(Carbon $start, Carbon $end): array
    {
        return [
            'new_customers' => Customer::whereBetween('created_at', [$start, $end])->count(),
            'new_shops' => Shop::whereBetween('created_at', [$start, $end])->count(),
            'new_reviews' => ShopReview::whereBetween('created_at', [$start, $end])->count(),
            'approved_reviews' => ShopReview::where('status', ShopReview::STATUS_APPROVED)
                ->whereBetween('created_at', [$start, $end])
                ->count(),
        ];
    }

    private function withNoCacheHeaders(Response $response, string $etagPrefix): Response
    {
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s').' GMT');
        $response->headers->set('ETag', md5($etagPrefix.'_'.time()));

        return $response;
    }
}
