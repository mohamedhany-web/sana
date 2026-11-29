<?php

namespace Database\Seeders;

use App\Models\AcademicSubject;
use App\Models\AcademicYear;
use App\Models\InstructorProfile;
use App\Models\StudentLearningProfile;
use App\Models\TutorAvailability;
use App\Models\TutorGroupOffer;
use App\Models\User;
use App\Services\PublicFooterSettings;
use App\Services\StudentSubscriptionPlansService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * بيانات عامة لمسار اللايف: معلّمو ١:١، مجموعات صغيرة، جداول حجز، وباقات ساعات.
 */
class LiveTutoringPublicSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasTable('instructor_profiles')) {
            $this->command?->warn('جداول المعلّمين غير موجودة — تخطّي LiveTutoringPublicSeeder.');

            return;
        }

        [$yearIds, $mathSubjectIds] = $this->ensureStudentMathCatalog();
        $this->seedPricedPlans();
        $tutors = $this->seedLiveTutors($yearIds, $mathSubjectIds);
        $this->seedAvailabilities($tutors);
        $this->seedGroupOffers($tutors['group'], $mathSubjectIds[0] ?? null);

        PublicFooterSettings::forgetCache();

        $this->command?->info('✓ معلّمو اللايف (١:١ + مجموعات) + جداول الحجز + الباقات جاهزة.');
        $this->command?->info('  دخول تجريبي للمعلّمين: Math2Go@2026');
    }

    /**
     * @return array{0: list<int>, 1: list<int>}
     */
    private function ensureStudentMathCatalog(): array
    {
        $yearsSpec = [
            [
                'code' => 'M2G-ELEM',
                'name' => 'المرحلة الابتدائية',
                'description' => 'صفوف ابتدائية — تأسيس رياضيات',
                'icon' => 'fa-child',
                'color' => '#3EC4FF',
                'order' => 10,
            ],
            [
                'code' => 'M2G-MID',
                'name' => 'المرحلة المتوسطة',
                'description' => 'صفوف متوسطة — جبر وهندسة أساسية',
                'icon' => 'fa-user-graduate',
                'color' => '#2A1050',
                'order' => 11,
            ],
            [
                'code' => 'M2G-SEC',
                'name' => 'المرحلة الثانوية',
                'description' => 'ثانوي — جبر متقدم وتفاضل',
                'icon' => 'fa-graduation-cap',
                'color' => '#EF5DA8',
                'order' => 12,
            ],
        ];

        $yearIds = [];
        foreach ($yearsSpec as $spec) {
            $year = AcademicYear::firstOrCreate(
                ['code' => $spec['code']],
                array_merge($spec, ['is_active' => true])
            );
            $year->fill([
                'name' => $spec['name'],
                'description' => $spec['description'],
                'icon' => $spec['icon'],
                'color' => $spec['color'],
                'order' => $spec['order'],
                'is_active' => true,
            ])->save();
            $yearIds[] = (int) $year->id;
        }

        $subjectsSpec = [
            ['code' => 'M2G-MATH', 'name' => 'الرياضيات', 'icon' => 'fa-calculator', 'color' => '#3B82F6', 'order' => 1, 'year' => 0],
            ['code' => 'M2G-ALG', 'name' => 'الجبر', 'icon' => 'fa-square-root-alt', 'color' => '#10B981', 'order' => 2, 'year' => 1],
            ['code' => 'M2G-GEOM', 'name' => 'الهندسة', 'icon' => 'fa-draw-polygon', 'color' => '#F59E0B', 'order' => 3, 'year' => 1],
            ['code' => 'M2G-CALC', 'name' => 'التفاضل والتكامل', 'icon' => 'fa-infinity', 'color' => '#EF4444', 'order' => 4, 'year' => 2],
        ];

        $mathSubjectIds = [];
        foreach ($subjectsSpec as $spec) {
            $yearId = $yearIds[$spec['year']] ?? $yearIds[0];
            $subject = AcademicSubject::firstOrCreate(
                ['code' => $spec['code'], 'academic_year_id' => $yearId],
                [
                    'name' => $spec['name'],
                    'description' => $spec['name'].' — مسار حصص لايف math2go',
                    'icon' => $spec['icon'],
                    'color' => $spec['color'],
                    'order' => $spec['order'],
                    'is_active' => true,
                    'academic_year_id' => $yearId,
                ]
            );
            $subject->fill([
                'name' => $spec['name'],
                'icon' => $spec['icon'],
                'color' => $spec['color'],
                'order' => $spec['order'],
                'is_active' => true,
            ])->save();
            $mathSubjectIds[] = (int) $subject->id;
        }

        return [$yearIds, $mathSubjectIds];
    }

    private function seedPricedPlans(): void
    {
        $plans = StudentSubscriptionPlansService::defaultPlans();
        $plans['student_basic']['price'] = 299;
        $plans['student_basic']['contact_for_pricing'] = false;
        $plans['student_basic']['card_price_hint'] = '٢٩٩ ر.س شهرياً · 8 ساعات ١:١';
        $plans['student_basic']['card_subtitle'] = 'حصص فردية ١:١ — ابدأ بتقييم ثم احجز من جدول المعلّم';

        $plans['student_standard']['price'] = 549;
        $plans['student_standard']['contact_for_pricing'] = false;
        $plans['student_standard']['card_price_hint'] = '٥٤٩ ر.س شهرياً · 16 ساعة + مجموعات';
        $plans['student_standard']['card_subtitle'] = '١:١ ومجموعات صغيرة — متابعة أسبوعية';
        $plans['student_standard']['limits']['tutor_group_enabled'] = true;
        $plans['student_standard']['limits']['tutor_group_max_size'] = 4;

        $plans['student_premium']['price'] = 899;
        $plans['student_premium']['contact_for_pricing'] = false;
        $plans['student_premium']['card_price_hint'] = '٨٩٩ ر.س شهرياً · 32 ساعة مرنة';
        $plans['student_premium']['card_subtitle'] = 'مكثّف — أولوية حجز ١:١ ومجموعات أكبر';
        $plans['student_premium']['limits']['tutor_group_enabled'] = true;
        $plans['student_premium']['limits']['tutor_group_max_size'] = 6;

        StudentSubscriptionPlansService::savePlans($plans);
    }

    /**
     * @param  list<int>  $yearIds
     * @param  list<int>  $mathSubjectIds
     * @return array{one_a: User, one_b: User, group: User}
     */
    private function seedLiveTutors(array $yearIds, array $mathSubjectIds): array
    {
        $password = Hash::make('Math2Go@2026');
        $defs = [
            'one_a' => [
                'email' => 'live1to1@math2goedu.com',
                'name' => 'أ. سارة العتيبي',
                'phone' => '0501111001',
                'headline' => 'معلّمة رياضيات ١:١ — تأسيس وتقوية',
                'bio' => 'حصص فردية مركّزة على نقاط الضعف، خطة أسبوعية واضحة، ومتابعة لولي الأمر بعد كل حصة.',
                'session_types' => [StudentLearningProfile::SESSION_ONE_TO_ONE],
                'years' => 7,
                'subjects' => array_slice($mathSubjectIds, 0, 2),
                'years_ids' => array_slice($yearIds, 0, 2),
            ],
            'one_b' => [
                'email' => 'live1to1b@math2goedu.com',
                'name' => 'أ. خالد الشمري',
                'phone' => '0501111002',
                'headline' => 'معلّم رياضيات ثانوي — جبر وتفاضل ١:١',
                'bio' => 'تحضير للاختبارات وشرح خطوة بخطوة في الجبر والتفاضل، مع تمارين مخصّصة لكل طالب.',
                'session_types' => [StudentLearningProfile::SESSION_ONE_TO_ONE],
                'years' => 9,
                'subjects' => array_slice($mathSubjectIds, 1, 3) ?: $mathSubjectIds,
                'years_ids' => array_slice($yearIds, 1, 2) ?: $yearIds,
            ],
            'group' => [
                'email' => 'livegroup@math2goedu.com',
                'name' => 'أ. نورة المنصوري',
                'phone' => '0501111003',
                'headline' => 'رياضيات لايف — مجموعات صغيرة و١:١',
                'bio' => 'مجموعات من 3–4 طلاب بأسعار أوضح، مع خيار حصة فردية عند الحاجة. تفاعل مباشر ومتابعة جماعية.',
                'session_types' => [
                    StudentLearningProfile::SESSION_ONE_TO_ONE,
                    StudentLearningProfile::SESSION_SMALL_GROUP,
                ],
                'years' => 6,
                'subjects' => $mathSubjectIds,
                'years_ids' => $yearIds,
            ],
        ];

        $out = [];
        foreach ($defs as $key => $def) {
            $user = User::firstOrNew(['email' => $def['email']]);
            $user->fill([
                'name' => $def['name'],
                'phone' => $def['phone'],
                'password' => $user->exists ? $user->password : $password,
                'role' => 'instructor',
                'is_active' => true,
            ]);
            if (! $user->exists) {
                $user->password = $password;
            }
            $user->save();

            $profile = InstructorProfile::firstOrNew(['user_id' => $user->id]);
            $profile->fill([
                'headline' => $def['headline'],
                'bio' => $def['bio'],
                'status' => InstructorProfile::STATUS_APPROVED,
                'show_on_homepage' => true,
                'instructor_portal_mode' => InstructorProfile::PORTAL_TUTOR_LESSONS,
                'offers_tutor_booking' => true,
                'tutor_activated_at' => $profile->tutor_activated_at ?? now(),
                'tutor_onboarding_completed_at' => $profile->tutor_onboarding_completed_at ?? now(),
                'tutor_matching_modes' => [
                    StudentLearningProfile::MODE_PICK_TEACHER,
                    StudentLearningProfile::MODE_ASSISTED,
                ],
                'tutor_session_types' => $def['session_types'],
                'tutor_subject_ids' => $def['subjects'],
                'tutor_academic_year_ids' => $def['years_ids'],
                'tutor_years_experience' => $def['years'],
                'tutor_default_duration_minutes' => 60,
                'submitted_at' => $profile->submitted_at ?? now(),
                'reviewed_at' => $profile->reviewed_at ?? now(),
            ]);
            $profile->save();

            $out[$key] = $user;
        }

        return $out;
    }

    /**
     * @param  array{one_a: User, one_b: User, group: User}  $tutors
     */
    private function seedAvailabilities(array $tutors): void
    {
        if (! Schema::hasTable('tutor_availabilities')) {
            return;
        }

        foreach ($tutors as $user) {
            TutorAvailability::query()->where('instructor_id', $user->id)->delete();
            // أحد–خميس: صباح ومساء؛ جمعة–سبت: مساء فقط
            foreach ([0, 1, 2, 3, 4] as $day) {
                TutorAvailability::create([
                    'instructor_id' => $user->id,
                    'day_of_week' => $day,
                    'start_time' => '16:00:00',
                    'end_time' => '21:00:00',
                    'is_active' => true,
                ]);
            }
            foreach ([5, 6] as $day) {
                TutorAvailability::create([
                    'instructor_id' => $user->id,
                    'day_of_week' => $day,
                    'start_time' => '10:00:00',
                    'end_time' => '14:00:00',
                    'is_active' => true,
                ]);
            }
        }
    }

    private function seedGroupOffers(User $groupTutor, ?int $mathSubjectId): void
    {
        if (! Schema::hasTable('tutor_group_offers')) {
            return;
        }

        $offers = [
            [
                'title' => 'مجموعة تأسيس رياضيات — ٤ طلاب',
                'description' => 'حصة أسبوعية جماعية للتأسيس، تمارين مشتركة ومتابعة تقدم كل طالب.',
                'max_group_size' => 4,
                'min_group_size' => 2,
                'duration_minutes' => 60,
                'display_price' => 149,
                'subscription_plan_keys' => ['student_standard', 'student_premium'],
                'sort_order' => 1,
            ],
            [
                'title' => 'مجموعة مراجعة اختبارات — ٣ طلاب',
                'description' => 'مراجعة مركّزة قبل الاختبارات في مجموعة صغيرة مع حل نماذج.',
                'max_group_size' => 3,
                'min_group_size' => 2,
                'duration_minutes' => 75,
                'display_price' => 179,
                'subscription_plan_keys' => ['student_standard', 'student_premium'],
                'sort_order' => 2,
            ],
        ];

        foreach ($offers as $offer) {
            TutorGroupOffer::updateOrCreate(
                [
                    'instructor_id' => $groupTutor->id,
                    'title' => $offer['title'],
                ],
                array_merge($offer, [
                    'academic_subject_id' => $mathSubjectId,
                    'is_active' => true,
                ])
            );
        }
    }
}
