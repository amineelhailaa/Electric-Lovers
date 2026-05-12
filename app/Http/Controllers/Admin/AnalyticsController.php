<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct(
        private AnalyticsService $analytics
    ) {}

    public function index(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subDays(29)->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));
        $today = now()->format('Y-m-d');

        // Top stats
        $stats = [
            'visitors_today' => $this->analytics->getVisitorsCount($today, $today),
            'unique_today' => $this->analytics->getUniqueVisitorsCount($today, $today),
            'total_visitors' => $this->analytics->getVisitorsCount($dateFrom, $dateTo),
            'unique_visitors' => $this->analytics->getUniqueVisitorsCount($dateFrom, $dateTo),
            'returning_visitors' => $this->analytics->getReturningVisitorsCount($dateFrom, $dateTo),
            'sessions' => $this->analytics->getSessionsCount($dateFrom, $dateTo),
            'bounce_rate' => $this->analytics->getBounceRate($dateFrom, $dateTo),
            'avg_pages' => $this->analytics->getAvgPagesPerSession($dateFrom, $dateTo),
            'page_views' => $this->analytics->getPageViewsCount($dateFrom, $dateTo),
        ];

        // Visitors chart data
        $visitorsData = $this->analytics->getVisitorsByDay($dateFrom, $dateTo);
        $totalSeries = $this->analytics->buildDateSeries($dateFrom, $dateTo, $visitorsData, 'total');
        $uniqueSeries = $this->analytics->buildDateSeries($dateFrom, $dateTo, $visitorsData, 'unique_count');

        $chartLabels = $totalSeries['labels'];
        $chartTotal = $totalSeries['values'];
        $chartUnique = $uniqueSeries['values'];

        // Visitor sources
        $sources = $this->analytics->getVisitorSources($dateFrom, $dateTo);

        // Geographic data
        $countries = $this->analytics->getVisitorsByCountry($dateFrom, $dateTo);
        $cities = $this->analytics->getVisitorsByCity($dateFrom, $dateTo);
        $languages = $this->analytics->getVisitorsByLanguage($dateFrom, $dateTo);

        // Device analytics
        $devices = $this->analytics->getDeviceTypes($dateFrom, $dateTo);
        $browsers = $this->analytics->getBrowsers($dateFrom, $dateTo);
        $operatingSystems = $this->analytics->getOperatingSystems($dateFrom, $dateTo);

        // Top pages
        $topPages = $this->analytics->getTopPages($dateFrom, $dateTo);

        return view('admin.analytics.index', compact(
            'stats', 'dateFrom', 'dateTo',
            'chartLabels', 'chartTotal', 'chartUnique',
            'sources', 'countries', 'cities', 'languages',
            'devices', 'browsers', 'operatingSystems', 'topPages'
        ));
    }
}
