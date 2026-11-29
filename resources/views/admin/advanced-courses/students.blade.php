@extends('layouts.admin')

@section('title', __('طلاب الكورس').' — '.$advancedCourse->title)
@section('header', __('إدارة طلاب الكورس'))

@section('content')
<div class="space-y-6">
    <nav class="text-sm text-slate-500 flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.catalog.recorded') }}" class="hover:text-sky-600 font-medium">{{ __('admin.catalog_recorded_hub') }}</a>
        <i class="fas fa-chevron-left text-[10px] text-slate-300"></i>
        <a href="{{ route('admin.advanced-courses.index') }}" class="hover:text-sky-600 font-medium">{{ __('admin.courses_management') }}</a>
        <i class="fas fa-chevron-left text-[10px] text-slate-300"></i>
        <a href="{{ route('admin.advanced-courses.show', $advancedCourse) }}" class="hover:text-sky-600 font-medium">{{ $advancedCourse->title }}</a>
        <i class="fas fa-chevron-left text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold">{{ __('الطلاب') }}</span>
    </nav>

    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center gap-2">
            <i class="fas fa-check-circle"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium flex items-center gap-2">
            <i class="fas fa-times-circle"></i>{{ session('error') }}
        </div>
    @endif

    <section class="rounded-2xl bg-white border border-slate-200 shadow-lg overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-l from-sky-50 to-white border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-black text-slate-900 m-0">{{ $advancedCourse->title }}</h2>
                <p class="text-sm text-slate-600 mt-1 m-0">{{ __('تفعيل طالب في هذا الكورس المسجّل') }}</p>
            </div>
            <a href="{{ route('admin.online-enrollments.create', ['advanced_course_id' => $advancedCourse->id]) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-600 text-white text-sm font-semibold hover:bg-sky-700">
                <i class="fas fa-user-plus"></i> {{ __('تسجيل من صفحة التسجيلات') }}
            </a>
        </div>

        <div class="p-6 grid lg:grid-cols-2 gap-6">
            <div>
                <h3 class="font-bold text-slate-900 mb-3">{{ __('إضافة طالب') }}</h3>
                @if($availableStudents->isEmpty())
                    <p class="text-sm text-slate-500 m-0">{{ __('لا يوجد طلاب متاحون للإضافة، أو جميع الطلاب مسجّلون بالفعل.') }}</p>
                @else
                    <form method="POST" action="{{ route('admin.advanced-courses.activate-student', $advancedCourse) }}" class="space-y-3">
                        @csrf
                        <label class="block text-sm font-semibold text-slate-700">{{ __('اختر الطالب') }}</label>
                        <select name="user_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            <option value="">{{ __('— اختر —') }}</option>
                            @foreach($availableStudents as $student)
                                <option value="{{ $student->id }}">{{ $student->name }} @if($student->email) ({{ $student->email }}) @endif</option>
                            @endforeach
                        </select>
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">
                            <i class="fas fa-check"></i> {{ __('تفعيل في الكورس') }}
                        </button>
                    </form>
                @endif
            </div>

            <div>
                <h3 class="font-bold text-slate-900 mb-3">{{ __('الطلاب المسجّلون') }} ({{ $advancedCourse->enrollments->count() }})</h3>
                @if($advancedCourse->enrollments->isEmpty())
                    <p class="text-sm text-slate-500 m-0">{{ __('لا يوجد طلاب مسجّلون بعد.') }}</p>
                @else
                    <ul class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden m-0">
                        @foreach($advancedCourse->enrollments as $enrollment)
                            <li class="px-4 py-3 flex items-center justify-between gap-3 bg-white">
                                <div>
                                    <p class="text-sm font-bold text-slate-900 m-0">{{ $enrollment->student->name ?? '—' }}</p>
                                    <p class="text-xs text-slate-500 m-0">{{ $enrollment->status_text ?? $enrollment->status }} · {{ optional($enrollment->enrolled_at)->format('Y-m-d') }}</p>
                                </div>
                                @if(Route::has('admin.online-enrollments.show'))
                                    <a href="{{ route('admin.online-enrollments.show', $enrollment) }}" class="text-xs font-bold text-sky-700 hover:underline">{{ __('عرض') }}</a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
