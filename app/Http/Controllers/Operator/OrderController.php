<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\StatusLog;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('product')
            ->assignedTo(auth()->id());

        if ($request->filled('status')) {
            $query->status($request->status);
        }

        $orders = $query->latest()->paginate(20);

        return view('operator.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_if($order->assigned_to !== auth()->id(), 403);

        $order->load(['product', 'statusLogs.changedByUser']);

        return view('operator.orders.show', compact('order'));
    }

    /**
     * Operator can only confirm or cancel (after calling customer).
     */
    public function updateStatus(Request $request, Order $order)
    {
        abort_if($order->assigned_to !== auth()->id(), 403);

        $request->validate([
            'status' => 'required|in:confirmed,cancelled',
            'note' => 'nullable|string|max:500',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update([
            'status' => $newStatus,
            'confirmed_at' => $newStatus === 'confirmed' ? now() : $order->confirmed_at,
        ]);

        StatusLog::create([
            'order_id' => $order->id,
            'changed_by' => auth()->id(),
            'from_status' => $oldStatus,
            'to_status' => $newStatus,
            'note' => $request->note,
        ]);

        // Auto-generate invoice when confirmed
        if ($newStatus === 'confirmed' && !$order->invoice) {
            app(\App\Services\InvoiceService::class)->generate($order);
        }

        return redirect()->back()->with('success', __('orders.status_updated'));
    }
}
