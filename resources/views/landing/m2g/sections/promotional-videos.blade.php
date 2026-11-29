<section class="m2g-pub-section m2g-pub-section--white m2g-pub-promo-videos" id="promo-videos">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-reveal">
            <h2 class="m2g-pub-head__title">{{ __('public.home_promo_title') }} <span class="hl">{{ __('public.home_promo_title_hl') }}</span></h2>
            <span class="m2g-pub-head__line"></span>
            <p class="m2g-pub-head__sub">{{ __('public.home_promo_sub') }}</p>
        </div>

        <div class="m2g-pub-promo-videos__shell m2g-pub-reveal">
            @if($promotionalVideos->count() > 1)
            <button type="button" class="m2g-pub-promo-videos__nav m2g-pub-promo-videos__nav--prev" aria-label="{{ __('public.home_promo_prev') }}" data-promo-scroll="prev">
                <i class="fas fa-chevron-{{ app()->getLocale() === 'en' ? 'left' : 'right' }}"></i>
            </button>
            @endif

            <div class="m2g-pub-promo-videos__viewport">
                <div class="m2g-pub-promo-videos__track{{ $promotionalVideos->count() === 1 ? ' m2g-pub-promo-videos__track--single' : '' }}" id="m2g-pub-promo-videos-track">
                    @foreach($promotionalVideos as $video)
                        @php $embed = $video->embedUrl(); @endphp
                        @if($embed)
                        <article class="m2g-pub-promo-videos__card">
                            <div class="m2g-pub-promo-videos__frame">
                                <iframe
                                    src="{{ $embed }}"
                                    title="{{ $video->title }}"
                                    loading="lazy"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen
                                ></iframe>
                            </div>
                            <div class="m2g-pub-promo-videos__meta">
                                <h3 class="m2g-pub-promo-videos__title">{{ $video->title }}</h3>
                                @if(filled($video->description))
                                    <p class="m2g-pub-promo-videos__desc">{{ $video->description }}</p>
                                @endif
                            </div>
                        </article>
                        @endif
                    @endforeach
                </div>
            </div>

            @if($promotionalVideos->count() > 1)
            <button type="button" class="m2g-pub-promo-videos__nav m2g-pub-promo-videos__nav--next" aria-label="{{ __('public.home_promo_next') }}" data-promo-scroll="next">
                <i class="fas fa-chevron-{{ app()->getLocale() === 'en' ? 'right' : 'left' }}"></i>
            </button>
            @endif
        </div>

        @if($promotionalVideos->count() > 1)
            <p class="m2g-pub-promo-videos__hint m2g-pub-reveal">
                <i class="fas fa-arrows-alt-h"></i>
                {{ __('public.home_promo_swipe_hint') }}
            </p>
        @endif
    </div>
</section>

<script>
(function () {
    var track = document.getElementById('m2g-pub-promo-videos-track');
    if (!track) return;

    var step = function () {
        var card = track.querySelector('.m2g-pub-promo-videos__card');
        if (!card) return 320;
        var style = window.getComputedStyle(track);
        var gap = parseFloat(style.columnGap || style.gap || '16') || 16;
        return card.offsetWidth + gap;
    };

    document.querySelectorAll('[data-promo-scroll]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var rtl = document.documentElement.dir === 'rtl';
            var dir = btn.getAttribute('data-promo-scroll') === 'next' ? 1 : -1;
            if (rtl) dir *= -1;
            track.scrollBy({ left: dir * step(), behavior: 'smooth' });
        });
    });
})();
</script>
