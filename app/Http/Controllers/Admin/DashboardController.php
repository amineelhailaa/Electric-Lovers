<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::status('pending')->count(),
            'confirmed_orders' => Order::status('confirmed')->count(),
            'shipped_orders' => Order::status('shipped')->count(),
            'delivered_orders' => Order::status('delivered')->count(),
            'cancelled_orders' => Order::status('cancelled')->count(),
            'total_revenue' => Order::status('delivered')->sum('total_price'),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'this_month_orders' => Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
            'total_operators' => User::where('role', 'operator')->count(),
            'total_products' => Product::count(),
            'visitors_today' => Visitor::whereDate('created_at', today())->count(),
        ];

        $recentOrders = Order::with(['product', 'operator'])
            ->latest()
            ->take(10)
            ->get();

        $operators = User::where('role', 'operator')
            ->withCount('assignedOrders')
            ->get();

        // Chart data: orders per day
        $dateFrom = $request->get('date_from', now()->subDays(29)->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $chartData = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Fill missing dates with 0
        $labels = [];
        $values = [];
        $period = new \DatePeriod(
            new \DateTime($dateFrom),
            new \DateInterval('P1D'),
            (new \DateTime($dateTo))->modify('+1 day')
        );
        foreach ($period as $dt) {
            $d = $dt->format('Y-m-d');
            $labels[] = $dt->format('d/m');
            $values[] = $chartData[$d]->count ?? 0;
        }

        return view('admin.dashboard', compact('stats', 'recentOrders', 'operators', 'labels', 'values', 'dateFrom', 'dateTo'));
    }
}
