<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StorageFileController;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Storage files (صور وملفات) - يجب أن يكون أول Route
| /storage و /media — يعمل مع public_html على Hostinger ومع R2
|--------------------------------------------------------------------------
*/
$serveStorageFile = [StorageFileController::class, 'show'];
Route::get('/storage/{path}', $serveStorageFile)->where('path', '.*')->name('storage.file')->middleware('web');
Route::get('/media/{path}', $serveStorageFile)->where('path', '.*')->name('media.file')->middleware('web');
Route::get('/avatars/{user}', [\App\Http\Controllers\UserAvatarController::class, 'show'])
    ->whereNumber('user')
    ->name('user.avatar')
    ->middleware('web');

/*
|--------------------------------------------------------------------------
| Whiteboard (أصول اللوحة) — تمرير عبر Laravel
| يعمل عندما لا يُخدم public/vendor مباشرة (جذر الموقع ليس public أو قواعد .htaccess)
|--------------------------------------------------------------------------
*/
Route::get('/mx-vendor/excalidraw/{path}', function (string $path) {
    $path = rawurldecode($path);
    $path = str_replace('..', '', $path);
    $path = ltrim(str_replace('\\', '/', $path), '/');

    $basePath = public_path('vendor/excalidraw');
    $filePath = $basePath.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $path);
    $filePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $filePath);

    if (! @file_exists($filePath) || ! @is_file($filePath)) {
        abort(404, 'Whiteboard asset not found');
    }

    $realPath = @realpath($filePath) ?: $filePath;
    $allowedPath = @realpath($basePath) ?: $basePath;
    $normalizedRealPath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $realPath);
    $normalizedAllowedPath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $allowedPath);

    if ($allowedPath === '' || strpos($normalizedRealPath, $normalizedAllowedPath) !== 0) {
        abort(404, 'Access denied');
    }

    if (! @is_readable($realPath)) {
        abort(403, 'File not readable');
    }

    $extension = strtolower(pathinfo($realPath, PATHINFO_EXTENSION));
    // أولوية للامتداد: على Windows/بعض الاستضافات يعيد mime_content_type لـ .js قيمة text/plain
    // ومع X-Content-Type-Options: nosniff لا يُنفَّذ السكربت ويبقى مكتبة اللوحة غير معرّفة.
    $mimeType = match ($extension) {
        'js', 'mjs' => 'application/javascript; charset=utf-8',
        'css' => 'text/css; charset=utf-8',
        'json' => 'application/json; charset=utf-8',
        'map' => 'application/json; charset=utf-8',
        'txt' => 'text/plain; charset=utf-8',
        'woff2' => 'font/woff2',
        'woff' => 'font/woff',
        default => null,
    };
    if ($mimeType === null) {
        $mimeType = @mime_content_type($realPath) ?: 'application/octet-stream';
    }

    return response()->file($realPath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('path', '.*')->name('mx.vendor.excalidraw')->middleware('web');

// Sitemap Route
Route::get('/sitemap.xml', function () {
    $xmlEscape = static fn (?string $value): string => htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $urls = [];

    // الصفحة الرئيسية
    $urls[] = ['loc' => url('/'), 'lastmod' => now()->toDateString(), 'changefreq' => 'daily', 'priority' => '1.0'];

    // الصفحات العامة الثابتة
    $staticPages = [
        ['url' => '/courses',      'priority' => '0.9', 'changefreq' => 'daily'],
        ['url' => '/instructors',  'priority' => '0.8', 'changefreq' => 'weekly'],
        ['url' => '/pricing',      'priority' => '0.8', 'changefreq' => 'weekly'],
        ['url' => '/about',        'priority' => '0.8', 'changefreq' => 'monthly'],
        ['url' => '/contact',      'priority' => '0.7', 'changefreq' => 'monthly'],
        ['url' => '/services',     'priority' => '0.75', 'changefreq' => 'weekly'],
        ['url' => '/how-it-works', 'priority' => '0.75', 'changefreq' => 'monthly'],
        ['url' => '/tutor/policy', 'priority' => '0.5', 'changefreq' => 'yearly'],
        ['url' => '/team',         'priority' => '0.6', 'changefreq' => 'monthly'],
        ['url' => '/events',       'priority' => '0.6', 'changefreq' => 'weekly'],
        ['url' => '/testimonials', 'priority' => '0.6', 'changefreq' => 'monthly'],
        ['url' => '/partners',     'priority' => '0.6', 'changefreq' => 'monthly'],
        ['url' => '/gallery',      'priority' => '0.6', 'changefreq' => 'weekly'],
        ['url' => '/help',         'priority' => '0.6', 'changefreq' => 'monthly'],
        ['url' => '/certificates', 'priority' => '0.5', 'changefreq' => 'weekly'],
        ['url' => '/terms',        'priority' => '0.4', 'changefreq' => 'yearly'],
        ['url' => '/privacy',      'priority' => '0.4', 'changefreq' => 'yearly'],
        ['url' => '/refund',       'priority' => '0.4', 'changefreq' => 'yearly'],
    ];

    foreach ($staticPages as $page) {
        $urls[] = [
            'loc' => url($page['url']),
            'lastmod' => now()->toDateString(),
            'changefreq' => $page['changefreq'],
            'priority' => $page['priority'],
        ];
    }

    // الكورسات الجاهزة للعرض العام فقط (بدون تجريبي/مسودات)
    try {
        $courses = \App\Support\PublicCourseCatalog::publiclyListableQuery()
            ->select('id', 'title', 'thumbnail', 'description', 'updated_at')
            ->orderByDesc('updated_at')
            ->get();

        foreach ($courses as $course) {
            $entry = [
                'loc' => url('/course/'.$course->id),
                'lastmod' => optional($course->updated_at)->format('Y-m-d') ?: now()->toDateString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
            if ($course->thumbnail) {
                $entry['image_loc'] = public_storage_url(str_replace('\\', '/', $course->thumbnail));
                $entry['image_title'] = $course->title ?? '';
                $entry['image_caption'] = \Illuminate\Support\Str::limit(strip_tags($course->description ?? ''), 100);
            }
            $urls[] = $entry;
        }
    } catch (\Throwable $e) {
    }

    // المعلّمون الظاهرون للجمهور فقط
    try {
        $profiles = \App\Support\PublicInstructorCatalog::publiclyListableQuery()
            ->with('user')
            ->get()
            ->filter(fn (\App\Models\InstructorProfile $profile) => \App\Support\PublicInstructorCatalog::hasMinimumPublicProfile($profile));

        foreach ($profiles as $profile) {
            $instructor = $profile->user;
            if (! $instructor) {
                continue;
            }
            $urls[] = [
                'loc' => route('public.instructors.show', $instructor),
                'lastmod' => optional($instructor->updated_at)->format('Y-m-d') ?: now()->toDateString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }
    } catch (\Throwable $e) {
    }

    // مقالات Media المنشورة
    try {
        $mediaItems = \App\Models\MediaGallery::query()
            ->where('is_active', true)
            ->select('id', 'updated_at')
            ->orderByDesc('updated_at')
            ->limit(500)
            ->get();

        foreach ($mediaItems as $item) {
            $urls[] = [
                'loc' => route('public.media.show', $item),
                'lastmod' => optional($item->updated_at)->format('Y-m-d') ?: now()->toDateString(),
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ];
        }
    } catch (\Throwable $e) {
    }

    // صفحات الخدمات النشطة
    try {
        $siteServices = \App\Models\SiteService::where('is_active', true)
            ->select('slug', 'updated_at')
            ->orderBy('sort_order')
            ->get();
        foreach ($siteServices as $svc) {
            $urls[] = [
                'loc' => route('public.services.show', $svc->slug),
                'lastmod' => optional($svc->updated_at)->format('Y-m-d') ?: now()->toDateString(),
                'changefreq' => 'monthly',
                'priority' => '0.65',
            ];
        }
    } catch (\Throwable $e) {
    }

    // بناء XML مع دعم Image Sitemap
    $sitemap = '<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL;
    $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"'.PHP_EOL;
    $sitemap .= '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'.PHP_EOL;

    foreach ($urls as $entry) {
        $sitemap .= '  <url>'.PHP_EOL;
        $sitemap .= '    <loc>'.$xmlEscape($entry['loc']).'</loc>'.PHP_EOL;
        $sitemap .= '    <lastmod>'.$xmlEscape($entry['lastmod']).'</lastmod>'.PHP_EOL;
        $sitemap .= '    <changefreq>'.$xmlEscape($entry['changefreq']).'</changefreq>'.PHP_EOL;
        $sitemap .= '    <priority>'.$xmlEscape($entry['priority']).'</priority>'.PHP_EOL;
        if (! empty($entry['image_loc'])) {
            $sitemap .= '    <image:image>'.PHP_EOL;
            $sitemap .= '      <image:loc>'.$xmlEscape($entry['image_loc']).'</image:loc>'.PHP_EOL;
            if (! empty($entry['image_title'])) {
                $sitemap .= '      <image:title>'.$xmlEscape($entry['image_title']).'</image:title>'.PHP_EOL;
            }
            if (! empty($entry['image_caption'])) {
                $sitemap .= '      <image:caption>'.$xmlEscape($entry['image_caption']).'</image:caption>'.PHP_EOL;
            }
            $sitemap .= '    </image:image>'.PHP_EOL;
        }
        $sitemap .= '  </url>'.PHP_EOL;
    }
    $sitemap .= '</urlset>';

    return response($sitemap, 200)
        ->header('Content-Type', 'application/xml')
        ->header('Cache-Control', 'public, max-age=3600');
})->name('sitemap');

// الصفحة الرئيسية (Home) - الترجمة عبر SetLocale في مجموعة web
Route::get('/', [\App\Http\Controllers\Public\LandingController::class, 'index'])->name('home');

Route::get('/locale/{locale}', [\App\Http\Controllers\LocaleController::class, 'switch'])
    ->whereIn('locale', ['ar', 'en', 'ar_SA'])
    ->name('locale.switch');

// الصفحات العامة
Route::get('/about', [\App\Http\Controllers\Public\PageController::class, 'about'])->name('public.about');
Route::get('/how-it-works', [\App\Http\Controllers\Public\PageController::class, 'howItWorks'])->name('public.how_it_works');
Route::get('/faq', [\App\Http\Controllers\Public\PageController::class, 'faq'])->name('public.faq');
Route::get('/terms', [\App\Http\Controllers\Public\PageController::class, 'terms'])->name('public.terms');
Route::get('/privacy', [\App\Http\Controllers\Public\PageController::class, 'privacy'])->name('public.privacy');
Route::get('/tutor/policy', [\App\Http\Controllers\Public\PageController::class, 'teacherPolicy'])->name('tutor.policy');
Route::redirect('/teacher-policy', '/tutor/policy', 301)->name('public.teacher-policy');
Route::get('/pricing', [\App\Http\Controllers\Public\PageController::class, 'pricing'])->name('public.pricing');
Route::get('/pricing/checkout/{plan}', [\App\Http\Controllers\Public\SubscriptionCheckoutController::class, 'show'])->name('public.subscription.checkout')->where('plan', 'teacher_starter|teacher_pro');
Route::post('/pricing/checkout', [\App\Http\Controllers\Public\SubscriptionCheckoutController::class, 'store'])->name('public.subscription.checkout.store');
Route::get('/team', [\App\Http\Controllers\Public\PageController::class, 'team'])->name('public.team');
Route::get('/certificates', [\App\Http\Controllers\Public\PageController::class, 'certificates'])->name('public.certificates');
Route::get('/certificates/verify', [\App\Http\Controllers\Public\CertificateVerificationController::class, 'verify'])->name('public.certificates.verify');
Route::get('/certificates/verify/{code}', [\App\Http\Controllers\Public\CertificateVerificationController::class, 'verify'])->name('public.certificates.verify.code');
Route::get('/help', [\App\Http\Controllers\Public\PageController::class, 'help'])->name('public.help');
Route::get('/refund', [\App\Http\Controllers\Public\PageController::class, 'refund'])->name('public.refund');
Route::get('/testimonials', [\App\Http\Controllers\Public\PageController::class, 'testimonials'])->name('public.testimonials');
Route::get('/events', [\App\Http\Controllers\Public\PageController::class, 'events'])->name('public.events');
Route::get('/partners', [\App\Http\Controllers\Public\PageController::class, 'partners'])->name('public.partners');

// صفحة الخدمات (محتوى من لوحة الإدارة)
Route::get('/services', [\App\Http\Controllers\Public\SiteServiceController::class, 'index'])->name('public.services.index');
Route::get('/services/{siteService}', [\App\Http\Controllers\Public\SiteServiceController::class, 'show'])->name('public.services.show');

// تم إيقاف مجتمع البيانات والذكاء الاصطناعي (مسابقات، داتاسيت، مجتمع) بالكامل، لذا أزيلت جميع مساراته.

// Classroom — دخول الضيوف برابط/كود (بدون تسجيل دخول)
Route::get('/classroom/join/{code}', [\App\Http\Controllers\ClassroomJoinController::class, 'show'])->name('classroom.join')->where('code', '[A-Za-z0-9]+');
Route::post('/classroom/join/{code}/enter', [\App\Http\Controllers\ClassroomJoinController::class, 'enter'])->middleware('throttle:classroom-join-enter')->name('classroom.join.enter')->where('code', '[A-Za-z0-9]+');
Route::post('/classroom/join/{code}/heartbeat', [\App\Http\Controllers\ClassroomJoinController::class, 'heartbeat'])->middleware('throttle:classroom-join-presence')->name('classroom.join.heartbeat')->where('code', '[A-Za-z0-9]+');
Route::post('/classroom/join/{code}/leave', [\App\Http\Controllers\ClassroomJoinController::class, 'leave'])->middleware('throttle:classroom-join-presence')->name('classroom.join.leave')->where('code', '[A-Za-z0-9]+');
Route::post('/classroom/join/{code}/share-annotation', [\App\Http\Controllers\ClassroomJoinController::class, 'pushShareAnnotation'])
    ->middleware('throttle:90,1')
    ->name('classroom.join.share-annotation')
    ->where('code', '[A-Za-z0-9]+');
Route::post('/classroom/join/{code}/livekit-token', [\App\Http\Controllers\LiveKitTokenController::class, 'classroomJoin'])
    ->middleware('throttle:60,1')
    ->name('classroom.join.livekit-token')
    ->where('code', '[A-Za-z0-9]+');

Route::middleware('auth')->group(function () {
    Route::post('/livekit/classroom/{meeting}/token', [\App\Http\Controllers\LiveKitTokenController::class, 'classroomMeeting'])
        ->middleware('throttle:60,1')
        ->name('livekit.classroom.token');
    Route::post('/livekit/live-sessions/{liveSession}/token', [\App\Http\Controllers\LiveKitTokenController::class, 'liveSession'])
        ->middleware('throttle:60,1')
        ->name('livekit.live-session.token');
    Route::post('/livekit/course-sections/{section}/token', [\App\Http\Controllers\LiveKitTokenController::class, 'courseSection'])
        ->middleware('throttle:60,1')
        ->name('livekit.course-section.token');

    // تحكم المعلم (صاحب الغرفة) من السيرفر: كتم / إيقاف شاشة / إخراج / كتم الكل
    Route::post('/livekit/classroom/{meeting}/moderate', [\App\Http\Controllers\LiveKitModerationController::class, 'classroomMeeting'])
        ->middleware('throttle:120,1')
        ->name('livekit.classroom.moderate');
    Route::post('/livekit/live-sessions/{liveSession}/moderate', [\App\Http\Controllers\LiveKitModerationController::class, 'liveSession'])
        ->middleware('throttle:120,1')
        ->name('livekit.live-session.moderate');
    Route::post('/livekit/course-sections/{section}/moderate', [\App\Http\Controllers\LiveKitModerationController::class, 'courseSection'])
        ->middleware('throttle:120,1')
        ->name('livekit.course-section.moderate');
});

// التواصل
Route::get('/contact', [\App\Http\Controllers\Public\ContactController::class, 'index'])->name('public.contact');
Route::post('/contact', [\App\Http\Controllers\Public\ContactController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('public.contact.store');

// معرض الصور والفيديوهات — مسار /gallery حتى لا يتعارض مع STORAGE_PUBLIC_ROUTE_PREFIX=media (خدمة ملفات R2)
Route::get('/gallery', [\App\Http\Controllers\Public\MediaController::class, 'index'])->name('public.media.index');
Route::get('/gallery/{media}', [\App\Http\Controllers\Public\MediaController::class, 'show'])->name('public.media.show');
Route::redirect('/media', '/gallery', 301);

// حفظ الكورسات (المفضلة)
Route::middleware('auth')->group(function () {
    Route::get('/saved-courses/ids', [\App\Http\Controllers\Public\CourseFavoriteController::class, 'ids'])->name('public.saved-courses.ids');
    Route::post('/saved-courses/sync', [\App\Http\Controllers\Public\CourseFavoriteController::class, 'sync'])->name('public.saved-courses.sync');
    Route::post('/saved-courses/{course}/toggle', [\App\Http\Controllers\Public\CourseFavoriteController::class, 'toggle'])->name('public.saved-courses.toggle');
});

// صفحة الكورسات العامة
Route::get('/courses', [\App\Http\Controllers\Public\CoursesCatalogController::class, 'index'])->name('public.courses');
Route::get('/courses/saved', [\App\Http\Controllers\Public\CoursesCatalogController::class, 'saved'])->name('public.courses.saved');

// تحويل رابط /teachers القديم إلى صفحة المعلّمين
Route::redirect('/teachers', '/instructors', 301);

// صفحة المدربين (الملفات التعريفية المعتمدة)
Route::get('/instructors', [\App\Http\Controllers\Public\InstructorController::class, 'index'])->name('public.instructors.index');
Route::get('/instructors/{instructor}', [\App\Http\Controllers\Public\InstructorController::class, 'show'])->name('public.instructors.show');

// صفحة تفاصيل الكورس العامة
Route::get('/course/{id}', [\App\Http\Controllers\Public\CourseShowController::class, 'show'])
    ->whereNumber('id')
    ->name('public.course.show');

// صفحة إتمام الطلب (Checkout)
Route::get('/course/{courseId}/checkout', [\App\Http\Controllers\Public\CheckoutController::class, 'show'])
    ->middleware('auth')
    ->name('public.course.checkout');

Route::post('/course/{courseId}/checkout/complete', [\App\Http\Controllers\Public\CheckoutController::class, 'complete'])
    ->middleware('auth')
    ->name('public.course.checkout.complete');

Route::post('/course/{courseId}/checkout/quote', [\App\Http\Controllers\Public\CheckoutController::class, 'quoteCourseCheckout'])
    ->middleware('auth')
    ->name('public.course.checkout.quote');

// التوجيه لبوابة الدفع كاشير (كورس)
Route::post('/course/{courseId}/checkout/kashier', [\App\Http\Controllers\Public\CheckoutController::class, 'redirectToKashier'])
    ->middleware('auth')
    ->name('public.course.checkout.kashier');

// تسجيل مجاني للكورسات المجانية
Route::post('/course/{courseId}/enroll-free', [\App\Http\Controllers\Public\CheckoutController::class, 'enrollFree'])
    ->middleware('auth')
    ->name('public.course.enroll.free');

// المسارات التعليمية ملغاة — التوجيه إلى الدورات
Route::redirect('/learning-paths', '/courses', 301)->name('public.learning-paths.index');
Route::get('/learning-path/{slug}', function () {
    return redirect('/courses', 301);
})
    ->where('slug', '[a-z0-9-]+')
    ->name('public.learning-path.show');

// المسارات التعليمية ملغاة — توجيه كل مسارات المسارات والدفع إلى الدورات
Route::get('/learning-path/{slug}/checkout', function () {
    return redirect('/courses', 302);
})->name('public.learning-path.checkout');
Route::post('/learning-path/{slug}/checkout/complete', function () {
    return redirect('/courses', 302);
})->name('public.learning-path.checkout.complete');
Route::post('/learning-path/{slug}/checkout/kashier', function () {
    return redirect('/courses', 302);
})->name('public.learning-path.checkout.kashier');

Route::get('/checkout/kashier/callback', [\App\Http\Controllers\Public\CheckoutController::class, 'kashierCallback'])
    ->name('public.checkout.kashier.callback');

Route::post('/learning-path/{slug}/enroll-free', function () {
    return redirect('/courses', 302);
})->name('public.learning-path.enroll.free');
Route::post('/learning-path/{slug}/enroll', function () {
    return redirect('/courses', 302);
})->name('public.learning-path.enroll');

// صفحة تفاصيل الباقة (للتوافق مع الروابط القديمة)
Route::get('/package/{slug}', function ($slug) {
    $package = \App\Models\Package::where('slug', $slug)
        ->where('is_active', true)
        ->with(['courses' => function ($query) {
            $query->where('is_active', true)
                ->with(['academicSubject', 'academicYear'])
                ->withCount('lessons');
        }])
        ->firstOrFail();

    // باقات ذات صلة
    $relatedPackages = \App\Models\Package::where('is_active', true)
        ->where('id', '!=', $package->id)
        ->withCount('courses')
        ->limit(3)
        ->get();

    return view('package-show', compact('package', 'relatedPackages'));
})->name('public.package.show');

// مسارات المصادقة - محمية بحيث لا يمكن الوصول إليها إذا كان المستخدم مسجل دخول
Route::middleware(['guest', 'guest-only'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,15');
    Route::get('/staff/login', [AuthController::class, 'showStaffLogin'])->name('staff.login');
    Route::post('/staff/login', [AuthController::class, 'staffLogin'])->middleware('throttle:20,15');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    // Rate limiting للتسجيل: 5 محاولات في الدقيقة من نفس IP
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register-submit');
    Route::post('/register/validate-field', [AuthController::class, 'validateRegisterField'])
        ->middleware('throttle:register-validate')
        ->name('register.validate-field');
    Route::get('/tutor/apply', [\App\Http\Controllers\Public\TutorApplyController::class, 'show'])->name('tutor.apply');
    Route::post('/tutor/apply', [\App\Http\Controllers\Public\TutorApplyController::class, 'store'])
        ->middleware('throttle:register-submit')
        ->name('tutor.apply.store');
    // نسيت كلمة المرور: طلب رابط إعادة التعيين + صفحة تعيين كلمة مرور جديدة
    Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->middleware('throttle:password-email')->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->middleware('throttle:password-update')->name('password.update');
    // نفس جلسة «ضيف» مثل الدخول حتى لا تُفقد بيانات خطوة 2FA بعد إعادة التوجيه
    Route::get('/2fa/challenge', [\App\Http\Controllers\Auth\TwoFactorController::class, 'showChallenge'])
        ->middleware('throttle:60,1')
        ->name('two-factor.challenge');
    Route::post('/2fa/verify', [\App\Http\Controllers\Auth\TwoFactorController::class, 'verifyChallenge'])
        ->middleware('throttle:30,1')
        ->name('two-factor.verify');
});

Route::get('/tutor/apply/thanks', [\App\Http\Controllers\Public\TutorApplyController::class, 'thanks'])
    ->name('tutor.apply.thanks');

// دخول بوابة المعلمين حتى لو كانت جلسة التقديم لا تزال مفتوحة (ينهي الجلسة ثم يفتح /staff/login)
Route::get('/staff/login-entry', [AuthController::class, 'staffLoginEntry'])->name('staff.login.entry');

Route::get('/tutor/apply/complete', [\App\Http\Controllers\Public\TutorApplyController::class, 'completeForm'])
    ->name('tutor.apply.complete');

Route::middleware('auth')->group(function () {
    Route::get('/tutor/apply/policy', [\App\Http\Controllers\Public\TutorApplyController::class, 'policy'])
        ->name('tutor.apply.policy');
    Route::post('/tutor/apply/policy', [\App\Http\Controllers\Public\TutorApplyController::class, 'acceptPolicy'])
        ->name('tutor.apply.policy.accept');
    Route::post('/tutor/apply/complete', [\App\Http\Controllers\Public\TutorApplyController::class, 'completeStore'])
        ->middleware('throttle:register-submit')
        ->name('tutor.apply.complete.store');
});

// تسجيل الخروج - يجب أن يكون المستخدم مسجل دخول
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// إعداد المصادقة الثنائية (TOTP) — يظهر فمن يُشمَّل بـ requiresTwoFactor (حالياً أدمن عند تفعيل الإلزام)
Route::middleware(['auth'])->prefix('2fa')->name('two-factor.')->group(function () {
    Route::get('/setup', [\App\Http\Controllers\Auth\TwoFactorController::class, 'showSetup'])->name('setup');
    Route::post('/enable', [\App\Http\Controllers\Auth\TwoFactorController::class, 'enable'])->name('enable');
    Route::post('/disable', [\App\Http\Controllers\Auth\TwoFactorController::class, 'disable'])->name('disable');
});

// =========================
// Public Webhooks / API callbacks (no auth, no CSRF)
// =========================
// ويب هوك تسجيل جلسات البث (Jibri يرفع إلى R2 ثم يستدعي هذا الرابط مع X-Webhook-Token)
Route::post('/api/live-recordings/register', [\App\Http\Controllers\Api\LiveRecordingWebhookController::class, 'register'])
    ->name('api.live-recordings.register');
Route::post('/api/livekit/webhook', [\App\Http\Controllers\Api\LiveKitWebhookController::class, 'handle'])
    ->name('api.livekit.webhook');

// Callback من n8n لتحديث تقرير الجلسة (يتطلب X-N8N-Token)
Route::patch('/api/n8n/live-session-reports/{report}', [\App\Http\Controllers\Api\N8nLiveSessionReportController::class, 'update'])
    ->name('api.n8n.live-session-reports.update');
Route::post('/api/n8n/live-session-reports/{report}', [\App\Http\Controllers\Api\N8nLiveSessionReportController::class, 'update'])
    ->name('api.n8n.live-session-reports.update.post');

// Callback من n8n لتقرير اجتماع Classroom (يتطلب X-N8N-Token)
Route::patch('/api/n8n/classroom-meeting-reports/{report}', [\App\Http\Controllers\Api\N8nClassroomMeetingReportController::class, 'update'])
    ->name('api.n8n.classroom-meeting-reports.update');
Route::post('/api/n8n/classroom-meeting-reports/{report}', [\App\Http\Controllers\Api\N8nClassroomMeetingReportController::class, 'update'])
    ->name('api.n8n.classroom-meeting-reports.update.post');

Route::middleware(['auth'])->get('/register/complete', [AuthController::class, 'showRegisterComplete'])->name('register.complete');

// مسارات لوحة التحكم - محمية بالتأكد من تسجيل الدخول ومنع الجلسات المتزامنة
Route::middleware(['auth', 'prevent-concurrent'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // لوحة ولي الأمر
    Route::middleware(['role:parent'])->prefix('parent')->name('parent.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Parent\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/children', [\App\Http\Controllers\Parent\ChildController::class, 'index'])->name('children.index');
        Route::get('/children/{student}', [\App\Http\Controllers\Parent\ChildController::class, 'show'])->name('children.show');
        Route::get('/reports', [\App\Http\Controllers\Parent\ReportController::class, 'index'])->name('reports.index');
        Route::get('/profile', [\App\Http\Controllers\Parent\ProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [\App\Http\Controllers\Parent\ProfileController::class, 'update'])->name('profile.update');
        Route::get('/settings', [\App\Http\Controllers\Parent\SettingsController::class, 'index'])->name('settings');

        Route::prefix('tutor-lessons')->name('tutor-lessons.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Parent\TutorLessonsController::class, 'hub'])->name('hub');
            Route::get('/assisted', [\App\Http\Controllers\Parent\TutorLessonsController::class, 'assistedForm'])->name('assisted');
            Route::post('/assisted', [\App\Http\Controllers\Parent\TutorLessonsController::class, 'assistedStore'])->name('assisted.store');
            Route::get('/assisted/{assisted}', [\App\Http\Controllers\Parent\TutorLessonsController::class, 'assistedShow'])->name('assisted.show');
            Route::get('/bookings/{booking}', [\App\Http\Controllers\Parent\TutorLessonsController::class, 'bookingsShow'])->name('bookings.show');
            Route::get('/teachers/{instructor}/book', [\App\Http\Controllers\Parent\TutorLessonsController::class, 'bookForm'])->name('book');
            Route::post('/teachers/{instructor}/book', [\App\Http\Controllers\Parent\TutorLessonsController::class, 'book'])->name('book.store');
        });
    });

    // مسارات الطلاب (تصفح الكورسات داخل اللوحة — قابلة للإخفاء عبر STUDENT_COURSES_ENABLED)
    Route::middleware(['student.courses'])->group(function () {
        Route::get('/academic-years', [\App\Http\Controllers\Student\AcademicYearController::class, 'index'])->name('academic-years');
        Route::get('/academic-years/{academicYear}/subjects', [\App\Http\Controllers\Student\AcademicYearController::class, 'subjects'])->name('academic-years.subjects');
        Route::get('/subjects/{academicSubject}/courses', [\App\Http\Controllers\Student\SubjectController::class, 'courses'])->name('subjects.courses');
        Route::get('/courses/{advancedCourse}', [\App\Http\Controllers\Student\CourseController::class, 'show'])->name('courses.show');
    });

    // كورساتي المفعلة - محمية للطلاب فقط (قابلة للإخفاء عبر STUDENT_COURSES_ENABLED)
    Route::middleware(['role:student', 'student.courses'])->group(function () {
        Route::get('/my-courses', [\App\Http\Controllers\Student\MyCourseController::class, 'index'])->name('my-courses.index');
        Route::get('/my-courses/{course}', [\App\Http\Controllers\Student\MyCourseController::class, 'show'])
            ->middleware(['ownership:course,course'])
            ->name('my-courses.show');

        // المسار التعليمي ملغى — توجيه إلى لوحة التحكم
        Route::get('/student/learning-path/{slug}', function () {
            return redirect()->route('dashboard', [], 302);
        })->name('student.learning-path.show');
        Route::get('/my-courses/{course}/learn', [\App\Http\Controllers\Student\MyCourseController::class, 'learn'])
            ->middleware(['ownership:course,course'])
            ->name('my-courses.learn');
        Route::get('/my-courses/{course}/lectures/{lecture}', [\App\Http\Controllers\Student\MyCourseController::class, 'getLectureData'])
            ->middleware(['ownership:course,course'])
            ->name('my-courses.lectures.show');
        Route::get('/my-courses/{course}/lectures/{lecture}/materials/{material}/download', [\App\Http\Controllers\Student\MyCourseController::class, 'downloadLectureMaterial'])
            ->middleware(['ownership:course,course'])
            ->name('my-courses.lectures.material.download');
        Route::post('/my-courses/{course}/lectures/{lecture}/video-questions/{videoQuestion}/answer', [\App\Http\Controllers\Student\MyCourseController::class, 'submitLectureVideoQuestionAnswer'])
            ->middleware(['ownership:course,course'])
            ->name('my-courses.lectures.video-question.answer');
        Route::post('/my-courses/{course}/lectures/{lecture}/progress', [\App\Http\Controllers\Student\MyCourseController::class, 'updateLectureProgress'])
            ->middleware(['ownership:course,course'])
            ->name('my-courses.lectures.progress');
        Route::get('/my-courses/{course}/lessons/{lesson}/watch', [\App\Http\Controllers\Student\MyCourseController::class, 'watchLesson'])
            ->middleware([\App\Http\Middleware\VideoProtectionMiddleware::class, 'ownership:course,course'])
            ->name('my-courses.lesson.watch');
        Route::post('/my-courses/{course}/lessons/{lesson}/progress', [\App\Http\Controllers\Student\MyCourseController::class, 'updateLessonProgress'])
            ->middleware(['ownership:course,course'])
            ->name('my-courses.lesson.progress');

    });

    // الإحالات (طلاب فقط)
    Route::middleware(['role:student'])->group(function () {
        Route::get('/referrals', [\App\Http\Controllers\Student\ReferralController::class, 'index'])->name('referrals.index');
        Route::post('/referrals/copy-link', [\App\Http\Controllers\Student\ReferralController::class, 'copyLink'])->name('referrals.copy-link');
    });

    // API للتحقق من الكوبون
    Route::post('/api/validate-coupon', [\App\Http\Controllers\Student\CouponController::class, 'validateCoupon'])->name('api.validate-coupon');

    // API لمعلومات الفيديو
    Route::post('/api/video/info', [\App\Http\Controllers\Api\VideoInfoController::class, 'getInfo'])->name('api.video.info');

    // API للدروس - محمية بالتأكد من التسجيل
    Route::get('/api/lessons/{lesson}', function (\App\Models\CourseLesson $lesson) {
        $user = auth()->user();

        // التحقق من أن المستخدم طالب
        if (! $user->isStudent()) {
            return response()->json(['error' => 'غير مصرح'], 403);
        }

        // التحقق من أن المستخدم مسجل في الكورس
        if (! $user->isEnrolledIn($lesson->advanced_course_id)) {
            return response()->json(['error' => 'غير مصرح - غير مسجل في الكورس'], 403);
        }

        $progress = $lesson->progress()->where('user_id', $user->id)->first();

        return response()->json([
            'id' => $lesson->id,
            'title' => $lesson->title,
            'description' => $lesson->description,
            'content' => $lesson->content,
            'type' => $lesson->type,
            'video_url' => $lesson->video_url ? trim($lesson->video_url) : null,
            'duration_minutes' => $lesson->duration_minutes,
            'attachments' => $lesson->attachments ? json_decode($lesson->attachments, true) : null,
            'progress' => $progress ? [
                'is_completed' => (bool) $progress->is_completed,
                'progress_percent' => (int) ($progress->progress_percent ?? 0),
                'watch_time' => (int) ($progress->watch_time ?? 0),
            ] : null,
        ]);
    });

    // API للطلاب المسجلين في الكورس - محمية بـ role middleware
    Route::get('/api/courses/{course}/students', function ($course) {
        $instructor = auth()->user();

        // التحقق من أن المستخدم مدرب
        if (! $instructor->isInstructor()) {
            return response()->json(['error' => 'غير مصرح'], 403);
        }

        // التحقق من أن الكورس يخص المدرب
        $advancedCourse = \App\Models\AdvancedCourse::where('id', $course)
            ->where('instructor_id', $instructor->id)
            ->firstOrFail();

        // جلب الطلاب المسجلين في الكورس
        $enrollments = \App\Models\StudentCourseEnrollment::where('advanced_course_id', $course)
            ->where('status', 'active')
            ->with('user')
            ->get();

        $students = $enrollments->map(function ($enrollment) {
            $user = $enrollment->user;

            return [
                'id' => $user->id,
                'name' => $user->name ?? $user->full_name ?? ($user->first_name.' '.$user->last_name),
                'full_name' => $user->full_name ?? ($user->first_name.' '.$user->last_name),
                'first_name' => $user->first_name ?? '',
                'last_name' => $user->last_name ?? '',
                'email' => $user->email,
            ];
        });

        return response()->json([
            'students' => $students,
            'count' => $students->count(),
        ]);
    })->middleware(['auth', 'role:instructor|teacher']);

    // نظام الطلبات - محمي للطلاب فقط
    Route::middleware(['role:student'])->group(function () {
        Route::post('/courses/{advancedCourse}/order', [\App\Http\Controllers\Student\OrderController::class, 'store'])->name('courses.order');
        Route::get('/orders', [\App\Http\Controllers\Student\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [\App\Http\Controllers\Student\OrderController::class, 'show'])
            ->middleware(['ownership:order,order'])
            ->name('orders.show');
    });

    // امتحانات الطلاب - محمية للطلاب فقط
    Route::prefix('exams')->name('student.exams.')->middleware(['role:student'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Student\ExamController::class, 'index'])->name('index');
        Route::get('/{exam}', [\App\Http\Controllers\Student\ExamController::class, 'show'])->name('show');
        Route::post('/{exam}/start', [\App\Http\Controllers\Student\ExamController::class, 'start'])->name('start');
        Route::get('/{exam}/attempts/{attempt}/take', [\App\Http\Controllers\Student\ExamController::class, 'take'])
            ->middleware(\App\Http\Middleware\VideoProtectionMiddleware::class)
            ->name('take');
        Route::post('/{exam}/attempts/{attempt}/save-answer', [\App\Http\Controllers\Student\ExamController::class, 'saveAnswer'])->name('save-answer');
        Route::post('/{exam}/attempts/{attempt}/submit', [\App\Http\Controllers\Student\ExamController::class, 'submit'])->name('submit');
        Route::get('/{exam}/attempts/{attempt}/result', [\App\Http\Controllers\Student\ExamController::class, 'result'])->name('result');
        Route::post('/{exam}/attempts/{attempt}/tab-switch', [\App\Http\Controllers\Student\ExamController::class, 'logTabSwitch'])->name('tab-switch');
    });

    // صفحات الطلاب - محمية للطلاب فقط
    Route::middleware(['role:student'])->group(function () {
        Route::get('/profile', [\App\Http\Controllers\Student\ProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [\App\Http\Controllers\Student\ProfileController::class, 'update'])->name('profile.update');
        Route::get('/settings', [\App\Http\Controllers\Student\SettingsController::class, 'index'])->name('settings');
        Route::put('/settings', [\App\Http\Controllers\Student\SettingsController::class, 'update'])->name('settings.update');
        Route::get('/notifications', [\App\Http\Controllers\Student\NotificationController::class, 'index'])->name('notifications');
        Route::get('/notifications/{notification}/go', [\App\Http\Controllers\Student\NotificationController::class, 'go'])
            ->name('notifications.go');
        Route::get('/notifications/{notification}', [\App\Http\Controllers\Student\NotificationController::class, 'show'])
            ->middleware(['ownership:notification,notification'])
            ->name('notifications.show');
        Route::post('/notifications/{notification}/mark-read', [\App\Http\Controllers\Student\NotificationController::class, 'markAsRead'])
            ->middleware(['ownership:notification,notification'])
            ->name('notifications.mark-read');
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\Student\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::delete('/notifications/{notification}', [\App\Http\Controllers\Student\NotificationController::class, 'destroy'])
            ->middleware(['ownership:notification,notification'])
            ->name('notifications.destroy');
        Route::post('/notifications/cleanup', [\App\Http\Controllers\Student\NotificationController::class, 'cleanup'])->name('notifications.cleanup');
        Route::get('/api/notifications/unread-count', [\App\Http\Controllers\Student\NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
        Route::get('/api/notifications/recent', [\App\Http\Controllers\Student\NotificationController::class, 'getRecent'])->name('notifications.recent');
        Route::get('/calendar', [\App\Http\Controllers\Student\CalendarController::class, 'index'])->name('calendar');
        Route::get('/api/calendar/events', [\App\Http\Controllers\Student\CalendarController::class, 'getEvents'])->name('calendar.events');

        // صفحة اشتراكي (عرض الباقة الحالية ومدة التفاعيل والانتهاء)
        Route::get('/my-subscription', [\App\Http\Controllers\Student\MySubscriptionController::class, 'show'])->name('student.my-subscription');
        Route::middleware(['student.ai-usages'])->group(function () {
            Route::get('/ai-usages', [\App\Http\Controllers\Student\StudentAiUsageController::class, 'index'])->name('student.ai-usages.index');
            Route::post('/ai-usages/saved-games', [\App\Http\Controllers\Student\StudentAiUsageController::class, 'store'])
                ->middleware('throttle:30,1')
                ->name('student.ai-usages.saved-games.store');
            Route::delete('/ai-usages/saved-games/{game}', [\App\Http\Controllers\Student\StudentAiUsageController::class, 'destroy'])
                ->whereNumber('game')
                ->name('student.ai-usages.saved-games.destroy');
        });
        // Classroom — توجيه فقط (الإدارة في لوحة المدرب)
        Route::any('/classroom/{path?}', [\App\Http\Controllers\Student\ClassroomController::class, 'redirectAway'])
            ->where('path', '.*')
            ->name('student.classroom.redirect');

        Route::prefix('tutor-lessons')->name('student.tutor-lessons.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Student\TutorLessonsController::class, 'hub'])->name('hub');
            Route::get('/profile', [\App\Http\Controllers\Student\TutorLessonsController::class, 'profile'])->name('profile');
            Route::post('/profile', [\App\Http\Controllers\Student\TutorLessonsController::class, 'updateProfile'])->name('profile.update');
            Route::get('/schedule', [\App\Http\Controllers\Student\TutorLessonsController::class, 'schedule'])->name('schedule');
            Route::post('/schedule', [\App\Http\Controllers\Student\TutorLessonsController::class, 'scheduleBook'])->name('schedule.store');
            Route::get('/teachers', [\App\Http\Controllers\Student\TutorLessonsController::class, 'teachers'])->name('teachers');
            Route::get('/teachers/{instructor}/book', [\App\Http\Controllers\Student\TutorLessonsController::class, 'bookForm'])->name('book');
            Route::post('/teachers/{instructor}/book', [\App\Http\Controllers\Student\TutorLessonsController::class, 'book'])->name('book.store');
            Route::get('/bookings', [\App\Http\Controllers\Student\TutorLessonsController::class, 'bookingsIndex'])->name('bookings.index');
            Route::get('/bookings/{booking}', [\App\Http\Controllers\Student\TutorLessonsController::class, 'bookingsShow'])->name('bookings.show');
            Route::post('/bookings/{booking}/cancel', [\App\Http\Controllers\Student\TutorLessonsController::class, 'cancel'])->name('bookings.cancel');
            Route::get('/bookings/{booking}/rate', [\App\Http\Controllers\Student\TutorLessonsController::class, 'rateForm'])->name('bookings.rate');
            Route::post('/bookings/{booking}/rate', [\App\Http\Controllers\Student\TutorLessonsController::class, 'rate'])->name('bookings.rate.store');
            Route::get('/assisted', [\App\Http\Controllers\Student\TutorLessonsController::class, 'assistedForm'])->name('assisted');
            Route::post('/assisted', [\App\Http\Controllers\Student\TutorLessonsController::class, 'assistedStore'])->name('assisted.store');
            Route::get('/assisted/{assisted}', [\App\Http\Controllers\Student\TutorLessonsController::class, 'assistedShow'])->name('assisted.show');
            Route::get('/hours', [\App\Http\Controllers\Student\TutorHoursController::class, 'index'])->name('hours');
            Route::get('/hours/{planKey}/checkout', [\App\Http\Controllers\Student\TutorHoursController::class, 'checkout'])->name('hours.checkout');
            Route::post('/hours/{planKey}/purchase', [\App\Http\Controllers\Student\TutorHoursController::class, 'purchase'])->name('hours.purchase');
        });
    });

    // مزايا الاشتراك (دعم، مكتبة، صفحات المزايا، …) — للطالب والمدرب حسب التحقق داخل المتحكم
    Route::middleware(['role:student|instructor|teacher'])->group(function () {
        Route::get('/support', [\App\Http\Controllers\Student\SupportTicketController::class, 'index'])->name('student.support.index');
        Route::post('/support', [\App\Http\Controllers\Student\SupportTicketController::class, 'store'])->name('student.support.store');
        Route::get('/support/{ticket}', [\App\Http\Controllers\Student\SupportTicketController::class, 'show'])->name('student.support.show');
        Route::post('/support/{ticket}/reply', [\App\Http\Controllers\Student\SupportTicketController::class, 'reply'])->name('student.support.reply');
        Route::get('/features/{feature}', [\App\Http\Controllers\Student\SubscriptionFeatureController::class, 'show'])
            ->name('student.features.show')
            ->where('feature', 'ai_tools|classroom_access|support|full_ai_suite|teacher_evaluation|direct_support');
        Route::post('/features/full-ai-suite/preview', [\App\Http\Controllers\Student\SubscriptionFeatureController::class, 'previewFullAiSuite'])
            ->middleware('throttle:20,1')
            ->name('student.features.full-ai-suite.preview');
    });

    // لوحة الموظفين — عناصر القائمة تُحدَّد بصلاحيات الوظيفة (employee_jobs.permissions)
    Route::prefix('employee')->name('employee.')->middleware(['auth'])->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Employee\EmployeeController::class, 'dashboard'])->middleware('employee.can:dashboard')->name('dashboard');

        Route::get('/desk/accountant', [\App\Http\Controllers\Employee\EmployeeAccountantDeskController::class, 'index'])->middleware('employee.can:desk_accountant')->name('accountant-desk.index');
        Route::prefix('sales')->name('sales.')->middleware('employee.can:sales_desk')->group(function () {
            Route::get('/desk', [\App\Http\Controllers\Employee\EmployeeSalesWorkspaceController::class, 'desk'])->name('desk');
            Route::get('/orders', [\App\Http\Controllers\Employee\EmployeeSalesWorkspaceController::class, 'ordersIndex'])->name('orders.index');
            Route::get('/orders/{order}', [\App\Http\Controllers\Employee\EmployeeSalesWorkspaceController::class, 'orderShow'])->name('orders.show');
            Route::post('/orders/{order}/notes', [\App\Http\Controllers\Employee\EmployeeSalesWorkspaceController::class, 'storeNote'])->name('orders.notes.store');
            Route::post('/orders/{order}/claim', [\App\Http\Controllers\Employee\EmployeeSalesWorkspaceController::class, 'claim'])->name('orders.claim');

            Route::get('/leads', [\App\Http\Controllers\Employee\EmployeeSalesLeadController::class, 'index'])->name('leads.index');
            Route::get('/leads/create', [\App\Http\Controllers\Employee\EmployeeSalesLeadController::class, 'create'])->name('leads.create');
            Route::post('/leads', [\App\Http\Controllers\Employee\EmployeeSalesLeadController::class, 'store'])->name('leads.store');
            Route::get('/leads/{salesLead}', [\App\Http\Controllers\Employee\EmployeeSalesLeadController::class, 'show'])->name('leads.show');
            Route::get('/leads/{salesLead}/edit', [\App\Http\Controllers\Employee\EmployeeSalesLeadController::class, 'edit'])->name('leads.edit');
            Route::put('/leads/{salesLead}', [\App\Http\Controllers\Employee\EmployeeSalesLeadController::class, 'update'])->name('leads.update');
            Route::post('/leads/{salesLead}/assign-me', [\App\Http\Controllers\Employee\EmployeeSalesLeadController::class, 'assignToMe'])->name('leads.assign-me');
            Route::post('/leads/{salesLead}/convert', [\App\Http\Controllers\Employee\EmployeeSalesLeadController::class, 'convert'])->name('leads.convert');
            Route::post('/leads/{salesLead}/lost', [\App\Http\Controllers\Employee\EmployeeSalesLeadController::class, 'markLost'])->name('leads.lost');
        });
        Route::get('/desk/hr', [\App\Http\Controllers\Employee\EmployeeHrDeskController::class, 'index'])->middleware('employee.can:hr_desk')->name('hr-desk.index');
        Route::prefix('hr')->name('hr.')->middleware('employee.can:hr_desk')->group(function () {
            Route::get('/leaves', [\App\Http\Controllers\Employee\EmployeeHrLeaveController::class, 'index'])->name('leaves.index');
            Route::get('/leaves/{leave}', [\App\Http\Controllers\Employee\EmployeeHrLeaveController::class, 'show'])->name('leaves.show');
            Route::post('/leaves/{leave}/approve', [\App\Http\Controllers\Employee\EmployeeHrLeaveController::class, 'approve'])->name('leaves.approve');
            Route::post('/leaves/{leave}/reject', [\App\Http\Controllers\Employee\EmployeeHrLeaveController::class, 'reject'])->name('leaves.reject');
            Route::get('/employees', [\App\Http\Controllers\Employee\EmployeeHrDirectoryController::class, 'index'])->name('employees.index');
            Route::get('/employees/{employee}', [\App\Http\Controllers\Employee\EmployeeHrDirectoryController::class, 'show'])->name('employees.show');
            Route::post('/employees/{employee}/hr-events', [\App\Http\Controllers\Employee\EmployeeHrDirectoryController::class, 'storeEvent'])->name('employees.hr-events.store');

            Route::prefix('recruitment')->name('recruitment.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Employee\EmployeeHrRecruitmentController::class, 'index'])->name('index');
                Route::resource('openings', \App\Http\Controllers\Employee\EmployeeHrJobOpeningController::class);
                Route::resource('candidates', \App\Http\Controllers\Employee\EmployeeHrCandidateController::class);
                Route::get('/applications/{hr_job_application}', [\App\Http\Controllers\Employee\EmployeeHrJobApplicationController::class, 'show'])->name('applications.show');
                Route::patch('/applications/{hr_job_application}', [\App\Http\Controllers\Employee\EmployeeHrJobApplicationController::class, 'update'])->name('applications.update');
                Route::post('/applications', [\App\Http\Controllers\Employee\EmployeeHrJobApplicationController::class, 'store'])->name('applications.store');
                Route::post('/applications/{hr_job_application}/interviews', [\App\Http\Controllers\Employee\EmployeeHrInterviewController::class, 'store'])->name('applications.interviews.store');
                Route::put('/applications/{hr_job_application}/interviews/{hr_interview}', [\App\Http\Controllers\Employee\EmployeeHrInterviewController::class, 'update'])->name('applications.interviews.update');
                Route::delete('/applications/{hr_job_application}/interviews/{hr_interview}', [\App\Http\Controllers\Employee\EmployeeHrInterviewController::class, 'destroy'])->name('applications.interviews.destroy');
            });
        });
        Route::get('/desk/supervision', [\App\Http\Controllers\Employee\EmployeeSupervisionDeskController::class, 'index'])->middleware('employee.can:supervision_desk')->name('supervision-desk.index');

        Route::get('/desk/academic-supervision', [\App\Http\Controllers\Employee\AcademicSupervisionController::class, 'index'])->middleware('employee.can:academic_supervision_desk')->name('academic-supervision.index');
        Route::get('/desk/academic-supervision/students/{student}', [\App\Http\Controllers\Employee\AcademicSupervisionController::class, 'show'])->middleware('employee.can:academic_supervision_desk')->name('academic-supervision.show');
        Route::get('/desk/academic-supervision/meetings/{meeting}/observe', [\App\Http\Controllers\Employee\AcademicSupervisionController::class, 'observerRoom'])->middleware('employee.can:academic_supervision_desk')->name('academic-supervision.meeting.observe');

        Route::get('/tasks', [\App\Http\Controllers\Employee\EmployeeTaskController::class, 'index'])->middleware('employee.can:tasks')->name('tasks.index');
        Route::get('/tasks/{task}', [\App\Http\Controllers\Employee\EmployeeTaskController::class, 'show'])->middleware('employee.can:tasks')->name('tasks.show');
        Route::put('/tasks/{task}/status', [\App\Http\Controllers\Employee\EmployeeTaskController::class, 'updateStatus'])->middleware('employee.can:tasks')->name('tasks.update-status');
        Route::post('/tasks/{task}/deliverables', [\App\Http\Controllers\Employee\EmployeeTaskController::class, 'submitDeliverable'])->middleware('employee.can:tasks')->name('tasks.submit-deliverable');

        Route::resource('leaves', \App\Http\Controllers\Employee\EmployeeLeaveController::class)->only(['index', 'create', 'store', 'show', 'destroy'])->middleware('employee.can:leaves');

        Route::get('/accounting', [\App\Http\Controllers\Employee\AccountingController::class, 'index'])->middleware('employee.can:accounting')->name('accounting.index');
        Route::post('/accounting/bank-account', [\App\Http\Controllers\Employee\AccountingController::class, 'updateBankAccount'])->middleware('employee.can:accounting')->name('accounting.update-bank');

        Route::get('/agreements', [\App\Http\Controllers\Employee\AgreementController::class, 'index'])->middleware('employee.can:agreements')->name('agreements.index');
        Route::get('/agreements/{agreement}', [\App\Http\Controllers\Employee\AgreementController::class, 'show'])->middleware('employee.can:agreements')->name('agreements.show');

        Route::get('/profile', [\App\Http\Controllers\Employee\EmployeeProfileController::class, 'index'])->middleware('employee.can:profile')->name('profile');
        Route::put('/profile', [\App\Http\Controllers\Employee\EmployeeProfileController::class, 'update'])->middleware('employee.can:profile')->name('profile.update');

        Route::get('/notifications', [\App\Http\Controllers\Employee\EmployeeNotificationController::class, 'index'])->middleware('employee.can:notifications')->name('notifications');
        Route::get('/notifications/{notification}/go', [\App\Http\Controllers\Employee\EmployeeNotificationController::class, 'go'])->middleware('employee.can:notifications')->name('notifications.go');
        Route::get('/notifications/{notification}', [\App\Http\Controllers\Employee\EmployeeNotificationController::class, 'show'])->middleware('employee.can:notifications')->name('notifications.show');
        Route::post('/notifications/{notification}/mark-read', [\App\Http\Controllers\Employee\EmployeeNotificationController::class, 'markAsRead'])->middleware('employee.can:notifications')->name('notifications.mark-read');
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\Employee\EmployeeNotificationController::class, 'markAllAsRead'])->middleware('employee.can:notifications')->name('notifications.mark-all-read');

        Route::get('/calendar', [\App\Http\Controllers\Employee\EmployeeCalendarController::class, 'index'])->middleware('employee.can:calendar')->name('calendar');
        Route::get('/api/calendar/events', [\App\Http\Controllers\Employee\EmployeeCalendarController::class, 'getEvents'])->middleware('employee.can:calendar')->name('calendar.events');

        Route::get('/reports', [\App\Http\Controllers\Employee\EmployeeReportController::class, 'index'])->middleware('employee.can:reports')->name('reports');

        Route::get('/settings', [\App\Http\Controllers\Employee\EmployeeSettingsController::class, 'index'])->middleware('employee.can:settings')->name('settings');
        Route::put('/settings', [\App\Http\Controllers\Employee\EmployeeSettingsController::class, 'update'])->middleware('employee.can:settings')->name('settings.update');

        Route::get('/api/nav-notifications', [\App\Http\Controllers\Employee\EmployeeNotificationController::class, 'navPoll'])
            ->middleware(ThrottleRequests::using('employee-nav-poll'))
            ->name('api.nav-notifications');

        Route::get('/api/notifications/unread', [\App\Http\Controllers\Employee\EmployeeNotificationController::class, 'getUnread'])->middleware('employee.can:notifications')->name('notifications.unread');
        Route::post('/api/notifications/{notification}/mark-read', [\App\Http\Controllers\Employee\EmployeeNotificationController::class, 'markAsRead'])->middleware('employee.can:notifications')->name('notifications.api.mark-read');
    });

    // مسارات الإدارة - محمية بصلاحية admin.access (مع تجاوز super_admin داخل EnsurePermission)
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'permission:admin.access', 'rbac.strict.admin'])->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/api/nav-notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'navPoll'])
            ->middleware(ThrottleRequests::using('admin-nav-poll'))
            ->name('api.nav-notifications');

        // بروفايل الأدمن
        Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

        // إدارة المستخدمين
        Route::get('/users', [\App\Http\Controllers\Admin\AdminController::class, 'users'])->name('users.index');
        Route::get('/students-accounts', [\App\Http\Controllers\Admin\AdminController::class, 'studentsAccounts'])->name('students-accounts.index');
        Route::get('/students-control/paid-features', [\App\Http\Controllers\Admin\StudentControlController::class, 'paidFeatures'])->name('students-control.paid-features');
        Route::get('/students-control/paid-features/{featureKey}', [\App\Http\Controllers\Admin\StudentControlController::class, 'featureUsers'])->name('students-control.paid-features.show');
        Route::get('/students-control/consumption', [\App\Http\Controllers\Admin\StudentControlController::class, 'consumption'])->name('students-control.consumption');
        Route::get('/students-control/consumption/user/{user}', [\App\Http\Controllers\Admin\StudentControlController::class, 'userConsumption'])->name('students-control.consumption.user');

        Route::get('/users/create', [\App\Http\Controllers\Admin\AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [\App\Http\Controllers\Admin\AdminController::class, 'storeUser'])
            ->middleware('throttle:20,1')
            ->name('users.store');
        Route::get('/users/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'showUser'])->name('users.show')->where('id', '[0-9]+');
        Route::get('/users/{id}/edit', [\App\Http\Controllers\Admin\AdminController::class, 'editUser'])->name('users.edit')->where('id', '[0-9]+');
        // دعم fallback لـ POST في حالة فشل method spoof (_method=PUT) على بعض البيئات/المتصفحات
        Route::post('/users/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'updateUser'])->where('id', '[0-9]+');
        Route::put('/users/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'updateUser'])->name('users.update')->where('id', '[0-9]+');
        Route::delete('/users/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'deleteUser'])->name('users.delete')->where('id', '[0-9]+');

        // المراحل الدراسية (مرتبطة بالمواد والكورسات)
        Route::get('/academic-years', [\App\Http\Controllers\Admin\AcademicYearController::class, 'index'])->name('academic-years.index');
        Route::get('/academic-years/create', [\App\Http\Controllers\Admin\AcademicYearController::class, 'create'])->name('academic-years.create');
        Route::post('/academic-years', [\App\Http\Controllers\Admin\AcademicYearController::class, 'store'])->name('academic-years.store');
        Route::get('/academic-years/{academicYear}', [\App\Http\Controllers\Admin\AcademicYearController::class, 'show'])->name('academic-years.show');
        Route::get('/academic-years/{academicYear}/edit', [\App\Http\Controllers\Admin\AcademicYearController::class, 'edit'])->name('academic-years.edit');
        Route::put('/academic-years/{academicYear}', [\App\Http\Controllers\Admin\AcademicYearController::class, 'update'])->name('academic-years.update');
        Route::delete('/academic-years/{academicYear}', [\App\Http\Controllers\Admin\AcademicYearController::class, 'destroy'])->name('academic-years.destroy');
        Route::post('/academic-years/{academicYear}/toggle-status', [\App\Http\Controllers\Admin\AcademicYearController::class, 'toggleStatus'])->name('academic-years.toggle-status');
        Route::post('/academic-years/reorder', [\App\Http\Controllers\Admin\AcademicYearController::class, 'reorder'])->name('academic-years.reorder');
        Route::post('/academic-years/{academicYear}/add-course', [\App\Http\Controllers\Admin\AcademicYearController::class, 'addCourse'])->name('academic-years.add-course');
        Route::delete('/academic-years/{academicYear}/remove-course/{course}', [\App\Http\Controllers\Admin\AcademicYearController::class, 'removeCourse'])->name('academic-years.remove-course');
        Route::post('/academic-years/{academicYear}/add-instructor', [\App\Http\Controllers\Admin\AcademicYearController::class, 'addInstructor'])->name('academic-years.add-instructor');
        Route::delete('/academic-years/{academicYear}/remove-instructor/{instructor}', [\App\Http\Controllers\Admin\AcademicYearController::class, 'removeInstructor'])->name('academic-years.remove-instructor');

        // المسارات التعليمية ومجموعات المهارات ملغاة — التوجيه إلى الكورسات
        Route::get('/learning-paths/courses', function () {
            return redirect()->route('admin.advanced-courses.index', [], 302);
        })->name('learning-paths.courses.index');
        Route::get('/learning-paths/instructors', function () {
            return redirect()->route('admin.advanced-courses.index', [], 302);
        })->name('learning-paths.instructors.index');
        Route::get('/learning-paths/{any?}', function () {
            return redirect()->route('admin.advanced-courses.index', [], 302);
        })->where('any', '.*');
        // المواد الدراسية (معلم / طالب / الصفحة الرئيسية)
        Route::get('/academic-subjects', [\App\Http\Controllers\Admin\AcademicSubjectController::class, 'index'])->name('academic-subjects.index');
        Route::get('/academic-subjects/create', [\App\Http\Controllers\Admin\AcademicSubjectController::class, 'create'])->name('academic-subjects.create');
        Route::post('/academic-subjects', [\App\Http\Controllers\Admin\AcademicSubjectController::class, 'store'])->name('academic-subjects.store');
        Route::get('/academic-subjects/{academicSubject}', [\App\Http\Controllers\Admin\AcademicSubjectController::class, 'show'])->name('academic-subjects.show');
        Route::get('/academic-subjects/{academicSubject}/edit', [\App\Http\Controllers\Admin\AcademicSubjectController::class, 'edit'])->name('academic-subjects.edit');
        Route::put('/academic-subjects/{academicSubject}', [\App\Http\Controllers\Admin\AcademicSubjectController::class, 'update'])->name('academic-subjects.update');
        Route::delete('/academic-subjects/{academicSubject}', [\App\Http\Controllers\Admin\AcademicSubjectController::class, 'destroy'])->name('academic-subjects.destroy');
        Route::post('/academic-subjects/{academicSubject}/toggle-status', [\App\Http\Controllers\Admin\AcademicSubjectController::class, 'toggleStatus'])->name('academic-subjects.toggle-status');
        Route::post('/academic-subjects/reorder', [\App\Http\Controllers\Admin\AcademicSubjectController::class, 'reorder'])->name('academic-subjects.reorder');

        Route::get('/education-curricula', [\App\Http\Controllers\Admin\EducationCurriculumController::class, 'index'])->name('education-curricula.index');
        Route::get('/education-curricula/create', [\App\Http\Controllers\Admin\EducationCurriculumController::class, 'create'])->name('education-curricula.create');
        Route::post('/education-curricula', [\App\Http\Controllers\Admin\EducationCurriculumController::class, 'store'])->name('education-curricula.store');
        Route::get('/education-curricula/{educationCurriculum}/edit', [\App\Http\Controllers\Admin\EducationCurriculumController::class, 'edit'])->name('education-curricula.edit');
        Route::put('/education-curricula/{educationCurriculum}', [\App\Http\Controllers\Admin\EducationCurriculumController::class, 'update'])->name('education-curricula.update');
        Route::delete('/education-curricula/{educationCurriculum}', [\App\Http\Controllers\Admin\EducationCurriculumController::class, 'destroy'])->name('education-curricula.destroy');
        Route::post('/education-curricula/{educationCurriculum}/toggle-status', [\App\Http\Controllers\Admin\EducationCurriculumController::class, 'toggleStatus'])->name('education-curricula.toggle');

        // مسارات الكورسات (تصفية صفحة /courses العامة)
        Route::resource('course-categories', \App\Http\Controllers\Admin\CourseCategoryController::class)->except(['show', 'create']);

        // إدارة الكورسات المتطورة
        Route::resource('advanced-courses', \App\Http\Controllers\Admin\AdvancedCourseController::class);
        Route::post('/advanced-courses/{advancedCourse}/activate-student', [\App\Http\Controllers\Admin\AdvancedCourseController::class, 'activateStudent'])->name('advanced-courses.activate-student');
        Route::get('/advanced-courses/{advancedCourse}/students', [\App\Http\Controllers\Admin\AdvancedCourseController::class, 'students'])->name('advanced-courses.students');
        Route::post('/advanced-courses/{advancedCourse}/toggle-status', [\App\Http\Controllers\Admin\AdvancedCourseController::class, 'toggleStatus'])->name('advanced-courses.toggle-status');
        Route::post('/advanced-courses/{advancedCourse}/toggle-featured', [\App\Http\Controllers\Admin\AdvancedCourseController::class, 'toggleFeatured'])->name('advanced-courses.toggle-featured');
        Route::get('/advanced-courses/{advancedCourse}/orders', [\App\Http\Controllers\Admin\AdvancedCourseController::class, 'orders'])->name('advanced-courses.orders');
        Route::get('/advanced-courses/{advancedCourse}/statistics', [\App\Http\Controllers\Admin\AdvancedCourseController::class, 'statistics'])->name('advanced-courses.statistics');
        Route::post('/advanced-courses/{advancedCourse}/duplicate', [\App\Http\Controllers\Admin\AdvancedCourseController::class, 'duplicate'])->name('advanced-courses.duplicate');
        Route::get('/get-subjects-by-year', [\App\Http\Controllers\Admin\AdvancedCourseController::class, 'getSubjectsByYear'])->name('advanced-courses.get-subjects-by-year');
        Route::get('/courses/{course}/lessons-list', function (\App\Models\AdvancedCourse $course) {
            return response()->json($course->lessons()->active()->select('id', 'title')->get());
        });

        // إدارة دروس الكورسات
        Route::prefix('courses/{course}/lessons')->name('courses.lessons.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\CourseLessonController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\CourseLessonController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\CourseLessonController::class, 'store'])->name('store');
            Route::get('/{lesson}', [\App\Http\Controllers\Admin\CourseLessonController::class, 'show'])->name('show');
            Route::get('/{lesson}/edit', [\App\Http\Controllers\Admin\CourseLessonController::class, 'edit'])->name('edit');
            Route::put('/{lesson}', [\App\Http\Controllers\Admin\CourseLessonController::class, 'update'])->name('update');
            Route::delete('/{lesson}', [\App\Http\Controllers\Admin\CourseLessonController::class, 'destroy'])->name('destroy');
            Route::post('/{lesson}/toggle-status', [\App\Http\Controllers\Admin\CourseLessonController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/reorder', [\App\Http\Controllers\Admin\CourseLessonController::class, 'reorder'])->name('reorder');
        });

        // إدارة بنك الأسئلة
        Route::prefix('question-bank')->name('question-bank.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\QuestionBankController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\QuestionBankController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\QuestionBankController::class, 'store'])->name('store');
            Route::get('/{question}', [\App\Http\Controllers\Admin\QuestionBankController::class, 'show'])->name('show');
            Route::get('/{question}/edit', [\App\Http\Controllers\Admin\QuestionBankController::class, 'edit'])->name('edit');
            Route::put('/{question}', [\App\Http\Controllers\Admin\QuestionBankController::class, 'update'])->name('update');
            Route::delete('/{question}', [\App\Http\Controllers\Admin\QuestionBankController::class, 'destroy'])->name('destroy');
            Route::post('/{question}/duplicate', [\App\Http\Controllers\Admin\QuestionBankController::class, 'duplicate'])->name('duplicate');
            Route::post('/export', [\App\Http\Controllers\Admin\QuestionBankController::class, 'export'])->name('export');
            Route::post('/import', [\App\Http\Controllers\Admin\QuestionBankController::class, 'import'])->name('import');
        });

        // إدارة تصنيفات الأسئلة
        Route::prefix('question-categories')->name('question-categories.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\QuestionCategoryController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\QuestionCategoryController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\QuestionCategoryController::class, 'store'])->name('store');
            Route::get('/{questionCategory}', [\App\Http\Controllers\Admin\QuestionCategoryController::class, 'show'])->name('show');
            Route::get('/{questionCategory}/edit', [\App\Http\Controllers\Admin\QuestionCategoryController::class, 'edit'])->name('edit');
            Route::put('/{questionCategory}', [\App\Http\Controllers\Admin\QuestionCategoryController::class, 'update'])->name('update');
            Route::delete('/{questionCategory}', [\App\Http\Controllers\Admin\QuestionCategoryController::class, 'destroy'])->name('destroy');
            Route::post('/reorder', [\App\Http\Controllers\Admin\QuestionCategoryController::class, 'reorder'])->name('reorder');
            Route::get('/subjects-by-year/{year}', [\App\Http\Controllers\Admin\QuestionCategoryController::class, 'getSubjectsByYear'])->name('subjects-by-year');
        });

        // إدارة الامتحانات (مسار الكورس قبل المسارات الأخرى لتفادي التعارض)
        Route::prefix('exams')->name('exams.')->group(function () {
            Route::get('/course/{course}', [\App\Http\Controllers\Admin\ExamController::class, 'indexByCourse'])->name('by-course');
            Route::get('/', [\App\Http\Controllers\Admin\ExamController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\ExamController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\ExamController::class, 'store'])->name('store');
            Route::get('/{exam}', [\App\Http\Controllers\Admin\ExamController::class, 'show'])->name('show');
            Route::get('/{exam}/edit', [\App\Http\Controllers\Admin\ExamController::class, 'edit'])->name('edit');
            Route::put('/{exam}', [\App\Http\Controllers\Admin\ExamController::class, 'update'])->name('update');
            Route::delete('/{exam}', [\App\Http\Controllers\Admin\ExamController::class, 'destroy'])->name('destroy');
            Route::get('/{exam}/questions', [\App\Http\Controllers\Admin\ExamController::class, 'manageQuestions'])->name('questions.manage');
            Route::post('/{exam}/questions', [\App\Http\Controllers\Admin\ExamController::class, 'addQuestion'])->name('questions.add');
            Route::delete('/{exam}/questions/{examQuestion}', [\App\Http\Controllers\Admin\ExamController::class, 'removeQuestion'])->name('questions.remove');
            Route::post('/{exam}/questions/reorder', [\App\Http\Controllers\Admin\ExamController::class, 'reorderQuestions'])->name('questions.reorder');
            Route::post('/{exam}/toggle-publish', [\App\Http\Controllers\Admin\ExamController::class, 'togglePublish'])->name('toggle-publish');
            Route::post('/{exam}/toggle-status', [\App\Http\Controllers\Admin\ExamController::class, 'toggleStatus'])->name('toggle-status');
            Route::get('/{exam}/statistics', [\App\Http\Controllers\Admin\ExamController::class, 'statistics'])->name('statistics');
            Route::get('/{exam}/preview', [\App\Http\Controllers\Admin\ExamController::class, 'preview'])->name('preview');
            Route::post('/{exam}/duplicate', [\App\Http\Controllers\Admin\ExamController::class, 'duplicate'])->name('duplicate');
        });

        // إدارة المواد الدراسية القديمة
        Route::resource('subjects', \App\Http\Controllers\Admin\SubjectController::class);

        // إدارة الكورسات القديمة
        Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class);

        // سجل النشاطات
        Route::get('/activity-log', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-log');
        Route::get('/activity-log/{activityLog}', [\App\Http\Controllers\Admin\ActivityLogController::class, 'show'])->name('activity-log.show');
        Route::post('/activity-log/clear', [\App\Http\Controllers\Admin\ActivityLogController::class, 'destroy'])->name('activity-log.destroy');

        // سجلات التحقق الثنائي (2FA)
        Route::get('/two-factor-logs', [\App\Http\Controllers\Admin\TwoFactorLogController::class, 'index'])->name('two-factor-logs.index');

        // الإحصائيات
        Route::get('/statistics', [\App\Http\Controllers\Admin\StatisticsController::class, 'index'])->name('statistics.index');
        Route::get('/statistics/users', [\App\Http\Controllers\Admin\StatisticsController::class, 'users'])->name('statistics.users');
        Route::get('/statistics/courses', [\App\Http\Controllers\Admin\StatisticsController::class, 'courses'])->name('statistics.courses');

        // العملاء المحتملون ثم تحليلات المبيعات (مسارات تحت /sales)
        Route::get('/sales/leads', [\App\Http\Controllers\Admin\SalesLeadController::class, 'index'])->name('sales.leads.index');
        Route::get('/sales/leads/create', [\App\Http\Controllers\Admin\SalesLeadController::class, 'create'])->name('sales.leads.create');
        Route::post('/sales/leads', [\App\Http\Controllers\Admin\SalesLeadController::class, 'store'])->name('sales.leads.store');
        Route::get('/sales/leads/{salesLead}', [\App\Http\Controllers\Admin\SalesLeadController::class, 'show'])->name('sales.leads.show');
        Route::get('/sales', [\App\Http\Controllers\Admin\SalesAnalyticsController::class, 'index'])->name('sales.index');

        // إدارة الطلبات
        Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/sales-assign', [\App\Http\Controllers\Admin\OrderController::class, 'assignSalesOwner'])->name('orders.sales-assign');
        Route::post('/orders/{order}/sales-notes', [\App\Http\Controllers\Admin\OrderController::class, 'storeSalesNote'])->name('orders.sales-notes.store');
        Route::patch('/orders/{order}/receiving-wallet', [\App\Http\Controllers\Admin\OrderController::class, 'updateReceivingWallet'])->name('orders.receiving-wallet');
        Route::post('/orders/{order}/approve', [\App\Http\Controllers\Admin\OrderController::class, 'approve'])
            ->middleware('throttle:10,1')
            ->name('orders.approve');
        Route::post('/orders/{order}/reject', [\App\Http\Controllers\Admin\OrderController::class, 'reject'])
            ->middleware('throttle:10,1')
            ->name('orders.reject');

        // إدارة الصلاحيات والأدوار
        Route::middleware('permission:users.permissions')->group(function () {
            Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
            Route::resource('permissions', \App\Http\Controllers\Admin\PermissionController::class);
            Route::post('/roles/{role}/permissions', [\App\Http\Controllers\Admin\RoleController::class, 'updatePermissions'])->name('roles.update-permissions');

            // إدارة صلاحيات المستخدمين
            Route::get('/user-permissions', [\App\Http\Controllers\Admin\UserPermissionController::class, 'index'])->name('user-permissions.index');
            Route::get('/user-permissions/{user}', [\App\Http\Controllers\Admin\UserPermissionController::class, 'show'])->name('user-permissions.show');
            Route::put('/user-permissions/{user}', [\App\Http\Controllers\Admin\UserPermissionController::class, 'update'])->name('user-permissions.update');
            Route::put('/user-permissions/{user}/roles', [\App\Http\Controllers\Admin\UserPermissionController::class, 'updateRoles'])->name('user-permissions.update-roles');
            Route::post('/user-permissions/{user}/attach', [\App\Http\Controllers\Admin\UserPermissionController::class, 'attachPermission'])->name('user-permissions.attach');
            Route::post('/user-permissions/{user}/detach', [\App\Http\Controllers\Admin\UserPermissionController::class, 'detachPermission'])->name('user-permissions.detach');
        });

        // إدارة المحاضرات والجروبات
        Route::post('/lectures/{lecture}/sync-teams-attendance', [\App\Http\Controllers\Admin\LectureController::class, 'syncTeamsAttendance'])->name('lectures.sync-teams-attendance');
        // إدارة الواجبات والمشاريع (مسار الكورس قبل المسارات الأخرى لتفادي التعارض)
        Route::get('/assignments/course/{course}', [\App\Http\Controllers\Admin\AssignmentController::class, 'indexByCourse'])->name('assignments.by-course');
        Route::resource('assignments', \App\Http\Controllers\Admin\AssignmentController::class);
        Route::get('/assignments/{assignment}/submissions', [\App\Http\Controllers\Admin\AssignmentController::class, 'submissions'])->name('assignments.submissions');
        Route::post('/assignments/{assignment}/grade/{submission}', [\App\Http\Controllers\Admin\AssignmentController::class, 'grade'])->name('assignments.grade');

        // إدارة المهام
        Route::resource('tasks', \App\Http\Controllers\Admin\TaskController::class);
        Route::post('/tasks/{task}/complete', [\App\Http\Controllers\Admin\TaskController::class, 'complete'])->name('tasks.complete');
        Route::post('/tasks/{task}/comments', [\App\Http\Controllers\Admin\TaskController::class, 'addComment'])->name('tasks.add-comment');
        Route::post('/tasks/{task}/deliverables/{deliverable}/review', [\App\Http\Controllers\Admin\TaskController::class, 'reviewDeliverable'])->name('tasks.review-deliverable');

        // تم إيقاف مجتمع البيانات والذكاء الاصطناعي في لوحة الإدارة، لذا أزيلت جميع مساراته.

        // الإدارة العليا (من نحن وغيرها)
        Route::get('about', [\App\Http\Controllers\Admin\AboutPageController::class, 'index'])->name('about.index');
        Route::get('about/view', [\App\Http\Controllers\Admin\AboutPageController::class, 'viewPublic'])->name('about.view-public');

        Route::resource('contact-messages', \App\Http\Controllers\Admin\ContactMessageController::class);
        Route::post('/contact-messages/{contactMessage}/mark-as-read', [\App\Http\Controllers\Admin\ContactMessageController::class, 'markAsRead'])->name('contact-messages.mark-as-read');
        Route::post('/contact-messages/{contactMessage}/mark-as-unread', [\App\Http\Controllers\Admin\ContactMessageController::class, 'markAsUnread'])->name('contact-messages.mark-as-unread');

        Route::resource('site-services', \App\Http\Controllers\Admin\SiteServiceController::class)->except(['show']);
        Route::resource('site-testimonials', \App\Http\Controllers\Admin\SiteTestimonialController::class)->except(['show']);

        Route::get('/system-settings', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'edit'])->name('system-settings.edit');
        Route::put('/system-settings', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'update'])->name('system-settings.update');
        Route::post('/system-settings/two-factor/enable-request', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'requestTwoFactorEnable'])
            ->middleware('throttle:10,1')
            ->name('system-settings.two-factor.enable-request');
        Route::get('/system-settings/two-factor/confirm', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'showTwoFactorConfirm'])
            ->name('system-settings.two-factor.confirm');
        Route::post('/system-settings/two-factor/confirm', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'confirmTwoFactorEnable'])
            ->middleware('throttle:20,1')
            ->name('system-settings.two-factor.confirm.submit');
        Route::post('/system-settings/two-factor/resend', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'resendTwoFactorEnableCode'])
            ->middleware('throttle:5,1')
            ->name('system-settings.two-factor.resend');
        Route::post('/system-settings/two-factor/disable', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'disablePlatformTwoFactor'])
            ->middleware('throttle:10,1')
            ->name('system-settings.two-factor.disable');

        // إدارة الأسعار والباقات
        Route::get('/pricing-packages', [\App\Http\Controllers\Admin\PricingPackagesHubController::class, 'index'])->name('pricing-packages.index');

        // فصل المسجّل عن اللايف — لوحات إدارة وإدخال
        Route::get('/catalog/recorded', [\App\Http\Controllers\Admin\CatalogHubController::class, 'recorded'])->name('catalog.recorded');
        Route::get('/catalog/live', [\App\Http\Controllers\Admin\CatalogHubController::class, 'live'])->name('catalog.live');
        Route::resource('packages', \App\Http\Controllers\Admin\PackageController::class);
        Route::post('/packages/{course}/update-price', [\App\Http\Controllers\Admin\PackageController::class, 'updatePrice'])->name('packages.update-price');
        Route::post('/packages/bulk-update', [\App\Http\Controllers\Admin\PackageController::class, 'updateBulkPrices'])->name('packages.bulk-update');

        // إدارة الإشعارات (مركز موحّد: طلاب + مدربون + موظفون)
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('index');
            Route::get('/inbox', [\App\Http\Controllers\Admin\NotificationController::class, 'inbox'])->name('inbox');
            Route::post('/inbox/mark-all-read', [\App\Http\Controllers\Admin\NotificationController::class, 'inboxMarkAllRead'])
                ->middleware('throttle:30,1')
                ->name('inbox.mark-all-read');
            Route::delete('/inbox/{notification}', [\App\Http\Controllers\Admin\NotificationController::class, 'inboxDestroy'])
                ->middleware('throttle:30,1')
                ->name('inbox.destroy');
            Route::get('/create', [\App\Http\Controllers\Admin\NotificationController::class, 'create'])->name('create');
            Route::get('/target-count', [\App\Http\Controllers\Admin\NotificationController::class, 'getTargetCount'])
                ->middleware('throttle:60,1')
                ->name('target-count');
            Route::get('/statistics', [\App\Http\Controllers\Admin\NotificationController::class, 'statistics'])->name('statistics');
            Route::post('/quick-send', [\App\Http\Controllers\Admin\NotificationController::class, 'quickSend'])
                ->middleware('throttle:30,5')
                ->name('quick-send');
            Route::post('/mark-all-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])
                ->middleware('throttle:10,1')
                ->name('mark-all-read');
            Route::post('/cleanup', [\App\Http\Controllers\Admin\NotificationController::class, 'cleanup'])
                ->middleware('throttle:5,10')
                ->name('cleanup');
            Route::post('/', [\App\Http\Controllers\Admin\NotificationController::class, 'store'])
                ->middleware('throttle:20,5')
                ->name('store');
            Route::get('/{notification}/open-support-ticket', [\App\Http\Controllers\Admin\NotificationController::class, 'openSupportTicket'])
                ->middleware('throttle:60,1')
                ->name('open-support-ticket');
            Route::post('/{notification}/reply-email', [\App\Http\Controllers\Admin\NotificationController::class, 'replyEmail'])
                ->middleware('throttle:15,5')
                ->name('reply-email');
            Route::get('/{notification}', [\App\Http\Controllers\Admin\NotificationController::class, 'show'])->name('show');
            Route::delete('/{notification}', [\App\Http\Controllers\Admin\NotificationController::class, 'destroy'])
                ->middleware('throttle:30,1')
                ->name('destroy');
        });

        // توافق خلفي: إشعارات الموظفين → مركز الإشعارات الموحّد
        Route::prefix('employee-notifications')->name('employee-notifications.')->group(function () {
            Route::get('/', fn () => redirect()->route('admin.notifications.index', ['audience' => 'employee']))->name('index');
            Route::get('/create', fn () => redirect()->route('admin.notifications.create', ['audience' => 'employee']))->name('create');
            Route::post('/', fn () => redirect()->route('admin.notifications.create', ['audience' => 'employee']));
            Route::get('/{notification}', function (\App\Models\Notification $notification) {
                return redirect()->route('admin.notifications.show', $notification);
            })->name('show');
        });

        // إشعارات البريد (Gmail) — حملات بريدية
        Route::prefix('email-notifications')->name('email-broadcasts.')->group(function () {
            Route::get('/{audience}', [\App\Http\Controllers\Admin\EmailBroadcastController::class, 'index'])->name('index');
            Route::get('/{audience}/create', [\App\Http\Controllers\Admin\EmailBroadcastController::class, 'create'])->name('create');
            Route::post('/{audience}', [\App\Http\Controllers\Admin\EmailBroadcastController::class, 'store'])->name('store');
            Route::get('/{audience}/{email_broadcast}', [\App\Http\Controllers\Admin\EmailBroadcastController::class, 'show'])->name('show');
        });

        // إدارة تسجيل الطلاب في الكورسات الأونلاين
        Route::prefix('online-enrollments')->name('online-enrollments.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'store'])->name('store');
            Route::post('/quick-activate', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'quickActivate'])->name('quick-activate');
            Route::get('/{enrollment}', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'show'])->name('show');
            Route::post('/{enrollment}/activate', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'activate'])->name('activate');
            Route::post('/{enrollment}/deactivate', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'deactivate'])->name('deactivate');
            Route::post('/{enrollment}/update-progress', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'updateProgress'])->name('update-progress');
            Route::post('/{enrollment}/update-notes', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'updateNotes'])->name('update-notes');
            Route::delete('/{enrollment}', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'destroy'])->name('destroy');
            Route::get('/search/by-phone', [\App\Http\Controllers\Admin\StudentEnrollmentController::class, 'searchStudentByPhone'])->name('search-by-phone');
        });

        // إدارة مصادر الفيديو (Bunny وغيرها)
        Route::prefix('video-providers')->name('video-providers.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\VideoProviderController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\VideoProviderController::class, 'store'])->name('store');
            Route::put('/{videoProvider}', [\App\Http\Controllers\Admin\VideoProviderController::class, 'update'])->name('update');
        });

        // تسجيل المسارات التعليمية ملغى — التوجيه إلى التسجيلات أونلاين
        Route::get('/learning-path-enrollments', function () {
            return redirect()->route('admin.online-enrollments.index', [], 302);
        })->name('learning-path-enrollments.index');
        Route::get('/learning-path-enrollments/create', function () {
            return redirect()->route('admin.online-enrollments.index', [], 302);
        })->name('learning-path-enrollments.create');
        Route::post('/learning-path-enrollments', function () {
            return redirect()->route('admin.online-enrollments.index', [], 302);
        })->name('learning-path-enrollments.store');
        Route::post('/learning-path-enrollments/{enrollment}/toggle-status', function () {
            return redirect()->route('admin.online-enrollments.index', [], 302);
        })->name('learning-path-enrollments.toggle-status');
        Route::delete('/learning-path-enrollments/{enrollment}', function () {
            return redirect()->route('admin.online-enrollments.index', [], 302);
        })->name('learning-path-enrollments.destroy');

        // إدارة الموظفين
        Route::resource('employees', \App\Http\Controllers\Admin\EmployeeController::class);
        Route::resource('employee-jobs', \App\Http\Controllers\Admin\EmployeeJobController::class);
        Route::prefix('academic-supervision')->name('academic-supervision.')->middleware('permission:academic_supervision.manage')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AcademicSupervisionController::class, 'index'])->name('index');
            Route::get('/search-students', [\App\Http\Controllers\Admin\AcademicSupervisionController::class, 'searchStudents'])->name('search-students');
            Route::get('/supervisors/{supervisor}', [\App\Http\Controllers\Admin\AcademicSupervisionController::class, 'show'])->name('supervisors.show');
            Route::post('/supervisors/{supervisor}/students', [\App\Http\Controllers\Admin\AcademicSupervisionController::class, 'attachStudent'])->name('supervisors.students.attach');
            Route::delete('/supervisors/{supervisor}/students/{student}', [\App\Http\Controllers\Admin\AcademicSupervisionController::class, 'detachStudent'])->name('supervisors.students.detach');
            Route::get('/supervisors/{supervisor}/students/{student}', [\App\Http\Controllers\Admin\AcademicSupervisionController::class, 'studentShow'])->name('supervisors.students.show');
            Route::get('/supervisors/{supervisor}/meetings/{meeting}/observe', [\App\Http\Controllers\Admin\AcademicSupervisionController::class, 'observeMeeting'])->name('supervisors.meetings.observe');
        });
        Route::resource('employee-tasks', \App\Http\Controllers\Admin\EmployeeTaskController::class);

        // إدارة الإجازات
        Route::get('/leaves', [\App\Http\Controllers\Admin\AdminLeaveController::class, 'index'])->name('leaves.index');
        Route::get('/leaves/{leave}', [\App\Http\Controllers\Admin\AdminLeaveController::class, 'show'])->name('leaves.show');
        Route::post('/leaves/{leave}/approve', [\App\Http\Controllers\Admin\AdminLeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('/leaves/{leave}/reject', [\App\Http\Controllers\Admin\AdminLeaveController::class, 'reject'])->name('leaves.reject');

        // طلبات المدربين للإدارة
        Route::prefix('instructor-requests')->name('instructor-requests.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\InstructorRequestController::class, 'index'])->name('index');
            Route::get('/{instructorRequest}', [\App\Http\Controllers\Admin\InstructorRequestController::class, 'show'])->name('show');
            Route::post('/{instructorRequest}/respond', [\App\Http\Controllers\Admin\InstructorRequestController::class, 'respond'])->name('respond');
        });

        // طلبات انضمام المعلمين (تسجيل /tutor/apply)
        Route::prefix('instructor-applications')->name('instructor-applications.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'index'])->name('index');
            Route::get('/form-preview', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'formPreview'])->name('form-preview');
            Route::get('/{application}/edit', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'edit'])->name('edit');
            Route::get('/{application}/attachment/{key}', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'attachment'])
                ->where('key', 'demo_video|cv|degree_photo|id_photo|experience_certs|training_certs|portfolio_file')
                ->name('attachment');
            Route::put('/{application}', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'update'])->name('update');
            Route::delete('/{application}', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'destroy'])->name('destroy');
            Route::post('/{application}/toggle-account', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'toggleAccount'])->name('toggle-account');
            Route::post('/{application}/activate-account', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'activateAccount'])->name('activate-account');
            Route::post('/{application}/deactivate-account', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'deactivateAccount'])->name('deactivate-account');
            Route::post('/{application}/toggle-homepage', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'toggleHomepage'])->name('toggle-homepage');
            Route::post('/{application}/reopen', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'reopen'])->name('reopen');
            Route::post('/{application}/approve', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'approve'])->name('approve');
            Route::post('/{application}/reject', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'reject'])->name('reject');
            Route::post('/{application}/evaluation', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'saveEvaluation'])->name('evaluation');
            Route::get('/{application}', [\App\Http\Controllers\Admin\InstructorApplicationsController::class, 'show'])->name('show');
        });

        // منشئ نموذج توظيف المعلمين
        Route::prefix('tutor-form-builder')->name('tutor-form-builder.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\TutorFormBuilderController::class, 'index'])->name('index');
            Route::post('/seed', [\App\Http\Controllers\Admin\TutorFormBuilderController::class, 'seedDefaults'])->name('seed');
            Route::post('/reorder', [\App\Http\Controllers\Admin\TutorFormBuilderController::class, 'reorder'])->name('reorder');
            Route::post('/steps', [\App\Http\Controllers\Admin\TutorFormBuilderController::class, 'storeStep'])->name('steps.store');
            Route::put('/steps/{step}', [\App\Http\Controllers\Admin\TutorFormBuilderController::class, 'updateStep'])->name('steps.update');
            Route::delete('/steps/{step}', [\App\Http\Controllers\Admin\TutorFormBuilderController::class, 'destroyStep'])->name('steps.destroy');
            Route::post('/fields', [\App\Http\Controllers\Admin\TutorFormBuilderController::class, 'storeField'])->name('fields.store');
            Route::put('/fields/{field}', [\App\Http\Controllers\Admin\TutorFormBuilderController::class, 'updateField'])->name('fields.update');
            Route::delete('/fields/{field}', [\App\Http\Controllers\Admin\TutorFormBuilderController::class, 'destroyField'])->name('fields.destroy');
        });

        Route::prefix('tutor-lessons')->name('tutor-lessons.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'index'])->name('index');
            Route::get('/settings', [\App\Http\Controllers\Admin\TutorLessonsSettingsController::class, 'edit'])->name('settings');
            Route::post('/settings', [\App\Http\Controllers\Admin\TutorLessonsSettingsController::class, 'update'])->name('settings.update');
            Route::post('/student-plans', [\App\Http\Controllers\Admin\TutorLessonsSettingsController::class, 'updateStudentPlans'])->name('student-plans.update');
            Route::post('/student-plans/{planKey}/toggle-buyable', [\App\Http\Controllers\Admin\TutorLessonsSettingsController::class, 'toggleStudentPlanBuyable'])->name('student-plans.toggle-buyable');
            Route::post('/students/{user}/quota', [\App\Http\Controllers\Admin\TutorLessonsSettingsController::class, 'updateStudentQuota'])->name('students.quota');
            Route::get('/bookings', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'bookings'])->name('bookings');
            Route::get('/bookings/{booking}', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'bookingShow'])->name('bookings.show');
            Route::get('/book/create', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'bookCreate'])->name('book.create');
            Route::post('/book', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'bookStore'])->name('book.store');
            Route::get('/book/students/search', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'bookSearchStudents'])->name('book.students.search');
            Route::get('/book/availability-slots', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'bookAvailabilitySlots'])->name('book.availability-slots');
            Route::get('/book/open-groups', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'bookOpenGroups'])->name('book.open-groups');
            Route::get('/group-offers', [\App\Http\Controllers\Admin\TutorGroupOffersController::class, 'index'])->name('group-offers.index');
            Route::get('/group-offers/create', [\App\Http\Controllers\Admin\TutorGroupOffersController::class, 'create'])->name('group-offers.create');
            Route::post('/group-offers', [\App\Http\Controllers\Admin\TutorGroupOffersController::class, 'store'])->name('group-offers.store');
            Route::get('/group-offers/{groupOffer}/edit', [\App\Http\Controllers\Admin\TutorGroupOffersController::class, 'edit'])->name('group-offers.edit');
            Route::put('/group-offers/{groupOffer}', [\App\Http\Controllers\Admin\TutorGroupOffersController::class, 'update'])->name('group-offers.update');
            Route::delete('/group-offers/{groupOffer}', [\App\Http\Controllers\Admin\TutorGroupOffersController::class, 'destroy'])->name('group-offers.destroy');
            Route::get('/instructors', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'instructors'])->name('instructors');
            Route::post('/instructors/{profile}/activate', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'activate'])->name('instructors.activate');
            Route::get('/assisted', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'assistedIndex'])->name('assisted.index');
            Route::get('/assisted/{assisted}', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'assistedShow'])->name('assisted.show');
            Route::post('/assisted/{assisted}/assign', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'assistedAssign'])->name('assisted.assign');
            Route::get('/hour-purchases', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'hourPurchasesIndex'])->name('hour-purchases.index');
            Route::get('/hour-purchases/{purchase}', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'hourPurchasesShow'])->name('hour-purchases.show');
            Route::post('/hour-purchases/{purchase}/approve', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'hourPurchasesApprove'])->name('hour-purchases.approve');
            Route::post('/hour-purchases/{purchase}/reject', [\App\Http\Controllers\Admin\TutorLessonsAdminController::class, 'hourPurchasesReject'])->name('hour-purchases.reject');
        });

        Route::redirect('/teacher-features', '/admin/subscriptions')->name('teacher-features.redirect');
        Route::redirect('/tutor-lessons/instructor-plans', '/admin/tutor-lessons/settings')->name('tutor-lessons.instructor-plans.redirect');

        // الرقابة والجودة
        Route::prefix('quality-control')->name('quality-control.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\QualityControlController::class, 'index'])->name('index');
            Route::get('/students', [\App\Http\Controllers\Admin\QualityControlController::class, 'students'])->name('students');
            Route::get('/students/{student}', [\App\Http\Controllers\Admin\QualityControlController::class, 'studentShow'])->name('students.show');
            Route::get('/instructors', [\App\Http\Controllers\Admin\QualityControlController::class, 'instructors'])->name('instructors');
            Route::get('/instructors/{instructor}', [\App\Http\Controllers\Admin\QualityControlController::class, 'instructorShow'])->name('instructors.show');
            Route::get('/instructors/{instructor}/export', [\App\Http\Controllers\Admin\QualityControlController::class, 'instructorExport'])->name('instructors.export');
            Route::get('/employees', [\App\Http\Controllers\Admin\QualityControlController::class, 'employees'])->name('employees');
            Route::get('/operations', [\App\Http\Controllers\Admin\QualityControlController::class, 'operations'])->name('operations');
        });

        // إدارة الرسائل والتقارير
        Route::prefix('messages')->name('messages.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\MessagesController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\MessagesController::class, 'create'])->name('create');
            Route::post('/send-single', [\App\Http\Controllers\Admin\MessagesController::class, 'sendSingle'])->name('send-single');
            Route::post('/send-bulk', [\App\Http\Controllers\Admin\MessagesController::class, 'sendBulk'])->name('send-bulk');

            // التقارير الشهرية
            Route::get('/monthly-reports', [\App\Http\Controllers\Admin\MessagesController::class, 'monthlyReports'])->name('monthly-reports');
            Route::post('/generate-monthly-reports', [\App\Http\Controllers\Admin\MessagesController::class, 'generateMonthlyReports'])->name('generate-monthly-reports');

            // قوالب الرسائل
            Route::get('/templates', [\App\Http\Controllers\Admin\MessagesController::class, 'templates'])->name('templates');
            Route::post('/templates', [\App\Http\Controllers\Admin\MessagesController::class, 'storeTemplate'])->name('templates.store');
            Route::delete('/templates/{template}', [\App\Http\Controllers\Admin\MessagesController::class, 'destroyTemplate'])->name('templates.destroy');

            // إعدادات WhatsApp API
            Route::get('/settings', [\App\Http\Controllers\Admin\WhatsAppSettingsController::class, 'settings'])->name('settings');
            Route::post('/save-api-settings', [\App\Http\Controllers\Admin\WhatsAppSettingsController::class, 'saveApiSettings'])->name('save-api-settings');
            Route::post('/test-api', [\App\Http\Controllers\Admin\WhatsAppSettingsController::class, 'testApi'])->name('test-api');

            // مسارات عرض الرسائل الفردية يجب أن تأتي في النهاية حتى لا تعترض المسارات الثابتة
            Route::get('/{message}', [\App\Http\Controllers\Admin\MessagesController::class, 'show'])->name('show');
            Route::post('/{message}/resend', [\App\Http\Controllers\Admin\MessagesController::class, 'resend'])->name('resend');
            Route::delete('/{message}', [\App\Http\Controllers\Admin\MessagesController::class, 'destroy'])->name('destroy');
        });

        // إدارة المحاسبة
        Route::resource('invoices', \App\Http\Controllers\Admin\InvoiceController::class)
            ->middleware('throttle:60,1')
            ->except(['update', 'destroy']);
        Route::match(['post', 'put', 'patch'], '/invoices/{invoice}', [\App\Http\Controllers\Admin\InvoiceController::class, 'update'])->middleware('throttle:20,5')->name('invoices.update');
        Route::delete('/invoices/{invoice}', [\App\Http\Controllers\Admin\InvoiceController::class, 'destroy'])->middleware('throttle:10,1')->name('invoices.destroy');

        Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class)
            ->middleware('throttle:60,1')
            ->except(['update', 'destroy']);
        Route::post('/payments/{payment}', [\App\Http\Controllers\Admin\PaymentController::class, 'update'])->middleware('throttle:20,5')->name('payments.update');
        Route::delete('/payments/{payment}', [\App\Http\Controllers\Admin\PaymentController::class, 'destroy'])->middleware('throttle:10,1')->name('payments.destroy');

        Route::resource('transactions', \App\Http\Controllers\Admin\TransactionController::class)
            ->middleware('throttle:60,1')
            ->except(['update', 'destroy']);
        Route::post('/transactions/{transaction}', [\App\Http\Controllers\Admin\TransactionController::class, 'update'])->middleware('throttle:20,5')->name('transactions.update');
        Route::delete('/transactions/{transaction}', [\App\Http\Controllers\Admin\TransactionController::class, 'destroy'])->middleware('throttle:10,1')->name('transactions.destroy');

        Route::resource('wallets', \App\Http\Controllers\Admin\WalletController::class)
            ->middleware('throttle:60,1')
            ->except(['update', 'destroy']);
        Route::post('/wallets/transfer', [\App\Http\Controllers\Admin\WalletController::class, 'transfer'])->middleware('throttle:20,5')->name('wallets.transfer');
        Route::get('/wallets/{wallet}/transactions', [\App\Http\Controllers\Admin\WalletController::class, 'transactions'])->name('wallets.transactions');
        Route::get('/wallets/{wallet}/reports', [\App\Http\Controllers\Admin\WalletController::class, 'reports'])->name('wallets.reports');
        Route::post('/wallets/{wallet}/generate-report', [\App\Http\Controllers\Admin\WalletController::class, 'generateReport'])->name('wallets.generate-report');
        Route::post('/wallets/{wallet}', [\App\Http\Controllers\Admin\WalletController::class, 'update'])->middleware('throttle:20,5')->name('wallets.update');
        Route::delete('/wallets/{wallet}', [\App\Http\Controllers\Admin\WalletController::class, 'destroy'])->middleware('throttle:10,1')->name('wallets.destroy');

        Route::resource('expenses', \App\Http\Controllers\Admin\ExpenseController::class)->except(['update', 'destroy']);
        Route::post('/expenses/{expense}/approve', [\App\Http\Controllers\Admin\ExpenseController::class, 'approve'])->middleware('throttle:10,1')->name('expenses.approve');
        Route::post('/expenses/{expense}/reject', [\App\Http\Controllers\Admin\ExpenseController::class, 'reject'])->middleware('throttle:10,1')->name('expenses.reject');
        Route::post('/expenses/{expense}', [\App\Http\Controllers\Admin\ExpenseController::class, 'update'])->middleware('throttle:20,5')->name('expenses.update');
        Route::delete('/expenses/{expense}', [\App\Http\Controllers\Admin\ExpenseController::class, 'destroy'])->middleware('throttle:10,1')->name('expenses.destroy');

        Route::resource('subscriptions', \App\Http\Controllers\Admin\SubscriptionController::class)
            ->middleware('throttle:60,1')
            ->except(['update', 'destroy']);
        Route::get('/subscriptions/{subscription}/consumption', [\App\Http\Controllers\Admin\SubscriptionController::class, 'consumption'])->name('subscriptions.consumption');
        Route::post('/subscriptions/{subscription}', [\App\Http\Controllers\Admin\SubscriptionController::class, 'update'])->middleware('throttle:20,5')->name('subscriptions.update');
        Route::delete('/subscriptions/{subscription}', [\App\Http\Controllers\Admin\SubscriptionController::class, 'destroy'])->middleware('throttle:10,1')->name('subscriptions.destroy');
        // نظام الدعم الفني
        Route::get('/support-tickets', [\App\Http\Controllers\Admin\SupportTicketController::class, 'index'])->name('support-tickets.index');
        Route::get('/support-tickets/{ticket}', [\App\Http\Controllers\Admin\SupportTicketController::class, 'show'])->name('support-tickets.show');
        Route::post('/support-tickets/{ticket}/status', [\App\Http\Controllers\Admin\SupportTicketController::class, 'updateStatus'])->name('support-tickets.status');
        Route::post('/support-tickets/{ticket}/reply', [\App\Http\Controllers\Admin\SupportTicketController::class, 'reply'])->name('support-tickets.reply');
        Route::get('/support-inquiry-categories', [\App\Http\Controllers\Admin\SupportInquiryCategoryController::class, 'index'])->name('support-inquiry-categories.index');
        Route::post('/support-inquiry-categories', [\App\Http\Controllers\Admin\SupportInquiryCategoryController::class, 'store'])->name('support-inquiry-categories.store');
        Route::put('/support-inquiry-categories/{support_inquiry_category}', [\App\Http\Controllers\Admin\SupportInquiryCategoryController::class, 'update'])->name('support-inquiry-categories.update');
        Route::delete('/support-inquiry-categories/{support_inquiry_category}', [\App\Http\Controllers\Admin\SupportInquiryCategoryController::class, 'destroy'])->name('support-inquiry-categories.destroy');

        Route::post('/subscription-requests/{subscriptionRequest}/approve', [\App\Http\Controllers\Admin\SubscriptionController::class, 'approveRequest'])->name('subscription-requests.approve');
        Route::post('/subscription-requests/{subscriptionRequest}/reject', [\App\Http\Controllers\Admin\SubscriptionController::class, 'rejectRequest'])->name('subscription-requests.reject');
        Route::get('/accounting/instructor-accounts', [\App\Http\Controllers\Admin\InstructorAccountController::class, 'index'])->name('accounting.instructor-accounts.index');
        Route::get('/accounting/instructor-accounts/{instructor}', [\App\Http\Controllers\Admin\InstructorAccountController::class, 'show'])->name('accounting.instructor-accounts.show');

        Route::get('/accounting/reports', [\App\Http\Controllers\Admin\AccountingReportsController::class, 'index'])->name('accounting.reports');
        Route::get('/accounting/reports/export', [\App\Http\Controllers\Admin\AccountingReportsController::class, 'export'])->name('accounting.reports.export');
        Route::get('/accounting/reports/invoices', [\App\Http\Controllers\Admin\AccountingReportsController::class, 'invoices'])->name('accounting.reports.invoices');
        Route::get('/accounting/reports/payments', [\App\Http\Controllers\Admin\AccountingReportsController::class, 'payments'])->name('accounting.reports.payments');
        Route::get('/accounting/reports/transactions', [\App\Http\Controllers\Admin\AccountingReportsController::class, 'transactions'])->name('accounting.reports.transactions');
        Route::get('/accounting/reports/expenses', [\App\Http\Controllers\Admin\AccountingReportsController::class, 'expenses'])->name('accounting.reports.expenses');
        Route::get('/accounting/reports/wallets', [\App\Http\Controllers\Admin\AccountingReportsController::class, 'wallets'])->name('accounting.reports.wallets');
        Route::get('/accounting/reports/orders', [\App\Http\Controllers\Admin\AccountingReportsController::class, 'orders'])->name('accounting.reports.orders');
        Route::get('/accounting/reports/payment-gateway', [\App\Http\Controllers\Admin\AccountingReportsController::class, 'paymentGateway'])->name('accounting.reports.payment-gateway');

        // الماليات الخاصة بالمدربين (قائمة المدربين ثم المطلوب دفعه لكل مدرب)
        Route::prefix('salaries')->name('salaries.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SalaryController::class, 'index'])->name('index');
            Route::get('/instructor/{instructor}', [\App\Http\Controllers\Admin\SalaryController::class, 'instructor'])->name('instructor');
            Route::post('/instructor/{instructor}/pay-now/{agreement}', [\App\Http\Controllers\Admin\SalaryController::class, 'payNowFromAgreement'])->name('pay-now-from-agreement');
            Route::get('/pay/{payment}', [\App\Http\Controllers\Admin\SalaryController::class, 'pay'])->name('pay');
            Route::post('/pay/{payment}', [\App\Http\Controllers\Admin\SalaryController::class, 'markPaid'])->name('mark-paid');
        });

        // التقارير الشاملة
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('index');
            Route::get('/users', [\App\Http\Controllers\Admin\ReportsController::class, 'users'])->name('users');
            Route::get('/courses', [\App\Http\Controllers\Admin\ReportsController::class, 'courses'])->name('courses');
            Route::get('/financial', [\App\Http\Controllers\Admin\ReportsController::class, 'financial'])->name('financial');
            Route::get('/academic', [\App\Http\Controllers\Admin\ReportsController::class, 'academic'])->name('academic');
            Route::get('/activities', [\App\Http\Controllers\Admin\ReportsController::class, 'activities'])->name('activities');
            Route::get('/comprehensive', [\App\Http\Controllers\Admin\ReportsController::class, 'comprehensive'])->name('comprehensive');

            // تصدير التقارير
            Route::get('/export/users', [\App\Http\Controllers\Admin\ReportsController::class, 'exportUsers'])
                ->middleware('throttle:10,5')
                ->name('export.users');
            Route::get('/export/courses', [\App\Http\Controllers\Admin\ReportsController::class, 'exportCourses'])
                ->middleware('throttle:10,5')
                ->name('export.courses');
            Route::get('/export/financial', [\App\Http\Controllers\Admin\ReportsController::class, 'exportFinancial'])
                ->middleware('throttle:10,5')
                ->name('export.financial');
            Route::get('/export/academic', [\App\Http\Controllers\Admin\ReportsController::class, 'exportAcademic'])
                ->middleware('throttle:10,5')
                ->name('export.academic');
            Route::get('/export/comprehensive', [\App\Http\Controllers\Admin\ReportsController::class, 'exportComprehensive'])
                ->middleware('throttle:5,10')
                ->name('export.comprehensive');
        });

        // تقارير n8n للبث المباشر
        Route::prefix('n8n')->name('n8n.')->group(function () {
            Route::get('/live-session-reports', [\App\Http\Controllers\Admin\N8nLiveReportsController::class, 'index'])
                ->name('live-session-reports.index');
            Route::get('/live-session-reports/{source}/{report}', [\App\Http\Controllers\Admin\N8nLiveReportsController::class, 'show'])
                ->where('source', 'live_session|classroom_meeting')
                ->name('live-session-reports.show');
            Route::get('/settings', [\App\Http\Controllers\Admin\N8nSettingsController::class, 'index'])
                ->name('settings');
            Route::post('/settings', [\App\Http\Controllers\Admin\N8nSettingsController::class, 'update'])
                ->name('settings.update');
            Route::post('/settings/test-connection', [\App\Http\Controllers\Admin\N8nSettingsController::class, 'testConnection'])
                ->middleware('throttle:10,1')
                ->name('settings.test-connection');
        });
        Route::prefix('installments')->name('installments.')->group(function () {
            Route::resource('plans', \App\Http\Controllers\Admin\InstallmentPlanController::class);
            Route::resource('agreements', \App\Http\Controllers\Admin\InstallmentAgreementController::class);
            Route::post('/agreements/payments/{payment}/mark', [\App\Http\Controllers\Admin\InstallmentAgreementController::class, 'markPayment'])
                ->name('agreements.mark-payment');
        });

        // نظام الاتفاقيات للمدربين
        Route::prefix('agreements')->name('agreements.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\InstructorAgreementController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\InstructorAgreementController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\InstructorAgreementController::class, 'store'])
                ->middleware('throttle:20,5')
                ->name('store');
            Route::get('/{agreement}', [\App\Http\Controllers\Admin\InstructorAgreementController::class, 'show'])->name('show');
            Route::get('/{agreement}/edit', [\App\Http\Controllers\Admin\InstructorAgreementController::class, 'edit'])->name('edit');
            Route::put('/{agreement}', [\App\Http\Controllers\Admin\InstructorAgreementController::class, 'update'])
                ->middleware('throttle:20,5')
                ->name('update');
            Route::delete('/{agreement}', [\App\Http\Controllers\Admin\InstructorAgreementController::class, 'destroy'])
                ->middleware('throttle:10,1')
                ->name('destroy');
        });

        // نظام اتفاقيات الموظفين
        Route::prefix('employee-agreements')->name('employee-agreements.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\EmployeeAgreementController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\EmployeeAgreementController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\EmployeeAgreementController::class, 'store'])
                ->middleware('throttle:20,5')
                ->name('store');
            Route::post('payments/{payment}/mark-paid', [\App\Http\Controllers\Admin\EmployeeAgreementController::class, 'markPaymentPaid'])->name('payments.mark-paid');
            Route::post('{employeeAgreement}/payments', [\App\Http\Controllers\Admin\EmployeeAgreementController::class, 'storePayment'])->name('payments.store');
            Route::get('/{employeeAgreement}', [\App\Http\Controllers\Admin\EmployeeAgreementController::class, 'show'])->name('show');
            Route::get('/{employeeAgreement}/edit', [\App\Http\Controllers\Admin\EmployeeAgreementController::class, 'edit'])->name('edit');
            Route::put('/{employeeAgreement}', [\App\Http\Controllers\Admin\EmployeeAgreementController::class, 'update'])
                ->middleware('throttle:20,5')
                ->name('update');
            Route::delete('/{employeeAgreement}', [\App\Http\Controllers\Admin\EmployeeAgreementController::class, 'destroy'])
                ->middleware('throttle:10,1')
                ->name('destroy');
        });

        // إدارة طلبات السحب للمدربين
        Route::prefix('withdrawals')->name('withdrawals.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\WithdrawalRequestController::class, 'index'])->name('index');
            Route::get('/{withdrawal}', [\App\Http\Controllers\Admin\WithdrawalRequestController::class, 'show'])->name('show');
            Route::post('/{withdrawal}/approve', [\App\Http\Controllers\Admin\WithdrawalRequestController::class, 'approve'])
                ->middleware('throttle:10,1')
                ->name('approve');
            Route::post('/{withdrawal}/reject', [\App\Http\Controllers\Admin\WithdrawalRequestController::class, 'reject'])
                ->middleware('throttle:10,1')
                ->name('reject');
            Route::post('/{withdrawal}/complete', [\App\Http\Controllers\Admin\WithdrawalRequestController::class, 'complete'])
                ->middleware('throttle:10,1')
                ->name('complete');
        });

        // إدارة التسويق
        Route::get('/personal-branding', [\App\Http\Controllers\Admin\InstructorPersonalBrandingController::class, 'index'])->name('personal-branding.index');
        Route::resource('popup-ads', \App\Http\Controllers\Admin\PopupAdController::class)->except(['show']);
        Route::resource('promotional-videos', \App\Http\Controllers\Admin\PromotionalVideoController::class)->except(['show']);
        Route::get('/personal-branding/{personal_branding}/edit', [\App\Http\Controllers\Admin\InstructorPersonalBrandingController::class, 'edit'])->name('personal-branding.edit');
        Route::put('/personal-branding/{personal_branding}', [\App\Http\Controllers\Admin\InstructorPersonalBrandingController::class, 'update'])
            ->middleware('throttle:30,1')
            ->name('personal-branding.update');
        Route::delete('/personal-branding/{personal_branding}', [\App\Http\Controllers\Admin\InstructorPersonalBrandingController::class, 'destroy'])
            ->middleware('throttle:20,1')
            ->name('personal-branding.destroy');
        Route::get('/personal-branding/{personal_branding}', [\App\Http\Controllers\Admin\InstructorPersonalBrandingController::class, 'show'])->name('personal-branding.show');
        Route::post('/personal-branding/{personal_branding}/approve', [\App\Http\Controllers\Admin\InstructorPersonalBrandingController::class, 'approve'])->name('personal-branding.approve');
        Route::post('/personal-branding/{personal_branding}/reject', [\App\Http\Controllers\Admin\InstructorPersonalBrandingController::class, 'reject'])->name('personal-branding.reject');
        Route::post('/personal-branding/{personal_branding}/send-back', [\App\Http\Controllers\Admin\InstructorPersonalBrandingController::class, 'sendBackForReview'])->name('personal-branding.send-back');
        Route::resource('coupons', \App\Http\Controllers\Admin\CouponController::class);
        Route::get('/marketing/student-wallet-credit', [\App\Http\Controllers\Admin\StudentWalletCreditController::class, 'create'])
            ->name('marketing.student-wallet-credit.create');
        Route::post('/marketing/student-wallet-credit', [\App\Http\Controllers\Admin\StudentWalletCreditController::class, 'store'])
            ->middleware('throttle:30,1')
            ->name('marketing.student-wallet-credit.store');
        Route::get('/coupon-commissions', [\App\Http\Controllers\Admin\CouponCommissionController::class, 'index'])->name('coupon-commissions.index');
        Route::post('/coupon-commissions/{accrual}/expense', [\App\Http\Controllers\Admin\CouponCommissionController::class, 'storeExpense'])
            ->middleware('throttle:20,1')
            ->name('coupon-commissions.store-expense');
        // إدارة برامج الإحالات
        Route::resource('referral-programs', \App\Http\Controllers\Admin\ReferralProgramController::class);
        Route::post('/referral-programs/{referralProgram}/set-default', [\App\Http\Controllers\Admin\ReferralProgramController::class, 'setDefault'])
            ->middleware('throttle:30,1')
            ->name('referral-programs.set-default');

        // إدارة الإحالات
        Route::prefix('referrals')->name('referrals.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ReferralController::class, 'index'])->name('index');
            Route::get('/{referral}', [\App\Http\Controllers\Admin\ReferralController::class, 'show'])->name('show');
        });
        Route::prefix('loyalty')->name('loyalty.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\LoyaltyController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\LoyaltyController::class, 'store'])->name('store');
            Route::get('/{loyaltyProgram}', [\App\Http\Controllers\Admin\LoyaltyController::class, 'show'])->name('show');
            Route::put('/{loyaltyProgram}', [\App\Http\Controllers\Admin\LoyaltyController::class, 'update'])->name('update');
        });

        // إدارة الشهادات والإنجازات (مسارات محددة قبل الـ resource)
        Route::get('certificates/user/{user}/courses', [\App\Http\Controllers\Admin\CertificateController::class, 'userCourses'])
            ->name('certificates.user-courses');
        Route::get('certificates/design', [\App\Http\Controllers\Admin\CertificateController::class, 'design'])
            ->name('certificates.design');
        Route::get('certificates/preview-sample', [\App\Http\Controllers\Admin\CertificateController::class, 'previewSample'])
            ->name('certificates.preview-sample');
        Route::get('certificates/preview-draft', [\App\Http\Controllers\Admin\CertificateController::class, 'previewDraft'])
            ->name('certificates.preview-draft');
        Route::get('certificates/prefill-data', [\App\Http\Controllers\Admin\CertificateController::class, 'prefillData'])
            ->name('certificates.prefill-data');
        Route::get('certificates/{certificate}/file', [\App\Http\Controllers\Admin\CertificateController::class, 'file'])
            ->name('certificates.file');
        Route::get('certificates/{certificate}/download', [\App\Http\Controllers\Admin\CertificateController::class, 'download'])
            ->name('certificates.download');
        Route::resource('certificates', \App\Http\Controllers\Admin\CertificateController::class);
        Route::resource('achievements', \App\Http\Controllers\Admin\AchievementController::class);
        Route::resource('badges', \App\Http\Controllers\Admin\BadgeController::class);
        Route::resource('reviews', \App\Http\Controllers\Admin\ReviewController::class);

        // إدارة المحاضرات (مسار الكورس قبل الـ resource لتفادي التعارض)
        Route::get('/lectures/course/{course}', [\App\Http\Controllers\Admin\LectureController::class, 'indexByCourse'])->name('lectures.by-course');
        Route::resource('lectures', \App\Http\Controllers\Admin\LectureController::class);

        // إدارة الحضور
        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AttendanceController::class, 'index'])->name('index');
            Route::get('/lecture/{lecture}', [\App\Http\Controllers\Admin\AttendanceController::class, 'showLectureAttendance'])->name('lecture');
            Route::post('/lecture/{lecture}/upload-teams', [\App\Http\Controllers\Admin\AttendanceController::class, 'uploadTeamsFile'])->name('upload-teams');
        });

        // إدارة الأداء
        Route::prefix('performance')->name('performance.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PerformanceController::class, 'index'])->name('index');
            Route::post('/clear-cache', [\App\Http\Controllers\Admin\PerformanceController::class, 'clearCache'])
                ->middleware('throttle:10,1')
                ->name('clear-cache');
            Route::post('/optimize-cache', [\App\Http\Controllers\Admin\PerformanceController::class, 'optimizeCache'])
                ->middleware('throttle:5,5')
                ->name('optimize-cache');
            Route::post('/clear-temp-files', [\App\Http\Controllers\Admin\PerformanceController::class, 'clearTempFiles'])
                ->middleware('throttle:5,5')
                ->name('clear-temp-files');
            Route::post('/optimize-database', [\App\Http\Controllers\Admin\PerformanceController::class, 'optimizeDatabase'])
                ->middleware('throttle:3,10')
                ->name('optimize-database');
        });

        // ===== نظام البث المباشر (Admin) =====
        Route::prefix('lesson-live-sessions')->name('lesson-live-sessions.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminLessonLiveSessionsController::class, 'index'])->name('index');
            Route::get('/{meeting}/observe', [\App\Http\Controllers\Admin\AdminLessonLiveSessionsController::class, 'observe'])->name('observe');
        });

        Route::prefix('live-sessions')->name('live-sessions.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\LiveSessionController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\LiveSessionController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\LiveSessionController::class, 'store'])->name('store');
            Route::get('/{liveSession}', [\App\Http\Controllers\Admin\LiveSessionController::class, 'show'])->name('show');
            Route::get('/{liveSession}/edit', [\App\Http\Controllers\Admin\LiveSessionController::class, 'edit'])->name('edit');
            Route::put('/{liveSession}', [\App\Http\Controllers\Admin\LiveSessionController::class, 'update'])->name('update');
            Route::delete('/{liveSession}', [\App\Http\Controllers\Admin\LiveSessionController::class, 'destroy'])->name('destroy');
            Route::post('/{liveSession}/force-end', [\App\Http\Controllers\Admin\LiveSessionController::class, 'forceEnd'])->name('force-end');
            Route::post('/{liveSession}/cancel', [\App\Http\Controllers\Admin\LiveSessionController::class, 'cancel'])->name('cancel');
        });

        // ميتينج الإدارة — بث مع أي شخص برابط الضيف (Classroom + LiveKit)
        Route::prefix('live-meetings')->name('classroom.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'store'])->name('store');
            Route::get('/whiteboard', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'whiteboardStandalone'])->name('whiteboard');
            Route::post('/start', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'start'])->name('start');
            Route::get('/room/{meeting}', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'room'])->name('room');
            Route::get('/room/{meeting}/recording-upload', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'recordingUploadTab'])->name('recording.upload-tab');
            Route::get('/{meeting}', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'show'])->name('show');
            Route::get('/{meeting}/edit', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'edit'])->name('edit');
            Route::put('/{meeting}', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'update'])->name('update');
            Route::delete('/{meeting}', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'destroy'])->name('destroy');
            Route::post('/{meeting}/start', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'startMeeting'])->name('start-meeting');
            Route::post('/{meeting}/participant-whiteboard', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'updateParticipantWhiteboard'])->name('participant-whiteboard');
            Route::get('/{meeting}/share-annotations', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'shareAnnotations'])->name('share-annotations');
            Route::post('/room/{meeting}/end', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'end'])->name('end');
            Route::post('/room/{meeting}/heartbeat', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'heartbeat'])->name('heartbeat');
            Route::post('/room/{meeting}/leave-presence', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'leavePresence'])->name('leave-presence');
            Route::post('/{meeting}/recording/upload', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'uploadRecording'])->name('recording.upload');
            Route::post('/{meeting}/recording/presign', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'presignRecordingUpload'])->name('recording.presign');
            Route::post('/{meeting}/recording/complete', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'completeDirectRecordingUpload'])->name('recording.complete');
            Route::post('/{meeting}/recording-audio/presign', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'presignAudioUpload'])->name('recording-audio.presign');
            Route::post('/{meeting}/recording-audio/upload', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'uploadAudioRecording'])->name('recording-audio.upload');
            Route::post('/{meeting}/recording-audio/complete', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'completeDirectAudioUpload'])->name('recording-audio.complete');
            Route::post('/{meeting}/ai-report', [\App\Http\Controllers\Admin\AdminClassroomController::class, 'generateAiReport'])->name('ai-report');
        });

        Route::prefix('live-servers')->name('live-servers.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\LiveServerController::class, 'index'])->name('index');
            Route::get('/control', [\App\Http\Controllers\Admin\LiveServerController::class, 'control'])->name('control');
            Route::get('/create', [\App\Http\Controllers\Admin\LiveServerController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\LiveServerController::class, 'store'])->name('store');
            Route::get('/{liveServer}/edit', [\App\Http\Controllers\Admin\LiveServerController::class, 'edit'])->name('edit');
            Route::get('/{liveServer}/ssh-browse', [\App\Http\Controllers\Admin\LiveServerController::class, 'sshBrowse'])->name('ssh-browse');
            Route::get('/{liveServer}/ssh-file', [\App\Http\Controllers\Admin\LiveServerController::class, 'sshFile'])->name('ssh-file');
            Route::put('/{liveServer}', [\App\Http\Controllers\Admin\LiveServerController::class, 'update'])->name('update');
            Route::delete('/{liveServer}', [\App\Http\Controllers\Admin\LiveServerController::class, 'destroy'])->name('destroy');
            Route::post('/{liveServer}/toggle-status', [\App\Http\Controllers\Admin\LiveServerController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{liveServer}/test-connection', [\App\Http\Controllers\Admin\LiveServerController::class, 'testConnection'])->name('test-connection');
            Route::post('/{liveServer}/set-default', [\App\Http\Controllers\Admin\LiveServerController::class, 'setAsDefault'])->name('set-default');
        });

        Route::prefix('live-recordings')->name('live-recordings.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\LiveRecordingController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\LiveRecordingController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\LiveRecordingController::class, 'store'])->name('store');
            Route::get('/{liveRecording}', [\App\Http\Controllers\Admin\LiveRecordingController::class, 'show'])->name('show');
            Route::put('/{liveRecording}', [\App\Http\Controllers\Admin\LiveRecordingController::class, 'update'])->name('update');
            Route::post('/{liveRecording}/toggle-publish', [\App\Http\Controllers\Admin\LiveRecordingController::class, 'togglePublish'])->name('toggle-publish');
            Route::delete('/{liveRecording}', [\App\Http\Controllers\Admin\LiveRecordingController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('classroom-recordings')->name('classroom-recordings.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ClassroomRecordingController::class, 'index'])->name('index');
        });

        Route::prefix('live-settings')->name('live-settings.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\LiveSettingController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\LiveSettingController::class, 'update'])->name('update');
        });

    });

    // المهام (للجميع)
    Route::resource('tasks', \App\Http\Controllers\TaskController::class);

    // مسارات الطلاب - محمية للطلاب فقط
    Route::prefix('student')->name('student.')->middleware(['role:student'])->group(function () {
        Route::resource('invoices', \App\Http\Controllers\Student\InvoiceController::class)->only(['index', 'show']);
        Route::resource('wallet', \App\Http\Controllers\Student\WalletController::class)->only(['index', 'show']);
        Route::resource('certificates', \App\Http\Controllers\Student\CertificateController::class)->only(['index', 'show']);
        Route::get('certificates/{certificate}/file', [\App\Http\Controllers\Student\CertificateController::class, 'file'])
            ->name('certificates.file');
        Route::resource('achievements', \App\Http\Controllers\Student\AchievementController::class)->only(['index', 'show']);
        Route::get('/activities', [\App\Http\Controllers\Student\PlayLearnController::class, 'activities'])->name('play.activities');
        Route::get('/challenges', [\App\Http\Controllers\Student\PlayLearnController::class, 'challenges'])->name('play.challenges');
        Route::get('/rewards', [\App\Http\Controllers\Student\PlayLearnController::class, 'rewards'])->name('play.rewards');
        Route::resource('assignments', \App\Http\Controllers\Student\AssignmentController::class)->only(['index', 'show']);
        Route::post('/assignments/{assignment}/submit', [\App\Http\Controllers\Student\AssignmentController::class, 'submit'])
            ->middleware(['ownership:assignment,assignment'])
            ->name('assignments.submit');
        Route::post('/assignments/{assignment}/submission/presign-upload', [\App\Http\Controllers\Student\AssignmentController::class, 'presignSubmissionUpload'])
            ->middleware(['ownership:assignment,assignment', 'throttle:45,1'])
            ->name('assignments.submission.presign-upload');
        Route::post('/assignments/{assignment}/submission/complete-upload', [\App\Http\Controllers\Student\AssignmentController::class, 'completeSubmissionDirectUpload'])
            ->middleware(['ownership:assignment,assignment', 'throttle:90,1'])
            ->name('assignments.submission.complete-upload');
        Route::post('/assignments/{assignment}/submission/abandon-upload', [\App\Http\Controllers\Student\AssignmentController::class, 'abandonSubmissionDirectUpload'])
            ->middleware(['ownership:assignment,assignment', 'throttle:60,1'])
            ->name('assignments.submission.abandon-upload');
        Route::delete('/assignments/{assignment}/submission', [\App\Http\Controllers\Student\AssignmentController::class, 'destroySubmission'])
            ->middleware(['ownership:assignment,assignment'])
            ->name('assignments.submission.destroy');
        Route::resource('tasks', \App\Http\Controllers\Student\TaskController::class);

        // ===== البث المباشر (Student) =====
        Route::prefix('live-sessions')->name('live-sessions.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Student\LiveSessionController::class, 'index'])->name('index');
            Route::get('/unit/{section}', [\App\Http\Controllers\Student\LiveSessionController::class, 'joinUnit'])->name('join-unit');
            Route::get('/{liveSession}', [\App\Http\Controllers\Student\LiveSessionController::class, 'show'])->name('show');
            Route::post('/{liveSession}/join', [\App\Http\Controllers\Student\LiveSessionController::class, 'join'])->name('join');
            Route::post('/{liveSession}/leave', [\App\Http\Controllers\Student\LiveSessionController::class, 'leave'])->name('leave');
            Route::get('/{liveSession}/status', [\App\Http\Controllers\Student\LiveSessionController::class, 'status'])->name('status');
            Route::post('/{liveSession}/share-annotation', [\App\Http\Controllers\Student\LiveSessionController::class, 'pushShareAnnotation'])
                ->middleware('throttle:90,1')
                ->name('share-annotation');
        });
        // تسجيلات الجلسات (R2 — عرض للمنشور فقط)
        Route::get('/live-recordings', [\App\Http\Controllers\Student\LiveRecordingController::class, 'index'])->name('live-recordings.index');
        Route::get('/live-recordings/lessons/{recording}', [\App\Http\Controllers\Student\LiveRecordingController::class, 'showLesson'])->name('live-recordings.lesson');
        Route::get('/live-recordings/{liveRecording}', [\App\Http\Controllers\Student\LiveRecordingController::class, 'show'])->name('live-recordings.show');
    });

    // مسارات المدرسين
    Route::prefix('instructor')->name('instructor.')->middleware(['auth', 'role:instructor|teacher'])->group(function () {
        Route::prefix('tutor-lessons')->name('tutor-lessons.')->middleware('instructor.portal:tutor_lessons')->group(function () {
            Route::get('/', [\App\Http\Controllers\Instructor\TutorHubController::class, 'index'])->name('hub');
            Route::get('/setup', [\App\Http\Controllers\Instructor\TutorSetupController::class, 'show'])->name('setup');
            Route::post('/setup/profile', [\App\Http\Controllers\Instructor\TutorSetupController::class, 'updateProfile'])->name('setup.profile');
            Route::post('/setup/trial', [\App\Http\Controllers\Instructor\TutorSetupController::class, 'scheduleTrial'])->name('setup.trial');
            Route::post('/availability', [\App\Http\Controllers\Instructor\TutorAvailabilityController::class, 'store'])->name('availability.store');
            Route::delete('/availability/{availability}', [\App\Http\Controllers\Instructor\TutorAvailabilityController::class, 'destroy'])->name('availability.destroy');
            Route::get('/work-log', [\App\Http\Controllers\Instructor\TutorWorkLogController::class, 'index'])->name('work-log');
            Route::post('/work-log', [\App\Http\Controllers\Instructor\TutorWorkLogController::class, 'store'])->name('work-log.store');
            Route::get('/bookings', [\App\Http\Controllers\Instructor\TutorBookingsController::class, 'index'])->name('bookings.index');
            Route::get('/bookings/{booking}', [\App\Http\Controllers\Instructor\TutorBookingsController::class, 'show'])->name('bookings.show');
            Route::post('/bookings/{booking}/confirm', [\App\Http\Controllers\Instructor\TutorBookingsController::class, 'confirm'])->name('bookings.confirm');
            Route::post('/bookings/{booking}/cancel', [\App\Http\Controllers\Instructor\TutorBookingsController::class, 'cancel'])->name('bookings.cancel');
            Route::post('/bookings/{booking}/complete', [\App\Http\Controllers\Instructor\TutorBookingsController::class, 'complete'])->name('bookings.complete');
            Route::post('/bookings/{booking}/send-reminder', [\App\Http\Controllers\Instructor\TutorBookingsController::class, 'sendReminder'])->name('bookings.send-reminder');
            Route::get('/bookings/{booking}/rate', [\App\Http\Controllers\Instructor\TutorBookingsController::class, 'rateForm'])->name('bookings.rate');
            Route::post('/bookings/{booking}/rate', [\App\Http\Controllers\Instructor\TutorBookingsController::class, 'rate'])->name('bookings.rate.store');
        });

        Route::middleware('instructor.portal:tutor_lessons')->group(function () {
            Route::get('/calendar', [\App\Http\Controllers\Instructor\CalendarController::class, 'index'])->name('calendar');
            Route::get('/api/calendar/events', [\App\Http\Controllers\Instructor\CalendarController::class, 'getEvents'])->name('calendar.events');
        });

        // Classroom — مشترك (حصص المعلم + الكورسات): غرفة الحصة متاحة لمعلمي الحصص الخاصة
        Route::get('/classroom', [\App\Http\Controllers\Instructor\ClassroomController::class, 'index'])->name('classroom.index');
        Route::get('/classroom/create', [\App\Http\Controllers\Instructor\ClassroomController::class, 'create'])->name('classroom.create');
        Route::post('/classroom', [\App\Http\Controllers\Instructor\ClassroomController::class, 'store'])->name('classroom.store');
        Route::get('/classroom/whiteboard', [\App\Http\Controllers\Instructor\ClassroomController::class, 'whiteboardStandalone'])->name('classroom.whiteboard');
        Route::post('/classroom/start', [\App\Http\Controllers\Instructor\ClassroomController::class, 'start'])->name('classroom.start');
        Route::get('/classroom/room/{meeting}', [\App\Http\Controllers\Instructor\ClassroomController::class, 'room'])->name('classroom.room');
        Route::get('/classroom/room/{meeting}/recording-upload', [\App\Http\Controllers\Instructor\ClassroomController::class, 'recordingUploadTab'])->name('classroom.recording.upload-tab');
        Route::get('/classroom/{meeting}', [\App\Http\Controllers\Instructor\ClassroomController::class, 'show'])->name('classroom.show');
        Route::get('/classroom/{meeting}/edit', [\App\Http\Controllers\Instructor\ClassroomController::class, 'edit'])->name('classroom.edit');
        Route::put('/classroom/{meeting}', [\App\Http\Controllers\Instructor\ClassroomController::class, 'update'])->name('classroom.update');
        Route::delete('/classroom/{meeting}', [\App\Http\Controllers\Instructor\ClassroomController::class, 'destroy'])->name('classroom.destroy');
        Route::post('/classroom/{meeting}/start', [\App\Http\Controllers\Instructor\ClassroomController::class, 'startMeeting'])->name('classroom.start-meeting');
        Route::post('/classroom/{meeting}/participant-whiteboard', [\App\Http\Controllers\Instructor\ClassroomController::class, 'updateParticipantWhiteboard'])->name('classroom.participant-whiteboard');
        Route::get('/classroom/{meeting}/share-annotations', [\App\Http\Controllers\Instructor\ClassroomController::class, 'shareAnnotations'])->name('classroom.share-annotations');
        Route::post('/classroom/room/{meeting}/end', [\App\Http\Controllers\Instructor\ClassroomController::class, 'end'])->name('classroom.end');
        Route::post('/classroom/room/{meeting}/heartbeat', [\App\Http\Controllers\Instructor\ClassroomController::class, 'heartbeat'])->name('classroom.heartbeat');
        Route::post('/classroom/room/{meeting}/leave-presence', [\App\Http\Controllers\Instructor\ClassroomController::class, 'leavePresence'])->name('classroom.leave-presence');
        Route::post('/classroom/{meeting}/recording/upload', [\App\Http\Controllers\Instructor\ClassroomController::class, 'uploadRecording'])->name('classroom.recording.upload');
        Route::post('/classroom/{meeting}/recording/presign', [\App\Http\Controllers\Instructor\ClassroomController::class, 'presignRecordingUpload'])->name('classroom.recording.presign');
        Route::post('/classroom/{meeting}/recording/complete', [\App\Http\Controllers\Instructor\ClassroomController::class, 'completeDirectRecordingUpload'])->name('classroom.recording.complete');
        Route::post('/classroom/{meeting}/recording-audio/presign', [\App\Http\Controllers\Instructor\ClassroomController::class, 'presignAudioUpload'])->name('classroom.recording-audio.presign');
        Route::post('/classroom/{meeting}/recording-audio/upload', [\App\Http\Controllers\Instructor\ClassroomController::class, 'uploadAudioRecording'])->name('classroom.recording-audio.upload');
        Route::post('/classroom/{meeting}/recording-audio/complete', [\App\Http\Controllers\Instructor\ClassroomController::class, 'completeDirectAudioUpload'])->name('classroom.recording-audio.complete');
        Route::post('/classroom/{meeting}/ai-report', [\App\Http\Controllers\Instructor\ClassroomController::class, 'generateAiReport'])->name('classroom.ai-report');

        Route::middleware('instructor.portal:courses')->group(function () {
        Route::resource('courses', \App\Http\Controllers\Instructor\CourseController::class)->only(['index', 'show']);
        Route::get('courses/{course}/curriculum', [\App\Http\Controllers\Instructor\CurriculumController::class, 'index'])->name('courses.curriculum');
        Route::post('courses/{course}/curriculum/exams', [\App\Http\Controllers\Instructor\CurriculumController::class, 'storeExamFromCurriculum'])->name('courses.curriculum.exams.store');
        Route::post('courses/{course}/curriculum/assignments', [\App\Http\Controllers\Instructor\CurriculumController::class, 'storeAssignmentFromCurriculum'])->name('courses.curriculum.assignments.store');
        Route::post('courses/{course}/sections', [\App\Http\Controllers\Instructor\CurriculumController::class, 'storeSection'])->name('courses.sections.store');
        Route::put('sections/{section}', [\App\Http\Controllers\Instructor\CurriculumController::class, 'updateSection'])->name('sections.update');
        Route::delete('sections/{section}', [\App\Http\Controllers\Instructor\CurriculumController::class, 'destroySection'])->name('sections.destroy');
        Route::post('sections/{section}/items', [\App\Http\Controllers\Instructor\CurriculumController::class, 'addItem'])->name('sections.items.store');
        Route::delete('curriculum-items/{item}', [\App\Http\Controllers\Instructor\CurriculumController::class, 'removeItem'])->name('curriculum-items.destroy');
        Route::post('curriculum-items/{item}/move', [\App\Http\Controllers\Instructor\CurriculumController::class, 'moveItem'])->name('curriculum-items.move');
        Route::post('courses/{course}/sections/order', [\App\Http\Controllers\Instructor\CurriculumController::class, 'updateSectionsOrder'])->name('courses.sections.order');
        Route::post('sections/{section}/items/order', [\App\Http\Controllers\Instructor\CurriculumController::class, 'updateItemsOrder'])->name('sections.items.order');
        Route::get('lectures/{lecture}/video-questions', [\App\Http\Controllers\Instructor\LectureVideoQuestionController::class, 'index'])->name('lectures.video-questions.index');
        Route::post('lectures/{lecture}/video-questions', [\App\Http\Controllers\Instructor\LectureVideoQuestionController::class, 'store'])->name('lectures.video-questions.store');
        Route::delete('lectures/{lecture}/video-questions/{videoQuestion}', [\App\Http\Controllers\Instructor\LectureVideoQuestionController::class, 'destroy'])->name('lectures.video-questions.destroy');

        // تم إلغاء نظام الدروس — الاعتماد على المحاضرات فقط (إعادة توجيه الروابط القديمة)
        Route::prefix('courses/{course}/lessons')->name('courses.lessons.')->group(function () {
            Route::get('/', fn ($course) => redirect()->route('instructor.courses.curriculum', $course))->name('index');
            Route::get('/create', fn ($course) => redirect()->route('instructor.lectures.index'))->name('create');
            Route::post('/', fn ($course) => redirect()->route('instructor.courses.curriculum', $course)->with('info', 'تم إلغاء نظام الدروس؛ استخدم المحاضرات.'))->name('store');
            Route::get('/{lesson}', fn ($course) => redirect()->route('instructor.lectures.index'))->name('show');
            Route::get('/{lesson}/edit', fn ($course) => redirect()->route('instructor.lectures.index'))->name('edit');
            Route::put('/{lesson}', fn ($course) => redirect()->route('instructor.courses.curriculum', $course))->name('update');
            Route::delete('/{lesson}', fn ($course) => redirect()->route('instructor.courses.curriculum', $course))->name('destroy');
            Route::post('/{lesson}/toggle-status', fn ($course) => redirect()->route('instructor.courses.curriculum', $course))->name('toggle-status');
            Route::post('/reorder', fn ($course) => redirect()->route('instructor.courses.curriculum', $course))->name('reorder');
        });

        Route::get('/api/courses/{course}/lessons-list', fn ($course) => response()->json([]));

        // API لدروس الكورس للمدرب
        Route::resource('lectures', \App\Http\Controllers\Instructor\LectureController::class);
        Route::post('/lectures/{lecture}/sync-teams-attendance', [\App\Http\Controllers\Instructor\LectureController::class, 'syncTeamsAttendance'])->name('lectures.sync-teams-attendance');
        Route::post('/lectures/{lecture}/update-attendance', [\App\Http\Controllers\Instructor\LectureController::class, 'updateAttendance'])->name('lectures.update-attendance');

        // المسار التعليمي ملغى — التوجيه إلى لوحة المدرب
        Route::get('/learning-path', function () {
            return redirect()->route('dashboard', [], 302);
        })->name('learning-path.index');
        Route::get('/learning-path/{slug}', function () {
            return redirect()->route('dashboard', [], 302);
        })->name('learning-path.show');
        Route::post('/lectures/{lecture}/update-status', [\App\Http\Controllers\Instructor\LectureController::class, 'updateStatus'])->name('lectures.update-status');
        Route::resource('assignments', \App\Http\Controllers\Instructor\AssignmentController::class);
        Route::get('/assignments/{assignment}/submissions', [\App\Http\Controllers\Instructor\AssignmentController::class, 'submissions'])->name('assignments.submissions');
        Route::post('/assignments/{assignment}/grade/{submission}', [\App\Http\Controllers\Instructor\AssignmentController::class, 'grade'])->name('assignments.grade');
        Route::resource('exams', \App\Http\Controllers\Instructor\ExamController::class);
        Route::get('exams/{exam}/questions', [\App\Http\Controllers\Instructor\ExamQuestionController::class, 'manage'])->name('exams.questions.manage');
        Route::post('exams/{exam}/questions/from-bank', [\App\Http\Controllers\Instructor\ExamQuestionController::class, 'addFromBank'])->name('exams.questions.add-from-bank');
        Route::post('exams/{exam}/questions/new', [\App\Http\Controllers\Instructor\ExamQuestionController::class, 'createNew'])->name('exams.questions.create-new');
        Route::delete('exams/{exam}/questions/{question}', [\App\Http\Controllers\Instructor\ExamQuestionController::class, 'remove'])->name('exams.questions.remove');
        Route::post('exams/{exam}/questions/reorder', [\App\Http\Controllers\Instructor\ExamQuestionController::class, 'reorder'])->name('exams.questions.reorder');

        // بنك الأسئلة
        Route::resource('question-banks', \App\Http\Controllers\Instructor\QuestionBankController::class);
        Route::post('question-banks/{questionBank}/questions', [\App\Http\Controllers\Instructor\QuestionController::class, 'store'])->name('question-banks.questions.store');
        Route::get('question-banks/{questionBank}/questions/create', [\App\Http\Controllers\Instructor\QuestionController::class, 'create'])->name('question-banks.questions.create');
        Route::resource('questions', \App\Http\Controllers\Instructor\QuestionController::class)->except(['create', 'store']);
        Route::get('/attendance', [\App\Http\Controllers\Instructor\AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/lecture/{lecture}', [\App\Http\Controllers\Instructor\AttendanceController::class, 'showLecture'])->name('attendance.lecture');
        Route::resource('tasks', \App\Http\Controllers\Instructor\TaskController::class);
        Route::get('/tasks/lectures', [\App\Http\Controllers\Instructor\TaskController::class, 'getLectures'])->name('tasks.lectures');
        Route::post('/tasks/{task}/deliverables', [\App\Http\Controllers\Instructor\TaskController::class, 'submitDeliverable'])->name('tasks.submit-deliverable');
        Route::put('/tasks/{task}/progress', [\App\Http\Controllers\Instructor\TaskController::class, 'updateProgress'])->name('tasks.update-progress');

        // تقديم طلبات للإدارة
        Route::prefix('management-requests')->name('management-requests.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Instructor\ManagementRequestController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Instructor\ManagementRequestController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Instructor\ManagementRequestController::class, 'store'])->name('store');
            Route::get('/{managementRequest}', [\App\Http\Controllers\Instructor\ManagementRequestController::class, 'show'])->name('show');
        });

        // ===== البث المباشر (Instructor) =====
        Route::prefix('live-sessions')->name('live-sessions.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'store'])->name('store');
            Route::post('/from-section/{section}', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'startFromSection'])->name('start-from-section');
            Route::get('/{liveSession}', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'show'])->name('show');
            Route::post('/{liveSession}/start', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'start'])->name('start');
            Route::get('/{liveSession}/room', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'room'])->name('room');
            Route::post('/{liveSession}/student-whiteboard', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'updateStudentWhiteboard'])->name('student-whiteboard');
            Route::get('/{liveSession}/share-annotations', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'shareAnnotations'])->name('share-annotations');
            Route::post('/{liveSession}/audio/presign', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'presignAudioUpload'])->name('audio.presign');
            Route::post('/{liveSession}/audio/complete', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'completeAudioUpload'])->name('audio.complete');
            Route::post('/{liveSession}/ai-report', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'generateAiReport'])->name('ai-report');
            Route::post('/{liveSession}/end', [\App\Http\Controllers\Instructor\LiveSessionController::class, 'end'])->name('end');
        });
        }); // نهاية instructor.portal:courses

        // بروفايل المدرب
        Route::get('/profile', [\App\Http\Controllers\Instructor\ProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [\App\Http\Controllers\Instructor\ProfileController::class, 'update'])->name('profile.update');

        Route::get('/notifications', [\App\Http\Controllers\Instructor\NotificationController::class, 'index'])->name('notifications');
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\Instructor\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::get('/notifications/{notification}/go', [\App\Http\Controllers\Instructor\NotificationController::class, 'go'])->name('notifications.go');
        Route::get('/notifications/{notification}', [\App\Http\Controllers\Instructor\NotificationController::class, 'show'])->name('notifications.show');
        Route::post('/notifications/{notification}/mark-read', [\App\Http\Controllers\Instructor\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::delete('/notifications/{notification}', [\App\Http\Controllers\Instructor\NotificationController::class, 'destroy'])->name('notifications.destroy');

        // التسويق الشخصي (البراندينغ) — ملف تعريفي للمدرب للمراجعة والنشر
        Route::get('/personal-branding', [\App\Http\Controllers\Instructor\PersonalBrandingController::class, 'edit'])->name('personal-branding.edit');
        Route::put('/personal-branding', [\App\Http\Controllers\Instructor\PersonalBrandingController::class, 'update'])->name('personal-branding.update');
        Route::post('/personal-branding/submit', [\App\Http\Controllers\Instructor\PersonalBrandingController::class, 'submit'])->name('personal-branding.submit');

        // نظام الاتفاقيات للمدرب
        Route::prefix('agreements')->name('agreements.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Instructor\AgreementController::class, 'index'])->name('index');
            Route::get('/{agreement}/export-activations', [\App\Http\Controllers\Instructor\AgreementController::class, 'exportActivations'])->name('export-activations');
            Route::get('/{agreement}', [\App\Http\Controllers\Instructor\AgreementController::class, 'show'])->name('show');
        });

        // حساب التحويل (بيانات استلام المبالغ)
        Route::get('/transfer-account', [\App\Http\Controllers\Instructor\TransferAccountController::class, 'index'])->name('transfer-account.index');
        Route::post('/transfer-account', [\App\Http\Controllers\Instructor\TransferAccountController::class, 'store'])->name('transfer-account.store');

        // طلبات السحب للمدرب
        Route::prefix('withdrawals')->name('withdrawals.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Instructor\WithdrawalRequestController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Instructor\WithdrawalRequestController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Instructor\WithdrawalRequestController::class, 'store'])->name('store');
            Route::get('/{withdrawal}', [\App\Http\Controllers\Instructor\WithdrawalRequestController::class, 'show'])->name('show');
            Route::post('/{withdrawal}/cancel', [\App\Http\Controllers\Instructor\WithdrawalRequestController::class, 'cancel'])->name('cancel');
        });

    }); // نهاية مسارات instructor.*
}); // نهاية مجموعة auth dashboard
