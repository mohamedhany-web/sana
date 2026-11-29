@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $timeline = __('m2g_about.timeline');
    $metrics = __('m2g_about.metrics');
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ __('public.events_page_title') }} ? {{ $brand }}</title>
    <meta name="description" content="{{ $metrics['launch_sub'] }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/events') }}">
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
                    <span>{{ __('public.events_page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-calendar-days"></i> {{ $metrics['launch_title'] }}</span>
                <h1 class="m2g-pub-sub-hero__title">
                    {{ __('public.events_page_title') }}
                    <span class="hl">{{ $brand }}</span>
                </h1>
                <p class="m2g-pub-sub-hero__sub">{{ str_replace(':brand', $brand, $metrics['launch_sub']) }}</p>
                <div class="m2g-pub-sub-hero__actions">
                    <a href="{{ route('public.pricing') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                        <i class="fas fa-layer-group"></i> {{ $tr('platform.cta_services') }}
                    </a>
                    <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--white-outline">
                        <i class="fas fa-envelope"></i> {{ __('public.contact_page_title') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:32px">
            <h2 class="m2g-pub-head__title">{{ __('m2g_about.story.eyebrow') }}</h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ __('m2g_about.story.vision') }}</p>
        </div>
        <div class="m2g-pub-cert-steps m2g-pub-reveal">
            @foreach($timeline as $item)
            <article class="m2g-pub-cert-step">
                <span class="m2g-pub-cert-step__num">{{ $loop->iteration }}</span>
                <span class="m2g-pub-cert-step__icon"><i class="fas fa-calendar-check"></i></span>
                <strong>{{ $item['title'] }}</strong>
                <p><span style="color:var(--teal);font-weight:800">{{ $item['year'] }}</span> ? {{ $item['desc'] }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section class="m2g-pub-sub-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-sub-final__box">
            <h2>{{ __('public.how_it_works_packages_title') }}</h2>
            <p>{{ __('public.how_it_works_packages_desc') }}</p>
            <div class="m2g-pub-sub-final__actions">
                <a href="{{ route('public.how_it_works') }}" class="m2g-pub-btn m2g-pub-btn--yellow"><i class="fas fa-route"></i> {{ __('public.how_it_works_page_title') }}</a>
                <a href="{{ route('public.faq') }}" class="m2g-pub-btn m2g-pub-btn--ghost-light"><i class="fas fa-circle-question"></i> {{ __('public.faq_page_title') }}</a>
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
