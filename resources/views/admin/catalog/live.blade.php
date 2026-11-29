@extends('layouts.admin')

@section('title', 'الكورسات اللايف')
@section('header', 'قسم الكورسات اللايف (١:١ والمجموعات)')

@section('content')
<div class="space-y-6">
    @include('admin.partials.catalog-path-map', ['focus' => 'live'])

    <section class="rounded-2xl bg-white border border-slate-200 shadow-lg overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-l from-pink-50 to-white border-b border-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500 to-rose-600 flex items-center justify-center text-white shadow-md">
                        <i class="fas fa-video text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 m-0">اللايف فقط</h2>
                        <p class="text-sm text-slate-600 mt-0.5 m-0">
                            حجز <strong>١:١</strong> وعروض <strong>المجموعات</strong> الظاهرة في <strong dir="ltr">/instructors</strong> — منفصل عن الكورسات المسجّلة.
                        </p>
                    </div>
                </div>
                @if(Route::has('admin.catalog.recorded'))
                    <a href="{{ route('admin.catalog.recorded') }}" class="inline-flex items-center gap-2 text-sm font-bold text-sky-700 hover:underline">
                        <i class="fas fa-play"></i> الانتقال لقسم المسجّل
                    </a>
                @endif
            </div>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 p-6">
            <div class="rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-semibold text-slate-500 m-0">ملفات معلّمين</p>
                <p class="text-2xl font-black text-slate-900 mt-1 tabular-nums m-0">{{ number_format($stats['profiles'] ?? 0) }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-semibold text-slate-500 m-0">قابل للحجز ١:١</p>
                <p class="text-2xl font-black text-pink-700 mt-1 tabular-nums m-0">{{ number_format($stats['bookable'] ?? 0) }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-semibold text-slate-500 m-0">عروض مجموعات</p>
                <p class="text-2xl font-black text-violet-700 mt-1 tabular-nums m-0">{{ number_format($stats['group_offers'] ?? 0) }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-semibold text-slate-500 m-0">حجوزات</p>
                <p class="text-2xl font-black text-amber-700 mt-1 tabular-nums m-0">{{ number_format($stats['bookings'] ?? 0) }}</p>
            </div>
        </div>
        <div class="px-6 pb-5">
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm text-slate-700 leading-7">
                <strong class="text-slate-900">مسار الإدخال المقترح:</strong>
                ملف معلّم عام ← تفعيل الحجز (١:١) أو إنشاء عرض مجموعة ← تسكين/حجز الطالب ← متابعة الحجوزات.
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="rounded-2xl border-2 border-sky-200 bg-sky-50/40 p-5">
            <h3 class="font-black text-sky-900 text-base m-0 flex items-center gap-2">
                <i class="fas fa-user"></i> مسار ١:١
            </h3>
            <ol class="text-sm text-slate-700 mt-3 m-0 ps-5 space-y-1.5 list-decimal leading-6">
                <li>أكمل ملف المعلّم العام</li>
                <li>فعّل الحجز من «تفعيل الحجز»</li>
                <li>اسكن طالبًا أو اتركه يحجز من الموقع</li>
            </ol>
        </div>
        <div class="rounded-2xl border-2 border-pink-200 bg-pink-50/40 p-5">
            <h3 class="font-black text-pink-900 text-base m-0 flex items-center gap-2">
                <i class="fas fa-users"></i> مسار المجموعة
            </h3>
            <ol class="text-sm text-slate-700 mt-3 m-0 ps-5 space-y-1.5 list-decimal leading-6">
                <li>أنشئ عرض مجموعة من «عروض المجموعات»</li>
                <li>حدد المعلّم والسعة والجدول</li>
                <li>تابع الحجوزات والتسكين من لوحة اللايف</li>
            </ol>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse($cards as $card)
            <a href="{{ route($card['route']) }}"
               class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md hover:border-pink-300 transition-all no-underline text-inherit flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <span class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $card['color'] }} text-white flex items-center justify-center shadow">
                        <i class="fas {{ $card['icon'] }}"></i>
                    </span>
                    <span class="text-[11px] font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded-lg">{{ $card['meta'] }}</span>
                </div>
                <div>
                    <h3 class="font-black text-slate-900 text-lg m-0 group-hover:text-pink-700">{{ $card['title'] }}</h3>
                    <p class="text-sm text-slate-600 mt-1 m-0 leading-relaxed">{{ $card['desc'] }}</p>
                </div>
                <span class="mt-auto text-xs font-bold text-pink-600">{{ $card['cta'] ?? 'فتح القسم' }} ←</span>
            </a>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-600">
                لا توجد صلاحيات لعرض أدوات اللايف.
            </div>
        @endforelse
    </div>
</div>
@endsection
