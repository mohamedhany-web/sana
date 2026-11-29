@php
    $coursesUrl = route('public.courses');
    $liveUrl = \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one');
    $isEn = str_starts_with((string) app()->getLocale(), 'en');
    $logoFull = \App\Support\Math2goBrand::picture('logo_full_webp', 'logo_full_png');
@endphp
<section class="m2g-hero" id="top">
    <div class="m2g-hero__glow m2g-hero__glow--a" aria-hidden="true"></div>
    <div class="m2g-hero__glow m2g-hero__glow--b" aria-hidden="true"></div>
    <div class="m2g-hero__glow m2g-hero__glow--c" aria-hidden="true"></div>

    <div class="m2g-wrap m2g-hero__inner">
        <div class="m2g-hero__copy">
            <div class="m2g-hero__brand-mark m2g-anim m2g-anim--up" style="--d:0">
                <picture>
                    @if(!empty($logoFull['webp']))
                        <source type="image/webp" srcset="{{ $logoFull['webp'] }}">
                    @endif
                    <img
                        src="{{ $logoFull['png'] }}"
                        alt="{{ config('app.name') }}"
                        width="1774"
                        height="887"
                        decoding="async"
                        fetchpriority="high"
                    >
                </picture>
            </div>
            <h1 class="m2g-hero__title m2g-anim m2g-anim--up" style="--d:1">{{ __('public.gate_ask') }}</h1>
            <p class="m2g-hero__lead m2g-anim m2g-anim--up" style="--d:2">{{ __('public.gate_hint') }}</p>

            <form
                class="m2g-search m2g-anim m2g-anim--up"
                style="--d:3"
                method="get"
                action="{{ $coursesUrl }}"
                id="m2g-home-search"
                data-courses-action="{{ $coursesUrl }}"
                data-teachers-action="{{ $liveUrl }}"
            >
                <div class="m2g-search__modes" role="group" aria-label="{{ __('public.home_search_modes_aria') }}">
                    <button type="button" class="m2g-search__mode is-active" data-mode="courses" aria-pressed="true">
                        <i class="fas fa-play" aria-hidden="true"></i> {{ __('public.home_search_courses') }}
                    </button>
                    <button type="button" class="m2g-search__mode" data-mode="teachers" aria-pressed="false">
                        <i class="fas fa-chalkboard-teacher" aria-hidden="true"></i> {{ __('public.home_search_teachers') }}
                    </button>
                </div>
                <div class="m2g-search__row">
                    <label class="m2g-search__field">
                        <i class="fas fa-search" aria-hidden="true"></i>
                        <input
                            type="search"
                            name="q"
                            autocomplete="off"
                            placeholder="{{ __('public.home_search_placeholder') }}"
                            aria-label="{{ __('public.home_search_placeholder') }}"
                        >
                    </label>
                    <button type="submit" class="m2g-search__submit">
                        {{ __('public.home_search_btn') }}
                        <i class="fas fa-arrow-{{ $isEn ? 'right' : 'left' }}" aria-hidden="true"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="m2g-chooser m2g-anim m2g-anim--up" style="--d:4" role="list">
            <a href="{{ $coursesUrl }}" class="m2g-chooser__item m2g-chooser__item--rec" role="listitem">
                <span class="m2g-chooser__icon" aria-hidden="true"><i class="fas fa-play"></i></span>
                <span class="m2g-chooser__text">
                    <span class="m2g-chooser__label">{{ __('public.path_recorded_title') }}</span>
                    <span class="m2g-chooser__desc">{{ __('public.path_recorded_desc') }}</span>
                    <span class="m2g-chooser__chips">
                        <span>{{ __('public.path_recorded_chip_1') }}</span>
                        <span>{{ __('public.path_recorded_chip_2') }}</span>
                    </span>
                </span>
                <span class="m2g-chooser__cta">{{ __('public.path_recorded_cta') }} <i class="fas fa-arrow-{{ $isEn ? 'right' : 'left' }}"></i></span>
            </a>

            <a href="{{ $liveUrl }}" class="m2g-chooser__item m2g-chooser__item--live" role="listitem">
                <span class="m2g-chooser__icon" aria-hidden="true"><i class="fas fa-video"></i></span>
                <span class="m2g-chooser__text">
                    <span class="m2g-chooser__label">{{ __('public.path_live_title') }}</span>
                    <span class="m2g-chooser__desc">{{ __('public.path_live_desc') }}</span>
                    <span class="m2g-chooser__chips">
                        <span>{{ __('public.path_live_chip_1') }}</span>
                        <span>{{ __('public.path_live_chip_2') }}</span>
                    </span>
                </span>
                <span class="m2g-chooser__cta">{{ __('public.path_live_cta') }} <i class="fas fa-arrow-{{ $isEn ? 'right' : 'left' }}"></i></span>
            </a>
        </div>
    </div>
</section>
