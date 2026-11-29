@php
    $brand = config('app.name', 'math2go');
    $tr = fn (string $key) => str_replace(':brand', $brand, __('m2g_home.'.$key));
    $pub = fn (string $key) => str_replace(':brand', $brand, __('public.'.$key));
    $studentTopicIcons = ['user-plus', 'calendar-check', 'book-open', 'certificate', 'headset'];
    $teacherTopicIcons = ['file-signature', 'shield-halved', 'chalkboard-user', 'wallet', 'life-ring'];
    $hasPublishedCourses = $hasPublishedCourses ?? \App\Support\PublicCourseCatalog::hasPublicCourses();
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
    <title>{{ __('public.help_page_title') }} — {{ $brand }}</title>
    <meta name="description" content="{{ $pub('help_meta_description') }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/help') }}">
    @include('partials.favicon-links')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @include('partials.rtl-base')
    @include('landing.m2g.theme')
    @include('landing.m2g.courses-catalog-theme')
    @include('landing.m2g.subpages-theme')
</head>
<body class="m2g-sub m2g-pub-home m2g-pub-courses-page" x-data="{ audience: 'student' }">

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
                    <span>{{ __('public.help_page_title') }}</span>
                </nav>
                <span class="m2g-pub-sub-hero__eyebrow"><i class="fas fa-life-ring"></i> {{ __('public.help_hero_badge') }}</span>
                <h1 class="m2g-pub-sub-hero__title">
                    {{ __('public.help_page_title') }}
                    <span class="hl">{{ $brand }}</span>
                </h1>
                <p class="m2g-pub-sub-hero__sub">{{ $pub('help_hero_sub') }}</p>
                <div class="m2g-pub-sub-hero__actions">
                    <a href="{{ route('public.faq') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                        <i class="fas fa-circle-question"></i> {{ __('public.faq_page_title') }}
                    </a>
                    <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--white-outline">
                        <i class="fas fa-envelope"></i> {{ __('public.contact_page_title') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-section m2g-pub-section--soft">
    <div class="m2g-pub-container">
        <div class="m2g-pub-help-audience m2g-pub-reveal">
            <div class="m2g-pub-help-audience__toggle" role="tablist">
                <button type="button" role="tab" :class="{ 'is-active': audience === 'student' }" @click="audience = 'student'">
                    <i class="fas fa-user-graduate"></i> {{ __('public.help_audience_student') }}
                </button>
                <button type="button" role="tab" :class="{ 'is-active': audience === 'teacher' }" @click="audience = 'teacher'">
                    <i class="fas fa-chalkboard-teacher"></i> {{ __('public.help_audience_teacher') }}
                </button>
            </div>

            <p class="m2g-pub-help-audience__intro" x-show="audience === 'student'" x-cloak>{{ $pub('help_family_intro') }}</p>
            <p class="m2g-pub-help-audience__intro" x-show="audience === 'teacher'" x-cloak>{{ $pub('help_teacher_intro') }}</p>

            {{-- Family / student path --}}
            <div x-show="audience === 'student'" x-cloak>
                <h2 class="m2g-pub-help-section-title m2g-pub-help-section-title--first">{{ __('public.help_start_title') }}</h2>
                <div class="m2g-pub-help-cards">
                    <a href="{{ route('public.faq') }}" class="m2g-pub-help-card">
                        <span class="m2g-pub-help-card__icon"><i class="fas fa-circle-question"></i></span>
                        <strong>{{ __('public.help_card_faq_title') }}</strong>
                        <p>{{ __('public.help_card_faq_desc') }}</p>
                    </a>
                    @if($hasPublishedCourses)
                    <a href="{{ route('public.courses') }}" class="m2g-pub-help-card">
                        <span class="m2g-pub-help-card__icon"><i class="fas fa-book-open"></i></span>
                        <strong>{{ __('public.help_card_courses_title') }}</strong>
                        <p>{{ __('public.help_card_courses_desc') }}</p>
                    </a>
                    @else
                    <a href="{{ route('public.instructors.index') }}" class="m2g-pub-help-card">
                        <span class="m2g-pub-help-card__icon"><i class="fas fa-chalkboard-user"></i></span>
                        <strong>{{ __('public.help_card_instructors_title') }}</strong>
                        <p>{{ __('public.help_card_instructors_desc') }}</p>
                    </a>
                    @endif
                    <a href="{{ route('public.contact') }}" class="m2g-pub-help-card">
                        <span class="m2g-pub-help-card__icon"><i class="fas fa-envelope"></i></span>
                        <strong>{{ __('public.help_card_contact_title') }}</strong>
                        <p>{{ __('public.help_card_contact_desc') }}</p>
                    </a>
                </div>

                <h2 class="m2g-pub-help-section-title">{{ __('public.help_topics_title') }}</h2>
                <div class="m2g-pub-help-topics">
                    @foreach(range(1, 5) as $i)
                    <article class="m2g-pub-help-topic">
                        <span class="m2g-pub-help-topic__icon"><i class="fas fa-{{ $studentTopicIcons[$i - 1] }}"></i></span>
                        <div>
                            <h3>{{ __('public.help_topic_'.$i.'_title') }}</h3>
                            <p>{{ __('public.help_topic_'.$i.'_desc') }}</p>
                        </div>
                    </article>
                    @endforeach
                </div>

                <h2 class="m2g-pub-help-section-title">{{ __('public.help_steps_title') }}</h2>
                <ol class="m2g-pub-help-steps">
                    @foreach(range(1, 4) as $step)
                    <li>
                        <strong>{{ __('public.help_step_'.$step.'_title') }}</strong>
                        <span>{{ __('public.help_step_'.$step.'_desc') }}</span>
                    </li>
                    @endforeach
                </ol>
            </div>

            {{-- Teacher path --}}
            <div x-show="audience === 'teacher'" x-cloak>
                <h2 class="m2g-pub-help-section-title m2g-pub-help-section-title--first">{{ __('public.help_start_title') }}</h2>
                <div class="m2g-pub-help-cards">
                    <a href="{{ route('tutor.apply') }}" class="m2g-pub-help-card">
                        <span class="m2g-pub-help-card__icon"><i class="fas fa-file-signature"></i></span>
                        <strong>{{ __('public.help_card_apply_title') }}</strong>
                        <p>{{ __('public.help_card_apply_desc') }}</p>
                    </a>
                    <a href="{{ route('tutor.policy') }}" class="m2g-pub-help-card">
                        <span class="m2g-pub-help-card__icon"><i class="fas fa-shield-halved"></i></span>
                        <strong>{{ __('public.teacher_policy') }}</strong>
                        <p>{{ __('public.audience_teacher_desc') }}</p>
                    </a>
                    <a href="{{ route('public.contact') }}" class="m2g-pub-help-card">
                        <span class="m2g-pub-help-card__icon"><i class="fas fa-envelope"></i></span>
                        <strong>{{ __('public.help_card_contact_title') }}</strong>
                        <p>{{ __('public.help_card_contact_desc') }}</p>
                    </a>
                </div>

                <h2 class="m2g-pub-help-section-title">{{ __('public.help_topics_title') }}</h2>
                <div class="m2g-pub-help-topics">
                    @foreach(range(1, 5) as $i)
                    <article class="m2g-pub-help-topic">
                        <span class="m2g-pub-help-topic__icon m2g-pub-help-topic__icon--teacher"><i class="fas fa-{{ $teacherTopicIcons[$i - 1] }}"></i></span>
                        <div>
                            <h3>{{ __('public.help_teacher_topic_'.$i.'_title') }}</h3>
                            <p>{{ __('public.help_teacher_topic_'.$i.'_desc') }}</p>
                        </div>
                    </article>
                    @endforeach
                </div>

                <h2 class="m2g-pub-help-section-title">{{ __('public.help_steps_title') }}</h2>
                <ol class="m2g-pub-help-steps">
                    @foreach(range(1, 4) as $step)
                    <li>
                        <strong>{{ __('public.help_teacher_step_'.$step.'_title') }}</strong>
                        <span>{{ __('public.help_teacher_step_'.$step.'_desc') }}</span>
                    </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="m2g-pub-sub-final">
    <div class="m2g-pub-container m2g-pub-reveal">
        <div class="m2g-pub-sub-final__box">
            <h2>{{ __('public.help_cta_title') }}</h2>
            <p>{{ __('public.help_cta_desc') }}</p>
            <div class="m2g-pub-sub-final__actions">
                <a href="{{ route('public.contact') }}" class="m2g-pub-btn m2g-pub-btn--yellow">
                    <i class="fas fa-paper-plane"></i> {{ __('public.help_cta_btn') }}
                </a>
                <a href="{{ route('public.faq') }}" class="m2g-pub-btn m2g-pub-btn--ghost-light">
                    <i class="fas fa-circle-question"></i> {{ __('public.faq_page_title') }}
                </a>
            </div>
        </div>
    </div>
</section>

</main>

@include('landing.m2g.footer')
@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
<style>[x-cloak]{display:none!important}</style>
</body>
</html>
