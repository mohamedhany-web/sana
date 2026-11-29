@php
    $items = ($homeTestimonials ?? collect())->take(16);
    $loopItems = $items->isNotEmpty() ? $items->concat($items) : collect();
@endphp
@if($items->isNotEmpty())
<section class="m2g-sec m2g-sec--white m2g-reveal" id="testimonials">
    <div class="m2g-wrap">
        <div class="m2g-sec__row m2g-reveal">
            <div class="m2g-sec__head">
                <h2>{{ __('public.home_testimonials_heading') }}</h2>
                <p>{{ __('public.home_testimonials_sub') }}</p>
            </div>
            <a class="m2g-link" href="{{ route('public.testimonials') }}">
                {{ __('public.home_testimonials_all_link') }}
                <i class="fas fa-arrow-{{ str_starts_with((string) app()->getLocale(), 'en') ? 'right' : 'left' }}"></i>
            </a>
        </div>

        <div class="m2g-tcar" data-m2g-testimonials>
                <button type="button" class="m2g-tcar__nav m2g-tcar__nav--prev" aria-label="{{ str_starts_with((string) app()->getLocale(), 'en') ? 'Previous' : 'السابق' }}">
                    <i class="fas fa-chevron-{{ str_starts_with((string) app()->getLocale(), 'en') ? 'left' : 'right' }}"></i>
                </button>
                <div class="m2g-tcar__viewport">
                    <div class="m2g-tcar__track" data-m2g-track>
                        @foreach($loopItems as $t)
                            <article class="m2g-tcard{{ $t->is_featured ? ' is-featured' : '' }}">
                                @if($t->isImageType() && $t->publicImageUrl())
                                    <div class="m2g-tcard__media">
                                        <img src="{{ $t->publicImageUrl() }}" alt="" loading="lazy" decoding="async">
                                    </div>
                                @else
                                    <div class="m2g-tcard__quote" aria-hidden="true"><i class="fas fa-quote-left"></i></div>
                                @endif

                                @if($t->body)
                                    <p class="m2g-tcard__body">
                                        @if($t->isImageType())
                                            {{ Str::limit(strip_tags($t->body), 140) }}
                                        @else
                                            «{{ Str::limit(strip_tags($t->body), 220) }}»
                                        @endif
                                    </p>
                                @endif

                                <div class="m2g-tcard__foot">
                                    <div class="m2g-tcard__avatar" aria-hidden="true">
                                        {{ $t->author_name ? mb_substr($t->author_name, 0, 1) : '★' }}
                                    </div>
                                    <div class="m2g-tcard__who">
                                        <strong>{{ $t->author_name ?: __('public.home_testimonial_client') }}</strong>
                                        @if($t->role_label)
                                            <span>{{ $t->role_label }}</span>
                                        @endif
                                    </div>
                                    <div class="m2g-tcard__stars" aria-hidden="true">
                                        @for($s = 0; $s < 5; $s++)<i class="fas fa-star"></i>@endfor
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
                <button type="button" class="m2g-tcar__nav m2g-tcar__nav--next" aria-label="{{ str_starts_with((string) app()->getLocale(), 'en') ? 'Next' : 'التالي' }}">
                    <i class="fas fa-chevron-{{ str_starts_with((string) app()->getLocale(), 'en') ? 'right' : 'left' }}"></i>
                </button>
            </div>
    </div>
</section>
@endif
