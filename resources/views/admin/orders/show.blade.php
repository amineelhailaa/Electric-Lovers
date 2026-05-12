@extends('admin.layouts.app')
@section('page_title', __('طلب') . ' #' . $order->order_number)

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem">

  {{-- Left Column --}}
  <div>
    {{-- Customer Info --}}
    <div class="form-card" style="margin-bottom:1.5rem">
      <h3 style="display:flex;align-items:center;gap:.5rem">
        <x-icon name="user" size="16" style="color:var(--y)" /> {{ __('بيانات العميل') }}
      </h3>
      <div class="form-row">
        <div class="form-group"><div class="form-label">{{ __('الاسم') }}</div><div>{{ $order->full_name }}</div></div>
        <div class="form-group"><div class="form-label">{{ __('الهاتف') }}</div>
          <div dir="ltr" style="text-align:start">
            <a href="tel:{{ $order->phone }}" style="color:var(--good);display:inline-flex;align-items:center;gap:.35rem">
              <x-icon name="phone" size="14" /> {{ $order->phone }}
            </a>
          </div>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group"><div class="form-label">{{ __('البريد') }}</div><div>{{ $order->email ?? '—' }}</div></div>
        <div class="form-group"><div class="form-label">{{ __('المدينة') }}</div><div>{{ $order->city ?? '—' }}</div></div>
      </div>
      <div class="form-group"><div class="form-label">{{ __('العنوان') }}</div><div>{{ $order->address }}</div></div>
    </div>

    {{-- Product Info --}}
    <div class="form-card" style="margin-bottom:1.5rem">
      <h3 style="display:flex;align-items:center;gap:.5rem">
        <x-icon name="products" size="16" style="color:var(--y)" /> {{ __('المنتج') }}
      </h3>
      <div class="form-row">
        <div class="form-group"><div class="form-label">{{ __('الكتاب') }}</div><div>{{ $order->product->translated_name }}</div></div>
        <div class="form-group"><div class="form-label">{{ __('الكمية') }}</div><div>{{ $order->quantity }}</div></div>
      </div>
      <div class="form-row">
        <div class="form-group"><div class="form-label">{{ __('سعر الوحدة') }}</div><div>{{ $order->unit_price }} {{ $order->currency }}</div></div>
        <div class="form-group"><div class="form-label">{{ __('الإجمالي') }}</div>
          <div style="font-weight:700;color:var(--y);font-size:22px;font-family:'Readex Pro',sans-serif">{{ $order->total_price }} {{ $order->currency }}</div>
        </div>
      </div>
    </div>

    {{-- Status Log --}}
    <div class="form-card">
      <h3 style="display:flex;align-items:center;gap:.5rem">
        <x-icon name="clock" size="16" style="color:var(--y)" /> {{ __('سجل الحالة') }}
      </h3>
      @forelse($order->statusLogs as $log)
      <div style="display:flex;align-items:flex-start;gap:.75rem;padding:.7rem 0;border-bottom:1px solid var(--line)">
        <div style="width:9px;height:9px;border-radius:50%;background:var(--y);margin-top:5px;flex-shrink:0;box-shadow:0 0 6px rgba(255,199,38,0.5)"></div>
        <div style="flex:1">
          <span class="badge-status badge-{{ $log->to_status }}">{{ __($log->to_status) }}</span>
          @if($log->from_status)<span style="color:var(--text-3);font-size:12px;margin:0 .4rem">← {{ __($log->from_status) }}</span>@endif
          <div style="font-size:12px;color:var(--text-3);margin-top:.25rem">{{ $log->changedByUser?->name ?? __('النظام') }} · {{ $log->created_at->diffForHumans() }}</div>
          @if($log->note)<div style="font-size:13px;color:var(--text-2);margin-top:.3rem">{{ $log->note }}</div>@endif
        </div>
      </div>
      @empty
      <div style="color:var(--text-3);text-align:center;padding:1.5rem">{{ __('لا توجد سجلات') }}</div>
      @endforelse
    </div>
  </div>

  {{-- Right Column --}}
  <div>
    {{-- Current Status --}}
    <div class="form-card" style="margin-bottom:1rem">
      <h3 style="margin-bottom:1rem">{{ __('الحالة') }}</h3>
      <div style="margin-bottom:1rem"><span class="badge-status badge-{{ $order->status }}" style="font-size:15px;padding:.4rem 1rem">{{ __($order->status) }}</span></div>
      <form method="POST" action="{{ route('admin.orders.status', $order) }}">
        @csrf @method('PATCH')
        <div class="form-group">
          <select name="status" class="form-select">
            @foreach(\App\Models\Order::STATUSES as $s)
            <option value="{{ $s }}" {{ $order->status===$s ? 'selected' : '' }}>{{ __($s) }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group"><textarea name="note" class="form-textarea" placeholder="{{ __('ملاحظة (اختياري)') }}" rows="2"></textarea></div>
        <button type="submit" class="btn btn-primary btn-sm" style="width:100%;justify-content:center">
          <x-icon name="check" size="14" /> {{ __('تحديث الحالة') }}
        </button>
      </form>
    </div>

    {{-- Assign Operator --}}
    <div class="form-card" style="margin-bottom:1rem">
      <h3 style="margin-bottom:1rem">{{ __('تعيين مشغّل') }}</h3>
      <form method="POST" action="{{ route('admin.orders.assign', $order) }}">
        @csrf @method('PATCH')
        <div class="form-group">
          <select name="assigned_to" class="form-select">
            <option value="">{{ __('اختر مشغّل') }}</option>
            @foreach($operators as $op)
            <option value="{{ $op->id }}" {{ $order->assigned_to==$op->id ? 'selected' : '' }}>{{ $op->name }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn btn-ghost btn-sm" style="width:100%;justify-content:center">
          <x-icon name="user" size="14" /> {{ __('تعيين') }}
        </button>
      </form>
    </div>

    {{-- Invoice --}}
    @if($order->invoice)
    <div class="form-card" style="margin-bottom:1rem">
      <h3 style="margin-bottom:.5rem;display:flex;align-items:center;gap:.5rem">
        <x-icon name="invoices" size="15" style="color:var(--y)" /> {{ __('الفاتورة') }}
      </h3>
      <p style="font-size:13px;color:var(--text-3)">{{ $order->invoice->invoice_number }}</p>
      <a href="{{ route('admin.invoices.download', $order->invoice) }}" class="btn btn-ghost btn-sm" style="margin-top:.75rem">
        <x-icon name="download" size="14" /> {{ __('تحميل') }}
      </a>
    </div>
    @endif

    {{-- Delete Order --}}
    <div class="form-card">
      <h3 style="margin-bottom:.75rem;color:var(--bad)">{{ __('منطقة الخطر') }}</h3>
      <form method="POST" action="{{ route('admin.orders.destroy', $order) }}">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" style="width:100%;justify-content:center" onclick="return confirm('{{ __('هل أنت متأكد من حذف هذا الطلب نهائياً؟ لا يمكن التراجع.') }}')">
          <x-icon name="trash" size="14" /> {{ __('حذف الطلب') }}
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
