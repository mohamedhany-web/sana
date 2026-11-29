@php
    $courses = ($featuredCourses ?? collect())->take(6);
    $arrow = str_starts_with((string) app()->getLocale(), 'en') ? 'right' : 'left';
@endphp
<section class="m2g-sec m2g-reveal" id="discover">
    <div class="m2g-wrap">
        <div class="m2g-sec__row m2g-reveal">
            <div class="m2g-sec__head">
                <h2>{{ __('public.home_discover_rec_title') }}</h2>
                <p>{{ __('public.home_discover_rec_sub') }}</p>
            </div>
            <a class="m2g-link" href="{{ route('public.courses') }}">
                {{ __('public.view_all') }} <i class="fas fa-arrow-{{ $arrow }}"></i>
            </a>
        </div>

        @if($courses->isNotEmpty())
            <div class="m2g-rail m2g-reveal-stagger" aria-label="{{ __('public.home_discover_rec_title') }}">
                @foreach($courses as $course)
                    @php
                        $title = $course->title ?? __('public.course');
                        $url = route('public.course.show', $course->id);
                        $instructor = $course->instructor->name ?? null;
                    @endphp
                    <a href="{{ $url }}" class="m2g-card m2g-reveal">
                        <div class="m2g-card__media">
                            <span class="m2g-card__tag m2g-card__tag--rec">{{ __('public.path_recorded_kicker') }}</span>
                        </div>
                        <div class="m2g-card__body">
                            <h3>{{ Str::limit($title, 42) }}</h3>
                            <p>{{ $instructor ? Str::limit($instructor, 28) : __('public.path_recorded_chip_2') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="m2g-empty m2g-reveal">
                <strong>{{ __('public.home_discover_rec_empty_title') }}</strong>
                {{ __('public.home_discover_rec_empty_desc') }}
                <div style="margin-top:14px">
                    <a href="{{ route('public.courses') }}" class="m2g-btn m2g-btn--ink">{{ __('public.path_recorded_cta') }}</a>
                </div>
            </div>
        @endif

        <div class="m2g-sec__row m2g-reveal" style="margin-top:40px">
            <div class="m2g-sec__head">
                <h2>{{ __('public.home_discover_live_title') }}</h2>
                <p>{{ __('public.home_discover_live_sub') }}</p>
            </div>
            <a class="m2g-link" href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one') }}">
                {{ __('public.view_all') }} <i class="fas fa-arrow-{{ $arrow }}"></i>
            </a>
        </div>

        <div class="m2g-rail m2g-reveal-stagger" aria-label="{{ __('public.home_discover_live_title') }}">
            <a href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('small_group') }}" class="m2g-card m2g-reveal">
                <div class="m2g-card__media m2g-card__media--live">
                    <span class="m2g-card__tag m2g-card__tag--live">{{ __('public.path_live_chip_1') }}</span>
                </div>
                <div class="m2g-card__body">
                    <h3>{{ __('public.home_live_group_title') }}</h3>
                    <p>{{ __('public.home_live_group_desc') }}</p>
                </div>
            </a>
            <a href="{{ \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one') }}" class="m2g-card m2g-reveal">
                <div class="m2g-card__media m2g-card__media--live">
                    <span class="m2g-card__tag m2g-card__tag--live">{{ __('public.path_live_chip_2') }}</span>
                </div>
                <div class="m2g-card__body">
                    <h3>{{ __('public.home_live_private_title') }}</h3>
                    <p>{{ __('public.home_live_private_desc') }}</p>
                </div>
            </a>
            <a href="{{ route('public.pricing') }}" class="m2g-card m2g-reveal">
                <div class="m2g-card__media m2g-card__media--live">
                    <span class="m2g-card__tag m2g-card__tag--live">{{ __('public.footer_pricing') }}</span>
                </div>
                <div class="m2g-card__body">
                    <h3>{{ __('public.home_live_pricing_title') }}</h3>
                    <p>{{ __('public.home_live_pricing_desc') }}</p>
                </div>
            </a>
        </div>
    </div>
</section>
