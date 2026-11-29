@extends('layouts.app')

@section('title', __('اشتراكي - الباقة والمدة'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
@php
    $sub = $subscription;
    $durationLabel = \App\Models\Subscription::getDurationLabel($sub->billing_cycle);
    $currency = __('public.currency');
@endphp

<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('اشتراكي') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('تفاصيل باقتك الحالية والمزايا المتاحة') }}</p>
        </div>
        <div class="m2g-app-page-head__actions">
            <a href="{{ route('public.pricing') }}" class="m2g-app-page-head__btn m2g-app-page-head__btn--ghost">
                <i class="fas fa-gem"></i>
                الباقات
            </a>
            @if(Route::has('student.tutor-lessons.hub'))
                <a href="{{ route('student.tutor-lessons.hub') }}" class="m2g-app-page-head__btn">
                    <i class="fas fa-calendar-check"></i>
                    حجز حصة
                </a>
            @endif
        </div>
    </header>

    <div class="m2g-app-stats-row">
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--purple" aria-hidden="true">
                <i class="fas fa-gem"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $daysRemaining !== null ? max(0, $daysRemaining) : '—' }}</strong>
                <span>{{ __('يوم متبقٍ') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--gold" aria-hidden="true">
                <i class="fas fa-clock"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $tutorHoursRemaining ?? 0 }}</strong>
                <span>{{ __('ساعات حصص متبقية') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--green" aria-hidden="true">
                <i class="fas fa-check-circle"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ __('نشط') }}</strong>
                <span>{{ __('حالة الاشتراك') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--amber" aria-hidden="true">
                <i class="fas fa-tags"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $displayPrice > 0 ? number_format($displayPrice, 0) : '—' }}</strong>
                <span>{{ $currency }}</span>
            </div>
        </div>
    </div>

    <div class="m2g-app-subscription-hero">
        <div class="m2g-app-subscription-hero__top">
            <div class="m2g-app-live-card__badges" style="margin-bottom:10px;">
                @if(!empty($planPackage['card_badge']))
                    <span class="m2g-app-badge m2g-app-badge--pending">{{ $planPackage['card_badge'] }}</span>
                @endif
                <span class="m2g-app-badge m2g-app-badge--approved"><span class="m2g-app-badge__dot"></span> {{ __('نشط') }}</span>
            </div>
            <h2 class="m2g-app-subscription-hero__title">{{ $displayPlanName }}</h2>
            @if(!empty($planPackage['card_subtitle']))
                <p class="m2g-app-subscription-hero__sub">{{ $planPackage['card_subtitle'] }}</p>
            @else
                <p class="m2g-app-subscription-hero__sub">{{ __('مدة الباقة:') }} {{ $durationLabel }}</p>
            @endif
            @if($displayPrice > 0)
                <div class="m2g-app-subscription-hero__price">
                    {{ number_format($displayPrice, 0) }} {{ $currency }}
                    <span style="font-size:0.55em;opacity:0.85;">/ {{ \App\Models\Subscription::billingCycleLabel($sub->billing_cycle) }}</span>
                </div>
            @endif
        </div>
        <div class="m2g-app-subscription-hero__body">
            <div class="m2g-app-metric-grid">
                <div class="m2g-app-metric">
                    <span class="m2g-app-metric__label">{{ __('تاريخ التفعيل') }}</span>
                    <span class="m2g-app-metric__value">{{ $sub->start_date?->format('Y-m-d') ?? '—' }}</span>
                </div>
                <div class="m2g-app-metric">
                    <span class="m2g-app-metric__label">{{ __('مدة الباقة') }}</span>
                    <span class="m2g-app-metric__value">{{ $durationLabel }}</span>
                </div>
                <div class="m2g-app-metric">
                    <span class="m2g-app-metric__label">{{ __('ينتهي في') }}</span>
                    <span class="m2g-app-metric__value">{{ $sub->end_date?->format('Y-m-d') ?? '—' }}</span>
                </div>
                <div class="m2g-app-metric">
                    <span class="m2g-app-metric__label">{{ __('نوع الاشتراك') }}</span>
                    <span class="m2g-app-metric__value">{{ \App\Models\Subscription::typeLabel($sub->subscription_type) }}</span>
                </div>
            </div>
            @if($daysRemaining !== null)
                <p class="text-sm font-bold mt-3 {{ $daysRemaining < 0 ? 'text-rose-600' : ($daysRemaining <= 7 ? 'text-amber-600' : 'text-slate-500') }}">
                    @if($daysRemaining < 0)
 {{ __('انتهى منذ') }} {{ abs($daysRemaining) }} يوم
                    @elseif($daysRemaining === 0)
                        ينتهي اليوم
                    @else
 {{ __('متبقٍ') }} {{ $daysRemaining }} يوم على انتهاء الاشتراك
                    @endif
                </p>
            @endif
        </div>
    </div>

    @if($isStudentPlan || $tutorHoursQuota > 0 || $hasSupport)
        <section class="m2g-app-section">
            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head"><h3>{{ __('محتوى باقتك') }}</h3></div>
                <div class="m2g-app-panel__body space-y-4">

                    @if($tutorHoursQuota > 0 || $tutorHoursFromLimits !== null)
                        <div class="rounded-xl border border-violet-200 bg-violet-50/40 p-4 space-y-3">
                            <p class="text-sm font-bold text-slate-800 flex items-center gap-2 m-0">
                                <i class="fas fa-chalkboard-user text-violet-500"></i>
                                حصص مع المعلمين
                            </p>
                            <div class="m2g-app-metric-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));">
                                <div class="m2g-app-metric"><span class="m2g-app-metric__label">{{ __('الرصيد') }}</span><span class="m2g-app-metric__value">{{ $tutorHoursQuota }} س</span></div>
                                <div class="m2g-app-metric"><span class="m2g-app-metric__label">{{ __('مستهلكة') }}</span><span class="m2g-app-metric__value">{{ $tutorHoursUsed }} س</span></div>
                                <div class="m2g-app-metric"><span class="m2g-app-metric__label">{{ __('متبقية') }}</span><span class="m2g-app-metric__value">{{ $tutorHoursRemaining }} س</span></div>
                            </div>
                            @if($tutorHoursQuota > 0)
                                <div>
                                    <div class="flex justify-between text-[10px] text-slate-500 mb-1">
                                        <span>{{ __('نسبة الاستهلاك') }}</span><span>{{ $tutorHoursPercent }}%</span>
                                    </div>
                                    <div class="m2g-app-course-card__bar">
                                        <div class="m2g-app-course-card__bar-fill" style="width:{{ $tutorHoursPercent }}%;"></div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($hasSupport)
                        <div class="flex items-center gap-3 rounded-xl border border-sky-200 bg-sky-50/50 px-4 py-3">
                            <span class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                                <i class="fas fa-headset"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-slate-800 m-0">{{ __('الدعم الفني') }}</p>
                                <p class="text-xs text-slate-600 m-0">{{ __('مشمول في باقتك — يمكنك فتح تذكرة دعم.') }}</p>
                            </div>
                            @if(Route::has('student.support.index'))
                                <a href="{{ route('student.support.index') }}" class="m2g-app-btn m2g-app-btn--purple" style="padding:8px 14px;font-size:0.75rem;">{{ __('فتح الدعم') }}</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if(count($displayFeatures) > 0)
        <section class="m2g-app-section">
            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head"><h3>{{ __('المزايا المتاحة في باقتك') }}</h3></div>
                <div class="m2g-app-panel__body">
                    <ul class="m2g-app-feature-list">
                        @foreach($displayFeatures as $featureKey)
                            <li><i class="fas fa-check-circle"></i> {{ __("student.subscription_feature.{$featureKey}") }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>
    @endif

    @if($studentUpgradeOptions->count() > 0)
        <section class="m2g-app-section">
            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head"><h3>{{ __('ترقية الباقة') }}</h3></div>
                <div class="m2g-app-panel__body">
                    <p class="text-sm text-slate-600 mb-4">{{ __('يمكنك الترقية إلى باقة أعلى للحصول على ساعات حصص أكثر.') }}</p>
                    <div class="m2g-app-courses-grid">
                        @foreach($studentUpgradeOptions as $plan)
                            <div class="m2g-app-recording-card" style="cursor:default;">
                                <span class="m2g-app-recording-card__icon"><i class="fas fa-arrow-up"></i></span>
                                <h3 class="m2g-app-recording-card__title">{{ $plan['label'] ?? $plan['key'] }}</h3>
                                @if(!empty($plan['card_subtitle']))
                                    <p class="m2g-app-recording-card__sub">{{ $plan['card_subtitle'] }}</p>
                                @endif
                                <div class="m2g-app-recording-card__meta">
                                    <span>{{ (int) ($plan['limits']['tutor_lesson_hours'] ?? 0) }} ساعة حصص</span>
                                    @if(($plan['price'] ?? 0) > 0)
                                        <span>{{ number_format((float) $plan['price'], 0) }} {{ $currency }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if(Route::has('student.support.index'))
                        <a href="{{ route('student.support.index') }}" class="m2g-app-btn m2g-app-btn--purple mt-4">
                            <i class="fas fa-arrow-up"></i> طلب ترقية عبر الدعم
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if($teacherUpgradeOptions->count() > 0)
        <section class="m2g-app-section">
            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head"><h3>{{ __('ترقية الباقة') }}</h3></div>
                <div class="m2g-app-panel__body">
                    <div class="m2g-app-session-list">
                        @foreach($teacherUpgradeOptions as $planKey)
                            <a href="{{ route('public.subscription.checkout', $planKey) . '?upgrade=1&from=' . $sub->id }}" class="m2g-app-session-card">
                                <div class="m2g-app-session-card__row">
                                    <div>
                                        <h3 class="m2g-app-session-card__title">
                                            {{ $planKey === 'teacher_pro' ? __('الباقة الشاملة') : __('الباقة الأساسية') }}
                                        </h3>
                                        <p class="m2g-app-session-card__desc" style="margin:0;">{{ __('ترقية إلى مستوى أعلى') }}</p>
                                    </div>
                                    <span class="m2g-app-session-card__action"><i class="fas fa-arrow-up"></i></span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <p class="text-sm text-slate-500">
        عند انتهاء المدة سيُغلق الاشتراك تلقائياً.
        <a href="{{ route('public.pricing') }}" class="text-violet-600 font-bold hover:underline">{{ __('عرض الباقات والتجديد') }}</a>
    </p>
</div>
@endsection
