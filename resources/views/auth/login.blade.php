<x-guest-layout>
    <x-auth-session-status class="err-msg" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label for="email">{{ __('البريد الإلكتروني') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="err-msg" />
        </div>

        <div class="form-group">
            <label for="password">{{ __('كلمة المرور') }}</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            <x-input-error :messages="$errors->get('password')" class="err-msg" />
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem">
            <label class="auth-check" for="remember_me">
                <input id="remember_me" type="checkbox" name="remember">
                <span>{{ __('تذكرني') }}</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-size:12px;color:var(--y);text-decoration:none">{{ __('نسيت كلمة المرور؟') }}</a>
            @endif
        </div>

        <button type="submit" class="btn-submit">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
            {{ __('تسجيل الدخول') }}
        </button>
    </form>

    <div class="auth-links">
        {{ __('ليس لديك حساب؟') }} <a href="{{ route('register') }}">{{ __('إنشاء حساب') }}</a>
    </div>
</x-guest-layout>
