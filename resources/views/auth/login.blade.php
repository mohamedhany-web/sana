@php
    $brand = config('app.name', 'math2go');
    $loginAsDefault = in_array(old('login_as'), ['student', 'parent'], true) ? old('login_as') : 'student';
    $logoHeader = \App\Support\Math2goBrand::picture('logo_header_webp', 'logo_header_png');
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
    $isEn = $htmlLang === 'en';
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('تسجيل الدخول') }} — {{ $brand }}</title>
    <meta name="theme-color" content="#2A1050">
    @include('partials.favicon-links')
    @include('partials.thmanyah-fonts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --ink: #2A1050;
            --go: #3EC4FF;
            --live: #EF5DA8;
            --gold: #FFD233;
            --teal: #0F766E;
            --line: #E8E8EE;
            --muted: #6B5B80;
            --soft: #F7F7F9;
            --font: var(--font-thmanyah-sans), "Thmanyah Sans", sans-serif;
            --font-display: var(--font-thmanyah-display), "Thmanyah Display", serif;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; }
        body.m2g-login {
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
            font-family: var(--font);
            color: var(--ink);
            background: #fff;
            -webkit-font-smoothing: antialiased;
        }
        [x-cloak] { display: none !important; }

        .m2g-login-shell {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
        }
        @media (min-width: 960px) {
            .m2g-login-shell { grid-template-columns: minmax(280px, 0.95fr) minmax(320px, 1.05fr); }
        }

        /* Brand rail — editorial, not glass cards */
        .m2g-login-rail {
            position: relative;
            display: none;
            flex-direction: column;
            justify-content: space-between;
            gap: 36px;
            padding: clamp(32px, 4vw, 52px);
            color: #fff;
            background: #1A0B2E;
            overflow: hidden;
            border-inline-end: 1px solid rgba(255,255,255,.06);
        }
        @media (min-width: 960px) { .m2g-login-rail { display: flex; } }
        .m2g-login-rail::before {
            content: '';
            position: absolute;
            inset-inline-start: 0; top: 0; bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, var(--gold), var(--go), var(--live));
        }
        .m2g-login-rail__top { position: relative; z-index: 1; max-width: 22rem; }
        .m2g-login-rail__brand {
            display: inline-flex; align-items: baseline; gap: 0;
            text-decoration: none; color: #fff; margin-bottom: 36px;
        }
        .m2g-login-rail__word {
            font-family: var(--font-display);
            font-size: clamp(2rem, 3.5vw, 2.55rem);
            font-weight: 800; letter-spacing: -.04em; line-height: 1;
        }
        .m2g-login-rail__word span { color: var(--go); }
        .m2g-login-rail__rule {
            width: 48px; height: 3px; background: var(--gold);
            margin: 0 0 18px; border: 0;
        }
        .m2g-login-rail h2 {
            margin: 0 0 14px;
            font-family: var(--font-display);
            font-size: clamp(1.45rem, 2.6vw, 1.85rem);
            font-weight: 800; line-height: 1.35;
            max-width: 14ch;
        }
        .m2g-login-rail__lead {
            margin: 0 0 32px;
            color: rgba(255,255,255,.68); line-height: 1.75; font-weight: 500; font-size: .9rem;
        }
        .m2g-login-steps {
            list-style: none; margin: 0; padding: 0;
            display: grid; gap: 0;
            border-top: 1px solid rgba(255,255,255,.12);
        }
        .m2g-login-step {
            display: grid;
            grid-template-columns: 2.25rem 1fr;
            gap: 12px;
            padding: 16px 0;
            border-bottom: 1px solid rgba(255,255,255,.12);
            align-items: start;
        }
        .m2g-login-step__n {
            font-family: var(--font-display);
            font-size: 1.15rem; font-weight: 800;
            color: var(--gold); line-height: 1.2; letter-spacing: -.02em;
        }
        .m2g-login-step strong {
            display: block; font-size: .92rem; font-weight: 800; margin-bottom: 4px;
        }
        .m2g-login-step p {
            margin: 0; font-size: .78rem; line-height: 1.55;
            color: rgba(255,255,255,.58); font-weight: 500;
        }
        .m2g-login-shot {
            margin-top: 28px;
            padding: 16px;
            border: 1px solid rgba(255,255,255,.14);
            background: rgba(255,255,255,.04);
        }
        .m2g-login-shot__label {
            font-size: .68rem; font-weight: 800; letter-spacing: .06em;
            text-transform: uppercase; color: rgba(255,255,255,.45);
            margin: 0 0 10px;
        }
        .m2g-login-shot__row {
            display: flex; align-items: center; justify-content: space-between;
            gap: 10px; margin-bottom: 10px;
        }
        .m2g-login-shot__row strong { font-size: .84rem; font-weight: 800; }
        .m2g-login-shot__row span {
            font-size: .72rem; font-weight: 700; color: var(--go);
        }
        .m2g-login-shot__bar {
            height: 4px; border-radius: 999px; background: rgba(255,255,255,.12); overflow: hidden;
        }
        .m2g-login-shot__bar > i {
            display: block; height: 100%; width: 62%;
            background: var(--go); border-radius: inherit; font-style: normal;
        }
        .m2g-login-shot__meta {
            margin: 12px 0 0; font-size: .74rem; color: rgba(255,255,255,.55); font-weight: 600;
        }
        .m2g-login-rail__foot {
            position: relative; z-index: 1;
            padding-top: 8px;
            border-top: 1px solid rgba(255,255,255,.1);
            font-size: .78rem; color: rgba(255,255,255,.5); font-weight: 600;
            display: flex; flex-wrap: wrap; gap: 6px 14px; align-items: center;
        }
        .m2g-login-rail__foot a { color: #fff; text-decoration: none; font-weight: 800; }
        .m2g-login-rail__foot a:hover { color: var(--go); }

        /* Form side */
        .m2g-login-main {
            display: flex; flex-direction: column;
            min-height: 100vh; min-height: 100dvh;
            background: #fff;
        }
        .m2g-login-nav {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px;
            padding: 18px clamp(18px, 4vw, 36px);
            border-bottom: 1px solid var(--line);
        }
        .m2g-login-nav__brand {
            display: inline-flex; align-items: center; gap: 10px;
            text-decoration: none; color: var(--ink);
            font-family: var(--font-display); font-weight: 800; font-size: 1.15rem;
        }
        .m2g-login-nav__brand img { height: 36px; width: auto; object-fit: contain; }
        .m2g-login-nav__brand span { color: var(--go); }
        .m2g-login-nav__link {
            font-size: .88rem; font-weight: 800; color: var(--ink);
            text-decoration: none; padding: 8px 14px; border-radius: 999px;
            border: 1px solid var(--line);
        }
        .m2g-login-nav__link:hover { border-color: var(--ink); }

        .m2g-login-card-wrap {
            flex: 1;
            display: grid;
            place-items: center;
            padding: clamp(24px, 5vw, 48px) clamp(18px, 4vw, 36px);
        }
        .m2g-login-card {
            width: min(100%, 420px);
            animation: m2gLoginIn .55s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes m2gLoginIn {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: none; }
        }
        .m2g-login-card__eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 11px; border-radius: 999px; margin-bottom: 14px;
            background: #EEF8FF; border: 1px solid #D7EEF9;
            font-size: .74rem; font-weight: 800; color: #0B6E99;
        }
        .m2g-login-card h1 {
            margin: 0 0 8px;
            font-family: var(--font-display);
            font-size: clamp(1.55rem, 3.5vw, 1.95rem);
            font-weight: 800; line-height: 1.25; color: var(--ink);
        }
        .m2g-login-card__lead {
            margin: 0 0 22px; color: var(--muted); line-height: 1.65; font-weight: 600; font-size: .92rem;
        }

        .m2g-login-alert {
            display: flex; gap: 10px; align-items: flex-start;
            padding: 12px 14px; border-radius: 12px; margin-bottom: 16px;
            font-size: .84rem; font-weight: 700; line-height: 1.55;
        }
        .m2g-login-alert--ok { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; }
        .m2g-login-alert--warn { background: #FFF8E1; border: 1px solid #F5E6A8; color: #8A6A00; }
        .m2g-login-alert--err { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }

        .m2g-login-roles {
            display: grid; grid-template-columns: 1fr 1fr; gap: 0;
            margin-bottom: 10px; border: 1px solid var(--line); border-radius: 12px; overflow: hidden;
        }
        .m2g-login-role {
            appearance: none; border: 0; background: #fff; cursor: pointer;
            padding: 12px 10px; font: inherit; font-weight: 800; font-size: .88rem;
            color: var(--muted); transition: background .15s, color .15s;
        }
        .m2g-login-role + .m2g-login-role { border-inline-start: 1px solid var(--line); }
        .m2g-login-role.is-active { background: var(--ink); color: #fff; }
        .m2g-login-hint {
            margin: 0 0 18px; font-size: .78rem; color: var(--muted);
            line-height: 1.55; font-weight: 600;
        }

        .m2g-login-field { margin-bottom: 14px; }
        .m2g-login-field label {
            display: block; margin-bottom: 6px;
            font-size: .78rem; font-weight: 800; color: var(--ink);
        }
        .m2g-login-field__ctrl { position: relative; }
        .m2g-login-field input {
            width: 100%; height: 48px; padding: 0 14px;
            border: 1px solid var(--line); border-radius: 12px;
            background: #fff; font: inherit; font-size: .92rem; font-weight: 600;
            color: var(--ink); outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        .m2g-login-field input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(15,118,110,.12);
        }
        .m2g-login-field input.is-error { border-color: #EF4444; }
        .m2g-login-field__toggle {
            position: absolute; inset-inline-end: 8px; top: 50%; transform: translateY(-50%);
            border: 0; background: transparent; cursor: pointer;
            font: inherit; font-size: .72rem; font-weight: 800; color: var(--teal);
            padding: 6px 8px; border-radius: 8px;
        }
        .m2g-login-field__toggle:hover { background: var(--soft); }

        .m2g-login-row {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; margin: 6px 0 18px; flex-wrap: wrap;
        }
        .m2g-login-check {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: .82rem; font-weight: 700; color: var(--ink); cursor: pointer;
        }
        .m2g-login-check input { accent-color: var(--teal); width: 16px; height: 16px; }
        .m2g-login-forgot {
            font-size: .82rem; font-weight: 800; color: var(--teal); text-decoration: none;
        }
        .m2g-login-forgot:hover { text-decoration: underline; }

        .m2g-login-submit {
            width: 100%; height: 50px; border: 0; border-radius: 12px;
            background: var(--ink); color: #fff;
            font: inherit; font-size: .95rem; font-weight: 800;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            transition: transform .15s, background .15s;
        }
        .m2g-login-submit:hover:not(:disabled) { background: #3A1A6E; transform: translateY(-1px); }
        .m2g-login-submit:disabled { opacity: .7; cursor: wait; }

        .m2g-login-foot {
            margin-top: 22px; text-align: center;
            font-size: .88rem; color: var(--muted); font-weight: 600;
        }
        .m2g-login-foot a { color: var(--ink); font-weight: 800; text-decoration: none; }
        .m2g-login-foot a:hover { color: var(--teal); }
    </style>
</head>
<body class="m2g-login" x-data="loginExperience()" x-init="init()">
    <div class="m2g-login-shell">
        <aside class="m2g-login-rail">
            <div class="m2g-login-rail__top">
                <a href="{{ route('home') }}" class="m2g-login-rail__brand" aria-label="{{ $brand }}">
                    <span class="m2g-login-rail__word">{!! preg_replace('/2/u', '<span>2</span>', e($brand), 1) !!}</span>
                </a>
                <hr class="m2g-login-rail__rule" aria-hidden="true">
                <h2>{{ $isEn ? 'One login for the whole family journey' : 'دخول واحد لرحلة العائلة كاملة' }}</h2>
                <p class="m2g-login-rail__lead">
                    {{ $isEn
                        ? 'See progress, upcoming sessions, and course access in the same place — whether you learn recorded or live.'
                        : 'تابع التقدّم والحصص القادمة والكورسات من مكان واحد — سواء التعلّم مسجّل أو لايف.' }}
                </p>

                <ol class="m2g-login-steps">
                    <li class="m2g-login-step">
                        <span class="m2g-login-step__n" aria-hidden="true">01</span>
                        <div>
                            <strong>{{ __('public.catalog_path_recorded') }}</strong>
                            <p>{{ $isEn ? 'Watch lessons anytime and pick up exactly where you stopped.' : 'شاهد الدروس في أي وقت وكمل من آخر نقطة توقفت عندها.' }}</p>
                        </div>
                    </li>
                    <li class="m2g-login-step">
                        <span class="m2g-login-step__n" aria-hidden="true">02</span>
                        <div>
                            <strong>{{ __('public.catalog_path_live_1to1') }}</strong>
                            <p>{{ $isEn ? 'Book a focused private session with the right teacher.' : 'احجز حصة خاصة مركّزة مع المعلّم المناسب.' }}</p>
                        </div>
                    </li>
                    <li class="m2g-login-step">
                        <span class="m2g-login-step__n" aria-hidden="true">03</span>
                        <div>
                            <strong>{{ __('public.catalog_path_live_group') }}</strong>
                            <p>{{ $isEn ? 'Join a small live group for practice and motivation.' : 'انضم لمجموعة صغيرة مباشرة للممارسة والتشجيع.' }}</p>
                        </div>
                    </li>
                </ol>

                <div class="m2g-login-shot" aria-hidden="true">
                    <p class="m2g-login-shot__label">{{ $isEn ? 'Inside your dashboard' : 'من داخل لوحتك' }}</p>
                    <div class="m2g-login-shot__row">
                        <strong>{{ $isEn ? 'Weekly progress' : 'تقدّم هذا الأسبوع' }}</strong>
                        <span>62%</span>
                    </div>
                    <div class="m2g-login-shot__bar"><i></i></div>
                    <p class="m2g-login-shot__meta">{{ $isEn ? 'Next: live session · Thu 5:00 PM' : 'التالي: حصة لايف · الخميس ٥:٠٠ م' }}</p>
                </div>
            </div>
            <p class="m2g-login-rail__foot">
                <span>{{ $isEn ? 'Need help?' : 'تحتاج مساعدة؟' }}</span>
                <a href="{{ route('public.contact') }}">{{ $isEn ? 'Contact support' : 'تواصل مع الدعم' }}</a>
            </p>
        </aside>

        <div class="m2g-login-main">
            <nav class="m2g-login-nav">
                <a href="{{ route('home') }}" class="m2g-login-nav__brand">
                    @if(!empty($logoHeader['png']) || !empty($logoHeader['webp']))
                        <picture>
                            @if(!empty($logoHeader['webp']))
                                <source type="image/webp" srcset="{{ $logoHeader['webp'] }}">
                            @endif
                            <img src="{{ $logoHeader['png'] ?? $logoHeader['webp'] }}" alt="{{ $brand }}">
                        </picture>
                    @endif
                    <span class="m2g-login-nav__word">{!! preg_replace('/2/u', '<span>2</span>', e($brand), 1) !!}</span>
                </a>
                <a href="{{ route('register') }}" class="m2g-login-nav__link">{{ __('إنشاء حساب') }}</a>
            </nav>

            <div class="m2g-login-card-wrap">
                <div class="m2g-login-card">
                    <span class="m2g-login-card__eyebrow"><i class="fas fa-lock"></i> {{ $isEn ? 'Secure sign-in' : 'دخول آمن' }}</span>
                    <h1>{{ __('مرحباً بعودتك') }}</h1>
                    <p class="m2g-login-card__lead">{{ __('ادخل لحسابك في math2go') }}</p>

                    @if (session('status'))
                        <div class="m2g-login-alert m2g-login-alert--ok" role="status">{{ session('status') }}</div>
                    @endif
                    @if (session('warning'))
                        <div class="m2g-login-alert m2g-login-alert--warn" role="status">{{ session('warning') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="m2g-login-alert m2g-login-alert--err" role="alert">
                            @foreach($errors->all() as $err){{ $err }}@if(!$loop->last)<br>@endif @endforeach
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" @submit="onSubmit" x-ref="loginForm">
                        @csrf
                        <div style="display:none" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <input type="hidden" name="login_as" :value="loginAs">

                        <div class="m2g-login-roles" role="group" aria-label="{{ $isEn ? 'Account type' : 'نوع الحساب' }}">
                            <button type="button" class="m2g-login-role" :class="{ 'is-active': loginAs === 'student' }" @click="loginAs = 'student'">
                                {{ __('طالب') }}
                            </button>
                            <button type="button" class="m2g-login-role" :class="{ 'is-active': loginAs === 'parent' }" @click="loginAs = 'parent'">
                                {{ __('ولي أمر') }}
                            </button>
                        </div>
                        <p class="m2g-login-hint" x-show="loginAs === 'student'">
                            {{ __('الطالب يدخل بحسابه — بريده الإلكتروني وكلمة مروره الخاصة.') }}
                        </p>
                        <p class="m2g-login-hint" x-show="loginAs === 'parent'" x-cloak>
                            {{ __('ولي الأمر يدخل بحساب ولي الأمر المرتبط بالطالب — بريده وكلمة مروره (منفصلة عن حساب الطالب).') }}
                        </p>

                        <div class="m2g-login-field">
                            <label for="email">{{ __('البريد الإلكتروني') }}</label>
                            <div class="m2g-login-field__ctrl">
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                       required autocomplete="email" autofocus
                                       class="@error('email') is-error @enderror"
                                       dir="ltr" placeholder="name@email.com">
                            </div>
                        </div>

                        <div class="m2g-login-field">
                            <label for="password">{{ __('كلمة المرور') }}</label>
                            <div class="m2g-login-field__ctrl">
                                <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required
                                       class="@error('password') is-error @enderror"
                                       autocomplete="current-password"
                                       placeholder="••••••••"
                                       style="padding-inline-end:4.5rem">
                                <button type="button" class="m2g-login-field__toggle" @click="showPassword = !showPassword" tabindex="-1">
                                    <span x-text="showPassword ? '{{ __('إخفاء') }}' : '{{ __('إظهار') }}'"></span>
                                </button>
                            </div>
                        </div>

                        <div class="m2g-login-row">
                            <label class="m2g-login-check">
                                <input type="checkbox" name="remember">
                                <span>{{ __('تذكّرني') }}</span>
                            </label>
                            <a href="{{ route('password.request') }}" class="m2g-login-forgot">{{ __('نسيت كلمة المرور؟') }}</a>
                        </div>

                        <button type="submit" class="m2g-login-submit" :disabled="submitting">
                            <span x-text="submitting ? '{{ __('جاري الدخول...') }}' : '{{ __('دخول') }}'"></span>
                            <i class="fas fa-arrow-{{ $isEn ? 'right' : 'left' }}" x-show="!submitting"></i>
                        </button>
                    </form>

                    <p class="m2g-login-foot">
                        {{ __('جديد؟') }} <a href="{{ route('register') }}">{{ __('ابدأ رحلتك') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

<script>
function loginExperience() {
    return {
        loginAs: @json($loginAsDefault),
        showPassword: false,
        submitting: false,
        init() {},
        onSubmit(e) {
            if (this.submitting) { e.preventDefault(); return; }
            const form = this.$refs.loginForm;
            if (!form.checkValidity()) return;
            e.preventDefault();
            this.submitting = true;
            form.submit();
        },
    };
}
</script>
</body>
</html>
