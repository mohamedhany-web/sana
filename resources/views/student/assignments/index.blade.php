@extends('layouts.app')

@section('title', __('واجباتي'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
@php
    $pendingCount = $assignments->filter(fn ($a) => ! ($a->my_submission ?? null))->count();
    $submittedCount = $assignments->filter(fn ($a) => ($a->my_submission->status ?? null) === 'submitted')->count();
    $gradedCount = $assignments->filter(fn ($a) => ($a->my_submission->status ?? null) === 'graded')->count();
    $returnedCount = $assignments->filter(fn ($a) => ($a->my_submission->status ?? null) === 'returned')->count();
@endphp

<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('واجباتي') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('الواجبات المنشورة في كورساتك المسجّل بها') }}</p>
        </div>
        <div class="m2g-app-page-head__actions">
            <a href="{{ route('my-courses.index') }}" class="m2g-app-page-head__btn">
                <i class="fas fa-book-open"></i>
                كورساتي
            </a>
        </div>
    </header>

    <div class="m2g-app-stats-row">
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--purple" aria-hidden="true">
                <i class="fas fa-tasks"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $assignments->count() }}</strong>
                <span>{{ __('إجمالي الواجبات') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--amber" aria-hidden="true">
                <i class="fas fa-hourglass-half"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $pendingCount }}</strong>
                <span>{{ __('لم يُسلَّم') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--gold" aria-hidden="true">
                <i class="fas fa-paper-plane"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $submittedCount }}</strong>
                <span>{{ __('قيد التصحيح') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--green" aria-hidden="true">
                <i class="fas fa-check-circle"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $gradedCount + $returnedCount }}</strong>
                <span>{{ __('مُقيَّم / مُعاد') }}</span>
            </div>
        </div>
    </div>

    @if($assignments->isEmpty())
        <div class="m2g-app-empty">
            <div class="m2g-app-empty__icon">
                <i class="fas fa-tasks"></i>
            </div>
            <h3>{{ __('لا توجد واجبات متاحة حالياً') }}</h3>
            <p>{{ __('ستظهر الواجبات هنا عند نشرها في كورساتك') }}</p>
            <a href="{{ route('my-courses.index') }}" class="m2g-app-empty__btn">
                <i class="fas fa-book-open"></i>
                كورساتي
            </a>
        </div>
    @else
        <section class="m2g-app-section">
            <h2 class="m2g-app-section-title">📝 قائمة الواجبات</h2>
            <div class="m2g-app-session-list">
                @foreach($assignments as $assignment)
                    @php
                        $sub = $assignment->my_submission ?? null;
                        $courseTitle = $assignment->course->title ?? __('كورس');
                    @endphp
                    <a href="{{ route('student.assignments.show', $assignment) }}" class="m2g-app-session-card">
                        <div class="m2g-app-session-card__row">
                            <div class="m2g-app-session-card__main">
                                <div class="m2g-app-live-card__badges">
                                    @if(! $sub)
                                        <span class="m2g-app-badge m2g-app-badge--pending">{{ __('لم يُسلَّم') }}</span>
                                    @elseif($sub->status === 'submitted')
                                        <span class="m2g-app-badge m2g-app-badge--submitted">{{ __('قيد التصحيح') }}</span>
                                    @elseif($sub->status === 'graded')
                                        <span class="m2g-app-badge m2g-app-badge--graded">
 {{ __('مُقيَّم') }}{{ $sub->score !== null ? ' — '.$sub->score.'/'.$assignment->max_score : '' }}
                                        </span>
                                    @elseif($sub->status === 'returned')
                                        <span class="m2g-app-badge m2g-app-badge--returned">{{ __('مُعاد للتعديل') }}</span>
                                    @endif
                                    <span class="m2g-app-badge m2g-app-badge--course">{{ $courseTitle }}</span>
                                </div>
                                <h3 class="m2g-app-session-card__title">{{ $assignment->title }}</h3>
                                @if($assignment->due_date)
                                    <div class="m2g-app-session-card__details">
                                        <span>
                                            <i class="fas fa-clock"></i>
 {{ __('التسليم:') }} {{ $assignment->due_date->timezone(config('app.timezone'))->format('Y-m-d H:i') }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <span class="m2g-app-session-card__action">
                                فتح الواجب
                                <i class="fas fa-chevron-left"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
