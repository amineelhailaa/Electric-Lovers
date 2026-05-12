@extends('admin.layouts.app')
@section('page_title', isset($product) ? __('تعديل المنتج') : __('منتج جديد'))

@section('content')
<form method="POST" action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
  @csrf
  @if(isset($product)) @method('PUT') @endif

  <div class="form-card" style="max-width:800px">
    <h3 style="margin-bottom:1.25rem">{{ __('الاسم') }}</h3>
    <div class="form-group"><label class="form-label">العربية</label><input name="name_ar" class="form-input" value="{{ old('name_ar', $product->name['ar'] ?? '') }}" required>@error('name_ar')<div class="err-msg" style="color:var(--danger);font-size:12px">{{ $message }}</div>@enderror</div>
    <div class="form-group"><label class="form-label">Français</label><input name="name_fr" class="form-input" value="{{ old('name_fr', $product->name['fr'] ?? '') }}" required>@error('name_fr')<div class="err-msg" style="color:var(--danger);font-size:12px">{{ $message }}</div>@enderror</div>
    <div class="form-group"><label class="form-label">English</label><input name="name_en" class="form-input" value="{{ old('name_en', $product->name['en'] ?? '') }}" required>@error('name_en')<div class="err-msg" style="color:var(--danger);font-size:12px">{{ $message }}</div>@enderror</div>

    <h3 style="margin:1.5rem 0 1.25rem">{{ __('الوصف') }}</h3>
    <div class="form-group"><label class="form-label">العربية</label><textarea name="description_ar" class="form-textarea" rows="3" required>{{ old('description_ar', $product->description['ar'] ?? '') }}</textarea></div>
    <div class="form-group"><label class="form-label">Français</label><textarea name="description_fr" class="form-textarea" rows="3" required>{{ old('description_fr', $product->description['fr'] ?? '') }}</textarea></div>
    <div class="form-group"><label class="form-label">English</label><textarea name="description_en" class="form-textarea" rows="3" required>{{ old('description_en', $product->description['en'] ?? '') }}</textarea></div>

    <h3 style="margin:1.5rem 0 1.25rem">{{ __('التسعير') }}</h3>
    <div class="form-row">
      <div class="form-group"><label class="form-label">{{ __('السعر') }}</label><input name="price" type="number" step="0.01" class="form-input" value="{{ old('price', $product->price ?? '') }}" required></div>
      <div class="form-group"><label class="form-label">{{ __('السعر القديم') }}</label><input name="old_price" type="number" step="0.01" class="form-input" value="{{ old('old_price', $product->old_price ?? '') }}"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">{{ __('العملة') }}</label><input name="currency" class="form-input" value="{{ old('currency', $product->currency ?? 'د.م') }}" required></div>
      <div class="form-group"><label class="form-label">{{ __('ترتيب العرض') }}</label><input name="sort_order" type="number" class="form-input" value="{{ old('sort_order', $product->sort_order ?? 0) }}"></div>
    </div>

    <h3 style="margin:1.5rem 0 1.25rem">{{ __('أسعار الجملة والعروض (اختياري)') }}</h3>
    <p style="font-size:13px;color:var(--text-3);margin-top:-.8rem;margin-bottom:1rem">{{ __('أضف أسعاراً خاصة لكميات معينة. إذا لم تضف سعراً، سيحسب بالسعر الافتراضي × الكمية.') }}</p>
    <div id="volumePricesContainer">
      @php
        $vPrices = old('volume_qty') ? array_combine(old('volume_qty'), old('volume_price')) : (isset($product) && is_array($product->volume_prices) ? $product->volume_prices : []);
      @endphp
      @foreach($vPrices as $qty => $price)
        @if($qty && $price)
        <div class="form-row volume-row" style="align-items:flex-end;margin-bottom:1rem">
          <div class="form-group" style="margin:0"><label class="form-label">{{ __('الكمية') }}</label><input name="volume_qty[]" type="number" min="2" class="form-input" value="{{ $qty }}" required></div>
          <div class="form-group" style="margin:0"><label class="form-label">{{ __('السعر الإجمالي') }}</label><input name="volume_price[]" type="number" step="0.01" class="form-input" value="{{ $price }}" required></div>
          <div class="form-group" style="margin:0;flex:0 0 auto"><button type="button" class="btn btn-secondary" style="color:var(--danger);padding:.6rem" onclick="this.closest('.volume-row').remove()"><span class="material-symbols-outlined" style="font-size:20px">delete</span></button></div>
        </div>
        @endif
      @endforeach
    </div>
    <button type="button" class="btn btn-secondary" style="font-size:13px;margin-bottom:1.5rem" onclick="addVolumeRow()"><span class="material-symbols-outlined" style="font-size:16px">add</span> {{ __('إضافة عرض جديد') }}</button>


    <div class="form-row">
      <div class="form-group">
        <label class="form-label">{{ __('صورة المنتج') }}</label>
        <input name="image" type="file" class="form-input" accept="image/*" id="imageInput" onchange="previewImage(this)">
        <div id="imagePreviewWrap" style="margin-top:.75rem;{{ (isset($product) && $product->image) ? '' : 'display:none;' }}">
          <img id="imagePreview"
               src="{{ (isset($product) && $product->image) ? $product->optimizedImage(400) : '' }}"
               alt="{{ __('معاينة الصورة') }}"
               style="max-width:200px;max-height:160px;border-radius:10px;border:1px solid var(--line-strong);object-fit:cover">
        </div>
      </div>
      <div class="form-group"><label class="form-label">{{ __('الحالة') }}</label><select name="is_active" class="form-select"><option value="1" {{ old('is_active', $product->is_active ?? 1) ? 'selected' : '' }}>{{ __('نشط') }}</option><option value="0" {{ !old('is_active', $product->is_active ?? 1) ? 'selected' : '' }}>{{ __('معطّل') }}</option></select></div>
    </div>

    @if($errors->any())
    <div style="margin-top:1rem;padding:.75rem 1rem;border-radius:10px;background:rgba(245,89,76,0.1);border:1px solid rgba(245,89,76,0.3);color:var(--danger);font-size:13px">
      <strong>{{ __('يرجى تصحيح الأخطاء التالية:') }}</strong>
      <ul style="margin:.5rem 0 0;padding-inline-start:1.2rem">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
    @endif

    <button type="submit" class="btn btn-primary" style="margin-top:1rem">{{ isset($product) ? __('حفظ التعديلات') : __('إنشاء المنتج') }}</button>
  </div>
</form>

<script>
function addVolumeRow() {
  const container = document.getElementById('volumePricesContainer');
  const row = document.createElement('div');
  row.className = 'form-row volume-row';
  row.style.alignItems = 'flex-end';
  row.style.marginBottom = '1rem';
  row.innerHTML = `
    <div class="form-group" style="margin:0"><label class="form-label">{{ __('الكمية') }}</label><input name="volume_qty[]" type="number" min="2" class="form-input" required></div>
    <div class="form-group" style="margin:0"><label class="form-label">{{ __('السعر الإجمالي') }}</label><input name="volume_price[]" type="number" step="0.01" class="form-input" required></div>
    <div class="form-group" style="margin:0;flex:0 0 auto"><button type="button" class="btn btn-secondary" style="color:var(--danger);padding:.6rem" onclick="this.closest('.volume-row').remove()"><span class="material-symbols-outlined" style="font-size:20px">delete</span></button></div>
  `;
  container.appendChild(row);
}

function previewImage(input) {
  const wrap = document.getElementById('imagePreviewWrap');
  const img = document.getElementById('imagePreview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      img.src = e.target.result;
      wrap.style.display = 'block';
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
@endsection
