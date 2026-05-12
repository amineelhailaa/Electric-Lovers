@extends('admin.layouts.app')
@section('page_title', __('الفواتير'))

@section('content')
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>{{ __('رقم الطلب') }}</th>
        <th>{{ __('المبلغ') }}</th>
        <th>{{ __('اللغة') }}</th>
        <th>{{ __('التاريخ') }}</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
    @forelse($invoices as $inv)
    <tr>
      <td style="color:var(--y);font-weight:600">{{ $inv->invoice_number }}</td>
      <td>
        <a href="{{ route('admin.orders.show', $inv->order_id) }}" style="color:var(--b)">
          {{ $inv->order?->order_number }}
        </a>
      </td>
      <td style="font-weight:600">{{ $inv->amount }} {{ $inv->order?->currency }}</td>
      <td>
        <span class="badge-status badge-shipped" style="font-size:11px">{{ strtoupper($inv->language) }}</span>
      </td>
      <td style="color:var(--text-3);font-size:13px">{{ $inv->generated_at?->format('d/m/Y H:i') ?? '—' }}</td>
      <td style="display:flex;gap:.4rem;align-items:center">
        <a href="{{ route('admin.invoices.download', $inv) }}" class="btn btn-ghost btn-sm">
          <x-icon name="download" size="13" /> {{ __('تحميل') }}
        </a>
        <form method="POST" action="{{ route('admin.invoices.destroy', $inv) }}" style="margin:0">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" style="padding:.35rem .6rem;font-size:12px" onclick="return confirm('{{ __('هل أنت متأكد من حذف هذه الفاتورة؟') }}')">
            <x-icon name="trash" size="13" />
          </button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="6" class="table-empty">{{ __('لا توجد فواتير') }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
<div class="pagination">{{ $invoices->links() }}</div>
@endsection
