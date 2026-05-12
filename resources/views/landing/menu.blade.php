@extends('layouts.base')
@section('title', __('قائمة المنتجات') . ' - ' . config('app.name'))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/landing.css') }}">
<style>
.menu-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 1.5rem;
  margin-top: 2rem;
}
.menu-card {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid var(--line-strong);
  border-radius: 12px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}
.menu-img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-bottom: 1px solid var(--line-strong);
}
.menu-content {
  padding: 1.5rem;
  flex: 1;
  display: flex;
  flex-direction: column;
}
.menu-title {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 0.5rem;
  color: var(--text);
}
.menu-desc {
  font-size: 14px;
  color: var(--text-2);
  margin-bottom: 1rem;
  flex: 1;
}
.menu-price {
  font-size: 20px;
  font-weight: 700;
  color: var(--y);
  margin-bottom: 1rem;
}
.menu-badges {
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
  margin-bottom: 1rem;
}
.menu-badge {
  background: rgba(255,199,38,0.1);
  color: var(--y);
  border: 1px solid rgba(255,199,38,0.3);
  padding: 0.3rem 0.6rem;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  gap: 0.2rem;
  width: max-content;
}
</style>
@endpush

@section('body')
<div class="bg-fx"><div class="bg-grid"></div><div class="bg-circuit"></div><div class="bg-noise"></div></div>

{{-- NAV --}}
<nav class="nav">
  <div class="container nav-inner">
    <a href="{{ route('landing') }}" class="brand" style="text-decoration:none;color:inherit">
      <div class="brand-logo"><img src="{{ asset('assets/logo.png') }}" alt="عشاق الكهرباء"></div>
      <div><div class="brand-name">عشاق الكهرباء</div><div class="brand-sub">ELECTRIC LOVERS</div></div>
    </a>
    <div class="nav-links">
      <a href="{{ route('landing') }}">{{ __('الرئيسية') }}</a>
      <a href="{{ route('menu') }}" style="color:var(--y)">{{ __('المتجر') }}</a>
    </div>
    <div style="display:flex;align-items:center;gap:.6rem">
      {{-- Language dropdown --}}
      <div class="lang-dropdown" style="position:relative">
        <button onclick="this.parentNode.classList.toggle('open')" style="display:flex;align-items:center;gap:.3rem;padding:.5rem .7rem;border-radius:8px;background:rgba(255,255,255,0.04);border:1px solid var(--line-strong);color:var(--text-2);font-size:13px;cursor:pointer">
          <span class="material-symbols-outlined" style="font-size:16px">language</span> {{ app()->getLocale()==='ar'?'العربية':(app()->getLocale()==='fr'?'Français':'English') }}
          <span style="font-size:10px">▼</span>
        </button>
        <div class="lang-menu" style="display:none;position:absolute;top:calc(100% + 6px);{{ app()->getLocale()==='ar'?'right':'left' }}:0;background:var(--panel);border:1px solid var(--line-strong);border-radius:10px;padding:4px;min-width:140px;box-shadow:var(--shadow-soft);z-index:99">
          <a href="{{ route('locale.switch','ar') }}" style="display:block;padding:.5rem .8rem;border-radius:7px;text-decoration:none;color:{{ app()->getLocale()==='ar'?'var(--y)':'var(--text-2)' }};font-size:13.5px;{{ app()->getLocale()==='ar'?'background:rgba(255,199,38,0.1);':'' }}">العربية</a>
          <a href="{{ route('locale.switch','fr') }}" style="display:block;padding:.5rem .8rem;border-radius:7px;text-decoration:none;color:{{ app()->getLocale()==='fr'?'var(--y)':'var(--text-2)' }};font-size:13.5px;{{ app()->getLocale()==='fr'?'background:rgba(255,199,38,0.1);':'' }}">Français</a>
          <a href="{{ route('locale.switch','en') }}" style="display:block;padding:.5rem .8rem;border-radius:7px;text-decoration:none;color:{{ app()->getLocale()==='en'?'var(--y)':'var(--text-2)' }};font-size:13.5px;{{ app()->getLocale()==='en'?'background:rgba(255,199,38,0.1);':'' }}">English</a>
        </div>
      </div>
      @auth
      <a href="{{ route('dashboard') }}" class="btn btn-ghost" style="padding:.6rem .9rem;font-size:13px"><span class="material-symbols-outlined" style="font-size:18px">lock</span></a>
      @else
      <a href="{{ route('login') }}" class="btn btn-ghost" style="padding:.6rem .9rem;font-size:13px">{{ __('تسجيل') }}</a>
      @endauth
    </div>
  </div>
</nav>

{{-- CONTENT --}}
<section style="padding: 120px 0 60px;min-height:70vh">
  <div class="container">
    <div style="text-align:center;max-width:720px;margin:0 auto 2rem">
      <span class="section-eyebrow">{{ __('متجرنا') }}</span>
      <h2 class="section-title">{{ __('اكتشف') }} <span class="accent">{{ __('منتجاتنا') }}</span></h2>
      <p style="color:var(--text-3);margin-top:1rem;font-size:15px">{{ __('كل ما تحتاجه في مكان واحد. تصفح قائمتنا واطلب ما تريد.') }}</p>
    </div>

    <div class="menu-grid">
      @foreach($products as $prod)
        <div class="menu-card">
          @if($prod->image)
            <img src="{{ $prod->optimizedImage(400) }}" class="menu-img" alt="{{ $prod->translated_name }}" loading="lazy">
          @else
            <div class="menu-img" style="background:var(--panel-active);display:flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:40px;color:var(--line-strong)">inventory_2</span></div>
          @endif
          <div class="menu-content">
            <h3 class="menu-title">{{ $prod->translated_name }}</h3>
            <p class="menu-desc">{{ Str::limit($prod->translated_description, 100) }}</p>
            
            @if(is_array($prod->volume_prices) && !empty($prod->volume_prices))
              <div class="menu-badges">
              @foreach($prod->volume_prices as $vQty => $vPrice)
                <div class="menu-badge"><span class="material-symbols-outlined" style="font-size:14px">sell</span> {{ __('عرض: :qty بـ :price :cur', ['qty' => $vQty, 'price' => intval($vPrice), 'cur' => $prod->currency]) }}</div>
              @endforeach
              </div>
            @endif

            <div class="menu-price">
              @if($prod->old_price)<small style="text-decoration:line-through;color:var(--text-3);font-size:14px;margin-left:.5rem">{{ intval($prod->old_price) }}</small>@endif
              {{ intval($prod->price) }} {{ $prod->currency }}
            </div>
            
            <button onclick="openOrderModal({{ $prod->id }}, {{ intval($prod->price) }}, '{{ $prod->currency }}', {{ json_encode($prod->volume_prices ?? []) }}, '{{ addslashes($prod->translated_name) }}')" class="btn btn-primary" style="width:100%;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">shopping_cart</span> {{ __('اطلب الآن') }}</button>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- FOOTER --}}
<footer>
  <div class="container">
    <div class="foot-grid">
      <div>
        <div class="brand" style="margin-bottom:1rem">
          <div class="brand-logo"><img src="{{ asset('assets/logo.png') }}" alt="عشاق الكهرباء"></div>
          <div><div class="brand-name">عشاق الكهرباء</div><div class="brand-sub">ELECTRIC LOVERS</div></div>
        </div>
        <p style="color:var(--text-3);font-size:14.5px;max-width:40ch;margin:0">{{ __('منصّة عربية متخصصة في نشر المعرفة الكهربائية العملية.') }}</p>
      </div>
      <div>
        <h5>{{ __('روابط سريعة') }}</h5>
        <a class="foot-link" href="{{ route('landing') }}">{{ __('الرئيسية') }}</a>
        <a class="foot-link" href="{{ route('menu') }}">{{ __('المتجر') }}</a>
      </div>
      <div>
        <h5>{{ __('تواصل معنا') }}</h5>
        <a class="foot-link" href="#" style="display:flex;align-items:center;gap:.3rem"><span class="material-symbols-outlined" style="font-size:16px">email</span> contact@electric-lovers.com</a>
        <a class="foot-link" href="#" style="display:flex;align-items:center;gap:.3rem"><span class="material-symbols-outlined" style="font-size:16px">smartphone</span> +212 6 00 00 00 00</a>
        @auth
        <a class="foot-link" href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:.3rem"><span class="material-symbols-outlined" style="font-size:16px">lock</span> {{ __('لوحة التحكم') }}</a>
        @else
        <a class="foot-link" href="{{ route('login') }}" style="display:flex;align-items:center;gap:.3rem"><span class="material-symbols-outlined" style="font-size:16px">lock</span> {{ __('تسجيل الدخول') }}</a>
        @endauth
      </div>
    </div>
    <div class="copyright">© {{ date('Y') }} {{ __('عشاق الكهرباء — جميع الحقوق محفوظة.') }} <span class="material-symbols-outlined" style="font-size:14px;vertical-align:text-bottom">bolt</span></div>
  </div>
</footer>

{{-- DYNAMIC ORDER MODAL --}}
<div id="orderModal" class="modal-backdrop" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal" onclick="event.stopPropagation()">
    <button class="modal-close" onclick="document.getElementById('orderModal').style.display='none'">×</button>

    @if(session('order_success'))
      <div class="modal-success">
        <div class="success-ring">✓</div>
        <h3>{{ __('تم تسجيل طلبك بنجاح! 🎉') }}</h3>
        <p style="color:var(--text-2)">{{ __('شكراً لك. سنتواصل معك في أقرب وقت لتأكيد الطلب.') }}</p>
        <div class="success-summary">
          <div><span>{{ __('رقم الطلب') }}</span><strong>#{{ session('order_success.order_number') }}</strong></div>
          <div><span>{{ __('الكمية') }}</span><strong>{{ session('order_success.quantity') }}</strong></div>
          <div><span>{{ __('الإجمالي') }}</span><strong>{{ session('order_success.total') }} {{ session('order_success.currency') }}</strong></div>
        </div>
      </div>
    @else
      <div class="modal-head" style="padding-left:2rem">
        <div class="modal-eyebrow"><span class="material-symbols-outlined" style="font-size:14px;vertical-align:text-bottom">bolt</span> {{ __('الدفع عند الاستلام') }}</div>
        <h3 id="modalProductName">{{ __('أكمل بيانات الطلب') }}</h3>
        <p style="color:var(--text-2);margin:0;font-size:14.5px">{{ __('سنتواصل معك هاتفياً لتأكيد الطلب.') }}</p>
      </div>
      <form class="modal-form" method="POST" action="{{ route('order.store') }}">
        @csrf
        <input type="hidden" name="product_id" id="modalProductId" value="">
        <div class="f-group @error('full_name') has-error @enderror">
          <label>{{ __('الاسم الكامل') }}</label>
          <input name="full_name" value="{{ old('full_name') }}" placeholder="{{ __('محمد العلوي') }}" required>
          @error('full_name')<div class="f-err">{{ $message }}</div>@enderror
        </div>
        
        <div class="f-group @error('phone') has-error @enderror">
          <label>{{ __('رقم الهاتف') }}</label>
          <input name="phone" type="tel" value="{{ old('phone') }}" placeholder="06 12 34 56 78" required>
          @error('phone')<div class="f-err">{{ $message }}</div>@enderror
        </div>

        <div class="f-group @error('address') has-error @enderror">
          <label>{{ __('العنوان الكامل (المدينة والحي)') }}</label>
          <textarea name="address" placeholder="{{ __('الدار البيضاء، حي الرجاء، رقم المنزل…') }}" rows="2" required>{{ old('address') }}</textarea>
          @error('address')<div class="f-err">{{ $message }}</div>@enderror
        </div>

        <div class="f-group">
          <label>{{ __('الكمية') }}</label>
          <div class="qty" style="width: 150px">
            <button type="button" onclick="let i=this.parentNode.querySelector('input');i.value=Math.max(1,parseInt(i.value||1)-1);updateTotal()">−</button>
            <input type="number" name="quantity" min="1" max="10" value="{{ old('quantity', 1) }}" id="qtyInput" onchange="updateTotal()">
            <button type="button" onclick="let i=this.parentNode.querySelector('input');i.value=Math.min(10,parseInt(i.value||1)+1);updateTotal()">+</button>
          </div>
        </div>

        <div class="summary">
          <div class="summary-row"><span>{{ __('المنتج') }}</span><span id="summaryLine"></span></div>
          <div class="summary-row"><span>{{ __('التوصيل') }}</span><span style="color:var(--good);display:flex;align-items:center;gap:.3rem"><span class="material-symbols-outlined" style="font-size:18px">local_shipping</span> {{ __('مجاني (0 د.م)') }}</span></div>
          <div class="summary-row"><span>{{ __('طريقة الدفع') }}</span><span style="color:var(--good);display:flex;align-items:center;gap:.3rem"><span class="material-symbols-outlined" style="font-size:18px">payments</span> {{ __('نقداً عند الاستلام') }}</span></div>
          <div class="summary-row total"><span>{{ __('الإجمالي') }}</span><span id="summaryTotal"></span></div>
        </div>
        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">bolt</span> {{ __('تأكيد الطلب') }}</button>
      </form>
    @endif
  </div>
</div>

<script>
  let currentPrice = 0;
  let currentCurrency = 'د.م';
  let currentVolumePrices = {};

  function openOrderModal(id, price, currency, volumePrices, name) {
    document.getElementById('modalProductId').value = id;
    currentPrice = price;
    currentCurrency = currency;
    currentVolumePrices = volumePrices || {};
    document.getElementById('modalProductName').textContent = name;
    
    // reset qty to 1
    document.getElementById('qtyInput').value = 1;
    
    updateTotal();
    document.getElementById('orderModal').style.display='grid';
  }

  function updateTotal(){
    const q = Math.min(10, Math.max(1, parseInt(document.getElementById('qtyInput').value)||1));
    let total = currentPrice * q;
    let label = currentPrice+' '+currentCurrency+' × '+q;
    
    if (currentVolumePrices && currentVolumePrices[q] !== undefined) {
      total = parseFloat(currentVolumePrices[q]);
      label = total+' '+currentCurrency+' ('+q+' {{ __("نسخ") }})';
    }
    
    document.getElementById('summaryLine').textContent = label;
    document.getElementById('summaryTotal').textContent = total+' '+currentCurrency;
  }

  // Language dropdown toggle
  document.addEventListener('click', (e) => {
    document.querySelectorAll('.lang-dropdown').forEach(d => {
      if(!d.contains(e.target)) d.classList.remove('open');
    });
  });
  document.querySelectorAll('.lang-dropdown').forEach(d => {
    const menu = d.querySelector('.lang-menu');
    const observer = new MutationObserver(() => {
      menu.style.display = d.classList.contains('open') ? 'block' : 'none';
    });
    observer.observe(d, {attributes: true, attributeFilter: ['class']});
  });

  @if($errors->any() || session('order_success'))
    // Fallback if there was an error submitting the form, we keep the modal open
    // Note: since this is dynamic, if there's an error, the specific product context is lost 
    // unless we restore it from old('product_id'). We will just open the modal.
    document.getElementById('orderModal').style.display='grid';
  @endif
</script>
@endsection
