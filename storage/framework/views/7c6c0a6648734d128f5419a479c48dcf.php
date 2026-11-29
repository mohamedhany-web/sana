<?php
    $studentPlans = $studentPlans ?? \App\Services\StudentSubscriptionPlansService::getPlans();
    $cycleLabels = \App\Models\Subscription::billingCycleLabels();
?>
<section class="rounded-2xl bg-white border border-slate-200 shadow-lg overflow-hidden mt-0" id="student-plans-form-section">
    <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-l from-violet-50 to-white">
        <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
            <i class="fas fa-layer-group text-violet-500"></i>
            قوالب باقات اشتراك الطلاب
        </h3>
        <p class="text-xs text-slate-600 mt-1">تظهر في صفحة «إضافة اشتراك» وعند شراء ساعات الحصص من لوحة الطالب. الساعات تُضاف لرصيد الطالب بعد الموافقة.</p>
    </div>

    <form method="post" action="<?php echo e(route('admin.tutor-lessons.student-plans.update')); ?>" class="p-6 space-y-6" data-turbo="false">
        <?php echo csrf_field(); ?>
        <?php if(!empty($plansFormRedirect)): ?>
            <input type="hidden" name="redirect_to" value="<?php echo e($plansFormRedirect); ?>">
        <?php endif; ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <?php $__currentLoopData = $studentPlans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $planKey => $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div id="plan-edit-<?php echo e($planKey); ?>" class="rounded-xl border border-slate-200 p-4 space-y-3 bg-slate-50/40 scroll-mt-24">
                    <p class="text-xs font-bold text-violet-700 uppercase tracking-wide"><?php echo e($planKey); ?></p>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">اسم الباقة</label>
                        <input type="text" name="plans[<?php echo e($planKey); ?>][label]" required maxlength="120"
                               value="<?php echo e(old("plans.{$planKey}.label", $plan['label'] ?? '')); ?>"
                               class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">السعر (ر.س)</label>
                            <input type="number" name="plans[<?php echo e($planKey); ?>][price]" min="0" step="0.01"
                                   value="<?php echo e(old("plans.{$planKey}.price", $plan['price'] ?? 0)); ?>"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                            <p class="text-[10px] text-slate-500 mt-1">اترك 0 لعرض «تواصل لمعرفة السعر» في صفحة الأسعار.</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">ساعات الحصص</label>
                            <input type="number" name="plans[<?php echo e($planKey); ?>][limits][tutor_lesson_hours]" min="0" max="10000" required
                                   value="<?php echo e(old("plans.{$planKey}.limits.tutor_lesson_hours", $plan['limits']['tutor_lesson_hours'] ?? 0)); ?>"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                        </div>
                    </div>
                    <div class="rounded-lg border border-emerald-100 bg-emerald-50/50 p-3 space-y-2">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700">
                            <input type="hidden" name="plans[<?php echo e($planKey); ?>][student_buyable]" value="0">
                            <input type="checkbox" name="plans[<?php echo e($planKey); ?>][student_buyable]" value="1"
                                   <?php if(filter_var(old("plans.{$planKey}.student_buyable", $plan['student_buyable'] ?? true), FILTER_VALIDATE_BOOLEAN)): echo 'checked'; endif; ?>>
                            متاحة لشراء الساعات من لوحة الطالب
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700">
                            <input type="hidden" name="plans[<?php echo e($planKey); ?>][contact_for_pricing]" value="0">
                            <input type="checkbox" name="plans[<?php echo e($planKey); ?>][contact_for_pricing]" value="1"
                                   <?php if(filter_var(old("plans.{$planKey}.contact_for_pricing", $plan['contact_for_pricing'] ?? false), FILTER_VALIDATE_BOOLEAN)): echo 'checked'; endif; ?>>
                            تواصل لمعرفة السعر (إخفاء الشراء المباشر)
                        </label>
                        <p class="text-[10px] text-slate-500">عند إدخال سعر أكبر من 0 تظهر الباقة تلقائياً للطالب في صفحة شراء الساعات.</p>
                    </div>
                    <div class="rounded-lg border border-violet-100 bg-violet-50/50 p-3 space-y-2">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700">
                            <input type="hidden" name="plans[<?php echo e($planKey); ?>][limits][tutor_group_enabled]" value="0">
                            <input type="checkbox" name="plans[<?php echo e($planKey); ?>][limits][tutor_group_enabled]" value="1"
                                   <?php if(filter_var(old("plans.{$planKey}.limits.tutor_group_enabled", $plan['limits']['tutor_group_enabled'] ?? false), FILTER_VALIDATE_BOOLEAN)): echo 'checked'; endif; ?>>
                            تفعيل حجز المجموعات
                        </label>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">أقصى حجم مجموعة</label>
                            <input type="number" name="plans[<?php echo e($planKey); ?>][limits][tutor_group_max_size]" min="0" max="30"
                                   value="<?php echo e(old("plans.{$planKey}.limits.tutor_group_max_size", $plan['limits']['tutor_group_max_size'] ?? 0)); ?>"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                            <p class="text-[10px] text-slate-500 mt-1">0 = بدون حد إضافي (يُطبَّق حد العرض نفسه).</p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">دورة الفوترة</label>
                        <select name="plans[<?php echo e($planKey); ?>][billing_cycle]" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                            <?php $__currentLoopData = $cycleLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($val); ?>" <?php if(old("plans.{$planKey}.billing_cycle", $plan['billing_cycle'] ?? 'monthly') === $val): echo 'selected'; endif; ?>><?php echo e($lbl); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">وصف البطاقة</label>
                        <input type="text" name="plans[<?php echo e($planKey); ?>][card_subtitle]" maxlength="200"
                               value="<?php echo e(old("plans.{$planKey}.card_subtitle", $plan['card_subtitle'] ?? '')); ?>"
                               class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">شارة (اختياري)</label>
                            <input type="text" name="plans[<?php echo e($planKey); ?>][card_badge]" maxlength="40"
                                   value="<?php echo e(old("plans.{$planKey}.card_badge", $plan['card_badge'] ?? '')); ?>"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">تلميح السعر</label>
                            <input type="text" name="plans[<?php echo e($planKey); ?>][card_price_hint]" maxlength="80"
                                   value="<?php echo e(old("plans.{$planKey}.card_price_hint", $plan['card_price_hint'] ?? '')); ?>"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-violet-600 text-white text-sm font-bold hover:bg-violet-700 transition-colors">
            <i class="fas fa-save"></i>
            حفظ قوالب باقات الطلاب
        </button>
    </form>
</section>
<?php /**PATH /Users/cityphone/Documents/math2go/resources/views/admin/tutor-lessons/_student-plans-form.blade.php ENDPATH**/ ?>