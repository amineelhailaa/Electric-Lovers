@extends('admin.layouts.app')
@section('page_title', __('المنتجات'))
@section('actions')
<a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
  <x-icon name="plus" size="14" /> {{ __('منتج جديد') }}
</a>
@endsection

@section('content')
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>{{ __('الصورة') }}</th>
        <th>{{ __('الاسم') }}</th>
        <th>{{ __('السعر') }}</th>
        <th>{{ __('السعر القديم') }}</th>
        <th>{{ __('الحالة') }}</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
    @forelse($products as $p)
    <tr>
      <td>
        @if($p->image)
          <img src="{{ $p->optimizedImage(96) }}" loading="lazy" style="width:48px;height:48px;border-radius:8px;object-fit:cover">
        @else
          <div style="width:48px;height:48px;border-radius:8px;background:var(--panel-2);display:grid;place-items:center;color:var(--text-3)">
            <x-icon name="products" size="20" />
          </div>
        @endif
      </td>
      <td style="font-weight:500">{{ $p->translated_name }}</td>
      <td style="font-weight:600;color:var(--y)">{{ $p->price }} {{ $p->currency }}</td>
      <td style="color:var(--text-3)">{{ $p->old_price ? $p->old_price.' '.$p->currency : '—' }}</td>
      <td>
        @if($p->is_active)
          <span class="badge-status badge-confirmed">{{ __('نشط') }}</span>
        @else
          <span class="badge-status badge-cancelled">{{ __('معطّل') }}</span>
        @endif
      </td>
      <td style="display:flex;gap:.4rem;align-items:center">
        <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-ghost btn-sm">
          <x-icon name="edit" size="13" /> {{ __('تعديل') }}
        </a>
        <form method="POST" action="{{ route('admin.products.destroy', $p) }}" style="margin:0">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" style="padding:.35rem .6rem;font-size:12px" onclick="return confirm('{{ __('هل أنت متأكد من حذف هذا المنتج؟') }}')">
            <x-icon name="trash" size="13" /> {{ __('حذف') }}
          </button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="6" class="table-empty">{{ __('لا توجد منتجات') }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
<div class="pagination">{{ $products->links() }}</div>
@endsection
