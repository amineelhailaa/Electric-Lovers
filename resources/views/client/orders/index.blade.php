@extends('client.layouts.app')
@section('page_title', __('طلباتي'))

@section('content')
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>{{ __('المنتج') }}</th>
        <th>{{ __('الكمية') }}</th>
        <th>{{ __('الإجمالي') }}</th>
        <th>{{ __('الحالة') }}</th>
        <th>{{ __('التاريخ') }}</th>
      </tr>
    </thead>
    <tbody>
    @forelse($orders as $order)
    <tr>
      <td>
        <a href="{{ route('client.orders.show', $order) }}" style="color:var(--y);font-weight:600">
          {{ $order->order_number }}
        </a>
      </td>
      <td>{{ $order->product->translated_name }}</td>
      <td>{{ $order->quantity }}</td>
      <td style="font-weight:600">{{ $order->total_price }} {{ $order->currency }}</td>
      <td><span class="badge-status badge-{{ $order->status }}">{{ __($order->status) }}</span></td>
      <td style="color:var(--text-3);font-size:13px">{{ $order->created_at->format('d/m/Y') }}</td>
    </tr>
    @empty
    <tr><td colspan="6" class="table-empty">{{ __('لم تقم بأي طلب بعد') }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
<div class="pagination">{{ $orders->links() }}</div>
@endsection
