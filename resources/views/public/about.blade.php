@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $a = fn (string $key) => str_replace(':brand', $brand, __('m2g_about.'.$key));
    $hero = __('m2g_about.hero');
    $story = __('m2g_about.story');
    $timeline = __('m2g_about.timeline');
    $mission = __('m2g_about.mission');
    $vision = __('m2g_about.vision');
    $why = __('m2g_about.why');
    $metrics = __('m2g_about.metrics');
    $instructorsCopy = __('m2g_about.instructors');
    $values = __('m2g_about.values');
    $stories = __('m2g_about.stories');
    $final = __('m2g_about.final');

    $fmtStat = function (int $n): string {
        if ($n >= 100000) {
            return round($n / 1000) . 'K+';
        }
        if ($n >= 1000) {
            return number_format($n / 1000, 1, '.', '') . 'K+';
        }

        return number_format($n);
    };

    $realStudents = (int) ($stats['students'] ?? 0);
    $realCompleted = (int) ($stats['completed'] ?? 0);
    $realCerts = (int) ($stats['certificates'] ?? 0);
    $realInstructors = (int) ($stats['instructors'] ?? 0);

    $hasTrustStats = \App\Support\PublicTrustMetrics::hasTrustStats($stats ?? []);

    $hasPublishedCourses = \App\Support\PublicCourseCatalog::hasPublicCourses();
    $hasPublicInstructors = \App\Support\PublicInstructorCatalog::hasPublicInstructors();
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
    <title>{{ $a('meta_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ $a('meta_description') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/about') }}">
    <meta property="og:title" content="{{ $a('meta_title') }} — {{ $brand }}">
    <meta property="og:description" content="{{ $a('meta_description') }}">
    @include('partials.favicon-links')
    @include('partials.seo-jsonld', ['jsonldType' => 'website'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @include('partials.rtl-base')
    @include('landing.m2g.theme')
    @include('landing.m2g.courses-catalog-theme')
    @include('landing.m2g.about-theme')
</head>
<body class="m2g-about m2g-pub-home m2g-pub-courses-page">

<div id="m2g-pub-scroll-progress"></div>
@include('landing.m2g.navbar')

<main class="m2g-pub-about-page">

{{-- §1 Hero --}}
<section class="m2g-pub-ab-hero">
    <div class="m2g-pub-container">
        <div class="m2g-pub-ab-hero__grid m2g-pub-reveal">
            <div class="m2g-pub-ab-hero__content">
                <span class="m2g-pub-ab-hero__eyebrow"><i class="fas fa-heart"></i> {{ str_replace(':brand', $brand, $hero['eyebrow']) }}</span>
                <h1 class="m2g-pub-ab-hero__title">
                    {{ $hero['title'] }}
                    <span class="hl">{{ $hero['highlight'] }}</span>
                </h1>
                <p class="m2g-pub-ab-hero__mission">{{ str_replace(':brand', $brand, $hero['mission']) }}</p>
                <p class="m2g-pub-ab-hero__sub">{{ str_replace(':brand', $brand, $hero['sub']) }}</p>
                <div class="m2g-pub-ab-hero__actions">
                    @include('landing.m2g.partials.site-cta-buttons', ['hero' => true, 'class' => 'm2g-pub-site-cta--hero'])
                    <a href="#story" class="m2g-pub-btn m2g-pub-btn--white-outline m2g-pub-btn--lg" style="margin-top:10px">
                        <i class="fas fa-book-open"></i> {{ $hero['cta_secondary'] }}
                    </a>
                </div>
            </div>
            <div class="m2g-pub-ab-hero__visual">
                @include('landing.m2g.partials.about-hero-scene')
                <div class="m2g-pub-ab-hero__badge">
                    <strong>{{ $hero['badge_title'] }}</strong>
                    <span>{{ $hero['badge_sub'] }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- §2 Our Story --}}
<section class="m2g-pub-section" id="story">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:40px">
            <span class="m2g-pub-head__eyebrow">{{ str_replace(':brand', $brand, $story['eyebrow']) }}</span>
            <h2 class="m2g-pub-head__title">
                {{ str_replace(':brand', $brand, $story['title']) }}
                <span class="hl">{{ str_replace(':brand', $brand, $story['highlight']) }}</span>
            </h2>
            <span class="m2g-pub-head__line"></span>
        </div>
        <div class="m2g-pub-ab-story">
            <div class="m2g-pub-ab-story__intro m2g-pub-reveal">
                <p>{{ $story['intro'] }}</p>
                <div class="m2g-pub-ab-story__blocks">
                    <div class="m2g-pub-ab-story__block">
                        <h4><i class="fas fa-circle-exclamation"></i> {{ $story['challenge_title'] }}</h4>
                        <p>{{ $story['challenge'] }}</p>
                    </div>
                    <div class="m2g-pub-ab-story__block">
                        <h4><i class="fas fa-lightbulb"></i> {{ $story['vision_title'] }}</h4>
                        <p>{{ $story['vision'] }}</p>
                    </div>
                    <div class="m2g-pub-ab-story__block">
                        <h4><i class="fas fa-chart-line"></i> {{ $story['impact_title'] }}</h4>
                        <p>{{ $story['impact'] }}</p>
                    </div>
                </div>
            </div>
            <div class="m2g-pub-ab-timeline m2g-pub-reveal">
                @foreach($timeline as $item)
                <div class="m2g-pub-ab-timeline__item">
                    <span class="m2g-pub-ab-timeline__dot"></span>
                    <span class="m2g-pub-ab-timeline__year">{{ $item['year'] }}</span>
                    <strong>{{ $item['title'] }}</strong>
                    <p>{{ $item['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- §3 Mission --}}
<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:36px">
            <span class="m2g-pub-head__eyebrow">{{ $mission['eyebrow'] }}</span>
            <h2 class="m2g-pub-head__title">{{ $mission['title'] }} <span class="hl">{{ $mission['highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $mission['sub'] }}</p>
        </div>
        <div class="m2g-pub-ab-pillars">
            @foreach($mission['pillars'] as $pillar)
            <div class="m2g-pub-ab-pillar m2g-pub-reveal">
                <div class="m2g-pub-ab-pillar__icon"><i class="fas {{ $pillar['icon'] }}"></i></div>
                <strong>{{ $pillar['title'] }}</strong>
                <span>{{ $pillar['desc'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- §4 Vision --}}
<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:36px">
            <span class="m2g-pub-head__eyebrow">{{ $vision['eyebrow'] }}</span>
            <h2 class="m2g-pub-head__title">{{ $vision['title'] }} <span class="hl">{{ $vision['highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $vision['sub'] }}</p>
        </div>
        <div class="m2g-pub-ab-vision">
            @foreach($vision['points'] as $point)
            <div class="m2g-pub-ab-vision__card m2g-pub-reveal">
                <span class="m2g-pub-ab-vision__icon"><i class="fas {{ $point['icon'] }}"></i></span>
                <div>
                    <strong>{{ $point['title'] }}</strong>
                    <p>{{ $point['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- §5 Why choose us --}}
<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:36px">
            <span class="m2g-pub-head__eyebrow">{{ $why['eyebrow'] }}</span>
            <h2 class="m2g-pub-head__title">{{ $why['title'] }} <span class="hl">{{ $why['highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $why['sub'] }}</p>
        </div>
        <div class="m2g-pub-ab-why">
            @foreach($why['cards'] as $card)
            <div class="m2g-pub-ab-why__card m2g-pub-reveal">
                <div class="m2g-pub-ab-why__icon"><i class="fas {{ $card['icon'] }}"></i></div>
                <strong>{{ $card['title'] }}</strong>
                <p>{{ $card['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- §6 Impact (real data only) --}}
<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:36px">
            <span class="m2g-pub-head__eyebrow">{{ $metrics['eyebrow'] }}</span>
            <h2 class="m2g-pub-head__title">{{ $metrics['title'] }} <span class="hl">{{ $metrics['highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $metrics['sub'] }}</p>
        </div>
        @if($hasTrustStats)
        <div class="m2g-pub-ab-metrics">
            @if($realStudents > 0)
            <div class="m2g-pub-ab-metric m2g-pub-reveal">
                <i class="fas fa-user-graduate"></i>
                <strong data-m2g-pub-counter="{{ min($realStudents, 999999) }}" data-m2g-pub-suffix="+">{{ $fmtStat($realStudents) }}</strong>
                <span>{{ $metrics['students'] }}</span>
            </div>
            @endif
            @if($realCompleted > 0)
            <div class="m2g-pub-ab-metric m2g-pub-reveal">
                <i class="fas fa-book-open"></i>
                <strong data-m2g-pub-counter="{{ min($realCompleted, 999999) }}" data-m2g-pub-suffix="+">{{ $fmtStat($realCompleted) }}</strong>
                <span>{{ $metrics['completed'] }}</span>
            </div>
            @endif
            @if($realCerts > 0)
            <div class="m2g-pub-ab-metric m2g-pub-reveal">
                <i class="fas fa-certificate"></i>
                <strong data-m2g-pub-counter="{{ min($realCerts, 999999) }}" data-m2g-pub-suffix="+">{{ $fmtStat($realCerts) }}</strong>
                <span>{{ $metrics['certificates'] }}</span>
            </div>
            @endif
            @if($realInstructors > 0)
            <div class="m2g-pub-ab-metric m2g-pub-reveal">
                <i class="fas fa-chalkboard-user"></i>
                <strong data-m2g-pub-counter="{{ min($realInstructors, 999999) }}" data-m2g-pub-suffix="+">{{ $fmtStat($realInstructors) }}</strong>
                <span>{{ $metrics['instructors'] }}</span>
            </div>
            @endif
        </div>
        @else
        <div class="m2g-pub-ab-metrics m2g-pub-ab-metrics--launch m2g-pub-reveal">
            <div class="m2g-pub-ab-metric">
                <i class="fas fa-seedling"></i>
                <strong>{{ $metrics['launch_title'] }}</strong>
                <span>{{ $metrics['launch_sub'] }}</span>
            </div>
        </div>
        @endif
    </div>
</section>

{{-- §7 Instructors --}}
@if($hasPublicInstructors && $instructors->isNotEmpty())
<section class="m2g-pub-section m2g-pub-section--soft" id="instructors">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:36px">
            <span class="m2g-pub-head__eyebrow">{{ $instructorsCopy['eyebrow'] }}</span>
            <h2 class="m2g-pub-head__title">{{ $instructorsCopy['title'] }} <span class="hl">{{ $instructorsCopy['highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $instructorsCopy['sub'] }}</p>
        </div>
        <div class="m2g-pub-ab-instructors">
            @forelse($instructors as $profile)
            @php
                $user = $profile->user;
                $name = $user->name ?? __('public.home_teacher_fallback');
                $initial = mb_substr($name, 0, 1);
                $photo = $profile->photo_url;
                $headline = $profile->headline ?: ($profile->bio ? Str::limit(strip_tags($profile->bio), 60) : __('public.instructor_fallback'));
                $exp = (int) ($profile->tutor_years_experience ?? $profile->experience ?? 0);
                $coursesCount = (int) ($profile->courses_count ?? 0);
            @endphp
            <a href="{{ route('public.instructors.show', $user) }}" class="m2g-pub-ab-instructor m2g-pub-reveal">
                <div class="m2g-pub-ab-instructor__photo">
                    @if($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span class="av">{{ $initial }}</span>
                    @endif
                </div>
                <div class="m2g-pub-ab-instructor__body">
                    <strong>{{ $name }}</strong>
                    <p class="m2g-pub-ab-instructor__headline">{{ $headline }}</p>
                    <div class="m2g-pub-ab-instructor__meta">
                        @if($coursesCount > 0)
                            <span><i class="fas fa-book"></i> {{ $coursesCount }} {{ $instructorsCopy['courses'] }}</span>
                        @endif
                        @if($exp > 0)
                            <span><i class="fas fa-clock"></i> {{ $exp }} {{ $instructorsCopy['experience'] }}</span>
                        @endif
                    </div>
                </div>
            </a>
            @empty
            <p class="m2g-pub-ab-instructors__empty m2g-pub-reveal">{{ $instructorsCopy['empty'] }}</p>
            @endforelse
        </div>
        <div class="m2g-pub-ab-view-all m2g-pub-reveal">
            <a href="{{ route('public.instructors.index') }}" class="m2g-pub-btn m2g-pub-btn--purple">
                {{ $instructorsCopy['view_all'] }} <i class="fas fa-arrow-left"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- §8 Values --}}
<section class="m2g-pub-section">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:36px">
            <span class="m2g-pub-head__eyebrow">{{ $values['eyebrow'] }}</span>
            <h2 class="m2g-pub-head__title">{{ $values['title'] }} <span class="hl">{{ $values['highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $values['sub'] }}</p>
        </div>
        <div class="m2g-pub-ab-values">
            @foreach($values['items'] as $value)
            <div class="m2g-pub-ab-value m2g-pub-reveal">
                <div class="m2g-pub-ab-value__icon"><i class="fas {{ $value['icon'] }}"></i></div>
                <strong>{{ $value['title'] }}</strong>
                <span>{{ $value['desc'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- §9 Success stories --}}
@if($testimonials->isNotEmpty())
<section class="m2g-pub-section m2g-pub-section--soft" id="success-stories">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-head--center m2g-pub-reveal" style="margin-bottom:36px">
            <span class="m2g-pub-head__eyebrow">{{ $stories['eyebrow'] }}</span>
            <h2 class="m2g-pub-head__title">{{ $stories['title'] }} <span class="hl">{{ $stories['highlight'] }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ $stories['sub'] }}</p>
        </div>
        <div class="m2g-pub-test-m">
            @foreach($testimonials as $t)
            <article class="m2g-pub-test-m__card m2g-pub-reveal">
                <div class="quote"><i class="fas fa-quote-right"></i></div>
                <p>«{{ Str::limit(strip_tags($t->body ?? ''), 200) }}»</p>
                <div class="stars">@for($s = 0; $s < 5; $s++)<i class="fas fa-star"></i>@endfor</div>
                <div class="author">
                    @if($t->isImageType() && $t->publicImageUrl())
                        <img src="{{ $t->publicImageUrl() }}" alt="">
                    @else
                        <span class="av">{{ $t->author_name ? mb_substr($t->author_name, 0, 1) : '؟' }}</span>
                    @endif
                    <div>
                        <strong>{{ $t->author_name ?? __('public.client_fallback') }}</strong>
                        @if($t->role_label)<small>{{ $t->role_label }}</small>@endif
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- §10 Final CTA --}}
<section class="m2g-pub-ab-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-ab-final__box">
            <h2>{{ $final['title'] }}</h2>
            <p>{{ str_replace(':brand', $brand, $final['sub']) }}</p>
            <div class="m2g-pub-ab-final__actions">
                @include('landing.m2g.partials.site-cta-buttons', ['class' => 'm2g-pub-site-cta--center'])
                @if($hasPublishedCourses)
                <a href="{{ route('public.courses') }}" class="m2g-pub-btn m2g-pub-btn--ghost-light m2g-pub-btn--lg" style="margin-top:10px">
                    {{ $final['cta_secondary'] }} <i class="fas fa-compass"></i>
                </a>
                @endif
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
