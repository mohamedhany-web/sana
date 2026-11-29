@extends('layouts.app')

@section('title', __('student.orders_page_title'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
@php
    $collection = $orders->getCollection();
    $pendingCount = $collection->where('status', 'pending')->count();
    $approvedCount = $collection->where('status', 'approved')->count();
    $rejectedCount = $collection->where('status', 'rejected')->count();
@endphp

<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('student.orders_page_title') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('student.orders_subtitle') }}</p>
        </div>
        <div class="m2g-app-page-head__actions">
            <a href="{{ route('academic-years') }}" class="m2g-app-page-head__btn">
                <i class="fas fa-search"></i>
                {{ __('student.browse_courses_btn') }}
            </a>
        </div>
    </header>

    @if($orders->count() > 0)
        <div class="m2g-app-stats-row">
            <div class="m2g-app-stat-pill">
                <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--purple" aria-hidden="true">
                    <i class="fas fa-shopping-cart"></i>
                </span>
                <div class="m2g-app-stat-pill__body">
                    <strong>{{ $orders->total() }}</strong>
                    <span>{{ __('إجمالي الطلبات') }}</span>
                </div>
            </div>
            <div class="m2g-app-stat-pill">
                <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--amber" aria-hidden="true">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="m2g-app-stat-pill__body">
                    <strong>{{ $pendingCount }}</strong>
                    <span>{{ __('قيد المراجعة') }}</span>
                </div>
            </div>
            <div class="m2g-app-stat-pill">
                <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--green" aria-hidden="true">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="m2g-app-stat-pill__body">
                    <strong>{{ $approvedCount }}</strong>
                    <span>{{ __('مقبولة') }}</span>
                </div>
            </div>
            <div class="m2g-app-stat-pill">
                <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--red" aria-hidden="true">
                    <i class="fas fa-times-circle"></i>
                </span>
                <div class="m2g-app-stat-pill__body">
                    <strong>{{ $rejectedCount }}</strong>
                    <span>{{ __('مرفوضة') }}</span>
                </div>
            </div>
        </div>

        <section class="m2g-app-section">
            <h2 class="m2g-app-section-title">🛒 {{ __('student.orders_page_title') }}</h2>

            @foreach($orders as $order)
                <div class="m2g-app-order-card">
                    <div class="m2g-app-order-card__row">
                        <div class="m2g-app-order-card__main">
                            <div class="m2g-app-live-card__badges">
                                <span class="m2g-app-badge {{ $order->status == 'pending' ? 'm2g-app-badge--pending' : ($order->status == 'approved' ? 'm2g-app-badge--approved' : 'm2g-app-badge--rejected') }}">
                                    @if($order->status == 'pending')<i class="fas fa-clock"></i>
                                    @elseif($order->status == 'approved')<i class="fas fa-check-circle"></i>
                                    @else<i class="fas fa-times-circle"></i>
                                    @endif
                                    {{ $order->status_text }}
                                </span>
                            </div>
                            <h3 class="m2g-app-order-card__title">
                                @if($order->academic_year_id && $order->learningPath)
                                    {{ $order->learningPath->name ?? __('student.learning_path_label') }}
                                @else
                                    {{ $order->course->title ?? __('student.course_undefined') }}
                                @endif
                            </h3>
                            <p class="m2g-app-order-card__sub">
                                @if($order->academic_year_id && $order->learningPath)
                                    {{ __('student.learning_path_label') }}
                                    @if($order->learningPath->price)
                                        · {{ number_format($order->learningPath->price, 2) }} {{ __('public.currency') }}
                                    @endif
                                @elseif($order->course && ($order->course->academicYear || $order->course->academicSubject))
                                    @if($order->course->academicYear){{ $order->course->academicYear->name }}@endif
                                    @if($order->course->academicSubject) · {{ $order->course->academicSubject->name }}@endif
                                @endif
                                · {{ $order->created_at->diffForHumans() }}
                            </p>

                            <div class="m2g-app-metric-grid">
                                <div class="m2g-app-metric">
                                    <span class="m2g-app-metric__label">{{ __('student.amount_label') }}</span>
                                    <span class="m2g-app-metric__value">{{ number_format($order->amount, 2) }} {{ __('public.currency') }}</span>
                                </div>
                                <div class="m2g-app-metric">
                                    <span class="m2g-app-metric__label">{{ __('student.payment_method_label') }}</span>
                                    <span class="m2g-app-metric__value">
                                        @if($order->payment_method == 'bank_transfer') {{ __('student.bank_transfer') }}
                                        @elseif($order->payment_method == 'cash') {{ __('student.cash_label') }}
                                        @else {{ __('student.other_label') }}
                                        @endif
                                    </span>
                                </div>
                                <div class="m2g-app-metric">
                                    <span class="m2g-app-metric__label">{{ __('student.order_date_label') }}</span>
                                    <span class="m2g-app-metric__value">{{ $order->created_at->format('d/m/Y') }}</span>
                                </div>
                                @if($order->approved_at)
                                    <div class="m2g-app-metric">
                                        <span class="m2g-app-metric__label">{{ __('student.approved_date_label') }}</span>
                                        <span class="m2g-app-metric__value">{{ $order->approved_at->format('d/m/Y') }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($order->notes)
                                <div class="m2g-app-order-card__note">
                                    <strong>{{ __('student.your_notes') }}:</strong> {{ $order->notes }}
                                </div>
                            @endif
                        </div>

                        <div class="m2g-app-order-card__actions">
                            <a href="{{ route('orders.show', $order) }}" class="m2g-app-btn m2g-app-btn--purple">
                                <i class="fas fa-eye"></i>
                                {{ __('student.view_details') }}
                            </a>
                            @if($order->status == 'approved' && $order->course)
                                <a href="{{ route('courses.show', $order->course) }}" class="m2g-app-btn m2g-app-btn--green">
                                    <i class="fas fa-play"></i>
                                    {{ __('student.enter_course') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        @if($orders->hasPages())
            <div class="m2g-app-pagination">{{ $orders->links() }}</div>
        @endif
    @else
        <div class="m2g-app-empty">
            <div class="m2g-app-empty__icon"><i class="fas fa-shopping-cart"></i></div>
            <h3>{{ __('student.no_orders') }}</h3>
            <p>{{ __('student.no_orders_desc') }}</p>
            <a href="{{ route('academic-years') }}" class="m2g-app-empty__btn">
                <i class="fas fa-plus"></i>
                {{ __('student.browse_courses_btn') }}
            </a>
        </div>
    @endif
</div>
@endsection
