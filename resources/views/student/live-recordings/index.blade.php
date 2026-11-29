@extends('layouts.app')

@section('title', __('تسجيلات جلسات البث'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('تسجيلات جلسات البث') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('مشاهدة تسجيلات حصصك مع المعلمين وتسجيلات الجلسات المنشورة') }}</p>
        </div>
        <div class="m2g-app-page-head__actions">
            <a href="{{ route('student.live-sessions.index') }}" class="m2g-app-page-head__btn">
                <i class="fas fa-broadcast-tower"></i>
                جلسات البث
            </a>
        </div>
    </header>

    @php
        $lessonRecordings = $lessonRecordings ?? collect();
        $lessonReadyCount = $lessonRecordings->filter(fn ($r) => $r->isReady())->count();
        $totalVisible = $recordings->total() + $lessonRecordings->count();
        $pageVisible = $recordings->count() + $lessonRecordings->count();
        $readyVisible = $recordings->count() + $lessonReadyCount;
    @endphp

    <div class="m2g-app-stats-row">
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--purple" aria-hidden="true">
                <i class="fas fa-film"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $totalVisible }}</strong>
                <span>{{ __('إجمالي التسجيلات') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--gold" aria-hidden="true">
                <i class="fas fa-play-circle"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $pageVisible }}</strong>
                <span>{{ __('في هذه الصفحة') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--green" aria-hidden="true">
                <i class="fas fa-layer-group"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $recordings->currentPage() }}/{{ max(1, $recordings->lastPage()) }}</strong>
                <span>{{ __('صفحة العرض') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--amber" aria-hidden="true">
                <i class="fas fa-video"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $readyVisible }}</strong>
                <span>{{ __('جاهزة للمشاهدة') }}</span>
            </div>
        </div>
    </div>
    @if($recordings->isEmpty() && $lessonRecordings->isEmpty())
        <div class="m2g-app-empty">
            <div class="m2g-app-empty__icon">
                <i class="fas fa-film"></i>
            </div>
            <h3>{{ __('لا توجد تسجيلات متاحة حالياً') }}</h3>
            <p>{{ __('ستظهر هنا تسجيلات حصصك مع المعلمين بعد انتهاء الحصة وتجهيز الملف') }}</p>
            <a href="{{ route('student.live-sessions.index') }}" class="m2g-app-empty__btn">
                <i class="fas fa-broadcast-tower"></i>
                عودة لجلسات البث
            </a>
        </div>
    @else
        @if($lessonRecordings->isNotEmpty())
        <section class="m2g-app-section">
            <h2 class="m2g-app-section-title">{{ __('حصصي مع المعلمين') }}</h2>
            <div class="m2g-app-courses-grid">
                @foreach($lessonRecordings as $rec)
                    @if($rec->isReady())
                    <a href="{{ route('student.live-recordings.lesson', $rec) }}" class="m2g-app-recording-card">
                    @else
                    <div class="m2g-app-recording-card" style="opacity:.85;cursor:default">
                    @endif
                        <span class="m2g-app-recording-card__icon"><i class="fas fa-chalkboard-user"></i></span>
                        <h3 class="m2g-app-recording-card__title">{{ $rec->title }}</h3>
                        <p class="m2g-app-recording-card__sub">{{ __('المعلم:') }} {{ $rec->instructor?->name ?? '—' }}</p>
                        <div class="m2g-app-recording-card__meta">
                            @if($rec->isReady())
                                <span><i class="fas fa-clock"></i>{{ $rec->duration_for_humans }}</span>
                                <span><i class="fas fa-hdd"></i>{{ $rec->file_size_for_humans }}</span>
                            @else
                                <span><i class="fas fa-spinner"></i>{{ __('جاري تجهيز التسجيل… حدّث الصفحة بعد قليل') }}</span>
                            @endif
                        </div>
                    @if($rec->isReady())
                    </a>
                    @else
                    </div>
                    @endif
                @endforeach
            </div>
        </section>
        @endif
        @if($recordings->isNotEmpty())
        <section class="m2g-app-section">
            <h2 class="m2g-app-section-title">🎬 تسجيلات الجلسات</h2>
            <div class="m2g-app-courses-grid">
                @foreach($recordings as $rec)
                    <a href="{{ route('student.live-recordings.show', $rec) }}" class="m2g-app-recording-card">
                        <span class="m2g-app-recording-card__icon"><i class="fas fa-play"></i></span>
                        <h3 class="m2g-app-recording-card__title">{{ $rec->title ?? __('تسجيل #') . $rec->id }}</h3>
                        <p class="m2g-app-recording-card__sub">{{ $rec->session?->title ?? '—' }}</p>
                        <div class="m2g-app-recording-card__meta">
                            <span><i class="fas fa-clock"></i>{{ $rec->duration_for_humans }}</span>
                            <span><i class="fas fa-hdd"></i>{{ $rec->file_size_for_humans }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

        @if($recordings->hasPages())
            <div class="m2g-app-pagination">
                {{ $recordings->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
