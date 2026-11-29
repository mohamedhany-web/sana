@php
    /** @var \App\Models\EducationCurriculum|null $curriculum */
    $curriculum = $curriculum ?? null;
@endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">اسم المنهج (عربي) *</label>
        <input type="text" name="name_ar" required maxlength="255"
               value="{{ old('name_ar', $curriculum->name_ar ?? '') }}"
               class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500"
               placeholder="مثال: المنهج السعودي">
        @error('name_ar')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">الاسم بالإنجليزية</label>
        <input type="text" name="name_en" maxlength="255" dir="ltr"
               value="{{ old('name_en', $curriculum->name_en ?? '') }}"
               class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500"
               placeholder="Saudi curriculum">
        @error('name_en')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">الرمز (اختياري)</label>
        <input type="text" name="code" maxlength="40" dir="ltr"
               value="{{ old('code', $curriculum->code ?? '') }}"
               class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 text-sm font-mono focus:ring-2 focus:ring-violet-500 focus:border-violet-500"
               placeholder="saudi">
        <p class="mt-1 text-[11px] text-slate-500">يُولَّد تلقائياً إن تركته فارغاً</p>
        @error('code')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">كود الدولة</label>
        <input type="text" name="country_code" maxlength="8" dir="ltr"
               value="{{ old('country_code', $curriculum->country_code ?? '') }}"
               class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500"
               placeholder="SA / EG">
        @error('country_code')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">الترتيب</label>
        <input type="number" name="sort_order" min="0"
               value="{{ old('sort_order', $curriculum->sort_order ?? 0) }}"
               class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">وصف مختصر</label>
        <textarea name="description" rows="2" maxlength="500"
                  class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500"
                  placeholder="يظهر اختيارياً في لوحة الإدارة">{{ old('description', $curriculum->description ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-violet-600 focus:ring-violet-500"
                   @checked(old('is_active', $curriculum->is_active ?? true))>
            ظاهر في صفحة التسجيل
        </label>
    </div>
</div>
