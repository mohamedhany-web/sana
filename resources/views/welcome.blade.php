@php
    $brand = config('app.name');
    $homeMetaTitle = str_replace(':brand', $brand, __('public.home_meta_title'));
    $homeMetaDesc = str_replace(':brand', $brand, __('public.home_meta_description'));
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ $homeMetaTitle }}</title>
    <meta name="description" content="{{ $homeMetaDesc }}">
    <meta name="theme-color" content="#2A1050">
    @include('partials.favicon-links')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @include('partials.rtl-base')
    <script>document.documentElement.classList.add('m2g-js');</script>
    @include('landing.m2g.theme')
    @include('landing.m2g.home-theme')
</head>
<body class="m2g-pub-home m2g-home m2g-v2">

<div id="m2g-pub-scroll-progress"></div>
@include('landing.m2g.navbar')

<main>
    @include('landing.m2g.sections.home-hero')
    @include('landing.m2g.sections.home-how')
    @include('landing.m2g.sections.home-discover')
    @include('landing.m2g.sections.home-teachers')
    @include('landing.m2g.sections.home-cta')
    @include('landing.m2g.sections.home-testimonials')
</main>

@include('landing.m2g.footer')

@if(isset($popupAd) && $popupAd)
    @include('partials.popup-ad', ['ad' => $popupAd])
@endif

@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
</body>
</html>
