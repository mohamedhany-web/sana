@php
    $faqs = [
        ['q' => __('public.home_faq_1_q'), 'a' => __('public.home_faq_1_a')],
        ['q' => __('public.home_faq_2_q'), 'a' => __('public.home_faq_2_a')],
        ['q' => __('public.home_faq_3_q'), 'a' => __('public.home_faq_3_a')],
        ['q' => __('public.home_faq_4_q'), 'a' => __('public.home_faq_4_a')],
        ['q' => __('public.home_faq_5_q'), 'a' => __('public.home_faq_5_a')],
    ];
@endphp
<section class="m2g-sec m2g-sec--white m2g-reveal" id="faq">
    <div class="m2g-wrap">
        <div class="m2g-sec__head m2g-reveal">
            <h2>{{ __('public.home_faq_block_title') }}</h2>
            <p>{{ __('public.home_faq_block_sub') }}</p>
        </div>
        <div class="m2g-faq m2g-reveal-stagger">
            @foreach($faqs as $faq)
                <details class="m2g-reveal">
                    <summary>{{ $faq['q'] }}</summary>
                    <p>{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
