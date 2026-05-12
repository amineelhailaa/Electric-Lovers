<?php

namespace App\Services;

use App\Models\Visitor;
use App\Models\PageView;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    // ── Traffic Statistics ──

    public function getVisitorsCount(string $from, string $to): int
    {
        return Visitor::dateRange($from, $to)->count();
    }

    public function getUniqueVisitorsCount(string $from, string $to): int
    {
        return Visitor::dateRange($from, $to)
            ->distinct('visitor_id')
            ->count('visitor_id');
    }

    public function getReturningVisitorsCount(string $from, string $to): int
    {
        return Visitor::dateRange($from, $to)
            ->where('is_returning', true)
            ->distinct('visitor_id')
            ->count('visitor_id');
    }

    public function getSessionsCount(string $from, string $to): int
    {
        return PageView::dateRange($from, $to)
            ->distinct('session_id')
            ->count('session_id');
    }

    public function getPageViewsCount(string $from, string $to): int
    {
        return PageView::dateRange($from, $to)->count();
    }

    public function getBounceRate(string $from, string $to): float
    {
        $totalSessions = $this->getSessionsCount($from, $to);
        if ($totalSessions === 0) return 0;

        $bounceSessions = PageView::dateRange($from, $to)
            ->select('session_id')
            ->groupBy('session_id')
            ->havingRaw('COUNT(*) = 1')
            ->get()
            ->count();

        return round(($bounceSessions / $totalSessions) * 100, 1);
    }

    public function getAvgPagesPerSession(string $from, string $to): float
    {
        $sessions = $this->getSessionsCount($from, $to);
        if ($sessions === 0) return 0;

        $pageViews = $this->getPageViewsCount($from, $to);
        return round($pageViews / $sessions, 1);
    }

    // ── Time-series Data ──

    public function getVisitorsByDay(string $from, string $to): Collection
    {
        return Visitor::dateRange($from, $to)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('COUNT(DISTINCT visitor_id) as unique_count'),
                DB::raw('SUM(CASE WHEN is_returning = 1 THEN 1 ELSE 0 END) as returning_count')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');
    }

    public function getPageViewsByDay(string $from, string $to): Collection
    {
        return PageView::dateRange($from, $to)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as views')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');
    }

    // ── Visitor Sources ──

    public function getVisitorSources(string $from, string $to): Collection
    {
        $total = $this->getVisitorsCount($from, $to);
        if ($total === 0) $total = 1; // avoid division by zero

        return Visitor::dateRange($from, $to)
            ->select('referrer_source', DB::raw('COUNT(*) as count'))
            ->groupBy('referrer_source')
            ->orderByDesc('count')
            ->get()
            ->map(function ($item) use ($total) {
                $item->percentage = round(($item->count / $total) * 100, 1);
                return $item;
            });
    }

    // ── Geographic Data ──

    public function getVisitorsByCountry(string $from, string $to, int $limit = 20): Collection
    {
        return Visitor::dateRange($from, $to)
            ->select('country', DB::raw('COUNT(*) as count'))
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();
    }

    public function getVisitorsByCity(string $from, string $to, int $limit = 20): Collection
    {
        return Visitor::dateRange($from, $to)
            ->select('city', 'country', DB::raw('COUNT(*) as count'))
            ->whereNotNull('city')
            ->groupBy('city', 'country')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();
    }

    public function getVisitorsByLanguage(string $from, string $to): Collection
    {
        return Visitor::dateRange($from, $to)
            ->select('language', DB::raw('COUNT(*) as count'))
            ->whereNotNull('language')
            ->groupBy('language')
            ->orderByDesc('count')
            ->get();
    }

    // ── Device Analytics ──

    public function getDeviceTypes(string $from, string $to): Collection
    {
        return Visitor::dateRange($from, $to)
            ->select('device_type', DB::raw('COUNT(*) as count'))
            ->groupBy('device_type')
            ->orderByDesc('count')
            ->get();
    }

    public function getBrowsers(string $from, string $to, int $limit = 10): Collection
    {
        return Visitor::dateRange($from, $to)
            ->select('browser', DB::raw('COUNT(*) as count'))
            ->whereNotNull('browser')
            ->groupBy('browser')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();
    }

    public function getOperatingSystems(string $from, string $to, int $limit = 10): Collection
    {
        return Visitor::dateRange($from, $to)
            ->select('os', DB::raw('COUNT(*) as count'))
            ->whereNotNull('os')
            ->groupBy('os')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();
    }

    // ── Top Pages ──

    public function getTopPages(string $from, string $to, int $limit = 10): Collection
    {
        return PageView::dateRange($from, $to)
            ->select('url', DB::raw('COUNT(*) as views'))
            ->groupBy('url')
            ->orderByDesc('views')
            ->limit($limit)
            ->get();
    }

    // ── Helper: Build filled date-series arrays ──

    public function buildDateSeries(string $from, string $to, Collection $data, string $valueKey = 'total'): array
    {
        $labels = [];
        $values = [];
        $period = new \DatePeriod(
            new \DateTime($from),
            new \DateInterval('P1D'),
            (new \DateTime($to))->modify('+1 day')
        );

        foreach ($period as $dt) {
            $d = $dt->format('Y-m-d');
            $labels[] = $dt->format('d/m');
            $values[] = $data[$d]->{$valueKey} ?? 0;
        }

        return compact('labels', 'values');
    }
}
