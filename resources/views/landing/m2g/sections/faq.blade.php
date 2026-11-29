@php
    $faqs = [
        ['q' => __('public.home_faq_1_q'), 'a' => __('public.home_faq_1_a')],
        ['q' => __('public.home_faq_2_q'), 'a' => __('public.home_faq_2_a')],
        ['q' => __('public.home_faq_3_q'), 'a' => __('public.home_faq_3_a')],
        ['q' => __('public.home_faq_4_q'), 'a' => __('public.home_faq_4_a')],
        ['q' => __('public.home_faq_5_q'), 'a' => __('public.home_faq_5_a')],
    ];
    $faqChar = public_static_exists('img/m2g/landing-hero-boy.png')
        ? public_static_url('img/m2g/landing-hero-boy.png')
        : public_static_url('img/m2g/hero-boy.png');
@endphp
<section class="m2g-pub-section m2g-pub-section--white" id="faq">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-reveal">
            <h2 class="m2g-pub-head__title">{{ __('public.home_faq_title') }} <span class="hl">{{ __('public.home_faq_title_hl') }}</span></h2>
            <span class="m2g-pub-head__line"></span>
        </div>
        <div class="m2g-pub-faq-m m2g-pub-reveal">
            <div class="m2g-pub-faq-m__visual">
                <img src="{{ $faqChar }}" alt="">
                <span class="bubble bubble--1">🤔</span>
                <span class="bubble bubble--2">💡</span>
            </div>
            <div class="m2g-pub-faq" id="m2g-pub-faq">
                @foreach($faqs as $i => $faq)
                <div class="m2g-pub-faq-item {{ $i === 0 ? 'is-open' : '' }}">
                    <button type="button" class="m2g-pub-faq-q">{{ $faq['q'] }} <i class="fas fa-chevron-down"></i></button>
                    <div class="m2g-pub-faq-a">{{ $faq['a'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
