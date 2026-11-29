<?php
    $links = [
        ['route' => 'admin.tutor-lessons.index', 'label' => 'لوحة الرقابة', 'icon' => 'fa-chart-line'],
        ['route' => 'admin.tutor-lessons.book.create', 'label' => 'تسكين الطلاب', 'icon' => 'fa-user-check'],
        ['route' => 'admin.tutor-lessons.bookings', 'label' => 'كل الحجوزات', 'icon' => 'fa-calendar-check'],
        ['route' => 'admin.lesson-live-sessions.index', 'active' => 'admin.lesson-live-sessions.*', 'label' => 'جلسات البث المباشر للحصص', 'icon' => 'fa-user-secret'],
        ['route' => 'admin.tutor-lessons.group-offers.index', 'active' => 'admin.tutor-lessons.group-offers.*', 'label' => 'عروض المجموعات', 'icon' => 'fa-users-rectangle'],
        ['route' => 'admin.tutor-lessons.instructors', 'label' => 'المعلمون', 'icon' => 'fa-chalkboard-teacher'],
        ['route' => 'admin.tutor-lessons.assisted.index', 'label' => 'طلبات المساعدة', 'icon' => 'fa-hands-helping'],
        ['route' => 'admin.tutor-lessons.settings', 'label' => 'إعدادات الحصص', 'icon' => 'fa-cog'],
    ];
?>
<nav class="flex flex-wrap gap-2 mb-6">
    <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(! Route::has($link['route'])) continue; ?>
        <?php
            $activePattern = $link['active'] ?? ($link['route'].'.*');
            $isActive = request()->routeIs($link['route']) || request()->routeIs($activePattern)
                || ($link['route'] === 'admin.tutor-lessons.book.create' && request()->routeIs('admin.tutor-lessons.book.*'));
        ?>
        <a href="<?php echo e(route($link['route'])); ?>"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold border transition-colors <?php echo e($isActive ? 'bg-violet-600 text-white border-violet-600' : 'bg-white text-slate-700 border-slate-200 hover:border-violet-300'); ?>">
            <i class="fas <?php echo e($link['icon']); ?>"></i>
            <?php echo e($link['label']); ?>

        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>
<?php /**PATH /Users/cityphone/Documents/math2go/resources/views/admin/tutor-lessons/_nav.blade.php ENDPATH**/ ?>