@extends('admin.layouts.app')
@section('page_title', __('لوحة التحكم'))

@section('content')
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('إجمالي الطلبات') }}</div>
      <div class="stat-icon"><x-icon name="orders" size="20" /></div>
    </div>
    <div class="stat-value">{{ $stats['total_orders'] }}</div>
    <div class="stat-sub">{{ __('اليوم') }}: {{ $stats['today_orders'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('بانتظار التأكيد') }}</div>
      <div class="stat-icon"><x-icon name="clock" size="20" /></div>
    </div>
    <div class="stat-value">{{ $stats['pending_orders'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('مؤكّدة') }}</div>
      <div class="stat-icon green"><x-icon name="check-circle" size="20" /></div>
    </div>
    <div class="stat-value green">{{ $stats['confirmed_orders'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('تم الشحن') }}</div>
      <div class="stat-icon blue"><x-icon name="truck" size="20" /></div>
    </div>
    <div class="stat-value blue">{{ $stats['shipped_orders'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('تم التوصيل') }}</div>
      <div class="stat-icon green"><x-icon name="shield" size="20" /></div>
    </div>
    <div class="stat-value green">{{ $stats['delivered_orders'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('الإيرادات') }}</div>
      <div class="stat-icon green"><x-icon name="revenue" size="20" /></div>
    </div>
    <div class="stat-value green">{{ number_format($stats['total_revenue']) }}</div>
    <div class="stat-sub">{{ __('من الطلبات المُسلّمة') }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('الزوار اليوم') }}</div>
      <div class="stat-icon blue"><x-icon name="user" size="20" /></div>
    </div>
    <div class="stat-value blue">{{ $stats['visitors_today'] }}</div>
    <div class="stat-sub"><a href="{{ route('admin.analytics.index') }}" style="color:var(--b);font-size:12px">{{ __('عرض التفاصيل') }} →</a></div>
  </div>
</div>

{{-- Chart Section --}}
<div class="table-wrap" style="margin-bottom:1.5rem">
  <div class="table-toolbar">
    <h3 style="font-size:15px;font-weight:600">{{ __('الطلبات اليومية') }}</h3>
    <form method="GET" style="display:flex;gap:.5rem;align-items:center">
      <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-input" style="padding:.4rem .6rem;font-size:13px;border-radius:8px;height:36px;width:auto;background:rgba(255,255,255,0.04);border:1px solid var(--line-strong);color:var(--text)" onchange="this.form.submit()">
      <span style="color:var(--text-3);font-size:12px">→</span>
      <input type="date" name="date_to" value="{{ $dateTo }}" class="form-input" style="padding:.4rem .6rem;font-size:13px;border-radius:8px;height:36px;width:auto;background:rgba(255,255,255,0.04);border:1px solid var(--line-strong);color:var(--text)" onchange="this.form.submit()">
    </form>
  </div>
  <div style="padding:1rem 1.25rem;position:relative;height:300px">
    <canvas id="ordersChart"></canvas>
  </div>
</div>

<div class="table-wrap">
  <div class="table-toolbar">
    <h3 style="font-size:15px;font-weight:600">{{ __('آخر الطلبات') }}</h3>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">
      {{ __('عرض الكل') }} <x-icon name="arrow" size="14" />
    </a>
  </div>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>{{ __('العميل') }}</th>
        <th>{{ __('الهاتف') }}</th>
        <th>{{ __('المدينة') }}</th>
        <th>{{ __('الإجمالي') }}</th>
        <th>{{ __('الحالة') }}</th>
        <th>{{ __('التاريخ') }}</th>
      </tr>
    </thead>
    <tbody>
    @forelse($recentOrders as $order)
      <tr>
        <td><a href="{{ route('admin.orders.show', $order) }}" style="color:var(--y);font-weight:600">{{ $order->order_number }}</a></td>
        <td>{{ $order->full_name }}</td>
        <td dir="ltr" style="text-align:start">{{ $order->phone }}</td>
        <td>{{ $order->city ?? '—' }}</td>
        <td style="font-weight:600">{{ $order->total_price }} {{ $order->currency }}</td>
        <td><span class="badge-status badge-{{ $order->status }}">{{ __($order->status) }}</span></td>
        <td style="color:var(--text-3);font-size:13px">{{ $order->created_at->diffForHumans() }}</td>
      </tr>
    @empty
      <tr><td colspan="7" class="table-empty">{{ __('لا توجد طلبات بعد') }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('ordersChart').getContext('2d');
const gradient = ctx.createLinearGradient(0, 0, 0, 280);
gradient.addColorStop(0, 'rgba(255,199,38,0.35)');
gradient.addColorStop(1, 'rgba(255,199,38,0.02)');

new Chart(ctx, {
  type: 'line',
  data: {
    labels: {!! json_encode($labels) !!},
    datasets: [{
      label: '{{ __("الطلبات") }}',
      data: {!! json_encode($values) !!},
      borderColor: '#FFC726',
      backgroundColor: gradient,
      borderWidth: 2.5,
      fill: true,
      tension: 0.4,
      pointBackgroundColor: '#FFC726',
      pointBorderColor: '#0a1228',
      pointBorderWidth: 2,
      pointRadius: 3,
      pointHoverRadius: 6,
      pointHoverBackgroundColor: '#fff',
      pointHoverBorderColor: '#FFC726',
      pointHoverBorderWidth: 3,
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    interaction: {
      intersect: false,
      mode: 'index',
    },
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: '#0a1228',
        titleColor: '#FFC726',
        bodyColor: '#f3f5ff',
        borderColor: 'rgba(255,199,38,0.3)',
        borderWidth: 1,
        cornerRadius: 10,
        padding: 12,
        displayColors: false,
        callbacks: {
          title: function(ctx) { return ctx[0].label; },
          label: function(ctx) { return ctx.parsed.y + ' {{ __("طلب") }}'; }
        }
      }
    },
    scales: {
      x: {
        grid: { color: 'rgba(255,255,255,0.04)', drawBorder: false },
        ticks: { color: '#8a93b5', font: { size: 11 }, maxTicksLimit: 15 },
      },
      y: {
        beginAtZero: true,
        grid: { color: 'rgba(255,255,255,0.06)', drawBorder: false },
        ticks: { color: '#8a93b5', font: { size: 11 }, stepSize: 1, precision: 0 },
      }
    }
  }
});
</script>
@endpush
@endsection
