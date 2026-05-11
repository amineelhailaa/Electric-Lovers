@extends('admin.layouts.app')
@section('page_title', isset($operator) ? __('تعديل المشغّل') : __('مشغّل جديد'))

@section('content')
<form method="POST" action="{{ isset($operator) ? route('admin.operators.update', $operator) : route('admin.operators.store') }}">
  @csrf
  @if(isset($operator)) @method('PUT') @endif

  <div class="form-card" style="max-width:600px">
    <div class="form-group"><label class="form-label">{{ __('الاسم') }}</label><input name="name" class="form-input" value="{{ old('name', $operator->name ?? '') }}" required></div>
    <div class="form-group"><label class="form-label">{{ __('البريد') }}</label><input name="email" type="email" class="form-input" value="{{ old('email', $operator->email ?? '') }}" required></div>
    <div class="form-group"><label class="form-label">{{ __('الهاتف') }}</label><input name="phone" class="form-input" value="{{ old('phone', $operator->phone ?? '') }}"></div>
    <div class="form-group"><label class="form-label">{{ __('كلمة المرور') }} {{ isset($operator)?'('.__('اتركها فارغة لعدم التغيير').')':'' }}</label><input name="password" type="password" class="form-input" {{ isset($operator)?'':'required' }}></div>
    @if(isset($operator))
    <div class="form-group"><label class="form-label">{{ __('الحالة') }}</label><select name="is_active" class="form-select"><option value="1" {{ $operator->is_active?'selected':'' }}>{{ __('نشط') }}</option><option value="0" {{ !$operator->is_active?'selected':'' }}>{{ __('معطّل') }}</option></select></div>
    @endif
    <button type="submit" class="btn btn-primary" style="margin-top:.5rem">{{ isset($operator) ? __('حفظ') : __('إنشاء') }}</button>
  </div>
</form>
@endsection
