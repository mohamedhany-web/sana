@extends('layouts.app')

@section('title', __('student.my_courses_active_title'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('student.my_courses_active_title') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('student.my_courses_subtitle') }}</p>
        </div>
        <div class="m2g-app-page-head__actions">
            <a href="{{ route('public.courses') }}" class="m2g-app-page-head__btn">
                <i class="fas fa-th-large"></i>
                {{ __('student.browse_courses') }}
            </a>
        </div>
    </header>

    <div class="m2g-app-stats-row">
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--purple" aria-hidden="true">
                <i class="fas fa-book-open"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $stats['total_active'] }}</strong>
                <span>{{ __('student.active_label') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--green" aria-hidden="true">
                <i class="fas fa-check-circle"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $stats['total_completed'] }}</strong>
                <span>{{ __('student.completed') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--gold" aria-hidden="true">
                <i class="fas fa-clock"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $stats['total_hours'] }}</strong>
                <span>{{ __('student.hours_label') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--amber" aria-hidden="true">
                <i class="fas fa-chart-line"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $stats['avg_progress'] }}%</strong>
                <span>{{ __('student.avg_progress_label') }}</span>
            </div>
        </div>
    </div>

    @if($activeCourses->count() > 0)
        <section class="m2g-app-section">
            <h2 class="m2g-app-section-title">📚 {{ __('student.my_courses_active_title') }}</h2>

            <div class="m2g-app-courses-grid">
                @foreach($activeCourses as $course)
                    @php
                        $progress = (int) ($course->pivot->progress ?? 0);
                        $isCompleted = $progress >= 100;
                    @endphp
                    <a href="{{ route('my-courses.show', $course) }}" class="m2g-app-course-card">
                        <div class="m2g-app-course-card__thumb">
                            @if($course->thumbnail)
                                <img src="{{ public_storage_url($course->thumbnail) }}" alt="{{ $course->title }}" loading="lazy">
                            @else
                                <div class="m2g-app-course-card__thumb-fallback">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>{{ $course->academicSubject->name ?? __('student.course_fallback') }}</span>
                                </div>
                            @endif
                            <span class="m2g-app-course-card__badge {{ $isCompleted ? 'm2g-app-course-card__badge--done' : 'm2g-app-course-card__badge--active' }}">
                                <i class="fas {{ $isCompleted ? 'fa-check-circle' : 'fa-play-circle' }}"></i>
                                {{ $isCompleted ? __('student.completed_badge') : __('student.active_badge') }}
                            </span>
                        </div>

                        <div class="m2g-app-course-card__body">
                            <h3 class="m2g-app-course-card__title">{{ $course->title }}</h3>
                            <p class="m2g-app-course-card__meta">
                                {{ $course->academicSubject->name ?? '—' }}
                                · {{ $course->teacher->name ?? '—' }}
                                · {{ $course->lessons->count() }} {{ __('student.lesson_singular') }}
                            </p>

                            <div class="m2g-app-course-card__stats">
                                <span>{{ __('student.progress') }} <strong>{{ $progress }}%</strong></span>
                                <span class="points">
                                    <i class="fas fa-star"></i>
                                    {{ number_format((float) ($course->student_points ?? 0), 0) }}
                                </span>
                            </div>

                            <div class="m2g-app-course-card__bar" role="progressbar" aria-valuenow="{{ min($progress, 100) }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="m2g-app-course-card__bar-fill" style="width: {{ min($progress, 100) }}%;"></div>
                            </div>

                            <span class="m2g-app-course-card__cta">
                                <i class="fas fa-play"></i>
                                {{ __('student.continue_learning') }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if($activeCourses->hasPages())
                <div class="m2g-app-pagination">
                    {{ $activeCourses->links() }}
                </div>
            @endif
        </section>
    @else
        <div class="m2g-app-empty">
            <div class="m2g-app-empty__icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h3>{{ __('student.no_active_courses_my') }}</h3>
            <p>{{ __('student.no_active_courses_desc') }}</p>
            <a href="{{ route('public.courses') }}" class="m2g-app-empty__btn">
                <i class="fas fa-search"></i>
                {{ __('student.browse_courses_btn') }}
            </a>
        </div>
    @endif
</div>
@endsection
