<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersExport implements FromQuery, WithMapping, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = Order::with(['product', 'operator']);

        if ($this->request->filled('status')) {
            $query->whereIn('status', (array) $this->request->status);
        }
        if ($this->request->filled('search')) {
            $query->search($this->request->search);
        }
        if ($this->request->filled('city')) {
            $query->where('city', $this->request->city);
        }
        if ($this->request->filled('assigned_to')) {
            $query->where('assigned_to', $this->request->assigned_to);
        }
        if ($this->request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $this->request->date_from);
        }
        if ($this->request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $this->request->date_to);
        }

        return $query->latest();
    }

    public function headings(): array
    {
        return [
            'Order #',
            'Date',
            'Client',
            'Phone',
            'City',
            'Address',
            'Product',
            'Qty',
            'Total',
            'Status',
            'Operator'
        ];
    }

    public function map($order): array
    {
        return [
            $order->order_number,
            $order->created_at->format('Y-m-d H:i'),
            $order->full_name,
            $order->phone,
            $order->city,
            $order->address,
            $order->product ? $order->product->translated_name : '-',
            $order->quantity,
            $order->total_price . ' ' . $order->currency,
            $order->status,
            $order->operator ? $order->operator->name : '-'
        ];
    }
}
