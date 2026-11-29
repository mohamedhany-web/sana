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
    <title>{{ $media->title }} — {{ __('public.media_page_title') }} | {{ $brand }}</title>
    <meta name="description" content="{{ Str::limit(strip_tags($media->excerpt ?? $media->description ?? $media->title), 160) }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ route('public.media.show', $media) }}">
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
                    <a href="{{ route('public.media.index') }}">{{ __('public.media_page_title') }}</a>
                    <i class="fas fa-chevron-left" style="font-size:10px;opacity:.5"></i>
                    <span>{{ Str::limit($media->title, 48) }}</span>
                </nav>
                <h1 class="m2g-pub-sub-hero__title" style="font-size:clamp(1.4rem,3.5vw,2rem)">{{ $media->title }}</h1>
                <p class="m2g-pub-sub-hero__sub">
                    <i class="fas fa-eye"></i> {{ $media->views_count }}
                    ·
                    <i class="fas fa-calendar"></i> {{ $media->created_at->format('Y-m-d') }}
                </p>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <a href="{{ route('public.media.index') }}" class="m2g-pub-btn m2g-pub-btn--outline-purple m2g-pub-reveal" style="margin-bottom:20px">
            <i class="fas fa-arrow-right"></i> {{ __('public.back_to_gallery') }}
        </a>

        <article class="m2g-pub-cert-card m2g-pub-reveal" style="text-align:start;max-width:960px;margin-inline:auto">
            @if($media->description)
                <p style="margin:0 0 20px;color:var(--muted);line-height:1.75;font-weight:600">{{ $media->description }}</p>
            @endif

            @if($media->type === 'image')
                <img src="{{ public_storage_url($media->file_path) }}" alt="{{ $media->title }}" style="width:100%;border-radius:16px">
            @elseif($media->type === 'video')
                <video controls style="width:100%;border-radius:16px" playsinline>
                    <source src="{{ public_storage_url($media->file_path) }}" type="{{ $media->mime_type }}">
                    {{ __('public.video_unsupported') }}
                </video>
            @else
                <div class="m2g-pub-sub-empty" style="margin-bottom:16px">
                    <div class="m2g-pub-sub-empty__icon"><i class="fas fa-file-alt"></i></div>
                    <p>{{ $media->file_name }}</p>
                    <a href="{{ public_storage_url($media->file_path) }}" download class="m2g-pub-btn m2g-pub-btn--yellow" style="margin-top:12px">
                        <i class="fas fa-download"></i> {{ $media->file_name }}
                    </a>
                </div>
            @endif

            @if($media->file_size_formatted)
                <p style="margin:16px 0 0;font-size:.82rem;color:var(--muted);font-weight:700">
                    <i class="fas fa-file"></i> {{ $media->file_size_formatted }}
                </p>
            @endif
        </article>
    </div>
</section>

</main>

@include('landing.m2g.footer')
@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
</body>
</html>
