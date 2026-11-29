<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationCurriculum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EducationCurriculumController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            if ($user && ($user->isSuperAdmin()
                || $user->hasPermission('manage.courses')
                || $user->hasPermission('manage.academic-years')
                || $user->hasPermission('manage.academic-subjects'))) {
                return $next($request);
            }

            abort(403);
        });
    }

    public function index(): View
    {
        $curricula = EducationCurriculum::query()
            ->ordered()
            ->withCount('studentProfiles')
            ->get();

        $summary = [
            'total' => $curricula->count(),
            'active' => $curricula->where('is_active', true)->count(),
            'students' => $curricula->sum('student_profiles_count'),
        ];

        return view('admin.education-curricula.index', compact('curricula', 'summary'));
    }

    public function create(): View
    {
        return view('admin.education-curricula.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        EducationCurriculum::create([
            'code' => $validated['code'],
            'name_ar' => $validated['name_ar'],
            'name_en' => $validated['name_en'] ?? null,
            'country_code' => $validated['country_code'] ?? null,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? ((int) (EducationCurriculum::max('sort_order') ?? 0) + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.education-curricula.index')
            ->with('success', __('تم إضافة المنهج بنجاح'));
    }

    public function edit(EducationCurriculum $educationCurriculum): View
    {
        return view('admin.education-curricula.edit', [
            'curriculum' => $educationCurriculum,
        ]);
    }

    public function update(Request $request, EducationCurriculum $educationCurriculum): RedirectResponse
    {
        $validated = $this->validated($request, $educationCurriculum->id);

        $educationCurriculum->update([
            'code' => $validated['code'],
            'name_ar' => $validated['name_ar'],
            'name_en' => $validated['name_en'] ?? null,
            'country_code' => $validated['country_code'] ?? null,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $educationCurriculum->sort_order,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.education-curricula.index')
            ->with('success', __('تم تحديث المنهج بنجاح'));
    }

    public function destroy(EducationCurriculum $educationCurriculum): RedirectResponse
    {
        if ($educationCurriculum->studentProfiles()->exists()) {
            return back()->with('error', __('لا يمكن حذف منهج مرتبط بطلاب. عطّله بدلاً من الحذف.'));
        }

        $educationCurriculum->delete();

        return redirect()->route('admin.education-curricula.index')
            ->with('success', __('تم حذف المنهج'));
    }

    public function toggleStatus(EducationCurriculum $educationCurriculum): RedirectResponse
    {
        $educationCurriculum->update(['is_active' => ! $educationCurriculum->is_active]);

        return back()->with('success', $educationCurriculum->is_active
            ? __('تم تفعيل المنهج — سيظهر في التسجيل')
            : __('تم إيقاف المنهج — لن يظهر في التسجيل'));
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'code' => [
                'nullable',
                'string',
                'max:40',
                Rule::unique('education_curricula', 'code')->ignore($ignoreId),
            ],
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'country_code' => 'nullable|string|max:8',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ], [
            'name_ar.required' => __('اسم المنهج بالعربية مطلوب'),
            'code.unique' => __('رمز المنهج مستخدم مسبقاً'),
        ]);

        $code = trim((string) ($validated['code'] ?? ''));
        if ($code === '') {
            $base = Str::slug($validated['name_en'] ?? $validated['name_ar'], '_');
            if ($base === '') {
                $base = 'curriculum';
            }
            $code = $base;
            $i = 1;
            while (EducationCurriculum::query()
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where('code', $code)
                ->exists()) {
                $code = $base.'_'.$i;
                $i++;
            }
        }

        $validated['code'] = Str::lower($code);
        if (! empty($validated['country_code'])) {
            $validated['country_code'] = Str::upper(trim((string) $validated['country_code']));
        }

        return $validated;
    }
}
