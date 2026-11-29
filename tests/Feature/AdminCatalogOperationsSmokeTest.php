<?php

namespace Tests\Feature;

use App\Models\AdvancedCourse;
use App\Models\CourseCategory;
use App\Models\CourseLesson;
use App\Models\InstructorProfile;
use App\Models\LessonBooking;
use App\Models\Package;
use App\Models\StudentCourseEnrollment;
use App\Models\TutorGroupOffer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Smoke على قاعدة sqlite الحقيقية للمشروع (database/database.sqlite)
 * يغطي: hubs، كورس مسجّل، درس، باقة، تسجيل طالب، مجموعة، حجز ١:١ وجدولة.
 */
class AdminCatalogOperationsSmokeTest extends TestCase
{
    private string $tag;

    private User $admin;

    private User $instructor;

    private User $student;

    private InstructorProfile $profile;

    protected function setUp(): void
    {
        parent::setUp();

        $dbPath = database_path('database.sqlite');
        if (! is_file($dbPath)) {
            $this->markTestSkipped('database/database.sqlite missing');
        }

        config([
            'app.key' => config('app.key') ?: ('base64:'.base64_encode(random_bytes(32))),
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => $dbPath,
            'session.driver' => 'array',
            'cache.default' => 'array',
            'queue.default' => 'sync',
            'mail.default' => 'array',
        ]);

        DB::purge('sqlite');
        DB::reconnect('sqlite');
        DB::setDefaultConnection('sqlite');

        foreach ([
            'users', 'advanced_courses', 'course_lessons', 'packages',
            'tutor_group_offers', 'lesson_bookings', 'instructor_profiles',
            'student_course_enrollments',
        ] as $table) {
            if (! Schema::hasTable($table)) {
                $this->markTestSkipped("table {$table} missing — run migrations");
            }
        }

        $this->withoutMiddleware([
            \App\Http\Middleware\PreventConcurrentSessions::class,
            \App\Http\Middleware\SecurityHeadersMiddleware::class,
            \App\Http\Middleware\LogActivityMiddleware::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
        ]);

        $this->tag = 'SMOKE_'.Str::lower(Str::random(8));
        $this->seedActors();
    }

    protected function tearDown(): void
    {
        try {
            if (isset($this->tag)) {
                LessonBooking::query()
                    ->where('student_notes', 'like', $this->tag.'%')
                    ->orWhere('instructor_notes', 'like', $this->tag.'%')
                    ->delete();
                TutorGroupOffer::query()->where('title', 'like', $this->tag.'%')->delete();
                if (Schema::hasTable('package_course')) {
                    $pkgIds = Package::query()->where('name', 'like', $this->tag.'%')->pluck('id');
                    if ($pkgIds->isNotEmpty()) {
                        DB::table('package_course')->whereIn('package_id', $pkgIds)->delete();
                    }
                }
                Package::query()->where('name', 'like', $this->tag.'%')->delete();
                CourseLesson::query()->where('title', 'like', $this->tag.'%')->delete();
                $courseIds = AdvancedCourse::query()->where('title', 'like', $this->tag.'%')->pluck('id');
                if ($courseIds->isNotEmpty()) {
                    StudentCourseEnrollment::query()->whereIn('advanced_course_id', $courseIds)->delete();
                    AdvancedCourse::query()->whereIn('id', $courseIds)->delete();
                }
                CourseCategory::query()->where('name', 'like', $this->tag.'%')->delete();
                foreach ([$this->admin ?? null, $this->instructor ?? null, $this->student ?? null] as $u) {
                    if ($u) {
                        InstructorProfile::query()->where('user_id', $u->id)->delete();
                        $u->delete();
                    }
                }
            }
        } catch (\Throwable) {
            // cleanup best-effort
        }

        parent::tearDown();
    }

    public function test_recorded_and_live_catalog_ops_end_to_end(): void
    {
        $this->actingAs($this->admin);

        // 1) Hubs
        $this->get(route('admin.catalog.recorded'))->assertOk();
        $this->get(route('admin.catalog.live'))->assertOk();

        // 2) Category
        $this->post(route('admin.course-categories.store'), [
            'name' => $this->tag.' cat',
        ])->assertRedirect();
        $category = CourseCategory::query()->where('name', $this->tag.' cat')->first();
        $this->assertNotNull($category);

        // 3) Recorded course
        $this->post(route('admin.advanced-courses.store'), [
            'title' => $this->tag.' course',
            'pricing_mode' => 'price',
            'price' => 199,
            'is_active' => 1,
            'course_category_id' => $category->id,
            'description' => 'smoke recorded course',
        ])->assertRedirect();

        $course = AdvancedCourse::query()->where('title', $this->tag.' course')->first();
        $this->assertNotNull($course);
        $this->assertTrue((bool) $course->is_active);

        $this->get(route('admin.advanced-courses.show', $course))->assertOk();
        $this->get(route('admin.advanced-courses.students', $course))->assertOk();

        // 4) Lesson
        $this->post(route('admin.courses.lessons.store', $course), [
            'title' => $this->tag.' lesson',
            'type' => 'video',
            'is_active' => 1,
            'duration_minutes' => 15,
        ])->assertRedirect();
        $this->assertTrue(
            CourseLesson::query()->where('advanced_course_id', $course->id)->where('title', $this->tag.' lesson')->exists()
        );

        // 5) Package
        $this->post(route('admin.packages.store'), [
            'name' => $this->tag.' package',
            'price' => 499,
            'is_active' => 1,
            'courses' => [$course->id],
        ])->assertRedirect();
        $package = Package::query()->where('name', $this->tag.' package')->first();
        $this->assertNotNull($package);

        // 6) Enroll student via course activate
        $this->post(route('admin.advanced-courses.activate-student', $course), [
            'user_id' => $this->student->id,
        ])->assertRedirect();

        $enrollment = StudentCourseEnrollment::query()
            ->where('advanced_course_id', $course->id)
            ->where('user_id', $this->student->id)
            ->first();
        $this->assertNotNull($enrollment);
        $this->assertSame('active', $enrollment->status);

        // 7) Activate instructor for live
        $this->post(route('admin.tutor-lessons.instructors.activate', $this->profile))
            ->assertRedirect();
        $this->profile->refresh();
        $this->assertNotNull($this->profile->tutor_activated_at);
        $this->assertTrue((bool) $this->profile->offers_tutor_booking);

        // 8) Group offer
        $groupResponse = $this->post(route('admin.tutor-lessons.group-offers.store'), [
            'instructor_id' => $this->instructor->id,
            'title' => $this->tag.' group',
            'max_group_size' => 6,
            'min_group_size' => 2,
            'duration_minutes' => 60,
            'display_price' => 150,
            'is_active' => 1,
            'package_id' => $package->id,
        ]);
        if ($groupResponse->status() >= 400) {
            $this->fail('group-offer store failed: '.$groupResponse->status().' '.$groupResponse->exception?->getMessage());
        }
        $groupResponse->assertRedirect();

        $offer = TutorGroupOffer::query()->where('title', $this->tag.' group')->first();
        $this->assertNotNull($offer);

        // 9) 1:1 booking with schedule (bypass availability + quota for smoke)
        $scheduled = now()->addDay()->setTime(17, 0)->format('Y-m-d H:i:s');
        $bookResponse = $this->post(route('admin.tutor-lessons.book.store'), [
            'session_type' => 'one_to_one',
            'instructor_id' => $this->instructor->id,
            'student_ids' => [$this->student->id],
            'scheduled_at' => $scheduled,
            'duration_minutes' => 60,
            'confirmation_mode' => 'confirm_now',
            'enforce_quota' => 0,
            'ignore_availability_window' => 1,
            'student_notes' => $this->tag.' notes',
        ]);
        $bookResponse->assertRedirect();

        $booking = LessonBooking::query()
            ->where('student_id', $this->student->id)
            ->where('instructor_id', $this->instructor->id)
            ->where('student_notes', 'like', $this->tag.'%')
            ->latest('id')
            ->first();
        $this->assertNotNull($booking, '1:1 booking was not created');
        $this->assertNotNull($booking->scheduled_at);

        // 10) Group booking via offer
        $groupScheduled = now()->addDays(2)->setTime(18, 0)->format('Y-m-d H:i:s');
        $this->post(route('admin.tutor-lessons.book.store'), [
            'session_type' => 'small_group',
            'instructor_id' => $this->instructor->id,
            'student_ids' => [$this->student->id],
            'tutor_group_offer_id' => $offer->id,
            'scheduled_at' => $groupScheduled,
            'duration_minutes' => 60,
            'max_group_size' => 6,
            'confirmation_mode' => 'await_instructor',
            'enforce_quota' => 0,
            'ignore_availability_window' => 1,
            'student_notes' => $this->tag.' group-book',
        ])->assertRedirect();

        $groupBooking = LessonBooking::query()
            ->where('student_notes', $this->tag.' group-book')
            ->first();
        $this->assertNotNull($groupBooking);
        $this->assertSame('small_group', $groupBooking->session_type);

        // 11) List pages
        $this->get(route('admin.tutor-lessons.bookings'))->assertOk();
        $this->get(route('admin.online-enrollments.index'))->assertOk();
        $this->get(route('admin.packages.index'))->assertOk();
        $this->get(route('admin.tutor-lessons.group-offers.index'))->assertOk();
        $this->get(route('admin.tutor-lessons.settings'))->assertOk();
    }

    private function seedActors(): void
    {
        $suffix = Str::lower(Str::random(5));

        $this->admin = User::query()->create([
            'name' => $this->tag.' Admin',
            'email' => "smoke.admin.{$suffix}@test.local",
            'phone' => '0599'.random_int(100000, 999999),
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->instructor = User::query()->create([
            'name' => $this->tag.' Instructor',
            'email' => "smoke.inst.{$suffix}@test.local",
            'phone' => '0598'.random_int(100000, 999999),
            'password' => Hash::make('password'),
            'role' => 'instructor',
            'is_active' => true,
        ]);

        $this->student = User::query()->create([
            'name' => $this->tag.' Student',
            'email' => "smoke.stu.{$suffix}@test.local",
            'phone' => '0597'.random_int(100000, 999999),
            'password' => Hash::make('password'),
            'role' => 'student',
            'is_active' => true,
        ]);

        $profileData = [
            'user_id' => $this->instructor->id,
            'headline' => $this->tag.' tutor',
            'bio' => 'smoke',
            'status' => InstructorProfile::STATUS_APPROVED,
            'offers_tutor_booking' => false,
            'show_on_homepage' => false,
            'instructor_portal_mode' => InstructorProfile::PORTAL_TUTOR_LESSONS,
        ];
        if (Schema::hasColumn('instructor_profiles', 'tutor_session_types')) {
            $profileData['tutor_session_types'] = ['one_to_one', 'small_group'];
        }
        if (Schema::hasColumn('instructor_profiles', 'tutor_matching_modes')) {
            $profileData['tutor_matching_modes'] = ['direct'];
        }

        $this->profile = InstructorProfile::query()->create($profileData);
    }
}
