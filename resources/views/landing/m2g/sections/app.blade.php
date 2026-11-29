<section class="m2g-pub-section" id="app">
    <div class="m2g-pub-container">
        <div class="m2g-pub-app-m m2g-pub-reveal">
            <div class="m2g-pub-app-m__content">
                <h2>{{ __('public.home_app_title') }}<br><span class="hl">{{ __('public.home_app_title_hl') }}</span></h2>
                <p>{{ str_replace(':brand', config('app.name'), __('public.home_app_sub')) }}</p>
                <div class="m2g-pub-app-m__stores">
                    <span class="store"><i class="fab fa-apple"></i> App Store</span>
                    <span class="store"><i class="fab fa-google-play"></i> Google Play</span>
                </div>
            </div>
            <div class="m2g-pub-app-m__phone">
                @php
                    $heroChar = public_static_exists('img/m2g/landing-hero-boy.png')
                        ? public_static_url('img/m2g/landing-hero-boy.png')
                        : public_static_url('img/m2g/hero-boy.png');
                @endphp
                <img src="{{ $heroChar }}" alt="" class="m2g-pub-app-m__char">
                <div class="m2g-pub-app-m__device">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=320&auto=format&fit=crop&q=80" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
