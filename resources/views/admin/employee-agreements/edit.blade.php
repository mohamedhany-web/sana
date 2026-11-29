@extends('layouts.admin')

@section('title', __('تعديل اتفاقية الموظف - ') . config('app.name', 'math2go'))
@section('header', __('تعديل اتفاقية الموظف'))

@section('content')
<div class="p-3 sm:p-4 md:p-6 space-y-4 sm:space-y-6" style="background: #f8fafc; min-height: 100vh;">
    <section class="rounded-2xl bg-white/95 backdrop-blur border-2 border-slate-200/50 shadow-xl overflow-hidden">
        <div class="px-5 py-6 sm:px-8 lg:px-12 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-amber-500 via-amber-600 to-orange-600 flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-edit text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900">{{ __('تعديل اتفاقية الموظف') }}</h2>
                    <p class="text-sm text-slate-600 mt-1">{{ __('تعديل اتفاقية:') }} {{ $employeeAgreement->title }}</p>
                </div>
            </div>
        </div>
        @if(session('error'))
            <div class="mx-5 mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mx-5 mb-4 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800">
                <p class="font-semibold mb-1"><i class="fas fa-exclamation-triangle ml-1"></i>{{ __('يرجى تصحيح الأخطاء التالية:') }}</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('admin.employee-agreements.update', $employeeAgreement) }}" class="px-5 py-6 sm:px-8 lg:px-12">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('الموظف') }} <span class="text-red-500">*</span></label>
                    <select name="employee_id" required class="w-full rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 transition-all">
                        <option value="">{{ __('اختر الموظف') }}</option>
                        @forelse($employees as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id', $employeeAgreement->employee_id) == $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }} 
                                @if($employee->email)
                                    ({{ $employee->email }})
                                @endif
                            </option>
                        @empty
                            <option value="" disabled>{{ __('لا يوجد موظفين متاحين') }}</option>
                        @endforelse
                    </select>
                    @error('employee_id')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('عنوان الاتفاقية') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $employeeAgreement->title) }}" required class="w-full rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 transition-all" placeholder="{{ __('مثال: اتفاقية عمل مع الموظف...') }}" />
                    @error('title')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('الراتب') }} ({{ __('public.currency') }}) <span class="text-red-500">*</span></label>
                    <input type="number" name="salary" step="0.01" min="0" value="{{ old('salary', $employeeAgreement->salary) }}" required class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 transition-all" placeholder="0.00" />
                    <p class="mt-1 text-xs text-slate-500">{{ __('الراتب الشهري للموظف') }}</p>
                    @error('salary')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('تاريخ البدء') }} <span class="text-red-500">*</span></label>
                    <input type="date" name="start_date" value="{{ old('start_date', $employeeAgreement->start_date->format('Y-m-d')) }}" required class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 transition-all" />
                    @error('start_date')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('تاريخ الانتهاء') }}</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $employeeAgreement->end_date ? $employeeAgreement->end_date->format('Y-m-d') : '') }}" class="w-full rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 transition-all" />
                    @error('end_date')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('الحالة') }} <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 transition-all">
                        <option value="draft" {{ old('status', $employeeAgreement->status) == 'draft' ? 'selected' : '' }}>{{ __('مسودة') }}</option>
                        <option value="active" {{ old('status', $employeeAgreement->status) == 'active' ? 'selected' : '' }}>{{ __('نشط') }}</option>
                        <option value="suspended" {{ old('status', $employeeAgreement->status) == 'suspended' ? 'selected' : '' }}>{{ __('معلق') }}</option>
                        <option value="terminated" {{ old('status', $employeeAgreement->status) == 'terminated' ? 'selected' : '' }}>{{ __('منتهي') }}</option>
                        <option value="completed" {{ old('status', $employeeAgreement->status) == 'completed' ? 'selected' : '' }}>{{ __('مكتمل') }}</option>
                    </select>
                    @error('status')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('الوصف') }}</label>
                    <textarea name="description" rows="3" class="w-full rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 transition-all" placeholder="{{ __('وصف مختصر للاتفاقية...') }}">{{ old('description', $employeeAgreement->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('شروط العقد') }}</label>
                    <textarea name="contract_terms" rows="5" class="w-full rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 transition-all" placeholder="{{ __('شروط وأحكام العقد...') }}">{{ old('contract_terms', $employeeAgreement->contract_terms) }}</textarea>
                    @error('contract_terms')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('بنود الاتفاقية') }}</label>
                    <textarea name="agreement_terms" rows="5" class="w-full rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 transition-all" placeholder="{{ __('بنود وأحكام الاتفاقية...') }}">{{ old('agreement_terms', $employeeAgreement->agreement_terms) }}</textarea>
                    @error('agreement_terms')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('ملاحظات') }}</label>
                    <textarea name="notes" rows="3" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 transition-all" placeholder="{{ __('ملاحظات إضافية...') }}">{{ old('notes', $employeeAgreement->notes) }}</textarea>
                    @error('notes')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-6 border-t border-slate-200">
                <a href="{{ route('admin.employee-agreements.show', $employeeAgreement) }}" class="inline-flex items-center gap-2 rounded-xl border-2 border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    {{ __('إلغاء') }}
                </a>
                <button type="submit" class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all">
                    <i class="fas fa-save"></i>
                    {{ __('حفظ التعديلات') }}
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
