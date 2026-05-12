@extends('layouts.base')
@section('title')@yield('page_title', 'Admin') — {{ config('app.name') }}@endsection
@push('styles')<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">@endpush

@section('body')
<div class="dash">

  {{-- Mobile Overlay --}}
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

  {{-- Sidebar --}}
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <img src="{{ asset('assets/logo.png') }}" alt="{{ config('app.name') }}">
      <div class="sidebar-brand-text">
        <div class="sidebar-brand-name">{{ config('app.name') }}</div>
        <div class="sidebar-brand-sub">{{ __('لوحة الإدارة') }}</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="sidebar-section">
        <div class="sidebar-label">{{ __('الرئيسية') }}</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <x-icon name="dashboard" /> {{ __('لوحة التحكم') }}
        </a>
      </div>

      <div class="sidebar-section">
        <div class="sidebar-label">{{ __('إدارة') }}</div>
        <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
          <x-icon name="orders" /> {{ __('الطلبات') }}
          @php $pendingCount = \App\Models\Order::where('status','pending')->count(); @endphp
          @if($pendingCount > 0)<span class="badge">{{ $pendingCount }}</span>@endif
        </a>
        <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
          <x-icon name="products" /> {{ __('المنتجات') }}
        </a>
        <a href="{{ route('admin.invoices.index') }}" class="sidebar-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
          <x-icon name="invoices" /> {{ __('الفواتير') }}
        </a>
      </div>

      <div class="sidebar-section">
        <div class="sidebar-label">{{ __('الفريق') }}</div>
        <a href="{{ route('admin.operators.index') }}" class="sidebar-link {{ request()->routeIs('admin.operators.*') ? 'active' : '' }}">
          <x-icon name="operators" /> {{ __('المشغّلون') }}
        </a>
        <a href="{{ route('admin.chat.index') }}" class="sidebar-link {{ request()->routeIs('admin.chat.*') ? 'active' : '' }}">
          <x-icon name="chat" /> {{ __('المحادثات') }}
        </a>
      </div>

      <div class="sidebar-section">
        <div class="sidebar-label">{{ __('تقارير') }}</div>
        <a href="{{ route('admin.analytics.index') }}" class="sidebar-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
          <x-icon name="dashboard" /> {{ __('الإحصائيات') }}
        </a>
        <a href="{{ route('admin.seo.index') }}" class="sidebar-link {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}">
          <x-icon name="search" /> {{ __('إعدادات SEO') }}
        </a>
      </div>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="sidebar-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
        <div class="sidebar-user-info">
          <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
          <div class="sidebar-user-role">{{ __('مدير') }}</div>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-ghost btn-sm" style="width:100%;justify-content:center;gap:.5rem">
          <x-icon name="logout" size="15" /> {{ __('تسجيل الخروج') }}
        </button>
      </form>
    </div>
  </aside>

  {{-- Main --}}
  <div class="main">
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:.75rem">
        <button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="{{ __('فتح القائمة') }}">
          <x-icon name="menu" size="18" />
        </button>
        <h1 class="topbar-title">@yield('page_title', __('لوحة التحكم'))</h1>
      </div>
      <div class="topbar-actions" style="display:flex;align-items:center;gap:.75rem">
        @yield('actions')
        
        <div class="dropdown-wrap" style="position:relative" onmouseleave="this.querySelector('.dropdown-menu').style.display='none'">
          <button onclick="this.nextElementSibling.style.display='flex'" style="width:36px;height:36px;border-radius:50%;border:1px solid var(--line-strong);background:rgba(255,255,255,0.04);color:var(--text);display:grid;place-items:center;cursor:pointer;transition:all .2s" onmouseover="this.style.background='rgba(255,255,255,0.08)'" onmouseout="this.style.background='rgba(255,255,255,0.04)'">
            <x-icon name="language" size="18" />
          </button>
          <div class="dropdown-menu" style="display:none;position:absolute;top:100%;{{ app()->getLocale() == 'ar' ? 'left:0' : 'right:0' }};background:var(--bg-1);border:1px solid var(--line);border-radius:8px;padding:.5rem;flex-direction:column;gap:.2rem;margin-top:.5rem;z-index:100;min-width:120px;box-shadow:var(--shadow-soft)">
            @foreach(['ar'=>'العربية', 'fr'=>'Français', 'en'=>'English'] as $code => $name)
              <a href="{{ route('locale.switch', $code) }}" style="padding:.4rem .8rem;color:{{ app()->getLocale() == $code ? 'var(--y)' : 'var(--text)' }};font-size:13px;border-radius:6px;text-decoration:none;display:block" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">
                {{ $name }}
              </a>
            @endforeach
          </div>
        </div>
      </div>
    </header>

    <div class="content">
      @if(session('success'))
        <div class="alert alert-success">
          <x-icon name="check-circle" size="16" /> {{ session('success') }}
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-error">
          <x-icon name="x-circle" size="16" /> {{ session('error') }}
        </div>
      @endif
      @yield('content')
    </div>
  </div>
</div>

@push('scripts')
<script>
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
}
</script>
@endpush
@endsection
