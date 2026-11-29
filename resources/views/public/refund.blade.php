@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $pub = fn (string $key) => str_replace(':brand', $brand, __('public.'.$key));
    $refundIcons = ['list-check', 'scale-balanced', 'paper-plane', 'clock'];
@endphp
<!DOCTYPE html>
@php
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
@endphp
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ __('public.legal_refund_page_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ $pub('legal_refund_meta') }}">
    <meta name="theme-color" content="#5B21B6">
    <link rel="canonical" href="{{ url('/refund') }}">
    @include('partials.favicon-links')
    @include('partials.seo-jsonld', ['jsonldType' => 'website'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@800;900&family=Tajawal:wght@500;700;800&display=swap" rel="stylesheet">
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
                <nav class="m2g-pub-sub-hero__breadcrumb" aria-label="???? ??????">
                    <a href="{{ route('home') }}">{{ $tr('nav.home') }}</a>
                    <i class="fas fa-chevron-left" style="font-size:10px;opacity:.5"></i>
                    <a href="{{ route('public.terms') }}">{{ __('public.terms_page_title') }}</a>
                    <i class="fas fa-chevron-left" style="font-size:10px;opacity:.5"></i>
                    <span>{{ __('public.legal_refund_page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-rotate-left"></i> {{ __('public.legal_refund_page_title') }}</span>
                <h1 class="m2g-pub-sub-hero__title">
                    {{ __('public.legal_refund_page_title') }}
                    <span class="hl">{{ $brand }}</span>
                </h1>
                <p class="m2g-pub-sub-hero__sub">{{ $pub('legal_refund_hero_sub') }}</p>
                <div class="m2g-pub-sub-hero__actions">
                    <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                        <i class="fas fa-envelope"></i> {{ __('public.contact_page_title') }}
                    </a>
                    <a href="{{ route('public.terms') }}" class="m2g-pub-btn m2g-pub-btn--white-outline">
                        <i class="fas fa-file-contract"></i> {{ __('public.terms_page_title') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-legal-intro m2g-pub-reveal">
            <span class="m2g-pub-legal-intro__icon"><i class="fas fa-rotate-left"></i></span>
            <p>{!! nl2br(e($pub('legal_refund_intro'))) !!}</p>
        </div>
    </div>
</section>

<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-legal-grid">
            @foreach(range(1, 4) as $i)
            <article class="m2g-pub-legal-card m2g-pub-reveal @if($i === 4) is-wide @endif">
                <div class="m2g-pub-legal-card__head">
                    <span class="m2g-pub-legal-card__icon @if($i % 2 === 0) m2g-pub-legal-card__icon--gold @endif">
                        <i class="fas fa-{{ $refundIcons[$i - 1] }}"></i>
                    </span>
                    <h2>{{ __('public.legal_refund_s'.$i.'_title') }}</h2>
                </div>
                <p>{!! nl2br(e($pub('legal_refund_s'.$i.'_body'))) !!}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section class="m2g-pub-sub-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-sub-final__box">
            <h2>{{ __('public.legal_cta_title') }}</h2>
            <p>{{ __('public.legal_cta_desc') }}</p>
            <div class="m2g-pub-sub-final__actions">
                <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                    <i class="fas fa-paper-plane"></i> {{ __('public.contact_page_title') }}
                </a>
                <a href="{{ route('public.terms') }}" class="m2g-pub-btn m2g-pub-btn--ghost-light">
                    <i class="fas fa-file-contract"></i> {{ __('public.terms_page_title') }}
                </a>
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
