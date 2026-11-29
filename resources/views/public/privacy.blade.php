@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $pub = fn (string $key) => str_replace(':brand', $brand, __('public.'.$key));
    $privacyIcons = ['database', 'file-lines', 'lock', 'share-nodes', 'user-check', 'cookie-bite', 'arrows-rotate'];
    $legal = $legal ?? \App\Support\PublicLegalInfo::payload();
    $retention = $legal['retention'] ?? [];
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
    <title>{{ __('public.privacy_page_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ $pub('legal_privacy_meta') }}">
    <meta name="keywords" content="{{ $pub('legal_privacy_keywords') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/privacy') }}">
    <meta property="og:title" content="{{ __('public.privacy_page_title') }} — {{ $brand }}">
    <meta property="og:description" content="{{ $pub('legal_privacy_meta') }}">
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
                    <span>{{ __('public.privacy_page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-shield-halved"></i> {{ __('public.privacy_page_title') }}</span>
                <h1 class="m2g-pub-sub-hero__title">
                    {{ __('public.privacy_short') }}
                    <span class="hl">{{ $brand }}</span>
                </h1>
                <p class="m2g-pub-sub-hero__sub">{{ $pub('legal_privacy_hero_sub') }}</p>
                <div class="m2g-pub-sub-hero__actions">
                    <a href="mailto:{{ $legal['privacy_email'] }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                        <i class="fas fa-envelope"></i> {{ $legal['privacy_email'] }}
                    </a>
                    <a href="{{ route('public.terms') }}" class="m2g-pub-btn m2g-pub-btn--white-outline">
                        <i class="fas fa-file-contract"></i> {{ __('public.terms_page_title') }}
                    </a>
                </div>
            </div>
            <svg class="m2g-pub-sub-hero__illus" viewBox="0 0 160 160" fill="none" aria-hidden="true">
                <circle cx="80" cy="80" r="68" stroke="rgba(255,255,255,0.15)" stroke-width="2"/>
                <path d="M80 28 L120 48 V88 C120 108 102 124 80 132 C58 124 40 108 40 88 V48 Z" fill="rgba(255,255,255,0.1)" stroke="rgba(255,255,255,0.35)" stroke-width="1.5"/>
                <path d="M68 82 L76 90 L94 70" stroke="#FBBF24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="120" cy="44" r="6" fill="rgba(251,191,36,0.6)"/>
                <circle cx="44" cy="108" r="5" fill="rgba(255,255,255,0.3)"/>
            </svg>
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-legal-intro m2g-pub-reveal">
            <span class="m2g-pub-legal-intro__icon"><i class="fas fa-lock"></i></span>
            <p>{!! nl2br(e($pub('legal_privacy_intro'))) !!}</p>
        </div>
    </div>
</section>

<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-privacy-controller m2g-pub-reveal">
            <h2 class="m2g-pub-privacy-controller__title"><i class="fas fa-building"></i> {{ __('public.legal_privacy_controller_title') }}</h2>
            <dl class="m2g-pub-privacy-controller__grid">
                <div>
                    <dt>{{ __('public.legal_privacy_controller_entity') }}</dt>
                    <dd>{{ $legal['entity_name'] }} <span class="muted">({{ $legal['entity_name_en'] }})</span></dd>
                </div>
                <div>
                    <dt>{{ __('public.legal_privacy_controller_jurisdiction') }}</dt>
                    <dd>{{ $legal['jurisdiction'] }}<br><span class="muted">{{ $legal['law_framework'] }}</span></dd>
                </div>
                <div>
                    <dt>{{ __('public.legal_privacy_controller_privacy_email') }}</dt>
                    <dd><a href="mailto:{{ $legal['privacy_email'] }}">{{ $legal['privacy_email'] }}</a></dd>
                </div>
                <div>
                    <dt>{{ __('public.legal_privacy_controller_general_email') }}</dt>
                    <dd><a href="mailto:{{ $legal['official_email'] }}">{{ $legal['official_email'] }}</a></dd>
                </div>
                @if($legal['address'] !== '')
                <div class="is-wide">
                    <dt>{{ __('public.legal_privacy_controller_address') }}</dt>
                    <dd>{{ $legal['address'] }}</dd>
                </div>
                @endif
            </dl>

            <h3 class="m2g-pub-privacy-controller__subtitle">{{ __('public.legal_privacy_retention_title') }}</h3>
            <ul class="m2g-pub-privacy-retention">
                <li><strong>{{ __('public.legal_privacy_retention_account') }}:</strong> {{ $retention['account_active'] ?? '—' }}</li>
                <li><strong>{{ __('public.legal_privacy_retention_after_close') }}:</strong> {{ $retention['account_after_closure'] ?? '—' }}</li>
                <li><strong>{{ __('public.legal_privacy_retention_payment') }}:</strong> {{ $retention['payment_records'] ?? '—' }}</li>
                <li><strong>{{ __('public.legal_privacy_retention_logs') }}:</strong> {{ $retention['server_logs_ip'] ?? '—' }}</li>
                <li><strong>{{ __('public.legal_privacy_retention_support') }}:</strong> {{ $retention['support_messages'] ?? '—' }}</li>
            </ul>

            <div class="m2g-pub-privacy-deletion">
                <h3><i class="fas fa-user-slash"></i> {{ __('public.legal_privacy_deletion_title') }}</h3>
                <p>{{ $pub('legal_privacy_deletion_body') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:32px">
            <h2 class="m2g-pub-head__title">{{ __('public.privacy_page_title') }}</h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $pub('legal_privacy_hero_sub') }}</p>
        </div>
        <div class="m2g-pub-legal-grid">
            @foreach(range(1, 7) as $i)
            <article class="m2g-pub-legal-card m2g-pub-reveal @if($i === 7) is-wide @endif">
                <div class="m2g-pub-legal-card__head">
                    <span class="m2g-pub-legal-card__icon @if($i % 2 === 0) m2g-pub-legal-card__icon--gold @endif">
                        <i class="fas fa-{{ $privacyIcons[$i - 1] }}"></i>
                    </span>
                    <h2>{{ __('public.legal_privacy_s'.$i.'_title') }}</h2>
                </div>
                <p>{!! nl2br(e($pub('legal_privacy_s'.$i.'_body'))) !!}</p>
            </article>
            @endforeach
        </div>
        <div class="m2g-pub-legal-links m2g-pub-reveal">
            <a href="{{ route('public.terms') }}"><i class="fas fa-file-contract"></i> {{ __('public.terms_page_title') }}</a>
            <a href="{{ route('public.faq') }}"><i class="fas fa-circle-question"></i> {{ __('public.faq_page_title') }}</a>
            <a href="{{ route('public.contact') }}"><i class="fas fa-headset"></i> {{ __('public.contact_page_title') }}</a>
        </div>
    </div>
</section>

<section class="m2g-pub-sub-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-sub-final__box">
            <h2>{{ __('public.legal_privacy_cta_title') }}</h2>
            <p>{{ $pub('legal_privacy_cta_desc') }}</p>
            <div class="m2g-pub-sub-final__actions">
                <a href="mailto:{{ $legal['privacy_email'] }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                    <i class="fas fa-envelope"></i> {{ $legal['privacy_email'] }}
                </a>
                <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--ghost-light">
                    <i class="fas fa-paper-plane"></i> {{ __('public.contact_page_title') }}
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
