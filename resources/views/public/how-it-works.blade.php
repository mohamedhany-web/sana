@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $pub = fn (string $key) => str_replace(':brand', $brand, __('public.'.$key));
    $cta = \App\Support\PublicSiteCta::payload();
    $hasPublishedCourses = $hasPublishedCourses ?? \App\Support\PublicCourseCatalog::hasPublicCourses();
    $hasPublicInstructors = $hasPublicInstructors ?? \App\Support\PublicInstructorCatalog::hasPublicInstructors();
    $steps = [
        ['icon' => 'fa-clipboard-check', 'title' => __('public.how_it_works_step_1_title'), 'desc' => __('public.how_it_works_step_1_desc')],
        ['icon' => 'fa-user-check', 'title' => __('public.how_it_works_step_2_title'), 'desc' => __('public.how_it_works_step_2_desc')],
        ['icon' => 'fa-video', 'title' => __('public.how_it_works_step_3_title'), 'desc' => __('public.how_it_works_step_3_desc')],
        ['icon' => 'fa-chart-line', 'title' => __('public.how_it_works_step_4_title'), 'desc' => __('public.how_it_works_step_4_desc')],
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
    <title>{{ __('public.how_it_works_page_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ $pub('how_it_works_meta') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/how-it-works') }}">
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
                    <span>{{ __('public.how_it_works_page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-route"></i> {{ __('public.how_it_works_hero_badge') }}</span>
                <h1 class="m2g-pub-sub-hero__title">
                    {{ __('public.how_it_works_page_title') }}
                    <span class="hl">{{ $brand }}</span>
                </h1>
                <p class="m2g-pub-sub-hero__sub">{{ $pub('how_it_works_hero_sub') }}</p>
                <div class="m2g-pub-sub-hero__actions">
                    @include('landing.m2g.partials.site-cta-buttons')
                </div>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-journey-m m2g-pub-journey-m--detailed m2g-pub-reveal">
            <div class="m2g-pub-journey-m__line" aria-hidden="true"></div>
            @foreach($steps as $i => $step)
            <article class="m2g-pub-journey-m__step m2g-pub-journey-m__step--detail">
                <div class="m2g-pub-journey-m__icon"><i class="fas {{ $step['icon'] }}"></i></div>
                <div>
                    <span class="m2g-pub-journey-m__num">{{ $i + 1 }}</span>
                    <strong>{{ $step['title'] }}</strong>
                    <p>{{ $step['desc'] }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:28px">
            <h2 class="m2g-pub-head__title">{{ __('public.how_it_works_book_title') }}</h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ __('public.how_it_works_book_sub') }}</p>
        </div>
        <div class="m2g-book-paths m2g-pub-reveal">
            <article class="m2g-book-path">
                <span class="m2g-book-path__kicker"><i class="fas fa-user"></i> 1:1</span>
                <h3>{{ __('public.how_it_works_book_1to1_title') }}</h3>
                <p>{{ __('public.how_it_works_book_1to1_desc') }}</p>
                <a class="m2g-pub-btn m2g-pub-btn--outline-purple" href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one') }}">
                    <i class="fas fa-chalkboard-user"></i> {{ __('public.how_it_works_book_1to1_cta') }}
                </a>
            </article>
            <article class="m2g-book-path m2g-book-path--group">
                <span class="m2g-book-path__kicker"><i class="fas fa-users"></i> Group</span>
                <h3>{{ __('public.how_it_works_book_group_title') }}</h3>
                <p>{{ __('public.how_it_works_book_group_desc') }}</p>
                <a class="m2g-pub-btn m2g-pub-btn--outline-purple" href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('small_group') }}">
                    <i class="fas fa-user-group"></i> {{ __('public.how_it_works_book_group_cta') }}
                </a>
            </article>
        </div>
    </div>
</section>

<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:28px">
            <h2 class="m2g-pub-head__title">{{ __('public.how_it_works_packages_title') }}</h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ __('public.how_it_works_packages_desc') }}</p>
        </div>
        <div class="m2g-pub-reveal" style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-bottom:16px">
            <a href="{{ route('public.pricing') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                <i class="fas fa-layer-group"></i> {{ __('public.how_it_works_packages_cta') }}
            </a>
            @if($hasPublishedCourses)
            <a href="{{ route('public.courses') }}" class="m2g-pub-btn m2g-pub-btn--outline-purple">
                <i class="fas fa-book-open"></i> {{ $tr('hero.cta_courses') }}
            </a>
            @endif
            @if($hasPublicInstructors)
            <a href="{{ route('public.instructors.index') }}" class="m2g-pub-btn m2g-pub-btn--outline-purple">
                <i class="fas fa-chalkboard-user"></i> {{ __('public.courses_launch_cta_tutors') }}
            </a>
            @endif
        </div>
        @unless($hasPublicInstructors)
        <p class="m2g-pub-reveal" style="text-align:center;color:var(--muted);font-size:0.88rem;max-width:48ch;margin:0 auto">
            <i class="fas fa-info-circle"></i> {{ __('public.how_it_works_teachers_note') }}
        </p>
        @endunless
    </div>
</section>

<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container m2g-pub-reveal" style="text-align:center">
        @include('landing.m2g.partials.site-cta-buttons', ['class' => 'm2g-pub-site-cta--center'])
        <p style="margin-top:20px;font-size:0.88rem;color:var(--muted)">
            <a href="{{ route('public.faq') }}">{{ __('public.how_it_works_faq_link') }}</a>
            ·
            <a href="{{ route('public.help') }}">{{ __('public.how_it_works_help_link') }}</a>
        </p>
    </div>
</section>

</main>

@include('landing.m2g.footer')
@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
<style>
.m2g-pub-journey-m--detailed .m2g-pub-journey-m__step--detail { align-items: flex-start; text-align: start; gap: 16px; }
.m2g-pub-journey-m--detailed .m2g-pub-journey-m__step--detail p { margin: 6px 0 0; color: var(--muted); font-size: 0.9rem; line-height: 1.65; max-width: 42ch; }
.m2g-pub-journey-m--detailed .m2g-pub-journey-m__step--detail strong { display: block; font-size: 1.05rem; }
.m2g-pub-journey-m__num { display: inline-block; font-size: 0.72rem; font-weight: 800; color: var(--p); margin-bottom: 4px; }
.m2g-pub-site-cta--center { justify-content: center; }
.m2g-book-paths {
  display: grid; gap: 16px;
  grid-template-columns: 1fr;
  max-width: 860px; margin: 0 auto;
}
@media (min-width: 720px) {
  .m2g-book-paths { grid-template-columns: 1fr 1fr; gap: 20px; }
}
.m2g-book-path {
  background: #fff; border: 1px solid var(--line, #E8E8EE);
  border-radius: 20px; padding: 22px 20px;
  display: flex; flex-direction: column; gap: 10px;
}
.m2g-book-path--group { background: #F8FCFF; border-color: #C7E9F8; }
.m2g-book-path__kicker {
  display: inline-flex; align-items: center; gap: 8px; align-self: flex-start;
  padding: 5px 10px; border-radius: 999px;
  background: #EEF8FF; color: #0B6E99;
  font-size: .72rem; font-weight: 800;
}
.m2g-book-path h3 { margin: 0; font-size: 1.15rem; font-weight: 900; color: var(--ink, #2A1050); }
.m2g-book-path p { margin: 0; color: var(--muted); font-size: .9rem; line-height: 1.65; flex: 1; }
.m2g-book-path .m2g-pub-btn { align-self: flex-start; margin-top: 6px; }
</style>
</body>
</html>
