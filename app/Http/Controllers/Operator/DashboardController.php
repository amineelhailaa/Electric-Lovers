<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_assigned' => Order::assignedTo($user->id)->count(),
            'pending' => Order::assignedTo($user->id)->status('pending')->count(),
            'confirmed' => Order::assignedTo($user->id)->status('confirmed')->count(),
            'cancelled' => Order::assignedTo($user->id)->status('cancelled')->count(),
            'today' => Order::assignedTo($user->id)->whereDate('created_at', today())->count(),
        ];

        $recentOrders = Order::with('product')
            ->assignedTo($user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('operator.dashboard', compact('stats', 'recentOrders'));
    }
}
