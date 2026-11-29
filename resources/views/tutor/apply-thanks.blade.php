@php
    $brand = config('app.name');
@endphp
@extends('tutor.layouts.apply-m2g')

@section('title', 'تم إكمال تسجيلك')
@section('step', '4')

@section('content')
<span class="m2g-reg-card__eyebrow"><i class="fas fa-circle-check"></i> الخطوة ٤ — تم الإرسال</span>
<h1>تم استلام<br><em>بياناتك بنجاح</em></h1>

<p class="m2g-reg-card__lead">
    شكراً لانضمامك إلى {{ $brand }}.
    @if($email)
        أرسلنا تأكيداً إلى <strong dir="ltr">{{ $email }}</strong>
        من <strong dir="ltr">info@math2goedu.com</strong>.
    @endif
    فريق الأكاديمية يراجع ملفك الآن، وسنُعلمك عند القبول.
</p>

<ul style="list-style:none;padding:0;margin:20px 0 0;display:grid;gap:10px">
    <li class="m2g-reg-hint m2g-reg-hint--ok" style="margin:0"><i class="fas fa-circle-check"></i> تم إنشاء حسابك على المنصة</li>
    <li class="m2g-reg-hint m2g-reg-hint--ok" style="margin:0"><i class="fas fa-circle-check"></i> تم استلام ملف التقديم والمرفقات</li>
    <li class="m2g-reg-hint m2g-reg-hint--ok" style="margin:0"><i class="fas fa-circle-check"></i> وصلت رسالة تأكيد إلى بريدك</li>
    <li class="m2g-reg-hint" style="margin:0"><i class="fas fa-hourglass-half"></i> لن يظهر ملفك للطلاب، ولن يُفعَّل للتدريس، إلا بعد موافقة الإدارة.</li>
</ul>

<div class="m2g-reg-actions" style="display:grid;gap:12px;margin-top:24px">
    <a href="{{ route('staff.login.entry') }}" class="m2g-reg-submit" style="text-decoration:none">
        <span>بوابة المعلمين</span>
        <i class="fas fa-arrow-left"></i>
    </a>
</div>

<p class="m2g-reg-foot">
    <a href="{{ route('home') }}">العودة إلى الرئيسية</a>
</p>
@endsection
