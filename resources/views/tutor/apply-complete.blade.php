@extends('tutor.layouts.apply-m2g')

@php
    $formPreview = ! empty($formPreview);
    $completeMode = true;
    $prefill = $prefill ?? [];
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag();
    $completeResumeStep = 1;
    $applyStepErrors = new \Illuminate\Support\MessageBag();
    if ($errors->any()) {
        $completeResumeStep = \App\Services\TutorApplicationFormService::resumeCompleteStepFromErrors($errors);
        $applyStepErrors = $errors instanceof \Illuminate\Support\ViewErrorBag
            ? $errors->getBag('default')
            : $errors;
    }
@endphp

@section('title', $formPreview ? 'معاينة — إكمال ملف التقديم' : __('tutor.complete_application_title'))
@section('step', '3')

@push('head')
    <script src="https://cdn.tailwindcss.com"></script>
    @include('tutor.partials.m2g-complete-form-styles')
@endpush

@section('content')
<div class="m2g-complete">
    @if($formPreview)
        <div class="m2g-complete-preview">
            <div>
                <strong><i class="fas fa-eye"></i> معاينة — نموذج ما بعد التسجيل</strong>
                <span style="display:block;font-size:.75rem;margin-top:.2rem;color:var(--muted)">هذا ما يملؤه المعلّم بعد إنشاء الحساب — وليس فورم التسجيل الأولي.</span>
            </div>
            <a href="{{ route('admin.instructor-applications.index') }}" class="m2g-reg-nav__link" style="text-decoration:none">العودة للطلبات</a>
        </div>
    @endif

    <span class="m2g-reg-card__eyebrow"><i class="fas fa-folder-open"></i> الخطوة ٣ — إكمال الملف</span>
    <h1>أكمل<br><em>ملف التقديم</em></h1>
    <p class="m2g-reg-card__lead">
        الحقول تتبع منشئ النماذج في الإدارة. أكمل كل مرحلة ثم «التالي»، وفي الأخيرة اضغط «إرسال الملف للإدارة».
        @if(!empty($prefill['email']))
            <span style="display:block;margin-top:.35rem;font-weight:700" dir="ltr">{{ $prefill['email'] }}</span>
        @endif
    </p>

    @if($applyStepErrors->isNotEmpty())
        <div class="ta-alert-err" role="alert">
            @php
                $fileErrKeys = ['demo_video', 'cv', 'degree_photo', 'id_photo', 'experience_certs', 'training_certs', 'portfolio_file'];
                $hasFileErrors = collect($fileErrKeys)->contains(fn ($k) => $applyStepErrors->has($k));
            @endphp
            @if($hasFileErrors)
                <p style="font-weight:800;margin:0 0 .5rem">يرجى إعادة رفع الملفات والمرفقات — المتصفح لا يحفظها تلقائياً بعد الخطأ.</p>
            @endif
            @foreach($applyStepErrors->all() as $err){{ $err }}@if(!$loop->last)<br>@endif @endforeach
        </div>
    @endif

    <div class="m2g-complete-banner">
        <strong><i class="fas fa-user-check"></i> {{ (int) ($totalSteps ?? 0) ?: ($formSteps->count() ?? 0) }} مراحل لإكمال الملف</strong>
        لن يظهر ملفك للطلاب إلا بعد موافقة الإدارة.
    </div>

    <form
        action="{{ $formPreview ? '#' : route('tutor.apply.complete.store') }}"
        method="POST"
        enctype="multipart/form-data"
        id="tutorApplyForm"
        novalidate
        @if($formPreview) data-preview="1" @endif
    >
        @unless($formPreview)
            @csrf
        @endunless

        @include('tutor.partials.apply-steps-complete')
    </form>

    @unless($formPreview)
    <div id="tutor-complete-uploading"
         class="fixed inset-0 z-[9999] items-center justify-center bg-slate-900/55 backdrop-blur-sm p-6"
         style="display:none"
         aria-hidden="true">
        <div class="max-w-md w-full rounded-3xl bg-white shadow-2xl p-8 text-center space-y-4">
            <div class="mx-auto w-14 h-14 rounded-full border-4 border-sky-200 border-t-sky-600 animate-spin"></div>
            <h3 class="text-lg font-black text-slate-900 m-0">جاري إرسال ملفك…</h3>
            <p class="text-sm text-slate-600 m-0 leading-relaxed">لا تغلق الصفحة أثناء رفع الملفات.</p>
        </div>
    </div>
    @endunless
</div>

<script>
function tutorVideoStep(maxMb, useExternalLinkInitial) {
    return {
        maxMb: maxMb,
        maxBytes: maxMb * 1024 * 1024,
        useExternalLink: !!useExternalLinkInitial,
        fileTooLarge: false,
        onVideoFile(event) {
            var input = event.target;
            var file = input.files && input.files[0];
            if (!file) {
                this.fileTooLarge = false;
                return;
            }
            if (file.size > this.maxBytes) {
                this.fileTooLarge = true;
                this.useExternalLink = true;
                input.value = '';
            } else {
                this.fileTooLarge = false;
            }
        },
        onToggleExternal() {
            if (this.useExternalLink) {
                var input = document.querySelector('[name="demo_video"]');
                if (input) input.value = '';
                this.fileTooLarge = false;
            }
        },
    };
}
</script>
@endsection
