<section class="m2g-pub-section" id="testimonials">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head m2g-pub-reveal">
            <h2 class="m2g-pub-head__title">{{ __('public.home_testimonials_title') }} <span class="hl">{{ __('public.home_testimonials_title_hl') }}</span></h2>
            <span class="m2g-pub-head__line"></span>
        </div>
        <div class="m2g-pub-test-m">
            @foreach(($homeTestimonials ?? collect())->take(3) as $t)
            <article class="m2g-pub-test-m__card m2g-pub-reveal">
                <div class="quote"><i class="fas fa-quote-right"></i></div>
                <p>«{{ Str::limit(strip_tags($t->body ?? ''), 160) }}»</p>
                <div class="stars">@for($s=0;$s<5;$s++)<i class="fas fa-star"></i>@endfor</div>
                <div class="author">
                    @if($t->isImageType() && $t->publicImageUrl())
                        <img src="{{ $t->publicImageUrl() }}" alt="">
                    @else
                        <span class="av">{{ $t->author_name ? mb_substr($t->author_name, 0, 1) : '?' }}</span>
                    @endif
                    <div><strong>{{ $t->author_name ?? __('public.home_testimonial_client') }}</strong>@if($t->role_label)<small>{{ $t->role_label }}</small>@endif</div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
