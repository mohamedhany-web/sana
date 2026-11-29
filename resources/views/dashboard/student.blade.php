@extends('layouts.app')

@section('title', 'math2go — لوحة الطالب')

@push('styles')
<style>
/* ═══ math2go student dashboard — white Thmanyah ═══ */
.m2g-sd {
  --ink: #2A1050;
  --go: #3EC4FF;
  --live: #EF5DA8;
  --gold: #FFD233;
  --teal: #0F766E;
  --line: #E8E8EE;
  --muted: #6B5B80;
  --soft: #F7F7F9;
  --paper: #FFFFFF;
  color: var(--ink);
  font-family: var(--font-thmanyah-sans), "Thmanyah Sans", system-ui, sans-serif;
  max-width: 1200px;
  margin: 0 auto;
  padding: 8px 4px 40px;
}
.m2g-sd *, .m2g-sd *::before, .m2g-sd *::after { box-sizing: border-box; }
.m2g-sd a { text-decoration: none; color: inherit; }

.m2g-sd__hero {
  background: var(--paper);
  border: 1px solid var(--line);
  border-radius: 20px;
  padding: 28px 28px;
  display: flex; flex-wrap: wrap; gap: 20px; align-items: center; justify-content: space-between;
}
.m2g-sd__eyebrow { font-size: 12px; font-weight: 700; color: var(--live); margin: 0 0 6px; }
.m2g-sd__title { font-size: 28px; font-weight: 800; margin: 0; line-height: 1.25; }
.m2g-sd__sub { margin: 8px 0 0; color: var(--muted); font-size: 14px; line-height: 1.7; max-width: 560px; }
.m2g-sd__chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
.m2g-sd__chip {
  font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 999px;
  background: var(--soft); border: 1px solid var(--line); color: var(--ink);
}
.m2g-sd__chip--go { background: #E9F8FF; border-color: #BFEBFF; }
.m2g-sd__chip--gold { background: #FFF8D6; border-color: #FFE68A; }

.m2g-sd__btns { display: flex; flex-wrap: wrap; gap: 10px; }
.m2g-sd__btn {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 11px 18px; border-radius: 12px; font-weight: 800; font-size: 14px;
  border: 1px solid var(--ink); background: var(--ink); color: #fff;
  transition: transform .15s ease, box-shadow .15s ease;
}
.m2g-sd__btn:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(42,16,80,.14); }
.m2g-sd__btn--ghost { background: #fff; color: var(--ink); }
.m2g-sd__btn--live { background: var(--live); border-color: var(--live); }
.m2g-sd__btn--sm { padding: 8px 12px; font-size: 12px; border-radius: 10px; }

.m2g-sd__alert {
  margin-top: 16px; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between;
  background: #FFF8D6; border: 1px solid #FFE68A; border-radius: 14px; padding: 14px 18px;
  font-size: 14px; font-weight: 700;
}
.m2g-sd__alert a { color: var(--ink); text-decoration: underline; }

.m2g-sd__stats { margin-top: 18px; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.m2g-sd__stat {
  background: var(--paper); border: 1px solid var(--line); border-radius: 16px; padding: 18px;
}
.m2g-sd__stat-num { font-size: 22px; font-weight: 800; margin: 0; font-variant-numeric: tabular-nums; }
.m2g-sd__stat-lbl { font-size: 12px; color: var(--muted); font-weight: 700; margin: 6px 0 0; }
.m2g-sd__stat-ico {
  width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center;
  background: var(--soft); color: var(--ink); margin-bottom: 12px; font-size: 14px;
}
.m2g-sd__stat-ico--go { background: #E9F8FF; color: #0B7FB0; }
.m2g-sd__stat-ico--live { background: #FDECF5; color: var(--live); }
.m2g-sd__stat-ico--teal { background: #E6F6F3; color: var(--teal); }

.m2g-sd__grid { margin-top: 18px; display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap: 18px; align-items: start; }
.m2g-sd__panel { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; overflow: hidden; }
.m2g-sd__panel + .m2g-sd__panel { margin-top: 18px; }
.m2g-sd__panel-head {
  display: flex; align-items: center; justify-content: space-between; gap: 12px;
  padding: 16px 20px; border-bottom: 1px solid var(--line);
}
.m2g-sd__panel-title { font-size: 16px; font-weight: 800; margin: 0; }
.m2g-sd__panel-link { font-size: 13px; font-weight: 700; color: var(--live); }
.m2g-sd__panel-body { padding: 14px 20px 18px; }

.m2g-sd__row {
  display: flex; align-items: center; gap: 14px; padding: 14px 0; border-bottom: 1px solid var(--line);
}
.m2g-sd__row:last-child { border-bottom: 0; }
.m2g-sd__av {
  width: 44px; height: 44px; border-radius: 12px; flex-shrink: 0;
  background: var(--ink); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 800;
}
.m2g-sd__row-main { flex: 1; min-width: 0; }
.m2g-sd__row-title { font-weight: 800; font-size: 15px; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.m2g-sd__row-meta { font-size: 12px; color: var(--muted); margin: 4px 0 0; display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }

.m2g-sd__tag {
  font-size: 11px; font-weight: 800; padding: 3px 9px; border-radius: 999px; background: var(--soft); color: var(--ink);
}
.m2g-sd__tag--ok { background: #E6F6F3; color: var(--teal); }
.m2g-sd__tag--wait { background: #FFF8D6; color: #8a6100; }
.m2g-sd__tag--live { background: #FDECF5; color: var(--live); }

.m2g-sd__empty { text-align: center; padding: 28px 12px; color: var(--muted); font-size: 14px; }
.m2g-sd__empty strong { display: block; color: var(--ink); font-size: 15px; margin-bottom: 6px; }
.m2g-sd__empty .m2g-sd__btn { margin-top: 14px; }

.m2g-sd__plan-name { font-size: 18px; font-weight: 800; margin: 0; }
.m2g-sd__plan-meta { font-size: 13px; color: var(--muted); margin: 6px 0 0; line-height: 1.6; }
.m2g-sd__plan-hours { margin-top: 14px; padding: 14px; border-radius: 14px; background: var(--soft); border: 1px solid var(--line); }
.m2g-sd__plan-hours-num { font-size: 26px; font-weight: 800; margin: 0; font-variant-numeric: tabular-nums; }

.m2g-sd__actions { display: grid; gap: 10px; }
.m2g-sd__action {
  display: flex; align-items: center; gap: 12px; padding: 13px 14px; border-radius: 14px;
  border: 1px solid var(--line); background: #fff; transition: border-color .15s ease, background .15s ease;
}
.m2g-sd__action:hover { border-color: var(--go); background: #F5FBFF; }
.m2g-sd__action-ico {
  width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
  display: inline-flex; align-items: center; justify-content: center; background: var(--soft); color: var(--ink);
}
.m2g-sd__action-ico--live { background: #FDECF5; color: var(--live); }
.m2g-sd__action-ico--go { background: #E9F8FF; color: #0B7FB0; }
.m2g-sd__action-txt strong { display: block; font-size: 14px; font-weight: 800; }
.m2g-sd__action-txt span { display: block; font-size: 12px; color: var(--muted); margin-top: 2px; }

.m2g-sd__bar { height: 8px; border-radius: 999px; background: var(--soft); overflow: hidden; margin-top: 8px; }
.m2g-sd__bar > span { display: block; height: 100%; background: var(--go); border-radius: 999px; }

.m2g-sd__course { display: flex; gap: 14px; align-items: center; padding: 12px 0; border-bottom: 1px solid var(--line); }
.m2g-sd__course:last-child { border-bottom: 0; }

@media (max-width: 991px) {
  .m2g-sd__grid { grid-template-columns: 1fr; }
  .m2g-sd__stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .m2g-sd__title { font-size: 22px; }
}
@media (max-width: 520px) {
  .m2g-sd__hero { padding: 20px; }
  .m2g-sd__btns .m2g-sd__btn { flex: 1 1 100%; justify-content: center; }
}
</style>
@endpush

@section('content')
@php
    $user = auth()->user();
    $firstName = explode(' ', trim($user->name))[0];
    $remainingLabel = $profile->remainingLabel();
    $usedLabel = $profile->usedLabel();
    $curriculumName = $profile->educationCurriculum?->displayName();
    $hasPlan = (bool) $activeSubscription;
    $planName = $activeSubscription?->plan_name ?: 'باقة math2go';
    $planEnds = $activeSubscription?->end_date?->format('Y-m-d');
    $nextBooking = $upcomingBookings->first();
@endphp

<div class="m2g-sd">

    {{-- الترحيب --}}
    <section class="m2g-sd__hero">
        <div style="min-width:0;flex:1 1 380px">
            <p class="m2g-sd__eyebrow">أهلاً {{ $firstName }}</p>
            <h1 class="m2g-sd__title">رصيدك وحصصك وكورساتك في مكان واحد</h1>
            <p class="m2g-sd__sub">
                احجز حصة مباشرة ١:١ أو انضم لحصة مجموعة، وتابع ساعات باقتك وطلبات الدفع من هنا.
            </p>
            <div class="m2g-sd__chips">
                @if($curriculumName)
                    <span class="m2g-sd__chip m2g-sd__chip--go">المنهج: {{ $curriculumName }}</span>
                @endif
                <span class="m2g-sd__chip">الرصيد: {{ $remainingLabel }}</span>
                @if($nextBooking)
                    <span class="m2g-sd__chip m2g-sd__chip--gold">الحصة الجاية: {{ display_datetime($nextBooking->scheduled_at) }}</span>
                @endif
            </div>
        </div>
        <div class="m2g-sd__btns">
            <a href="{{ $links['book_one_to_one'] }}" class="m2g-sd__btn m2g-sd__btn--live">
                <i class="fas fa-user-graduate"></i> احجز حصة ١:١
            </a>
            <a href="{{ $links['book_group'] }}" class="m2g-sd__btn m2g-sd__btn--ghost">
                <i class="fas fa-users"></i> حصص المجموعات
            </a>
        </div>
    </section>

    @if($pendingPaymentsCount > 0)
        <div class="m2g-sd__alert">
            <span>عندك {{ $pendingPaymentsCount }} طلب دفع تحت المراجعة. هيتفعّل بعد موافقة الإدارة.</span>
            <a href="{{ $links['orders'] }}">متابعة الطلبات ←</a>
        </div>
    @endif

    {{-- الإحصائيات --}}
    <section class="m2g-sd__stats" aria-label="ملخص">
        <div class="m2g-sd__stat">
            <span class="m2g-sd__stat-ico m2g-sd__stat-ico--go"><i class="fas fa-hourglass-half"></i></span>
            <p class="m2g-sd__stat-num">{{ $remainingLabel }}</p>
            <p class="m2g-sd__stat-lbl">الرصيد المتبقي</p>
        </div>
        <div class="m2g-sd__stat">
            <span class="m2g-sd__stat-ico"><i class="fas fa-clock-rotate-left"></i></span>
            <p class="m2g-sd__stat-num">{{ $usedLabel }}</p>
            <p class="m2g-sd__stat-lbl">ساعات مستهلكة</p>
        </div>
        <div class="m2g-sd__stat">
            <span class="m2g-sd__stat-ico m2g-sd__stat-ico--live"><i class="fas fa-calendar-check"></i></span>
            <p class="m2g-sd__stat-num">{{ $upcomingBookings->count() }}</p>
            <p class="m2g-sd__stat-lbl">حصص قادمة</p>
        </div>
        <div class="m2g-sd__stat">
            <span class="m2g-sd__stat-ico m2g-sd__stat-ico--teal"><i class="fas fa-circle-check"></i></span>
            <p class="m2g-sd__stat-num">{{ $completedBookingsCount }}</p>
            <p class="m2g-sd__stat-lbl">حصص مكتملة</p>
        </div>
    </section>

    <div class="m2g-sd__grid">
        {{-- العمود الرئيسي --}}
        <div style="min-width:0">
            <section class="m2g-sd__panel">
                <div class="m2g-sd__panel-head">
                    <h2 class="m2g-sd__panel-title">حصصك القادمة</h2>
                    <a href="{{ $links['bookings'] }}" class="m2g-sd__panel-link">كل الحصص ←</a>
                </div>
                <div class="m2g-sd__panel-body">
                    @forelse($upcomingBookings as $b)
                        <div class="m2g-sd__row">
                            <span class="m2g-sd__av">{{ mb_substr($b->instructor?->name ?? '?', 0, 1) }}</span>
                            <div class="m2g-sd__row-main">
                                <p class="m2g-sd__row-title">{{ $b->instructor?->name ?? 'معلّم math2go' }}</p>
                                <p class="m2g-sd__row-meta">
                                    <span>{{ display_datetime($b->scheduled_at) }}</span>
                                    <span class="m2g-sd__tag {{ $b->status === 'confirmed' ? 'm2g-sd__tag--ok' : 'm2g-sd__tag--wait' }}">{{ $b->statusLabel() }}</span>
                                </p>
                            </div>
                            @if($b->isLiveJoinable() && $b->liveJoinUrl())
                                <a href="{{ $b->liveJoinUrl() }}" class="m2g-sd__btn m2g-sd__btn--live m2g-sd__btn--sm">{{ $b->liveJoinLabel() }}</a>
                            @else
                                <a href="{{ route('student.tutor-lessons.bookings.show', $b) }}" class="m2g-sd__btn m2g-sd__btn--ghost m2g-sd__btn--sm">التفاصيل</a>
                            @endif
                        </div>
                    @empty
                        <div class="m2g-sd__empty">
                            <strong>مفيش حصص محجوزة دلوقتي</strong>
                            اختار معلّم متاح واحجز حصة ١:١ أو انضم لمجموعة.
                            <div>
                                <a href="{{ $links['book_one_to_one'] }}" class="m2g-sd__btn">
                                    <i class="fas fa-calendar-plus"></i> احجز أول حصة
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </section>

            @if($coursesEnabled)
                <section class="m2g-sd__panel">
                    <div class="m2g-sd__panel-head">
                        <h2 class="m2g-sd__panel-title">كورساتك المسجّلة</h2>
                        @if($links['courses'])
                            <a href="{{ $links['courses'] }}" class="m2g-sd__panel-link">كل الكورسات ←</a>
                        @endif
                    </div>
                    <div class="m2g-sd__panel-body">
                        @forelse($activeCourses as $course)
                            <div class="m2g-sd__course">
                                <span class="m2g-sd__av" style="background:var(--go)">
                                    <i class="fas fa-play"></i>
                                </span>
                                <div class="m2g-sd__row-main">
                                    <p class="m2g-sd__row-title">{{ $course->title }}</p>
                                    <p class="m2g-sd__row-meta">
                                        <span>{{ $course->academicSubject?->name }}</span>
                                        <span>· {{ (int) $course->lessons_count }} درس</span>
                                    </p>
                                    <div class="m2g-sd__bar"><span style="width: {{ min(100, $course->dashboard_progress) }}%"></span></div>
                                </div>
                                <a href="{{ route('my-courses.learn', $course->id) }}" class="m2g-sd__btn m2g-sd__btn--sm">كمّل</a>
                            </div>
                        @empty
                            <div class="m2g-sd__empty">
                                <strong>لسه مفيش كورسات مسجّلة</strong>
                                تقدر تشوف الكورسات المسجّلة واشترك في اللي يناسبك.
                                <div>
                                    <a href="{{ route('public.courses') }}" class="m2g-sd__btn m2g-sd__btn--ghost">تصفح الكورسات</a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </section>
            @endif
        </div>

        {{-- العمود الجانبي --}}
        <aside style="min-width:0">
            <section class="m2g-sd__panel">
                <div class="m2g-sd__panel-head">
                    <h2 class="m2g-sd__panel-title">باقتك</h2>
                    <a href="{{ $links['subscription'] }}" class="m2g-sd__panel-link">التفاصيل ←</a>
                </div>
                <div class="m2g-sd__panel-body">
                    @if($hasPlan)
                        <p class="m2g-sd__plan-name">{{ $planName }}</p>
                        <p class="m2g-sd__plan-meta">
                            @if($planEnds) ساري لحد {{ $planEnds }} @else باقة نشطة @endif
                        </p>
                    @else
                        <p class="m2g-sd__plan-name">مفيش باقة نشطة</p>
                        <p class="m2g-sd__plan-meta">اختار باقة ساعات تناسبك عشان تبدأ تحجز الحصص.</p>
                    @endif
                    <div class="m2g-sd__plan-hours">
                        <p class="m2g-sd__plan-hours-num">{{ $remainingLabel }}</p>
                        <p class="m2g-sd__plan-meta" style="margin-top:4px">رصيد ساعات الحصص المتبقي</p>
                    </div>
                    <div style="margin-top:14px">
                        <a href="{{ $links['buy_hours'] }}" class="m2g-sd__btn m2g-sd__btn--ghost" style="width:100%;justify-content:center">
                            <i class="fas fa-plus"></i> شراء ساعات إضافية
                        </a>
                    </div>
                </div>
            </section>

            <section class="m2g-sd__panel">
                <div class="m2g-sd__panel-head">
                    <h2 class="m2g-sd__panel-title">اختصارات</h2>
                </div>
                <div class="m2g-sd__panel-body">
                    <div class="m2g-sd__actions">
                        <a href="{{ $links['book_one_to_one'] }}" class="m2g-sd__action">
                            <span class="m2g-sd__action-ico m2g-sd__action-ico--live"><i class="fas fa-user-graduate"></i></span>
                            <span class="m2g-sd__action-txt"><strong>حصة ١:١ مع معلّم</strong><span>اختار المعلّم والموعد</span></span>
                        </a>
                        <a href="{{ $links['book_group'] }}" class="m2g-sd__action">
                            <span class="m2g-sd__action-ico m2g-sd__action-ico--go"><i class="fas fa-users"></i></span>
                            <span class="m2g-sd__action-txt"><strong>حصص المجموعات</strong><span>انضم لمجموعة بسعر أقل</span></span>
                        </a>
                        <a href="{{ $links['bookings'] }}" class="m2g-sd__action">
                            <span class="m2g-sd__action-ico"><i class="fas fa-calendar-check"></i></span>
                            <span class="m2g-sd__action-txt"><strong>حجوزاتي</strong><span>كل حصصك القادمة والسابقة</span></span>
                        </a>
                        <a href="{{ $links['orders'] }}" class="m2g-sd__action">
                            <span class="m2g-sd__action-ico"><i class="fas fa-receipt"></i></span>
                            <span class="m2g-sd__action-txt"><strong>طلباتي والإيصالات</strong><span>حالة الدفع والفواتير</span></span>
                        </a>
                        @if($links['certificates'] !== '#')
                            <a href="{{ $links['certificates'] }}" class="m2g-sd__action">
                                <span class="m2g-sd__action-ico"><i class="fas fa-award"></i></span>
                                <span class="m2g-sd__action-txt"><strong>شهاداتي</strong><span>الشهادات بعد إتمام الكورسات</span></span>
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection
