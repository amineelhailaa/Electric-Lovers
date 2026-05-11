<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_orders' => Order::where('user_id', $user->id)->count(),
            'pending' => Order::where('user_id', $user->id)->status('pending')->count(),
            'delivered' => Order::where('user_id', $user->id)->status('delivered')->count(),
        ];

        $recentOrders = Order::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('client.dashboard', compact('stats', 'recentOrders'));
    }
}
