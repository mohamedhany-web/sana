<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdvancedCourse;
use App\Models\InstructorProfile;
use App\Models\LessonBooking;
use App\Models\TutorGroupOffer;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CatalogHubController extends Controller
{
    public function recorded(): View
    {
        $courseCount = Schema::hasTable('advanced_courses')
            ? AdvancedCourse::query()->count()
            : 0;
        $publishedCount = Schema::hasTable('advanced_courses')
            ? AdvancedCourse::query()->where('is_active', true)->count()
            : 0;

        $cards = $this->filterCards([
            [
                'title' => 'قائمة الكورسات المسجّلة',
                'desc' => 'إنشاء ونشر وتمييز الكورسات التي تظهر في /courses',
                'icon' => 'fa-graduation-cap',
                'color' => 'from-sky-500 to-cyan-600',
                'route' => 'admin.advanced-courses.index',
                'permission' => 'manage.courses',
                'meta' => number_format($publishedCount).' منشور / '.number_format($courseCount).' إجمالي',
                'cta' => 'إدارة الكورسات',
            ],
            [
                'title' => 'إضافة كورس مسجّل',
                'desc' => 'إدخال بيانات كورس جديد (عنوان، سعر، تصنيف، محتوى)',
                'icon' => 'fa-plus',
                'color' => 'from-emerald-500 to-teal-600',
                'route' => 'admin.advanced-courses.create',
                'permission' => 'manage.courses',
                'meta' => 'إدخال جديد',
                'cta' => 'إنشاء كورس',
            ],
            [
                'title' => 'تصنيفات الكورسات',
                'desc' => 'فلاتر صفحة الكاتالوج (التصنيف الظاهر للزائر)',
                'icon' => 'fa-tags',
                'color' => 'from-violet-500 to-indigo-600',
                'route' => 'admin.course-categories.index',
                'permission' => 'manage.courses',
                'meta' => 'فلترة',
                'cta' => 'إدارة التصنيفات',
            ],
            [
                'title' => 'المواد الدراسية',
                'desc' => 'ربط الكورسات بالمادة (رياضيات، علوم…)',
                'icon' => 'fa-book',
                'color' => 'from-amber-500 to-orange-600',
                'route' => 'admin.academic-subjects.index',
                'permission' => 'manage.courses',
                'meta' => 'تصنيف أكاديمي',
                'cta' => 'إدارة المواد',
            ],
            [
                'title' => 'السنوات / الصفوف',
                'desc' => 'المراحل الدراسية الظاهرة في فلترة الكاتالوج',
                'icon' => 'fa-layer-group',
                'color' => 'from-rose-500 to-pink-600',
                'route' => 'admin.academic-years.index',
                'permission' => 'manage.courses',
                'meta' => 'مراحل',
                'cta' => 'إدارة السنوات',
            ],
            [
                'title' => 'باقات وأسعار الكورسات',
                'desc' => 'باقات مجمّعة وأسعار الكورسات الفردية المسجّلة',
                'icon' => 'fa-box',
                'color' => 'from-blue-500 to-indigo-600',
                'route' => 'admin.packages.index',
                'permission' => 'manage.packages',
                'meta' => 'تسعير المسجّل',
                'cta' => 'فتح الأسعار',
            ],
        ]);

        return view('admin.catalog.recorded', [
            'cards' => $cards,
            'stats' => [
                'total' => $courseCount,
                'published' => $publishedCount,
            ],
        ]);
    }

    public function live(): View
    {
        $profilesCount = Schema::hasTable('instructor_profiles')
            ? InstructorProfile::query()->count()
            : 0;
        $bookableCount = Schema::hasTable('instructor_profiles')
            ? InstructorProfile::query()
                ->where('offers_tutor_booking', true)
                ->whereNotNull('tutor_activated_at')
                ->count()
            : 0;
        $groupOffersCount = Schema::hasTable('tutor_group_offers')
            ? TutorGroupOffer::query()->count()
            : 0;
        $bookingsCount = Schema::hasTable('lesson_bookings')
            ? LessonBooking::query()->count()
            : 0;

        $cards = $this->filterCards([
            [
                'title' => 'ملفات المعلّمين (العامة)',
                'desc' => 'البيانات الظاهرة في /instructors — صورة، نبذة، مواد، فيديو',
                'icon' => 'fa-user-tie',
                'color' => 'from-pink-500 to-rose-600',
                'route' => 'admin.personal-branding.index',
                'permission' => 'manage.personal-branding',
                'meta' => number_format($profilesCount).' ملف',
                'cta' => 'إدارة الملفات',
            ],
            [
                'title' => 'تفعيل الحجز (١:١)',
                'desc' => 'تفعيل المعلّمين القابلين للحجز الخاص مباشرة',
                'icon' => 'fa-calendar-check',
                'color' => 'from-sky-500 to-blue-600',
                'route' => 'admin.tutor-lessons.instructors',
                'permission' => 'manage.tutor-lessons',
                'meta' => number_format($bookableCount).' قابل للحجز',
                'cta' => 'تفعيل المعلّمين',
            ],
            [
                'title' => 'عروض المجموعات',
                'desc' => 'إدخال وإدارة حصص اللايف الجماعية (small group)',
                'icon' => 'fa-users',
                'color' => 'from-fuchsia-500 to-purple-600',
                'route' => 'admin.tutor-lessons.group-offers.index',
                'permission' => 'manage.tutor-lessons',
                'meta' => number_format($groupOffersCount).' عرض',
                'cta' => 'إدارة المجموعات',
            ],
            [
                'title' => 'تسكين / حجز لايف',
                'desc' => 'إنشاء حجز ١:١ أو مجموعة لطالب من لوحة الأدمن',
                'icon' => 'fa-user-check',
                'color' => 'from-emerald-500 to-teal-600',
                'route' => 'admin.tutor-lessons.book.create',
                'permission' => 'manage.tutor-lessons',
                'meta' => 'إدخال حجز',
                'cta' => 'بدء التسكين',
            ],
            [
                'title' => 'كل الحجوزات',
                'desc' => 'متابعة حجوزات اللايف (١:١ والمجموعة) وحالاتها',
                'icon' => 'fa-list',
                'color' => 'from-amber-500 to-orange-600',
                'route' => 'admin.tutor-lessons.bookings',
                'permission' => 'manage.tutor-lessons',
                'meta' => number_format($bookingsCount).' حجز',
                'cta' => 'عرض الحجوزات',
            ],
            [
                'title' => 'لوحة رقابة الحصص',
                'desc' => 'ملخص تشغيلي للحصص والطلبات والمعلّمين',
                'icon' => 'fa-chart-line',
                'color' => 'from-violet-500 to-indigo-600',
                'route' => 'admin.tutor-lessons.index',
                'permission' => 'manage.tutor-lessons',
                'meta' => 'تشغيل',
                'cta' => 'فتح اللوحة',
            ],
            [
                'title' => 'قوالب أسعار الحصص',
                'desc' => 'باقات الساعات وأسعار ١:١ الظاهرة للطالب',
                'icon' => 'fa-tags',
                'color' => 'from-cyan-500 to-sky-600',
                'route' => 'admin.tutor-lessons.settings',
                'permission' => 'manage.tutor-lessons',
                'meta' => 'تسعير اللايف',
                'cta' => 'تعديل القوالب',
            ],
            [
                'title' => 'طلبات المساعدة',
                'desc' => 'طلبات الحجز بمساعدة الأدمن من الواجهة العامة',
                'icon' => 'fa-hands-helping',
                'color' => 'from-slate-500 to-slate-700',
                'route' => 'admin.tutor-lessons.assisted.index',
                'permission' => 'manage.tutor-lessons',
                'meta' => 'متابعة',
                'cta' => 'فتح الطلبات',
            ],
        ]);

        return view('admin.catalog.live', [
            'cards' => $cards,
            'stats' => [
                'profiles' => $profilesCount,
                'bookable' => $bookableCount,
                'group_offers' => $groupOffersCount,
                'bookings' => $bookingsCount,
            ],
        ]);
    }

    /**
     * @param  list<array<string, mixed>>  $cards
     * @return list<array<string, mixed>>
     */
    private function filterCards(array $cards): array
    {
        $user = auth()->user();
        $isFull = $user && method_exists($user, 'isAdmin') && $user->isAdmin();

        return collect($cards)
            ->filter(function (array $card) use ($user, $isFull) {
                if (! Route::has($card['route'])) {
                    return false;
                }
                $permission = $card['permission'] ?? null;
                if ($permission === null || $isFull) {
                    return true;
                }

                return $user && method_exists($user, 'hasPermission') && $user->hasPermission($permission);
            })
            ->values()
            ->all();
    }
}
