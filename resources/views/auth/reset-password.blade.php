@php
    $brand = config('app.name', 'math2go');
    $logoHeader = \App\Support\Math2goBrand::picture('logo_header_webp', 'logo_header_png');
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('auth.reset_password') }} — {{ $brand }}</title>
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
            --font: var(--font-thmanyah-sans), "Thmanyah Sans", sans-serif;
            --font-display: var(--font-thmanyah-display), "Thmanyah Display", serif;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; }
        body.m2g-login {
            min-height: 100vh; min-height: 100dvh; margin: 0;
            font-family: var(--font); color: var(--ink); background: #fff;
            -webkit-font-smoothing: antialiased;
        }
        [x-cloak] { display: none !important; }
        .m2g-login-shell { min-height: 100vh; min-height: 100dvh; display: flex; flex-direction: column; background: #fff; }
        .m2g-login-nav {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 18px clamp(18px, 4vw, 36px); border-bottom: 1px solid var(--line);
        }
        .m2g-login-nav__brand {
            display: inline-flex; align-items: center; gap: 10px;
            text-decoration: none; color: var(--ink);
            font-family: var(--font-display); font-weight: 800; font-size: 1.15rem;
        }
        .m2g-login-nav__brand img { height: 36px; width: auto; }
        .m2g-login-nav__brand span { color: var(--go); }
        .m2g-login-nav__link {
            font-size: .88rem; font-weight: 800; color: var(--ink);
            text-decoration: none; padding: 8px 14px; border-radius: 999px; border: 1px solid var(--line);
        }
        .m2g-login-card-wrap {
            flex: 1; display: grid; place-items: center;
            padding: clamp(24px, 5vw, 48px) clamp(18px, 4vw, 36px);
        }
        .m2g-login-card { width: min(100%, 420px); }
        .m2g-login-card__eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 11px; border-radius: 999px; margin-bottom: 14px;
            background: #EEF8FF; border: 1px solid #D7EEF9;
            font-size: .74rem; font-weight: 800; color: #0B6E99;
        }
        .m2g-login-card h1 {
            margin: 0 0 8px; font-family: var(--font-display);
            font-size: clamp(1.55rem, 3.5vw, 1.95rem); font-weight: 800; color: var(--ink);
        }
        .m2g-login-card__lead { margin: 0 0 22px; color: var(--muted); line-height: 1.65; font-weight: 600; font-size: .92rem; }
        .m2g-login-alert--err {
            padding: 12px 14px; border-radius: 12px; margin-bottom: 16px;
            background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C;
            font-size: .84rem; font-weight: 700;
        }
        .m2g-login-field { margin-bottom: 14px; position: relative; }
        .m2g-login-field label { display: block; margin-bottom: 6px; font-size: .78rem; font-weight: 800; color: var(--ink); }
        .m2g-login-field input {
            width: 100%; height: 48px; padding: 0 14px;
            border: 1px solid var(--line); border-radius: 12px;
            font: inherit; font-size: .92rem; font-weight: 600; color: var(--ink); outline: none;
        }
        .m2g-login-field input:focus { border-color: var(--teal); box-shadow: 0 0 0 3px rgba(15,118,110,.12); }
        .m2g-login-field input.is-error { border-color: #EF4444; }
        .m2g-login-field__toggle {
            position: absolute; inset-inline-end: 8px; bottom: 12px;
            border: 0; background: transparent; cursor: pointer;
            font: inherit; font-size: .72rem; font-weight: 800; color: var(--teal); padding: 6px 8px;
        }
        .m2g-login-submit {
            width: 100%; height: 50px; border: 0; border-radius: 12px;
            background: var(--ink); color: #fff; font: inherit; font-size: .95rem; font-weight: 800;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        }
        .m2g-login-submit:disabled { opacity: .7; cursor: wait; }
        .m2g-login-foot { margin-top: 22px; text-align: center; font-size: .88rem; }
        .m2g-login-foot a { color: var(--ink); font-weight: 800; text-decoration: none; }
    </style>
</head>
<body class="m2g-login" x-data="resetPasswordExperience()">
    <div class="m2g-login-shell">
        <nav class="m2g-login-nav">
            <a href="{{ route('home') }}" class="m2g-login-nav__brand" aria-label="{{ $brand }}">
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
            <a href="{{ route('login') }}" class="m2g-login-nav__link">{{ __('auth.login') }}</a>
        </nav>

        <div class="m2g-login-card-wrap">
            <div class="m2g-login-card">
                <span class="m2g-login-card__eyebrow"><i class="fas fa-lock"></i> {{ __('auth.reset_password') }}</span>
                <h1>{{ __('auth.reset_password') }}</h1>
                <p class="m2g-login-card__lead">{{ __('auth.reset_password_help') }}</p>

                @if ($errors->any())
                    <div class="m2g-login-alert--err" role="alert">
                        @foreach($errors->all() as $err){{ $err }}@if(!$loop->last)<br>@endif @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" @submit="onSubmit" x-ref="resetForm">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="m2g-login-field">
                        <label for="email">{{ __('auth.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $email) }}"
                               required autocomplete="email" dir="ltr"
                               class="@error('email') is-error @enderror">
                    </div>

                    <div class="m2g-login-field">
                        <label for="password">{{ __('auth.new_password') }}</label>
                        <input :type="showPassword ? 'text' : 'password'" name="password" id="password"
                               required autocomplete="new-password"
                               class="@error('password') is-error @enderror">
                        <button type="button" class="m2g-login-field__toggle" @click="showPassword = !showPassword" tabindex="-1">
                            <span x-text="showPassword ? '{{ __('إخفاء') }}' : '{{ __('إظهار') }}'"></span>
                        </button>
                    </div>

                    <div class="m2g-login-field">
                        <label for="password_confirmation">{{ __('auth.password_confirmation') }}</label>
                        <input :type="showPasswordConfirmation ? 'text' : 'password'" name="password_confirmation"
                               id="password_confirmation" required autocomplete="new-password"
                               class="@error('password_confirmation') is-error @enderror">
                        <button type="button" class="m2g-login-field__toggle" @click="showPasswordConfirmation = !showPasswordConfirmation" tabindex="-1">
                            <span x-text="showPasswordConfirmation ? '{{ __('إخفاء') }}' : '{{ __('إظهار') }}'"></span>
                        </button>
                    </div>

                    <button type="submit" class="m2g-login-submit" :disabled="submitting">
                        <span x-show="!submitting" x-cloak>{{ __('auth.reset_password') }}</span>
                        <span x-show="submitting" x-cloak><i class="fas fa-spinner fa-spin"></i></span>
                    </button>
                </form>

                <p class="m2g-login-foot">
                    <a href="{{ route('login') }}">{{ __('auth.go_to_login') }}</a>
                </p>
            </div>
        </div>
    </div>
<script>
function resetPasswordExperience() {
    return {
        showPassword: false,
        showPasswordConfirmation: false,
        submitting: false,
        onSubmit(e) {
            if (this.submitting) { e.preventDefault(); return; }
            const form = this.$refs.resetForm;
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
