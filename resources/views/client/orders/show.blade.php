@extends('client.layouts.app')
@section('page_title', __('طلب') . ' #' . $order->order_number)

@section('content')
<div style="max-width:680px">

  {{-- Order Summary Card --}}
  <div class="form-card" style="margin-bottom:1.5rem">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;flex-wrap:wrap;gap:.75rem">
      <h3 style="font-family:'Readex Pro',sans-serif;font-size:17px;font-weight:700;display:flex;align-items:center;gap:.5rem">
        <x-icon name="orders" size="16" style="color:var(--y)" /> {{ $order->order_number }}
      </h3>
      <span class="badge-status badge-{{ $order->status }}" style="font-size:14px;padding:.35rem 1rem">{{ __($order->status) }}</span>
    </div>

    <div class="form-row">
      <div class="form-group">
        <div class="form-label">{{ __('المنتج') }}</div>
        <div style="font-weight:500">{{ $order->product->translated_name }}</div>
      </div>
      <div class="form-group">
        <div class="form-label">{{ __('الكمية') }}</div>
        <div>{{ $order->quantity }}</div>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <div class="form-label">{{ __('سعر الوحدة') }}</div>
        <div>{{ $order->unit_price }} {{ $order->currency }}</div>
      </div>
      <div class="form-group">
        <div class="form-label">{{ __('الإجمالي') }}</div>
        <div style="font-weight:700;color:var(--y);font-size:22px;font-family:'Readex Pro',sans-serif">
          {{ $order->total_price }} {{ $order->currency }}
        </div>
      </div>
    </div>

    <div class="form-group" style="margin-bottom:0">
      <div class="form-label">{{ __('تاريخ الطلب') }}</div>
      <div style="color:var(--text-2)">{{ $order->created_at->format('d/m/Y H:i') }}</div>
    </div>
  </div>

  {{-- Status Timeline --}}
  <div class="form-card">
    <h3 style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.1rem">
      <x-icon name="clock" size="16" style="color:var(--y)" /> {{ __('تتبع الطلب') }}
    </h3>

    @forelse($order->statusLogs as $log)
    <div style="display:flex;align-items:flex-start;gap:.75rem;padding:.65rem 0;border-bottom:1px solid var(--line)">
      <div style="width:9px;height:9px;border-radius:50%;background:var(--y);margin-top:5px;flex-shrink:0;box-shadow:0 0 6px rgba(255,199,38,0.5)"></div>
      <div style="flex:1">
        <span class="badge-status badge-{{ $log->to_status }}">{{ __($log->to_status) }}</span>
        <div style="font-size:12px;color:var(--text-3);margin-top:.25rem">{{ $log->created_at->diffForHumans() }}</div>
      </div>
    </div>
    @empty
    <div style="color:var(--text-3);text-align:center;padding:1rem;display:flex;flex-direction:column;align-items:center;gap:.5rem">
      <x-icon name="clock" size="28" style="opacity:.3" />
      <span>{{ __('طلبك قيد المعالجة') }}</span>
    </div>
    @endforelse
  </div>
</div>
@endsection
