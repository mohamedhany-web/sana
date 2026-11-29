<?php
    $focus = $focus ?? 'recorded'; // recorded | live
?>
<div class="rounded-2xl border border-slate-200 bg-slate-50/90 p-4 sm:p-5 mb-6">
    <div class="flex items-start gap-3 mb-3">
        <span class="w-10 h-10 rounded-xl bg-violet-100 text-violet-700 grid place-items-center shrink-0">
            <i class="fas fa-map"></i>
        </span>
        <div>
            <h3 class="font-black text-slate-900 text-sm sm:text-base m-0">خريطة المحتوى العام (مسجّل × لايف)</h3>
            <p class="text-xs sm:text-sm text-slate-600 m-0 mt-1 leading-6">
                صفحة <strong>/courses</strong> تعرض المسجّل فقط. صفحة <strong>/instructors</strong> تعرض الحجز اللايف (١:١ أو مجموعة).
            </p>
        </div>
    </div>
    <div class="grid md:grid-cols-2 gap-3">
        <div class="rounded-xl bg-white border <?php echo e($focus === 'recorded' ? 'border-sky-300 ring-2 ring-sky-100' : 'border-slate-200'); ?> p-3">
            <div class="font-bold text-slate-900 text-sm mb-1"><i class="fas fa-play text-sky-500 ml-1"></i> مسجّل → الزائر: /courses</div>
            <ul class="text-xs text-slate-600 space-y-1 list-disc list-inside m-0 leading-6">
                <li>الكورسات المتقدّمة (نشر/تمييز/سعر)</li>
                <li>تصنيفات الكورسات + المواد + السنوات</li>
                <li>محتوى الدروس داخل كل كورس</li>
            </ul>
            <?php if(Route::has('admin.catalog.recorded')): ?>
                <a href="<?php echo e(route('admin.catalog.recorded')); ?>" class="inline-flex mt-2 text-xs font-bold text-sky-700 hover:underline">قسم المسجّل (لوحة الإدارة)</a>
            <?php else: ?>
                <a href="<?php echo e(route('admin.advanced-courses.index')); ?>" class="inline-flex mt-2 text-xs font-bold text-sky-700 hover:underline">إدارة الكورسات المسجّلة</a>
            <?php endif; ?>
        </div>
        <div class="rounded-xl bg-white border <?php echo e($focus === 'live' ? 'border-pink-300 ring-2 ring-pink-100' : 'border-slate-200'); ?> p-3">
            <div class="font-bold text-slate-900 text-sm mb-1"><i class="fas fa-video text-pink-500 ml-1"></i> لايف → الزائر: /instructors</div>
            <ul class="text-xs text-slate-600 space-y-1 list-disc list-inside m-0 leading-6">
                <li>ملف المعلّم العام + تفعيل الحجز</li>
                <li>أنواع الجلسات: ١:١ / مجموعة صغيرة</li>
                <li>عروض المجموعات (group offers)</li>
            </ul>
            <div class="flex flex-wrap gap-3 mt-2">
                <?php if(Route::has('admin.catalog.live')): ?>
                    <a href="<?php echo e(route('admin.catalog.live')); ?>" class="text-xs font-bold text-pink-700 hover:underline">قسم اللايف (لوحة الإدارة)</a>
                <?php endif; ?>
                <?php if(Route::has('admin.personal-branding.index')): ?>
                    <a href="<?php echo e(route('admin.personal-branding.index')); ?>" class="text-xs font-bold text-pink-700 hover:underline">ملفات المعلّمين</a>
                <?php endif; ?>
                <?php if(Route::has('admin.tutor-lessons.group-offers.index')): ?>
                    <a href="<?php echo e(route('admin.tutor-lessons.group-offers.index')); ?>" class="text-xs font-bold text-pink-700 hover:underline">عروض المجموعات</a>
                <?php elseif(Route::has('admin.group-offers.index')): ?>
                    <a href="<?php echo e(route('admin.group-offers.index')); ?>" class="text-xs font-bold text-pink-700 hover:underline">عروض المجموعات</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /Users/cityphone/Documents/math2go/resources/views/admin/partials/catalog-path-map.blade.php ENDPATH**/ ?>