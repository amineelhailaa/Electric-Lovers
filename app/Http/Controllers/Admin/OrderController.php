<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\StatusLog;
use App\Models\User;
use App\Services\InvoiceService;
use App\Exports\OrdersExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['product', 'operator', 'client']);

        // Filters
        if ($request->filled('status')) {
            $query->whereIn('status', (array) $request->status);
        }
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate($request->per_page ?? 20)->withQueryString();

        $operators = User::where('role', 'operator')->where('is_active', true)->get();
        $cities = Order::select('city')->distinct()->whereNotNull('city')->pluck('city');

        return view('admin.orders.index', compact('orders', 'operators', 'cities'));
    }

    public function show(Order $order)
    {
        $order->load(['product', 'operator', 'client', 'invoice', 'statusLogs.changedByUser']);
        $operators = User::where('role', 'operator')->where('is_active', true)->get();

        return view('admin.orders.show', compact('order', 'operators'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', Order::STATUSES),
            'note' => 'nullable|string|max:500',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update([
            'status' => $newStatus,
            'confirmed_at' => $newStatus === 'confirmed' ? now() : $order->confirmed_at,
            'shipped_at' => $newStatus === 'shipped' ? now() : $order->shipped_at,
            'delivered_at' => $newStatus === 'delivered' ? now() : $order->delivered_at,
        ]);

        // Log status change
        StatusLog::create([
            'order_id' => $order->id,
            'changed_by' => auth()->id(),
            'from_status' => $oldStatus,
            'to_status' => $newStatus,
            'note' => $request->note,
        ]);

        // Auto-generate invoice when confirmed
        if ($newStatus === 'confirmed' && !$order->invoice) {
            app(InvoiceService::class)->generate($order);
        }

        return redirect()->back()->with('success', __('orders.status_updated'));
    }

    public function assign(Request $request, Order $order)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $order->update(['assigned_to' => $request->assigned_to]);

        return redirect()->back()->with('success', __('orders.assigned'));
    }

    public function export(Request $request)
    {
        $filename = 'orders_' . now()->format('Y-m-d_H-i') . '.xlsx';
        return Excel::download(new OrdersExport($request), $filename);
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', __('orders.deleted'));
    }

    public function distribute()
    {
        $operators = User::where('role', 'operator')->where('is_active', true)->get();

        if ($operators->isEmpty()) {
            return redirect()->back()->with('error', __('لا يوجد مشغّلون نشطون لتوزيع الطلبات عليهم.'));
        }

        $unassigned = Order::where('status', 'pending')
            ->whereNull('assigned_to')
            ->orderBy('created_at', 'asc')
            ->get();

        if ($unassigned->isEmpty()) {
            return redirect()->back()->with('error', __('لا توجد طلبات معلّقة غير موزّعة.'));
        }

        $opCount = $operators->count();
        foreach ($unassigned as $i => $order) {
            $order->update(['assigned_to' => $operators[$i % $opCount]->id]);
        }

        return redirect()->back()->with('success', __('تم توزيع') . ' ' . $unassigned->count() . ' ' . __('طلب على') . ' ' . $opCount . ' ' . __('مشغّلين.'));
    }
}
