<?php $__env->startSection('title', __('طلاب الكورس').' — '.$advancedCourse->title); ?>
<?php $__env->startSection('header', __('إدارة طلاب الكورس')); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <nav class="text-sm text-slate-500 flex flex-wrap items-center gap-2">
        <a href="<?php echo e(route('admin.catalog.recorded')); ?>" class="hover:text-sky-600 font-medium"><?php echo e(__('admin.catalog_recorded_hub')); ?></a>
        <i class="fas fa-chevron-left text-[10px] text-slate-300"></i>
        <a href="<?php echo e(route('admin.advanced-courses.index')); ?>" class="hover:text-sky-600 font-medium"><?php echo e(__('admin.courses_management')); ?></a>
        <i class="fas fa-chevron-left text-[10px] text-slate-300"></i>
        <a href="<?php echo e(route('admin.advanced-courses.show', $advancedCourse)); ?>" class="hover:text-sky-600 font-medium"><?php echo e($advancedCourse->title); ?></a>
        <i class="fas fa-chevron-left text-[10px] text-slate-300"></i>
        <span class="text-slate-800 font-semibold"><?php echo e(__('الطلاب')); ?></span>
    </nav>

    <?php if(session('success')): ?>
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center gap-2">
            <i class="fas fa-check-circle"></i><?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium flex items-center gap-2">
            <i class="fas fa-times-circle"></i><?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <section class="rounded-2xl bg-white border border-slate-200 shadow-lg overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-l from-sky-50 to-white border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-black text-slate-900 m-0"><?php echo e($advancedCourse->title); ?></h2>
                <p class="text-sm text-slate-600 mt-1 m-0"><?php echo e(__('تفعيل طالب في هذا الكورس المسجّل')); ?></p>
            </div>
            <a href="<?php echo e(route('admin.online-enrollments.create', ['advanced_course_id' => $advancedCourse->id])); ?>"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-600 text-white text-sm font-semibold hover:bg-sky-700">
                <i class="fas fa-user-plus"></i> <?php echo e(__('تسجيل من صفحة التسجيلات')); ?>

            </a>
        </div>

        <div class="p-6 grid lg:grid-cols-2 gap-6">
            <div>
                <h3 class="font-bold text-slate-900 mb-3"><?php echo e(__('إضافة طالب')); ?></h3>
                <?php if($availableStudents->isEmpty()): ?>
                    <p class="text-sm text-slate-500 m-0"><?php echo e(__('لا يوجد طلاب متاحون للإضافة، أو جميع الطلاب مسجّلون بالفعل.')); ?></p>
                <?php else: ?>
                    <form method="POST" action="<?php echo e(route('admin.advanced-courses.activate-student', $advancedCourse)); ?>" class="space-y-3">
                        <?php echo csrf_field(); ?>
                        <label class="block text-sm font-semibold text-slate-700"><?php echo e(__('اختر الطالب')); ?></label>
                        <select name="user_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            <option value=""><?php echo e(__('— اختر —')); ?></option>
                            <?php $__currentLoopData = $availableStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($student->id); ?>"><?php echo e($student->name); ?> <?php if($student->email): ?> (<?php echo e($student->email); ?>) <?php endif; ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">
                            <i class="fas fa-check"></i> <?php echo e(__('تفعيل في الكورس')); ?>

                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <div>
                <h3 class="font-bold text-slate-900 mb-3"><?php echo e(__('الطلاب المسجّلون')); ?> (<?php echo e($advancedCourse->enrollments->count()); ?>)</h3>
                <?php if($advancedCourse->enrollments->isEmpty()): ?>
                    <p class="text-sm text-slate-500 m-0"><?php echo e(__('لا يوجد طلاب مسجّلون بعد.')); ?></p>
                <?php else: ?>
                    <ul class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden m-0">
                        <?php $__currentLoopData = $advancedCourse->enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="px-4 py-3 flex items-center justify-between gap-3 bg-white">
                                <div>
                                    <p class="text-sm font-bold text-slate-900 m-0"><?php echo e($enrollment->student->name ?? '—'); ?></p>
                                    <p class="text-xs text-slate-500 m-0"><?php echo e($enrollment->status_text ?? $enrollment->status); ?> · <?php echo e(optional($enrollment->enrolled_at)->format('Y-m-d')); ?></p>
                                </div>
                                <?php if(Route::has('admin.online-enrollments.show')): ?>
                                    <a href="<?php echo e(route('admin.online-enrollments.show', $enrollment)); ?>" class="text-xs font-bold text-sky-700 hover:underline"><?php echo e(__('عرض')); ?></a>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/cityphone/Documents/math2go/resources/views/admin/advanced-courses/students.blade.php ENDPATH**/ ?>