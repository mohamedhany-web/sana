@extends('layouts.app')

@section('title', __('student.settings_title'))

@push('styles')
@include('dashboard.partials.m2g-app-theme')
@endpush

@section('content')
<div class="m2g-app-dash">

    <header class="m2g-app-page-head">
        <div>
            <h1 class="m2g-app-page-head__title">{{ __('student.settings_title') }}</h1>
            <p class="m2g-app-page-head__sub">{{ __('student.settings_subtitle') }}</p>
        </div>
        <div class="m2g-app-page-head__actions">
            <a href="{{ route('profile') }}" class="m2g-app-page-head__btn m2g-app-page-head__btn--ghost">
                <i class="fas fa-user"></i>
                الملف الشخصي
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="m2g-app-alert m2g-app-alert--info">
            <i class="fas fa-check-circle ml-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        @method('PUT')

        <section class="m2g-app-section">
            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head">
                    <h3><i class="fas fa-bell ml-1"></i> {{ __('student.notification_settings') }}</h3>
                </div>
                <div class="m2g-app-panel__body">
                    <div class="m2g-app-settings-list">
                        <div class="m2g-app-setting-row">
                            <div class="m2g-app-setting-row__text">
                                <p class="m2g-app-setting-row__title">{{ __('student.new_courses_notif') }}</p>
                                <p class="m2g-app-setting-row__desc">{{ __('student.new_courses_notif_desc') }}</p>
                            </div>
                            <label class="m2g-app-toggle">
                                <input type="hidden" name="notify_new_courses" value="0">
                                <input type="checkbox" name="notify_new_courses" value="1" {{ ($preferences['notify_new_courses'] ?? true) ? 'checked' : '' }}>
                                <span class="m2g-app-toggle__slider"></span>
                            </label>
                        </div>
                        <div class="m2g-app-setting-row">
                            <div class="m2g-app-setting-row__text">
                                <p class="m2g-app-setting-row__title">{{ __('student.orders_notif') }}</p>
                                <p class="m2g-app-setting-row__desc">{{ __('student.orders_notif_desc') }}</p>
                            </div>
                            <label class="m2g-app-toggle">
                                <input type="hidden" name="notify_orders" value="0">
                                <input type="checkbox" name="notify_orders" value="1" {{ ($preferences['notify_orders'] ?? true) ? 'checked' : '' }}>
                                <span class="m2g-app-toggle__slider"></span>
                            </label>
                        </div>
                        <div class="m2g-app-setting-row">
                            <div class="m2g-app-setting-row__text">
                                <p class="m2g-app-setting-row__title">{{ __('student.exams_notif') }}</p>
                                <p class="m2g-app-setting-row__desc">{{ __('student.exams_notif_desc') }}</p>
                            </div>
                            <label class="m2g-app-toggle">
                                <input type="hidden" name="notify_exams" value="0">
                                <input type="checkbox" name="notify_exams" value="1" {{ ($preferences['notify_exams'] ?? true) ? 'checked' : '' }}>
                                <span class="m2g-app-toggle__slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="m2g-app-section">
            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head">
                    <h3><i class="fas fa-shield-halved ml-1"></i> {{ __('إعدادات الخصوصية') }}</h3>
                </div>
                <div class="m2g-app-panel__body">
                    <div class="m2g-app-settings-list">
                        <div class="m2g-app-setting-row">
                            <div class="m2g-app-setting-row__text">
                                <p class="m2g-app-setting-row__title">{{ __('إظهار التقدم للمعلمين') }}</p>
                                <p class="m2g-app-setting-row__desc">{{ __('السماح للمعلمين برؤية تقدمك في الكورسات') }}</p>
                            </div>
                            <label class="m2g-app-toggle">
                                <input type="hidden" name="show_progress_to_teachers" value="0">
                                <input type="checkbox" name="show_progress_to_teachers" value="1" {{ ($preferences['show_progress_to_teachers'] ?? true) ? 'checked' : '' }}>
                                <span class="m2g-app-toggle__slider"></span>
                            </label>
                        </div>
                        <div class="m2g-app-setting-row">
                            <div class="m2g-app-setting-row__text">
                                <p class="m2g-app-setting-row__title">{{ __('إظهار النشاط') }}</p>
                                <p class="m2g-app-setting-row__desc">{{ __('إظهار آخر نشاط لك في المنصة') }}</p>
                            </div>
                            <label class="m2g-app-toggle">
                                <input type="hidden" name="show_activity" value="0">
                                <input type="checkbox" name="show_activity" value="1" {{ ($preferences['show_activity'] ?? false) ? 'checked' : '' }}>
                                <span class="m2g-app-toggle__slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="m2g-app-section">
            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head">
                    <h3><i class="fas fa-palette ml-1"></i> {{ __('إعدادات العرض') }}</h3>
                </div>
                <div class="m2g-app-panel__body">
                    <div class="m2g-app-form-grid">
                        <div class="m2g-app-field">
                            <label for="theme">{{ __('المظهر') }}</label>
                            <select name="theme" id="theme" class="m2g-app-filter-form__field select" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid #EDE9FE;background:#FAFAFF;font-size:0.78rem;font-weight:700;">
                                <option value="light" {{ ($preferences['theme'] ?? 'light') === 'light' ? 'selected' : '' }}>{{ __('فاتح') }}</option>
                                <option value="dark" {{ ($preferences['theme'] ?? 'light') === 'dark' ? 'selected' : '' }}>{{ __('داكن') }}</option>
                                <option value="auto" {{ ($preferences['theme'] ?? 'light') === 'auto' ? 'selected' : '' }}>{{ __('تلقائي') }}</option>
                            </select>
                        </div>
                        <div class="m2g-app-field">
                            <label for="locale">{{ __('اللغة') }}</label>
                            <select name="locale" id="locale" class="m2g-app-filter-form__field select" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid #EDE9FE;background:#FAFAFF;font-size:0.78rem;font-weight:700;">
                                <option value="ar" {{ ($preferences['locale'] ?? 'ar') === 'ar' ? 'selected' : '' }}>{{ __('العربية') }}</option>
                                <option value="en" {{ ($preferences['locale'] ?? 'ar') === 'en' ? 'selected' : '' }}>English</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="m2g-app-section">
            <div class="m2g-app-panel">
                <div class="m2g-app-panel__head">
                    <h3><i class="fas fa-user-cog ml-1"></i> {{ __('الحساب') }}</h3>
                </div>
                <div class="m2g-app-panel__body">
                    <div class="m2g-app-settings-list">
                        <div class="m2g-app-setting-row">
                            <div class="m2g-app-setting-row__text">
                                <p class="m2g-app-setting-row__title">{{ __('تغيير كلمة المرور') }}</p>
                                <p class="m2g-app-setting-row__desc">{{ __('يمكنك تحديث كلمة المرور من الملف الشخصي') }}</p>
                            </div>
                            <a href="{{ route('profile') }}" class="m2g-app-btn m2g-app-btn--purple" style="padding:8px 14px;font-size:0.75rem;">
                                <i class="fas fa-key"></i> الملف الشخصي
                            </a>
                        </div>
                        @if(Route::has('student.support.index'))
                            <div class="m2g-app-setting-row">
                                <div class="m2g-app-setting-row__text">
                                    <p class="m2g-app-setting-row__title">{{ __('الدعم الفني') }}</p>
                                    <p class="m2g-app-setting-row__desc">{{ __('لطلبات حذف الحساب أو تصدير البيانات تواصل مع الدعم') }}</p>
                                </div>
                                <a href="{{ route('student.support.index') }}" class="m2g-app-btn m2g-app-btn--purple" style="padding:8px 14px;font-size:0.75rem;">
                                    <i class="fas fa-headset"></i> فتح تذكرة
                                </a>
                            </div>
                        @elseif(Route::has('public.contact'))
                            <div class="m2g-app-setting-row">
                                <div class="m2g-app-setting-row__text">
                                    <p class="m2g-app-setting-row__title">{{ __('الدعم الفني') }}</p>
                                    <p class="m2g-app-setting-row__desc">{{ __('لطلبات حذف الحساب أو تصدير البيانات تواصل معنا') }}</p>
                                </div>
                                <a href="{{ route('public.contact') }}" class="m2g-app-btn m2g-app-btn--purple" style="padding:8px 14px;font-size:0.75rem;">
                                    <i class="fas fa-envelope"></i> تواصل معنا
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <div class="m2g-app-form-actions" style="border-top:none;padding-top:0;">
            <p style="margin:0;font-size:0.72rem;font-weight:600;color:#94a3b8;">
                <i class="fas fa-info-circle" style="color:#8B5CF6;"></i>
                تُحفظ الإعدادات على حسابك وتُطبَّق فوراً.
            </p>
            <button type="submit" class="m2g-app-btn m2g-app-btn--purple">
                <i class="fas fa-save"></i>
                حفظ جميع الإعدادات
            </button>
        </div>
    </form>
</div>
@endsection
