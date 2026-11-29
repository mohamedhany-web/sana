@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $pub = fn (string $key) => str_replace(':brand', $brand, __('public.'.$key));
    $pillars = __('m2g_about.mission.pillars');
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ __('public.partners_page_title') }} ? {{ $brand }}</title>
    <meta name="description" content="{{ $pub('services_cta_text') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/partners') }}">
    @include('partials.favicon-links')
    @include('partials.seo-jsonld', ['jsonldType' => 'website'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @include('partials.rtl-base')
    @include('landing.m2g.theme')
    @include('landing.m2g.courses-catalog-theme')
    @include('landing.m2g.subpages-theme')
</head>
<body class="m2g-sub m2g-pub-home m2g-pub-courses-page">

<div id="m2g-pub-scroll-progress"></div>
@include('landing.m2g.navbar')

<main class="m2g-pub-sub-page">

<section class="m2g-pub-sub-hero">
    <div class="m2g-pub-container">
        <div class="m2g-pub-sub-hero__grid m2g-pub-reveal">
            <div class="m2g-pub-sub-hero__content">
                <nav class="m2g-pub-sub-hero__breadcrumb" aria-label="{{ __('public.breadcrumb_aria') }}">
                    <a href="{{ route('home') }}">{{ $tr('nav.home') }}</a>
                    <i class="fas fa-chevron-left" style="font-size:10px;opacity:.5"></i>
                    <span>{{ __('public.partners_page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-handshake"></i> {{ __('public.services_quality_hint') }}</span>
                <h1 class="m2g-pub-sub-hero__title">
                    {{ __('public.partners_page_title') }}
                    <span class="hl">{{ $brand }}</span>
                </h1>
                <p class="m2g-pub-sub-hero__sub">{{ __('m2g_about.mission.sub') }}</p>
                <div class="m2g-pub-sub-hero__actions">
                    <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                        <i class="fas fa-paper-plane"></i> {{ __('public.contact_us') }}
                    </a>
                    <a href="{{ route('public.about') }}" class="m2g-pub-btn m2g-pub-btn--white-outline">
                        <i class="fas fa-heart"></i> {{ __('public.about_page_title') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:28px">
            <h2 class="m2g-pub-head__title">{{ __('m2g_about.mission.title') }} <span class="hl">{{ __('m2g_about.mission.highlight') }}</span></h2>
            <span class="m2g-pub-head__line"></span>
        </div>
        <div class="m2g-pub-cert-grid m2g-pub-reveal">
            @foreach($pillars as $pillar)
            <article class="m2g-pub-cert-card">
                <div class="m2g-pub-cert-card__icon m2g-pub-cert-card__icon--gold"><i class="fas {{ $pillar['icon'] }}"></i></div>
                <h3>{{ $pillar['title'] }}</h3>
                <p>{{ $pillar['desc'] }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section class="m2g-pub-sub-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-sub-final__box">
            <h2>{{ __('public.services_cta_title') }}</h2>
            <p>{{ $pub('services_cta_text') }}</p>
            <div class="m2g-pub-sub-final__actions">
                <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--yellow"><i class="fas fa-envelope"></i> {{ __('public.contact_us') }}</a>
                <a href="{{ route('public.services.index') }}" class="m2g-pub-btn m2g-pub-btn--ghost-light"><i class="fas fa-concierge-bell"></i> {{ __('public.services_page_title') }}</a>
            </div>
        </div>
    </div>
</section>

</main>

@include('landing.m2g.footer')
@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
</body>
</html>
