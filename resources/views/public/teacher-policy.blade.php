@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $tp = fn (string $key) => __('teacher_policy.'.$key);
    $sections = $tp('sections');
    $relatedLinks = [
        ['route' => 'tutor.apply', 'icon' => 'chalkboard-teacher', 'label' => __('teacher_policy.cta_apply'), 'external' => false],
        ['route' => 'public.terms', 'icon' => 'file-contract', 'label' => __('public.terms_page_title'), 'external' => false],
        ['route' => 'public.privacy', 'icon' => 'shield-halved', 'label' => __('public.privacy_page_title'), 'external' => false],
        ['route' => 'public.contact', 'icon' => 'envelope', 'label' => __('public.contact_page_title'), 'external' => false],
    ];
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
    <title>{{ $tp('page_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ $tp('meta_description') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/tutor/policy') }}">
    <meta property="og:title" content="{{ $tp('page_title') }} — {{ $brand }}">
    <meta property="og:description" content="{{ $tp('meta_description') }}">
    @include('partials.favicon-links')
    @include('partials.seo-jsonld', ['jsonldType' => 'website'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @include('partials.rtl-base')
    @include('landing.m2g.theme')
    @include('landing.m2g.courses-catalog-theme')
    @include('landing.m2g.subpages-theme')
</head>
<body class="m2g-sub m2g-pub-home m2g-pub-courses-page m2g-pub-teacher-policy-page">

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
                    <a href="{{ route('tutor.apply') }}">{{ $tp('cta_apply') }}</a>
                    <i class="fas fa-chevron-left" style="font-size:10px;opacity:.5"></i>
                    <span>{{ $tp('page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-chalkboard-teacher"></i> {{ $tp('page_title') }}</span>
                <h1 class="m2g-pub-sub-hero__title">
                    {{ $tp('page_subtitle') }}
                    <span class="hl">{{ $brand }}</span>
                </h1>
                <p class="m2g-pub-sub-hero__sub">{{ $tp('hero_sub') }}</p>
                <div class="m2g-pub-sub-hero__actions">
                    <a href="{{ route('tutor.apply') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                        <i class="fas fa-file-signature"></i> {{ $tp('cta_apply') }}
                    </a>
                    <a href="{{ route('public.privacy') }}" class="m2g-pub-btn m2g-pub-btn--white-outline">
                        <i class="fas fa-shield-halved"></i> {{ __('public.privacy_page_title') }}
                    </a>
                </div>
            </div>
            <svg class="m2g-pub-sub-hero__illus" viewBox="0 0 160 160" fill="none" aria-hidden="true">
                <rect x="28" y="36" width="104" height="88" rx="14" fill="rgba(255,255,255,0.08)" stroke="rgba(255,255,255,0.35)" stroke-width="1.5"/>
                <path d="M44 60 H116 M44 76 H100 M44 92 H88" stroke="rgba(255,255,255,0.4)" stroke-width="2" stroke-linecap="round"/>
                <circle cx="80" cy="118" r="26" fill="rgba(251,191,36,0.3)" stroke="#FBBF24" stroke-width="1.5"/>
                <path d="M68 118 L76 126 L94 108" stroke="#92400E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="52" y="44" width="20" height="8" rx="4" fill="rgba(255,255,255,0.25)"/>
            </svg>
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-policy-applicant-notice m2g-pub-reveal">
            <i class="fas fa-info-circle"></i>
            <p>{{ $tp('applicant_notice') }}</p>
        </div>
        <div class="m2g-pub-legal-intro m2g-pub-reveal">
            <span class="m2g-pub-legal-intro__icon"><i class="fas fa-bullseye"></i></span>
            <div>
                <p>{{ $tp('intro') }}</p>
                <p style="margin-top:10px;font-weight:800;color:var(--p)">{{ $tp('intro_commit') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-policy-layout">
            <aside class="m2g-pub-policy-toc m2g-pub-reveal" aria-label="{{ __('public.policy_toc_title') }}">
                <strong><i class="fas fa-list-ul"></i> {{ __('public.policy_toc_title') }}</strong>
                <nav>
                    @foreach($sections as $section)
                    <a href="#{{ $section['id'] }}">{{ $section['title'] }}</a>
                    @endforeach
                    <a href="#digital">{{ $tp('digital_title') }}</a>
                </nav>
            </aside>

            <div class="m2g-pub-policy-main">
                <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:28px">
                    <h2 class="m2g-pub-head__title">{{ $tp('page_title') }}</h2>
                    <span class="m2g-pub-head__line"></span>
                    <p class="m2g-pub-head__sub">{{ $tp('page_subtitle') }}</p>
                </div>

                <div class="m2g-pub-legal-grid">
                    @foreach($sections as $i => $section)
                    <article id="{{ $section['id'] }}" class="m2g-pub-legal-card m2g-pub-reveal @if(!empty($section['wide'])) is-wide @endif">
                        <div class="m2g-pub-legal-card__head">
                            <span class="m2g-pub-legal-card__icon @if($i % 2 === 1) m2g-pub-legal-card__icon--gold @endif">
                                <i class="fas fa-{{ $section['icon'] }}"></i>
                            </span>
                            <h2>{{ $section['title'] }}</h2>
                        </div>
                        <p>{{ $section['body'] ?? '' }}</p>
                        @if(!empty($section['items']))
                        <ul class="m2g-pub-policy-list">
                            @foreach($section['items'] as $item)
                            <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                        @endif
                        @if(!empty($section['footer']))
                        <p class="m2g-pub-policy-footer-note">{{ $section['footer'] }}</p>
                        @endif
                    </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-policy-sign-grid m2g-pub-reveal">
            <article id="digital" class="m2g-pub-policy-digital">
                <h2><i class="fas fa-laptop"></i> {{ $tp('digital_title') }}</h2>
                <p>{{ $tp('digital_sub') }}</p>
                <ul class="m2g-pub-policy-checklist">
                    @foreach($tp('digital_items') as $item)
                    <li><i class="fas fa-check-circle"></i> {{ $item }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('tutor.apply') }}" class="m2g-pub-btn m2g-pub-btn--yellow" style="margin-top:18px;width:100%;justify-content:center">
                    <i class="fas fa-arrow-left"></i> {{ $tp('cta_apply') }}
                </a>
            </article>
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <details class="m2g-pub-policy-contract-extra m2g-pub-reveal">
            <summary>
                <span><i class="fas fa-file-signature"></i> {{ $tp('contract_extra_title') }}</span>
                <small>{{ $tp('contract_extra_sub') }}</small>
            </summary>
            <div class="m2g-pub-policy-contract-extra__body">
                <article id="annex" class="m2g-pub-legal-card is-wide m2g-pub-policy-annex">
                    <div class="m2g-pub-legal-card__head">
                        <span class="m2g-pub-legal-card__icon m2g-pub-legal-card__icon--gold"><i class="fas fa-file-contract"></i></span>
                        <h2>{{ $tp('annex_title') }}</h2>
                    </div>
                    <p>{{ $tp('annex_body') }}</p>
                </article>

                <article id="acknowledgment" class="m2g-pub-policy-sign">
                    <div class="m2g-pub-policy-sign__head">
                        <span><i class="fas fa-pen-fancy"></i></span>
                        <div>
                            <h2>{{ $tp('ack_title') }}</h2>
                            <p>{{ $tp('ack_body') }}</p>
                        </div>
                    </div>
                    <div class="m2g-pub-policy-sign__fields">
                        @foreach($tp('ack_fields') as $key => $label)
                        <div class="m2g-pub-policy-sign__field">
                            <label>{{ $label }}</label>
                            <span aria-hidden="true"></span>
                        </div>
                        @endforeach
                    </div>
                </article>

                <article id="references" class="m2g-pub-policy-refs">
                    <h2><i class="fas fa-book-open"></i> {{ $tp('refs_title') }}</h2>
                    <ol>
                        @foreach($tp('refs') as $ref)
                        <li>{{ $ref }}</li>
                        @endforeach
                    </ol>
                </article>
            </div>
        </details>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-legal-related m2g-pub-reveal">
            <div class="m2g-pub-head m2g-pub-head--center" style="margin-bottom:28px">
                <h2 class="m2g-pub-head__title">{{ __('public.policy_related_links') }}</h2>
                <span class="m2g-pub-head__line"></span>
            </div>
            <div class="m2g-pub-legal-related__grid">
                @foreach($relatedLinks as $link)
                <a href="{{ route($link['route']) }}" class="m2g-pub-legal-related-card">
                    <span class="m2g-pub-legal-related-card__icon"><i class="fas fa-{{ $link['icon'] }}"></i></span>
                    <strong>{{ $link['label'] }}</strong>
                    <span>{{ __('public.services_read_more') }} <i class="fas fa-arrow-left"></i></span>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-sub-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-sub-final__box">
            <h2>{{ $tp('cta_title') }}</h2>
            <p>{{ $tp('cta_sub') }}</p>
            <div class="m2g-pub-sub-final__actions">
                <a href="{{ route('tutor.apply') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                    <i class="fas fa-chalkboard-teacher"></i> {{ $tp('cta_apply') }}
                </a>
                <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--ghost-light">
                    <i class="fas fa-envelope"></i> {{ $tp('cta_contact') }}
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
