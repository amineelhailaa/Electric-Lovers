@extends('operator.layouts.app')
@section('page_title', __('الطلبات'))

@section('content')
<div class="table-wrap">
  <div class="table-toolbar">
    <form method="GET" class="table-search">
      <x-icon name="search" size="16" />
      <input name="status" value="{{ request('status') }}" placeholder="{{ __('تصفية بالحالة...') }}">
    </form>
  </div>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>{{ __('العميل') }}</th>
        <th>{{ __('الهاتف') }}</th>
        <th>{{ __('المدينة') }}</th>
        <th>{{ __('الإجمالي') }}</th>
        <th>{{ __('الحالة') }}</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
    @forelse($orders as $order)
    <tr>
      <td><a href="{{ route('operator.orders.show', $order) }}" style="color:var(--y);font-weight:600">{{ $order->order_number }}</a></td>
      <td>{{ $order->full_name }}</td>
      <td dir="ltr" style="text-align:start">
        <a href="tel:{{ $order->phone }}" style="color:var(--good);display:inline-flex;align-items:center;gap:.35rem">
          <x-icon name="phone" size="13" /> {{ $order->phone }}
        </a>
      </td>
      <td>{{ $order->city ?? '—' }}</td>
      <td style="font-weight:600">{{ $order->total_price }} {{ $order->currency }}</td>
      <td><span class="badge-status badge-{{ $order->status }}">{{ __($order->status) }}</span></td>
      <td>
        <a href="{{ route('operator.orders.show', $order) }}" class="btn btn-ghost btn-sm">
          <x-icon name="eye" size="13" /> {{ __('معالجة') }}
        </a>
      </td>
    </tr>
    @empty
    <tr><td colspan="7" class="table-empty">{{ __('لا توجد طلبات') }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
<div class="pagination">{{ $orders->links() }}</div>
@endsection
