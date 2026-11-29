@extends('layouts.app')

@section('title', __('student.play.challenges_title'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('student.play.challenges_title') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('student.play.challenges_sub') }}</p>
        </div>
        <div class="m2g-app-page-head__actions">
            <a href="{{ route('dashboard') }}" class="m2g-app-page-head__btn m2g-app-page-head__btn--ghost">
                <i class="fas fa-home"></i>
                {{ __('student.play.back_dashboard') }}
            </a>
        </div>
    </header>

    <div class="m2g-app-challenge" style="margin-bottom:16px;">
        <span class="m2g-app-challenge__icon">🏆</span>
        <div class="m2g-app-challenge__text">
            <strong>{{ __('student.play.weekly_headline', ['count' => $goal]) }}</strong>
            <span>
                @if($done)
                    {{ __('student.play.weekly_done', ['xp' => $xpReward]) }}
                @else
                    {{ __('student.play.weekly_hint', ['xp' => $xpReward]) }}
                @endif
            </span>
        </div>
        <a href="{{ $startUrl }}" class="m2g-app-challenge__btn">
            {{ $done ? __('student.play.continue_lessons') : __('student.play.start_challenge') }}
        </a>
    </div>

    <div class="m2g-app-stats-row">
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--gold" aria-hidden="true">
                <i class="fas fa-trophy"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $completedLessons }}/{{ $goal }}</strong>
                <span>{{ __('student.play.lessons_this_week') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--purple" aria-hidden="true">
                <i class="fas fa-bolt"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>+{{ $xpReward }}</strong>
                <span>{{ __('student.play.xp_reward') }}</span>
            </div>
        </div>
    </div>

    <section class="m2g-app-section">
        <h2 class="m2g-app-section-title">{{ __('student.play.weekly_progress') }}</h2>
        <div class="m2g-app-panel">
            <div class="m2g-app-panel__body">
                <p class="m2g-app-result-row__title" style="margin-bottom:10px;">
                    {{ __('student.play.progress_label', ['done' => $completedLessons, 'goal' => $goal]) }}
                </p>
                <div class="m2g-app-subject-bar-track">
                    <div class="m2g-app-subject-bar-fill" style="width:{{ $percent }}%;background:linear-gradient(90deg,#FBBF24,#F59E0B);"></div>
                </div>
                <p class="m2g-app-subject-pct">{{ $percent }}%</p>
            </div>
        </div>
    </section>
</div>
@endsection
