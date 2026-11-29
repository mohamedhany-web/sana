@php
    $steps = [
        ['icon' => 'fa-clipboard-check', 'title' => __('public.journey_step_1')],
        ['icon' => 'fa-user-check', 'title' => __('public.journey_step_2')],
        ['icon' => 'fa-video', 'title' => __('public.journey_step_3')],
        ['icon' => 'fa-chart-line', 'title' => __('public.journey_step_4')],
    ];
@endphp
<section class="m2g-pub-section m2g-pub-section--white" id="journey">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-reveal">
            <h2 class="m2g-pub-head__title">{{ __('public.journey_title') }} <span class="hl">{{ __('public.journey_highlight') }}</span></h2>
            <span class="m2g-pub-head__line"></span>
        </div>
        <div class="m2g-pub-journey-m m2g-pub-reveal">
            <div class="m2g-pub-journey-m__line" aria-hidden="true"></div>
            @foreach($steps as $step)
            <div class="m2g-pub-journey-m__step">
                <div class="m2g-pub-journey-m__icon"><i class="fas {{ $step['icon'] }}"></i></div>
                <span>{{ $step['title'] }}</span>
            </div>
            @endforeach
        </div>
        <div class="m2g-pub-reveal" style="margin-top:28px;display:flex;flex-direction:column;align-items:center;gap:12px">
            @include('landing.m2g.partials.site-cta-buttons')
            <a href="{{ route('public.how_it_works') }}" class="m2g-pub-link-more">{{ __('public.how_it_works_page_title') }} <i class="fas fa-arrow-{{ str_starts_with((string) app()->getLocale(), 'en') ? 'right' : 'left' }}"></i></a>
        </div>
    </div>
</section>
