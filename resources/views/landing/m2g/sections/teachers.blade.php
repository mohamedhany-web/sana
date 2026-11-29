@php
    $homeInstructorsList = ($homeInstructors ?? collect())->take(5);
@endphp
@if($homeInstructorsList->isNotEmpty())
<section class="m2g-pub-section" id="instructors">
    <div class="m2g-pub-container">
        <div class="m2g-pub-head-row m2g-pub-reveal">
            <div class="m2g-pub-head">
                <h2 class="m2g-pub-head__title">{{ __('public.home_teachers_title') }} <span class="hl">{{ __('public.home_teachers_title_hl') }}</span></h2>
                <span class="m2g-pub-head__line"></span>
            </div>
            <a href="{{ route('public.instructors.index') }}" class="m2g-pub-link-more">{{ __('public.view_all') }} <i class="fas fa-arrow-{{ app()->getLocale() === 'en' ? 'right' : 'left' }}"></i></a>
        </div>
        <div class="m2g-pub-teachers-m">
            @foreach($homeInstructorsList as $p)
            @php
                $name = $p->user->name ?? __('public.home_teacher_fallback');
                $headline = $p->headline ?? __('public.home_teacher_headline_fallback');
                $photo = $p->photo_path ? $p->photo_url : null;
                $subjects = array_slice($p->public_subject_labels ?? $p->skills_list ?? [], 0, 2);
            @endphp
            <a href="{{ route('public.instructors.show', $p->user) }}" class="m2g-pub-teacher-m m2g-pub-reveal" style="text-decoration:none;color:inherit">
                <div class="m2g-pub-teacher-m__ring">
                    @if($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span class="av">{{ mb_substr($name, 0, 1) }}</span>
                    @endif
                </div>
                <h3>{{ $name }}</h3>
                <p class="role">{{ Str::limit($headline, 28) }}</p>
                @if(count($subjects) > 0)
                <p class="m2g-pub-teacher-m__tags">{{ implode(' · ', $subjects) }}</p>
                @endif
                @if(!empty($p->is_bookable))
                <span class="m2g-pub-teacher-m__book"><i class="fas fa-calendar-check"></i> {{ __('public.instructor_book_with') }}</span>
                @elseif(($p->courses_count ?? 0) > 0)
                <span class="m2g-pub-teacher-m__book"><i class="fas fa-book-open"></i> {{ __('public.home_teacher_courses_count', ['count' => (int) $p->courses_count]) }}</span>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif
