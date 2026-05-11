@extends('operator.layouts.app')
@section('page_title', __('طلب') . ' #' . $order->order_number)

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem">

  {{-- Left --}}
  <div>
    <div class="form-card" style="margin-bottom:1.5rem">
      <h3 style="display:flex;align-items:center;gap:.5rem">
        <x-icon name="user" size="16" style="color:var(--y)" /> {{ __('بيانات العميل') }}
      </h3>
      <div class="form-row">
        <div class="form-group">
          <div class="form-label">{{ __('الاسم') }}</div>
          <div style="font-size:18px;font-weight:600">{{ $order->full_name }}</div>
        </div>
        <div class="form-group">
          <div class="form-label">{{ __('الهاتف') }}</div>
          <div dir="ltr" style="text-align:start">
            <a href="tel:{{ $order->phone }}" style="font-size:18px;font-weight:700;color:var(--good);display:inline-flex;align-items:center;gap:.4rem">
              <x-icon name="phone" size="18" /> {{ $order->phone }}
            </a>
          </div>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group"><div class="form-label">{{ __('المدينة') }}</div><div>{{ $order->city ?? '—' }}</div></div>
        <div class="form-group"><div class="form-label">{{ __('البريد') }}</div><div>{{ $order->email ?? '—' }}</div></div>
      </div>
      <div class="form-group"><div class="form-label">{{ __('العنوان') }}</div><div>{{ $order->address }}</div></div>
    </div>

    <div class="form-card">
      <h3 style="display:flex;align-items:center;gap:.5rem">
        <x-icon name="products" size="16" style="color:var(--y)" /> {{ __('المنتج') }}
      </h3>
      <div>{{ $order->product->translated_name }}</div>
      <div style="margin-top:.6rem;font-weight:700;color:var(--y);font-size:22px;font-family:'Readex Pro',sans-serif">
        {{ $order->total_price }} {{ $order->currency }}
        <span style="font-size:14px;color:var(--text-3);font-weight:400">({{ $order->quantity }} × {{ $order->unit_price }})</span>
      </div>
    </div>
  </div>

  {{-- Right --}}
  <div>
    <div class="form-card" style="margin-bottom:1rem">
      <h3 style="margin-bottom:.75rem">{{ __('الحالة الحالية') }}</h3>
      <span class="badge-status badge-{{ $order->status }}" style="font-size:16px;padding:.5rem 1.2rem">{{ __($order->status) }}</span>
    </div>

    @if($order->status === 'pending')
    <div class="form-card" style="margin-bottom:1rem;border-color:rgba(58,210,159,0.25)">
      <h3 style="margin-bottom:.75rem;color:var(--good);display:flex;align-items:center;gap:.5rem">
        <x-icon name="check-circle" size="16" /> {{ __('تأكيد الطلب') }}
      </h3>
      <form method="POST" action="{{ route('operator.orders.status', $order) }}">@csrf @method('PATCH')
        <input type="hidden" name="status" value="confirmed">
        <div class="form-group"><textarea name="note" class="form-textarea" placeholder="{{ __('ملاحظة...') }}" rows="2"></textarea></div>
        <button type="submit" class="btn btn-success btn-sm" style="width:100%;justify-content:center">
          <x-icon name="check" size="14" /> {{ __('تأكيد بعد المكالمة') }}
        </button>
      </form>
    </div>

    <div class="form-card" style="border-color:rgba(245,89,76,0.25)">
      <h3 style="margin-bottom:.75rem;color:var(--danger);display:flex;align-items:center;gap:.5rem">
        <x-icon name="x-circle" size="16" /> {{ __('إلغاء الطلب') }}
      </h3>
      <form method="POST" action="{{ route('operator.orders.status', $order) }}">@csrf @method('PATCH')
        <input type="hidden" name="status" value="cancelled">
        <div class="form-group"><textarea name="note" class="form-textarea" placeholder="{{ __('سبب الإلغاء...') }}" rows="2"></textarea></div>
        <button type="submit" class="btn btn-danger btn-sm" style="width:100%;justify-content:center">
          <x-icon name="x" size="14" /> {{ __('إلغاء') }}
        </button>
      </form>
    </div>
    @endif
  </div>
</div>
@endsection
