@extends('client.layouts.app')
@section('page_title', __('لوحة التحكم'))

@section('content')
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('إجمالي طلباتي') }}</div>
      <div class="stat-icon"><x-icon name="orders" size="20" /></div>
    </div>
    <div class="stat-value">{{ $stats['total_orders'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('بانتظار التأكيد') }}</div>
      <div class="stat-icon"><x-icon name="clock" size="20" /></div>
    </div>
    <div class="stat-value">{{ $stats['pending'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('تم التوصيل') }}</div>
      <div class="stat-icon green"><x-icon name="shield" size="20" /></div>
    </div>
    <div class="stat-value green">{{ $stats['delivered'] }}</div>
  </div>
</div>

<div class="table-wrap">
  <div class="table-toolbar">
    <h3 style="font-size:15px;font-weight:600">{{ __('آخر طلباتي') }}</h3>
    <a href="{{ route('client.orders.index') }}" class="btn btn-ghost btn-sm">
      {{ __('عرض الكل') }} <x-icon name="arrow" size="14" />
    </a>
  </div>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>{{ __('المنتج') }}</th>
        <th>{{ __('الإجمالي') }}</th>
        <th>{{ __('الحالة') }}</th>
        <th>{{ __('التاريخ') }}</th>
      </tr>
    </thead>
    <tbody>
    @forelse($recentOrders as $order)
    <tr>
      <td><a href="{{ route('client.orders.show', $order) }}" style="color:var(--y);font-weight:600">{{ $order->order_number }}</a></td>
      <td>{{ $order->product->translated_name }}</td>
      <td style="font-weight:600">{{ $order->total_price }} {{ $order->currency }}</td>
      <td><span class="badge-status badge-{{ $order->status }}">{{ __($order->status) }}</span></td>
      <td style="color:var(--text-3);font-size:13px">{{ $order->created_at->diffForHumans() }}</td>
    </tr>
    @empty
    <tr><td colspan="5" class="table-empty">{{ __('لم تقم بأي طلب بعد') }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
