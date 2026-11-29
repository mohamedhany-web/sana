@php
    $brand = config('app.name', 'math2go');
    $logoHeader = \App\Support\Math2goBrand::picture('logo_header_webp', 'logo_header_png');
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('أهلاً بك') }} — {{ $brand }}</title>
    <meta name="theme-color" content="#2A1050">
    @include('partials.favicon-links')
    @include('partials.thmanyah-fonts')
    <style>
        :root {
            --ink: #2A1050; --go: #3EC4FF; --line: #E8E8EE; --muted: #6B5B80; --soft: #F7F7F9;
            --font: var(--font-thmanyah-sans), "Thmanyah Sans", sans-serif;
            --font-display: var(--font-thmanyah-display), "Thmanyah Display", serif;
        }
        * { box-sizing: border-box; }
        body.m2g-reg-done {
            margin: 0; min-height: 100vh; min-height: 100dvh;
            font-family: var(--font); color: var(--ink); background: #fff;
            display: grid; place-items: center;
            padding: 24px;
            background-image:
                radial-gradient(ellipse 50% 40% at 100% 0%, rgba(62,196,255,.12), transparent 55%),
                radial-gradient(ellipse 40% 35% at 0% 100%, rgba(239,93,168,.08), transparent 50%);
        }
        .m2g-reg-done__card {
            width: min(100%, 420px); text-align: center;
            padding: clamp(28px, 5vw, 40px);
            border: 1px solid var(--line); border-radius: 20px; background: #fff;
            animation: m2gIn .5s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes m2gIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
        .m2g-reg-done__brand {
            display: inline-flex; align-items: center; gap: 8px;
            text-decoration: none; color: var(--ink);
            font-family: var(--font-display); font-weight: 800; font-size: 1.2rem;
            margin-bottom: 20px;
        }
        .m2g-reg-done__brand img { height: 36px; width: auto; }
        .m2g-reg-done__brand span { color: var(--go); }
        .m2g-reg-done__tag {
            display: inline-flex; padding: 6px 12px; border-radius: 999px; margin-bottom: 14px;
            background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46;
            font-size: .74rem; font-weight: 800;
        }
        h1 {
            margin: 0 0 10px; font-family: var(--font-display);
            font-size: clamp(1.5rem, 4vw, 1.9rem); font-weight: 800; line-height: 1.3;
        }
        h1 em { font-style: normal; color: #0F766E; }
        p { margin: 0 0 22px; color: var(--muted); line-height: 1.7; font-weight: 600; font-size: .92rem; }
        .m2g-reg-done__cta {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; height: 50px; border-radius: 12px;
            background: var(--ink); color: #fff; text-decoration: none;
            font-weight: 800; font-size: .95rem;
        }
        .m2g-reg-done__cta:hover { background: #3A1A6E; }
        .m2g-reg-done__note { margin-top: 16px; font-size: .78rem; color: var(--muted); font-weight: 600; }
    </style>
</head>
<body class="m2g-reg-done">
    <div class="m2g-reg-done__card">
        <a href="{{ route('home') }}" class="m2g-reg-done__brand" aria-label="{{ $brand }}">
            @if(!empty($logoHeader['png']) || !empty($logoHeader['webp']))
                <picture>
                    @if(!empty($logoHeader['webp']))
                        <source type="image/webp" srcset="{{ $logoHeader['webp'] }}">
                    @endif
                    <img src="{{ $logoHeader['png'] ?? $logoHeader['webp'] }}" alt="{{ $brand }}">
                </picture>
            @else
                math<span>2</span>go
            @endif
        </a>
        <div class="m2g-reg-done__tag"><i class="fas fa-check"></i> {{ __('اكتمل التسجيل') }}</div>
        <h1>{{ __('أهلاً') }} <em>{{ $userName ?? __('بك') }}</em></h1>
        <p>
            @if(!empty($personalizeHint))
                {{ $personalizeHint }}
            @else
                {{ __('حسابك جاهز — ابدأ رحلتك التعليمية الآن.') }}
            @endif
        </p>
        <a href="{{ route($dashboardRoute ?? 'dashboard') }}" class="m2g-reg-done__cta">{{ __('ابدأ') }} ←</a>
        @if(($dashboardRoute ?? 'dashboard') === 'dashboard')
            <p class="m2g-reg-done__note">{{ __('وليّ الأمر؟ يمكنه إنشاء حساب مرتبط من صفحة التسجيل.') }}</p>
        @endif
    </div>
</body>
</html>
