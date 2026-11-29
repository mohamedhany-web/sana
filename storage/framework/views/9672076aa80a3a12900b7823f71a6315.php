<?php $__env->startSection('title', __('تفاصيل الحصة')); ?>
<?php $__env->startSection('header', __('تفاصيل الحصة')); ?>

<?php echo $__env->make('student.tutor-lessons.partials.dashboard-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $brandBlue = config('brand.colors.blue');
    $brandPurple = config('brand.colors.purple');
    $instructor = $booking->instructor;
    $profile = $instructor?->instructorProfile;
    $sessionLabels = \App\Models\StudentLearningProfile::sessionTypeLabels();
    $sessionLabel = $sessionLabels[$booking->session_type] ?? null;
    $myRating = $booking->ratings->firstWhere('rater_id', auth()->id());
    $teacherEvaluation = $booking->instructorEvaluation();
    $lessonRecording = $lessonRecording ?? null;
    $canJoin = $booking->isLiveJoinable() && $booking->liveJoinUrl();
    $badgeClass = match ($booking->status) {
        'confirmed' => 'sd-badge-confirmed',
        'in_progress' => 'sd-badge-live',
        'completed' => 'sd-badge-done',
        'cancelled' => 'sd-badge-off',
        default => 'sd-badge-pending',
    };
    $statusHint = match ($booking->status) {
        'pending' => 'بانتظار تأكيد المعلم لموعد الحصة.',
        'confirmed' => 'الحصة مؤكدة. ادخل الغرفة في الموعد المحدد.',
        'in_progress' => 'الحصة شغّالة الآن. يمكنك الدخول أو إعادة الدخول.',
        'completed' => 'انتهت الحصة. يمكنك تقييم المعلم ومشاهدة التسجيل إن وُجد.',
        'cancelled' => 'تم إلغاء هذا الحجز.',
        default => 'تابع حالة حصتك من هنا.',
    };
?>

<div class="sd-page space-y-6 pb-8 w-full">
    <div class="sd-hero">
        <div class="sd-hero-main relative z-[1]">
            <div class="flex flex-col lg:flex-row lg:items-center gap-5">
                <div class="sd-teacher-card__avatar !w-16 !h-16 !text-xl flex-shrink-0">
                    <?php if($profile?->photo_url): ?>
                        <img src="<?php echo e($profile->photo_url); ?>" alt="">
                    <?php else: ?>
                        <?php echo e(mb_substr($instructor?->name ?? '?', 0, 1)); ?>

                    <?php endif; ?>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold sd-tag mb-2"><?php echo e(__('حجز #')); ?><?php echo e($booking->code); ?></p>
                    <h1 class="font-heading text-2xl sm:text-3xl font-black text-slate-800 leading-tight m-0">
 <?php echo e(__('حصة مع')); ?> <?php echo e($instructor?->name ?? __('المعلم')); ?>

                    </h1>
                    <p class="text-slate-600 text-sm mt-2 flex flex-wrap items-center gap-2">
                        <span class="sd-badge <?php echo e($badgeClass); ?>"><?php echo e($booking->statusLabel()); ?></span>
                        <?php if($booking->subject): ?>
                            <span class="sd-pill"><?php echo e($booking->subject->name); ?></span>
                        <?php endif; ?>
                        <?php if($booking->is_trial): ?>
                            <span class="sd-pill"><?php echo e(__('حصة تجريبية')); ?></span>
                        <?php endif; ?>
                    </p>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <a href="<?php echo e(route('student.tutor-lessons.bookings.index')); ?>" class="sd-btn-outline">
                            <i class="fas fa-arrow-right text-xs"></i>
                            كل الحصص
                        </a>
                        <a href="<?php echo e(route('student.tutor-lessons.hub')); ?>" class="sd-btn-outline">
                            <i class="fas fa-home text-xs"></i>
                            الرئيسية
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="sd-motivation">
            <span class="w-11 h-11 rounded-xl bg-white/20 flex items-center justify-center text-xl">
                <i class="fas <?php echo e($canJoin ? 'fa-video' : 'fa-chalkboard-user'); ?>"></i>
            </span>
            <p class="font-bold text-sm leading-relaxed"><?php echo e($statusHint); ?></p>
            <?php if($canJoin): ?>
                <a href="<?php echo e($booking->liveJoinUrl()); ?>" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white text-sm font-black px-4 py-2.5 no-underline" style="color: <?php echo e($brandPurple); ?>">
                    <i class="fas fa-video text-xs"></i>
                    <?php echo e($booking->liveJoinLabel()); ?>

                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="sd-alert sd-alert-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="sd-alert sd-alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php if(session('info')): ?>
        <div class="sd-alert sd-alert-info"><i class="fas fa-info-circle"></i> <?php echo e(session('info')); ?></div>
    <?php endif; ?>

    <div>
        <h2 class="text-sm font-bold text-slate-700 mb-3"><?php echo e(__('ملخص الحصة')); ?></h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="sd-kpi">
                <div class="flex items-start justify-between gap-2 mb-3">
                    <span class="sd-kpi-icon" style="background:linear-gradient(135deg,<?php echo e($brandBlue); ?>,#2563eb)"><i class="fas fa-calendar-day"></i></span>
                </div>
                <p class="text-sm font-black text-slate-800 leading-snug"><?php echo e(display_datetime($booking->scheduled_at)); ?></p>
                <p class="text-xs font-bold text-slate-600 mt-0.5"><?php echo e(__('موعد الحصة')); ?></p>
            </div>
            <div class="sd-kpi">
                <div class="flex items-start justify-between gap-2 mb-3">
                    <span class="sd-kpi-icon" style="background:linear-gradient(135deg,#f59e0b,#ea580c)"><i class="fas fa-hourglass-half"></i></span>
                </div>
                <p class="text-2xl font-black text-slate-800 tabular-nums"><?php echo e((int) ($booking->duration_minutes ?: 60)); ?></p>
                <p class="text-xs font-bold text-slate-600 mt-0.5"><?php echo e(__('مدة الحصة (دقيقة)')); ?></p>
            </div>
            <div class="sd-kpi">
                <div class="flex items-start justify-between gap-2 mb-3">
                    <span class="sd-kpi-icon" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="fas fa-clock"></i></span>
                </div>
                <p class="text-2xl font-black text-slate-800 tabular-nums">
                    <?php if((int) $booking->billable_minutes > 0): ?>
                        <?php echo e((int) $booking->billable_minutes); ?>

                    <?php else: ?>
                        <?php echo e((int) ($booking->billable_seconds ?? 0)); ?>

                    <?php endif; ?>
                </p>
                <p class="text-xs font-bold text-slate-600 mt-0.5"><?php echo e((int) $booking->billable_minutes > 0 ? __('دقائق اللايف مع المعلم') : __('ثواني اللايف مع المعلم')); ?></p>
            </div>
            <div class="sd-kpi">
                <div class="flex items-start justify-between gap-2 mb-3">
                    <span class="sd-kpi-icon" style="background:linear-gradient(135deg,<?php echo e($brandPurple); ?>,#6d28d9)"><i class="fas fa-user-check"></i></span>
                </div>
                <p class="text-base font-black text-slate-800 leading-snug"><?php echo e($booking->statusLabel()); ?></p>
                <p class="text-xs font-bold text-slate-600 mt-0.5"><?php echo e(__('حالة الحجز')); ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-6">
            <div class="sd-panel">
                <div class="sd-panel-head">
                    <h2 class="font-heading font-bold text-slate-800 m-0"><?php echo e(__('بيانات الحجز')); ?></h2>
                    <span class="sd-badge <?php echo e($badgeClass); ?>"><?php echo e($booking->statusLabel()); ?></span>
                </div>
                <div class="sd-panel-body">
                    <div class="sd-detail-row">
                        <span><?php echo e(__('المعلم')); ?></span>
                        <strong><?php echo e($instructor?->name ?? '—'); ?></strong>
                    </div>
                    <div class="sd-detail-row">
                        <span><?php echo e(__('رقم الحجز')); ?></span>
                        <strong class="font-mono tracking-wide"><?php echo e($booking->code); ?></strong>
                    </div>
                    <div class="sd-detail-row">
                        <span><?php echo e(__('الموعد')); ?></span>
                        <strong><?php echo e(display_datetime($booking->scheduled_at)); ?></strong>
                    </div>
                    <?php if($booking->subject): ?>
                        <div class="sd-detail-row">
                            <span><?php echo e(__('المادة')); ?></span>
                            <strong><?php echo e($booking->subject->name); ?></strong>
                        </div>
                    <?php endif; ?>
                    <?php if($sessionLabel): ?>
                        <div class="sd-detail-row">
                            <span><?php echo e(__('نوع الحصة')); ?></span>
                            <strong><?php echo e($sessionLabel); ?></strong>
                        </div>
                    <?php endif; ?>
                    <div class="sd-detail-row">
                        <span><?php echo e(__('المدة المخططة')); ?></span>
                        <strong><?php echo e((int) ($booking->duration_minutes ?: 60)); ?> دقيقة</strong>
                    </div>
                    <?php if((int) $booking->billable_minutes > 0 || (int) ($booking->billable_seconds ?? 0) > 0): ?>
                        <div class="sd-detail-row">
                            <span><?php echo e(__('وقت الحضور المشترك')); ?></span>
                            <strong>
                                <?php if((int) $booking->billable_minutes > 0): ?>
                                    <?php echo e((int) $booking->billable_minutes); ?> دقيقة
                                <?php else: ?>
                                    <?php echo e((int) $booking->billable_seconds); ?> ثانية
                                <?php endif; ?>
                            </strong>
                        </div>
                    <?php endif; ?>
                    <?php if($booking->student_notes): ?>
                        <div class="pt-3">
                            <p class="text-xs font-bold text-slate-500 mb-2 m-0"><?php echo e(__('ملاحظاتك')); ?></p>
                            <p class="text-sm text-slate-700 bg-slate-50 border border-slate-100 rounded-xl p-3 m-0 whitespace-pre-line"><?php echo e($booking->student_notes); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if($booking->status === 'completed' && ($teacherEvaluation || $myRating)): ?>
                <div class="sd-panel">
                    <div class="sd-panel-head">
                        <h2 class="font-heading font-bold text-slate-800 m-0"><?php echo e(__('التقييم')); ?></h2>
                    </div>
                    <div class="sd-panel-body space-y-4">
                        <?php if($teacherEvaluation): ?>
                            <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                                <p class="text-sm font-black text-emerald-900 m-0 mb-2"><?php echo e(__('تقييم المعلم للحصة')); ?></p>
                                <div class="flex flex-wrap gap-4 text-sm">
                                    <span><?php echo e(__('الطالب:')); ?> <strong><?php echo e((int) $teacherEvaluation->rating); ?>★</strong></span>
                                    <span><?php echo e(__('الحصة:')); ?> <strong><?php echo e((int) ($teacherEvaluation->lesson_rating ?? $teacherEvaluation->rating)); ?>★</strong></span>
                                </div>
                                <?php if($teacherEvaluation->comment): ?>
                                    <p class="text-sm text-slate-700 mt-2 mb-0 whitespace-pre-line"><?php echo e($teacherEvaluation->comment); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if($myRating): ?>
                            <div class="rounded-xl border border-violet-100 bg-violet-50/70 p-4">
                                <p class="text-sm font-black text-violet-900 m-0 mb-2"><?php echo e(__('تقييمك للمعلم')); ?></p>
                                <p class="text-sm m-0"><strong><?php echo e((int) $myRating->rating); ?>★</strong></p>
                                <?php if($myRating->comment): ?>
                                    <p class="text-sm text-slate-700 mt-2 mb-0 whitespace-pre-line"><?php echo e($myRating->comment); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="space-y-6">
            <div class="sd-panel">
                <div class="sd-panel-head">
                    <h2 class="font-heading font-bold text-slate-800 m-0"><?php echo e(__('إجراءات الحصة')); ?></h2>
                </div>
                <div class="sd-panel-body space-y-3">
                    <?php if($canJoin): ?>
                        <a href="<?php echo e($booking->liveJoinUrl()); ?>" class="sd-btn-primary w-full">
                            <i class="fas fa-video"></i>
                            <?php echo e($booking->liveJoinLabel()); ?>

                        </a>
                        <?php if($booking->status === 'in_progress'): ?>
                            <p class="text-xs text-slate-500 m-0 leading-relaxed"><?php echo e(__('tutor.rejoin_lesson_hint')); ?></p>
                        <?php endif; ?>
                    <?php elseif(in_array($booking->status, ['confirmed', 'in_progress'], true) && ! $booking->classroomMeeting): ?>
                        <p class="text-sm text-slate-500 m-0"><?php echo e(__('غرفة الحصة لم تُفتح بعد. ستظهر هنا عند تأكيد المعلم.')); ?></p>
                    <?php endif; ?>

                    <?php if($booking->status === 'pending'): ?>
                        <form method="post" action="<?php echo e(route('student.tutor-lessons.bookings.cancel', $booking)); ?>" onsubmit="return confirm(<?php echo json_encode(__('إلغاء هذا الحجز؟'), 15, 512) ?>);">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="sd-btn-outline w-full justify-center text-rose-600 border-rose-200 hover:border-rose-400">
                                <i class="fas fa-times"></i>
                                إلغاء الحجز
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if($booking->status === 'completed'): ?>
                        <?php if($myRating): ?>
                            <a href="<?php echo e(route('student.tutor-lessons.bookings.rate', $booking)); ?>" class="sd-btn-outline w-full">
                                <i class="fas fa-star"></i>
                                تعديل تقييمك
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('student.tutor-lessons.bookings.rate', $booking)); ?>" class="sd-btn-primary w-full">
                                <i class="fas fa-star"></i>
                                <?php echo e(__('tutor.rate_lesson')); ?>

                            </a>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if($lessonRecording): ?>
                        <?php if($lessonRecording->isReady()): ?>
                            <a href="<?php echo e(route('student.live-recordings.lesson', $lessonRecording)); ?>" class="sd-btn-outline w-full justify-center">
                                <i class="fas fa-play-circle"></i>
                                مشاهدة التسجيل
                            </a>
                        <?php else: ?>
                            <div class="rounded-xl border border-amber-100 bg-amber-50 text-amber-900 text-xs font-bold p-3">
                                جاري تجهيز تسجيل الحصة… حدّث الصفحة بعد قليل.
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <a href="<?php echo e(route('student.tutor-lessons.teachers')); ?>" class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 hover:border-purple-200 hover:bg-purple-50/50 transition no-underline text-inherit">
                        <span class="sd-kpi-icon !w-10 !h-10 text-sm" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="fas fa-calendar-plus"></i></span>
                        <span class="text-sm font-bold text-slate-700"><?php echo e(__('حجز حصة جديدة')); ?></span>
                    </a>
                </div>
            </div>

            <div class="sd-panel">
                <div class="sd-panel-head">
                    <h2 class="font-heading font-bold text-slate-800 m-0"><?php echo e(__('المعلم')); ?></h2>
                </div>
                <div class="sd-panel-body">
                    <div class="flex items-center gap-3">
                        <div class="sd-teacher-card__avatar">
                            <?php if($profile?->photo_url): ?>
                                <img src="<?php echo e($profile->photo_url); ?>" alt="">
                            <?php else: ?>
                                <?php echo e(mb_substr($instructor?->name ?? '?', 0, 1)); ?>

                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <p class="font-heading font-black text-slate-800 m-0 truncate"><?php echo e($instructor?->name); ?></p>
                            <?php if($profile?->headline): ?>
                                <p class="text-xs text-slate-500 mt-1 mb-0 line-clamp-2"><?php echo e($profile->headline); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/cityphone/Documents/math2go/resources/views/student/tutor-lessons/bookings/show.blade.php ENDPATH**/ ?>