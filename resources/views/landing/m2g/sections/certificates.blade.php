<section class="m2g-pub-section" id="achievements">
    <div class="m2g-pub-container">
        <div class="m2g-pub-achieve-box m2g-pub-reveal">
            <div class="m2g-pub-achieve-box__glow m2g-pub-achieve-box__glow--1"></div>
            <div class="m2g-pub-achieve-box__glow m2g-pub-achieve-box__glow--2"></div>
            <div class="m2g-pub-achieve-box__inner">
                <div class="m2g-pub-achieve-box__content">
                    <span class="m2g-pub-achieve-box__tag"><i class="fas fa-certificate"></i> {{ __('public.home_certs_tag') }}</span>
                    <h2 class="m2g-pub-achieve-box__title">{{ __('public.home_certs_title') }} <span class="hl">{{ __('public.home_certs_title_hl') }}</span></h2>
                    <p class="m2g-pub-achieve-box__desc">{{ __('public.home_certs_desc') }}</p>
                    <ul class="m2g-pub-achieve-box__highlights">
                        <li><i class="fas fa-check-circle"></i> {{ __('public.home_certs_b1') }}</li>
                        <li><i class="fas fa-qrcode"></i> {{ __('public.home_certs_b2') }}</li>
                        <li><i class="fas fa-shield-check"></i> {{ __('public.home_certs_b3') }}</li>
                    </ul>
                </div>
                <div class="m2g-pub-achieve-box__visual" aria-hidden="true">
                    <div class="m2g-pub-cert-mock">
                        <div class="m2g-pub-cert-mock__corner m2g-pub-cert-mock__corner--tl"></div>
                        <div class="m2g-pub-cert-mock__corner m2g-pub-cert-mock__corner--tr"></div>
                        <div class="m2g-pub-cert-mock__corner m2g-pub-cert-mock__corner--bl"></div>
                        <div class="m2g-pub-cert-mock__corner m2g-pub-cert-mock__corner--br"></div>
                        <div class="m2g-pub-cert-mock__seal"><i class="fas fa-star"></i></div>
                        <p class="m2g-pub-cert-mock__label">{{ __('public.home_certs_mock_label') }}</p>
                        <h3 class="m2g-pub-cert-mock__brand">{{ config('app.name') }}</h3>
                        <div class="m2g-pub-cert-mock__line"></div>
                        <p class="m2g-pub-cert-mock__to">{{ __('public.home_certs_mock_to') }}</p>
                        <p class="m2g-pub-cert-mock__name">{{ __('public.home_certs_mock_name') }}</p>
                        <p class="m2g-pub-cert-mock__course">{{ __('public.home_certs_mock_course') }}</p>
                        <div class="m2g-pub-cert-mock__footer">
                            <span><i class="fas fa-qrcode"></i> {{ __('public.home_certs_mock_verify') }}</span>
                            <span><i class="fas fa-shield-check"></i> {{ __('public.home_certs_mock_issued') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
