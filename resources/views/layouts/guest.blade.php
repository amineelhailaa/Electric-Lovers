<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Readex+Pro:wght@300;400;500;600;700&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --bg-0:#050817; --bg-1:#0a1228; --panel:#111c3a;
            --line:rgba(255,255,255,0.08); --line-strong:rgba(255,255,255,0.14);
            --text:#f3f5ff; --text-2:#c8cfe8; --text-3:#8a93b5;
            --y:#FFC726; --y-deep:#caa01d; --good:#3ad29f; --danger:#f5594c;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'IBM Plex Sans Arabic', 'Readex Pro', system-ui, sans-serif;
            background: var(--bg-0);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background:
                radial-gradient(ellipse 70% 50% at 50% -10%, rgba(77,141,247,0.18), transparent 60%),
                radial-gradient(ellipse 60% 50% at 90% 30%, rgba(255,199,38,0.08), transparent 60%),
                radial-gradient(ellipse 50% 50% at 5% 60%, rgba(95,212,255,0.07), transparent 60%),
                linear-gradient(180deg, #050817 0%, #0a1228 40%, #050817 100%);
        }
        /* Background grid */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 56px 56px;
            pointer-events: none;
            z-index: 0;
        }
        .auth-logo {
            margin-bottom: 1.75rem;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        .auth-logo a { text-decoration: none; }
        .auth-logo-img {
            width: 64px; height: 64px;
            border-radius: 16px;
            margin: 0 auto 0.65rem;
            overflow: hidden;
            box-shadow: 0 8px 24px -6px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,199,38,0.15);
        }
        .auth-logo-img img { width: 100%; height: 100%; object-fit: contain; display: block; }
        .auth-logo h2 {
            font-family: 'Readex Pro', sans-serif;
            font-size: 21px;
            font-weight: 700;
            color: var(--y);
            letter-spacing: -0.01em;
        }
        .auth-logo p {
            font-size: 13px;
            color: var(--text-3);
            margin-top: 0.2rem;
        }
        .auth-card {
            width: 100%;
            max-width: 430px;
            background: rgba(17,28,58,0.65);
            border: 1px solid var(--line-strong);
            border-radius: 22px;
            padding: 2rem 2rem 1.75rem;
            backdrop-filter: blur(24px) saturate(140%);
            -webkit-backdrop-filter: blur(24px) saturate(140%);
            box-shadow: 0 40px 80px -30px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.04) inset;
            position: relative;
            z-index: 1;
        }
        .auth-card::before {
            content: '';
            position: absolute;
            top: -1px; left: 20%; right: 20%; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,199,38,0.35), transparent);
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-2);
            margin-bottom: 0.35rem;
        }
        input[type=text], input[type=email], input[type=password] {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--line-strong);
            color: var(--text);
            border-radius: 10px;
            padding: 0.72rem 0.9rem;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus {
            outline: none;
            border-color: var(--y);
            box-shadow: 0 0 0 3px rgba(255,199,38,0.15);
        }
        input::placeholder { color: rgba(255,255,255,0.25); }
        .form-group { margin-bottom: 1rem; }
        .btn-submit {
            width: 100%;
            padding: 0.8rem;
            border-radius: 11px;
            background: linear-gradient(180deg, var(--y) 0%, var(--y-deep) 100%);
            color: #1a1100;
            font-weight: 700;
            font-size: 15px;
            border: none;
            cursor: pointer;
            font-family: inherit;
            margin-top: 0.5rem;
            box-shadow: 0 12px 32px -8px rgba(255,199,38,0.4), inset 0 1px 0 rgba(255,255,255,0.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            transition: transform 0.15s, box-shadow 0.2s;
        }
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 40px -8px rgba(255,199,38,0.5), inset 0 1px 0 rgba(255,255,255,0.3);
        }
        .btn-submit:active { transform: none; }
        .auth-links {
            text-align: center;
            margin-top: 1.1rem;
            font-size: 13px;
            color: var(--text-3);
        }
        .auth-links a { color: var(--y); text-decoration: none; }
        .auth-links a:hover { text-decoration: underline; }
        .auth-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 13px;
            color: var(--text-2);
        }
        .auth-check input { accent-color: var(--y); width: auto; }
        .err-msg { color: var(--danger); font-size: 12px; margin-top: 0.25rem; display: block; }
    </style>
</head>
<body>
    <div class="auth-logo">
        <a href="{{ route('landing') }}">
            <div class="auth-logo-img">
                <img src="{{ asset('assets/logo.png') }}" alt="{{ config('app.name') }}">
            </div>
            <h2>{{ config('app.name') }}</h2>
        </a>
        <p>{{ __('مرحباً بك') }}</p>
    </div>
    <div class="auth-card">
        {{ $slot }}
    </div>
</body>
</html>
