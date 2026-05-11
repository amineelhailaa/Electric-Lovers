@extends('operator.layouts.app')
@section('page_title', __('لوحة التحكم'))

@section('content')
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('الطلبات المعيّنة') }}</div>
      <div class="stat-icon"><x-icon name="orders" size="20" /></div>
    </div>
    <div class="stat-value">{{ $stats['total_assigned'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('بانتظار المكالمة') }}</div>
      <div class="stat-icon"><x-icon name="clock" size="20" /></div>
    </div>
    <div class="stat-value">{{ $stats['pending'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('مؤكّدة') }}</div>
      <div class="stat-icon green"><x-icon name="check-circle" size="20" /></div>
    </div>
    <div class="stat-value green">{{ $stats['confirmed'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('ملغاة') }}</div>
      <div class="stat-icon danger"><x-icon name="x-circle" size="20" /></div>
    </div>
    <div class="stat-value danger">{{ $stats['cancelled'] }}</div>
  </div>
</div>

<div class="table-wrap">
  <div class="table-toolbar">
    <h3 style="font-size:15px;font-weight:600">{{ __('آخر الطلبات') }}</h3>
    <a href="{{ route('operator.orders.index') }}" class="btn btn-ghost btn-sm">
      {{ __('عرض الكل') }} <x-icon name="arrow" size="14" />
    </a>
  </div>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>{{ __('العميل') }}</th>
        <th>{{ __('الهاتف') }}</th>
        <th>{{ __('المدينة') }}</th>
        <th>{{ __('الحالة') }}</th>
        <th>{{ __('التاريخ') }}</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
    @forelse($recentOrders as $order)
    <tr>
      <td style="color:var(--y);font-weight:600">{{ $order->order_number }}</td>
      <td>{{ $order->full_name }}</td>
      <td dir="ltr" style="text-align:start">{{ $order->phone }}</td>
      <td>{{ $order->city ?? '—' }}</td>
      <td><span class="badge-status badge-{{ $order->status }}">{{ __($order->status) }}</span></td>
      <td style="color:var(--text-3);font-size:13px">{{ $order->created_at->diffForHumans() }}</td>
      <td><a href="{{ route('operator.orders.show', $order) }}" class="btn btn-ghost btn-sm"><x-icon name="eye" size="13" /> {{ __('عرض') }}</a></td>
    </tr>
    @empty
    <tr><td colspan="7" class="table-empty">{{ __('لا توجد طلبات معيّنة لك') }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
