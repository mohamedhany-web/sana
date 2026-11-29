@extends('layouts.admin')

@section('title', __('إضافة منهج'))
@section('header', __('إضافة منهج'))

@section('content')
<div class="w-full max-w-3xl mx-auto px-4 py-6 space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
        <div class="mb-5">
            <a href="{{ route('admin.education-curricula.index') }}" class="text-sm font-semibold text-violet-700 hover:underline">
                ← رجوع للمناهج
            </a>
            <h1 class="text-xl font-black text-slate-900 mt-2">إضافة منهج جديد</h1>
            <p class="text-sm text-slate-600 mt-1">سيظهر للطالب في التسجيل بعد التفعيل.</p>
        </div>
        <form method="POST" action="{{ route('admin.education-curricula.store') }}" class="space-y-5">
            @csrf
            @include('admin.education-curricula._form')
            <div class="flex gap-2 pt-2">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-violet-600 text-white font-bold hover:bg-violet-700">
                    <i class="fas fa-save"></i> حفظ
                </button>
                <a href="{{ route('admin.education-curricula.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
