@extends('layouts.app')

@section('title', __('student.profile_title'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
@php
    $roleLabels = [
        'student' => __('student.student_role'),
        'parent' => 'ولي أمر',
        'teacher' => __('student.teacher_role'),
        'instructor' => __('student.instructor_role'),
        'admin' => __('student.admin_role_label'),
        'super_admin' => __('student.super_admin_role'),
    ];
    $roleLabel = $roleLabels[$user->role] ?? __('student.user_role');

    $memberSince = ($user->created_at instanceof \Carbon\CarbonInterface)
        ? $user->created_at->copy()->locale('ar')->translatedFormat('d F Y')
        : null;

    $coursesCount = method_exists($user, 'courseEnrollments') ? $user->courseEnrollments()->count() : 0;
    $notificationsCount = method_exists($user, 'customNotifications') ? $user->customNotifications()->count() : 0;

    $lastLogin = ($user->last_login_at instanceof \Carbon\CarbonInterface)
        ? $user->last_login_at->copy()->locale('ar')->diffForHumans()
        : null;
@endphp

<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('student.profile_title') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('student.profile_subtitle') }}</p>
        </div>
        <div class="m2g-app-page-head__actions">
            <a href="{{ route('dashboard') }}" class="m2g-app-page-head__btn m2g-app-page-head__btn--ghost">
                <i class="fas fa-arrow-right"></i>
                لوحة التحكم
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="m2g-app-alert m2g-app-alert--info">
            <i class="fas fa-check-circle ml-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="m2g-app-profile-hero">
        <div class="m2g-app-profile-avatar">
            @if($user->profile_image)
                <img src="{{ $user->profile_image_url }}" alt="{{ __('student.profile_image_alt') }}">
            @else
                {{ mb_substr($user->name, 0, 1) }}
            @endif
        </div>
        <div class="m2g-app-profile-hero__main">
            <span class="m2g-app-badge m2g-app-badge--submitted" style="background:rgba(255,255,255,0.2);color:#fff;border:none;">
                <i class="fas fa-user-graduate"></i>
                {{ $roleLabel }}
            </span>
            <h2 class="m2g-app-profile-hero__name">{{ $user->name }}</h2>
            <p class="m2g-app-profile-hero__sub">{{ __('student.profile_subtitle') }}</p>
            <div class="m2g-app-profile-hero__chips">
                <span class="m2g-app-profile-chip"><i class="fas fa-phone"></i> {{ $user->phone ?? '—' }}</span>
                @if($user->email)
                    <span class="m2g-app-profile-chip"><i class="fas fa-envelope"></i> {{ $user->email }}</span>
                @endif
                <span class="m2g-app-profile-chip"><i class="fas fa-id-badge"></i> #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
    </div>

    <div class="m2g-app-stats-row">
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--purple" aria-hidden="true">
                <i class="fas fa-calendar-week"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $memberSince ?: '—' }}</strong>
                <span>{{ __('student.join_date_label') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--gold" aria-hidden="true">
                <i class="fas fa-layer-group"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $coursesCount }}</strong>
                <span>{{ __('student.active_courses_count') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--green" aria-hidden="true">
                <i class="fas fa-bell"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $notificationsCount }}</strong>
                <span>{{ __('student.notifications') }}</span>
            </div>
        </div>
        <div class="m2g-app-stat-pill">
            <span class="m2g-app-stat-pill__icon m2g-app-stat-pill__icon--amber" aria-hidden="true">
                <i class="fas fa-clock-rotate-left"></i>
            </span>
            <div class="m2g-app-stat-pill__body">
                <strong>{{ $lastLogin ?: '—' }}</strong>
                <span>{{ __('student.last_login_label') }}</span>
            </div>
        </div>
    </div>

    <div class="m2g-app-profile-layout">
        <aside class="space-y-4">
            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head"><h3>{{ __('معلومات الاتصال') }}</h3></div>
                <div class="m2g-app-panel__body">
                    <div class="m2g-app-profile-info-row">
                        <span class="m2g-app-profile-info-row__label"><i class="fas fa-id-badge"></i> {{ __('رقم العضوية') }}</span>
                        <span class="m2g-app-profile-info-row__value">#{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="m2g-app-profile-info-row">
                        <span class="m2g-app-profile-info-row__label"><i class="fas fa-user-shield"></i> {{ __('نوع الحساب') }}</span>
                        <span class="m2g-app-profile-info-row__value">
                            <span class="m2g-app-badge m2g-app-badge--submitted">{{ $roleLabel }}</span>
                        </span>
                    </div>
                    <div class="m2g-app-profile-info-row">
                        <span class="m2g-app-profile-info-row__label"><i class="fas fa-signal"></i> {{ __('الحالة') }}</span>
                        <span class="m2g-app-profile-info-row__value">
                            <span class="m2g-app-badge {{ $user->is_active ? 'm2g-app-badge--approved' : 'm2g-app-badge--rejected' }}">
                                {{ $user->is_active ? __('نشط') : __('غير نشط') }}
                            </span>
                        </span>
                    </div>
                    <div class="m2g-app-alert m2g-app-alert--info" style="margin:12px 0 0;">
                        <i class="fas fa-shield-halved ml-1"></i>
                        يمكنك تحسين أمان حسابك بتفعيل التحقق بخطوتين (قريباً).
                    </div>
                </div>
            </div>

            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head"><h3>{{ __('نصائح سريعة') }}</h3></div>
                <div class="m2g-app-panel__body">
                    <ul class="m2g-app-tip-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>{{ __('حدّث معلومات التواصل') }}</strong>
                                احرص على أن يكون بريدك ورقم هاتفك محدثين لاستقبال الإشعارات.
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-lock"></i>
                            <div>
                                <strong>{{ __('أنشئ كلمة مرور قوية') }}</strong>
                                استخدم مزيجاً من الأحرف والأرقام وغيّرها بشكل دوري.
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-bell"></i>
                            <div>
                                <strong>{{ __('تابع الإشعارات') }}</strong>
                                ابقَ على اطلاع بالكورسات والتنبيهات المهمة.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>

        <div class="space-y-4">
            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head">
                    <h3>{{ __('تحديث البيانات الأساسية') }}</h3>
                </div>
                <div class="m2g-app-panel__body">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="m2g-app-form-grid">
                            <div class="m2g-app-field">
                                <label for="name">{{ __('الاسم الكامل') }}</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')<p class="m2g-app-field__error">{{ $message }}</p>@enderror
                            </div>
                            <div class="m2g-app-field">
                                <label for="phone">{{ __('رقم الهاتف') }}</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" required>
                                @error('phone')<p class="m2g-app-field__error">{{ $message }}</p>@enderror
                            </div>
                            <div class="m2g-app-field m2g-app-field--full">
                                <label for="email">{{ __('البريد الإلكتروني (اختياري)') }}</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}">
                                @error('email')<p class="m2g-app-field__error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="m2g-app-field m2g-app-field--full" style="margin-top:16px;">
                            <label>{{ __('صورة الملف الشخصي') }}</label>
                            <div class="m2g-app-upload-box">
                                <div class="m2g-app-upload-preview">
                                    @if($user->profile_image)
                                        <img src="{{ $user->profile_image_url }}" alt="{{ __('student.profile_image_alt') }}">
                                    @else
                                        <i class="fas fa-camera"></i>
                                    @endif
                                </div>
                                <div style="flex:1;min-width:180px;">
                                    <input type="file" name="profile_image" accept="image/*">
                                    <p style="margin:6px 0 0;font-size:0.72rem;font-weight:600;color:#94a3b8;">PNG أو JPG — الحد الأقصى حسب إعدادات المنصة.</p>
                                    @error('profile_image')<p class="m2g-app-field__error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="m2g-app-password-box" style="margin-top:16px;">
                            <h4 style="margin:0 0 4px;font-size:0.88rem;font-weight:900;color:#1e1b4b;">{{ __('تغيير كلمة المرور') }}</h4>
                            <p style="margin:0 0 12px;font-size:0.72rem;font-weight:600;color:#94a3b8;">{{ __('اترك الحقول فارغة إذا لم ترغب في التغيير.') }}</p>
                            <div class="m2g-app-form-grid">
                                <div class="m2g-app-field">
                                    <label for="current_password">{{ __('كلمة المرور الحالية') }}</label>
                                    <input type="password" name="current_password" id="current_password">
                                    @error('current_password')<p class="m2g-app-field__error">{{ $message }}</p>@enderror
                                </div>
                                <div class="m2g-app-field">
                                    <label for="password">{{ __('كلمة المرور الجديدة') }}</label>
                                    <input type="password" name="password" id="password">
                                    @error('password')<p class="m2g-app-field__error">{{ $message }}</p>@enderror
                                </div>
                                <div class="m2g-app-field">
                                    <label for="password_confirmation">{{ __('تأكيد كلمة المرور') }}</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation">
                                </div>
                            </div>
                        </div>

                        <div class="m2g-app-form-actions">
                            <p style="margin:0;font-size:0.72rem;font-weight:600;color:#94a3b8;">
                                <i class="fas fa-info-circle" style="color:#8B5CF6;"></i>
                                سيتم إرسال إشعار عند تغيير كلمة المرور.
                            </p>
                            <button type="submit" class="m2g-app-btn m2g-app-btn--purple">
                                <i class="fas fa-save"></i>
                                حفظ التعديلات
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head"><h3>{{ __('نشاط الحساب الأخير') }}</h3></div>
                <div class="m2g-app-panel__body">
                    <div class="m2g-app-activity-row">
                        <div class="m2g-app-activity-row__main">
                            <span class="m2g-app-activity-row__icon"><i class="fas fa-desktop"></i></span>
                            <div>
                                <p class="m2g-app-activity-row__title">{{ __('آخر نشاط للنظام') }}</p>
                                <p class="m2g-app-activity-row__sub">{{ __('تم تسجيل الدخول بنجاح') }}</p>
                            </div>
                        </div>
                        <span style="font-size:0.72rem;font-weight:800;color:#64748b;">{{ $lastLogin ?: __('قبل قليل') }}</span>
                    </div>
                    <div class="m2g-app-activity-row">
                        <div class="m2g-app-activity-row__main">
                            <span class="m2g-app-activity-row__icon" style="background:linear-gradient(135deg,#059669,#10B981);"><i class="fas fa-shield-heart"></i></span>
                            <div>
                                <p class="m2g-app-activity-row__title">{{ __('أمان الحساب') }}</p>
                                <p class="m2g-app-activity-row__sub">{{ __('ننصح بتحديث كلمة المرور كل 90 يوماً.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
