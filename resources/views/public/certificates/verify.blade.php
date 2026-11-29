@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $pub = fn (string $key) => str_replace(':brand', $brand, __('public.'.$key));
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ __('public.certificates_verify_cta') }} — {{ $brand }}</title>
    <meta name="description" content="{{ $pub('certificates_panel_desc') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/certificates/verify') }}">
    @include('partials.favicon-links')
    @include('partials.seo-jsonld', ['jsonldType' => 'website'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @include('partials.rtl-base')
    @include('landing.m2g.theme')
    @include('landing.m2g.courses-catalog-theme')
    @include('landing.m2g.subpages-theme')
    @include('components.certificate-styles')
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
                    <a href="{{ route('public.certificates') }}">{{ __('public.certificates_page_title') }}</a>
                    <i class="fas fa-chevron-left" style="font-size:10px;opacity:.5"></i>
                    <span>{{ __('public.certificates_verify_cta') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-shield-halved"></i> {{ __('public.certificates_panel_title') }}</span>
                <h1 class="m2g-pub-sub-hero__title">{{ __('public.certificates_verify_cta') }}</h1>
                <p class="m2g-pub-sub-hero__sub">{{ $pub('certificates_panel_desc') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-cert-verify-box m2g-pub-reveal">
            <form method="GET" action="{{ route('public.certificates.verify') }}" class="m2g-pub-sub-toolbar" style="gap:12px;margin:0">
                <label class="m2g-pub-sub-search" style="flex:1;margin:0">
                    <input type="text" name="code" value="{{ request('code') }}" required
                           placeholder="{{ $pub('certificates_panel_desc') }}">
                    <i class="fas fa-hashtag"></i>
                </label>
                <button type="submit" class="m2g-pub-btn m2g-pub-btn--yellow">
                    <i class="fas fa-search"></i> {{ __('public.search_btn') }}
                </button>
            </form>
        </div>

        @if(isset($certificate))
            @if($certificate && ($isValid ?? true))
                <article class="m2g-pub-cert-card m2g-pub-reveal" style="margin-top:24px;text-align:start;border:2px solid #059669">
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
                        <span class="m2g-pub-cert-card__icon" style="margin:0;width:48px;height:48px"><i class="fas fa-check-circle"></i></span>
                        <div>
                            <h2 style="margin:0;font-size:1.2rem">{{ __('public.certificates_type_completion_title') }}</h2>
                            <p style="margin:4px 0 0;color:var(--muted);font-weight:600">{{ __('public.digital_certificate_verifiable') }}</p>
                        </div>
                    </div>

                    <div style="display:grid;gap:20px;margin-bottom:24px">
                        <div style="display:grid;gap:16px;grid-template-columns:repeat(auto-fit,minmax(240px,1fr))">
                            <div>
                                <h3 style="font-size:.95rem;margin:0 0 10px">{{ __('auth.name') }}</h3>
                                <p style="margin:0;font-weight:800">{{ $certificate->user->name ?? '—' }}</p>
                            </div>
                            <div>
                                <h3 style="font-size:.95rem;margin:0 0 10px">{{ __('public.certificates_page_title') }}</h3>
                                <p style="margin:0;font-weight:800;font-family:monospace">{{ $certificate->certificate_number }}</p>
                                @if($certificate->serial_number)
                                    <p style="margin:8px 0 0;font-weight:700;font-family:monospace;font-size:.85rem">{{ $certificate->serial_number }}</p>
                                @endif
                            </div>
                            <div>
                                <p style="margin:0;color:var(--muted);font-weight:700;font-size:.85rem">
                                    {{ $certificate->issued_at ? $certificate->issued_at->format('Y-m-d') : '—' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="certificate-container">
                        @include('components.certificate-templates', [
                            'certificate' => $certificate,
                            'template' => $certificate->template ?? 'classic'
                        ])
                    </div>
                </article>
            @else
                <div class="m2g-pub-sub-empty m2g-pub-reveal" style="margin-top:24px;border-color:#FECACA;background:#FEF2F2">
                    <div class="m2g-pub-sub-empty__icon" style="background:#FEE2E2;color:#B91C1C"><i class="fas fa-times-circle"></i></div>
                    <p>{{ $error ?? __('public.no_results_hint') }}</p>
                </div>
            @endif
        @elseif(isset($error))
            <div class="m2g-pub-sub-empty m2g-pub-reveal" style="margin-top:24px;border-color:#FDE68A;background:#FFFBEB">
                <div class="m2g-pub-sub-empty__icon" style="background:#FEF3C7;color:#92400E"><i class="fas fa-exclamation-triangle"></i></div>
                <p>{{ $error }}</p>
            </div>
        @endif
    </div>
</section>

</main>

@include('landing.m2g.footer')
@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
</body>
</html>
