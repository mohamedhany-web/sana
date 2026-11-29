@php
    $canEnrollPublicly = $canEnrollPublicly ?? true;
    $thumbUrl = ($course->thumbnail ?? null)
        ? public_storage_url($course->thumbnail)
        : \App\Support\PublicCourseCatalog::defaultCardImage();
    $hasPreview = !empty($introEmbedUrl) || !empty($introDirectVideo);
    $courseRating = ((int) ($course->reviews_count ?? 0) > 0 && $course->rating)
        ? number_format((float) $course->rating, 1)
        : null;
@endphp
<aside class="m2g-pub-cd-sidebar m2g-pub-reveal">
    <div class="m2g-pub-cd-enroll">
        <div class="m2g-pub-cd-enroll__thumb">
            <img src="{{ $thumbUrl }}" alt="{{ $course->title }}">
        </div>
        <div class="m2g-pub-cd-enroll__body">
            <div class="m2g-pub-cd-enroll__price-head">
                @if($course->usesContactSupportPricing())
                    <span class="m2g-pub-cd-enroll__price-free"><i class="fab fa-whatsapp"></i> {{ __('public.contact_for_price') }}</span>
                @elseif($course->effectivePurchasePrice() > 0 && !($course->is_free ?? false))
                    @if($course->hasPromotionalPrice())
                        <div class="m2g-pub-cd-enroll__price-old">{{ number_format($course->listPriceAmount(), 0) }} {{ __('public.currency') }}</div>
                    @endif
                    <div class="m2g-pub-cd-enroll__price-now">
                        {{ number_format($course->effectivePurchasePrice(), 0) }}
                        <span style="font-size:0.95rem;font-weight:700;color:var(--muted)">{{ __('public.currency') }}</span>
                    </div>
                @else
                    <span class="m2g-pub-cd-enroll__price-free"><i class="fas fa-gift"></i> {{ __('public.free_price') }}</span>
                @endif
            </div>

            <div class="m2g-pub-cd-enroll__actions">
                @include('landing.m2g.partials.course-enroll-cta', ['course' => $course, 'isEnrolled' => $isEnrolled, 'block' => true, 'canEnrollPublicly' => $canEnrollPublicly])
                @if($hasPreview)
                    <a href="#course-preview" class="m2g-pub-course-cta m2g-pub-course-cta--outline m2g-pub-course-cta--block">
                        <i class="fas fa-circle-play"></i>
                        <span>{{ __('public.course_preview') }}</span>
                    </a>
                @endif
            </div>

            @if($canEnrollPublicly)
            <div class="m2g-pub-cd-enroll__trust">
                <div class="m2g-pub-cd-enroll__trust-item"><i class="fas fa-shield-check"></i> {{ __('public.refund_guarantee_7') }}</div>
                <div class="m2g-pub-cd-enroll__trust-item"><i class="fas fa-certificate"></i> {{ __('public.digital_certificate_verifiable') }}</div>
                <div class="m2g-pub-cd-enroll__trust-item"><i class="fas fa-infinity"></i> {{ __('public.lifetime_access') }}</div>
            </div>
            @endif

            <div class="m2g-pub-cd-enroll__stats">
                @if((int) ($course->lessons_count ?? 0) > 0)
                <div class="m2g-pub-cd-enroll__stat"><strong>{{ $course->lessons_count }}</strong> {{ __('public.lecture_single') }}</div>
                @endif
                @if((int) ($course->duration_hours ?? 0) > 0)
                <div class="m2g-pub-cd-enroll__stat"><strong>{{ $course->duration_hours }}</strong> {{ __('public.hours') }}</div>
                @endif
                @if((int) ($course->students_count ?? 0) > 0)
                <div class="m2g-pub-cd-enroll__stat"><strong>{{ number_format($course->students_count) }}</strong> {{ __('public.stat_students') }}</div>
                @endif
                @if($courseRating)
                <div class="m2g-pub-cd-enroll__stat"><strong>{{ $courseRating }}</strong> {{ __('public.stat_rating') }}</div>
                @endif
            </div>
        </div>
    </div>

    @if(isset($relatedCourses) && $relatedCourses->isNotEmpty())
        <div class="m2g-pub-cd-section m2g-pub-reveal" style="margin-top:20px;padding:20px">
            <h3 class="m2g-pub-cd-section__title" style="margin-bottom:14px;font-size:1rem">{{ __('public.related_courses') }}</h3>
            <div class="m2g-pub-cd-related">
                @foreach($relatedCourses->take(3) as $related)
                    @php
                        $relThumb = $related->thumbnail ? public_storage_url($related->thumbnail) : \App\Support\PublicCourseCatalog::defaultCardImage();
                    @endphp
                    <a href="{{ route('public.course.show', $related->id) }}" class="m2g-pub-cd-related-item">
                        <img src="{{ $relThumb }}" alt="" loading="lazy">
                        <div>
                            <strong style="font-size:0.82rem;line-height:1.4;display:block">{{ Str::limit($related->title, 48) }}</strong>
                            <span style="font-size:0.72rem;color:var(--p);font-weight:800">{{ number_format($related->effectivePurchasePrice(), 0) }} {{ __('public.currency') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</aside>
