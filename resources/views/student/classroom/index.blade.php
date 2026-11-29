@extends('layouts.app')

@section('title', __('math2go Classroom — إدارة الاجتماعات'))
@section('header', __('إدارة اجتماعات Classroom'))

@php
    $rp = $routePrefix ?? 'instructor.';
@endphp
@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm font-medium">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm font-medium">{{ session('error') }}</div>
    @endif

    <div class="rounded-2xl bg-white border border-slate-200 shadow-lg p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-800">math2go Classroom</h1>
                <p class="text-sm text-slate-600 mt-1">{{ __('صفحة منظمة لإدارة كل اجتماعاتك وصلاحياتها وإعداداتها.') }}</p>
            </div>
            <a href="{{ route($rp.'classroom.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-red-500 hover:bg-red-600 text-white text-sm font-bold shadow-lg shadow-red-500/30">
                <i class="fas fa-plus"></i>
                إنشاء اجتماع جديد
            </a>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
        <h2 class="text-sm font-bold text-slate-800 mb-3">{{ __('أدوات الاجتماع') }}</h2>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route($rp.'classroom.whiteboard') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-amber-500/15 hover:bg-amber-500/25 text-amber-800 text-sm font-semibold border border-amber-400/40 transition-colors">
                وايت بورد
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">{{ __('إجمالي الاجتماعات') }}</p>
            <p class="text-xl font-bold text-slate-800">{{ number_format($stats['total']) }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">{{ __('اجتماعات مباشرة') }}</p>
            <p class="text-xl font-bold text-rose-600">{{ number_format($stats['live']) }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">{{ __('الحد الشهري / المستخدم') }}</p>
            <p class="text-xl font-bold text-slate-800">{{ number_format($usedMeetingsThisMonth) }} / {{ number_format($limits['classroom_meetings_per_month']) }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">{{ __('المتبقي هذا الشهر') }}</p>
            <p class="text-xl font-bold {{ $remainingMeetingsThisMonth > 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ number_format($remainingMeetingsThisMonth) }}</p>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
            <form method="GET" action="{{ route($rp.'classroom.index') }}" class="flex flex-wrap items-center gap-2">
                <span class="text-xs text-slate-500">{{ __('فلتر الحالة:') }}</span>
                @foreach(['all' => 'الكل', 'live' => 'مباشر', 'scheduled' => 'مجدول', 'ended' => 'منتهي'] as $k => $label)
                    <button type="submit" name="status" value="{{ $k }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $status === $k ? 'bg-sky-600 text-white' : 'bg-slate-100 text-slate-700' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr class="text-xs text-slate-600 uppercase">
                        <th class="px-4 py-3 text-right">{{ __('الاجتماع') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('الكود') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('الحالة') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('الحد/الذروة') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('الرابط') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('إجراءات') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($meetings as $m)
                        @php $joinUrl = $joinBaseUrl . '/' . $m->code; @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3">
                                <p class="text-sm font-semibold text-slate-900">{{ $m->title ?: __('اجتماع بدون عنوان') }}</p>
                                <p class="text-xs text-slate-500">
 {{ __('الإنشاء:') }} {{ $m->created_at->format('Y-m-d H:i') }}
                                    @if($m->scheduled_for)
 {{ __('· الموعد:') }} {{ $m->scheduled_for->format('Y-m-d H:i') }}
                                    @endif
                                </p>
                            </td>
                            <td class="px-4 py-3 text-sm font-mono text-slate-700">{{ $m->code }}</td>
                            <td class="px-4 py-3">
                                @if($m->isLive())
                                    <span class="inline-flex px-2 py-1 rounded-lg text-xs font-semibold bg-rose-100 text-rose-700">{{ __('مباشر') }}</span>
                                @elseif(!$m->started_at)
                                    <span class="inline-flex px-2 py-1 rounded-lg text-xs font-semibold bg-amber-100 text-amber-700">{{ __('مجدول') }}</span>
                                @else
                                    <span class="inline-flex px-2 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">{{ __('منتهي') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">
                                {{ (int) ($m->max_participants ?? 25) }} / {{ (int) ($m->participants_peak ?? 0) }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <button type="button" onclick="navigator.clipboard.writeText('{{ $joinUrl }}'); this.textContent='تم النسخ'; setTimeout(()=>this.textContent='نسخ', 1000)" class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold">{{ __('نسخ') }}</button>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route($rp.'classroom.show', $m) }}" class="text-sky-600 hover:underline">{{ __('عرض') }}</a>
                                    <a href="{{ route($rp.'classroom.edit', $m) }}" class="text-amber-600 hover:underline">{{ __('تعديل') }}</a>
                                    @if(!$m->started_at && !$m->ended_at)
                                        <form action="{{ route($rp.'classroom.start-meeting', $m) }}" method="POST" class="inline">@csrf<button class="text-emerald-600 hover:underline">{{ __('بدء') }}</button></form>
                                    @elseif($m->isLive())
                                        <a href="{{ route($rp.'classroom.room', $m) }}" class="text-rose-600 hover:underline">{{ __('دخول') }}</a>
                                    @elseif($m->ended_at && $m->recording_download_url && !str_starts_with((string) $rp, 'instructor.'))
                                        <a href="{{ $m->recording_download_url }}" target="_blank" class="text-indigo-600 hover:underline">{{ __('تحميل التسجيل') }}</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">{{ __('لا توجد اجتماعات حتى الآن.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-200">{{ $meetings->links() }}</div>
    </div>
</div>
@endsection
