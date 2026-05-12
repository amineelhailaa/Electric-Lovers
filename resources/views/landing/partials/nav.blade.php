@php
  $active = $active ?? 'landing';
@endphp

<nav class="nav">
  <div class="container nav-inner">
    <a href="{{ route('landing') }}" class="brand" style="text-decoration:none;color:inherit">
      <div class="brand-logo"><img src="{{ asset('assets/logo.png') }}" alt="{{ __('عشاق الكهرباء') }}"></div>
      <div class="brand-copy"><div class="brand-name">{{ __('عشاق الكهرباء') }}</div><div class="brand-sub">{{ __('ELECTRIC LOVERS') }}</div></div>
    </a>

    <div class="nav-links" id="navLinks">
      <a href="{{ route('landing') }}" style="{{ $active === 'landing' ? 'color:var(--y)' : '' }}">{{ __('الرئيسية') }}</a>
      <a href="{{ route('menu') }}" style="{{ $active === 'menu' ? 'color:var(--y)' : '' }}">{{ __('المتجر') }}</a>
      @if($active === 'landing')
        <a href="#about">{{ __('عن الكتاب') }}</a>
        <a href="#why">{{ __('لماذا الكتاب') }}</a>
        <a href="#preview">{{ __('معاينة') }}</a>
        <a href="#testimonials">{{ __('آراء القرّاء') }}</a>
        <a href="#faq">{{ __('الأسئلة') }}</a>
      @endif
    </div>

    <div class="nav-actions">
      <div class="lang-dropdown" style="position:relative">
        <button onclick="this.parentNode.classList.toggle('open')" class="btn-action" aria-label="{{ __('تغيير اللغة') }}">
          <span class="material-symbols-outlined" style="font-size:16px">language</span>
          <span class="lang-current">{{ app()->getLocale()==='ar'?'العربية':(app()->getLocale()==='fr'?'Français':'English') }}</span>
          <span class="lang-caret" style="font-size:10px">▼</span>
        </button>
        <div class="lang-menu" style="display:none;position:absolute;top:calc(100% + 6px);{{ app()->getLocale()==='ar'?'right':'left' }}:0;background:var(--panel);border:1px solid var(--line-strong);border-radius:10px;padding:4px;min-width:140px;box-shadow:var(--shadow-soft);z-index:99">
          <a href="{{ route('locale.switch','ar') }}" style="display:block;padding:.5rem .8rem;border-radius:7px;text-decoration:none;color:{{ app()->getLocale()==='ar'?'var(--y)':'var(--text-2)' }};font-size:13.5px;{{ app()->getLocale()==='ar'?'background:rgba(255,199,38,0.1);':'' }}">العربية</a>
          <a href="{{ route('locale.switch','fr') }}" style="display:block;padding:.5rem .8rem;border-radius:7px;text-decoration:none;color:{{ app()->getLocale()==='fr'?'var(--y)':'var(--text-2)' }};font-size:13.5px;{{ app()->getLocale()==='fr'?'background:rgba(255,199,38,0.1);':'' }}">Français</a>
          <a href="{{ route('locale.switch','en') }}" style="display:block;padding:.5rem .8rem;border-radius:7px;text-decoration:none;color:{{ app()->getLocale()==='en'?'var(--y)':'var(--text-2)' }};font-size:13.5px;{{ app()->getLocale()==='en'?'background:rgba(255,199,38,0.1);':'' }}">English</a>
        </div>
      </div>

      @auth
        <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-icon" aria-label="{{ __('لوحة التحكم') }}"><span class="material-symbols-outlined" style="font-size:18px">lock</span></a>
      @else
        <a href="{{ route('login') }}" class="btn btn-ghost btn-login">{{ __('تسجيل') }}</a>
      @endauth

      @if($active === 'landing')
        <button onclick="document.getElementById('orderModal').style.display='grid'" class="btn btn-primary btn-order"><span class="material-symbols-outlined" style="font-size:18px">bolt</span> {{ __('اطلب الآن') }}</button>
      @endif

      <button class="burger" id="burger" onclick="toggleMenu()" aria-label="{{ __('فتح القائمة') }}">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

@once
@push('scripts')
<script>
  function toggleMenu() {
    const navLinks = document.getElementById('navLinks');
    const burger = document.getElementById('burger');
    if (!navLinks || !burger) return;
    navLinks.classList.toggle('open');
    burger.classList.toggle('active');
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', () => {
        document.getElementById('navLinks')?.classList.remove('open');
        document.getElementById('burger')?.classList.remove('active');
      });
    });
  });
</script>
@endpush
@endonce
