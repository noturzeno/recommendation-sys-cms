<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ClickTrackingService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    protected $clickTrackingService;

    public function __construct(ClickTrackingService $clickTrackingService)
    {
        $this->clickTrackingService = $clickTrackingService;
    }

    /**
     * Display the analytics dashboard
     */
    public function index(Request $request)
    {
        $days = $request->get('days', 30);

        $data = $this->clickTrackingService->getDashboardData($days);

        $response = response()->view('admin.analytics.index', compact('data', 'days'));

        // Disable caching to ensure fresh data on every load
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        $response->headers->set('ETag', md5('analytics_index_'.time()));

        return $response;
    }

    /**
     * Export analytics data as CSV
     * Exports key statistics and popular items
     */
    public function export(Request $request)
    {
        $days = $request->get('days', 30);
        $data = $this->clickTrackingService->getDashboardData($days);

        $popularShops = $this->clickTrackingService->getPopularShops($days, 50);

        // Create CSV content
        $csvContent = 'Analytics Export - Last '.$days.' days - '.now()->format('Y-m-d H:i:s')."\n\n";

        // Add overview statistics section
        $csvContent .= "OVERVIEW STATISTICS\n";
        $csvContent .= "Metric,Value\n";
        $csvContent .= 'Total Clicks,'.number_format($data['total_clicks'])."\n";
        $csvContent .= 'Unique Users,'.number_format($data['unique_users'])."\n";
        $csvContent .= 'Unique Sessions,'.number_format($data['unique_sessions'])."\n";
        $csvContent .= 'Events Per Session,'.($data['unique_sessions'] > 0 ? number_format($data['total_clicks'] / $data['unique_sessions'], 1) : 0)."\n";
        $csvContent .= 'Shop Views,'.number_format($data['shop_views'] ?? 0)."\n";
        $csvContent .= 'Page Views,'.number_format($data['page_views'] ?? 0)."\n\n";

        // Popular shops
        $csvContent .= "POPULAR SHOPS\n";
        $csvContent .= "Rank,Shop Name,View Count,Unique Users\n";
        foreach ($popularShops as $index => $shop) {
            $csvContent .= ($index + 1).',"'.str_replace('"', '""', $shop->shop_name).'",'.number_format($shop->view_count).','.$shop->unique_users."\n";
        }

        // Set headers for CSV download
        $filename = 'analytics_export_'.$days.'days_'.now()->format('Y-m-d_H-i-s').'.csv';

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
