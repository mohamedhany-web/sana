<?php

namespace App\Services;

use App\Support\AcademicSubjectCatalog;
use App\Models\InstructorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class TutorApplicationFormService
{
    public static function optionKeys(string $section): array
    {
        return array_keys(config('tutor_application.'.$section, []));
    }

    /**
     * حقول إنشاء الحساب فقط (التقديم العام).
     *
     * @return array<string, mixed>
     */
    public static function registrationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nationality' => ['required', 'string', 'max:80'],
            'country_city' => ['required', 'string', 'max:120'],
            'country_code' => ['required', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:30'],
            'linkedin_url' => ['nullable', 'string', 'max:500', 'url'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ];
    }

    public static function validateRegistration(Request $request): array
    {
        $request->merge([
            'linkedin_url' => trim((string) $request->input('linkedin_url')) ?: null,
        ]);

        return $request->validate(
            self::registrationRules(),
            self::validationMessages(),
            self::validationAttributes()
        );
    }

    /**
     * باقي ملف التقديم بعد إنشاء الحساب (بدون بريد/كلمة مرور).
     *
     * @return array<string, mixed>
     */
    /**
     * قواعد إكمال الملف بعد التسجيل — تتبع منشئ النماذج (إلزامي/اختياري/إخفاء).
     */
    public static function completionRules(): array
    {
        $rules = self::legacyValidationRules();
        unset(
            $rules['email'],
            $rules['password'],
            $rules['nationality'],
            $rules['country_city'],
            $rules['country_code'],
            $rules['phone'],
            $rules['linkedin_url'],
        );

        // الاسم يبقى قابلاً للتعديل من داخل المنصة ودائماً مطلوب
        $rules['name'] = ['required', 'string', 'max:120'];

        $rules = self::applySchemaToRules($rules);
        $rules = array_merge($rules, TutorFormSchemaService::customFieldValidationRules());

        // لا تُعاد حقول التسجيل حتى لو أُنشطت في المخطط بالخطأ
        foreach (TutorFormSchemaService::registrationOnlyFieldKeys() as $lockedOut) {
            unset($rules[$lockedOut], $rules[$lockedOut.'.*']);
        }
        $rules['name'] = ['required', 'string', 'max:120'];

        return $rules;
    }

    public static function validateCompletion(Request $request): array
    {
        $request->merge([
            'demo_video_link' => trim((string) $request->input('demo_video_link')) ?: null,
        ]);

        $data = $request->validate(
            self::completionRules(),
            self::validationMessages(),
            self::validationAttributes()
        );

        if (! empty($data['subject_ids'])) {
            AcademicSubjectCatalog::assertActiveSubjectIds($data['subject_ids']);
        }

        $videoActive = TutorFormSchemaService::isFieldActive('demo_video');
        $videoRequired = TutorFormSchemaService::isFieldRequired('demo_video', true);

        if ($videoActive) {
            $videoMax = self::videoMaxMb();
            $hasFile = $request->hasFile('demo_video');
            $hasLink = ! empty($data['demo_video_link']);
            $useExternal = filter_var($request->input('video_use_external_link'), FILTER_VALIDATE_BOOLEAN);

            if ($hasFile && ! $hasLink) {
                $bytes = (int) $request->file('demo_video')->getSize();
                if ($bytes > ($videoMax * 1024 * 1024)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'demo_video' => __('tutor.apply_validation.video_size', ['max' => $videoMax]),
                    ]);
                }
            }

            if ($videoRequired && ! $hasFile && ! $hasLink) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'demo_video' => __('tutor.apply_validation.video_required', ['max' => $videoMax]),
                ]);
            }

            if ($useExternal && ! $hasLink) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'demo_video_link' => __('tutor.apply_validation.video_link_required'),
                ]);
            }

            if (! $hasLink) {
                $data['demo_video_link'] = null;
            }

            $data['video_delivery'] = $hasFile
                ? ($hasLink ? 'file_and_link' : 'file')
                : ($hasLink ? 'external_link' : null);
        }

        if (TutorFormSchemaService::isFieldActive('commitments') && TutorFormSchemaService::isFieldRequired('commitments', true)) {
            $commitmentKeys = array_keys(config('tutor_application.commitments', []));
            foreach ($commitmentKeys as $key) {
                if (! filter_var($data['commitments'][$key] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'commitments.'.$key => __('tutor.apply_validation.commitment_required'),
                    ]);
                }
            }
        }

        return $data;
    }

    /**
     * خريطة مراحل صفحة إكمال الملف.
     *
     * @return array<int, list<string>>
     */
    public static function completeStepFieldMap(): array
    {
        $schemaMap = TutorFormSchemaService::completionStepFieldMap();
        if ($schemaMap !== []) {
            return $schemaMap;
        }

        return [
            1 => ['name', 'degree_qualification', 'specialization', 'years_experience', 'last_workplace', 'grades_taught', 'curricula_experience_text', 'headline', 'bio'],
            2 => ['specializations', 'specializations_other', 'curricula', 'stages', 'lesson_formats', 'subject_ids', 'academic_year_ids'],
            3 => ['weekly_availability', 'tech_skills'],
            4 => ['demo_video', 'demo_video_link', 'video_topic_title', 'video_grade_level', 'cv', 'degree_photo', 'id_photo', 'experience_certs', 'training_certs', 'portfolio_file'],
            5 => ['why_sana', 'weak_student_approach', 'online_interactivity', 'teaching_tools', 'expected_rate', 'available_start_date'],
            6 => ['commitments', 'declaration_agreed', 'declaration_name', 'declaration_signature', 'matching_modes'],
        ];
    }

    public static function resumeCompleteStepFromErrors(\Illuminate\Support\MessageBag|\Illuminate\Support\ViewErrorBag $errors): int
    {
        if ($errors instanceof \Illuminate\Support\ViewErrorBag) {
            $errors = $errors->getBag('default');
        }

        foreach (self::completeStepFieldMap() as $step => $fields) {
            foreach ($fields as $field) {
                if ($errors->has($field) || $errors->has($field.'.*')) {
                    return $step;
                }
            }
            foreach ($errors->keys() as $key) {
                foreach ($fields as $field) {
                    if (self::errorMatchesStepField((string) $key, $field)) {
                        return $step;
                    }
                }
            }
        }

        return 1;
    }

    /**
     * القواعد الثابتة (قبل منشئ النماذج) — تُستخدم لمسار إكمال الملف بعد التسجيل.
     *
     * @return array<string, mixed>
     */
    public static function legacyValidationRules(): array
    {
        $specKeys = implode(',', self::optionKeys('specializations'));
        $curriculaKeys = implode(',', self::optionKeys('curricula'));
        $stageKeys = implode(',', self::optionKeys('stages'));
        $formatKeys = implode(',', self::optionKeys('lesson_formats'));
        $techKeys = implode(',', self::optionKeys('tech_skills'));
        $videoMax = self::videoMaxMb();
        $docMax = (int) config('tutor_application.document_max_mb', 15);

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nationality' => ['required', 'string', 'max:80'],
            'country_city' => ['required', 'string', 'max:120'],
            'country_code' => ['required', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:30'],
            'linkedin_url' => ['nullable', 'string', 'max:500', 'url'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],

            'degree_qualification' => ['required', 'string', 'max:200'],
            'specialization' => ['required', 'string', 'max:200'],
            'years_experience' => ['required', 'integer', 'min:0', 'max:50'],
            'last_workplace' => ['required', 'string', 'max:300'],
            'grades_taught' => ['required', 'string', 'max:2000'],
            'curricula_experience_text' => ['required', 'string', 'max:2000'],
            'headline' => ['required', 'string', 'max:200'],
            'bio' => ['required', 'string', 'max:5000'],

            'specializations' => ['required', 'array', 'min:1'],
            'specializations.*' => ['string', 'in:'.$specKeys],
            'specializations_other' => ['nullable', 'required_if:specializations,other', 'string', 'max:200'],

            'curricula' => ['required', 'array', 'min:1'],
            'curricula.*' => ['string', 'in:'.$curriculaKeys],

            'stages' => ['required', 'array', 'min:1'],
            'stages.*' => ['string', 'in:'.$stageKeys],

            'lesson_formats' => ['required', 'array', 'min:1'],
            'lesson_formats.*' => ['string', 'in:'.$formatKeys],

            'subject_ids' => ['required', 'array', 'min:1'],
            'subject_ids.*' => ['integer', 'exists:academic_subjects,id'],
            'academic_year_ids' => ['required', 'array', 'min:1'],
            'academic_year_ids.*' => ['integer', 'exists:academic_years,id'],

            'matching_modes' => ['required', 'array', 'min:1'],
            'matching_modes.*' => ['in:assisted,self_schedule,pick_teacher'],

            'weekly_availability' => ['nullable', 'array'],

            'tech_skills' => ['required', 'array', 'min:1'],
            'tech_skills.*' => ['string', 'in:'.$techKeys],

            'demo_video' => ['nullable', 'file', 'mimetypes:video/mp4,video/quicktime,video/webm,video/x-msvideo', 'max:'.($videoMax * 1024)],
            'demo_video_link' => ['nullable', 'string', 'max:1000', 'url'],
            'video_use_external_link' => ['nullable', 'boolean'],
            'video_topic_title' => ['required', 'string', 'max:300'],
            'video_grade_level' => ['required', 'string', 'max:120'],

            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:'.($docMax * 1024)],
            'degree_photo' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:'.($docMax * 1024)],
            'id_photo' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:'.($docMax * 1024)],
            'experience_certs' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:'.($docMax * 1024)],
            'training_certs' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:'.($docMax * 1024)],
            'portfolio_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,ppt,pptx', 'max:'.($docMax * 1024)],

            'why_sana' => ['required', 'string', 'max:5000'],
            'weak_student_approach' => ['required', 'string', 'max:5000'],
            'online_interactivity' => ['required', 'string', 'max:5000'],
            'teaching_tools' => ['required', 'string', 'max:5000'],
            'expected_rate' => ['required', 'string', 'max:200'],
            'available_start_date' => ['required', 'string', 'max:120'],

            'commitments' => ['required', 'array'],

            'declaration_agreed' => ['accepted'],
            'declaration_name' => ['required', 'string', 'max:120'],
            'declaration_signature' => ['required', 'string', 'max:200'],
        ];

        foreach (array_keys(config('tutor_application.weekdays', [])) as $day) {
            $rules["weekly_availability.{$day}.periods"] = ['nullable', 'string', 'max:500'];
            $rules["weekly_availability.{$day}.notes"] = ['nullable', 'string', 'max:500'];
        }

        return $rules;
    }

    public static function validationRules(): array
    {
        $rules = self::legacyValidationRules();
        $rules = self::applySchemaToRules($rules);
        $rules = array_merge($rules, TutorFormSchemaService::customFieldValidationRules());

        return $rules;
    }

    /**
     * تطبيق إعدادات النموذج من الإدارة: إخفاء الحقول غير النشطة وتعديل الإلزام.
     *
     * @param  array<string, mixed>  $rules
     * @return array<string, mixed>
     */
    private static function applySchemaToRules(array $rules): array
    {
        if (! TutorFormSchemaService::isEnabled()) {
            return $rules;
        }

        $systemKeys = [
            'name', 'email', 'nationality', 'country_city', 'country_code', 'phone', 'linkedin_url',
            'password',
            'degree_qualification', 'specialization', 'years_experience', 'last_workplace',
            'grades_taught', 'curricula_experience_text', 'headline', 'bio',
            'specializations', 'specializations_other', 'curricula', 'stages', 'lesson_formats',
            'subject_ids', 'academic_year_ids', 'matching_modes', 'weekly_availability', 'tech_skills',
            // demo_video يبقى nullable دائماً — التحقق (ملف أو رابط) في validate()
            'demo_video_link', 'video_topic_title', 'video_grade_level',
            'cv', 'degree_photo', 'id_photo', 'experience_certs', 'training_certs', 'portfolio_file',
            'why_sana', 'weak_student_approach', 'online_interactivity', 'teaching_tools',
            'expected_rate', 'available_start_date', 'commitments',
            'declaration_agreed', 'declaration_name', 'declaration_signature',
        ];

        foreach ($systemKeys as $key) {
            if (! isset($rules[$key])) {
                continue;
            }
            if (! TutorFormSchemaService::isFieldActive($key)) {
                unset($rules[$key], $rules[$key.'.*']);
                continue;
            }

            $required = TutorFormSchemaService::isFieldRequired($key, true);
            // رابط الفيديو اختياري ما لم يُفعَّل الوضع الخارجي (يُفحص لاحقاً)
            if ($key === 'demo_video_link') {
                $required = false;
            }
            // «تخصصات أخرى» فقط عند اختيار other — حتى لو وُسمت مطلوبة في المنشئ
            if ($key === 'specializations_other') {
                $rules[$key] = ['nullable', 'required_if:specializations,other', 'string', 'max:200'];
                continue;
            }
            $rules[$key] = self::toggleRequiredRule($rules[$key], $required);

            // password always needs confirmed when present
            if ($key === 'password' && $required && ! in_array('confirmed', $rules[$key], true)) {
                $rules[$key][] = 'confirmed';
            }

            if ($key === 'declaration_agreed') {
                $rules[$key] = $required ? ['accepted'] : ['nullable'];
            }

            if (in_array($key, ['specializations', 'curricula', 'stages', 'lesson_formats', 'subject_ids', 'academic_year_ids', 'tech_skills', 'matching_modes'], true)) {
                if ($required) {
                    $rules[$key] = self::ensureArrayMin($rules[$key], 1);
                } else {
                    $rules[$key] = self::removeArrayMin($rules[$key]);
                    $rules[$key] = self::toggleRequiredRule($rules[$key], false);
                }
            }
        }

        // حقول الحساب الأساسية تبقى إلزامية دائماً لإنشاء المستخدم
        foreach (['name', 'email', 'password'] as $locked) {
            if (isset($rules[$locked])) {
                $rules[$locked] = self::toggleRequiredRule($rules[$locked], true);
                if ($locked === 'password' && ! in_array('confirmed', $rules[$locked], true)) {
                    $rules[$locked][] = 'confirmed';
                }
            }
        }

        return $rules;
    }

    /** @param  list<mixed>|mixed  $rule */
    private static function toggleRequiredRule($rule, bool $required): array
    {
        $arr = is_array($rule) ? $rule : [$rule];
        $arr = array_values(array_filter($arr, fn ($r) => ! in_array($r, ['required', 'nullable', 'sometimes', 'accepted'], true)));
        array_unshift($arr, $required ? 'required' : 'nullable');

        return $arr;
    }

    private static function ensureArrayMin(array $rules, int $min): array
    {
        $rules = array_values(array_filter($rules, fn ($r) => ! (is_string($r) && str_starts_with($r, 'min:'))));
        $rules[] = 'min:'.$min;

        return $rules;
    }

    private static function removeArrayMin(array $rules): array
    {
        return array_values(array_filter($rules, fn ($r) => ! (is_string($r) && str_starts_with($r, 'min:'))));
    }

    public static function videoMaxMb(): int
    {
        return max(1, (int) config('tutor_application.video_max_mb', 10));
    }

    public static function validate(Request $request): array
    {
        $request->merge([
            'demo_video_link' => trim((string) $request->input('demo_video_link')) ?: null,
        ]);

        $data = $request->validate(
            self::validationRules(),
            self::validationMessages(),
            self::validationAttributes()
        );

        if (! empty($data['subject_ids'])) {
            AcademicSubjectCatalog::assertActiveSubjectIds($data['subject_ids']);
        }

        $videoActive = TutorFormSchemaService::isFieldActive('demo_video');
        $videoRequired = TutorFormSchemaService::isFieldRequired('demo_video', true);

        if ($videoActive) {
            $videoMax = self::videoMaxMb();
            $hasFile = $request->hasFile('demo_video');
            $hasLink = ! empty($data['demo_video_link']);
            $useExternal = filter_var($request->input('video_use_external_link'), FILTER_VALIDATE_BOOLEAN);

            if ($hasFile && ! $hasLink) {
                $bytes = (int) $request->file('demo_video')->getSize();
                if ($bytes > ($videoMax * 1024 * 1024)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'demo_video' => __('tutor.apply_validation.video_size', ['max' => $videoMax]),
                    ]);
                }
            }

            if ($videoRequired && ! $hasFile && ! $hasLink) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'demo_video' => __('tutor.apply_validation.video_required', ['max' => $videoMax]),
                ]);
            }

            if ($useExternal && ! $hasLink) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'demo_video_link' => __('tutor.apply_validation.video_link_required'),
                ]);
            }

            if (! $hasLink) {
                $data['demo_video_link'] = null;
            }

            $data['video_delivery'] = $hasFile ? ($hasLink ? 'file_and_link' : 'file') : ($hasLink ? 'external_link' : null);
        }

        if (TutorFormSchemaService::isFieldActive('commitments') && TutorFormSchemaService::isFieldRequired('commitments', true)) {
            $commitmentKeys = array_keys(config('tutor_application.commitments', []));
            foreach ($commitmentKeys as $key) {
                if (! filter_var($data['commitments'][$key] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'commitments.'.$key => __('tutor.apply_validation.commitment_required'),
                    ]);
                }
            }
        }

        return $data;
    }

    public static function buildApplicationData(array $data, array $files = []): array
    {
        $weekly = [];
        $weeklyInput = $data['weekly_availability'] ?? [];
        foreach (config('tutor_application.weekdays', []) as $day => $label) {
            $row = $weeklyInput[$day] ?? [];
            $weekly[$day] = [
                'label' => $label,
                'periods' => trim((string) ($row['periods'] ?? '')),
                'notes' => trim((string) ($row['notes'] ?? '')),
            ];
        }

        return [
            'personal' => [
                'nationality' => $data['nationality'] ?? null,
                'country_city' => $data['country_city'] ?? null,
                'linkedin_url' => $data['linkedin_url'] ?? null,
            ],
            'qualification' => [
                'degree_qualification' => $data['degree_qualification'] ?? null,
                'specialization' => $data['specialization'] ?? null,
                'last_workplace' => $data['last_workplace'] ?? null,
                'grades_taught' => $data['grades_taught'] ?? null,
                'curricula_experience_text' => $data['curricula_experience_text'] ?? null,
            ],
            'teaching' => [
                'specializations' => $data['specializations'] ?? [],
                'specializations_other' => $data['specializations_other'] ?? null,
                'curricula' => $data['curricula'] ?? [],
                'stages' => $data['stages'] ?? [],
                'lesson_formats' => $data['lesson_formats'] ?? [],
            ],
            'weekly_availability' => $weekly,
            'tech_skills' => $data['tech_skills'] ?? [],
            'video' => [
                'topic_title' => $data['video_topic_title'] ?? null,
                'grade_level' => $data['video_grade_level'] ?? null,
                'file_path' => $files['demo_video'] ?? null,
                'link' => $data['demo_video_link'] ?? null,
                'delivery' => $data['video_delivery'] ?? (($files['demo_video'] ?? null) ? 'file' : 'external_link'),
            ],
            'documents' => [
                'cv' => $files['cv'] ?? null,
                'degree_photo' => $files['degree_photo'] ?? null,
                'id_photo' => $files['id_photo'] ?? null,
                'experience_certs' => $files['experience_certs'] ?? null,
                'training_certs' => $files['training_certs'] ?? null,
                'portfolio_file' => $files['portfolio_file'] ?? null,
            ],
            'screening' => [
                'why_sana' => $data['why_sana'] ?? null,
                'weak_student_approach' => $data['weak_student_approach'] ?? null,
                'online_interactivity' => $data['online_interactivity'] ?? null,
                'teaching_tools' => $data['teaching_tools'] ?? null,
                'expected_rate' => $data['expected_rate'] ?? null,
                'available_start_date' => $data['available_start_date'] ?? null,
            ],
            'commitments' => ! empty($data['commitments'])
                ? array_fill_keys(array_keys(config('tutor_application.commitments', [])), true)
                : [],
            'declaration' => [
                'name' => $data['declaration_name'] ?? null,
                'signature' => $data['declaration_signature'] ?? null,
                'date' => now()->toDateString(),
                'agreed_at' => now()->toIso8601String(),
            ],
            'custom' => TutorFormSchemaService::extractCustomValues($data, array_filter(
                $files,
                fn ($path, $key) => ! in_array($key, ['demo_video', 'cv', 'degree_photo', 'id_photo', 'experience_certs', 'training_certs', 'portfolio_file'], true),
                ARRAY_FILTER_USE_BOTH
            )),
            'form_version' => config('tutor_application.form_version', '2026-11-math2go'),
            'form_schema' => TutorFormSchemaService::isEnabled() ? 'dynamic' : 'legacy',
        ];
    }

    public static function sessionTypesFromFormats(array $formats): array
    {
        $types = [];
        if (in_array('one_to_one', $formats, true)) {
            $types[] = 'one_to_one';
        }
        if (in_array('small_group', $formats, true)) {
            $types[] = 'small_group';
        }

        return $types !== [] ? $types : ['one_to_one'];
    }

    public static function storeUploadedFiles(Request $request, int $userId): array
    {
        $map = [
            'demo_video' => 'demo-video',
            'cv' => 'cv',
            'degree_photo' => 'degree',
            'id_photo' => 'id',
            'experience_certs' => 'experience-certs',
            'training_certs' => 'training-certs',
            'portfolio_file' => 'portfolio',
        ];

        // حقول ملفات مخصصة من منشئ النموذج
        foreach (TutorFormSchemaService::activeFields() as $field) {
            if ($field->is_system || $field->field_type !== 'file') {
                continue;
            }
            $map[$field->field_key] = 'custom/'.$field->field_key;
        }

        $stored = [];
        foreach ($map as $field => $subdir) {
            $file = $request->file($field);
            if ($file instanceof UploadedFile) {
                $stored[$field] = TutorApplicationStorage::store($file, $userId, $subdir);
            }
        }

        return $stored;
    }

    /** @return array<string, string> */
    public static function validationMessages(): array
    {
        return [
            'required' => __('tutor.apply_validation.required'),
            'email' => __('tutor.apply_validation.email'),
            'email.unique' => __('tutor.apply_validation.email_unique'),
            'confirmed' => __('tutor.apply_validation.password_confirmed'),
            'password.min' => __('tutor.apply_validation.password_min'),
            'accepted' => __('tutor.apply_validation.commitment_required'),
            'url' => __('tutor.apply_validation.url_invalid'),
            'demo_video.mimetypes' => __('tutor.apply_validation.video_type'),
            'demo_video.max' => __('tutor.apply_validation.video_size', ['max' => self::videoMaxMb()]),
        ];
    }

    /** @return array<string, string> */
    public static function validationAttributes(): array
    {
        return [
            'name' => __('tutor.apply_validation.attr_name'),
            'email' => __('tutor.apply_validation.attr_email'),
            'password' => __('tutor.apply_validation.attr_password'),
            'nationality' => __('tutor.apply_validation.attr_nationality'),
            'country_city' => __('tutor.apply_validation.attr_country_city'),
            'phone' => __('tutor.apply_validation.attr_phone'),
            'linkedin_url' => __('tutor.apply_validation.attr_linkedin'),
            'specializations_other' => __('tutor.apply_validation.attr_specializations_other'),
            'demo_video_link' => __('tutor.apply_validation.attr_demo_video_link'),
            'id_photo' => __('tutor.apply_validation.attr_id_photo'),
            'experience_certs' => __('tutor.apply_validation.attr_experience_certs'),
            'training_certs' => __('tutor.apply_validation.attr_training_certs'),
            'portfolio_file' => __('tutor.apply_validation.attr_portfolio'),
            'matching_modes' => __('tutor.apply_validation.attr_matching_modes'),
            'headline' => __('tutor.apply_validation.attr_headline'),
            'bio' => __('tutor.apply_validation.attr_bio'),
            'years_experience' => __('tutor.apply_validation.attr_years'),
            'subject_ids' => __('tutor.apply_validation.attr_subjects'),
            'academic_year_ids' => __('tutor.apply_validation.attr_years_study'),
            'demo_video' => __('tutor.apply_validation.attr_demo_video'),
            'cv' => __('tutor.apply_validation.attr_cv'),
            'degree_photo' => __('tutor.apply_validation.attr_degree'),
            'why_sana' => __('tutor.apply_validation.attr_why_sana'),
            'declaration_name' => __('tutor.apply_validation.attr_declaration_name'),
            'declaration_signature' => __('tutor.apply_validation.attr_signature'),
        ];
    }

    public static function hasAcceptedPolicy(?InstructorProfile $profile): bool
    {
        return ! empty($profile?->application_data['policy']['accepted_at']);
    }

    public static function markPolicyAccepted(InstructorProfile $profile): void
    {
        $data = $profile->application_data ?? [];
        $data['policy'] = [
            'accepted_at' => now()->toIso8601String(),
            'version' => config('tutor_application.policy_version', '2026-11-math2go'),
        ];
        $profile->update(['application_data' => $data]);
    }

    public static function postApplyRedirect(User $user): string
    {
        $profile = $user->instructorProfile;
        if (! $profile) {
            return route('tutor.apply.policy');
        }
        if (! self::hasAcceptedPolicy($profile)) {
            return route('tutor.apply.policy');
        }
        if ($profile->needsApplicationCompletion()) {
            return route('instructor.tutor-lessons.hub');
        }
        if ($profile->isAwaitingAdminReview()) {
            return route('tutor.apply.thanks');
        }
        if (! $profile->tutor_onboarding_completed_at) {
            return route('instructor.tutor-lessons.setup');
        }

        return route('instructor.tutor-lessons.hub');
    }

    public static function isOpenInstructorAccount(User $user): bool
    {
        if (! in_array($user->role, ['instructor', 'teacher'], true)) {
            return false;
        }

        $profile = $user->instructorProfile;
        if (! $profile) {
            return false;
        }

        return in_array($profile->status, [
            InstructorProfile::STATUS_DRAFT,
            InstructorProfile::STATUS_PENDING_REVIEW,
        ], true);
    }

    public static function stepFieldMap(): array
    {
        if (TutorFormSchemaService::isEnabled()) {
            return TutorFormSchemaService::stepFieldMap();
        }

        return [
            2 => ['name', 'email', 'nationality', 'country_city', 'country_code', 'phone', 'linkedin_url'],
            3 => ['password', 'password_confirmation'],
            4 => ['degree_qualification', 'specialization', 'years_experience', 'last_workplace', 'grades_taught', 'curricula_experience_text', 'headline', 'bio'],
            5 => ['specializations', 'specializations_other', 'curricula', 'stages', 'lesson_formats', 'subject_ids', 'academic_year_ids'],
            6 => ['weekly_availability'],
            7 => ['tech_skills'],
            8 => ['demo_video', 'demo_video_link', 'video_topic_title', 'video_grade_level', 'cv', 'degree_photo', 'id_photo', 'experience_certs', 'training_certs', 'portfolio_file'],
            9 => ['why_sana', 'weak_student_approach', 'online_interactivity', 'teaching_tools', 'expected_rate', 'available_start_date'],
            10 => ['commitments', 'declaration_agreed', 'declaration_name', 'declaration_signature'],
            11 => ['matching_modes'],
        ];
    }

    private static function errorMatchesStepField(string $key, string $field): bool
    {
        return $key === $field
            || str_starts_with($key, $field.'.')
            || str_starts_with($key, $field.'[');
    }

    public static function errorsForStep(int $step, \Illuminate\Support\MessageBag|\Illuminate\Support\ViewErrorBag $errors): \Illuminate\Support\MessageBag
    {
        if ($errors instanceof \Illuminate\Support\ViewErrorBag) {
            $errors = $errors->getBag('default');
        }

        $filtered = new \Illuminate\Support\MessageBag();
        $fields = self::stepFieldMap()[$step] ?? [];

        foreach ($errors->messages() as $key => $messages) {
            $matches = false;
            foreach ($fields as $field) {
                if (self::errorMatchesStepField((string) $key, $field)) {
                    $matches = true;
                    break;
                }
            }
            if ($matches) {
                foreach ($messages as $message) {
                    $filtered->add($key, $message);
                }
            }
        }

        return $filtered;
    }

    public static function resumeStepFromErrors(\Illuminate\Support\MessageBag|\Illuminate\Support\ViewErrorBag $errors): int
    {
        if ($errors instanceof \Illuminate\Support\ViewErrorBag) {
            $errors = $errors->getBag('default');
        }

        foreach (self::stepFieldMap() as $step => $fields) {
            foreach ($fields as $field) {
                if ($errors->has($field) || $errors->has($field.'.*')) {
                    return $step;
                }
            }
            foreach ($errors->keys() as $key) {
                foreach ($fields as $field) {
                    if (self::errorMatchesStepField((string) $key, $field)) {
                        return $step;
                    }
                }
            }
        }

        return 2;
    }
}
