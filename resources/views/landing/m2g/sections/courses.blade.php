@if(($featuredCourses ?? collect())->isNotEmpty())
<section class="m2g-pub-section m2g-pub-section--white" id="courses">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head-row m2g-pub-reveal">
            <div class="m2g-pub-head">
                <h2 class="m2g-pub-head__title">{{ __('public.home_courses_title') }} <span class="hl">{{ __('public.home_courses_title_hl') }}</span></h2>
                <span class="m2g-pub-head__line"></span>
            </div>
            <a href="{{ route('public.courses') }}" class="m2g-pub-link-more">{{ __('public.view_all') }} <i class="fas fa-arrow-{{ app()->getLocale() === 'en' ? 'right' : 'left' }}"></i></a>
        </div>
        <div class="m2g-pub-courses-m">
            @foreach(($featuredCourses ?? collect())->take(3) as $course)
                @include('landing.m2g.partials.course-card', ['course' => $course, 'featured' => (bool) ($course->is_featured ?? false)])
            @endforeach
        </div>
    </div>
</section>
@endif
