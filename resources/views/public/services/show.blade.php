@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $pub = fn (string $key) => str_replace(':brand', $brand, __('public.'.$key));
    $hasImage = (bool) $siteService->publicImageUrl();
    $bodyParagraphs = collect(preg_split('/\r\n|\r|\n/', trim((string) $siteService->body)))->filter();
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ $siteService->name }} — {{ __('public.services_page_title') }} | {{ $brand }}</title>
    <meta name="description" content="{{ Str::limit(strip_tags($siteService->summary ?: $siteService->body), 160) }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ route('public.services.show', $siteService) }}">
    @if($hasImage)
        <meta property="og:image" content="{{ $siteService->publicImageUrl() }}">
    @endif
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
                    <a href="{{ route('public.services.index') }}">{{ __('public.services_page_title') }}</a>
                    <i class="fas fa-chevron-left" style="font-size:10px;opacity:.5"></i>
                    <span>{{ Str::limit($siteService->name, 56) }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-concierge-bell"></i> {{ __('public.services_page_title') }}</span>
                <h1 class="m2g-pub-sub-hero__title">{{ $siteService->name }}</h1>
                @if($siteService->summary)
                    <p class="m2g-pub-sub-hero__sub">{{ $siteService->summary }}</p>
                @endif
                <div class="m2g-pub-sub-hero__actions">
                    <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                        <i class="fas fa-envelope"></i> {{ __('public.contact_us') }}
                    </a>
                    <a href="{{ route('public.services.index') }}" class="m2g-pub-btn m2g-pub-btn--white-outline">
                        <i class="fas fa-arrow-right"></i> {{ __('public.services_back_to_list') }}
                    </a>
                </div>
            </div>
            @if($hasImage)
            <div class="m2g-pub-sub-hero__illus" style="width:min(280px,100%);border-radius:20px;overflow:hidden">
                <img src="{{ $siteService->publicImageUrl() }}" alt="" style="width:100%;height:auto;display:block">
            </div>
            @endif
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-reveal m2g-pub-service-layout" style="display:grid;gap:28px;grid-template-columns:1fr;max-width:1100px;margin-inline:auto">
            <div class="m2g-pub-cert-card" style="text-align:start;max-width:820px">
                <h2 style="margin:0 0 16px;font-size:1.05rem;display:flex;align-items:center;gap:8px">
                    <i class="fas fa-align-right" style="color:var(--teal)"></i> {{ __('public.services_read_more') }}
                </h2>
                <div style="font-size:.92rem;line-height:1.85;color:var(--muted);font-weight:600">
                    @if($bodyParagraphs->isNotEmpty())
                        @foreach($bodyParagraphs as $para)
                            <p style="margin:0 0 14px">{{ $para }}</p>
                        @endforeach
                    @else
                        <p>{{ __('public.services_empty_desc') }}</p>
                    @endif
                </div>
            </div>

            <aside class="m2g-pub-cert-verify-box" style="max-width:420px">
                <p style="margin:0 0 6px;font-size:.72rem;font-weight:800;opacity:.85;text-transform:uppercase">{{ __('public.services_cta_badge') }}</p>
                <h2 style="margin:0 0 10px;font-size:1.15rem">{{ __('public.services_cta_title') }}</h2>
                <p style="margin:0 0 18px;font-weight:600;line-height:1.7;font-size:.88rem">{{ $pub('services_cta_text') }}</p>
                <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--yellow" style="width:100%;justify-content:center">
                    <i class="fas fa-paper-plane"></i> {{ __('public.contact_us') }}
                </a>
                <a href="{{ route('public.pricing') }}" class="m2g-pub-btn m2g-pub-btn--outline-purple" style="width:100%;justify-content:center;margin-top:10px">
                    <i class="fas fa-layer-group"></i> {{ $tr('platform.cta_services') }}
                </a>
            </aside>
        </div>
    </div>
</section>

@if($others->count() > 0)
<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-reveal" style="margin-bottom:24px">
            <h2 class="m2g-pub-head__title">{{ __('public.services_more_title') }}</h2>
        </div>
        <div class="m2g-pub-cert-grid m2g-pub-reveal">
            @foreach($others as $o)
                <a href="{{ route('public.services.show', $o) }}" class="m2g-pub-cert-card" style="text-decoration:none;color:inherit;text-align:start">
                    <h3 style="font-size:1rem">{{ $o->name }}</h3>
                    <p>{{ Str::limit(strip_tags($o->summary ?: $o->body), 88) }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

</main>

@include('landing.m2g.footer')
@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
<style>
@media (min-width: 992px) {
    .m2g-pub-service-layout { grid-template-columns: 1fr 320px !important; align-items: start; }
}
</style>
</body>
</html>
