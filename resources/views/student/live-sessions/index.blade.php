@extends('layouts.app')

@section('title', __('جلسات البث المباشر'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
@php
    $statusFilter = request('status');
    $liveCount = $liveSessions->count();
    $listScheduled = $sessions->getCollection()->where('status', 'scheduled');
    $scheduledOnPage = $listScheduled->count();
@endphp

<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('جلسات البث المباشر') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('الجلسات المباشرة والمجدولة المتاحة لك وفق كورساتك') }}</p>
        </div>
        <div class="m2g-app-page-head__actions">
            @if(Route::has('student.live-recordings.index'))
                <a href="{{ route('student.live-recordings.index') }}" class="m2g-app-page-head__btn m2g-app-page-head__btn--ghost">
                    <i class="fas fa-play-circle"></i>
                    التسجيلات
                </a>
            @endif
            <a href="{{ route('my-courses.index') }}" class="m2g-app-page-head__btn">
                <i class="fas fa-book-open"></i>
                كورساتي
            </a>
        </div>
    </header>

    <div class="m2g-app-stats-row">
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--purple" aria-hidden="true">
                <i class="fas fa-broadcast-tower"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $sessions->total() }}</strong>
                <span>{{ __('إجمالي الجلسات') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--red" aria-hidden="true">
                <i class="fas fa-circle"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $liveCount }}</strong>
                <span>{{ __('مباشر الآن') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--gold" aria-hidden="true">
                <i class="fas fa-calendar-alt"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $scheduledOnPage }}</strong>
                <span>{{ __('مجدولة (هذه الصفحة)') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--amber" aria-hidden="true">
                <i class="fas fa-video"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $sessions->currentPage() }}/{{ max(1, $sessions->lastPage()) }}</strong>
                <span>{{ __('صفحة العرض') }}</span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="m2g-app-flash m2g-app-flash--success" role="alert">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="m2g-app-flash m2g-app-flash--error" role="alert">{{ session('error') }}</div>
    @endif

    <div class="m2g-app-filter-tabs">
        <a href="{{ route('student.live-sessions.index') }}"
           class="m2g-app-filter-tab {{ ! $statusFilter ? 'is-active' : '' }}">{{ __('الكل') }}</a>
        <a href="{{ route('student.live-sessions.index', ['status' => 'live']) }}"
           class="m2g-app-filter-tab is-live {{ $statusFilter === 'live' ? 'is-active' : '' }}">
            <span class="m2g-app-filter-tab__dot"></span>
            مباشر
        </a>
        <a href="{{ route('student.live-sessions.index', ['status' => 'scheduled']) }}"
           class="m2g-app-filter-tab {{ $statusFilter === 'scheduled' ? 'is-active' : '' }}">{{ __('مجدولة') }}</a>
    </div>

    @if($liveSessions->count() > 0 && (! $statusFilter || $statusFilter === 'live'))
        <section class="m2g-app-section">
            <h2 class="m2g-app-section-label">
                <span class="m2g-app-section-label__pulse"></span>
                مباشر الآن
            </h2>

            @foreach($liveSessions as $live)
                <div class="m2g-app-live-card">
                    <div class="m2g-app-live-card__main">
                        <div class="m2g-app-live-card__badges">
                            <span class="m2g-app-badge m2g-app-badge--live">
                                <span class="m2g-app-badge__dot"></span>
                                مباشر
                            </span>
                            @if($live->course)
                                <span class="m2g-app-badge m2g-app-badge--course">{{ $live->course->title }}</span>
                            @endif
                        </div>
                        <h3 class="m2g-app-live-card__title">{{ $live->title }}</h3>
                        <p class="m2g-app-live-card__meta">
                            <i class="fas fa-chalkboard-teacher"></i>
                            {{ $live->instructor?->name ?? '—' }}
                            @if($live->started_at)
 {{ __('· بدأ') }} {{ $live->started_at->diffForHumans() }}
                            @endif
                        </p>
                    </div>
                    <form method="POST" action="{{ route('student.live-sessions.join', $live) }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="m2g-app-btn m2g-app-btn--live">
                            <i class="fas fa-video"></i>
                            انضم الآن
                        </button>
                    </form>
                </div>
            @endforeach
        </section>
    @endif

    @if($statusFilter !== 'live')
        <section class="m2g-app-section">
            <h2 class="m2g-app-section-title">
                📅 {{ $statusFilter === 'scheduled' ? __('الجلسات المجدولة') : __('الجلسات القادمة') }}
            </h2>

            @php
                $listSessions = $sessions->filter(fn ($s) => $s->status !== 'live');
            @endphp

            @if($listSessions->isEmpty())
                <div class="m2g-app-empty">
                    <div class="m2g-app-empty__icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>{{ __('لا توجد جلسات مجدولة') }} {{ $statusFilter === 'scheduled' ? __('حالياً') : __('في هذه الصفحة') }}</h3>
                    <p>{{ __('ستُعرض الجلسات عند جدولتها من قبل المدرب') }}</p>
                    <a href="{{ route('my-courses.index') }}" class="m2g-app-empty__btn">
                        <i class="fas fa-book-open"></i>
                        تصفح كورساتي
                    </a>
                </div>
            @else
                <div class="m2g-app-session-list">
                    @foreach($sessions as $session)
                        @if($session->status !== 'live')
                            <a href="{{ route('student.live-sessions.show', $session) }}" class="m2g-app-session-card">
                                <div class="m2g-app-session-card__row">
                                    <div class="m2g-app-session-card__main">
                                        <div class="m2g-app-live-card__badges">
                                            <span class="m2g-app-badge m2g-app-badge--scheduled">{{ __('مجدولة') }}</span>
                                            @if($session->course)
                                                <span class="m2g-app-badge m2g-app-badge--course">{{ $session->course->title }}</span>
                                            @endif
                                        </div>
                                        <h3 class="m2g-app-session-card__title">{{ $session->title }}</h3>
                                        <div class="m2g-app-session-card__details">
                                            <span><i class="fas fa-chalkboard-teacher"></i>{{ $session->instructor?->name ?? '—' }}</span>
                                            <span><i class="fas fa-calendar"></i>{{ $session->scheduled_at?->format('Y/m/d') }}</span>
                                            <span><i class="fas fa-clock"></i>{{ $session->scheduled_at?->format('H:i') }}</span>
                                        </div>
                                        @if($session->description)
                                            <p class="m2g-app-session-card__desc">{{ Str::limit($session->description, 120) }}</p>
                                        @endif
                                    </div>
                                    <span class="m2g-app-session-card__action">
                                        التفاصيل
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                </div>
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </section>
    @elseif($liveSessions->isEmpty())
        <div class="m2g-app-empty">
            <div class="m2g-app-empty__icon">
                <i class="fas fa-broadcast-tower"></i>
            </div>
            <h3>{{ __('لا توجد جلسات مباشرة حالياً') }}</h3>
            <p>{{ __('عند بدء المدرب للبث ستظهر الجلسة في أعلى الصفحة') }}</p>
            <a href="{{ route('my-courses.index') }}" class="m2g-app-empty__btn">
                <i class="fas fa-book-open"></i>
                كورساتي
            </a>
        </div>
    @endif

    @if($sessions->hasPages())
        <div class="m2g-app-pagination">
            {{ $sessions->links() }}
        </div>
    @endif
</div>
@endsection
