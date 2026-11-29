@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $defaultGrouped = collect($defaultFaqs ?? [])->groupBy('category');
    $hasDbFaqs = isset($faqs) && $faqs->isNotEmpty();
    $filterCategories = $hasDbFaqs
        ? ($categories ?? collect())
        : collect($defaultCategories ?? \App\Support\PlatformFaqDefaults::categories());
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
    <title>{{ __('public.faq_page_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ __('public.faq_meta_description', ['brand' => $brand]) }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/faq') }}">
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
                    <span>{{ __('public.faq_page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-circle-question"></i> {{ __('public.faq_hero_highlight') }}</span>
                <h1 class="m2g-pub-sub-hero__title">{{ __('public.faq_page_title') }}</h1>
                <p class="m2g-pub-sub-hero__sub">{{ __('public.faq_hero_sub') }}</p>
                <div class="m2g-pub-sub-hero__actions">
                    <a href="#faq-main" class="m2g-pub-btn m2g-pub-btn--yellow"><i class="fas fa-list"></i> {{ __('public.faq_filter_all') }}</a>
                    <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--white-outline"><i class="fas fa-envelope"></i> {{ __('public.contact_page_title') }}</a>
                </div>
            </div>
            <svg class="m2g-pub-sub-hero__illus" viewBox="0 0 160 160" fill="none" aria-hidden="true">
                <circle cx="80" cy="80" r="64" fill="rgba(255,255,255,0.08)" stroke="rgba(255,255,255,0.2)"/>
                <text x="80" y="92" text-anchor="middle" fill="#FBBF24" font-size="52" font-weight="900">?</text>
                <circle cx="120" cy="48" r="8" fill="rgba(255,255,255,0.35)"/>
                <circle cx="44" cy="112" r="6" fill="rgba(251,191,36,0.5)"/>
            </svg>
        </div>
    </div>
</section>

<section class="m2g-pub-section" id="faq-main">
    <div class="m2g-pub-container">
        <div class="m2g-pub-faq-layout m2g-pub-reveal">
            <aside class="m2g-pub-faq-sidebar">
                @if($filterCategories->isNotEmpty())
                <div class="m2g-pub-faq-filters">
                    <button type="button" class="m2g-pub-faq-filter is-active filter-btn-faq" data-category="all">{{ __('public.faq_filter_all') }}</button>
                    @foreach($filterCategories as $cat)
                    <button type="button" class="m2g-pub-faq-filter filter-btn-faq" data-category="{{ $cat }}">{{ $cat }}</button>
                    @endforeach
                </div>
                @endif
                <div class="m2g-pub-faq-side-panel">
                    <h4>{{ __('public.faq_quick_links') }}</h4>
                    <a href="{{ route('public.contact') }}"><i class="fas fa-paper-plane"></i> {{ __('public.contact_page_title') }}</a>
                    <a href="{{ route('public.help') }}"><i class="fas fa-book-open"></i> {{ __('public.help_page_title') }}</a>
                    <a href="{{ route('public.certificates') }}"><i class="fas fa-certificate"></i> {{ __('public.certificates_page_title') }}</a>
                    <a href="{{ route('public.pricing') }}"><i class="fas fa-tags"></i> {{ __('public.pricing_page_title') }}</a>
                </div>
            </aside>

            <div class="m2g-pub-faq-main">
                @if($filterCategories->isNotEmpty())
                <div class="m2g-pub-faq-filters m2g-pub-faq-filters--mobile">
                    <button type="button" class="m2g-pub-faq-filter is-active filter-btn-faq" data-category="all">{{ __('public.faq_filter_all') }}</button>
                    @foreach($filterCategories as $cat)
                    <button type="button" class="m2g-pub-faq-filter filter-btn-faq" data-category="{{ $cat }}">{{ $cat }}</button>
                    @endforeach
                </div>
                @endif

                @if($hasDbFaqs)
                @foreach($faqs as $categoryName => $categoryFaqs)
                <div class="m2g-pub-faq-block faq-block" data-category="{{ $categoryName ?? 'general' }}">
                    @if($categoryName)
                    <h2 class="m2g-pub-faq-block__title"><i class="fas fa-layer-group"></i> {{ $categoryName }}</h2>
                    @endif
                    <div class="m2g-pub-faq" id="m2g-pub-faq-{{ $loop->index }}">
                        @foreach($categoryFaqs as $i => $faq)
                        <div class="m2g-pub-faq-item {{ $loop->parent->first && $i === 0 ? 'is-open' : '' }}">
                            <button type="button" class="m2g-pub-faq-q" aria-expanded="{{ $loop->parent->first && $i === 0 ? 'true' : 'false' }}">
                                {{ $faq->question }} <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="m2g-pub-faq-a">{!! nl2br(e($faq->answer)) !!}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
                @endif

                @if($defaultGrouped->isNotEmpty())
                @foreach($defaultGrouped as $catName => $items)
                <div class="m2g-pub-faq-block faq-block" data-category="{{ $catName ?? 'general' }}">
                    <h2 class="m2g-pub-faq-block__title"><i class="fas fa-layer-group"></i> {{ $catName ?: __('public.faq_section_platform', ['brand' => $brand]) }}</h2>
                    <div class="m2g-pub-faq m2g-pub-faq-group">
                        @foreach($items as $i => $item)
                        <div class="m2g-pub-faq-item {{ $loop->parent->first && $i === 0 && !$hasDbFaqs ? 'is-open' : '' }}">
                            <button type="button" class="m2g-pub-faq-q" aria-expanded="{{ $loop->parent->first && $i === 0 && !$hasDbFaqs ? 'true' : 'false' }}">
                                {{ $item['question'] }} <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="m2g-pub-faq-a">{!! nl2br(e($item['answer'] ?? '')) !!}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
                @endif

                @if(!$hasDbFaqs && $defaultGrouped->isEmpty())
                <div class="m2g-pub-sub-empty">
                    <div class="m2g-pub-sub-empty__icon"><i class="fas fa-question"></i></div>
                    <h3 style="font-weight:900;margin:0 0 8px">{{ __('public.faq_empty_title') }}</h3>
                    <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--purple" style="margin-top:16px">
                        <i class="fas fa-envelope"></i> {{ __('public.faq_empty_cta') }}
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-sub-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-sub-final__box">
            <h2>{{ __('public.faq_cta_title') }}</h2>
            <p>{{ __('public.faq_cta_desc') }}</p>
            <div class="m2g-pub-sub-final__actions">
                <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--yellow">{{ __('public.faq_cta_btn') }} <i class="fas fa-arrow-left"></i></a>
                <a href="{{ route('public.help') }}" class="m2g-pub-btn m2g-pub-btn--ghost-light">{{ __('public.help_page_title') }} <i class="fas fa-life-ring"></i></a>
            </div>
        </div>
    </div>
</section>

</main>

@include('landing.m2g.footer')
@include('landing.m2g.scripts')
<script>
document.querySelectorAll('.filter-btn-faq').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var cat = this.getAttribute('data-category');
        document.querySelectorAll('.filter-btn-faq').forEach(function (b) {
            b.classList.toggle('is-active', b.getAttribute('data-category') === cat);
        });
        document.querySelectorAll('.faq-block').forEach(function (block) {
            var blockCat = block.getAttribute('data-category');
            block.style.display = (cat === 'all' || blockCat === cat) ? '' : 'none';
        });
    });
});
document.querySelectorAll('.m2g-pub-faq-group, .m2g-pub-faq[id^="m2g-pub-faq-"]').forEach(function (container) {
    container.addEventListener('click', function (e) {
        var btn = e.target.closest('.m2g-pub-faq-q');
        if (!btn) return;
        var item = btn.closest('.m2g-pub-faq-item');
        var open = item.classList.contains('is-open');
        container.querySelectorAll('.m2g-pub-faq-item').forEach(function (i) {
            i.classList.remove('is-open');
            i.querySelector('.m2g-pub-faq-q')?.setAttribute('aria-expanded', 'false');
        });
        if (!open) {
            item.classList.add('is-open');
            btn.setAttribute('aria-expanded', 'true');
        }
    });
});
</script>
@include('partials.pwa-service-worker')
</body>
</html>
