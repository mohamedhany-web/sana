@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
    $currentType = request('type', '');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ __('public.media_page_title') }} ? {{ $brand }}</title>
    <meta name="description" content="{{ __('public.media_page_title') }} ? {{ $brand }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/gallery') }}">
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
                    <span>{{ __('public.media_page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-images"></i> {{ __('public.media_page_title') }}</span>
                <h1 class="m2g-pub-sub-hero__title">{{ __('public.media_page_title') }}</h1>
                <p class="m2g-pub-sub-hero__sub">{{ __('m2g_about.stories.sub') }}</p>
                <div class="m2g-pub-sub-hero__stats">
                    <div class="m2g-pub-sub-hero__stat"><strong>{{ $stats['images'] ?? 0 }}</strong><span><i class="fas fa-image"></i></span></div>
                    <div class="m2g-pub-sub-hero__stat"><strong>{{ $stats['videos'] ?? 0 }}</strong><span><i class="fas fa-video"></i></span></div>
                    <div class="m2g-pub-sub-hero__stat"><strong>{{ $stats['documents'] ?? 0 }}</strong><span><i class="fas fa-file"></i></span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <form method="GET" class="m2g-pub-sub-toolbar m2g-pub-reveal" style="margin-bottom:24px">
            <label class="m2g-pub-sub-search" style="flex:1">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('public.search_btn') }}?">
                <i class="fas fa-search"></i>
            </label>
            <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
                <select name="type" class="m2g-pub-sub-search" style="position:relative;flex:0 0 auto;min-width:140px">
                    <option value="">{{ __('public.filter_all') }}</option>
                    <option value="image" @selected($currentType === 'image')>image</option>
                    <option value="video" @selected($currentType === 'video')>video</option>
                    <option value="document" @selected($currentType === 'document')>document</option>
                </select>
                <select name="category" class="m2g-pub-sub-search" style="flex:0 0 auto;min-width:140px">
                    <option value="">{{ __('public.filter_category') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <button type="submit" class="m2g-pub-btn m2g-pub-btn--yellow"><i class="fas fa-filter"></i> {{ __('public.search_btn') }}</button>
            </div>
        </form>

        @if($media->isEmpty())
            <div class="m2g-pub-sub-empty m2g-pub-reveal">
                <div class="m2g-pub-sub-empty__icon"><i class="fas fa-image"></i></div>
                <p>{{ __('m2g_about.instructors.empty') }}</p>
            </div>
        @else
            <div class="m2g-pub-inst-grid m2g-pub-reveal">
                @foreach($media as $item)
                    <a href="{{ route('public.media.show', $item) }}" class="m2g-pub-inst-card" style="text-decoration:none">
                        <div class="m2g-pub-inst-card__photo">
                            @if($item->type === 'image')
                                <img src="{{ public_storage_url($item->file_path) }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                            @elseif($item->type === 'video')
                                @if($item->thumbnail_path)
                                    <img src="{{ public_storage_url($item->thumbnail_path) }}" alt="{{ $item->title }}" loading="lazy">
                                @else
                                    <span class="av"><i class="fas fa-play"></i></span>
                                @endif
                            @else
                                <span class="av"><i class="fas fa-file-alt"></i></span>
                            @endif
                        </div>
                        <div class="m2g-pub-inst-card__body">
                            <strong>{{ $item->title }}</strong>
                            <p class="m2g-pub-inst-card__exp"><i class="fas fa-eye"></i> {{ $item->views_count }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div style="margin-top:28px">{{ $media->links() }}</div>
        @endif
    </div>
</section>

</main>

@include('landing.m2g.footer')
@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
</body>
</html>
