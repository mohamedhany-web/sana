@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $pub = fn (string $key) => str_replace(':brand', $brand, __('public.'.$key));
    $servicesSub = $pub('services_subtitle');
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
    $serviceIcons = ['fa-layer-group', 'fa-chalkboard-user', 'fa-users', 'fa-handshake', 'fa-video', 'fa-clipboard-list'];
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ __('public.services_page_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ $servicesSub }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/services') }}">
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
                    <span>{{ __('public.services_page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-concierge-bell"></i> {{ __('public.services_quality_hint') }}</span>
                <h1 class="m2g-pub-sub-hero__title">{{ __('public.services_heading') }}</h1>
                <p class="m2g-pub-sub-hero__sub">{{ $servicesSub }}</p>
                <div class="m2g-pub-sub-hero__actions">
                    <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                        <i class="fas fa-envelope"></i> {{ __('public.contact_us') }}
                    </a>
                    @if($services->count() > 0)
                        <span class="m2g-pub-sub-hero__stat" style="display:inline-flex;align-items:center;gap:8px;padding:10px 14px">
                            <strong>{{ $services->count() }}</strong>
                            <span>{{ __('public.services_count_label') }}</span>
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        @if($services->count() > 0)
            <div class="m2g-pub-cert-grid m2g-pub-reveal" style="grid-template-columns:repeat(auto-fill,minmax(260px,1fr))">
                @foreach($services as $idx => $service)
                    <a href="{{ route('public.services.show', $service) }}" class="m2g-pub-cert-card" style="text-align:start;text-decoration:none;color:inherit">
                        <div class="m2g-pub-cert-card__icon" style="margin-inline:0"><i class="fas {{ $serviceIcons[$idx % count($serviceIcons)] }}"></i></div>
                        <h3>{{ $service->name }}</h3>
                        <p>{{ Str::limit(strip_tags($service->summary ?: $service->body), 120) }}</p>
                        <span class="m2g-pub-inst-card__link">{{ __('public.services_read_more') }} <i class="fas fa-arrow-left"></i></span>
                    </a>
                @endforeach
            </div>
            <div class="m2g-pub-reveal" style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-top:32px">
                <a href="{{ route('public.courses') }}" class="m2g-pub-btn m2g-pub-btn--outline-purple"><i class="fas fa-book-open"></i> {{ __('public.browse_courses') }}</a>
                <a href="{{ route('public.pricing') }}" class="m2g-pub-btn m2g-pub-btn--yellow"><i class="fas fa-layer-group"></i> {{ $tr('platform.cta_services') }}</a>
            </div>
        @else
            <div class="m2g-pub-sub-empty m2g-pub-reveal">
                <div class="m2g-pub-sub-empty__icon"><i class="fas fa-concierge-bell"></i></div>
                <h2 style="margin:0 0 8px;font-size:1.1rem">{{ __('public.services_empty_title') }}</h2>
                <p>{{ __('public.services_empty_desc') }}</p>
                <a href="{{ route('home') }}" class="m2g-pub-btn m2g-pub-btn--yellow" style="margin-top:16px"><i class="fas fa-home"></i> {{ $tr('nav.home') }}</a>
            </div>
        @endif
    </div>
</section>

<section class="m2g-pub-sub-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-sub-final__box">
            <h2>{{ __('public.services_cta_title') }}</h2>
            <p>{{ $pub('services_cta_text') }}</p>
            <div class="m2g-pub-sub-final__actions">
                <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--yellow"><i class="fas fa-paper-plane"></i> {{ __('public.contact_us') }}</a>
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
