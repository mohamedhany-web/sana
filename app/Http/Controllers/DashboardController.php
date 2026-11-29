<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\Course;
use App\Models\User;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\Order;
use App\Models\AdvancedCourse;
use App\Models\ContactMessage;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Certificate;
use App\Models\LectureVideoQuestionAnswer;
use App\Models\LessonBooking;
use App\Models\TutorWorkLog;
use App\Services\StudentDashboardService;
use App\Services\TutorWorkLogService;
use App\Support\InstructorPortalAccess;

class DashboardController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect('/login')->with('error', __('يجب تسجيل الدخول أولاً'));
        }
        
        // التحقق من أن المستخدم نشط
        if (!$user->is_active) {
            Auth::logout();
            return redirect('/login')->with('error', __('حسابك غير نشط. يرجى التواصل مع الإدارة.'));
        }
        
        // التحقق من كون المستخدم موظف
        if ($user->isEmployee()) {
            // الموظف ذو دور RBAC مخصص → لوحة تحكم الأدمن بصلاحيات محدودة
            if ($user->roles()->exists()) {
                return redirect()->route('admin.dashboard');
            }
            // الموظف العادي → لوحة الموظفين
            return redirect()->route('employee.dashboard');
        }
        
        // التحقق من وجود دور للمستخدم
        if (!$user->role) {
            Auth::logout();
            return redirect('/login')->with('error', __('دور المستخدم غير محدد. يرجى التواصل مع الإدارة.'));
        }
        
        // دعم الأدوار القديمة والجديدة للتوافق
        $role = strtolower(trim($user->role));
        
        switch ($role) {
            case 'super_admin':
            case 'admin': // للتوافق مع الأدوار القديمة
                // توجيه المديرين إلى لوحة التحكم الأساسية
                return redirect()->route('admin.dashboard');
            case 'instructor':
            case 'teacher': // للتوافق مع الأدوار القديمة
                return $this->instructorDashboard();
            case 'student':
                return $this->studentDashboard();
            case 'parent':
                return redirect()->route('parent.dashboard');
            default:
                // إذا كان الدور غير معروف، نعيد إلى الصفحة الرئيسية مع رسالة خطأ
                Auth::logout();
                return redirect('/login')->with('error', 'دور المستخدم غير صالح: ' . $role . '. يرجى التواصل مع الإدارة.');
        }
    }


    private function instructorDashboard()
    {
        $user = Auth::user();

        // معلمون الحصص فقط: لوحة التحكم = نظرة عامة تشغيلية (ليست صفحة hub)
        if (! InstructorPortalAccess::hasCoursesPortal($user)) {
            return $this->instructorTutorDashboard($user);
        }

        try {
            // معرفات الكورسات التي يدرّسها المدرب: مباشرة (instructor_id) + المعينة له في المسارات (assigned_courses)
            $directCourseIds = \App\Models\AdvancedCourse::where('instructor_id', $user->id)->pluck('id');
            $assignedFromPaths = $user->teachingLearningPaths()->get()->flatMap(function ($ay) {
                $ids = json_decode($ay->pivot->assigned_courses ?? '[]', true);
                return is_array($ids) ? $ids : [];
            });
            $teachingCourseIds = $directCourseIds->merge($assignedFromPaths)->unique()->filter()->values();

            // عدد الكورسات التي يدرّسها
            $myCoursesCount = $teachingCourseIds->count();

            // الكورسات (آخر 5 للعرض)
            $my_courses = $myCoursesCount > 0
                ? \App\Models\AdvancedCourse::whereIn('id', $teachingCourseIds)
                    ->with(['academicSubject', 'academicYear'])
                    ->withCount(['enrollments as active_students_count' => function ($q) {
                        $q->where('status', 'active');
                    }])
                    ->latest()
                    ->take(5)
                    ->get()
                : collect();

            // إحصائيات حقيقية (مبنية على كورسات التدريس فقط)
            $stats = [
                'my_courses' => $myCoursesCount,
                'total_students' => $teachingCourseIds->isEmpty()
                    ? 0
                    : \App\Models\StudentCourseEnrollment::whereIn('advanced_course_id', $teachingCourseIds)
                        ->where('status', 'active')
                        ->distinct('user_id')
                        ->count('user_id'),
                'my_classrooms' => Classroom::where('teacher_id', $user->id)->count(),
                'total_lectures' => $teachingCourseIds->isEmpty()
                    ? 0
                    : \App\Models\Lecture::whereIn('course_id', $teachingCourseIds)->count(),
                'upcoming_lectures' => $teachingCourseIds->isEmpty()
                    ? 0
                    : \App\Models\Lecture::whereIn('course_id', $teachingCourseIds)
                        ->where('status', 'scheduled')
                        ->where('scheduled_at', '>=', now())
                        ->count(),
                'total_assignments' => \App\Models\Assignment::where('teacher_id', $user->id)->count(),
                'pending_submissions' => \App\Models\AssignmentSubmission::whereHas('assignment', function ($q) use ($user) {
                    $q->where('teacher_id', $user->id);
                })->whereNull('graded_at')->count(),
                'total_exams' => \App\Models\Exam::where('created_by', $user->id)->count(),
            ];

            // المحاضرات القادمة (للكورسات التي يدرّسها فقط)
            $upcoming_lectures = $teachingCourseIds->isEmpty()
                ? collect()
                : \App\Models\Lecture::whereIn('course_id', $teachingCourseIds)
                ->where('status', 'scheduled')
                ->where('scheduled_at', '>=', now())
                ->with(['course', 'lesson'])
                ->orderBy('scheduled_at', 'asc')
                ->take(5)
                ->get();

            // الواجبات المعلقة (تسليمات تحتاج تقييم)
            $pending_assignments = \App\Models\AssignmentSubmission::whereHas('assignment', function($q) use ($user) {
                    $q->where('teacher_id', $user->id);
                })
                ->whereNull('graded_at')
                ->with(['assignment', 'student'])
                ->latest()
                ->take(5)
                ->get();

            $my_classrooms = Classroom::where('teacher_id', $user->id)
                ->with('students')
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.instructor', compact(
                'stats', 
                'my_courses', 
                'my_classrooms',
                'upcoming_lectures',
                'pending_assignments'
            ));
        } catch (\Exception $e) {
            // في حالة وجود خطأ، نعيد لوحة تحكم بسيطة
            \Log::error('Instructor Dashboard Error: ' . $e->getMessage());
            $stats = [
                'my_courses' => 0,
                'total_students' => 0,
                'my_classrooms' => 0,
                'total_lectures' => 0,
                'upcoming_lectures' => 0,
                'total_assignments' => 0,
                'pending_submissions' => 0,
                'total_exams' => 0,
            ];
            $my_courses = collect();
            $my_classrooms = collect();
            $upcoming_lectures = collect();
            $pending_assignments = collect();
            
            return view('dashboard.instructor', compact(
                'stats', 
                'my_courses', 
                'my_classrooms',
                'upcoming_lectures',
                'pending_assignments'
            ));
        }
    }

    /**
     * لوحة تحكم المعلم (وضع الحصص الخاصة فقط).
     * المحتوى التشغيلي الكامل لصفحة الحصص يبقى تحت route الـ hub.
     */
    private function instructorTutorDashboard(User $user)
    {
        $profile = $user->instructorProfile;

        $upcoming = LessonBooking::query()
            ->where('instructor_id', $user->id)
            ->whereIn('status', [LessonBooking::STATUS_PENDING, LessonBooking::STATUS_CONFIRMED])
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->limit(8)
            ->with(['student', 'subject'])
            ->get();

        $pendingCount = LessonBooking::where('instructor_id', $user->id)
            ->where('status', LessonBooking::STATUS_PENDING)
            ->count();

        $todayMinutes = TutorWorkLogService::minutesToday($user->id);
        $weekMinutes = (int) TutorWorkLog::where('instructor_id', $user->id)
            ->where('work_date', '>=', now()->subDays(7))
            ->sum('minutes');

        $availabilities = $user->tutorAvailabilities()->where('is_active', true)->orderBy('day_of_week')->get();
        $pageMode = 'dashboard';

        return view('instructor.tutor-lessons.hub', compact(
            'profile',
            'upcoming',
            'pendingCount',
            'todayMinutes',
            'weekMinutes',
            'availabilities',
            'pageMode'
        ));
    }

    private function studentDashboard()
    {
        $user = Auth::user();
        $coursesEnabled = (bool) config('student.courses_enabled');

        // ساعات الباقة (الحصص المباشرة ١:١ والمجموعات)
        $profile = \App\Services\TutorLessonQuotaService::syncProfileForUser($user);

        $upcomingBookings = LessonBooking::query()
            ->where('student_id', $user->id)
            ->where(function ($q) {
                $q->where(function ($upcoming) {
                    $upcoming->whereIn('status', [
                        LessonBooking::STATUS_PENDING,
                        LessonBooking::STATUS_CONFIRMED,
                    ])->where('scheduled_at', '>=', now());
                })->orWhere('status', LessonBooking::STATUS_IN_PROGRESS);
            })
            ->orderBy('scheduled_at')
            ->with(['instructor', 'classroomMeeting'])
            ->limit(4)
            ->get();

        $completedBookingsCount = LessonBooking::query()
            ->where('student_id', $user->id)
            ->where('status', LessonBooking::STATUS_COMPLETED)
            ->count();

        $activeSubscription = $user->activeSubscription();

        // الكورسات المسجّلة (تظهر حسب إعداد STUDENT_COURSES_ENABLED)
        $activeCourses = collect();
        if ($coursesEnabled) {
            $activeCourses = $user->activeCourses()
                ->with(['academicSubject', 'teacher'])
                ->withCount('lessons')
                ->take(3)
                ->get()
                ->each(function ($course) use ($user) {
                    $enrollment = $user->courseEnrollments()
                        ->where('advanced_course_id', $course->id)
                        ->first();
                    $course->dashboard_progress = (int) round((float) ($enrollment?->progress ?? 0));
                });
        }

        // دفعات يدوية قيد المراجعة (إيصالات بانتظار موافقة الإدارة)
        $pendingPaymentsCount = Order::query()
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $routeOr = static function (array $names, string $fallback = '#'): string {
            foreach ($names as $name) {
                if (Route::has($name)) {
                    return route($name);
                }
            }

            return $fallback;
        };

        $links = [
            'book_one_to_one' => \App\Support\Math2goBrand::liveInstructorsUrl('one_to_one'),
            'book_group' => \App\Support\Math2goBrand::liveInstructorsUrl('small_group'),
            'buy_hours' => $routeOr(['student.tutor-lessons.hours'], route('public.pricing')),
            'bookings' => $routeOr(['student.tutor-lessons.bookings.index'], route('public.pricing')),
            'subscription' => $routeOr(['student.my-subscription'], route('public.pricing')),
            'orders' => $routeOr(['student.orders.index', 'orders.index'], route('public.pricing')),
            'courses' => $coursesEnabled ? $routeOr(['my-courses.index'], route('public.courses')) : null,
            'certificates' => $routeOr(['student.certificates.index'], '#'),
        ];

        return view('dashboard.student', compact(
            'profile',
            'upcomingBookings',
            'completedBookingsCount',
            'activeSubscription',
            'activeCourses',
            'coursesEnabled',
            'pendingPaymentsCount',
            'links'
        ));
    }

    private function calculateOverallProgress($user)
    {
        $enrollments = $user->courseEnrollments()
            ->whereIn('status', ['active', 'completed'])
            ->get();
        if ($enrollments->isEmpty()) return 0;
        
        $totalProgress = $enrollments->reduce(function ($carry, $enrollment) {
            return $carry + (float) ($enrollment->progress ?? 0);
        }, 0);

        return round($totalProgress / $enrollments->count(), 1);
    }

}
