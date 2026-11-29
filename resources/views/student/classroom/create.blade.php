@extends('layouts.app')

@section('title', __('إنشاء اجتماع جديد'))
@section('header', __('إنشاء اجتماع جديد'))

@php
    $rp = $routePrefix ?? 'instructor.';
@endphp
@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-6">
        <h1 class="text-2xl font-black text-slate-900">{{ __('إنشاء اجتماع') }}</h1>
        <p class="text-sm text-slate-600 mt-1">{{ __('تحكم كامل في عنوان الاجتماع وحدود المشاركين قبل البدء.') }}</p>
    </div>

    <form action="{{ route($rp.'classroom.store') }}" method="POST" class="rounded-2xl bg-white border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('عنوان الاجتماع') }}</label>
            <input type="text" name="title" value="{{ old('title', 'غرفة math2go - ' . now()->format('H:i')) }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            @error('title')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('الحد الأقصى للمشاركين') }}</label>
            <input type="number" min="2" max="{{ (int) $limits['classroom_max_participants'] }}" name="max_participants" value="{{ old('max_participants', (int) $limits['classroom_max_participants']) }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            <p class="text-xs text-slate-500 mt-1">{{ __('الحد الأقصى حسب باقتك:') }} {{ (int) $limits['classroom_max_participants'] }}</p>
            @error('max_participants')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('وضع البداية') }}</label>
            <select name="start_now" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
                <option value="1" {{ old('start_now', '1') === '1' ? 'selected' : '' }}>{{ __('ابدأ الآن مباشرة') }}</option>
                <option value="0" {{ old('start_now') === '0' ? 'selected' : '' }}>{{ __('إنشاء كمجدول فقط') }}</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('موعد الاجتماع (اختياري عند الجدولة)') }}</label>
            <input type="datetime-local" name="scheduled_for" value="{{ old('scheduled_for') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            <p class="text-xs text-slate-500 mt-1">{{ __('إذا اخترت "إنشاء كمجدول فقط" يفضل تحديد موعد هنا.') }}</p>
            @error('scheduled_for')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('مدة الاجتماع (بالدقائق)') }}</label>
            <input type="number" min="15" max="{{ (int) $limits['classroom_max_duration_minutes'] }}" name="planned_duration_minutes" value="{{ old('planned_duration_minutes', (int) $limits['classroom_default_duration_minutes']) }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            <p class="text-xs text-slate-500 mt-1">{{ __('الافتراضي حسب الباقة:') }} {{ (int) $limits['classroom_default_duration_minutes'] }} دقيقة — الحد الأقصى: {{ (int) $limits['classroom_max_duration_minutes'] }} دقيقة.</p>
            @error('planned_duration_minutes')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="rounded-xl bg-slate-50 border border-slate-200 p-3 text-xs text-slate-600">
 {{ __('استهلاك الشهر الحالي:__(') }} {{ number_format($usedMeetingsThisMonth) }} من {{ number_format($limits[')classroom_meetings_per_month']) }}.
            المتبقي: <span class="font-bold">{{ number_format($remainingMeetingsThisMonth) }}</span>
        </div>

        <div class="flex items-center gap-2 justify-end">
            <a href="{{ route($rp.'classroom.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700">{{ __('إلغاء') }}</a>
            <button type="submit" {{ $remainingMeetingsThisMonth <= 0 ? 'disabled' : '' }} class="px-5 py-2 rounded-xl {{ $remainingMeetingsThisMonth <= 0 ? 'bg-slate-400 cursor-not-allowed' : 'bg-red-500 hover:bg-red-600' }} text-white font-semibold">{{ __('إنشاء الاجتماع') }}</button>
        </div>
    </form>
</div>
@endsection

