@extends('layouts.admin')

@section('title', __('مناهج الطلاب'))
@section('header', __('مناهج الطلاب'))

@section('content')
<div class="w-full max-w-full px-4 py-6 space-y-6">
    <div class="bg-gradient-to-l from-[#2A1050] via-indigo-700 to-violet-600 rounded-2xl p-6 text-white shadow-lg">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <nav class="text-sm text-white/80 mb-2">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-white">لوحة التحكم</a>
                    <span class="mx-2">/</span>
                    <span>مناهج الطلاب</span>
                </nav>
                <h1 class="text-xl sm:text-2xl font-bold">مناهج التسجيل</h1>
                <p class="text-sm text-white/90 mt-1 max-w-2xl">
                    المناهج الظاهرة للطالب عند إنشاء الحساب (سعودي، مصري، …). عطّل أي منهج لإخفائه من التسجيل دون حذف بيانات الطلاب.
                </p>
            </div>
            <a href="{{ route('admin.education-curricula.create') }}"
               class="inline-flex items-center gap-2 bg-white text-[#2A1050] hover:bg-slate-100 px-4 py-2.5 rounded-xl font-semibold">
                <i class="fas fa-plus"></i>
                إضافة منهج
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-xs text-slate-500 mb-1">إجمالي المناهج</p>
            <p class="text-2xl font-bold text-slate-900">{{ $summary['total'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-xs text-slate-500 mb-1">ظاهرة في التسجيل</p>
            <p class="text-2xl font-bold text-emerald-600">{{ $summary['active'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-xs text-slate-500 mb-1">طلاب مرتبطون</p>
            <p class="text-2xl font-bold text-slate-900">{{ $summary['students'] }}</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-right font-bold">المنهج</th>
                        <th class="px-4 py-3 text-right font-bold">الرمز</th>
                        <th class="px-4 py-3 text-right font-bold">الدولة</th>
                        <th class="px-4 py-3 text-right font-bold">الطلاب</th>
                        <th class="px-4 py-3 text-right font-bold">الترتيب</th>
                        <th class="px-4 py-3 text-right font-bold">الحالة</th>
                        <th class="px-4 py-3 text-right font-bold">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($curricula as $row)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3">
                                <p class="font-bold text-slate-900">{{ $row->name_ar }}</p>
                                @if($row->name_en)
                                    <p class="text-xs text-slate-500" dir="ltr">{{ $row->name_en }}</p>
                                @endif
                                @if($row->description)
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $row->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-xs" dir="ltr">{{ $row->code }}</td>
                            <td class="px-4 py-3">{{ $row->country_code ?: '—' }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $row->student_profiles_count }}</td>
                            <td class="px-4 py-3">{{ $row->sort_order }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2.5 py-1 rounded-lg text-xs font-semibold {{ $row->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $row->is_active ? 'ظاهر' : 'مخفي' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.education-curricula.edit', $row) }}"
                                       class="w-8 h-8 flex items-center justify-center rounded-lg bg-violet-100 text-violet-700 hover:bg-violet-200" title="تعديل">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.education-curricula.toggle', $row) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-amber-100 text-amber-700 hover:bg-amber-200" title="تفعيل/إيقاف">
                                            <i class="fas fa-power-off text-xs"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.education-curricula.destroy', $row) }}" method="POST"
                                          onsubmit="return confirm('حذف المنهج؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-rose-100 text-rose-700 hover:bg-rose-200" title="حذف">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-slate-500">لا توجد مناهج بعد — أضف منهجاً ليظهر في التسجيل.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
