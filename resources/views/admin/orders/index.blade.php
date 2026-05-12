@extends('admin.layouts.app')
@section('page_title', __('الطلبات'))
@section('actions')
<form method="POST" action="{{ route('admin.orders.distribute') }}" style="display:inline">
  @csrf
  <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('{{ __('هل تريد توزيع الطلبات المعلّقة على المشغّلين النشطين؟') }}')">
    <x-icon name="operators" size="14" /> {{ __('توزيع الطلبات') }}
  </button>
</form>
<button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('exportModal').style.display='grid'">
  <x-icon name="export" size="14" /> {{ __('تصدير') }}
</button>
@endsection

@section('content')
@php $exportStatuses = array_filter((array) request('status', [])); @endphp
<div class="table-wrap">
  <div class="table-toolbar">
    <form method="GET" class="table-search">
      <x-icon name="search" size="16" />
      <input name="search" value="{{ request('search') }}" placeholder="{{ __('بحث بالاسم، الهاتف، رقم الطلب...') }}">
    </form>
    <div class="table-filters">
      <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:center">
        @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
        <select name="status" class="form-select" style="padding:.4rem .6rem;font-size:13px;border-radius:8px;height:36px" onchange="this.form.submit()">
          <option value="">{{ __('كل الحالات') }}</option>
          @foreach(['pending','confirmed','shipped','delivered','cancelled','returned'] as $s)
          <option value="{{ $s }}" {{ request('status')==$s ? 'selected' : '' }}>{{ __($s) }}</option>
          @endforeach
        </select>
        <select name="assigned_to" class="form-select" style="padding:.4rem .6rem;font-size:13px;border-radius:8px;height:36px" onchange="this.form.submit()">
          <option value="">{{ __('كل المشغّلين') }}</option>
          @foreach($operators as $op)
          <option value="{{ $op->id }}" {{ request('assigned_to')==$op->id ? 'selected' : '' }}>{{ $op->name }}</option>
          @endforeach
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input" style="padding:.4rem .6rem;font-size:13px;border-radius:8px;height:36px;width:auto" onchange="this.form.submit()">
        <input type="date" name="date_to"   value="{{ request('date_to') }}"   class="form-input" style="padding:.4rem .6rem;font-size:13px;border-radius:8px;height:36px;width:auto" onchange="this.form.submit()">
      </form>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>{{ __('العميل') }}</th>
        <th>{{ __('الهاتف') }}</th>
        <th>{{ __('المدينة') }}</th>
        <th>{{ __('الكمية') }}</th>
        <th>{{ __('الإجمالي') }}</th>
        <th>{{ __('الحالة') }}</th>
        <th>{{ __('المشغّل') }}</th>
        <th>{{ __('التاريخ') }}</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
    @forelse($orders as $order)
    <tr>
      <td><a href="{{ route('admin.orders.show', $order) }}" style="color:var(--y);font-weight:600">{{ $order->order_number }}</a></td>
      <td>{{ $order->full_name }}</td>
      <td dir="ltr" style="text-align:start">{{ $order->phone }}</td>
      <td>{{ $order->city ?? '—' }}</td>
      <td>{{ $order->quantity }}</td>
      <td style="font-weight:600">{{ $order->total_price }} {{ $order->currency }}</td>
      <td><span class="badge-status badge-{{ $order->status }}">{{ __($order->status) }}</span></td>
      <td>{{ $order->operator?->name ?? '—' }}</td>
      <td style="color:var(--text-3);font-size:13px">{{ $order->created_at->format('d/m/Y') }}</td>
      <td style="display:flex;gap:.4rem;align-items:center">
        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-ghost btn-sm">
          <x-icon name="eye" size="13" /> {{ __('عرض') }}
        </a>
        <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" style="margin:0">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" style="padding:.35rem .6rem;font-size:12px" onclick="return confirm('{{ __('هل أنت متأكد من حذف هذا الطلب؟') }}')">
            <x-icon name="trash" size="13" />
          </button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="10" class="table-empty">{{ __('لا توجد طلبات') }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
<div class="pagination">{{ $orders->links() }}</div>

<div id="exportModal" class="modal-backdrop" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:100;place-items:center;padding:1rem" onclick="if(event.target===this)this.style.display='none'">
  <div class="form-card" style="width:min(520px,100%);background:var(--bg-1);box-shadow:var(--shadow-soft)" onclick="event.stopPropagation()">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1rem">
      <h3 style="margin:0">{{ __('تصدير الطلبات') }}</h3>
      <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('exportModal').style.display='none'">×</button>
    </div>

    <form method="GET" action="{{ route('admin.orders.export') }}">
      @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
      @if(request('assigned_to'))<input type="hidden" name="assigned_to" value="{{ request('assigned_to') }}">@endif
      @if(request('city'))<input type="hidden" name="city" value="{{ request('city') }}">@endif

      <div class="form-group">
        <label class="form-label">{{ __('حالات الطلبات') }}</label>
        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.5rem">
          @foreach(\App\Models\Order::STATUSES as $s)
            <label style="display:flex;align-items:center;gap:.45rem;padding:.55rem .7rem;border:1px solid var(--line-strong);border-radius:10px;color:var(--text-2);font-size:13px">
              <input type="checkbox" name="status[]" value="{{ $s }}" {{ in_array($s, $exportStatuses, true) ? 'checked' : '' }}>
              {{ __($s) }}
            </label>
          @endforeach
        </div>
        <small style="color:var(--text-3);font-size:12px">{{ __('اترك الحالات فارغة لتصدير كل الطلبات.') }}</small>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">{{ __('من تاريخ') }}</label>
          <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input">
        </div>
        <div class="form-group">
          <label class="form-label">{{ __('إلى تاريخ') }}</label>
          <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input">
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:.5rem">
        <x-icon name="export" size="14" /> {{ __('تحميل Excel') }}
      </button>
    </form>
  </div>
</div>
@endsection
