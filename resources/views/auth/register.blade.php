<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label for="name">{{ __('الاسم الكامل') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            <x-input-error :messages="$errors->get('name')" class="err-msg" />
        </div>

        <div class="form-group">
            <label for="email">{{ __('البريد الإلكتروني') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="err-msg" />
        </div>

        <div class="form-group">
            <label for="password">{{ __('كلمة المرور') }}</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            <x-input-error :messages="$errors->get('password')" class="err-msg" />
        </div>

        <div class="form-group">
            <label for="password_confirmation">{{ __('تأكيد كلمة المرور') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="err-msg" />
        </div>

        <button type="submit" class="btn-submit">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
            {{ __('إنشاء حساب') }}
        </button>
    </form>

    <div class="auth-links">
        {{ __('لديك حساب بالفعل؟') }} <a href="{{ route('login') }}">{{ __('تسجيل الدخول') }}</a>
    </div>
</x-guest-layout>
