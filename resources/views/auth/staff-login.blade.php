@php
    $brand = config('app.name', 'math2go');
    $logoHeader = \App\Support\Math2goBrand::picture('logo_header_webp', 'logo_header_png');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang ?? 'ar' }}" dir="{{ $htmlDir ?? 'rtl' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('دخول الفريق') }} — {{ config('app.name') }}</title>
    <meta name="theme-color" content="#2A1050">
    @include('partials.favicon-links')
    @include('partials.thmanyah-fonts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --ink: #2A1050;
            --go: #3EC4FF;
            --teal: #0F766E;
            --line: #E8E8EE;
            --muted: #6B5B80;
            --soft: #F7F7F9;
            --font: var(--font-thmanyah-sans), "Thmanyah Sans", sans-serif;
            --font-display: var(--font-thmanyah-display), "Thmanyah Display", serif;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; }
        body.m2g-staff-login {
            min-height: 100vh; min-height: 100dvh;
            font-family: var(--font); color: var(--ink); background: #fff;
            -webkit-font-smoothing: antialiased;
        }
        .m2g-staff-login__nav {
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px clamp(18px, 4vw, 36px); border-bottom: 1px solid var(--line);
        }
        .m2g-staff-login__brand {
            display: inline-flex; align-items: center; gap: 10px;
            text-decoration: none; color: var(--ink);
            font-family: var(--font-display); font-weight: 800; font-size: 1.15rem;
        }
        .m2g-staff-login__brand img { height: 36px; width: auto; }
        .m2g-staff-login__brand span { color: var(--go); }
        .m2g-staff-login__wrap {
            display: grid; place-items: center;
            padding: clamp(32px, 5vw, 56px) clamp(18px, 4vw, 36px);
        }
        .m2g-staff-login__card { width: min(100%, 420px); }
        .m2g-staff-login__card h1 {
            margin: 0 0 8px;
            font-family: var(--font-display);
            font-size: clamp(1.55rem, 3.5vw, 1.95rem);
            font-weight: 800; line-height: 1.25;
        }
        .m2g-staff-login__card h1 em { font-style: normal; color: #EF5DA8; }
        .m2g-staff-login__lead {
            margin: 0 0 22px; color: var(--muted); font-weight: 600; font-size: .92rem; line-height: 1.65;
        }
        .m2g-staff-login__alert {
            padding: 12px 14px; border-radius: 12px; margin-bottom: 16px;
            font-size: .84rem; font-weight: 700; line-height: 1.55;
        }
        .m2g-staff-login__alert--ok { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; }
        .m2g-staff-login__alert--warn { background: #FFF8E1; border: 1px solid #F5E6A8; color: #8A6A00; }
        .m2g-staff-login__alert--err { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }
        .m2g-staff-login__field { margin-bottom: 14px; position: relative; }
        .m2g-staff-login__field input {
            width: 100%; height: 48px; padding: 0 14px;
            border: 1px solid var(--line); border-radius: 12px;
            font: inherit; font-size: .92rem; font-weight: 600;
        }
        .m2g-staff-login__field input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(15,118,110,.12); outline: none;
        }
        .m2g-staff-login__field input.is-error { border-color: #EF4444; }
        .m2g-staff-login__toggle {
            position: absolute; inset-inline-end: 8px; top: 50%; transform: translateY(-50%);
            border: 0; background: transparent; cursor: pointer;
            font: inherit; font-size: .72rem; font-weight: 800; color: var(--teal);
        }
        .m2g-staff-login__row {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; margin: 6px 0 18px; flex-wrap: wrap;
        }
        .m2g-staff-login__check {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: .82rem; font-weight: 700; cursor: pointer;
        }
        .m2g-staff-login__check input { accent-color: var(--teal); }
        .m2g-staff-login__link { font-size: .82rem; font-weight: 800; color: var(--teal); text-decoration: none; }
        .m2g-staff-login__submit {
            width: 100%; height: 50px; border: 0; border-radius: 12px;
            background: var(--ink); color: #fff;
            font: inherit; font-size: .95rem; font-weight: 800; cursor: pointer;
        }
        .m2g-staff-login__submit:disabled { opacity: .7; cursor: wait; }
        .m2g-staff-login__foot {
            margin-top: 2rem; font-size: .85rem; color: var(--muted); font-weight: 600; line-height: 1.65;
        }
        .m2g-staff-login__foot a { color: var(--ink); font-weight: 800; text-decoration: none; }
        .m2g-staff-login__foot a:hover { color: var(--teal); }
    </style>
</head>
<body class="m2g-staff-login" x-data="staffLoginExperience()" x-init="init()">
    <nav class="m2g-staff-login__nav">
        <a href="{{ route('home') }}" class="m2g-staff-login__brand">
            @if(!empty($logoHeader['png']) || !empty($logoHeader['webp']))
                <picture>
                    @if(!empty($logoHeader['webp']))
                        <source type="image/webp" srcset="{{ $logoHeader['webp'] }}">
                    @endif
                    <img src="{{ $logoHeader['png'] ?? $logoHeader['webp'] }}" alt="{{ $brand }}">
                </picture>
            @endif
            <span>{!! preg_replace('/2/u', '<span>2</span>', e($brand), 1) !!}</span>
        </a>
    </nav>

    <main class="m2g-staff-login__wrap">
        <div class="m2g-staff-login__card">
            <h1>{{ __('دخول') }}<br><em>{{ __('الفريق') }}</em></h1>
            <p class="m2g-staff-login__lead">{{ __('للإدارة والمدربين وموظفي المنصة') }}</p>

            @if (session('status'))
            <div class="m2g-staff-login__alert m2g-staff-login__alert--ok">{{ session('status') }}</div>
            @endif
            @if (session('info'))
            <div class="m2g-staff-login__alert m2g-staff-login__alert--warn">{{ session('info') }}</div>
            @endif
            @if (session('error'))
            <div class="m2g-staff-login__alert m2g-staff-login__alert--err">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
            <div class="m2g-staff-login__alert m2g-staff-login__alert--err">
                @foreach($errors->all() as $err){{ $err }}@if(!$loop->last)<br>@endif @endforeach
            </div>
            @endif

            <form action="{{ route('staff.login') }}" method="POST" @submit="onSubmit" x-ref="loginForm">
                @csrf
                <div style="display:none" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="m2g-staff-login__field">
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           required autocomplete="username" autofocus
                           class="@error('email') is-error @enderror"
                           placeholder="{{ __('البريد الإلكتروني') }}" dir="ltr">
                </div>

                <div class="m2g-staff-login__field">
                    <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required
                           class="@error('password') is-error @enderror"
                           placeholder="{{ __('كلمة المرور') }}" autocomplete="current-password"
                           style="padding-inline-end:4.5rem">
                    <button type="button" class="m2g-staff-login__toggle" @click="showPassword = !showPassword" tabindex="-1">
                        <span x-text="showPassword ? '{{ __('إخفاء') }}' : '{{ __('إظهار') }}'"></span>
                    </button>
                </div>

                <div class="m2g-staff-login__row">
                    <label class="m2g-staff-login__check">
                        <input type="checkbox" name="remember">
                        <span>{{ __('تذكّرني') }}</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="m2g-staff-login__link">{{ __('نسيت كلمة المرور؟') }}</a>
                </div>

                <button type="submit" class="m2g-staff-login__submit" :disabled="submitting">
                    <span x-text="submitting ? '{{ __('جاري الدخول...') }}' : '{{ __('دخول') }}'"></span>
                </button>
            </form>

            <p class="m2g-staff-login__foot">
                {{ __('طالب أو ولي أمر؟') }} <a href="{{ route('login') }}">{{ __('الدخول من الصفحة العامة') }}</a>
            </p>
            <p class="m2g-staff-login__foot" style="margin-top:.75rem">
                {{ __('معلم حصص جديد؟') }} <a href="{{ route('tutor.apply') }}">{{ __('انضم كمعلم') }}</a>
            </p>
        </div>
    </main>

<script>
function staffLoginExperience() {
    return {
        showPassword: false,
        submitting: false,

        init() {},

        async onSubmit(e) {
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
