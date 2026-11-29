@php
    $brand = config('app.name');
@endphp
@extends('tutor.layouts.apply-m2g')

@section('title', 'إكمال ملف التقديم')
@section('step', '3')

@section('content')
<span class="m2g-reg-card__eyebrow"><i class="fas fa-user-check"></i> الخطوة ٣ — بعد إنشاء الحساب</span>
<h1>إكمال الملف يحتاج<br><em>تسجيل دخول</em></h1>
<p class="m2g-reg-card__lead">
    هذه الصفحة ليست للتسجيل الأولي. أولاً أنشئ حساباً من صفحة التقديم، ثم ادخل من
    <strong>بوابة المعلمين</strong> لتكمل المؤهل والفيديو والمستندات وترسلها للإدارة.
</p>

@if(session('info'))
    <div class="m2g-reg-hint m2g-reg-hint--ok" style="margin:14px 0">{{ session('info') }}</div>
@endif

<div class="m2g-reg-actions" style="display:grid;gap:12px;margin-top:20px">
    <a href="{{ route('staff.login.entry') }}" class="m2g-reg-submit" style="text-decoration:none">
        <span>دخول المعلمين ثم إكمال الملف</span>
        <i class="fas fa-arrow-left"></i>
    </a>
    <a href="{{ route('tutor.apply') }}" class="m2g-reg-submit" style="text-decoration:none;background:#fff;color:var(--ink);border:1.5px solid var(--line)">
        <span>ليس لدي حساب — إنشاء حساب</span>
    </a>
</div>

<p class="m2g-reg-foot">
    نسيت كلمة المرور؟ <a href="{{ route('password.request') }}">استعادة الدخول</a>
</p>
@endsection
