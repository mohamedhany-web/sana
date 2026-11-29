@php
    $brand = config('app.name', 'math2go');
    $logoHeader = \App\Support\Math2goBrand::picture('logo_header_webp', 'logo_header_png');
    $active = (int) (trim($__env->yieldContent('step')) ?: 1);
    $totalSteps = 4;
    $steps = [
        1 => ['title' => 'إنشاء الحساب', 'desc' => 'بياناتك الشخصية والبريد وكلمة المرور.'],
        2 => ['title' => 'سياسة المعلّمين', 'desc' => 'اطّلع على بنود الانضمام ووافق عليها.'],
        3 => ['title' => 'إكمال الملف', 'desc' => 'المؤهل والفيديو والمستندات بعد الدخول.'],
        4 => ['title' => 'المراجعة', 'desc' => 'تراجع الإدارة ملفك، وتصلك النتيجة على بريدك.'],
    ];
    $wordHtml = preg_replace('/2/u', '<span>2</span>', e($brand), 1);
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — {{ $brand }}</title>
    <meta name="theme-color" content="#2A1050">
    @include('partials.favicon-links')
    @include('partials.thmanyah-fonts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @include('tutor.partials.m2g-reg-styles')
    @stack('head')
</head>
<body class="m2g-reg">
    <div class="m2g-reg-shell">
        <aside class="m2g-reg-rail" aria-label="انضم كمعلّم">
            <div class="m2g-reg-rail__top">
                <a href="{{ route('home') }}" class="m2g-reg-rail__brand" aria-label="{{ $brand }}">
                    <span class="m2g-reg-rail__word">{!! $wordHtml !!}</span>
                </a>
                <hr class="m2g-reg-rail__rule" aria-hidden="true">
                <h2>انضم كمعلّم</h2>
                <p class="m2g-reg-rail__lead">أنشئ حسابك أولاً، ثم أكمل ملفك خطوة بخطوة. لا يظهر أي معلّم للطلاب قبل موافقة الإدارة.</p>

                <ol class="m2g-reg-rail-steps">
                    @foreach($steps as $n => $step)
                        <li class="m2g-reg-rail-step{{ $n === $active ? ' is-active' : '' }}{{ $n < $active ? ' is-done' : '' }}">
                            <span class="m2g-reg-rail-step__n" aria-hidden="true">0{{ $n }}</span>
                            <div>
                                <strong>{{ $step['title'] }}</strong>
                                <p>{{ $step['desc'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
            <p class="m2g-reg-rail__foot">
                عندك حساب معلّم؟
                <a href="{{ route('staff.login.entry') }}">سجّل دخول</a>
            </p>
        </aside>

        <div class="m2g-reg-main">
            <nav class="m2g-reg-nav">
                <div class="m2g-reg-nav__start">
                    <a href="{{ route('home') }}" class="m2g-reg-nav__brand">
                        @if(!empty($logoHeader['png']) || !empty($logoHeader['webp']))
                            <picture>
                                @if(!empty($logoHeader['webp']))
                                    <source type="image/webp" srcset="{{ $logoHeader['webp'] }}">
                                @endif
                                <img src="{{ $logoHeader['png'] ?? $logoHeader['webp'] }}" alt="{{ $brand }}">
                            </picture>
                        @endif
                        <span>{!! $wordHtml !!}</span>
                    </a>
                </div>
                <a href="{{ route('staff.login.entry') }}" class="m2g-reg-nav__link">دخول المعلّمين</a>
            </nav>

            <div class="m2g-reg-progress" aria-live="polite">
                <div class="m2g-reg-progress__track">
                    <span class="m2g-reg-progress__fill" style="width: {{ (int) round(($active / $totalSteps) * 100) }}%"></span>
                </div>
            </div>

            <div class="m2g-reg-card-wrap">
                <div class="m2g-reg-card">
                    @if(session('success'))
                        <div class="m2g-reg-hint m2g-reg-hint--ok" style="margin-bottom:1rem">{{ session('success') }}</div>
                    @endif
                    @if(session('info'))
                        <div class="m2g-reg-hint m2g-reg-hint--ok" style="margin-bottom:1rem">{{ session('info') }}</div>
                    @endif
                    @if(isset($errors) && $errors->any())
                        <div class="m2g-reg-alert m2g-reg-alert--err" role="alert">
                            @foreach($errors->all() as $err){{ $err }}@if(!$loop->last)<br>@endif @endforeach
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</body>
</html>
