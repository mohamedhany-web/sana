@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ __('public.testimonials_page_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ __('public.home_testimonials_sub') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/testimonials') }}">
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
                    <span>{{ __('public.testimonials_page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-quote-right"></i> {{ __('public.testimonials_page_title') }}</span>
                <h1 class="m2g-pub-sub-hero__title">{{ __('public.home_testimonials_heading') }}</h1>
                <p class="m2g-pub-sub-hero__sub">{{ __('public.home_testimonials_sub') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        @if($testimonials->isEmpty())
            <div class="m2g-pub-sub-empty m2g-pub-reveal">
                <div class="m2g-pub-sub-empty__icon"><i class="fas fa-comment-dots"></i></div>
                <p>{{ __('public.home_testimonials_empty') }}</p>
            </div>
        @else
            <div class="m2g-pub-reveal" style="display:grid;gap:20px;grid-template-columns:repeat(auto-fill,minmax(280px,1fr))">
                @foreach($testimonials as $t)
                    @include('partials.home-testimonial-card', ['t' => $t, 'fluid' => true])
                @endforeach
            </div>
        @endif
    </div>
</section>

</main>

@include('landing.m2g.footer')
@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
<style>
:root { --edu-primary: var(--ink, #2A1050); }
</style>
</body>
</html>
