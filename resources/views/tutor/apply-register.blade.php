@extends('tutor.layouts.apply-m2g')

@section('title', __('tutor.apply_register_title'))
@section('step', '1')

@section('content')
@php
    $defaultDialCode = is_array($defaultCountry ?? null) ? ($defaultCountry['dial_code'] ?? '+966') : '+966';
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag();
@endphp

<form action="{{ route('tutor.apply.store') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
    @csrf
    <span class="m2g-reg-card__eyebrow"><i class="fas fa-user-plus"></i> الخطوة ١ — إنشاء الحساب</span>
    <h1>أنشئ حساب<br><em>معلّم</em></h1>
    <p class="m2g-reg-card__lead">{{ __('tutor.apply_register_subtitle') }}</p>

    <div class="m2g-reg-stack">
        <div class="m2g-reg-field">
            <label for="t-name">الاسم الكامل *</label>
            <div class="m2g-reg-field__ctrl">
                <input id="t-name" type="text" name="name" required value="{{ old('name') }}" autocomplete="name" class="@error('name') is-error @enderror">
            </div>
        </div>

        <div class="m2g-reg-field">
            <label for="t-nationality">الجنسية *</label>
            <div class="m2g-reg-field__ctrl">
                <input id="t-nationality" type="text" name="nationality" required value="{{ old('nationality') }}" class="@error('nationality') is-error @enderror">
            </div>
        </div>

        <div class="m2g-reg-field">
            <label for="t-city">الدولة / المدينة *</label>
            <div class="m2g-reg-field__ctrl">
                <input id="t-city" type="text" name="country_city" required value="{{ old('country_city') }}" class="@error('country_city') is-error @enderror">
            </div>
        </div>

        <div class="m2g-reg-field">
            <label for="t-phone">رقم الجوال / واتساب *</label>
            <div class="m2g-reg-phone">
                <select name="country_code" dir="ltr" required aria-label="مفتاح الدولة">
                    @foreach($phoneCountries ?? [] as $c)
                        <option value="{{ $c['dial_code'] }}" @selected(old('country_code', $defaultDialCode) === $c['dial_code'])>{{ $c['dial_code'] }} {{ $c['name_ar'] ?? '' }}</option>
                    @endforeach
                </select>
                <input id="t-phone" type="tel" name="phone" required dir="ltr" inputmode="tel" value="{{ old('phone') }}" autocomplete="tel" class="@error('phone') is-error @enderror">
            </div>
        </div>

        <div class="m2g-reg-field">
            <label for="t-email">البريد الإلكتروني (يوزر الدخول) *</label>
            <div class="m2g-reg-field__ctrl">
                <input id="t-email" type="email" name="email" required dir="ltr" value="{{ old('email') }}" autocomplete="email" class="@error('email') is-error @enderror">
            </div>
            <p class="m2g-reg-hint">ستستخدم هذا البريد لتسجيل الدخول إلى المنصة.</p>
        </div>

        <div class="m2g-reg-field">
            <label for="t-password">كلمة المرور *</label>
            <div class="m2g-reg-field__ctrl">
                <input id="t-password" type="password" name="password" required minlength="8" autocomplete="new-password" class="@error('password') is-error @enderror">
            </div>
        </div>

        <div class="m2g-reg-field">
            <label for="t-password2">تأكيد كلمة المرور *</label>
            <div class="m2g-reg-field__ctrl">
                <input id="t-password2" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>
        </div>

        <div class="m2g-reg-field">
            <label for="t-linkedin">LinkedIn <span style="font-weight:500;color:var(--muted)">(اختياري)</span></label>
            <div class="m2g-reg-field__ctrl">
                <input id="t-linkedin" type="url" name="linkedin_url" dir="ltr" placeholder="https://" value="{{ old('linkedin_url') }}" class="@error('linkedin_url') is-error @enderror">
            </div>
        </div>
    </div>

    <p class="m2g-reg-hint" style="margin:6px 0 14px">
        بالضغط على الزر تُنشئ حساباً وتدخل مباشرة. بعدها تكمل الخطوة ٣ من لوحة التحكم وترسل الملف للإدارة.
    </p>

    <div class="m2g-reg-actions">
        <button type="submit" class="m2g-reg-submit" :disabled="submitting">
            <span x-text="submitting ? 'جاري إنشاء الحساب…' : 'إنشاء الحساب والدخول'"></span>
            <i class="fas fa-arrow-left" x-show="!submitting"></i>
        </button>
    </div>

    <p class="m2g-reg-foot">
        لديك حساب؟ <a href="{{ route('staff.login') }}">تسجيل الدخول</a>
        · <a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
    </p>
</form>
@endsection
