@extends('layouts.admin')

@section('title', __('الحضور والغياب - ') . config('app.name', 'math2go'))
@section('header', __('الحضور والغياب'))

@section('content')
<div class="p-3 sm:p-4 md:p-6 space-y-4 sm:space-y-6 bg-slate-50 min-h-screen">
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-5 py-4">
            {{ session('error') }}
        </div>
    @endif

    <section class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-5 border-b border-slate-200 bg-slate-50">
            <h2 class="text-xl font-black text-slate-900">{{ __('إدارة الحضور والغياب') }}</h2>
            <p class="text-sm text-slate-600 mt-1">{{ __('فلترة ومراجعة سجلات الحضور لجميع المحاضرات.') }}</p>
        </div>

        <div class="p-5">
            <form method="GET" action="{{ route('admin.attendance.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">{{ __('المحاضرة') }}</label>
                    <select name="lecture_id" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900">
                        <option value="">{{ __('كل المحاضرات') }}</option>
                        @foreach($lectures as $lecture)
                            <option value="{{ $lecture->id }}" {{ request('lecture_id') == $lecture->id ? 'selected' : '' }}>
                                {{ $lecture->title }}{{ $lecture->course ? ' - ' . $lecture->course->title : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">{{ __('الحالة') }}</label>
                    <select name="status" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900">
                        <option value="">{{ __('كل الحالات') }}</option>
                        <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>{{ __('حاضر') }}</option>
                        <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>{{ __('متأخر') }}</option>
                        <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>{{ __('جزئي') }}</option>
                        <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>{{ __('غائب') }}</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white">
                        <i class="fas fa-search"></i>
                        بحث
                    </button>
                    @if(request()->anyFilled(['lecture_id', 'status']))
                        <a href="{{ route('admin.attendance.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-5 border-b border-slate-200 bg-slate-50">
            <h3 class="text-lg font-black text-slate-900">{{ __('سجلات الحضور') }}</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-700 uppercase">{{ __('المحاضرة') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-700 uppercase">{{ __('الطالب') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-700 uppercase">{{ __('الحالة') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-700 uppercase">{{ __('الدقائق') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-700 uppercase">{{ __('النسبة') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-700 uppercase">{{ __('التاريخ') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse($records as $record)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('admin.attendance.lecture', $record->lecture_id) }}" class="font-semibold text-blue-600 hover:text-blue-700">
                                    {{ $record->lecture->title ?? '—' }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-900">{{ $record->student->name ?? __('غير محدد') }}</td>
                            <td class="px-6 py-4 text-sm">
                                @php
                                    $statusClasses = [
                                        'present' => 'bg-emerald-100 text-emerald-700',
                                        'late' => 'bg-amber-100 text-amber-700',
                                        'partial' => 'bg-sky-100 text-sky-700',
                                        'absent' => 'bg-rose-100 text-rose-700',
                                    ];
                                @endphp
                                <span class="inline-flex px-2.5 py-1 rounded-lg text-xs font-semibold {{ $statusClasses[$record->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $record->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ (int) ($record->attendance_minutes ?? 0) }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ number_format((float) ($record->attendance_percentage ?? 0), 1) }}%</td>
                            <td class="px-6 py-4 text-sm text-slate-500">{{ optional($record->created_at)->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-600">{{ __('لا توجد سجلات حضور مطابقة.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                {{ $records->appends(request()->query())->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
