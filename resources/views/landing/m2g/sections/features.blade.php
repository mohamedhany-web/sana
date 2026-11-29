@php
    $features = [
        ['emoji' => '🗺️', 'bg' => '#EDE9FE', 'title' => __('public.home_feature_1_title'), 'desc' => __('public.home_feature_1_desc')],
        ['emoji' => '🎧', 'bg' => '#DBEAFE', 'title' => __('public.home_feature_2_title'), 'desc' => __('public.home_feature_2_desc')],
        ['emoji' => '📜', 'bg' => '#FEF3C7', 'title' => __('public.home_feature_3_title'), 'desc' => __('public.home_feature_3_desc')],
        ['emoji' => '📊', 'bg' => '#D1FAE5', 'title' => __('public.home_feature_4_title'), 'desc' => __('public.home_feature_4_desc')],
        ['emoji' => '📈', 'bg' => '#FCE7F3', 'title' => __('public.home_feature_5_title'), 'desc' => __('public.home_feature_5_desc')],
        ['emoji' => '🎬', 'bg' => '#E0E7FF', 'title' => __('public.home_feature_6_title'), 'desc' => __('public.home_feature_6_desc')],
    ];
@endphp
<section class="m2g-pub-section m2g-pub-section--white" id="features">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-reveal">
            <h2 class="m2g-pub-head__title">{{ __('public.home_features_title') }} <span class="hl">{{ __('public.home_features_title_hl') }}</span></h2>
            <span class="m2g-pub-head__line"></span>
        </div>
        <div class="m2g-pub-features-m">
            @foreach($features as $f)
            <article class="m2g-pub-feature-m m2g-pub-reveal">
                <div class="m2g-pub-feature-m__icon" style="background:{{ $f['bg'] }}">{{ $f['emoji'] }}</div>
                <h3>{{ $f['title'] }}</h3>
                <p>{{ $f['desc'] }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>
