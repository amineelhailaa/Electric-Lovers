@extends('admin.layouts.app')
@section('page_title', __('إعدادات SEO'))

@section('content')
<form method="POST" action="{{ route('admin.seo.update') }}">
  @csrf @method('PUT')

  <div class="form-card" style="margin-bottom:1.5rem">
    <h3 style="display:flex;align-items:center;gap:.5rem;margin-bottom:1rem">
      <x-icon name="search" size="16" style="color:var(--y)" /> {{ __('إعدادات محركات البحث') }}
    </h3>

    <div class="form-group">
      <label class="form-label">{{ __('عنوان الموقع') }}</label>
      <input type="text" name="site_title" value="{{ $settings['site_title'] ?? '' }}" class="form-input" placeholder="{{ config('app.name') }}">
    </div>

    <div class="form-group">
      <label class="form-label">{{ __('الوصف التعريفي (Meta Description)') }}</label>
      <textarea name="meta_description" class="form-textarea" rows="3" placeholder="{{ __('وصف قصير للموقع يظهر في نتائج البحث...') }}">{{ $settings['meta_description'] ?? '' }}</textarea>
      <small style="color:var(--text-3);font-size:12px">{{ __('يُفضل أن يكون بين 150-160 حرفاً') }}</small>
    </div>

    <div class="form-group">
      <label class="form-label">{{ __('الكلمات المفتاحية (Meta Keywords)') }}</label>
      <input type="text" name="meta_keywords" value="{{ $settings['meta_keywords'] ?? '' }}" class="form-input" placeholder="{{ __('كتاب, كهرباء, صيانة صناعية...') }}">
      <small style="color:var(--text-3);font-size:12px">{{ __('افصل بين الكلمات بفاصلة') }}</small>
    </div>

    <div class="form-group">
      <label class="form-label">{{ __('صورة المشاركة (OG Image URL)') }}</label>
      <input type="url" name="og_image" value="{{ $settings['og_image'] ?? '' }}" class="form-input" placeholder="https://example.com/image.jpg" dir="ltr">
      <small style="color:var(--text-3);font-size:12px">{{ __('الصورة التي تظهر عند مشاركة الرابط في وسائل التواصل') }}</small>
    </div>
  </div>

  <div class="form-card" style="margin-bottom:1.5rem">
    <h3 style="display:flex;align-items:center;gap:.5rem;margin-bottom:1rem">
      <x-icon name="dashboard" size="16" style="color:var(--y)" /> {{ __('أكواد التتبع') }}
    </h3>

    <div class="form-group">
      <label class="form-label">Google Analytics ID</label>
      <input type="text" name="google_analytics_id" value="{{ $settings['google_analytics_id'] ?? '' }}" class="form-input" placeholder="G-XXXXXXXXXX" dir="ltr">
    </div>

    <div class="form-group">
      <label class="form-label">Facebook Pixel ID</label>
      <input type="text" name="facebook_pixel_id" value="{{ $settings['facebook_pixel_id'] ?? '' }}" class="form-input" placeholder="123456789" dir="ltr">
    </div>

    <div class="form-group">
      <label class="form-label">TikTok Pixel ID</label>
      <input type="text" name="tiktok_pixel_id" value="{{ $settings['tiktok_pixel_id'] ?? '' }}" class="form-input" placeholder="XXXXXXXXX" dir="ltr">
    </div>
  </div>

  <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
    <x-icon name="check" size="14" /> {{ __('حفظ الإعدادات') }}
  </button>
</form>
@endsection
