<?php

namespace App\Providers;

use App\Services\AdminPanelBranding;
use App\Services\PublicFooterSettings;
use App\Support\CloudStorage;
use App\Support\ErrorPageContext;
use App\Support\PlatformBranding;
use App\Support\PublicContactInfo;
use App\Support\PublicCourseCatalog;
use App\Support\PublicInstructorCatalog;
use App\Support\PublicStorageLink;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** مسار صورة خلفية صفحات تسجيل الدخول/إنشاء الحساب في التخزين (نفس أسلوب مسارات التعلم) */
    public const AUTH_BACKGROUND_STORAGE_PATH = 'auth-pages/brainstorm-meeting.jpg';

    /** مسار لوجو المنصة في التخزين (يُعرض من /storage/ مثل الكورسات والصور) */
    public const SITE_LOGO_STORAGE_PATH = 'site/logo.png';

    /** صورة الهيرو للصفحة الرئيسية — تُعرض عبر /storage/ (تعمل بدون symlink) */
    public const HOME_HERO_STORAGE_PATH = 'site/hero-intro.png';

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
         | مهم: وسيط throttle الافتراضي (مثل throttle:90,1) يستخدم نفس مفتاح العداد لكل المسارات
         | للمستخدم المسجّل (معرّف المستخدم فقط). طلبات poll الإشعارات كل 5 ثوانٍ تملأ ذلك العداد
         | فتُرفض مسارات أخرى ذات حد أقل (مثل throttle:10,1) وتظهر 429 بلا سبب واضح.
         | نفصل poll الشريط عن باقي الحدود بمحددات مسمّاة.
         */
        RateLimiter::for('admin-nav-poll', function (Request $request) {
            $id = $request->user()?->getAuthIdentifier() ?? $request->ip();

            return Limit::perMinute(120)->by('admin-nav-poll:'.$id);
        });

        RateLimiter::for('employee-nav-poll', function (Request $request) {
            $id = $request->user()?->getAuthIdentifier() ?? $request->ip();

            return Limit::perMinute(120)->by('employee-nav-poll:'.$id);
        });

        RateLimiter::for('admin-employee-notification-store', function (Request $request) {
            $id = $request->user()?->getAuthIdentifier() ?? $request->ip();

            return Limit::perMinute(30)->by('admin-employee-notification-store:'.$id);
        });

        // تسجيل الطلاب: حدود منفصلة — التحقق الفوري vs إرسال النموذج
        RateLimiter::for('register-validate', function (Request $request) {
            return Limit::perMinute(120)->by('register-validate:'.$request->ip());
        });

        RateLimiter::for('register-submit', function (Request $request) {
            return [
                Limit::perMinute(15)->by('register-submit-min:'.$request->ip()),
                Limit::perHour(40)->by('register-submit-hour:'.$request->ip()),
            ];
        });

        // نسيت كلمة المرور: حد منفصل عن باقي الـ throttle حتى لا يظهر 429 بسرعة
        RateLimiter::for('password-email', function (Request $request) {
            $email = strtolower(trim((string) $request->input('email', '')));

            return [
                Limit::perMinutes(15, 8)->by('password-email-ip:'.$request->ip()),
                Limit::perMinutes(15, 5)->by('password-email-addr:'.($email !== '' ? $email : $request->ip())),
            ];
        });

        RateLimiter::for('password-update', function (Request $request) {
            return Limit::perMinutes(15, 10)->by('password-update:'.$request->ip());
        });

        /*
         | دخول الحصص العام (/classroom/join/{code}/...) بدون تسجيل دخول.
         | الحد بالـ IP + كود الغرفة عشان فصل كامل ورا نفس الراوتر (مدرسة/سنتر) يقدر يدخل،
         | لكن محدش يقدر يغرق الغرفة بمشاركين وهميين ويقفلها على الطلاب.
         | النبضة والمغادرة بالـ token بتاع المشارك (النبضة كل 15–30 ثانية).
         */
        RateLimiter::for('classroom-join-enter', function (Request $request) {
            $code = strtoupper((string) $request->route('code'));

            return [
                Limit::perMinute(40)->by('classroom-enter:'.$request->ip().'|'.$code),
                Limit::perHour(300)->by('classroom-enter-hour:'.$request->ip()),
            ];
        });

        RateLimiter::for('classroom-join-presence', function (Request $request) {
            $code = strtoupper((string) $request->route('code'));
            $token = (string) $request->input('token', '');
            $key = $token !== '' ? substr(hash('sha256', $token), 0, 32) : $request->ip();

            // 40/د: نبضات visibility + online + interval ممكن تتكدس بعد رجوع التبويب
            return Limit::perMinute(40)->by('classroom-presence:'.$code.'|'.$key);
        });

        // تحميل دوال المساعدة (تُحمّل من هنا لضمان توفرها حتى قبل composer dump-autoload)
        $filesystemHelper = app_path('Helpers/FilesystemHelper.php');
        if (file_exists($filesystemHelper)) {
            require_once $filesystemHelper;
        }

        // ضمان وجود صورة الخلفية في التخزين (نفس مسار صور المسارات) لتعمل على السيرفر عبر /storage/
        $authStoragePath = self::AUTH_BACKGROUND_STORAGE_PATH;
        $disk = Storage::disk('public');
        if (! $disk->exists($authStoragePath)) {
            $sources = ['images/brainstorm-meeting.jpg', 'images/brainstorm-meeting.png'];
            foreach ($sources as $source) {
                $publicPath = public_path($source);
                if (File::isFile($publicPath)) {
                    $dir = dirname($authStoragePath);
                    if (! $disk->exists($dir)) {
                        $disk->makeDirectory($dir);
                    }
                    $disk->put($authStoragePath, File::get($publicPath));
                    break;
                }
            }
        }

        // صورة خلفية صفحات تسجيل الدخول وإنشاء الحساب: دائماً من التخزين (نفس عرض صور المسارات)
        View::composer(['auth.login', 'auth.register', 'auth.forgot-password', 'auth.staff-login', 'auth.register-complete'], function ($view) {
            $path = self::AUTH_BACKGROUND_STORAGE_PATH;
            if (Storage::disk('public')->exists($path)) {
                $view->with('authBackgroundUrl', CloudStorage::localPublicStorageUrl($path));
            } else {
                $view->with('authBackgroundUrl', public_static_url('images/brainstorm-meeting.jpg'));
            }
            $view->with('adminPanelLogoUrl', AdminPanelBranding::logoPublicUrl());
        });

        $heroStoragePath = self::HOME_HERO_STORAGE_PATH;
        if (! $disk->exists($heroStoragePath)) {
            $heroSource = public_path('images/hero-intro.png');
            if (File::isFile($heroSource)) {
                $dir = dirname($heroStoragePath);
                if (! $disk->exists($dir)) {
                    $disk->makeDirectory($dir);
                }
                $disk->put($heroStoragePath, File::get($heroSource));
            }
        }

        // لوجو المنصة: نسخ إلى التخزين إن لم يكن موجوداً (نفس أسلوب صورة تسجيل الدخول)
        $logoPath = self::SITE_LOGO_STORAGE_PATH;
        if (! $disk->exists($logoPath)) {
            $logoSource = public_path('logo-removebg-preview.png');
            if (File::isFile($logoSource)) {
                $dir = dirname($logoPath);
                if (! $disk->exists($dir)) {
                    $disk->makeDirectory($dir);
                }
                $disk->put($logoPath, File::get($logoSource));
            }
        }
        // رابط الشعار: أولاً من إعدادات النظام (admin_panel_logo)، ثم النسخة الافتراضية القديمة
        View::composer(['layouts.instructor-sidebar', 'layouts.student-sidebar', 'layouts.app', 'layouts.admin'], function ($view) use ($disk, $logoPath) {
            $url = AdminPanelBranding::logoPublicUrl();
            if (! $url && $disk->exists($logoPath)) {
                $url = CloudStorage::localPublicStorageUrl($logoPath);
            }
            if (! $url && File::isFile(public_path('logo-removebg-preview.png'))) {
                $url = public_static_url('logo-removebg-preview.png');
            }
            $view->with('platformLogoUrl', $url);
        });

        // نسخ الصور الثابتة وربط storage عند كل تشغيل (مرة كل 5 دقائق)
        try {
            Cache::remember('m2g:public_static_sync', 300, static function (): bool {
                PublicStorageLink::establish(true);
                PublicStorageLink::publishBundledStaticImages();
                AdminPanelBranding::publishWebLogo();

                return true;
            });
        } catch (\Throwable) {
        }

        // إجبار روابط الموقع على HTTPS في الإنتاج (حل مشكلة عدم ظهور الصور عند Mixed Content)
        if ($this->app->environment('production') && config('app.url')) {
            URL::forceScheme('https');
            $publicUrl = config('filesystems.disks.public.url');
            if ($publicUrl && str_starts_with($publicUrl, 'http://')) {
                config(['filesystems.disks.public.url' => 'https://'.substr($publicUrl, 7)]);
            }
        }

        /*
         | مهم (محلي/تطوير): إذا كان APP_URL يختلف عن Host الحقيقي في المتصفح (مثلاً localhost مقابل 127.0.0.1)
         | فقد لا يُعاد إرسال كوكي الجلسة بشكل صحيح في بعض الحالات ويظهر 419 عند إرسال النماذج.
         | نُجبر Laravel على استخدام نفس أصل الطلب الحالي في بيئة التطوير فقط.
         */
        $this->app->booted(function (): void {
            if ($this->app->runningInConsole()) {
                return;
            }

            if (! $this->app->environment(['local', 'development', 'staging'])) {
                return;
            }

            try {
                $request = request();
                if (! $request) {
                    return;
                }

                $configured = rtrim((string) config('app.url'), '/');
                $configuredHost = $configured !== '' ? (string) parse_url($configured, PHP_URL_HOST) : '';
                $currentHost = (string) $request->getHost();

                if ($configuredHost !== '' && $currentHost !== '' && strcasecmp($configuredHost, $currentHost) !== 0) {
                    $scheme = $request->getScheme();
                    $port = $request->getPort();
                    $isDefaultPort = ($scheme === 'https' && (int) $port === 443)
                        || ($scheme === 'http' && (int) $port === 80);
                    $root = $scheme.'://'.$currentHost.($isDefaultPort ? '' : ':'.$port);

                    URL::forceRootUrl($root);
                }
            } catch (\Throwable $e) {
                // لا نكسر التشغيل بسبب محاولة ضبط الأصل
            }
        });

        // Observers للنماذج - مع تحسينات الأداء
        \App\Models\User::observe(\App\Observers\UserObserver::class);
        \App\Models\StudentCourseEnrollment::observe(\App\Observers\EnrollmentObserver::class);
        \App\Models\Exam::observe(\App\Observers\ExamObserver::class);
        \App\Models\AdvancedCourse::observe(\App\Observers\AdvancedCourseObserver::class);
        \App\Models\ExamAttempt::observe(\App\Observers\ExamAttemptObserver::class);

        // Observers للتقويم والإشعارات
        \App\Models\Lecture::observe(\App\Observers\LectureObserver::class);
        \App\Models\Assignment::observe(\App\Observers\AssignmentObserver::class);
        \App\Models\LectureAssignment::observe(\App\Observers\LectureAssignmentObserver::class);

        // تفعيل Event Listeners لتسجيل النشاطات
        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Login::class,
            \App\Listeners\LogLoginActivity::class
        );

        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Logout::class,
            \App\Listeners\LogLogoutActivity::class
        );

        // Security Event Listeners
        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Failed::class,
            [\App\Listeners\SecurityEventListener::class, 'handleFailedLogin']
        );

        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Login::class,
            [\App\Listeners\SecurityEventListener::class, 'handleSuccessfulLogin']
        );

        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Logout::class,
            [\App\Listeners\SecurityEventListener::class, 'handleLogout']
        );

        Gate::before(function ($user, $ability) {
            if (method_exists($user, 'hasPermission')) {
                return $user->hasPermission($ability) ? true : null;
            }
        });

        View::composer(
            [
                'welcome',
                'public.services.index',
                'public.services.show',
                'public.pricing',
            ],
            function ($view) {
                $view->with('publicFooter', PublicFooterSettings::payload());
            }
        );

        View::composer('layouts.admin', function ($view) {
            $view->with('adminPanelLogoUrl', AdminPanelBranding::logoPublicUrl());
            $view->with('platformName', PlatformBranding::displayName());
            $view->with('platformInitial', PlatformBranding::displayInitial());

            if (Auth::check()) {
                $userId = (int) Auth::id();
                $view->with('adminNavBellConfig', \Illuminate\Support\Facades\Cache::remember(
                    'admin_nav_bell:v2:'.$userId,
                    now()->addSeconds(30),
                    function () use ($userId) {
                        $notifications = \App\Models\Notification::query()
                            ->where('user_id', $userId)
                            ->unread()
                            ->valid()
                            ->orderByDesc('created_at')
                            ->limit(5)
                            ->get();

                        return [
                            'unread' => (int) \App\Models\Notification::query()
                                ->where('user_id', $userId)
                                ->unread()
                                ->valid()
                                ->count(),
                            'items' => $notifications->map(fn ($n) => [
                                'id' => $n->id,
                                'title' => $n->title,
                                'message' => $n->message,
                                'priority' => $n->priority,
                                'href' => route('admin.notifications.show', $n),
                                'time' => $n->created_at->diffForHumans(),
                                'icon' => $n->type_icon,
                            ])->values()->all(),
                            'pollUrl' => route('admin.api.nav-notifications'),
                        ];
                    }
                ));
            }
        });

        // تحميل أدوار الموظف وصلاحياتها مرة واحدة لعرض السايدبار (موظف + أدمن) بشكل موثوق بعد تعديل الدور
        View::composer(['layouts.admin', 'layouts.employee', 'layouts.admin-sidebar'], function () {
            if (Auth::check()) {
                $user = Auth::user();
                $user->loadMissing(['roles.permissions', 'directPermissions']);
                $user->resolvedPermissionNames();
            }
        });

        View::composer('layouts.admin-sidebar', function ($view) {
            if (Auth::check()) {
                $view->with('adminSidebarMetrics', \App\Support\AdminSidebarMetrics::cached((int) Auth::id()));
            }
        });

        View::composer('components.unified-navbar', function ($view) {
            $view->with([
                'navbarLogoUrl' => AdminPanelBranding::logoPublicUrl(),
                'navbarBrandTagline' => PublicFooterSettings::payload()['brand_tagline'],
            ]);
        });

        View::composer([
            'landing.m2g.navbar',
            'landing.m2g.footer',
            'welcome',
            'courses',
            'course-show',
            'instructors.index',
            'instructors.show',
            'public.contact',
            'public.about',
            'public.help',
            'public.how-it-works',
            'public.pricing',
            'public.faq',
        ], function ($view) {
            try {
                $view->with('hasPublishedCourses', PublicCourseCatalog::hasPublicCourses());
            } catch (\Throwable $e) {
                $view->with('hasPublishedCourses', false);
            }
            try {
                $view->with('hasPublicInstructors', PublicInstructorCatalog::hasPublicInstructors());
            } catch (\Throwable $e) {
                $view->with('hasPublicInstructors', false);
            }
            $view->with('publicFooter', PublicFooterSettings::payload());
            $view->with('publicContact', PublicContactInfo::payload());
        });

        View::composer('errors.*', function ($view) {
            $view->with([
                'errorHomeUrl' => ErrorPageContext::homeUrl(),
                'errorHomeLabel' => ErrorPageContext::homeLabel(),
            ]);
        });

        // اتجاه الواجهة يُحدَّث في SetLocale حسب لغة الجلسة (لا نفرض RTL هنا)
    }
}
