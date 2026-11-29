@php
    $coursesUrl = Route::has('public.courses') ? route('public.courses') : url('/courses');
    $contactUrl = Route::has('public.contact') ? route('public.contact') : url('/contact');
@endphp
{{-- Path-gate UX: first action = choose recorded vs live --}}
<section class="m2g-gate" id="top">
    <div class="m2g-gate__intro">
        <p class="m2g-gate__brand">math<span>2</span>go</p>
        <h1 class="m2g-gate__ask">{{ __('public.gate_ask') }}</h1>
        <p class="m2g-gate__hint">{{ __('public.gate_hint') }}</p>
    </div>
    <div class="m2g-gate__panels">
        <a href="{{ $coursesUrl }}" class="m2g-gate__panel m2g-gate__panel--rec">
            <span class="m2g-gate__kicker"><i class="fas fa-play" aria-hidden="true"></i> {{ __('public.path_recorded_kicker') }}</span>
            <div>
                <h2>{{ __('public.path_recorded_title') }}</h2>
                <p>{{ __('public.path_recorded_desc') }}</p>
                <div class="m2g-gate__meta">
                    <span>{{ __('public.path_recorded_chip_1') }}</span>
                    <span>{{ __('public.path_recorded_chip_2') }}</span>
                </div>
            </div>
            <div class="m2g-gate__go">{{ __('public.path_recorded_cta') }} <span>←</span></div>
        </a>
        <a href="{{ $contactUrl }}" class="m2g-gate__panel m2g-gate__panel--live">
            <span class="m2g-gate__kicker"><i class="fas fa-video" aria-hidden="true"></i> {{ __('public.path_live_kicker') }}</span>
            <div>
                <h2>{{ __('public.path_live_title') }}</h2>
                <p>{{ __('public.path_live_desc') }}</p>
                <div class="m2g-gate__meta">
                    <span>{{ __('public.path_live_chip_1') }}</span>
                    <span>{{ __('public.path_live_chip_2') }}</span>
                </div>
            </div>
            <div class="m2g-gate__go">{{ __('public.path_live_cta') }} <span>←</span></div>
        </a>
    </div>
</section>
