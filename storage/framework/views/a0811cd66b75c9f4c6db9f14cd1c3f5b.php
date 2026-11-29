<?php $__env->startSection('title', __('حجوزات الحصص')); ?>
<?php $__env->startSection('header', __('حجوزات الحصص')); ?>
<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <?php echo $__env->make('admin.tutor-lessons._nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if(session('success')): ?>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 text-sm font-bold"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="get" class="flex flex-wrap gap-2 items-end">
            <div>
                <label class="text-xs font-bold text-slate-600">الحالة</label>
                <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">الكل</option>
                    <?php $__currentLoopData = ['pending','confirmed','in_progress','completed','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s); ?>" <?php if(request('status') === $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <label class="inline-flex items-center gap-2 text-sm pb-2">
                <input type="checkbox" name="admin_only" value="1" <?php if(request()->boolean('admin_only')): echo 'checked'; endif; ?> class="rounded text-violet-600">
                حجوزات الإدارة فقط
            </label>
            <?php if(request('group')): ?>
                <input type="hidden" name="group" value="<?php echo e(request('group')); ?>">
            <?php endif; ?>
            <button class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm font-bold">تصفية</button>
        </form>
        <a href="<?php echo e(route('admin.tutor-lessons.book.create')); ?>"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-violet-600 text-white text-sm font-bold hover:bg-violet-700">
            <i class="fas fa-calendar-plus"></i> حجز جديد
        </a>
    </div>

    <?php if(request('group')): ?>
        <div class="rounded-xl border border-violet-200 bg-violet-50 px-4 py-3 text-sm text-violet-900">
            عرض مجموعة مرتبطة:
            <code class="font-mono text-xs"><?php echo e(request('group')); ?></code>
            <a href="<?php echo e(route('admin.tutor-lessons.bookings')); ?>" class="underline mr-2">إلغاء التصفية</a>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border overflow-hidden shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-slate-50"><tr>
                <th class="p-3 text-right">الرمز</th>
                <th class="p-3 text-right">طالب</th>
                <th class="p-3 text-right">معلم</th>
                <th class="p-3">موعد</th>
                <th class="p-3">النوع</th>
                <th class="p-3">حالة</th>
            </tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-t">
                    <td class="p-3">
                        <a href="<?php echo e(route('admin.tutor-lessons.bookings.show', $b)); ?>" class="text-violet-600 font-mono"><?php echo e($b->code); ?></a>
                        <?php if($b->group_session_key): ?>
                            <a href="<?php echo e(route('admin.tutor-lessons.bookings', ['group' => $b->group_session_key])); ?>"
                               class="block text-[10px] text-slate-400 mt-0.5 hover:text-violet-600">مجموعة</a>
                        <?php endif; ?>
                    </td>
                    <td class="p-3"><?php echo e($b->student?->name); ?></td>
                    <td class="p-3"><?php echo e($b->instructor?->name); ?></td>
                    <td class="p-3"><?php echo e(display_datetime($b->scheduled_at)); ?></td>
                    <td class="p-3"><?php echo e($b->session_type === 'small_group' ? 'مجموعة' : 'فردي'); ?></td>
                    <td class="p-3"><?php echo e($b->statusLabel()); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="p-8 text-center text-slate-400">لا توجد حجوزات.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        <div class="p-4"><?php echo e($bookings->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/cityphone/Documents/math2go/resources/views/admin/tutor-lessons/bookings.blade.php ENDPATH**/ ?>