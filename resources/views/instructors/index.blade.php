@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $hasProfiles = ($allProfilesCount ?? $profiles->count()) > 0;
    $bookableCount = (int) (($filterOptions['bookable_count'] ?? 0));
    $withCourses = (int) (($filterOptions['courses_count'] ?? 0));
    $activeFilters = $activeFilters ?? [];
    $filterOptions = $filterOptions ?? [];
    $hasActiveFilters = count($activeFilters) > 0;
    $queryBase = request()->only(array_filter([
        request()->boolean('tutors') ? 'tutors' : null,
        request('mode') === 'pick_teacher' ? 'mode' : null,
    ]));
    $sessionType = (string) request('session_type', '');
    $livePathActive = match ($sessionType) {
        'one_to_one' => 'live_1to1',
        'small_group' => 'live_group',
        default => (request('availability') === 'bookable' ? 'live_1to1' : 'live_1to1'),
    };
    $liveHeroTitle = match ($livePathActive) {
        'live_group' => __('public.catalog_live_group_title'),
        default => __('public.catalog_live_1to1_title'),
    };
    $liveHeroSub = match ($livePathActive) {
        'live_group' => __('public.catalog_live_group_sub'),
        default => __('public.catalog_live_1to1_sub'),
    };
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
    <title>{{ __('public.instructors_page_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ __('public.instructors_subtitle') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/instructors') }}">
    @include('partials.favicon-links')
    @include('partials.seo-jsonld', ['jsonldType' => 'website'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @include('partials.rtl-base')
    @include('landing.m2g.theme')
    @include('landing.m2g.courses-catalog-theme')
    @include('landing.m2g.instructors-catalog-theme')
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="m2g-pub-home m2g-pub-courses-page m2g-pub-instructors-page m2g-catalog--live" x-data="{ filtersOpen: false }">

<div id="m2g-pub-scroll-progress"></div>
@include('landing.m2g.navbar')

<main class="m2g-pub-cat-page">

<section class="m2g-pub-cat-hero" id="inst-hero">
    <div class="m2g-pub-cat-hero__dots"></div>
    <div class="m2g-pub-container m2g-pub-cat-hero__inner">
        <nav class="m2g-pub-cat-hero__breadcrumb" aria-label="{{ __('public.breadcrumb_aria') }}">
            <a href="{{ route('home') }}">{{ __('public.home') }}</a>
            <i class="fas fa-chevron-{{ $htmlLang === 'en' ? 'right' : 'left' }}" style="font-size:0.6rem;opacity:0.5"></i>
            <span>{{ __('public.instructors_page_title') }}</span>
        </nav>

        @include('landing.m2g.partials.catalog-path-switcher', ['active' => $livePathActive])

        <span class="m2g-cat-badge m2g-cat-badge--live">
            <i class="fas fa-{{ $livePathActive === 'live_group' ? 'users' : 'video' }}"></i>
            {{ __('public.catalog_live_badge') }}
        </span>

        <h1 class="m2g-pub-cat-hero__title">
            {{ $liveHeroTitle }}
        </h1>
        <p class="m2g-pub-cat-hero__desc">{{ $liveHeroSub }}</p>
        @auth
            @if(method_exists(auth()->user(), 'isAdmin') ? auth()->user()->isAdmin() : false)
                <p class="m2g-cat-admin-hint"><i class="fas fa-screwdriver-wrench"></i> {{ __('public.catalog_admin_hint_live') }}</p>
            @endif
        @endauth

        @if($hasProfiles)
            @if($bookableCount > 0 || $withCourses > 0)
            <div class="m2g-pub-cat-hero__stats m2g-pub-reveal">
                @if($bookableCount > 0)
                <span class="m2g-pub-cat-hero__stat"><i class="fas fa-calendar-check"></i> {{ $bookableCount }} {{ __('public.instructor_stat_bookable') }}</span>
                @endif
                @if($withCourses > 0)
                <span class="m2g-pub-cat-hero__stat"><i class="fas fa-book-open"></i> {{ $withCourses }} {{ $tr('instructors.courses') }}</span>
                @endif
            </div>
            @endif

            <form method="GET" action="{{ route('public.instructors.index') }}" class="m2g-pub-inst-hero-search m2g-pub-reveal">
                @foreach($queryBase as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                @foreach(request()->except(array_merge(['q', 'search', 'page'], array_keys($queryBase))) as $k => $v)
                    @if(is_scalar($v) && filled($v))
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endif
                @endforeach
                <i class="fas fa-search" aria-hidden="true"></i>
                <input type="search"
                       name="q"
                       value="{{ request('q', request('search')) }}"
                       placeholder="{{ __('public.instructors_search_placeholder') }}"
                       aria-label="{{ __('public.instructors_search_placeholder') }}">
            </form>
        @else
            <div class="m2g-pub-cat-hero__soon m2g-pub-reveal">
                <span class="m2g-pub-cat-hero__soon-badge"><i class="fas fa-hourglass-half"></i> {{ __('public.instructors_coming_soon_title') }}</span>
                <p>{{ __('public.instructors_coming_soon_sub') }}</p>
                <div class="m2g-pub-cat-hero__soon-actions">
                    @include('landing.m2g.partials.site-cta-buttons', ['hero' => true])
                </div>
            </div>
        @endif

        <div class="m2g-pub-inst-hero__actions m2g-pub-reveal">
            @if($hasPublishedCourses ?? false)
                <a href="{{ route('public.courses') }}" class="m2g-pub-btn m2g-pub-btn--white-outline m2g-pub-btn--sm"><i class="fas fa-book-open"></i> {{ $tr('hero.cta_courses') }}</a>
            @endif
            <a href="{{ route('tutor.apply') }}" class="m2g-pub-btn m2g-pub-btn--white-outline m2g-pub-btn--sm"><i class="fas fa-chalkboard-teacher"></i> {{ __('public.instructors_cta_register') }}</a>
        </div>
    </div>
</section>

<section class="m2g-pub-cat-catalog {{ $hasProfiles ? '' : 'm2g-pub-section--soft' }}">
    <div class="m2g-pub-container">
        @if($hasProfiles)
            <div class="m2g-pub-cat-layout m2g-pub-inst-layout">
                @include('instructors.partials.filters', [
                    'filterOptions' => $filterOptions,
                    'queryBase' => $queryBase,
                    'hasActiveFilters' => $hasActiveFilters,
                    'desktop' => true,
                ])

                <div>
                    <div class="m2g-pub-cat-results__toolbar m2g-pub-reveal">
                        <div>
                            <h2 class="m2g-pub-cat-results__heading">{{ __('public.instructors_bookable_heading_prefix') }} <span class="hl">{{ __('public.instructors_bookable_heading_hl') }}</span></h2>
                            <p class="m2g-pub-cat-results__count m2g-pub-inst-toolbar-note">
                                {{ $profiles->count() }}
                                @if($hasActiveFilters)
                                    {{ __('public.instructors_filtered_of', ['total' => $allProfilesCount ?? $profiles->count()]) }}
                                @else
                                    {{ __('public.stat_instructors') }}
                                @endif
                            </p>
                        </div>
                        <button type="button" class="m2g-pub-cat-filter-mobile-btn m2g-pub-btn m2g-pub-btn--outline-purple m2g-pub-btn--sm" @click="filtersOpen = true">
                            <i class="fas fa-sliders"></i> {{ __('public.instructors_filters_title') }}
                            @if($hasActiveFilters)<span class="m2g-pub-inst-filter-badge">{{ count($activeFilters) }}</span>@endif
                        </button>
                    </div>

                    @if($profiles->isNotEmpty())
                        <div class="m2g-pub-inst-grid-v2">
                            @foreach($profiles as $p)
                            @php
                                $photo = $p->photo_url;
                                $name = $p->user->name ?? __('public.instructor_fallback');
                                $headline = $p->headline ?: ($p->bio ? Str::limit(strip_tags($p->bio), 48) : __('public.instructor_fallback'));
                                $subjects = array_slice($p->public_subject_labels ?? [], 0, 3);
                                $bookUrl = $p->public_book_url ?? route('register');
                            @endphp
                            <article class="m2g-pub-inst-card-v2 m2g-pub-reveal">
                                <a href="{{ route('public.instructors.show', $p->user) }}" class="m2g-pub-inst-card-v2__main">
                                    <div class="m2g-pub-inst-card-v2__ring">
                                        @if($photo)
                                            <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                                        @else
                                            <span class="av">{{ mb_substr($name, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <h3>{{ $name }}</h3>
                                    <p class="m2g-pub-inst-card-v2__role">{{ Str::limit($headline, 42) }}</p>
                                    @if(count($subjects) > 0)
                                    <div class="m2g-pub-inst-card-v2__tags">
                                        @foreach($subjects as $subject)<span>{{ $subject }}</span>@endforeach
                                    </div>
                                    @endif
                                    <div class="m2g-pub-inst-card-v2__badges">
                                        @if(($p->courses_count ?? 0) > 0)
                                            <span><i class="fas fa-book-open"></i> {{ (int) $p->courses_count }} {{ $tr('instructors.courses') }}</span>
                                        @elseif(!empty($p->is_bookable))
                                            <span class="is-book"><i class="fas fa-calendar-check"></i> {{ __('public.instructor_stat_bookable') }}</span>
                                        @endif
                                        @if(!empty($p->public_years_experience))
                                            <span><i class="fas fa-briefcase"></i> {{ __('public.instructor_experience_years', ['years' => $p->public_years_experience]) }}</span>
                                        @endif
                                        @if(!empty($p->public_has_video))
                                            <span><i class="fas fa-play"></i> {{ __('public.instructors_filter_has_video_short') }}</span>
                                        @endif
                                    </div>
                                    <span class="m2g-pub-inst-card-v2__link">{{ __('public.view_instructor_profile') }} <i class="fas fa-arrow-left"></i></span>
                                </a>
                                @if(!empty($p->is_bookable))
                                <a href="{{ $bookUrl }}" class="m2g-pub-btn m2g-pub-btn--yellow m2g-pub-btn--sm m2g-pub-inst-card-v2__book">
                                    <i class="fas fa-calendar-plus"></i> {{ __('public.instructor_book_with') }}
                                </a>
                                @endif
                            </article>
                            @endforeach
                        </div>
                    @else
                        <div class="m2g-pub-sub-empty m2g-pub-reveal" style="margin-top:8px">
                            <div class="m2g-pub-sub-empty__icon"><i class="fas fa-magnifying-glass"></i></div>
                            <h3 style="font-weight:900;margin:0 0 8px">{{ __('public.no_results') }}</h3>
                            <p style="color:var(--muted);font-size:0.88rem;margin:0 0 16px">{{ __('public.instructors_no_filter_results') }}</p>
                            <a href="{{ route('public.instructors.index', $queryBase) }}" class="m2g-pub-btn m2g-pub-btn--outline-purple m2g-pub-btn--sm">
                                <i class="fas fa-undo"></i> {{ __('public.filter_reset') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Mobile filters drawer --}}
            <div class="m2g-pub-inst-filters-drawer" x-show="filtersOpen" x-cloak>
                <div class="m2g-pub-inst-filters-drawer__backdrop" @click="filtersOpen = false"></div>
                <div class="m2g-pub-inst-filters-drawer__panel" @click.stop>
                    <div class="m2g-pub-inst-filters-drawer__head">
                        <strong>{{ __('public.instructors_filters_title') }}</strong>
                        <button type="button" class="m2g-pub-inst-filters-drawer__close" @click="filtersOpen = false" aria-label="{{ __('public.filter_reset') }}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @include('instructors.partials.filters', [
                        'filterOptions' => $filterOptions,
                        'queryBase' => $queryBase,
                        'hasActiveFilters' => $hasActiveFilters,
                        'desktop' => false,
                    ])
                </div>
            </div>
        @else
            <div class="m2g-pub-inst-empty-panel m2g-pub-reveal">
                <div class="m2g-pub-inst-empty-panel__icon"><i class="fas fa-users"></i></div>
                <h2>{{ __('public.instructors_coming_soon_title') }}</h2>
                <p>{{ __('public.instructors_coming_soon_sub') }}</p>
                <div class="m2g-pub-inst-empty-panel__actions">
                    @include('landing.m2g.partials.site-cta-buttons')
                    <a href="{{ route('tutor.apply') }}" class="m2g-pub-btn m2g-pub-btn--outline-purple"><i class="fas fa-chalkboard-teacher"></i> {{ __('public.instructors_cta_register') }}</a>
                </div>
            </div>
        @endif
    </div>
</section>

<section class="m2g-pub-cat-cta">
    <div class="m2g-pub-container">
        <div class="m2g-pub-cat-cta__inner m2g-pub-inst-cta">
            <div>
                <h2>{{ __('public.instructors_cta_title') }}</h2>
                <p>{{ __('public.instructors_cta_subtitle') }}</p>
            </div>
            <div class="m2g-pub-cat-cta__actions">
                @include('landing.m2g.partials.site-cta-buttons', ['hero' => true])
                <a href="{{ route('tutor.apply') }}" class="m2g-pub-btn m2g-pub-btn--purple-outline"><i class="fas fa-chalkboard-teacher"></i> {{ __('public.audience_teacher_cta') }}</a>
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
