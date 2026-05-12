@extends('admin.layouts.app')
@section('page_title', __('الإحصائيات'))

@section('content')
{{-- Date Range Filter --}}
<div class="table-wrap" style="margin-bottom:1.5rem">
  <div class="table-toolbar">
    <h3 style="font-size:15px;font-weight:600">{{ __('نطاق التاريخ') }}</h3>
    <form method="GET" style="display:flex;gap:.5rem;align-items:center">
      <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-input" style="padding:.4rem .6rem;font-size:13px;border-radius:8px;height:36px;width:auto;background:rgba(255,255,255,0.04);border:1px solid var(--line-strong);color:var(--text)" onchange="this.form.submit()">
      <span style="color:var(--text-3);font-size:12px">→</span>
      <input type="date" name="date_to" value="{{ $dateTo }}" class="form-input" style="padding:.4rem .6rem;font-size:13px;border-radius:8px;height:36px;width:auto;background:rgba(255,255,255,0.04);border:1px solid var(--line-strong);color:var(--text)" onchange="this.form.submit()">
    </form>
  </div>
</div>

{{-- Section 1: Top Stats Cards --}}
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('الزوار اليوم') }}</div>
      <div class="stat-icon"><x-icon name="user" size="20" /></div>
    </div>
    <div class="stat-value">{{ $stats['visitors_today'] }}</div>
    <div class="stat-sub">{{ __('فريدون') }}: {{ $stats['unique_today'] }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('إجمالي الزوار') }}</div>
      <div class="stat-icon blue"><x-icon name="user" size="20" /></div>
    </div>
    <div class="stat-value blue">{{ number_format($stats['total_visitors']) }}</div>
    <div class="stat-sub">{{ __('فريدون') }}: {{ number_format($stats['unique_visitors']) }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('الزوار العائدون') }}</div>
      <div class="stat-icon green"><x-icon name="check-circle" size="20" /></div>
    </div>
    <div class="stat-value green">{{ number_format($stats['returning_visitors']) }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('الجلسات') }}</div>
      <div class="stat-icon"><x-icon name="eye" size="20" /></div>
    </div>
    <div class="stat-value">{{ number_format($stats['sessions']) }}</div>
    <div class="stat-sub">{{ __('مشاهدات') }}: {{ number_format($stats['page_views']) }}</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('معدل الارتداد') }}</div>
      <div class="stat-icon" style="color:var(--bad)"><x-icon name="x-circle" size="20" /></div>
    </div>
    <div class="stat-value" style="color:var(--bad)">{{ $stats['bounce_rate'] }}%</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-header">
      <div class="stat-label">{{ __('صفحات/جلسة') }}</div>
      <div class="stat-icon green"><x-icon name="products" size="20" /></div>
    </div>
    <div class="stat-value green">{{ $stats['avg_pages'] }}</div>
  </div>
</div>

{{-- Section 2: Visitors Over Time Chart --}}
<div class="table-wrap" style="margin-bottom:1.5rem">
  <div class="table-toolbar">
    <h3 style="font-size:15px;font-weight:600">{{ __('الزوار يومياً') }}</h3>
  </div>
  <div style="padding:1rem 1.25rem;position:relative;height:300px">
    <canvas id="visitorsChart"></canvas>
  </div>
</div>

{{-- Section 3 & 4: Sources + Geographic (side by side) --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem">

  {{-- Visitor Sources --}}
  <div class="table-wrap">
    <div class="table-toolbar">
      <h3 style="font-size:15px;font-weight:600">{{ __('مصادر الزوار') }}</h3>
    </div>
    <div style="padding:1rem 1.25rem">
      <div style="display:flex;gap:2rem;align-items:center">
        <div style="width:180px;height:180px;flex-shrink:0">
          <canvas id="sourcesChart"></canvas>
        </div>
        <div style="flex:1">
          @php
            $sourceLabels = [
              'google' => ['Google', '#4285F4'],
              'facebook' => ['Facebook', '#1877F2'],
              'instagram' => ['Instagram', '#E4405F'],
              'tiktok' => ['TikTok', '#000000'],
              'direct' => [__('مباشر'), '#FFC726'],
              'referral' => [__('إحالة'), '#34D399'],
              'email' => [__('بريد'), '#F59E0B'],
            ];
          @endphp
          @foreach($sources as $s)
          <div style="display:flex;align-items:center;gap:.6rem;padding:.35rem 0;font-size:13px">
            <div style="width:10px;height:10px;border-radius:50%;background:{{ $sourceLabels[$s->referrer_source][1] ?? '#8a93b5' }};flex-shrink:0"></div>
            <span style="flex:1">{{ $sourceLabels[$s->referrer_source][0] ?? $s->referrer_source }}</span>
            <span style="font-weight:600;font-family:'Readex Pro',sans-serif">{{ $s->count }}</span>
            <span style="color:var(--text-3);font-size:12px;min-width:40px;text-align:end">{{ $s->percentage }}%</span>
          </div>
          @endforeach
          @if($sources->isEmpty())
          <div style="color:var(--text-3);text-align:center;padding:2rem">{{ __('لا توجد بيانات') }}</div>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- Countries --}}
  <div class="table-wrap">
    <div class="table-toolbar">
      <h3 style="font-size:15px;font-weight:600">{{ __('الدول') }}</h3>
    </div>
    <div style="padding:.5rem 0">
      @forelse($countries as $c)
      @php $maxCount = $countries->max('count') ?: 1; @endphp
      <div style="display:flex;align-items:center;gap:.6rem;padding:.45rem 1.25rem;font-size:13px">
        <span style="flex:1;font-weight:500">{{ $c->country }}</span>
        <div style="width:120px;height:6px;background:rgba(255,255,255,0.06);border-radius:3px;overflow:hidden">
          <div style="height:100%;background:var(--b);border-radius:3px;width:{{ ($c->count / $maxCount) * 100 }}%"></div>
        </div>
        <span style="font-weight:600;font-family:'Readex Pro',sans-serif;min-width:32px;text-align:end">{{ $c->count }}</span>
      </div>
      @empty
      <div style="color:var(--text-3);text-align:center;padding:2rem">{{ __('لا توجد بيانات') }}</div>
      @endforelse
    </div>
  </div>
</div>

{{-- Section 4b: Cities + Languages --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem">
  {{-- Cities --}}
  <div class="table-wrap">
    <div class="table-toolbar">
      <h3 style="font-size:15px;font-weight:600">{{ __('المدن') }}</h3>
    </div>
    <div style="padding:.5rem 0">
      @forelse($cities as $c)
      @php $maxCity = $cities->max('count') ?: 1; @endphp
      <div style="display:flex;align-items:center;gap:.6rem;padding:.45rem 1.25rem;font-size:13px">
        <span style="flex:1;font-weight:500">{{ $c->city }}</span>
        <span style="color:var(--text-3);font-size:11px">{{ $c->country }}</span>
        <span style="font-weight:600;font-family:'Readex Pro',sans-serif;min-width:32px;text-align:end">{{ $c->count }}</span>
      </div>
      @empty
      <div style="color:var(--text-3);text-align:center;padding:2rem">{{ __('لا توجد بيانات') }}</div>
      @endforelse
    </div>
  </div>

  {{-- Languages --}}
  <div class="table-wrap">
    <div class="table-toolbar">
      <h3 style="font-size:15px;font-weight:600">{{ __('اللغات') }}</h3>
    </div>
    <div style="padding:1rem 1.25rem">
      <div style="width:180px;height:180px;margin:0 auto 1rem">
        <canvas id="languagesChart"></canvas>
      </div>
      @foreach($languages as $l)
      <div style="display:flex;align-items:center;gap:.6rem;padding:.35rem 0;font-size:13px">
        <span style="flex:1">{{ strtoupper($l->language) }}</span>
        <span style="font-weight:600;font-family:'Readex Pro',sans-serif">{{ $l->count }}</span>
      </div>
      @endforeach
      @if($languages->isEmpty())
      <div style="color:var(--text-3);text-align:center;padding:1rem">{{ __('لا توجد بيانات') }}</div>
      @endif
    </div>
  </div>
</div>

{{-- Section 5: Device Analytics --}}
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.5rem;margin-bottom:1.5rem">

  {{-- Device Types --}}
  <div class="table-wrap">
    <div class="table-toolbar">
      <h3 style="font-size:15px;font-weight:600">{{ __('نوع الجهاز') }}</h3>
    </div>
    <div style="padding:1rem 1.25rem;text-align:center">
      <div style="width:160px;height:160px;margin:0 auto 1rem">
        <canvas id="devicesChart"></canvas>
      </div>
      @php
        $deviceIcons = ['desktop' => '🖥️', 'mobile' => '📱', 'tablet' => '📟'];
        $deviceNames = ['desktop' => __('حاسوب'), 'mobile' => __('هاتف'), 'tablet' => __('لوحي')];
      @endphp
      @foreach($devices as $d)
      <div style="display:flex;align-items:center;gap:.5rem;padding:.3rem 0;font-size:13px;justify-content:center">
        <span>{{ $deviceIcons[$d->device_type] ?? '' }}</span>
        <span>{{ $deviceNames[$d->device_type] ?? $d->device_type }}</span>
        <span style="font-weight:600;font-family:'Readex Pro',sans-serif">{{ $d->count }}</span>
      </div>
      @endforeach
    </div>
  </div>

  {{-- Browsers --}}
  <div class="table-wrap">
    <div class="table-toolbar">
      <h3 style="font-size:15px;font-weight:600">{{ __('المتصفحات') }}</h3>
    </div>
    <div style="padding:.5rem 0">
      @forelse($browsers as $b)
      @php $maxBrowser = $browsers->max('count') ?: 1; @endphp
      <div style="display:flex;align-items:center;gap:.6rem;padding:.4rem 1.25rem;font-size:13px">
        <span style="flex:1;font-weight:500">{{ $b->browser }}</span>
        <div style="width:80px;height:6px;background:rgba(255,255,255,0.06);border-radius:3px;overflow:hidden">
          <div style="height:100%;background:var(--c);border-radius:3px;width:{{ ($b->count / $maxBrowser) * 100 }}%"></div>
        </div>
        <span style="font-weight:600;font-family:'Readex Pro',sans-serif;min-width:28px;text-align:end">{{ $b->count }}</span>
      </div>
      @empty
      <div style="color:var(--text-3);text-align:center;padding:2rem">{{ __('لا توجد بيانات') }}</div>
      @endforelse
    </div>
  </div>

  {{-- Operating Systems --}}
  <div class="table-wrap">
    <div class="table-toolbar">
      <h3 style="font-size:15px;font-weight:600">{{ __('أنظمة التشغيل') }}</h3>
    </div>
    <div style="padding:.5rem 0">
      @forelse($operatingSystems as $os)
      @php $maxOs = $operatingSystems->max('count') ?: 1; @endphp
      <div style="display:flex;align-items:center;gap:.6rem;padding:.4rem 1.25rem;font-size:13px">
        <span style="flex:1;font-weight:500">{{ $os->os }}</span>
        <div style="width:80px;height:6px;background:rgba(255,255,255,0.06);border-radius:3px;overflow:hidden">
          <div style="height:100%;background:var(--y);border-radius:3px;width:{{ ($os->count / $maxOs) * 100 }}%"></div>
        </div>
        <span style="font-weight:600;font-family:'Readex Pro',sans-serif;min-width:28px;text-align:end">{{ $os->count }}</span>
      </div>
      @empty
      <div style="color:var(--text-3);text-align:center;padding:2rem">{{ __('لا توجد بيانات') }}</div>
      @endforelse
    </div>
  </div>
</div>

{{-- Top Pages --}}
<div class="table-wrap">
  <div class="table-toolbar">
    <h3 style="font-size:15px;font-weight:600">{{ __('أكثر الصفحات زيارة') }}</h3>
  </div>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>{{ __('الصفحة') }}</th>
        <th>{{ __('المشاهدات') }}</th>
      </tr>
    </thead>
    <tbody>
    @forelse($topPages as $i => $page)
      <tr>
        <td style="color:var(--text-3)">{{ $i + 1 }}</td>
        <td style="font-size:13px;direction:ltr;text-align:start">{{ Str::limit($page->url, 80) }}</td>
        <td style="font-weight:600;font-family:'Readex Pro',sans-serif;color:var(--y)">{{ number_format($page->views) }}</td>
      </tr>
    @empty
      <tr><td colspan="3" class="table-empty">{{ __('لا توجد بيانات') }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
// ── Visitors Over Time Line Chart ──
const vCtx = document.getElementById('visitorsChart').getContext('2d');
const vGradient = vCtx.createLinearGradient(0, 0, 0, 280);
vGradient.addColorStop(0, 'rgba(255,199,38,0.30)');
vGradient.addColorStop(1, 'rgba(255,199,38,0.02)');
const uGradient = vCtx.createLinearGradient(0, 0, 0, 280);
uGradient.addColorStop(0, 'rgba(99,179,237,0.25)');
uGradient.addColorStop(1, 'rgba(99,179,237,0.02)');

new Chart(vCtx, {
  type: 'line',
  data: {
    labels: {!! json_encode($chartLabels) !!},
    datasets: [{
      label: '{{ __("إجمالي الزوار") }}',
      data: {!! json_encode($chartTotal) !!},
      borderColor: '#FFC726',
      backgroundColor: vGradient,
      borderWidth: 2.5,
      fill: true,
      tension: 0.4,
      pointBackgroundColor: '#FFC726',
      pointBorderColor: '#0a1228',
      pointBorderWidth: 2,
      pointRadius: 3,
      pointHoverRadius: 6,
    }, {
      label: '{{ __("الزوار الفريدون") }}',
      data: {!! json_encode($chartUnique) !!},
      borderColor: '#63b3ed',
      backgroundColor: uGradient,
      borderWidth: 2,
      fill: true,
      tension: 0.4,
      pointBackgroundColor: '#63b3ed',
      pointBorderColor: '#0a1228',
      pointBorderWidth: 2,
      pointRadius: 2,
      pointHoverRadius: 5,
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    interaction: { intersect: false, mode: 'index' },
    plugins: {
      legend: { display: true, position: 'top', labels: { color: '#8a93b5', font: { size: 12 }, usePointStyle: true, pointStyle: 'circle' } },
      tooltip: {
        backgroundColor: '#0a1228', titleColor: '#FFC726', bodyColor: '#f3f5ff',
        borderColor: 'rgba(255,199,38,0.3)', borderWidth: 1, cornerRadius: 10, padding: 12, displayColors: true
      }
    },
    scales: {
      x: { grid: { color: 'rgba(255,255,255,0.04)', drawBorder: false }, ticks: { color: '#8a93b5', font: { size: 11 }, maxTicksLimit: 15 } },
      y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.06)', drawBorder: false }, ticks: { color: '#8a93b5', font: { size: 11 }, stepSize: 1, precision: 0 } }
    }
  }
});

// ── Sources Doughnut Chart ──
@if($sources->isNotEmpty())
const sourceColors = {
  google: '#4285F4', facebook: '#1877F2', instagram: '#E4405F',
  tiktok: '#69C9D0', direct: '#FFC726', referral: '#34D399', email: '#F59E0B'
};
new Chart(document.getElementById('sourcesChart'), {
  type: 'doughnut',
  data: {
    labels: {!! json_encode($sources->pluck('referrer_source')->toArray()) !!},
    datasets: [{
      data: {!! json_encode($sources->pluck('count')->toArray()) !!},
      backgroundColor: {!! json_encode($sources->pluck('referrer_source')->map(fn($s) => $sourceColors[$s] ?? '#8a93b5')->toArray()) !!},
      borderWidth: 0, hoverBorderWidth: 2, hoverBorderColor: '#fff'
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: true, cutout: '60%',
    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#0a1228', titleColor: '#FFC726', bodyColor: '#f3f5ff', borderColor: 'rgba(255,199,38,0.3)', borderWidth: 1, cornerRadius: 10, padding: 10 } }
  }
});
@endif

// ── Languages Pie Chart ──
@if($languages->isNotEmpty())
const langColors = ['#FFC726', '#63b3ed', '#34D399', '#E4405F', '#F59E0B', '#8B5CF6', '#EC4899'];
new Chart(document.getElementById('languagesChart'), {
  type: 'pie',
  data: {
    labels: {!! json_encode($languages->pluck('language')->map(fn($l) => strtoupper($l))->toArray()) !!},
    datasets: [{
      data: {!! json_encode($languages->pluck('count')->toArray()) !!},
      backgroundColor: langColors.slice(0, {{ $languages->count() }}),
      borderWidth: 0
    }]
  },
  options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { display: false } } }
});
@endif

// ── Devices Doughnut Chart ──
@if($devices->isNotEmpty())
const devColors = { desktop: '#63b3ed', mobile: '#FFC726', tablet: '#34D399' };
new Chart(document.getElementById('devicesChart'), {
  type: 'doughnut',
  data: {
    labels: {!! json_encode($devices->pluck('device_type')->toArray()) !!},
    datasets: [{
      data: {!! json_encode($devices->pluck('count')->toArray()) !!},
      backgroundColor: {!! json_encode($devices->pluck('device_type')->map(fn($d) => $devColors[$d] ?? '#8a93b5')->toArray()) !!},
      borderWidth: 0
    }]
  },
  options: { responsive: true, maintainAspectRatio: true, cutout: '55%', plugins: { legend: { display: false } } }
});
@endif
</script>
@endpush
@endsection
