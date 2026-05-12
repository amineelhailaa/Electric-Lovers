@extends('layouts.base')
@section('title', $product ? $product->translated_name : config('app.name'))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/landing.css') }}">
@endpush

@section('body')
<div class="bg-fx"><div class="bg-grid"></div><div class="bg-circuit"></div><div class="bg-noise"></div></div>

{{-- NAV --}}
<nav class="nav">
  <div class="container nav-inner">
    <a href="{{ route('landing') }}" class="brand" style="text-decoration:none;color:inherit">
      <div class="brand-logo"><img src="{{ asset('assets/logo.png') }}" alt="عشاق الكهرباء"></div>
      <div><div class="brand-name">{{ __('عشاق الكهرباء') }}</div><div class="brand-sub">{{ __('ELECTRIC LOVERS') }}</div></div>
    </a>
    <div class="nav-links" id="navLinks">
      <a href="{{ route('landing') }}" style="color:var(--y)">{{ __('الرئيسية') }}</a>
      <a href="{{ route('menu') }}">{{ __('المتجر') }}</a>
      <a href="#about">{{ __('عن الكتاب') }}</a>
      <a href="#why">{{ __('لماذا الكتاب') }}</a>
      <a href="#preview">{{ __('معاينة') }}</a>
      <a href="#testimonials">{{ __('آراء القرّاء') }}</a>
      <a href="#faq">{{ __('الأسئلة') }}</a>
    </div>
    <div class="nav-actions">
      {{-- Language dropdown --}}
      <div class="lang-dropdown" style="position:relative">
        <button onclick="this.parentNode.classList.toggle('open')" class="btn-action">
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
      <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-icon"><span class="material-symbols-outlined" style="font-size:18px">lock</span></a>
      @else
      <a href="{{ route('login') }}" class="btn btn-ghost btn-login">{{ __('تسجيل') }}</a>
      @endauth
      <button onclick="document.getElementById('orderModal').style.display='grid'" class="btn btn-primary btn-order"><span class="material-symbols-outlined" style="font-size:18px">bolt</span> {{ __('اطلب الآن') }}</button>
      <button class="burger" id="burger" onclick="toggleMenu()">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

{{-- HERO --}}
<section class="hero">
  <div class="container">
    <div class="hero-grid">
      <div class="hero-copy reveal in">
        <span class="eyebrow">{{ __('الدفع عند الاستلام') }}</span>
        <h1>{{ __('أتقن كهرباء الصيانة الصناعية') }}<br><span class="word">{{ __('في كتاب واحد') }}</span></h1>
        <p class="hero-sub">{{ __('دليل عملي شامل لكل من يعمل في عالم الكهرباء الصناعية. شرح مبسّط، تطبيقات حقيقية من أرض المصنع، ومخططات احترافية تجعلك تفهم اللوحات والمحرّكات وتشخّص الأعطال بثقة.') }}</p>
        <div class="hero-cta">
          <button onclick="document.getElementById('orderModal').style.display='grid'" class="btn btn-primary btn-lg"><span class="material-symbols-outlined" style="font-size:18px">bolt</span> {{ __('اطلب نسختك الورقية ←') }}</button>
          <a href="#preview" class="btn btn-ghost btn-lg"><span class="material-symbols-outlined" style="font-size:18px">menu_book</span> {{ __('عاين الكتاب') }}</a>
        </div>
        <div class="hero-trust">
          <div class="avatars"><span>ح</span><span>خ</span><span>م</span><span>+</span></div>
          <div>
            <div class="stars">★★★★★</div>
            <div style="font-size:13px"><strong style="color:var(--text)">+2,400</strong> {{ __('قارئ — تقييم 4.9/5') }}</div>
          </div>
        </div>
      </div>
      <div class="book-stage">
        <div class="book">
          <div class="book-back"></div>
          <div class="book-spine"></div>
          <div class="book-top"></div>
          <div class="book-bottom"></div>
          <div class="book-pages"></div>
          <div class="book-face">
            <img src="{{ asset('assets/book-photo.png') }}" alt="{{ __('غلاف الكتاب') }}">
            <div class="book-sheen"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ABOUT --}}
<section id="about" class="reveal">
  <div class="container">
    <div style="text-align:center;max-width:780px;margin:0 auto">
      <span class="section-eyebrow">{{ __('عن الكتاب') }}</span>
      <h2 class="section-title">{{ __('كل ما تحتاجه عن') }} <span class="accent">{{ __('كهرباء الصيانة') }}</span> {{ __('في كتاب واحد') }}</h2>
      <p class="lead" style="margin:1.25rem auto 0">{{ __('248 صفحة من الشرح المبسّط، الرسوم التوضيحية، والتطبيقات الحقيقية من أرض المصنع.') }}</p>
    </div>
    <div class="about-grid">
      @foreach([
        ['settings', __('أساسيات الصيانة الصناعية'), __('تعرّف على المكوّنات الكهربائية في المصانع: الكونتاكتورات، القواطع، المرحّلات الحرارية.')],
        ['electrical_services', __('المحركات الكهربائية'), __('اتقن توصيل وتشغيل وصيانة المحركات أحادية وثلاثية الطور.')],
        ['computer', __('لوحات التحكم و PLC'), __('اقرأ المخططات الكهربائية بثقة وتعلّم برمجة المتحكمات المنطقية.')],
        ['troubleshoot', __('تشخيص الأعطال'), __('خطوات منهجية لاكتشاف الأعطال بسرعة مع حلول جاهزة لأشهر المشاكل.')],
        ['security', __('السلامة الكهربائية'), __('قواعد العمل الآمن أمام اللوحات الحيّة والتأريض السليم.')],
        ['build', __('صيانة وقائية'), __('جداول صيانة جاهزة وقوائم فحص دورية تطيل عمر معدّاتك.')],
      ] as $card)
      <div class="card">
        <div class="card-icon"><span class="material-symbols-outlined">{{ $card[0] }}</span></div>
        <h3>{{ $card[1] }}</h3>
        <p>{{ $card[2] }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- WHY --}}
<section id="why" class="why reveal">
  <div class="container">
    <div class="why-grid">
      <div>
        <span class="section-eyebrow">{{ __('لماذا هذا الكتاب') }}</span>
        <h2 class="section-title">{{ __('ليس مجرد كتاب —') }}<br><span class="accent">{{ __('دليلك المهني الكامل') }}</span></h2>
        <div class="why-list">
          @foreach([
            [__('شرح مبسّط بلا تعقيد'), __('كل فصل يبدأ بالأساسيات ويرتقي بك تدريجياً.')],
            [__('تطبيق عملي حقيقي'), __('كل مفهوم مرفق بمثال من واقع المصانع.')],
            [__('دليل المبتدئين الكامل'), __('مصمَّم خصيصاً لمن يبدأ من الصفر.')],
            [__('مرجع للمحترفين'), __('حتى الفنيون ذوو الخبرة يستخدمونه كمرجع سريع.')],
          ] as $i => $item)
          <div class="why-item">
            <div class="num">{{ $i+1 }}</div>
            <div><h4>{{ $item[0] }}</h4><p>{{ $item[1] }}</p></div>
          </div>
          @endforeach
        </div>
      </div>
      <div class="stats-card">
        <div class="stats-grid">
          <div class="stat"><div class="num">248</div><div class="label">{{ __('صفحة شاملة') }}</div></div>
          <div class="stat"><div class="num">12</div><div class="label">{{ __('فصل تطبيقي') }}</div></div>
          <div class="stat"><div class="num">+150</div><div class="label">{{ __('رسم ومخطط') }}</div></div>
          <div class="stat"><div class="num">+80</div><div class="label">{{ __('مثال محلول') }}</div></div>
          <div class="stat"><div class="num">+40</div><div class="label">{{ __('قائمة فحص') }}</div></div>
          <div class="stat"><div class="num">2,400</div><div class="label">{{ __('قارئ سعيد') }}</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- PREVIEW --}}
<section id="preview" class="reveal">
  <div class="container">
    <div style="text-align:center;max-width:780px;margin:0 auto">
      <span class="section-eyebrow">{{ __('معاينة') }}</span>
      <h2 class="section-title">{{ __('ألق نظرة من') }} <span class="accent">{{ __('الداخل') }}</span></h2>
      <p class="lead" style="margin:1.25rem auto 0">{{ __('تصفح بعض صفحات الكتاب لتكتشف بنفسك جودة الشرح والمخططات الاحترافية.') }}</p>
    </div>
    <div class="preview-wrap">
      <div class="preview-track">
        @for($j=0; $j<2; $j++)
          @for($i=0; $i<=4; $i++)
          <div class="preview-page" style="padding:1rem;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.1)">
            <img src="{{ asset('assets/image copy '.$i.'.png') }}" alt="{{ __('صفحة :number', ['number' => $i]) }}" style="width:100%;height:100%;object-fit:contain;border-radius:4px" loading="lazy">
          </div>
          @endfor
        @endfor
      </div>
    </div>
  </div>
</section>

{{-- WHAT YOU WILL LEARN --}}
<section id="learn" class="reveal" style="background:var(--bg-1);border-top:1px solid var(--line);border-bottom:1px solid var(--line)">
  <div class="container">
    <div style="text-align:center;max-width:780px;margin:0 auto 3rem">
      <span class="section-eyebrow">{{ __('الفهرس') }}</span>
      <h2 class="section-title">{{ __('ماذا ستتعلم في هذا') }} <span class="accent">{{ __('الكتاب؟') }}</span></h2>
    </div>
    
    <div style="max-width:800px;margin:0 auto">
      <div class="why-list">
        <div class="why-item">
          <div class="num" style="background:linear-gradient(135deg, #3ad29f, #28a745);box-shadow:0 4px 12px rgba(58,210,159,0.3);color:#fff"><span class="material-symbols-outlined" style="font-size:18px">cable</span></div>
          <div>
            <h4 style="font-size:17px;font-weight:600;margin-bottom:.3rem;color:var(--text)">{{ __('معرفة المعدات الكهربائية ومبدأ عملها') }}</h4>
            <p style="color:var(--text-3);font-size:14.5px">{{ __('تعرف على المكونات الأساسية وتفاصيلها.') }}</p>
          </div>
        </div>
        
        <div class="why-item">
          <div class="num" style="background:linear-gradient(135deg, #4d8df7, #5fd4ff);box-shadow:0 4px 12px rgba(77,141,247,0.3);color:#fff"><span class="material-symbols-outlined" style="font-size:18px">architecture</span></div>
          <div>
            <h4 style="font-size:17px;font-weight:600;margin-bottom:.3rem;color:var(--text)">{{ __('فهم وقراءة المخططات الكهربائية') }}</h4>
            <p style="color:var(--text-3);font-size:14.5px">{{ __('اقرأ المخططات الاحترافية كأنك تقرأ كتاباً.') }}</p>
          </div>
        </div>
        
        <div class="why-item">
          <div class="num" style="background:linear-gradient(135deg, #ff7a59, #ffb84d);box-shadow:0 4px 12px rgba(255,122,89,0.3);color:#fff"><span class="material-symbols-outlined" style="font-size:18px">settings_motion_mode</span></div>
          <div>
            <h4 style="font-size:17px;font-weight:600;margin-bottom:.3rem;color:var(--text)">{{ __('تشغيل المحركات (Moteurs)') }}</h4>
            <p style="color:var(--text-3);font-size:14.5px">{{ __('تحكم في المحركات أحادية وثلاثية الطور.') }}</p>
          </div>
        </div>
        
        <div class="why-item">
          <div class="num" style="background:linear-gradient(135deg, #9b6dff, #5fd4ff);box-shadow:0 4px 12px rgba(155,109,255,0.3);color:#fff"><span class="material-symbols-outlined" style="font-size:18px">speed</span></div>
          <div>
            <h4 style="font-size:17px;font-weight:600;margin-bottom:.3rem;color:var(--text)">{{ __('برمجة وإصلاح Variateur de vitesse') }}</h4>
            <p style="color:var(--text-3);font-size:14.5px">{{ __('اتقن التعامل مع مغيرات السرعة بكل احترافية.') }}</p>
          </div>
        </div>
        
        <div class="why-item">
          <div class="num" style="background:linear-gradient(135deg, var(--y), var(--y-deep));color:#1a1100"><span class="material-symbols-outlined" style="font-size:18px">build</span></div>
          <div>
            <h4 style="font-size:17px;font-weight:600;margin-bottom:.3rem;color:var(--text)">{{ __('تشخيص وتفكيك الأعطال الكهربائية') }}</h4>
            <p style="color:var(--text-3);font-size:14.5px">{{ __('طرق منهجية لاكتشاف الأعطال وإصلاحها فوراً.') }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- TESTIMONIALS --}}
<section id="testimonials" class="reveal">
  <div class="container">
    <div style="text-align:center;max-width:720px;margin:0 auto">
      <span class="section-eyebrow">{{ __('آراء القرّاء') }}</span>
      <h2 class="section-title">{{ __('ماذا يقول') }} <span class="accent">2,400+</span> {{ __('قارئ') }}</h2>
    </div>
    <div class="test-grid">
      @foreach([
        ['حسام راجي', __('فني صيانة · الدار البيضاء'), __('صراحة هاد الكتاب فك ليا بزاف ديال المشاكل ف الخدمة. الشرح ديالو مبسط و كيوصل الفكرة بالزربة.'), 'ح', 'linear-gradient(135deg,#4d8df7,#5fd4ff)'],
        ['خالد علمي', __('مهندس كهربائي · طنجة'), __('كتاب ناضي! عجبني بزاف كيفاش كيربط بين النظري و التطبيقي. كنصح بيه أي واحد بادي ف الدومين.'), 'خ', 'linear-gradient(135deg,#ff7a59,#ffb84d)'],
        ['محمد التازي', __('طالب · فاس'), __('شريتو قبل الامتحانات و عاونّي بزاف باش نفهم لي شيمّا. شكرا بزاف على هاد المجهود.'), 'م', 'linear-gradient(135deg,#9b6dff,#5fd4ff)'],
        ['يوسف بنعلي', __('كهربائي حر · مراكش'), __('فيه معلومات مقطرة من الخدمة ديال بصح. تمنيت كون طحت فهاد الكتاب شحال هادي.'), 'ي', 'linear-gradient(135deg,#3ad29f,#28a745)'],
        ['عادل الشرفي', __('تقني متخصص · الرباط'), __('الثمن ديالو والو قدام القيمة لي فيه. الطباعة مزيانة و المحتوى ماعندي مانقول، تبارك الله عليكم.'), 'ع', 'linear-gradient(135deg,#FFC726,#caa01d)'],
      ] as $r)
      <div class="test-card">
        <div class="test-stars">★★★★★</div>
        <p class="test-quote">"{{ $r[2] }}"</p>
        <div class="test-author">
          <div class="test-avatar" style="background:{{ $r[4] }}">{{ $r[3] }}</div>
          <div><div class="test-name">{{ $r[0] }}</div><div class="test-role">{{ $r[1] }}</div></div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- PRICING --}}
@if($product)
<section id="price" class="reveal">
  <div class="container">
    <div style="text-align:center;max-width:720px;margin:0 auto 3rem">
      <span class="section-eyebrow">{{ __('العرض المحدود') }}</span>
      <h2 class="section-title">{{ __('احصل على نسختك') }} <span class="accent">{{ __('الآن') }}</span></h2>
    </div>
    <div class="price-card">
      <div class="price-inner">
        @if($product->old_price)
        <span class="price-tag"><span class="material-symbols-outlined" style="font-size:14px;vertical-align:text-bottom">redeem</span> {{ __('خصم') }} {{ round((1 - $product->price / $product->old_price) * 100) }}% {{ __('لفترة محدودة') }}</span>
        @endif
        <h3 style="font-size:24px;font-weight:600;margin-bottom:.5rem">{{ $product->translated_name }}</h3>
        <p class="price-meta">{{ __('النسخة الورقية الكاملة · توصيل مجاني لجميع المدن · الدفع عند الاستلام') }}</p>
        @if(is_array($product->volume_prices) && !empty($product->volume_prices))
          <div style="display:flex;flex-direction:column;gap:.5rem;margin:.5rem auto 1rem;align-items:center">
          @foreach($product->volume_prices as $vQty => $vPrice)
            <div style="background:rgba(255,199,38,0.1);border:1px solid rgba(255,199,38,0.3);color:var(--y);padding:.4rem .8rem;border-radius:6px;font-size:13px;font-weight:600;width:max-content">
              <span class="material-symbols-outlined" style="font-size:15px;vertical-align:text-bottom">sell</span> {{ __('عرض خاص: احصل على :qty نسخ بسعر :price :cur فقط!', ['qty' => $vQty, 'price' => intval($vPrice), 'cur' => $product->currency]) }}
            </div>
          @endforeach
          </div>
        @endif
        <div class="price-row">
          @if($product->old_price)<span class="price-old">{{ $product->old_price }} {{ $product->currency }}</span>@endif
          <span class="price-now">{{ intval($product->price) }}</span>
          <span class="price-currency">{{ $product->currency }}</span>
        </div>
        <div style="display:flex;gap:.7rem;justify-content:center;flex-wrap:wrap;margin-top:1.5rem">
          <button onclick="document.getElementById('orderModal').style.display='grid'" class="btn btn-primary btn-lg btn-price-order"><span class="material-symbols-outlined" style="font-size:18px">bolt</span> <span class="cta-desktop">{{ __('اطلب نسختك الآن — الدفع عند الاستلام') }}</span><span class="cta-mobile">{{ __('اطلب الآن') }}</span></button>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

{{-- FAQ --}}
<section id="faq" class="reveal">
  <div class="container">
    <div style="text-align:center;max-width:720px;margin:0 auto">
      <span class="section-eyebrow">{{ __('الأسئلة الشائعة') }}</span>
      <h2 class="section-title">{{ __('هل لديك') }} <span class="accent">{{ __('سؤال؟') }}</span></h2>
    </div>
    <div class="faq-list">
      @foreach([
        [__('هل الكتاب مناسب للمبتدئين؟'), __('نعم. يبدأ الكتاب من الأساسيات تدريجياً ولا يفترض أي خلفية مسبقة.')],
        [__('كيف أستلم الكتاب؟'), __('نقوم بشحن النسخة الورقية إلى عنوانك خلال 48–72 ساعة.')],
        [__('كيف أدفع؟'), __('الدفع نقداً عند الاستلام بعد فحص الكتاب. لا حاجة لأي مقدّم.')],
        [__('هل التوصيل متاح لجميع المدن؟'), __('نعم، نوصّل لجميع المدن.')],
      ] as $i => $faq)
      <div class="faq-item {{ $i===0?'open':'' }}" onclick="this.classList.toggle('open')">
        <button class="faq-q"><span>{{ $faq[0] }}</span><span class="chev">▼</span></button>
        <div class="faq-a" style="{{ $i===0?'max-height:300px':'' }}"><div class="faq-a-inner">{{ $faq[1] }}</div></div>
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
          <div><div class="brand-name">{{ __('عشاق الكهرباء') }}</div><div class="brand-sub">{{ __('ELECTRIC LOVERS') }}</div></div>
        </div>
        <p style="color:var(--text-3);font-size:14.5px;max-width:40ch;margin:0">{{ __('منصّة عربية متخصصة في نشر المعرفة الكهربائية العملية.') }}</p>
      </div>
      <div>
        <h5>{{ __('روابط سريعة') }}</h5>
        <a class="foot-link" href="#about">{{ __('عن الكتاب') }}</a>
        <a class="foot-link" href="#why">{{ __('لماذا الكتاب') }}</a>
        <a class="foot-link" href="#testimonials">{{ __('آراء القرّاء') }}</a>
        <a class="foot-link" href="#price">{{ __('العرض الحالي') }}</a>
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

{{-- STICKY MOBILE CTA --}}
@if($product)
<div class="sticky-cta">
  <div class="sticky-cta-inner">
    <div class="price"><span>{{ intval($product->price) }} {{ $product->currency }}</span><small><span style="text-decoration:line-through">{{ $product->old_price }}</span> · {{ __('الدفع عند الاستلام') }}</small></div>
    <button onclick="document.getElementById('orderModal').style.display='grid'" class="btn btn-primary" style="padding:.8rem 1.1rem;font-size:14px"><span class="material-symbols-outlined" style="font-size:18px">bolt</span> {{ __('اطلب') }}</button>
  </div>
</div>
@endif

{{-- ORDER MODAL --}}
@if($product)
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
        <h3>{{ __('أكمل بيانات الطلب') }}</h3>
        <p style="color:var(--text-2);margin:0;font-size:14.5px">{{ __('سنتواصل معك هاتفياً لتأكيد الطلب.') }}</p>
      </div>
      <form class="modal-form" method="POST" action="{{ route('order.store') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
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
          <div class="summary-row"><span>{{ __('الكتاب') }}</span><span id="summaryLine">{{ intval($product->price) }} {{ $product->currency }} × 1</span></div>
          <div class="summary-row"><span>{{ __('التوصيل') }}</span><span style="color:var(--good);display:flex;align-items:center;gap:.3rem"><span class="material-symbols-outlined" style="font-size:18px">local_shipping</span> {{ __('مجاني (0 د.م)') }}</span></div>
          <div class="summary-row"><span>{{ __('طريقة الدفع') }}</span><span style="color:var(--good);display:flex;align-items:center;gap:.3rem"><span class="material-symbols-outlined" style="font-size:18px">payments</span> {{ __('نقداً عند الاستلام') }}</span></div>
          <div class="summary-row total"><span>{{ __('الإجمالي') }}</span><span id="summaryTotal">{{ intval($product->price) }} {{ $product->currency }}</span></div>
        </div>
        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">bolt</span> {{ __('تأكيد الطلب') }}</button>
      </form>
    @endif
  </div>
</div>

<script>
  const PRICE = {{ intval($product->price) }};
  const VOLUME_PRICES = @json($product->volume_prices ?? []);
  const CURRENCY = '{{ $product->currency }}';
  function updateTotal(){
    const q = Math.min(10, Math.max(1, parseInt(document.getElementById('qtyInput').value)||1));
    let total = PRICE * q;
    let label = PRICE+' '+CURRENCY+' × '+q;
    
    if (VOLUME_PRICES && VOLUME_PRICES[q] !== undefined) {
      total = parseFloat(VOLUME_PRICES[q]);
      label = total+' '+CURRENCY+' ('+q+' {{ __("نسخ") }})';
    }
    
    document.getElementById('summaryLine').textContent = label;
    document.getElementById('summaryTotal').textContent = total+' '+CURRENCY;
  }
  // Reveal on scroll
  const io = new IntersectionObserver(entries => entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('in') }), {threshold:0.12});
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
  // Auto-open modal on validation errors or success
  @if($errors->any() || session('order_success'))
  document.getElementById('orderModal').style.display='grid';
  @endif
  // FAQ toggle
  document.querySelectorAll('.faq-item').forEach(item => {
    // Initial state
    if(item.classList.contains('open')){
      item.querySelector('.faq-a').style.maxHeight = item.querySelector('.faq-a-inner').scrollHeight + 'px';
    }
    item.querySelector('.faq-q').addEventListener('click', () => {
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(i => { 
        i.classList.remove('open'); 
        i.querySelector('.faq-a').style.maxHeight = '0px'; 
      });
      if(!isOpen){ 
        item.classList.add('open'); 
        item.querySelector('.faq-a').style.maxHeight = item.querySelector('.faq-a-inner').scrollHeight + 'px'; 
      }
    });
  });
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
</script>
@endif
@push('scripts')
<script>
  function toggleMenu() {
    const navLinks = document.getElementById('navLinks');
    const burger = document.getElementById('burger');
    navLinks.classList.toggle('open');
    burger.classList.toggle('active');
  }

  // Close menu when clicking links
  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
      document.getElementById('navLinks').classList.remove('open');
      document.getElementById('burger').classList.remove('active');
    });
  });
</script>
@endpush
@endsection
