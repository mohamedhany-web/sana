@php
    $defaultDialCode = is_array($defaultCountry ?? null) ? ($defaultCountry['dial_code'] ?? '+966') : '+966';
    $phoneCountriesJson = collect($phoneCountries ?? [])->map(fn ($c) => [
        'dial_code' => $c['dial_code'],
        'name_ar' => $c['name_ar'],
        'regex' => $c['validation']['regex'] ?? null,
        'placeholder' => $c['placeholder'] ?? '',
        'example' => $c['example'] ?? '',
    ])->values();
    $resumeAccountType = in_array(old('account_type'), ['student', 'parent'], true)
        ? old('account_type')
        : (in_array($prefillAccountType ?? null, ['student', 'parent'], true) ? $prefillAccountType : 'student');
    $resumeStep = 1;
    if ($errors->any()) {
        if ($errors->has('account_type')) {
            $resumeStep = 1;
        } elseif ($errors->has('name') || $errors->has('phone') || $errors->has('country_code') || $errors->has('email') || $errors->has('student_email')) {
            $resumeStep = 2;
        } elseif ($errors->has('password') || $errors->has('password_confirmation')) {
            $resumeStep = $resumeAccountType === 'parent' ? 3 : 4;
        } else {
            $resumeStep = $resumeAccountType === 'parent' ? 2 : 3;
        }
    }
    $defaultInterests = old('onboarding_interests')
        ? array_values(array_filter(explode(',', (string) old('onboarding_interests'))))
        : ['math', 'science'];
    $brand = config('app.name', 'math2go');
    $logoHeader = \App\Support\Math2goBrand::picture('logo_header_webp', 'logo_header_png');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang ?? 'ar' }}" dir="{{ $htmlDir ?? 'rtl' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('ابدأ رحلتك — ') }}{{ config('app.name') }}</title>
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
        body.m2g-reg {
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
            font-family: var(--font);
            color: var(--ink);
            background: #fff;
            -webkit-font-smoothing: antialiased;
        }
        [x-cloak] { display: none !important; }

        .m2g-reg-shell {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
        }
        @media (min-width: 960px) {
            .m2g-reg-shell { grid-template-columns: minmax(280px, 0.95fr) minmax(320px, 1.05fr); }
        }

        .m2g-reg-rail {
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
        @media (min-width: 960px) { .m2g-reg-rail { display: flex; } }
        .m2g-reg-rail::before {
            content: '';
            position: absolute;
            inset-inline-start: 0; top: 0; bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, var(--gold), var(--go), var(--live));
        }
        .m2g-reg-rail__top { position: relative; z-index: 1; max-width: 22rem; }
        .m2g-reg-rail__brand {
            display: inline-flex; align-items: baseline; gap: 0;
            text-decoration: none; color: #fff; margin-bottom: 36px;
        }
        .m2g-reg-rail__word {
            font-family: var(--font-display);
            font-size: clamp(2rem, 3.5vw, 2.55rem);
            font-weight: 800; letter-spacing: -.04em; line-height: 1;
        }
        .m2g-reg-rail__word span { color: var(--go); }
        .m2g-reg-rail__rule {
            width: 48px; height: 3px; background: var(--gold);
            margin: 0 0 18px; border: 0;
        }
        .m2g-reg-rail h2 {
            margin: 0 0 14px;
            font-family: var(--font-display);
            font-size: clamp(1.45rem, 2.6vw, 1.85rem);
            font-weight: 800; line-height: 1.35;
            max-width: 14ch;
        }
        .m2g-reg-rail__lead {
            margin: 0 0 32px;
            color: rgba(255,255,255,.68); line-height: 1.75; font-weight: 500; font-size: .9rem;
        }
        .m2g-reg-rail-steps {
            list-style: none; margin: 0; padding: 0;
            display: grid; gap: 0;
            border-top: 1px solid rgba(255,255,255,.12);
        }
        .m2g-reg-rail-step {
            display: grid;
            grid-template-columns: 2.25rem 1fr;
            gap: 12px;
            padding: 16px 0;
            border-bottom: 1px solid rgba(255,255,255,.12);
            align-items: start;
            opacity: .55;
            transition: opacity .2s;
        }
        .m2g-reg-rail-step.is-active,
        .m2g-reg-rail-step.is-done { opacity: 1; }
        .m2g-reg-rail-step__n {
            font-family: var(--font-display);
            font-size: 1.15rem; font-weight: 800;
            color: var(--gold); line-height: 1.2; letter-spacing: -.02em;
        }
        .m2g-reg-rail-step strong {
            display: block; font-size: .92rem; font-weight: 800; margin-bottom: 4px;
        }
        .m2g-reg-rail-step p {
            margin: 0; font-size: .78rem; line-height: 1.55;
            color: rgba(255,255,255,.58); font-weight: 500;
        }
        .m2g-reg-rail__foot {
            position: relative; z-index: 1;
            padding-top: 8px;
            border-top: 1px solid rgba(255,255,255,.1);
            font-size: .78rem; color: rgba(255,255,255,.5); font-weight: 600;
        }
        .m2g-reg-rail__foot a { color: #fff; text-decoration: none; font-weight: 800; }
        .m2g-reg-rail__foot a:hover { color: var(--go); }

        .m2g-reg-main {
            display: flex; flex-direction: column;
            min-height: 100vh; min-height: 100dvh;
            background: #fff;
        }
        .m2g-reg-nav {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px;
            padding: 18px clamp(18px, 4vw, 36px);
            border-bottom: 1px solid var(--line);
        }
        .m2g-reg-nav__start { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .m2g-reg-nav__back {
            appearance: none; border: 1px solid var(--line); background: #fff;
            border-radius: 999px; padding: 8px 12px; font: inherit;
            font-size: .82rem; font-weight: 800; color: var(--ink); cursor: pointer;
        }
        .m2g-reg-nav__back:hover { border-color: var(--ink); }
        .m2g-reg-nav__brand {
            display: inline-flex; align-items: center; gap: 10px;
            text-decoration: none; color: var(--ink);
            font-family: var(--font-display); font-weight: 800; font-size: 1.15rem;
        }
        .m2g-reg-nav__brand img { height: 36px; width: auto; object-fit: contain; }
        .m2g-reg-nav__brand span { color: var(--go); }
        .m2g-reg-nav__link {
            font-size: .88rem; font-weight: 800; color: var(--ink);
            text-decoration: none; padding: 8px 14px; border-radius: 999px;
            border: 1px solid var(--line);
        }
        .m2g-reg-nav__link:hover { border-color: var(--ink); }

        .m2g-reg-progress {
            padding: 12px clamp(18px, 4vw, 36px) 0;
        }
        .m2g-reg-progress__track {
            height: 4px; border-radius: 999px; background: var(--soft); overflow: hidden;
        }
        .m2g-reg-progress__fill {
            display: block; height: 100%; background: linear-gradient(90deg, var(--go), var(--live));
            border-radius: inherit; transition: width .35s ease;
        }
        .m2g-reg-pills {
            display: flex; flex-wrap: wrap; gap: 8px;
            margin-top: 10px;
        }
        .m2g-reg-pill {
            font-size: .68rem; font-weight: 800; padding: 5px 10px; border-radius: 999px;
            border: 1px solid var(--line); color: var(--muted); background: #fff;
        }
        .m2g-reg-pill.is-active { background: var(--ink); color: #fff; border-color: var(--ink); }
        .m2g-reg-pill.is-done { border-color: var(--teal); color: var(--teal); }
        .m2g-reg-pill.is-skip { opacity: .35; }
        @media (min-width: 960px) {
            .m2g-reg-pills .m2g-reg-pill { font-size: .7rem; }
        }

        .m2g-reg-card-wrap {
            flex: 1;
            display: grid;
            place-items: start center;
            padding: clamp(20px, 4vw, 40px) clamp(18px, 4vw, 36px) clamp(32px, 5vw, 48px);
            overflow-y: auto;
        }
        .m2g-reg-card-wrap--scroll { align-items: stretch; }

        .m2g-reg-card {
            width: min(100%, 420px);
            animation: m2gRegIn .55s cubic-bezier(.22,1,.36,1) both;
        }
        .m2g-reg-card--wide { width: min(100%, 520px); }
        @keyframes m2gRegIn {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: none; }
        }
        .m2g-reg-card__eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 11px; border-radius: 999px; margin-bottom: 14px;
            background: #EEF8FF; border: 1px solid #D7EEF9;
            font-size: .74rem; font-weight: 800; color: #0B6E99;
        }
        .m2g-reg-card h1,
        .m2g-reg-card h2 {
            margin: 0 0 8px;
            font-family: var(--font-display);
            font-size: clamp(1.55rem, 3.5vw, 1.95rem);
            font-weight: 800; line-height: 1.25; color: var(--ink);
        }
        .m2g-reg-card h1 em,
        .m2g-reg-card h2 em { font-style: normal; color: var(--live); }
        .m2g-reg-card__lead {
            margin: 0 0 22px; color: var(--muted); line-height: 1.65; font-weight: 600; font-size: .92rem;
        }

        .m2g-reg-alert {
            padding: 12px 14px; border-radius: 12px; margin-bottom: 16px;
            font-size: .84rem; font-weight: 700; line-height: 1.55;
        }
        .m2g-reg-alert--err { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }
        .m2g-reg-hint--ok { color: #065F46; }
        .m2g-reg-hint--err { color: #B91C1C; }

        .m2g-reg-roles {
            display: grid; grid-template-columns: 1fr 1fr; gap: 0;
            margin-bottom: 10px; border: 1px solid var(--line); border-radius: 12px; overflow: hidden;
        }
        .m2g-reg-role {
            appearance: none; border: 0; background: #fff; cursor: pointer;
            padding: 12px 10px; font: inherit; font-weight: 800; font-size: .88rem;
            color: var(--muted); transition: background .15s, color .15s;
        }
        .m2g-reg-role + .m2g-reg-role { border-inline-start: 1px solid var(--line); }
        .m2g-reg-role.is-active { background: var(--ink); color: #fff; }
        .m2g-reg-hint {
            margin: 0 0 16px; font-size: .78rem; color: var(--muted);
            line-height: 1.55; font-weight: 600;
        }

        .m2g-reg-stack { display: grid; gap: 14px; margin-bottom: 8px; }
        .m2g-reg-field label {
            display: block; margin-bottom: 6px;
            font-size: .78rem; font-weight: 800; color: var(--ink);
        }
        .m2g-reg-field__ctrl { position: relative; }
        .m2g-reg-field input,
        .m2g-reg-field__ctrl select,
        .m2g-reg-phone select,
        .m2g-reg-phone input {
            width: 100%; height: 48px; padding: 0 14px;
            border: 1px solid var(--line); border-radius: 12px;
            background: #fff; font: inherit; font-size: .92rem; font-weight: 600;
            color: var(--ink); outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        .m2g-reg-field input:focus,
        .m2g-reg-field__ctrl select:focus,
        .m2g-reg-phone select:focus,
        .m2g-reg-phone input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(15,118,110,.12);
        }
        .m2g-reg-field input.is-error,
        .m2g-reg-field__ctrl select.is-error,
        .m2g-reg-phone.is-error select,
        .m2g-reg-phone.is-error input { border-color: #EF4444; }
        .m2g-reg-field input.is-valid,
        .m2g-reg-field__ctrl select.is-valid,
        .m2g-reg-phone.is-valid select,
        .m2g-reg-phone.is-valid input { border-color: var(--teal); }
        .m2g-reg-phone {
            display: grid; grid-template-columns: minmax(7.5rem, 38%) 1fr; gap: 8px;
        }
        .m2g-reg-field__toggle {
            position: absolute; inset-inline-end: 8px; top: 50%; transform: translateY(-50%);
            border: 0; background: transparent; cursor: pointer;
            font: inherit; font-size: .72rem; font-weight: 800; color: var(--teal);
            padding: 6px 8px; border-radius: 8px;
        }
        .m2g-reg-field__toggle:hover { background: var(--soft); }

        .m2g-reg-onboard { margin-bottom: 18px; }
        .m2g-reg-onboard__label {
            display: block; font-size: .78rem; font-weight: 800; margin-bottom: 8px; color: var(--ink);
        }
        .m2g-reg-choices { display: grid; gap: 8px; }
        .m2g-reg-choices--grid { grid-template-columns: repeat(2, 1fr); }
        @media (max-width: 480px) {
            .m2g-reg-choices--grid { grid-template-columns: 1fr; }
        }
        .m2g-reg-choice {
            appearance: none; border: 1px solid var(--line); background: #fff;
            border-radius: 12px; padding: 10px 12px; text-align: start; cursor: pointer;
            font: inherit; color: var(--ink); transition: border-color .15s, background .15s;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .m2g-reg-choice.is-selected {
            border-color: var(--teal); background: #ECFDF5;
        }
        .m2g-reg-choice-dot {
            width: 8px; height: 8px; border-radius: 50%; margin-top: 6px;
            background: var(--line); flex-shrink: 0;
        }
        .m2g-reg-choice.is-selected .m2g-reg-choice-dot { background: var(--teal); }
        .m2g-reg-choice-text { display: grid; gap: 2px; font-size: .82rem; font-weight: 600; }
        .m2g-reg-choice-text strong { font-weight: 800; font-size: .84rem; }
        .m2g-reg-choice-text span { font-size: .72rem; color: var(--muted); }

        .m2g-reg-strength {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin: 10px 0 4px;
        }
        .m2g-reg-strength-seg {
            height: 4px; border-radius: 999px; background: var(--line);
        }
        .m2g-reg-strength-seg.is-on { background: var(--gold); }

        .m2g-reg-terms {
            max-height: 120px; overflow-y: auto; padding: 12px 14px; border-radius: 12px;
            border: 1px solid var(--line); background: var(--soft);
            font-size: .78rem; line-height: 1.6; font-weight: 600; color: var(--muted);
        }
        .m2g-reg-check {
            display: flex; align-items: flex-start; gap: 10px; margin: 14px 0 18px;
            font-size: .82rem; font-weight: 700; color: var(--ink); cursor: pointer;
        }
        .m2g-reg-check input { accent-color: var(--teal); width: 16px; height: 16px; margin-top: 2px; }
        .m2g-reg-link { color: var(--teal); font-weight: 800; text-decoration: none; }
        .m2g-reg-link:hover { text-decoration: underline; }

        .m2g-reg-actions { margin-top: 8px; }
        .m2g-reg-submit {
            width: 100%; height: 50px; border: 0; border-radius: 12px;
            background: var(--ink); color: #fff;
            font: inherit; font-size: .95rem; font-weight: 800;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            transition: transform .15s, background .15s;
        }
        .m2g-reg-submit:hover:not(:disabled) { background: #3A1A6E; transform: translateY(-1px); }
        .m2g-reg-submit:disabled { opacity: .7; cursor: wait; }
        .m2g-reg-foot {
            margin-top: 22px; text-align: center;
            font-size: .88rem; color: var(--muted); font-weight: 600;
        }
        .m2g-reg-foot a { color: var(--ink); font-weight: 800; text-decoration: none; }
        .m2g-reg-foot a:hover { color: var(--teal); }
    </style>
</head>
<body class="m2g-reg" x-data="onboardingWizard()" x-init="init()">
    <div class="m2g-reg-shell">
        <aside class="m2g-reg-rail" aria-label="{{ __('ابدأ رحلتك') }}">
            <div class="m2g-reg-rail__top">
                <a href="{{ route('home') }}" class="m2g-reg-rail__brand" aria-label="{{ $brand }}">
                    <span class="m2g-reg-rail__word">{!! preg_replace('/2/u', '<span>2</span>', e($brand), 1) !!}</span>
                </a>
                <hr class="m2g-reg-rail__rule" aria-hidden="true">
                <h2>{{ __('ابدأ رحلتك') }}</h2>
                <p class="m2g-reg-rail__lead">{{ __('اختر نوع حسابك — تختلف الخطوات التالية حسب اختيارك.') }}</p>

                <ol class="m2g-reg-rail-steps">
                    <li class="m2g-reg-rail-step" :class="{ 'is-active': step === 1, 'is-done': step > 1 }">
                        <span class="m2g-reg-rail-step__n" aria-hidden="true">01</span>
                        <div>
                            <strong>{{ __('الخطوة ١ — نوع الحساب') }}</strong>
                            <p>{{ __('أسجّل كـ') }} {{ __('من؟') }}</p>
                        </div>
                    </li>
                    <li class="m2g-reg-rail-step" :class="{ 'is-active': step === 2, 'is-done': step > 2 }">
                        <span class="m2g-reg-rail-step__n" aria-hidden="true">02</span>
                        <div>
                            <strong x-text="accountType === 'parent' ? '{{ __('الخطوة ٢ من ٣ — بيانات ولي الأمر') }}' : '{{ __('الخطوة ٢ من ٤ — بياناتك') }}'"></strong>
                            <p>{{ __('اسمك، جوّالك، وبريدك — ثلاثة حقول للبدء.') }}</p>
                        </div>
                    </li>
                    <li class="m2g-reg-rail-step" :class="{ 'is-active': step === 3 && accountType === 'student', 'is-done': step > 3 || (step === 3 && accountType === 'parent') }" x-show="accountType === 'student'">
                        <span class="m2g-reg-rail-step__n" aria-hidden="true">03</span>
                        <div>
                            <strong>{{ __('الخطوة ٣ من ٤ — رحلتك') }}</strong>
                            <p>{{ __('خصّص تجربتك') }}</p>
                        </div>
                    </li>
                    <li class="m2g-reg-rail-step" :class="{ 'is-active': (step === 3 && accountType === 'parent') || step === 4 }">
                        <span class="m2g-reg-rail-step__n" aria-hidden="true" x-text="accountType === 'parent' ? '03' : '04'"></span>
                        <div>
                            <strong x-text="accountType === 'parent' ? '{{ __('الخطوة ٣ من ٣ — الأمان') }}' : '{{ __('الخطوة ٤ من ٤ — الأمان') }}'"></strong>
                            <p>{{ __('أنشئ كلمة المرور') }}</p>
                        </div>
                    </li>
                </ol>
            </div>
            <p class="m2g-reg-rail__foot">
                {{ __('عندك حساب؟') }}
                <a href="{{ route('login') }}">{{ __('سجّل دخول') }}</a>
            </p>
        </aside>

        <div class="m2g-reg-main">
            <nav class="m2g-reg-nav">
                <div class="m2g-reg-nav__start">
            <template x-if="step > 1">
                        <button type="button" class="m2g-reg-nav__back" @click="prev()">{{ __('→ السابق') }}</button>
            </template>
                    <a href="{{ route('home') }}" class="m2g-reg-nav__brand">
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
                </div>
                <a href="{{ route('login') }}" class="m2g-reg-nav__link">{{ __('دخول') }}</a>
        </nav>

            <div class="m2g-reg-progress" aria-live="polite">
                <div class="m2g-reg-progress__track">
                    <span class="m2g-reg-progress__fill" :style="'width:' + Math.round((step / totalSteps) * 100) + '%'"></span>
                </div>
                <div class="m2g-reg-pills" role="list">
                    <span class="m2g-reg-pill" role="listitem"
                          :class="{ 'is-active': step === 1, 'is-done': step > 1 }">{{ __('الخطوة ١ — نوع الحساب') }}</span>
                    <span class="m2g-reg-pill" role="listitem"
                          :class="{ 'is-active': step === 2, 'is-done': step > 2 }"
                          x-text="accountType === 'parent' ? '{{ __('الخطوة ٢ من ٣ — بيانات ولي الأمر') }}' : '{{ __('الخطوة ٢ من ٤ — بياناتك') }}'"></span>
                    <span class="m2g-reg-pill" role="listitem" x-show="accountType === 'student'"
                          :class="{ 'is-active': step === 3, 'is-done': step > 3, 'is-skip': accountType === 'parent' }">{{ __('الخطوة ٣ من ٤ — رحلتك') }}</span>
                    <span class="m2g-reg-pill" role="listitem"
                          :class="{ 'is-active': (step === 3 && accountType === 'parent') || step === 4, 'is-done': step > totalSteps }"
                          x-text="accountType === 'parent' ? '{{ __('الخطوة ٣ من ٣ — الأمان') }}' : '{{ __('الخطوة ٤ من ٤ — الأمان') }}'"></span>
                </div>
        </div>

            <div class="m2g-reg-card-wrap" :class="{ 'm2g-reg-card-wrap--scroll': step === 3 && accountType === 'student' }">
                <div class="m2g-reg-card" :class="{ 'm2g-reg-card--wide': step === 2 }">

                @if($errors->any())
                    <div class="m2g-reg-alert m2g-reg-alert--err" role="alert">
                    @foreach($errors->all() as $err){{ $err }}@if(!$loop->last)<br>@endif @endforeach
                </div>
                @endif

                @if(!empty($pendingReferralCode))
                    <p class="m2g-reg-hint m2g-reg-hint--ok" style="margin-bottom:1rem">
                    {{ __('دعوة: ') }}<span dir="ltr">{{ $pendingReferralCode }}</span>
                </p>
                @endif

                <form action="{{ route('register') }}" method="POST" @submit="onSubmit" id="registerForm">
                    @csrf
                    <input type="hidden" name="referral_code" value="{{ old('referral_code', $pendingReferralCode ?? '') }}">
                    <input type="hidden" name="account_type" :value="accountType">
                    <input type="hidden" name="onboarding_goal" :value="goal">
                    <input type="hidden" name="onboarding_level" :value="level">
                    <input type="hidden" name="onboarding_interests" :value="interests.join(',')">
                    <input type="hidden" name="onboarding_style" :value="style">
                        <input type="hidden" name="education_curriculum_id" :value="accountType === 'student' ? educationCurriculumId : ''">

                    {{-- Step 1: Account type --}}
                    <div x-show="step === 1" x-cloak>
                            <span class="m2g-reg-card__eyebrow"><i class="fas fa-user-plus"></i> {{ __('الخطوة ١ — نوع الحساب') }}</span>
                            <h1>
                            {{ __('أسجّل كـ') }}<br><em>{{ __('من؟') }}</em>
                        </h1>
                            <p class="m2g-reg-card__lead">{{ __('اختر نوع حسابك — تختلف الخطوات التالية حسب اختيارك.') }}</p>

                            <div class="m2g-reg-roles">
                                <button type="button" class="m2g-reg-role" :class="{ 'is-active': accountType === 'parent' }"
                                    @click="accountType = 'parent'">{{ __('ولي أمر') }}</button>
                                <button type="button" class="m2g-reg-role" :class="{ 'is-active': accountType === 'student' }"
                                    @click="accountType = 'student'">{{ __('طالب') }}</button>
                        </div>

                            <p class="m2g-reg-hint" x-show="accountType === 'student'">
                            {{ __('حساب للطالب — تعلّم، دورات، وحصص مباشرة.') }}
                        </p>
                            <p class="m2g-reg-hint" x-show="accountType === 'parent'" x-cloak>
                            {{ __('حساب ولي أمر منفصل مرتبط بحساب الطالب — للمتابعة والحجز.') }}
                        </p>

                            <div class="m2g-reg-actions">
                                <button type="button" class="m2g-reg-submit" @click="next()">
                                <span>{{ __('التالي') }}</span>
                                    <i class="fas fa-arrow-left"></i>
                            </button>
                        </div>
                            <p class="m2g-reg-foot">
                                {{ __('عندك حساب؟') }} <a href="{{ route('login') }}">{{ __('سجّل دخول') }}</a>
                        </p>
                    </div>

                    {{-- Step 2: Basic info --}}
                    <div x-show="step === 2" x-cloak>
                            <span class="m2g-reg-card__eyebrow" x-text="accountType === 'parent' ? '{{ __('الخطوة ٢ من ٣ — بيانات ولي الأمر') }}' : '{{ __('الخطوة ٢ من ٤ — بياناتك') }}'"></span>
                            <h1>
                                <span x-show="name.trim().length < 2">{{ __('ابدأ مع math2go') }}</span>
                            <span x-show="name.trim().length >= 2" x-cloak>{{ __('أهلاً ') }}<em x-text="firstName"></em></span>
                        </h1>
                            <p class="m2g-reg-card__lead" x-show="accountType === 'student'">{{ __('اسمك، جوّالك، وبريدك — ثلاثة حقول للبدء.') }}</p>
                            <p class="m2g-reg-card__lead" x-show="accountType === 'parent'" x-cloak>{{ __('بياناتك كولي أمر، مع بريد الطالب المرتبط بحسابك.') }}</p>

                            <div class="m2g-reg-stack">
                                <div class="m2g-reg-field">
                                    <label>{{ __('الاسم الكامل') }}</label>
                                    <div class="m2g-reg-field__ctrl">
                                        <input type="text" name="name" x-model="name"
                                           :class="nameValid ? 'is-valid' : (nameTouched && !nameValid ? 'is-error' : '')"
                                           placeholder="{{ __('مثال: أحمد محمد') }}"
                                           @input="onNameInput()" autocomplete="name">
                                </div>
                            </div>
                                <div class="m2g-reg-field">
                                    <label>{{ __('رقم الجوال') }}</label>
                                    <div class="m2g-reg-phone" :class="phoneFieldClass">
                                    <select name="country_code" x-model="countryCode" dir="ltr" @change="onPhoneInput()">
                                        @foreach($phoneCountries ?? [] as $c)
                                        <option value="{{ $c['dial_code'] }}">{{ $c['dial_code'] }} {{ $c['name_ar'] }}</option>
                                        @endforeach
                                    </select>
                                    <input type="tel" name="phone" x-model="phone" dir="ltr" inputmode="tel"
                                           :placeholder="currentCountry.placeholder || '5xxxxxxxx'"
                                           @input="onPhoneInput()" autocomplete="tel">
                                </div>
                                    <p class="m2g-reg-hint" :class="phoneHintClass" x-text="phoneHint"></p>
                            </div>
                                <div class="m2g-reg-field">
                                    <label x-text="accountType === 'parent' ? '{{ __('بريدك الإلكتروني (ولي الأمر)') }}' : '{{ __('البريد الإلكتروني') }}'"></label>
                                    <div class="m2g-reg-field__ctrl">
                                        <input type="email" name="email" x-model="email" dir="ltr"
                                           :class="emailFieldClass"
                                           placeholder="you@email.com"
                                           @input="onEmailInput()" autocomplete="email">
                                </div>
                                    <p class="m2g-reg-hint" :class="emailHintClass" x-text="emailHint"></p>
                            </div>
                                <div class="m2g-reg-field" x-show="accountType === 'parent'" x-cloak>
                                    <label>{{ __('بريد الطالب المرتبط *') }}</label>
                                    <div class="m2g-reg-field__ctrl">
                                        <input type="email" name="student_email" x-model="studentEmail" dir="ltr"
                                           :class="studentEmailValid || !studentEmailTouched ? '' : 'is-error'"
                                           placeholder="student@email.com"
                                           @input="studentEmailTouched = true" autocomplete="off">
                                </div>
                                    <p class="m2g-reg-hint" :class="studentEmailValid || !studentEmailTouched ? '' : 'm2g-reg-hint--err'"
                                   x-text="studentEmailValid || !studentEmailTouched ? '{{ __('يجب أن يكون للطالب حساب مسجّل بهذا البريد.') }}' : '{{ __('بريد الطالب غير صالح') }}'"></p>
                            </div>
                                <div class="m2g-reg-field" x-show="accountType === 'student'" x-cloak>
                                    <label>{{ __('المنهج الدراسي *') }}</label>
                                    <div class="m2g-reg-field__ctrl">
                                        <select x-model="educationCurriculumId"
                                                :class="curriculumTouched && !educationCurriculumId ? 'is-error' : (educationCurriculumId ? 'is-valid' : '')"
                                                @change="curriculumTouched = true">
                                            <option value="">{{ __('اختَر المنهج اللي هتدرسه') }}</option>
                                            <template x-for="c in educationCurricula" :key="c.id">
                                                <option :value="String(c.id)" x-text="c.name_ar"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <p class="m2g-reg-hint" x-show="!curriculumTouched || educationCurriculumId">{{ __('سعودي، مصري، أو مناهج دولية — تقدر تغيّره لاحقاً من حسابك أو الإدارة.') }}</p>
                                    <p class="m2g-reg-hint m2g-reg-hint--err" x-show="curriculumTouched && !educationCurriculumId" x-cloak>{{ __('اختيار المنهج مطلوب') }}</p>
                                </div>
                        </div>

                            <div class="m2g-reg-actions">
                                <button type="button" class="m2g-reg-submit" @click="next()" :disabled="step1Checking">
                                <span x-text="step1Checking ? '{{ __('جاري التحقق...') }}' : (accountType === 'parent' ? '{{ __('التالي — كلمة المرور') }}' : '{{ __('التالي — رحلتك التعليمية') }}')"></span>
                                    <i class="fas fa-arrow-left" x-show="!step1Checking"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Step 3: Onboarding (student only) --}}
                    <div x-show="step === 3 && accountType === 'student'" x-cloak>
                            <span class="m2g-reg-card__eyebrow">{{ __('الخطوة ٣ من ٤ — رحلتك') }}</span>
                            <h2>{{ __('خصّص تجربتك') }}</h2>
                            <p class="m2g-reg-card__lead" x-text="personalizeMessage"></p>

                            <div class="m2g-reg-onboard">
                                <span class="m2g-reg-onboard__label">{{ __('هدفك') }}</span>
                                <div class="m2g-reg-choices m2g-reg-choices--grid">
                                <template x-for="opt in goalOptions" :key="opt.id">
                                        <button type="button" class="m2g-reg-choice" :class="{ 'is-selected': goal === opt.id }" @click="goal = opt.id">
                                            <span class="m2g-reg-choice-dot"></span>
                                            <span class="m2g-reg-choice-text"><strong x-text="opt.label"></strong></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                            <div class="m2g-reg-onboard">
                                <span class="m2g-reg-onboard__label">{{ __('مستواك') }}</span>
                                <div class="m2g-reg-choices">
                                <template x-for="opt in levelOptions" :key="opt.id">
                                        <button type="button" class="m2g-reg-choice" :class="{ 'is-selected': level === opt.id }" @click="level = opt.id">
                                            <span class="m2g-reg-choice-dot"></span>
                                            <span class="m2g-reg-choice-text"><strong x-text="opt.label"></strong><span x-text="opt.desc"></span></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                            <div class="m2g-reg-onboard">
                                <span class="m2g-reg-onboard__label">{{ __('اهتماماتك') }}</span>
                                <div class="m2g-reg-choices m2g-reg-choices--grid">
                                <template x-for="opt in interestOptions" :key="opt.id">
                                        <button type="button" class="m2g-reg-choice" :class="{ 'is-selected': interests.includes(opt.id) }"
                                            @click="toggleInterest(opt.id)">
                                            <span class="m2g-reg-choice-dot"></span>
                                            <span class="m2g-reg-choice-text"><strong x-text="opt.label"></strong></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                            <div class="m2g-reg-onboard">
                                <span class="m2g-reg-onboard__label">{{ __('أسلوب التعلّم') }}</span>
                                <div class="m2g-reg-choices m2g-reg-choices--grid">
                                <template x-for="opt in styleOptions" :key="opt.id">
                                        <button type="button" class="m2g-reg-choice" :class="{ 'is-selected': style === opt.id }" @click="style = opt.id">
                                            <span class="m2g-reg-choice-dot"></span>
                                            <span class="m2g-reg-choice-text"><strong x-text="opt.label"></strong></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                            <div class="m2g-reg-actions">
                                <button type="button" class="m2g-reg-submit" @click="next()" :disabled="!onboardingValid">{{ __('التالي — كلمة المرور →') }}</button>
                        </div>
                    </div>

                    {{-- Step 3 (parent) / 4 (student): Password + terms --}}
                    <div x-show="(step === 3 && accountType === 'parent') || (step === 4 && accountType === 'student')" x-cloak>
                            <span class="m2g-reg-card__eyebrow" x-text="accountType === 'parent' ? '{{ __('الخطوة ٣ من ٣ — الأمان') }}' : '{{ __('الخطوة ٤ من ٤ — الأمان') }}'"></span>
                            <h2>{{ __('أنشئ كلمة المرور') }}</h2>
                            <p class="m2g-reg-card__lead">{{ __('8 أحرف على الأقل — ثم أكّد ووافق على الشروط.') }}</p>

                            <div class="m2g-reg-field">
                                <div class="m2g-reg-field__ctrl">
                            <input :type="showPw ? 'text' : 'password'" name="password" x-model="password"
                                           placeholder="{{ __('كلمة المرور') }}" autocomplete="new-password"
                                           @input="onPasswordInput()" style="padding-inline-end:4.5rem">
                                    <button type="button" class="m2g-reg-field__toggle" @click="showPw = !showPw" tabindex="-1">
                                        <span x-text="showPw ? '{{ __('إخفاء') }}' : '{{ __('إظهار') }}'"></span>
                            </button>
                        </div>
                            </div>
                            <div class="m2g-reg-strength" x-show="password.length > 0">
                            <template x-for="i in 4" :key="i">
                                    <div class="m2g-reg-strength-seg" :class="{ 'is-on': pwStrengthScore() >= i }"></div>
                            </template>
                        </div>
                            <div class="m2g-reg-field" style="margin-top:1rem">
                                <div class="m2g-reg-field__ctrl">
                            <input :type="showPwConfirm ? 'text' : 'password'" name="password_confirmation" x-model="passwordConfirm"
                                           :class="passwordsMatch ? 'is-valid' : (passwordConfirm.length > 0 ? 'is-error' : '')"
                                   placeholder="{{ __('تأكيد كلمة المرور') }}" autocomplete="new-password">
                        </div>
                            </div>
                            <p class="m2g-reg-hint" :class="passwordsMatch ? 'm2g-reg-hint--ok' : 'm2g-reg-hint--err'"
                           x-show="passwordConfirm.length > 0"
                           x-text="passwordsMatch ? '{{ __('متطابقة ✓') }}' : '{{ __('غير متطابقة') }}'"></p>

                            <div class="m2g-reg-terms" style="margin-top:1.25rem">
                            <p><strong>{{ __('شروط الاستخدام:') }}</strong> {{ __('باستخدام ') }}{{ config('app.name') }}{{ __(' توافق على قواعد المنصة واستخدام المحتوى للأغراض التعليمية.') }}</p>
                            <p style="margin-top:.65rem"><strong>{{ __('الخصوصية:') }}</strong> {{ __('بياناتك محمية — لا نشاركها مع أطراف ثالثة.') }}</p>
                        </div>
                            <label class="m2g-reg-check">
                            <input type="checkbox" x-model="termsAccepted">
                                <span>{{ __('أوافق على ') }}<a href="{{ route('public.terms') }}" class="m2g-reg-link" target="_blank" rel="noopener">{{ __('الشروط') }}</a>{{ __(' و') }}<a href="{{ route('public.privacy') }}" class="m2g-reg-link" target="_blank" rel="noopener">{{ __('الخصوصية') }}</a></span>
                        </label>
                            <div class="m2g-reg-actions">
                                <button type="submit" class="m2g-reg-submit"
                                    :disabled="!passwordValid || !termsAccepted || submitting">
                                <span x-text="submitting ? '{{ __('جاري إنشاء الحساب...') }}' : '{{ __('إنشاء الحساب') }}'"></span>
                                    <i class="fas fa-arrow-left" x-show="!submitting"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>

<script>
function onboardingWizard() {
    return {
        step: {{ $resumeStep }},
        accountType: @json(old('account_type', $prefillAccountType ?? 'student')),
        submitting: false,
        step1Checking: false,
        validateUrl: @json(route('register.validate-field')),
        _debounceTimers: {},
        _lastPhoneChecked: '',
        _lastEmailChecked: '',

        phoneChecking: false,
        phoneAvailable: null,
        phoneCheckMsg: '',

        emailChecking: false,
        emailAvailable: null,
        emailCheckMsg: '',

        name: @json(old('name', '')),
        countryCode: @json(old('country_code', $defaultDialCode)),
        phone: @json(old('phone', '')),
        email: @json(old('email', '')),
        studentEmail: @json(old('student_email', '')),
        educationCurriculumId: @json(old('education_curriculum_id', '')),
        educationCurricula: @json($educationCurriculaJson ?? []),
        password: '',
        passwordConfirm: '',
        showPw: false,
        showPwConfirm: false,

        nameTouched: {{ $errors->has('name') ? 'true' : 'false' }},
        phoneTouched: {{ ($errors->has('phone') || $errors->has('country_code')) ? 'true' : 'false' }},
        emailTouched: {{ $errors->has('email') ? 'true' : 'false' }},
        studentEmailTouched: {{ $errors->has('student_email') ? 'true' : 'false' }},
        curriculumTouched: {{ $errors->has('education_curriculum_id') ? 'true' : 'false' }},

        goal: @json(old('onboarding_goal', 'grades')),
        level: @json(old('onboarding_level', 'intermediate')),
        interests: @json($defaultInterests),
        style: @json(old('onboarding_style', 'mixed')),
        termsAccepted: false,

        phoneCountries: @json($phoneCountriesJson),

        goalOptions: [
            { id: 'grades', label: '{{ __('تحسين الدرجات') }}', desc: '{{ __('رفع المستوى') }}' },
            { id: 'exams', label: '{{ __('الاختبارات') }}', desc: '{{ __('قدرات وتحصيلي') }}' },
            { id: 'skills', label: '{{ __('مهارات جديدة') }}', desc: '{{ __('تعلّم مفيد') }}' },
            { id: 'curriculum', label: '{{ __('متابعة المنهج') }}', desc: '{{ __('على المنهج') }}' },
        ],
        levelOptions: [
            { id: 'beginner', label: '{{ __('مبتدئ') }}', desc: '{{ __('بداية جديدة') }}' },
            { id: 'intermediate', label: '{{ __('متوسط') }}', desc: '{{ __('عندي أساس') }}' },
            { id: 'advanced', label: '{{ __('متقدّم') }}', desc: '{{ __('تحدي') }}' },
        ],
        interestOptions: [
            { id: 'math', label: '{{ __('رياضيات') }}' },
            { id: 'science', label: '{{ __('علوم') }}' },
            { id: 'arabic', label: '{{ __('عربي') }}' },
            { id: 'english', label: '{{ __('إنجليزي') }}' },
            { id: 'life', label: '{{ __('مهارات حياتية') }}' },
            { id: 'tech', label: '{{ __('تقنية') }}' },
        ],
        styleOptions: [
            { id: 'video', label: '{{ __('فيديو') }}', desc: '{{ __('مشاهدة') }}' },
            { id: 'interactive', label: '{{ __('تفاعلي') }}', desc: '{{ __('تمارين') }}' },
            { id: 'reading', label: '{{ __('قراءة') }}', desc: '{{ __('مراجع') }}' },
            { id: 'mixed', label: '{{ __('مختلط') }}', desc: '{{ __('الكل') }}' },
        ],

        init() {
            this.validatePhone();
            this.$watch('step', () => {
                if (this.step === 2) {
                    if (this._phoneValid) this.schedulePhoneCheck();
                    if (this.emailValid) this.scheduleEmailCheck();
                }
            });
        },

        syncGeo() {},

        onNameInput() {
            this.nameTouched = true;
        },
        onPhoneInput() {
            this.phoneTouched = true;
            this.validatePhone();
            const sig = this.phoneSignature();
            if (sig !== this._lastPhoneChecked) {
                this.phoneAvailable = null;
                this.phoneCheckMsg = '';
            }
            if (this._phoneValid) {
                this.schedulePhoneCheck();
            }
        },
        onEmailInput() {
            this.emailTouched = true;
            const sig = this.email.trim().toLowerCase();
            if (sig !== this._lastEmailChecked) {
                this.emailAvailable = null;
                this.emailCheckMsg = '';
            }
            if (this.emailValid) {
                this.scheduleEmailCheck();
            }
        },
        onPasswordInput() {},

        get totalSteps() {
            return this.accountType === 'parent' ? 3 : 4;
        },
        get maxStep() {
            return this.totalSteps;
        },
        get studentEmailValid() {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.studentEmail.trim());
        },
        get step2Valid() {
            if (!this.nameValid || !this.phoneReady || !this.emailReady) return false;
            if (this.accountType === 'parent') {
                if (!this.studentEmailValid) return false;
                if (this.studentEmail.trim().toLowerCase() === this.email.trim().toLowerCase()) return false;
            }
            if (this.accountType === 'student' && !this.educationCurriculumId) return false;
            return true;
        },
        get onboardingValid() {
            return !!this.goal && !!this.level && this.interests.length > 0 && !!this.style;
        },
        get firstName() {
            const p = this.name.trim().split(' ');
            return p.length ? p[0] : '';
        },
        get nameValid() { return this.name.trim().length >= 2; },
        get emailValid() { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email.trim()); },
        get phoneValid() { return this._phoneValid; },
        get phoneReady() {
            return this.phoneValid && this.phoneAvailable !== false && !this.phoneChecking;
        },
        get emailReady() {
            return this.emailValid && this.emailAvailable !== false && !this.emailChecking;
        },
        get passwordsMatch() { return this.password === this.passwordConfirm && this.password.length > 0; },
        get passwordValid() { return this.password.length >= 8 && this.passwordsMatch; },
        get currentCountry() {
            return this.phoneCountries.find(c => c.dial_code === this.countryCode) || {};
        },
        get phoneHint() {
            if (this.phoneChecking) return '{{ __('جاري التحقق من توفر الرقم...') }}';
            if (this.phoneAvailable === false) return this.phoneCheckMsg || '{{ __('رقم الهاتف مسجل مسبقاً') }}';
            if (this.phoneAvailable === true) return this.phoneCheckMsg || '{{ __('رقم الجوال متاح ✓') }}';
            if (this.phoneValid) return ' ';
            if (!this.phoneTouched) return ' ';
            const ex = this.currentCountry.example || '';
            return ex ? '{{ __('مثال: ') }}' + ex : '{{ __('رقم غير صحيح') }}';
        },
        get phoneHintClass() {
            if (this.phoneChecking) return '';
            if (this.phoneAvailable === true) return 'm2g-reg-hint--ok';
            if (this.phoneAvailable === false || (this.phoneTouched && !this.phoneValid)) return 'm2g-reg-hint--err';
            return '';
        },
        get phoneFieldClass() {
            if (this.phoneChecking) return '';
            if (this.phoneAvailable === true) return 'is-valid';
            if (this.phoneAvailable === false || (this.phoneTouched && !this.phoneValid)) return 'is-error';
            return '';
        },
        get emailHint() {
            if (this.emailChecking) return '{{ __('جاري التحقق من توفر البريد...') }}';
            if (this.emailAvailable === false) return this.emailCheckMsg || '{{ __('البريد الإلكتروني مسجل مسبقاً') }}';
            if (this.emailAvailable === true) return this.emailCheckMsg || '{{ __('البريد متاح ✓') }}';
            if (this.emailValid) return ' ';
            if (!this.emailTouched) return ' ';
            return '{{ __('بريد غير صالح') }}';
        },
        get emailHintClass() {
            if (this.emailChecking) return '';
            if (this.emailAvailable === true) return 'm2g-reg-hint--ok';
            if (this.emailAvailable === false || (this.emailTouched && !this.emailValid)) return 'm2g-reg-hint--err';
            return '';
        },
        get emailFieldClass() {
            if (this.emailChecking) return '';
            if (this.emailAvailable === true) return 'is-valid';
            if (this.emailAvailable === false || (this.emailTouched && !this.emailValid)) return 'is-error';
            return '';
        },
        get personalizeMessage() {
            const n = this.firstName || '{{ __('يا بطل') }}';
            return n + '{{ __(' — اختر ما يناسبك، ويمكنك تعديله لاحقاً من حسابك.') }}';
        },

        _phoneValid: false,

        validatePhone() {
            const c = this.currentCountry;
            if (!c.regex) { this._phoneValid = this.phone.replace(/\D/g, '').length >= 8; return; }
            const national = this.phone.replace(/\D/g, '').replace(/^0+/, '');
            try {
                const re = new RegExp(c.regex.replace(/^\//, '').replace(/\/$/, ''));
                this._phoneValid = re.test(national);
            } catch (e) {
                this._phoneValid = national.length >= 8;
            }
        },

        phoneSignature() {
            return this.countryCode + '|' + this.phone.replace(/\D/g, '').replace(/^0+/, '');
        },

        schedulePhoneCheck() {
            clearTimeout(this._debounceTimers.phone);
            this._debounceTimers.phone = setTimeout(() => this.checkPhoneAvailability(), 800);
        },
        scheduleEmailCheck() {
            clearTimeout(this._debounceTimers.email);
            this._debounceTimers.email = setTimeout(() => this.checkEmailAvailability(), 800);
        },

        async postFieldCheck(payload) {
            const res = await fetch(this.validateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify(payload),
            });
            if (res.status === 429) {
                return { valid: true, available: null, throttled: true, message: '{{ __('تحقّق مؤقتاً — يمكنك المتابعة') }}' };
            }
            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                return { valid: false, available: false, message: err.message || '{{ __('تعذّر التحقق') }}' };
            }
            return res.json();
        },

        async checkPhoneAvailability(force = false) {
            if (!this.phoneValid) {
                this.phoneAvailable = null;
                this.phoneCheckMsg = '';
                return false;
            }
            const sig = this.phoneSignature();
            if (!force && this.phoneAvailable === true && this._lastPhoneChecked === sig) {
                return true;
            }
            this.phoneChecking = true;
            try {
                const data = await this.postFieldCheck({
                    field: 'phone',
                    value: this.phone,
                    country_code: this.countryCode,
                });
                this._lastPhoneChecked = sig;
                if (data.throttled) {
                    this.phoneCheckMsg = data.message;
                    return this.phoneAvailable === true;
                }
                this.phoneAvailable = data.valid && data.available;
                this.phoneCheckMsg = data.message || '';
                return this.phoneAvailable === true;
            } catch (e) {
                this.phoneCheckMsg = '{{ __('تعذّر التحقق — يمكنك المتابعة') }}';
                return this.phoneAvailable === true;
            } finally {
                this.phoneChecking = false;
            }
        },

        async checkEmailAvailability(force = false) {
            if (!this.emailValid) {
                this.emailAvailable = null;
                this.emailCheckMsg = '';
                return false;
            }
            const sig = this.email.trim().toLowerCase();
            if (!force && this.emailAvailable === true && this._lastEmailChecked === sig) {
                return true;
            }
            this.emailChecking = true;
            try {
                const data = await this.postFieldCheck({
                    field: 'email',
                    value: sig,
                });
                this._lastEmailChecked = sig;
                if (data.throttled) {
                    this.emailCheckMsg = data.message;
                    return this.emailAvailable === true;
                }
                this.emailAvailable = data.valid && data.available;
                this.emailCheckMsg = data.message || '';
                return this.emailAvailable === true;
            } catch (e) {
                this.emailCheckMsg = '{{ __('تعذّر التحقق — يمكنك المتابعة') }}';
                return this.emailAvailable === true;
            } finally {
                this.emailChecking = false;
            }
        },

        labelFor(options, id) {
            const o = options.find(x => x.id === id);
            return o ? o.label : id;
        },

        toggleInterest(id) {
            const i = this.interests.indexOf(id);
            if (i >= 0) this.interests.splice(i, 1);
            else this.interests.push(id);
        },

        pwStrengthScore() {
            let s = 0;
            if (this.password.length >= 8) s++;
            if (this.password.length >= 12) s++;
            if (/[A-Z]/.test(this.password) || /[\u0600-\u06FF]/.test(this.password)) s++;
            if (/\d/.test(this.password)) s++;
            return Math.min(4, s);
        },

        async next() {
            if (this.step === 1) {
                if (!this.accountType || !['student', 'parent'].includes(this.accountType)) {
                    this.accountType = 'student';
                }
                this.step++;
                return;
            }

            if (this.step === 2) {
                this.nameTouched = true;
                this.phoneTouched = true;
                this.emailTouched = true;
                if (this.accountType === 'parent') {
                    this.studentEmailTouched = true;
                }
                if (this.accountType === 'student') {
                    this.curriculumTouched = true;
                }
                if (!this.step2Valid) return;
                if (this.phoneAvailable === false || this.emailAvailable === false) return;

                this.step1Checking = true;
                try {
                    if (this.phoneAvailable !== true) {
                        await this.checkPhoneAvailability(true);
                        if (this.phoneAvailable === false) return;
                    }
                    if (this.emailAvailable !== true) {
                        await this.checkEmailAvailability(true);
                        if (this.emailAvailable === false) return;
                    }
                } finally {
                    this.step1Checking = false;
                }
            }

            if (this.step === 3 && this.accountType === 'student' && !this.onboardingValid) return;

            if (this.step < this.maxStep) {
                this.step++;
            }
        },

        prev() {
            if (this.step > 1) {
                this.step--;
            }
        },

        async onSubmit(e) {
            e.preventDefault();
            if (!this.passwordValid || !this.termsAccepted || this.submitting) return;

            if (this.phoneAvailable === false || this.emailAvailable === false) {
                this.step = 2;
                return;
            }

            this.submitting = true;
            e.target.submit();
        },
    };
}
</script>
</body>
</html>
