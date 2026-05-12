@extends('admin.layouts.app')
@section('page_title', __('المشغّلون'))
@section('actions')
<a href="{{ route('admin.operators.create') }}" class="btn btn-primary btn-sm">
  <x-icon name="plus" size="14" /> {{ __('مشغّل جديد') }}
</a>
@endsection

@section('content')
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>{{ __('الاسم') }}</th>
        <th>{{ __('البريد') }}</th>
        <th>{{ __('الهاتف') }}</th>
        <th>{{ __('الطلبات') }}</th>
        <th>{{ __('الحالة') }}</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
    @forelse($operators as $op)
    <tr>
      <td>
        <div style="display:flex;align-items:center;gap:.6rem">
          <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--b),var(--c));display:grid;place-items:center;font-weight:700;font-size:13px;flex-shrink:0;color:#fff">{{ mb_substr($op->name,0,1) }}</div>
          <span style="font-weight:600">{{ $op->name }}</span>
        </div>
      </td>
      <td style="color:var(--text-3)">{{ $op->email }}</td>
      <td dir="ltr" style="text-align:start">{{ $op->phone ?? '—' }}</td>
      <td>
        <span style="font-family:'Readex Pro',sans-serif;font-weight:700;color:var(--y)">{{ $op->assigned_orders_count }}</span>
      </td>
      <td>
        @if($op->is_active)
          <span class="badge-status badge-confirmed">{{ __('نشط') }}</span>
        @else
          <span class="badge-status badge-cancelled">{{ __('معطّل') }}</span>
        @endif
      </td>
      <td style="display:flex;gap:.4rem;align-items:center">
        <a href="{{ route('admin.operators.edit', $op) }}" class="btn btn-ghost btn-sm">
          <x-icon name="edit" size="13" /> {{ __('تعديل') }}
        </a>
        <a href="{{ route('admin.chat.start', $op) }}" class="btn btn-ghost btn-sm" title="{{ __('محادثة') }}">
          <x-icon name="chat" size="13" />
        </a>
        <form method="POST" action="{{ route('admin.operators.toggle', $op) }}" style="margin:0">
          @csrf
          @method('PATCH')
          <button type="submit" class="btn btn-sm {{ $op->is_active ? 'btn-danger' : 'btn-success' }}" title="{{ $op->is_active ? __('تعطيل') : __('تنشيط') }}" style="padding:.35rem .6rem;font-size:12px">
            {{ $op->is_active ? __('تعطيل') : __('تنشيط') }}
          </button>
        </form>
        <form method="POST" action="{{ route('admin.operators.destroy', $op) }}" style="margin:0">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" style="padding:.35rem .6rem;font-size:12px" onclick="return confirm('{{ __('هل أنت متأكد من حذف هذا المشغّل؟') }}')">
            <x-icon name="trash" size="13" />
          </button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="6" class="table-empty">{{ __('لا يوجد مشغّلون') }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
