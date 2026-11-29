<div class="flex flex-col h-full">
    <!-- Logo -->
    <div class="px-4 py-5 flex-shrink-0 sidebar-logo-head border-b">
        @php
            $sidebarLogoUrl = $adminPanelLogoUrl ?? $platformLogoUrl ?? null;
        @endphp
        <a href="{{ route('admin.dashboard') }}" class="sidebar-logo flex items-center gap-3 no-underline">
            @if(! empty($sidebarLogoUrl))
            <div class="sidebar-brand-icon flex items-center justify-center flex-shrink-0 overflow-hidden" title="{{ $platformName ?? config('brand.name', config('app.name')) }}">
                <img src="{{ $sidebarLogoUrl }}" alt="{{ $platformName ?? config('brand.name', config('app.name')) }}" width="40" height="40" class="sidebar-brand-icon__img">
            </div>
            @else
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg" style="background: linear-gradient(135deg, var(--admin-primary), var(--admin-purple));">
                <span class="text-lg font-black text-white">{{ $platformInitial ?? mb_substr(config('brand.name', config('app.name')), 0, 1) }}</span>
            </div>
            @endif
            <div class="sidebar-logo-text">
                <h2 class="text-sm font-heading font-bold tracking-tight leading-tight">{{ $platformName ?? config('brand.name', config('app.name')) }}</h2>
                <p class="text-[9px] text-slate-500 font-medium">{{ __('admin.admin_panel') }}</p>
            </div>
        </a>
    </div>

    @php
        $u = auth()->user();
        $sb = $adminSidebarMetrics ?? [];
        // إخفاء روابط (الإنجازات/الشارات/التقييمات) من السايدبار فقط بدون حذف الصفحات.
        $hideEducationExtrasInSidebar = true;
        // هل المستخدم super_admin بدون RBAC مخصص؟ → يرى كل شيء
        $isFull = $u->isAdmin() && ! $u->hasAssignedRbacRoles();
        $rbacStrictEmployee = $u->is_employee && $u->hasAssignedRbacRoles();
        // تسمية القسم + المجموعة الكبيرة (كانت تظهر فقط لـ super_admin بدون أدوار فاختفت عن موظفي RBAC)
        $sidebarStudentHub = $isFull
            || $u->hasPermission('manage.users')
            || $u->hasPermission('manage.students-accounts')
            || $u->hasPermission('manage.enrollments')
            || $u->hasPermission('manage.subscriptions')
            || $u->hasPermission('manage.student-control')
            || $u->hasPermission('manage.support-tickets')
            || $u->hasPermission('manage.quality-control')
            || $u->hasPermission('view.reports')
            || $u->hasPermission('manage.tutor-lessons');
        $sidebarTutorLessons = ($isFull || $u->hasPermission('manage.tutor-lessons'))
            && Route::has('admin.tutor-lessons.index');
        $sidebarRecordedCatalog = ($isFull || $u->hasPermission('manage.courses') || $u->hasPermission('manage.packages'))
            && Route::has('admin.catalog.recorded');
        $sidebarLiveCatalog = (
                $isFull
                || $u->hasPermission('manage.tutor-lessons')
                || $u->hasPermission('manage.personal-branding')
            ) && Route::has('admin.catalog.live');
    @endphp
    <!-- Navigation -->
    <nav class="flex-1 px-3 py-4 overflow-y-auto sidebar-nav" style="min-height: 0;">
        <ul class="space-y-0.5">
            {{-- لوحة التحكم والملف الشخصي: لكل من يملك admin.access؛ محتوى اللوحة يُفلتر حسب الصلاحيات --}}
            @php $dashboardActive = request()->routeIs('admin.dashboard'); @endphp
            <li>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ $dashboardActive ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>{{ __('admin.dashboard') }}</span>
                </a>
            </li>

            @php $profileActive = request()->routeIs('admin.profile*'); @endphp
            <li>
                <a href="{{ route('admin.profile') }}" class="sidebar-link {{ $profileActive ? 'active' : '' }}">
                    <i class="fas fa-user"></i>
                    <span>{{ __('admin.profile') }}</span>
                </a>
            </li>

            @php
                $canInstructorApplications = $isFull
                    || $u->hasPermission('manage.instructor-requests')
                    || $u->hasPermission('manage.tutor-lessons');
                $pendingInstructorApplications = (int) ($sb['pending_instructor_applications'] ?? 0);
            @endphp
            @if($canInstructorApplications && Route::has('admin.instructor-applications.index'))
            <li>
                <a href="{{ route('admin.instructor-applications.index') }}" class="sidebar-link {{ request()->routeIs('admin.instructor-applications.*') ? 'active' : '' }}">
                    <i class="fas fa-user-plus"></i>
                    <span>{{ __('admin.instructor_join_applications') }}</span>
                    @if($pendingInstructorApplications > 0)
                        <span class="sidebar-badge bg-amber-500 text-white">{{ $pendingInstructorApplications > 99 ? '99+' : $pendingInstructorApplications }}</span>
                    @endif
                </a>
            </li>
            @endif
            @if($canInstructorApplications && Route::has('admin.tutor-form-builder.index'))
            <li>
                <a href="{{ route('admin.tutor-form-builder.index') }}" class="sidebar-link {{ request()->routeIs('admin.tutor-form-builder.*') ? 'active' : '' }}">
                    <i class="fas fa-wpforms"></i>
                    <span>{{ __('admin.tutor_form_builder') }}</span>
                </a>
            </li>
            @endif

            @if(!$rbacStrictEmployee || $u->hasPermission('manage.notifications'))
            @php $sidebarInboxUnread = (int) ($sb['sidebar_inbox_unread'] ?? 0); @endphp
            <li>
                <a href="{{ route('admin.notifications.inbox') }}" class="sidebar-link {{ request()->routeIs('admin.notifications.inbox') ? 'active' : '' }}">
                    <i class="fas fa-inbox"></i>
                    <span>{{ __('admin.notifications_inbox') }}</span>
                    @if($sidebarInboxUnread > 0)
                        <span class="sidebar-badge bg-rose-500 text-white">{{ $sidebarInboxUnread > 99 ? '99+' : $sidebarInboxUnread }}</span>
                    @endif
                </a>
            </li>
            @endif

            @if($isFull || $u->hasPermission('manage.contact-messages'))
            @php $sidebarContactUnread = (int) ($sb['sidebar_contact_unread'] ?? 0); @endphp
            <li>
                <a href="{{ route('admin.contact-messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                    <i class="fas fa-envelope-open-text"></i>
                    <span>{{ __('admin.contact_messages') }}</span>
                    @if($sidebarContactUnread > 0)
                        <span class="sidebar-badge bg-amber-500 text-white">{{ $sidebarContactUnread > 99 ? '99+' : $sidebarContactUnread }}</span>
                    @endif
                </a>
            </li>
            @endif

            @if($isFull || $u->hasPermission('manage.site-services'))
            <li>
                <a href="{{ route('admin.site-services.index') }}" class="sidebar-link {{ request()->routeIs('admin.site-services.*') ? 'active' : '' }}">
                    <i class="fas fa-concierge-bell"></i>
                    <span>{{ __('admin.site_services') }}</span>
                </a>
            </li>
            @endif
            @if($isFull || $u->hasPermission('manage.site-testimonials') || $u->hasPermission('manage.site-services'))
            <li>
                <a href="{{ route('admin.site-testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.site-testimonials.*') ? 'active' : '' }}">
                    <i class="fas fa-quote-right"></i>
                    <span>{{ __('admin.site_testimonials_home') }}</span>
                </a>
            </li>
            @endif
            @if($isFull || $u->hasPermission('manage.system-settings'))
            <li>
                <a href="{{ route('admin.system-settings.edit') }}" class="sidebar-link {{ request()->routeIs('admin.system-settings.*') ? 'active' : '' }}">
                    <i class="fas fa-sliders-h"></i>
                    <span>{{ __('admin.system_settings') }}</span>
                </a>
            </li>
            @endif
            @if($sidebarStudentHub || $sidebarTutorLessons)
            <li class="sidebar-section-label">{{ __('admin.sections_by_role') }}</li>
            @endif

            @if($sidebarStudentHub)
            {{-- الطلاب والخدمات (اشتراكات، دعم، …) --}}
            @php
                $studentControlOpen = request()->routeIs('admin.students-accounts.*')
                    || request()->routeIs('admin.users.*')
                    || (request()->routeIs('admin.students-control.*') && ! request()->routeIs('admin.students-control.paid-features*'))
                    || request()->routeIs('admin.online-enrollments.*')
                    || request()->routeIs('admin.support-tickets.*')
                    || request()->routeIs('admin.support-inquiry-categories.*')
                    || request()->routeIs('admin.quality-control.students')
                    || request()->routeIs('admin.reports.users')
                    || request()->routeIs('admin.tutor-lessons.book.*')
                    || request()->routeIs('admin.tutor-lessons.group-offers.*')
                    ;
            @endphp
            <li x-data="{ open: {{ $studentControlOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-user-shield w-5 text-center text-indigo-400"></i>
                        <span>{{ __('admin.sidebar_students_hub') }}</span>
                    </span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('manage.users') || $u->hasPermission('manage.students-accounts'))
                    <li>
                        <a href="{{ route('admin.students-accounts.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.students-accounts.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i><span>{{ __('admin.manage_students_accounts') }}</span>
                            @php $studentsCount = (int) ($sb['students_count'] ?? 0); @endphp
                            @if($studentsCount > 0)
                                <span class="sidebar-badge bg-indigo-500 text-white">{{ $studentsCount }}</span>
                            @endif
                        </a>
                    </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.tutor-lessons')) && Route::has('admin.tutor-lessons.book.create'))
                    <li>
                        <a href="{{ route('admin.tutor-lessons.book.create') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.book.*') ? 'active' : '' }}">
                            <i class="fas fa-user-check"></i><span>{{ __('admin.student_placement') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.tutor-lessons')) && Route::has('admin.tutor-lessons.group-offers.index'))
                    <li>
                        <a href="{{ route('admin.tutor-lessons.group-offers.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.group-offers.*') ? 'active' : '' }}">
                            <i class="fas fa-users-rectangle"></i><span>{{ __('admin.group_offers') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.enrollments')) && Route::has('admin.online-enrollments.index'))
                    <li>
                        <a href="{{ route('admin.online-enrollments.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.online-enrollments.*') ? 'active' : '' }}">
                            <i class="fas fa-user-graduate"></i><span>{{ __('admin.student_enrollments') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.subscriptions')) && Route::has('admin.subscriptions.index'))
                    <li>
                        <a href="{{ route('admin.subscriptions.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-check"></i><span>{{ __('admin.subscriptions') }}</span>
                            @php $activeSubsCount = (int) ($sb['active_subs_count'] ?? 0); @endphp
                            @if($activeSubsCount > 0)
                                <span class="sidebar-badge bg-emerald-500 text-white">{{ $activeSubsCount }}</span>
                            @endif
                        </a>
                    </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.support-tickets')) && Route::has('admin.support-tickets.index'))
                    <li>
                        <a href="{{ route('admin.support-tickets.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.support-tickets.*') ? 'active' : '' }}">
                            <i class="fas fa-headset"></i><span>{{ __('admin.student_support') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.support-tickets')) && Route::has('admin.support-inquiry-categories.index'))
                    <li>
                        <a href="{{ route('admin.support-inquiry-categories.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.support-inquiry-categories.*') ? 'active' : '' }}">
                            <i class="fas fa-tags"></i><span>{{ __('admin.student_support_categories') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.student-control') || $u->hasPermission('manage.quality-control')) && Route::has('admin.quality-control.students'))
                    <li>
                        <a href="{{ route('admin.quality-control.students') }}" class="sidebar-sub-link {{ request()->routeIs('admin.quality-control.students') ? 'active' : '' }}">
                            <i class="fas fa-shield-alt"></i><span>{{ __('admin.full_student_monitoring') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(($isFull || $u->hasPermission('view.reports') || $u->hasPermission('manage.student-control')) && Route::has('admin.reports.users'))
                    <li>
                        <a href="{{ route('admin.reports.users') }}" class="sidebar-sub-link {{ request()->routeIs('admin.reports.users') ? 'active' : '' }}">
                            <i class="fas fa-chart-bar"></i><span>{{ __('admin.student_subscription_reports') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.student-control')) && Route::has('admin.students-control.consumption'))
                    <li>
                        <a href="{{ route('admin.students-control.consumption') }}" class="sidebar-sub-link {{ request()->routeIs('admin.students-control.consumption') ? 'active' : '' }}">
                            <i class="fas fa-chart-pie"></i><span>{{ __('admin.user_consumption') }}</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>

            @endif

            @if($sidebarTutorLessons && ! $sidebarLiveCatalog)
            {{-- احتياطي إن لم يتوفر قسم اللايف الموحّد --}}
            @php
                $tutorLessonsOpen = request()->routeIs('admin.tutor-lessons.*')
                    && ! request()->routeIs('admin.tutor-lessons.settings*')
                    && ! request()->routeIs('admin.tutor-lessons.student-plans*')
                    && ! request()->routeIs('admin.tutor-lessons.hour-purchases.*')
                    && ! request()->routeIs('admin.tutor-lessons.book.*')
                    && ! request()->routeIs('admin.tutor-lessons.group-offers.*');
            @endphp
            <li x-data="{ open: {{ $tutorLessonsOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-chalkboard-teacher w-5 text-center text-violet-400"></i>
                        <span>{{ __('admin.sidebar_tutor_lessons') }}</span>
                    </span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    <li>
                        <a href="{{ route('admin.tutor-lessons.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.index') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i><span>{{ __('admin.control_panel') }}</span>
                        </a>
                    </li>
                    @if(Route::has('admin.tutor-lessons.book.create'))
                    <li>
                        <a href="{{ route('admin.tutor-lessons.book.create') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.book.*') ? 'active' : '' }}">
                            <i class="fas fa-user-check"></i><span>{{ __('admin.student_placement') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(Route::has('admin.tutor-lessons.bookings'))
                    <li>
                        <a href="{{ route('admin.tutor-lessons.bookings') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.bookings*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-check"></i><span>{{ __('admin.all_bookings') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(Route::has('admin.tutor-lessons.group-offers.index'))
                    <li>
                        <a href="{{ route('admin.tutor-lessons.group-offers.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.group-offers.*') ? 'active' : '' }}">
                            <i class="fas fa-users-rectangle"></i><span>{{ __('admin.group_offers') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(Route::has('admin.tutor-lessons.instructors'))
                    <li>
                        <a href="{{ route('admin.tutor-lessons.instructors') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.instructors*') ? 'active' : '' }}">
                            <i class="fas fa-chalkboard-teacher"></i><span>{{ __('admin.tutors') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(Route::has('admin.tutor-lessons.assisted.index'))
                    <li>
                        <a href="{{ route('admin.tutor-lessons.assisted.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.assisted.*') ? 'active' : '' }}">
                            <i class="fas fa-hands-helping"></i><span>{{ __('admin.help_requests') }}</span>
                        </a>
                    </li>
                    @endif
                    @if(Route::has('admin.pricing-packages.index'))
                    <li>
                        <a href="{{ route('admin.pricing-packages.index') }}" class="sidebar-sub-link">
                            <i class="fas fa-tags"></i><span>{{ __('admin.pricing_packages_section') }}</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif

            @if($isFull || $u->hasPermission('manage.orders') || $u->hasPermission('manage.coupons') || $u->hasPermission('manage.referrals') || $u->hasPermission('manage.leads') || $u->hasPermission('view.sales-analytics'))
            {{-- قسم المبيعات (ما يقدمه السيلز) --}}
            @php $salesSectionOpen = request()->routeIs('admin.orders.*') || request()->routeIs('admin.sales.index') || request()->routeIs('admin.sales.leads.*') || request()->routeIs('admin.coupons.*') || request()->routeIs('admin.coupon-commissions.*') || request()->routeIs('admin.referrals.*') || request()->routeIs('admin.referral-programs.*'); @endphp
            <li x-data="{ open: {{ $salesSectionOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-shopping-cart w-5 text-center text-emerald-400"></i><span>{{ __('admin.sales_section') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('manage.leads'))
                    <li>
                        <a href="{{ route('admin.sales.leads.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.sales.leads.*') ? 'active' : '' }}">
                            <i class="fas fa-user-plus"></i><span>{{ __('admin.sales_leads') }}</span>
                        </a>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('view.sales-analytics'))
                    <li>
                        <a href="{{ route('admin.sales.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.sales.index') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i><span>{{ __('admin.sales_analytics') }}</span>
                        </a>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.orders'))
                    <li>
                        <a href="{{ route('admin.orders.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                            <i class="fas fa-shopping-bag"></i><span>{{ __('admin.orders') }}</span>
                            @php $pendingOrdersSales = (int) ($sb['pending_orders'] ?? 0); @endphp
                            @if($pendingOrdersSales > 0)<span class="sidebar-badge bg-indigo-500 text-white">{{ $pendingOrdersSales }}</span>@endif
                        </a>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.coupons'))
                    <li><a href="{{ route('admin.coupons.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.coupons.*') && !request()->routeIs('admin.coupon-commissions.*') ? 'active' : '' }}"><i class="fas fa-ticket-alt"></i><span>{{ __('admin.coupons_discounts') }}</span></a></li>
                    <li><a href="{{ route('admin.coupon-commissions.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.coupon-commissions.*') ? 'active' : '' }}"><i class="fas fa-coins"></i><span>{{ __('admin.coupon_commissions') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.referrals'))
                    <li><a href="{{ route('admin.referral-programs.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.referral-programs.*') ? 'active' : '' }}"><i class="fas fa-gift"></i><span>{{ __('admin.referral_programs') }}</span></a></li>
                    <li><a href="{{ route('admin.referrals.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.referrals.*') ? 'active' : '' }}"><i class="fas fa-user-friends"></i><span>{{ __('admin.referrals') }}</span></a></li>
                    @endif
                </ul>
            </li>

            @endif

            @if($isFull || $u->hasPermission('manage.users') || $u->hasPermission('manage.leaves') || $u->hasPermission('manage.employee-agreements') || $u->hasPermission('manage.instructor-requests'))
            {{-- قسم الموارد البشرية (ما يقوم به الـ HR) --}}
            @php $hrSectionOpen = request()->routeIs('admin.employees.*') || request()->routeIs('admin.employee-jobs.*') || request()->routeIs('admin.employee-tasks.*') || request()->routeIs('admin.leaves.*') || request()->routeIs('admin.employee-agreements.*'); @endphp
            <li x-data="{ open: {{ $hrSectionOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-users-cog w-5 text-center text-cyan-400"></i><span>{{ __('admin.hr_section') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('manage.users'))
                    <li><a href="{{ route('admin.employees.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}"><i class="fas fa-user-tie"></i><span>{{ __('admin.employees') }}</span></a></li>
                    <li><a href="{{ route('admin.employee-jobs.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.employee-jobs.*') ? 'active' : '' }}"><i class="fas fa-briefcase"></i><span>{{ __('admin.jobs') }}</span></a></li>
                    <li>
                        <a href="{{ route('admin.employee-tasks.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.employee-tasks.*') ? 'active' : '' }}">
                            <i class="fas fa-tasks"></i><span>{{ __('admin.employee_tasks') }}</span>
                            @php $pendingTasksHR = (int) ($sb['pending_tasks'] ?? 0); @endphp
                            @if($pendingTasksHR > 0)<span class="sidebar-badge bg-amber-400 text-amber-900">{{ $pendingTasksHR }}</span>@endif
                        </a>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.leaves'))
                    <li>
                        <a href="{{ route('admin.leaves.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.leaves.*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-alt"></i><span>{{ __('admin.leave_requests') }}</span>
                            @php $pendingLeavesHR = (int) ($sb['pending_leaves'] ?? 0); @endphp
                            @if($pendingLeavesHR > 0)<span class="sidebar-badge bg-amber-400 text-amber-900">{{ $pendingLeavesHR }}</span>@endif
                        </a>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.employee-agreements'))
                    <li><a href="{{ route('admin.employee-agreements.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.employee-agreements.*') ? 'active' : '' }}"><i class="fas fa-file-contract"></i><span>{{ __('admin.employee_agreements_salaries') }}</span></a></li>
                    @endif
                </ul>
            </li>

            @endif

            @if($isFull || $u->hasPermission('manage.invoices') || $u->hasPermission('manage.payments') || $u->hasPermission('manage.transactions') || $u->hasPermission('manage.wallets') || $u->hasPermission('view.wallets') || $u->hasPermission('manage.salaries') || $u->hasPermission('manage.expenses') || $u->hasPermission('manage.instructor-accounts'))
            {{-- قسم المحاسبة (ما يقدمه المحاسب) --}}
            @php $accountingSectionOpen = request()->routeIs('admin.invoices.*') || request()->routeIs('admin.payments.*') || request()->routeIs('admin.wallets.*') || request()->routeIs('admin.salaries.*') || request()->routeIs('admin.expenses.*') || request()->routeIs('admin.installments.*') || request()->routeIs('admin.accounting.*') || request()->routeIs('admin.transactions.*'); @endphp
            <li x-data="{ open: {{ $accountingSectionOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-calculator w-5 text-center text-amber-400"></i><span>{{ __('admin.accounting_section') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('manage.invoices'))
                    <li><a href="{{ route('admin.invoices.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}"><i class="fas fa-file-invoice"></i><span>{{ __('admin.invoices') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.payments'))
                    <li><a href="{{ route('admin.payments.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"><i class="fas fa-credit-card"></i><span>{{ __('admin.payments') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.transactions'))
                    <li><a href="{{ route('admin.transactions.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}"><i class="fas fa-exchange-alt"></i><span>{{ __('admin.transactions') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.wallets') || $u->hasPermission('view.wallets'))
                    <li><a href="{{ route('admin.wallets.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.wallets.*') ? 'active' : '' }}"><i class="fas fa-wallet"></i><span>{{ __('admin.wallets') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.salaries'))
                    <li><a href="{{ route('admin.salaries.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.salaries.*') ? 'active' : '' }}"><i class="fas fa-money-check-alt"></i><span>{{ __('admin.instructor_salaries') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.employee-agreements'))
                    <li><a href="{{ route('admin.employee-agreements.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.employee-agreements.*') ? 'active' : '' }}"><i class="fas fa-users-cog"></i><span>{{ __('admin.employee_agreements') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.expenses'))
                    <li><a href="{{ route('admin.expenses.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}"><i class="fas fa-receipt"></i><span>{{ __('admin.expenses') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.installments'))
                    <li><a href="{{ route('admin.installments.agreements.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.installments.agreements.*') ? 'active' : '' }}"><i class="fas fa-handshake"></i><span>{{ __('admin.installment_agreements') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.invoices') || $u->hasPermission('manage.payments') || $u->hasPermission('manage.transactions'))
                    <li><a href="{{ route('admin.accounting.reports') }}" class="sidebar-sub-link {{ request()->routeIs('admin.accounting.reports*') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i><span>{{ __('admin.accounting_reports') }}</span></a></li>
                    @endif
                </ul>
            </li>

            @endif

            @if($isFull || $u->hasPermission('manage.users') || $u->hasPermission('manage.notifications') || $u->hasPermission('view.activity-log') || $u->hasPermission('view.statistics') || $u->hasPermission('manage.email-broadcasts') || $u->hasPermission('manage.performance') || $u->hasPermission('manage.two-factor-logs'))
            <li class="sidebar-section-label">{{ __('admin.system_management') }}</li>
            {{-- إدارة النظام --}}
            @php
                $systemManagementOpen = request()->routeIs('admin.users.*')
                    || request()->routeIs('admin.orders.*')
                    || request()->routeIs('admin.notifications.*')
                    || request()->routeIs('admin.employee-notifications.*')
                    || request()->routeIs('admin.email-broadcasts.*')
                    || request()->routeIs('admin.activity-log*')
                    || request()->routeIs('admin.two-factor-logs.*')
                    || request()->routeIs('admin.statistics.*')
                    || request()->routeIs('admin.performance.*');
            @endphp
            <li x-data="{ open: {{ $systemManagementOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-cogs w-5 text-center"></i>
                        <span>{{ __('admin.system_management') }}</span>
                    </span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('manage.users'))
                    <li><a href="{{ route('admin.users.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}"><i class="fas fa-users"></i><span>{{ __('admin.users') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.orders'))
                    <li>
                        <a href="{{ route('admin.orders.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                            <i class="fas fa-shopping-cart"></i><span>{{ __('admin.orders') }}</span>
                            @php $pendingOrders = (int) ($sb['pending_orders'] ?? 0); @endphp
                            @if($pendingOrders > 0)<span class="sidebar-badge bg-indigo-500 text-white">{{ $pendingOrders }}</span>@endif
                        </a>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.notifications'))
                    <li><a href="{{ route('admin.notifications.inbox') }}" class="sidebar-sub-link {{ request()->routeIs('admin.notifications.inbox') ? 'active' : '' }}"><i class="fas fa-inbox"></i><span>{{ __('admin.notifications_inbox') }}</span></a></li>
                    <li><a href="{{ route('admin.notifications.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.notifications.*') && ! request()->routeIs('admin.notifications.inbox') ? 'active' : '' }}"><i class="fas fa-bell"></i><span>{{ __('admin.notifications_all_roles') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.email-broadcasts'))
                    <li><a href="{{ route('admin.email-broadcasts.index', 'all_users') }}" class="sidebar-sub-link {{ request()->routeIs('admin.email-broadcasts.*') ? 'active' : '' }}"><i class="fas fa-envelope"></i><span>{{ __('admin.email_campaigns') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('view.activity-log'))
                    <li><a href="{{ route('admin.activity-log') }}" class="sidebar-sub-link {{ request()->routeIs('admin.activity-log*') ? 'active' : '' }}"><i class="fas fa-history"></i><span>{{ __('admin.activity_log') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.two-factor-logs'))
                    <li><a href="{{ route('admin.two-factor-logs.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.two-factor-logs.*') ? 'active' : '' }}"><i class="fas fa-shield-alt"></i><span>{{ __('admin.two_factor_logs') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('view.statistics'))
                    <li><a href="{{ route('admin.statistics.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.statistics*') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i><span>{{ __('admin.statistics') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.performance'))
                    <li><a href="{{ route('admin.performance.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.performance.*') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i><span>{{ __('admin.performance') }}</span></a></li>
                    @endif
                </ul>
            </li>

            @endif

            @if($isFull || $u->hasPermission('manage.agreements') || $u->hasPermission('manage.withdrawals') || $u->hasPermission('manage.employee-agreements'))
            {{-- نظام الاتفاقيات --}}
            @php $agreementsOpen = request()->routeIs('admin.agreements.*') || request()->routeIs('admin.withdrawals.*') || request()->routeIs('admin.employee-agreements.*'); @endphp
            <li x-data="{ open: {{ $agreementsOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-handshake w-5 text-center text-amber-400"></i><span>{{ __('admin.agreements_system') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if(($isFull || $u->hasPermission('manage.agreements')) && Route::has('admin.agreements.index'))
                    <li><a href="{{ route('admin.agreements.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.agreements.*') ? 'active' : '' }}"><i class="fas fa-file-contract"></i><span>{{ __('admin.instructor_agreements') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.employee-agreements')) && Route::has('admin.employee-agreements.index'))
                    <li><a href="{{ route('admin.employee-agreements.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.employee-agreements.*') ? 'active' : '' }}"><i class="fas fa-user-tie"></i><span>{{ __('admin.employee_agreements') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.withdrawals')) && Route::has('admin.withdrawals.index'))
                    <li>
                        <a href="{{ route('admin.withdrawals.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}">
                            <i class="fas fa-money-bill-wave"></i><span>{{ __('admin.withdrawal_requests') }}</span>
                            @php $pendingWithdrawals = (int) ($sb['pending_withdrawals'] ?? 0); @endphp
                            @if($pendingWithdrawals > 0)<span class="sidebar-badge bg-amber-400 text-amber-900">{{ $pendingWithdrawals }}</span>@endif
                        </a>
                    </li>
                    @endif
                </ul>
            </li>

            @endif

            @if($isFull || $u->hasPermission('manage.invoices') || $u->hasPermission('manage.payments') || $u->hasPermission('manage.transactions') || $u->hasPermission('manage.wallets') || $u->hasPermission('view.wallets') || $u->hasPermission('manage.subscriptions') || $u->hasPermission('manage.installments') || $u->hasPermission('manage.salaries') || $u->hasPermission('manage.expenses') || $u->hasPermission('manage.instructor-accounts'))
            <li class="sidebar-section-label">{{ __('admin.finance_section') }}</li>
            {{-- إدارة المحاسبة --}}
            @php
                $accountingOpen = request()->routeIs('admin.invoices.*') || request()->routeIs('admin.payments.*') || request()->routeIs('admin.transactions.*') || request()->routeIs('admin.wallets.*') || request()->routeIs('admin.expenses.*') || request()->routeIs('admin.installments.*') || request()->routeIs('admin.accounting.*') || request()->routeIs('admin.salaries.*') || request()->routeIs('admin.employee-agreements.*');
            @endphp
            <li x-data="{ open: {{ $accountingOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-money-bill-wave w-5 text-center text-emerald-400"></i><span>{{ __('admin.accounting') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('manage.invoices'))
                    <li><a href="{{ route('admin.invoices.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}"><i class="fas fa-file-invoice"></i><span>{{ __('admin.invoices') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.payments'))
                    <li><a href="{{ route('admin.payments.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"><i class="fas fa-credit-card"></i><span>{{ __('admin.payments') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.transactions'))
                    <li><a href="{{ route('admin.transactions.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}"><i class="fas fa-exchange-alt"></i><span>{{ __('admin.transactions') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.wallets') || $u->hasPermission('view.wallets'))
                    <li><a href="{{ route('admin.wallets.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.wallets.*') ? 'active' : '' }}"><i class="fas fa-wallet"></i><span>{{ __('admin.wallets') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.salaries'))
                    <li><a href="{{ route('admin.salaries.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.salaries.*') ? 'active' : '' }}"><i class="fas fa-money-check-alt"></i><span>{{ __('admin.instructor_finances') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.instructor-accounts'))
                    <li><a href="{{ route('admin.accounting.instructor-accounts.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.accounting.instructor-accounts.*') ? 'active' : '' }}"><i class="fas fa-user-tie"></i><span>{{ __('admin.instructor_accounts') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.employee-agreements'))
                    <li><a href="{{ route('admin.employee-agreements.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.employee-agreements.*') ? 'active' : '' }}"><i class="fas fa-users-cog"></i><span>{{ __('admin.employee_agreements_salaries') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.expenses'))
                    <li><a href="{{ route('admin.expenses.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}"><i class="fas fa-receipt"></i><span>{{ __('admin.expenses') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.installments'))
                    @php $installmentsOpen = request()->routeIs('admin.installments.*'); @endphp
                    <li x-data="{ open: {{ $installmentsOpen ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-sub-link w-full justify-between">
                            <span class="flex items-center gap-2"><i class="fas fa-calendar-check w-4 text-center"></i><span>{{ __('admin.installment_management') }}</span></span>
                            <i class="fas fa-chevron-down text-[9px] text-slate-500 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                        </button>
                        <ul x-show="open" x-cloak class="mt-0.5 ms-2 space-y-0.5 border-s border-slate-200 ps-2">
                            <li><a href="{{ route('admin.installments.plans.index') }}" class="sidebar-sub-link text-xs {{ request()->routeIs('admin.installments.plans.*') ? 'active' : '' }}"><i class="fas fa-layer-group w-3.5"></i><span>{{ __('admin.installment_plans') }}</span></a></li>
                            <li><a href="{{ route('admin.installments.agreements.index') }}" class="sidebar-sub-link text-xs {{ request()->routeIs('admin.installments.agreements.*') ? 'active' : '' }}"><i class="fas fa-handshake w-3.5"></i><span>{{ __('admin.payment_agreements') }}</span></a></li>
                        </ul>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.invoices') || $u->hasPermission('manage.payments') || $u->hasPermission('manage.transactions'))
                    <li><a href="{{ route('admin.accounting.reports') }}" class="sidebar-sub-link {{ request()->routeIs('admin.accounting.*') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i><span>{{ __('admin.accounting_reports') }}</span></a></li>
                    @endif
                </ul>
            </li>

            @endif

            @if($isFull || $u->hasPermission('manage.coupons') || $u->hasPermission('manage.referrals') || $u->hasPermission('manage.loyalty') || $u->hasPermission('manage.popup-ads') || $u->hasPermission('manage.promotional-videos') || $u->hasPermission('manage.personal-branding'))
            {{-- إدارة التسويق --}}
            @php
                $marketingOpen = request()->routeIs('admin.coupons.*') || request()->routeIs('admin.coupon-commissions.*') || request()->routeIs('admin.referral-programs.*') || request()->routeIs('admin.referrals.*') || request()->routeIs('admin.loyalty.*') || request()->routeIs('admin.personal-branding.*') || request()->routeIs('admin.popup-ads.*') || request()->routeIs('admin.promotional-videos.*');
            @endphp
            <li x-data="{ open: {{ $marketingOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-tags w-5 text-center text-pink-400"></i><span>{{ __('admin.marketing') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('manage.popup-ads'))
                    <li><a href="{{ route('admin.popup-ads.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.popup-ads.*') ? 'active' : '' }}"><i class="fas fa-bullhorn"></i><span>{{ __('admin.popup_ads') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.promotional-videos') || $u->hasPermission('manage.popup-ads'))
                    <li><a href="{{ route('admin.promotional-videos.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.promotional-videos.*') ? 'active' : '' }}"><i class="fab fa-youtube"></i><span>{{ __('admin.promotional_videos') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.personal-branding'))
                    <li><a href="{{ route('admin.personal-branding.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.personal-branding.*') ? 'active' : '' }}"><i class="fas fa-user-tie"></i><span>{{ __('admin.personal_branding') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.coupons'))
                    <li><a href="{{ route('admin.coupons.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.coupons.*') && !request()->routeIs('admin.coupon-commissions.*') ? 'active' : '' }}"><i class="fas fa-ticket-alt"></i><span>{{ __('admin.coupons_discounts') }}</span></a></li>
                    <li><a href="{{ route('admin.coupon-commissions.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.coupon-commissions.*') ? 'active' : '' }}"><i class="fas fa-coins"></i><span>{{ __('admin.coupon_commissions') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.referrals'))
                    <li><a href="{{ route('admin.referral-programs.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.referral-programs.*') ? 'active' : '' }}"><i class="fas fa-gift"></i><span>{{ __('admin.referral_programs') }}</span></a></li>
                    <li><a href="{{ route('admin.referrals.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.referrals.*') ? 'active' : '' }}"><i class="fas fa-user-friends"></i><span>{{ __('admin.referrals') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.loyalty'))
                    <li><a href="{{ route('admin.loyalty.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.loyalty.*') ? 'active' : '' }}"><i class="fas fa-star"></i><span>{{ __('admin.loyalty_programs') }}</span></a></li>
                    @endif
                </ul>
            </li>

            @endif

            {{-- قسم الباقات والأسعار --}}
            @if($isFull || $u->hasPermission('manage.subscriptions') || $u->hasPermission('manage.packages') || $u->hasPermission('manage.tutor-lessons') || $u->hasPermission('manage.student-control'))
            <li class="sidebar-section-label">{{ __('admin.pricing_packages_section') }}</li>
            @php
                $pricingPackagesOpen = request()->routeIs('admin.pricing-packages.*')
                    || request()->routeIs('admin.subscriptions.*')
                    || request()->routeIs('admin.packages.*')
                    || request()->routeIs('admin.students-control.paid-features*')
                    || request()->routeIs('admin.tutor-lessons.settings*')
                    || request()->routeIs('admin.tutor-lessons.student-plans*')
                    || request()->routeIs('admin.tutor-lessons.hour-purchases.*');
            @endphp
            <li x-data="{ open: {{ $pricingPackagesOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-tags w-5 text-center text-cyan-400"></i><span>{{ __('admin.pricing_section') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if(Route::has('admin.pricing-packages.index'))
                    <li><a href="{{ route('admin.pricing-packages.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.pricing-packages.*') ? 'active' : '' }}"><i class="fas fa-th-large"></i><span>{{ __('admin.section_dashboard') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.subscriptions')) && Route::has('admin.subscriptions.index'))
                    <li><a href="{{ route('admin.subscriptions.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}"><i class="fas fa-calendar-check"></i><span>{{ __('admin.subscriptions') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.subscriptions') || $u->hasPermission('manage.student-control')) && Route::has('admin.students-control.paid-features'))
                    <li><a href="{{ route('admin.students-control.paid-features') }}" class="sidebar-sub-link {{ request()->routeIs('admin.students-control.paid-features*') ? 'active' : '' }}"><i class="fas fa-layer-group"></i><span>{{ __('admin.student_packages') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.tutor-lessons')) && Route::has('admin.tutor-lessons.settings'))
                    <li><a href="{{ route('admin.tutor-lessons.settings') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.settings*') || request()->routeIs('admin.tutor-lessons.student-plans*') ? 'active' : '' }}"><i class="fas fa-sliders"></i><span>{{ __('admin.pricing_hours_templates') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.tutor-lessons')) && Route::has('admin.tutor-lessons.hour-purchases.index'))
                    <li><a href="{{ route('admin.tutor-lessons.hour-purchases.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.hour-purchases.*') ? 'active' : '' }}"><i class="fas fa-clock"></i><span>{{ __('admin.hour_purchases') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.packages')) && Route::has('admin.packages.index'))
                    <li><a href="{{ route('admin.packages.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}"><i class="fas fa-box"></i><span>{{ __('admin.pricing_packages') }}</span></a></li>
                    @endif
                </ul>
            </li>
            @endif

            @if($isFull || $u->hasPermission('manage.enrollments') || $u->hasPermission('manage.courses') || $u->hasPermission('manage.exams') || $u->hasPermission('manage.lectures') || $u->hasPermission('manage.assignments') || $u->hasPermission('manage.live-sessions') || $u->hasPermission('manage.live-servers') || $u->hasPermission('manage.tutor-lessons') || $u->hasPermission('manage.question-bank') || $u->hasPermission('manage.attendance') || $u->hasPermission('manage.achievements') || $u->hasPermission('manage.badges') || $u->hasPermission('manage.reviews') || $u->hasPermission('manage.packages') || $u->hasPermission('manage.personal-branding'))
            <li class="sidebar-section-label">{{ __('admin.education_section') }}</li>

            @if($sidebarRecordedCatalog || $sidebarLiveCatalog)
            <li class="sidebar-section-label text-[11px] tracking-wide opacity-80">{{ __('admin.catalog_sections_label') }}</li>
            @endif

            {{-- قسم المسجّل: /courses — إدارة وإدخال منفصل --}}
            @if($sidebarRecordedCatalog)
            @php
                $recordedCatalogOpen = request()->routeIs('admin.catalog.recorded')
                    || request()->routeIs('admin.advanced-courses.*')
                    || request()->routeIs('admin.courses.lessons.*')
                    || request()->routeIs('admin.course-categories.*')
                    || request()->routeIs('admin.academic-subjects.*')
                    || request()->routeIs('admin.academic-years.*')
                    || (request()->routeIs('admin.packages.*') && ! request()->routeIs('admin.pricing-packages.*'));
            @endphp
            <li x-data="{ open: {{ $recordedCatalogOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-play-circle w-5 text-center text-sky-400"></i>
                        <span>{{ __('admin.catalog_recorded_section') }}</span>
                    </span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-sky-200 ps-3">
                    <li>
                        <a href="{{ route('admin.catalog.recorded') }}" class="sidebar-sub-link {{ request()->routeIs('admin.catalog.recorded') ? 'active' : '' }}">
                            <i class="fas fa-th-large"></i><span>{{ __('admin.catalog_recorded_hub') }}</span>
                        </a>
                    </li>
                    @if($isFull || $u->hasPermission('manage.courses'))
                    @php $advancedCoursesActive = request()->routeIs('admin.advanced-courses.*') || request()->routeIs('admin.courses.lessons.*'); @endphp
                    <li><a href="{{ route('admin.advanced-courses.index') }}" class="sidebar-sub-link {{ $advancedCoursesActive ? 'active' : '' }}"><i class="fas fa-graduation-cap"></i><span>{{ __('admin.courses_management') }}</span></a></li>
                    @if(Route::has('admin.advanced-courses.create'))
                    <li><a href="{{ route('admin.advanced-courses.create') }}" class="sidebar-sub-link {{ request()->routeIs('admin.advanced-courses.create') ? 'active' : '' }}"><i class="fas fa-plus"></i><span>{{ __('admin.catalog_recorded_create') }}</span></a></li>
                    @endif
                    <li><a href="{{ route('admin.course-categories.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.course-categories.*') ? 'active' : '' }}"><i class="fas fa-tags"></i><span>{{ __('admin.course_categories') }}</span></a></li>
                    <li><a href="{{ route('admin.academic-subjects.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.academic-subjects.*') ? 'active' : '' }}"><i class="fas fa-book"></i><span>{{ __('admin.academic_subjects') }}</span></a></li>
                    <li><a href="{{ route('admin.academic-years.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.academic-years.*') ? 'active' : '' }}"><i class="fas fa-layer-group"></i><span>{{ __('admin.academic_years') }}</span></a></li>
                    <li><a href="{{ route('admin.education-curricula.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.education-curricula.*') ? 'active' : '' }}"><i class="fas fa-globe"></i><span>{{ __('مناهج الطلاب') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.packages')) && Route::has('admin.packages.index'))
                    <li><a href="{{ route('admin.packages.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}"><i class="fas fa-box"></i><span>{{ __('admin.pricing_packages') }}</span></a></li>
                    @endif
                </ul>
            </li>
            @endif

            {{-- قسم اللايف: /instructors — ١:١ والمجموعات --}}
            @if($sidebarLiveCatalog)
            @php
                $liveCatalogOpen = request()->routeIs('admin.catalog.live')
                    || request()->routeIs('admin.tutor-lessons.*')
                    || request()->routeIs('admin.personal-branding.*');
            @endphp
            <li x-data="{ open: {{ $liveCatalogOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-video w-5 text-center text-pink-400"></i>
                        <span>{{ __('admin.catalog_live_section') }}</span>
                    </span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-pink-200 ps-3">
                    <li>
                        <a href="{{ route('admin.catalog.live') }}" class="sidebar-sub-link {{ request()->routeIs('admin.catalog.live') ? 'active' : '' }}">
                            <i class="fas fa-th-large"></i><span>{{ __('admin.catalog_live_hub') }}</span>
                        </a>
                    </li>
                    @if(($isFull || $u->hasPermission('manage.personal-branding')) && Route::has('admin.personal-branding.index'))
                    <li>
                        <a href="{{ route('admin.personal-branding.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.personal-branding.*') ? 'active' : '' }}">
                            <i class="fas fa-user-tie"></i><span>{{ __('admin.catalog_live_profiles') }}</span>
                        </a>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.tutor-lessons'))
                        @if(Route::has('admin.tutor-lessons.instructors'))
                        <li>
                            <a href="{{ route('admin.tutor-lessons.instructors') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.instructors*') ? 'active' : '' }}">
                                <i class="fas fa-calendar-check"></i><span>{{ __('admin.catalog_live_one_to_one') }}</span>
                            </a>
                        </li>
                        @endif
                        @if(Route::has('admin.tutor-lessons.group-offers.index'))
                        <li>
                            <a href="{{ route('admin.tutor-lessons.group-offers.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.group-offers.*') ? 'active' : '' }}">
                                <i class="fas fa-users"></i><span>{{ __('admin.catalog_live_groups') }}</span>
                            </a>
                        </li>
                        @endif
                        @if(Route::has('admin.tutor-lessons.book.create'))
                        <li>
                            <a href="{{ route('admin.tutor-lessons.book.create') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.book.*') ? 'active' : '' }}">
                                <i class="fas fa-user-check"></i><span>{{ __('admin.student_placement') }}</span>
                            </a>
                        </li>
                        @endif
                        @if(Route::has('admin.tutor-lessons.bookings'))
                        <li>
                            <a href="{{ route('admin.tutor-lessons.bookings') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.bookings*') ? 'active' : '' }}">
                                <i class="fas fa-list"></i><span>{{ __('admin.all_bookings') }}</span>
                            </a>
                        </li>
                        @endif
                        @if(Route::has('admin.tutor-lessons.index'))
                        <li>
                            <a href="{{ route('admin.tutor-lessons.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.index') ? 'active' : '' }}">
                                <i class="fas fa-chart-line"></i><span>{{ __('admin.control_panel') }}</span>
                            </a>
                        </li>
                        @endif
                        @if(Route::has('admin.tutor-lessons.settings'))
                        <li>
                            <a href="{{ route('admin.tutor-lessons.settings') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.settings*') || request()->routeIs('admin.tutor-lessons.student-plans*') ? 'active' : '' }}">
                                <i class="fas fa-sliders"></i><span>{{ __('admin.pricing_hours_templates') }}</span>
                            </a>
                        </li>
                        @endif
                        @if(Route::has('admin.tutor-lessons.assisted.index'))
                        <li>
                            <a href="{{ route('admin.tutor-lessons.assisted.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tutor-lessons.assisted.*') ? 'active' : '' }}">
                                <i class="fas fa-hands-helping"></i><span>{{ __('admin.help_requests') }}</span>
                            </a>
                        </li>
                        @endif
                    @endif
                </ul>
            </li>
            @endif

            {{-- إدارة التسجيلات --}}
            @if($isFull || $u->hasPermission('manage.enrollments'))
            @php $enrollmentsOpen = request()->routeIs('admin.online-enrollments.*'); @endphp
            <li x-data="{ open: {{ $enrollmentsOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-user-graduate w-5 text-center text-teal-400"></i><span>{{ __('admin.enrollments') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    <li><a href="{{ route('admin.online-enrollments.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.online-enrollments.*') ? 'active' : '' }}"><i class="fas fa-laptop"></i><span>{{ __('admin.online_enrollments') }}</span></a></li>
                </ul>
            </li>
            @endif

            {{-- إدارة المحتوى — محاضرات / امتحانات / بنك أسئلة (بدون كورسات المسجّل — أصبحت أعلاه) --}}
            @if($isFull || $u->hasPermission('manage.lectures') || $u->hasPermission('manage.assignments') || $u->hasPermission('manage.exams') || $u->hasPermission('manage.question-bank') || $u->hasPermission('manage.attendance') || $u->hasPermission('manage.achievements') || $u->hasPermission('manage.badges') || $u->hasPermission('manage.reviews'))
            @php
                $contentManagementOpen = request()->routeIs('admin.exams.*') || request()->routeIs('admin.question-bank.*') || request()->routeIs('admin.question-categories.*') || request()->routeIs('admin.lectures.*') || request()->routeIs('admin.assignments.*') || request()->routeIs('admin.attendance.*') || request()->routeIs('admin.achievements.*') || request()->routeIs('admin.badges.*') || request()->routeIs('admin.reviews.*');
            @endphp
            <li x-data="{ open: {{ $contentManagementOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-folder w-5 text-center text-violet-400"></i><span>{{ __('admin.content_management') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('manage.lectures'))
                    <li><a href="{{ route('admin.lectures.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.lectures.*') ? 'active' : '' }}"><i class="fas fa-video"></i><span>{{ __('admin.lectures') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.assignments'))
                    <li><a href="{{ route('admin.assignments.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.assignments.*') ? 'active' : '' }}"><i class="fas fa-tasks"></i><span>{{ __('admin.assignments_projects') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.exams'))
                    <li><a href="{{ route('admin.exams.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}"><i class="fas fa-clipboard-check"></i><span>{{ __('admin.exams') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.question-bank'))
                    @php $questionBankActive = request()->routeIs('admin.question-bank.*') || request()->routeIs('admin.question-categories.*'); @endphp
                    <li><a href="{{ route('admin.question-bank.index') }}" class="sidebar-sub-link {{ $questionBankActive ? 'active' : '' }}"><i class="fas fa-database"></i><span>{{ __('admin.question_bank') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.attendance'))
                    <li><a href="{{ route('admin.attendance.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}"><i class="fas fa-user-check"></i><span>{{ __('admin.attendance') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.achievements')) && !$hideEducationExtrasInSidebar)
                    <li><a href="{{ route('admin.achievements.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}"><i class="fas fa-trophy"></i><span>{{ __('admin.achievements') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.badges')) && !$hideEducationExtrasInSidebar)
                    <li><a href="{{ route('admin.badges.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.badges.*') ? 'active' : '' }}"><i class="fas fa-medal"></i><span>{{ __('admin.badges') }}</span></a></li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.reviews')) && !$hideEducationExtrasInSidebar)
                    <li><a href="{{ route('admin.reviews.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"><i class="fas fa-star-half-alt"></i><span>{{ __('admin.reviews_ratings') }}</span></a></li>
                    @endif
                </ul>
            </li>
            @endif

            {{-- التحكم في جلسات البث المباشر --}}
            @if($isFull || $u->hasPermission('manage.live-sessions') || $u->hasPermission('manage.live-servers') || $u->hasPermission('manage.tutor-lessons'))
            @php
                $liveOpen = request()->routeIs('admin.live-sessions.*')
                    || request()->routeIs('admin.lesson-live-sessions.*')
                    || request()->routeIs('admin.classroom.*')
                    || request()->routeIs('admin.live-recordings.*')
                    || request()->routeIs('admin.classroom-recordings.*')
                    || request()->routeIs('admin.live-servers.*')
                    || request()->routeIs('admin.live-settings.*')
                    || request()->routeIs('admin.n8n.live-session-reports.*')
                    || request()->routeIs('admin.n8n.settings');
            @endphp
            <li x-data="{ open: {{ $liveOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-broadcast-tower w-5 text-center text-red-400"></i>
                        <span>{{ __('admin.live_sessions_and_tutors') }}</span>
                    </span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if(($isFull || $u->hasPermission('manage.live-sessions')) && Route::has('admin.classroom.index'))
                        <li>
                            <a href="{{ route('admin.classroom.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.classroom.*') ? 'active' : '' }}">
                                <i class="fas fa-headset"></i><span>{{ __('admin.admin_meeting') }}</span>
                            </a>
                        </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.live-sessions')) && Route::has('admin.live-sessions.index'))
                        <li>
                            <a href="{{ route('admin.live-sessions.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.live-sessions.*') ? 'active' : '' }}">
                                <i class="fas fa-video"></i><span>{{ __('admin.live_sessions') }}</span>
                            </a>
                        </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.live-sessions') || $u->hasPermission('manage.tutor-lessons')) && Route::has('admin.lesson-live-sessions.index'))
                        <li>
                            <a href="{{ route('admin.lesson-live-sessions.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.lesson-live-sessions.*') ? 'active' : '' }}">
                                <i class="fas fa-user-secret"></i><span>{{ __('admin.live_sessions_lessons') }}</span>
                            </a>
                        </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.live-sessions')) && Route::has('admin.live-recordings.index'))
                        <li>
                            <a href="{{ route('admin.live-recordings.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.live-recordings.*') ? 'active' : '' }}">
                                <i class="fas fa-play-circle"></i><span>{{ __('admin.live_recordings') }}</span>
                            </a>
                        </li>
                    @endif

                    @if(($isFull || $u->hasPermission('manage.live-sessions')) && Route::has('admin.n8n.live-session-reports.index'))
                        <li>
                            <a href="{{ route('admin.n8n.live-session-reports.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.n8n.live-session-reports.*') ? 'active' : '' }}">
                                <i class="fas fa-robot"></i><span>{{ __('admin.n8n_reports') }}</span>
                            </a>
                        </li>
                    @endif

                    @if(($isFull || $u->hasPermission('manage.live-servers')) && Route::has('admin.n8n.settings'))
                        <li>
                            <a href="{{ route('admin.n8n.settings') }}" class="sidebar-sub-link {{ request()->routeIs('admin.n8n.settings') ? 'active' : '' }}">
                                <i class="fas fa-plug"></i><span>{{ __('admin.n8n_integration') }}</span>
                            </a>
                        </li>
                    @endif

                    @if(($isFull || $u->hasPermission('manage.live-sessions')) && Route::has('admin.classroom-recordings.index'))
                        <li>
                            <a href="{{ route('admin.classroom-recordings.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.classroom-recordings.*') ? 'active' : '' }}">
                                <i class="fas fa-chalkboard"></i><span>{{ __('admin.classroom_recordings') }}</span>
                            </a>
                        </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.live-servers')) && Route::has('admin.live-servers.index'))
                        <li>
                            <a href="{{ route('admin.live-servers.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.live-servers.index') || request()->routeIs('admin.live-servers.create') || request()->routeIs('admin.live-servers.edit') ? 'active' : '' }}">
                                <i class="fas fa-server"></i><span>{{ __('admin.live_servers_short') }}</span>
                            </a>
                        </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.live-servers')) && Route::has('admin.live-servers.control'))
                        <li>
                            <a href="{{ route('admin.live-servers.control') }}" class="sidebar-sub-link {{ request()->routeIs('admin.live-servers.control') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt"></i><span>{{ __('admin.servers_dashboard') }}</span>
                            </a>
                        </li>
                    @endif
                    @if(($isFull || $u->hasPermission('manage.live-servers')) && Route::has('admin.live-settings.index'))
                        <li>
                            <a href="{{ route('admin.live-settings.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.live-settings.*') ? 'active' : '' }}">
                                <i class="fas fa-sliders-h"></i><span>{{ __('admin.live_settings') }}</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </li>
            @endif

            @endif

            @if($isFull || $u->hasPermission('manage.users') || $u->hasPermission('manage.tasks') || $u->hasPermission('manage.leaves') || $u->hasPermission('manage.instructor-requests') || $u->hasPermission('manage.employee-agreements') || $u->hasPermission('academic_supervision.manage'))
            <li class="sidebar-section-label">{{ __('admin.team_section') }}</li>
            {{-- إدارة الموظفين --}}
            @php $employeesOpen = request()->routeIs('admin.employees.*') || request()->routeIs('admin.employee-jobs.*') || request()->routeIs('admin.employee-tasks.*') || request()->routeIs('admin.leaves.*') || request()->routeIs('admin.tasks.*') || request()->routeIs('admin.instructor-requests.*') || request()->routeIs('admin.academic-supervision.*'); @endphp
            <li x-data="{ open: {{ $employeesOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-users-cog w-5 text-center text-cyan-400"></i><span>{{ __('admin.management') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('manage.users'))
                    <li><a href="{{ route('admin.employees.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}"><i class="fas fa-user-tie"></i><span>{{ __('admin.employees') }}</span></a></li>
                    <li><a href="{{ route('admin.employee-jobs.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.employee-jobs.*') ? 'active' : '' }}"><i class="fas fa-briefcase"></i><span>{{ __('admin.jobs') }}</span></a></li>
                    <li>
                        <a href="{{ route('admin.employee-tasks.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.employee-tasks.*') ? 'active' : '' }}">
                            <i class="fas fa-tasks"></i><span>{{ __('admin.employee_tasks') }}</span>
                            @php $pendingTasks = (int) ($sb['pending_tasks'] ?? 0); @endphp
                            @if($pendingTasks > 0)<span class="sidebar-badge bg-amber-400 text-amber-900">{{ $pendingTasks }}</span>@endif
                        </a>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('academic_supervision.manage'))
                    <li><a href="{{ route('admin.academic-supervision.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.academic-supervision.*') ? 'active' : '' }}"><i class="fas fa-user-graduate"></i><span>{{ __('admin.academic_supervision') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.tasks'))
                    <li>
                        <a href="{{ route('admin.tasks.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.tasks.*') ? 'active' : '' }}">
                            <i class="fas fa-chalkboard-teacher"></i><span>{{ __('admin.instructor_tasks') }}</span>
                            @php $pendingInstructorTasks = (int) ($sb['pending_instructor_tasks'] ?? 0); @endphp
                            @if($pendingInstructorTasks > 0)<span class="sidebar-badge bg-amber-500 text-white">{{ $pendingInstructorTasks }}</span>@endif
                        </a>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.instructor-requests'))
                    <li>
                        <a href="{{ route('admin.instructor-requests.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.instructor-requests.*') ? 'active' : '' }}">
                            <i class="fas fa-inbox"></i><span>{{ __('admin.instructor_requests_join') }}</span>
                            @php $pendingInstructorRequests = (int) ($sb['pending_instructor_requests'] ?? 0); @endphp
                            @if($pendingInstructorRequests > 0)<span class="sidebar-badge bg-amber-500 text-white">{{ $pendingInstructorRequests }}</span>@endif
                        </a>
                    </li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.leaves'))
                    <li>
                        <a href="{{ route('admin.leaves.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.leaves.*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-alt"></i><span>{{ __('admin.leaves') }}</span>
                            @php $pendingLeaves = (int) ($sb['pending_leaves'] ?? 0); @endphp
                            @if($pendingLeaves > 0)<span class="sidebar-badge bg-amber-400 text-amber-900">{{ $pendingLeaves }}</span>@endif
                        </a>
                    </li>
                    @endif
                </ul>
            </li>

            @endif

            @if($isFull || $u->hasPermission('view.statistics') || $u->hasPermission('manage.quality-control') || $u->hasPermission('manage.student-control'))
            {{-- الرقابة والجودة --}}
            @php $qualityControlOpen = request()->routeIs('admin.quality-control.*'); @endphp
            <li x-data="{ open: {{ $qualityControlOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-shield-alt w-5 text-center text-rose-400"></i><span>{{ __('admin.quality_supervision') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('manage.quality-control') || $u->hasPermission('view.statistics'))
                    <li><a href="{{ route('admin.quality-control.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.quality-control.index') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i><span>{{ __('admin.control_panel') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.quality-control') || $u->hasPermission('manage.student-control'))
                    <li><a href="{{ route('admin.quality-control.students') }}" class="sidebar-sub-link {{ request()->routeIs('admin.quality-control.students*') ? 'active' : '' }}"><i class="fas fa-user-graduate"></i><span>{{ __('admin.student_control') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('manage.quality-control'))
                    <li><a href="{{ route('admin.quality-control.instructors') }}" class="sidebar-sub-link {{ request()->routeIs('admin.quality-control.instructors*') ? 'active' : '' }}"><i class="fas fa-chalkboard-teacher"></i><span>{{ __('admin.instructor_control') }}</span></a></li>
                    <li><a href="{{ route('admin.quality-control.employees') }}" class="sidebar-sub-link {{ request()->routeIs('admin.quality-control.employees') ? 'active' : '' }}"><i class="fas fa-user-tie"></i><span>{{ __('admin.employee_control') }}</span></a></li>
                    <li><a href="{{ route('admin.quality-control.operations') }}" class="sidebar-sub-link {{ request()->routeIs('admin.quality-control.operations') ? 'active' : '' }}"><i class="fas fa-cogs"></i><span>{{ __('admin.operations_followup') }}</span></a></li>
                    @endif
                </ul>
            </li>

            @endif

            @if($isFull || $u->hasPermission('manage.certificates') || $u->hasPermission('manage.roles') || $u->hasPermission('manage.permissions') || $u->hasPermission('manage.tasks') || $u->hasPermission('manage.messages') || $u->hasPermission('view.statistics') || $u->hasPermission('view.reports') || $u->hasPermission('view.financial-reports') || $u->hasPermission('view.academic-reports'))
            <li class="sidebar-section-label">{{ __('admin.advanced_section') }}</li>
            @endif

            @if($isFull || $u->hasPermission('manage.certificates'))
            {{-- التحكم في الشهادات --}}
            @php $certificatesManagementOpen = request()->routeIs('admin.certificates.*'); @endphp
            <li x-data="{ open: {{ $certificatesManagementOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-certificate w-5 text-center text-yellow-400"></i><span>{{ __('admin.certificates_control') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    <li>
                        <a href="{{ route('admin.certificates.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.certificates.index') ? 'active' : '' }}">
                            <i class="fas fa-list"></i><span>{{ __('admin.certificates_list') }}</span>
                            @php $totalCertificates = (int) ($sb['total_certificates'] ?? 0); @endphp
                            @if($totalCertificates > 0)<span class="sidebar-badge bg-indigo-400 text-white">{{ $totalCertificates }}</span>@endif
                        </a>
                    </li>
                    <li><a href="{{ route('admin.certificates.create') }}" class="sidebar-sub-link {{ request()->routeIs('admin.certificates.create') ? 'active' : '' }}"><i class="fas fa-plus-circle"></i><span>{{ __('admin.issue_certificate') }}</span></a></li>
                    @php $pendingCertificates = (int) ($sb['pending_certificates'] ?? 0); @endphp
                    @if($pendingCertificates > 0)
                    <li>
                        <a href="{{ route('admin.certificates.index', ['status' => 'pending']) }}" class="sidebar-sub-link {{ request()->get('status') == 'pending' ? 'active' : '' }}">
                            <i class="fas fa-clock"></i><span>{{ __('admin.pending_certificates') }}</span>
                            <span class="sidebar-badge bg-amber-400 text-amber-900">{{ $pendingCertificates }}</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>

            @endif

            {{-- إدارة الصلاحيات والأدوار --}}
            @php $permissionsOpen = request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') || request()->routeIs('admin.user-permissions.*'); @endphp
            @php
                $canManagePermissions = auth()->check() && (
                    auth()->user()->hasPermission('users.permissions')
                    || auth()->user()->hasPermission('manage.roles')
                    || auth()->user()->hasPermission('manage.permissions')
                    || auth()->user()->hasPermission('manage.user-permissions')
                );
            @endphp
            @if($canManagePermissions)
            <li x-data="{ open: {{ $permissionsOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-shield-alt w-5 text-center"></i><span>{{ __('admin.permissions_roles') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    <li><a href="{{ route('admin.roles.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"><i class="fas fa-user-tag"></i><span>{{ __('admin.roles') }}</span></a></li>
                    <li><a href="{{ route('admin.permissions.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}"><i class="fas fa-key"></i><span>{{ __('admin.permissions') }}</span></a></li>
                    <li><a href="{{ route('admin.user-permissions.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.user-permissions.*') ? 'active' : '' }}"><i class="fas fa-user-shield"></i><span>{{ __('admin.user_permissions') }}</span></a></li>
                </ul>
            </li>
            @endif
            {{-- تم إخفاء: الصفحات الخارجية + الإدارة العليا بناءً على طلب العميل --}}

            {{-- إدارة المهام --}}
            @php $tasksActive = request()->routeIs('admin.tasks.*'); @endphp
            @if($isFull || $u->hasPermission('manage.tasks') || $u->hasPermission('view.tasks'))
            <li>
                <a href="{{ route('admin.tasks.index') }}" class="sidebar-link {{ $tasksActive ? 'active' : '' }}">
                    <i class="fas fa-list-check"></i>
                    <span>{{ __('admin.tasks') }}</span>
                </a>
            </li>
            @endif

            @if($isFull || $u->hasPermission('manage.messages'))
            {{-- الرسائل --}}
            @php $messagesActive = request()->routeIs('admin.messages.*'); @endphp
            <li>
                <a href="{{ route('admin.messages.index') }}" class="sidebar-link {{ $messagesActive ? 'active' : '' }}">
                    <i class="fas fa-envelope"></i>
                    <span>{{ __('admin.messages') }}</span>
                </a>
            </li>
            @endif

            @if($isFull || $u->hasPermission('view.statistics') || $u->hasPermission('view.reports') || $u->hasPermission('view.financial-reports') || $u->hasPermission('view.academic-reports'))
            {{-- التقارير الشاملة --}}
            @php $reportsOpen = request()->routeIs('admin.reports.*'); @endphp
            <li x-data="{ open: {{ $reportsOpen ? 'true' : 'false' }} }">
                <button @click="open = !open" class="sidebar-group-btn">
                    <span class="flex items-center gap-3"><i class="fas fa-file-excel w-5 text-center text-emerald-400"></i><span>{{ __('admin.comprehensive_reports') }}</span></span>
                    <i class="fas fa-chevron-down chevron" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <ul x-show="open" x-cloak class="mt-1 ms-3 space-y-0.5 border-s border-slate-200 ps-3">
                    @if($isFull || $u->hasPermission('view.reports') || $u->hasPermission('view.statistics'))
                    <li><a href="{{ route('admin.reports.index') }}" class="sidebar-sub-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i><span>{{ __('admin.reports_dashboard') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('view.reports') || $u->hasPermission('manage.users'))
                    <li><a href="{{ route('admin.reports.users') }}" class="sidebar-sub-link {{ request()->routeIs('admin.reports.users') ? 'active' : '' }}"><i class="fas fa-users"></i><span>{{ __('admin.user_reports') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('view.reports') || $u->hasPermission('manage.courses'))
                    <li><a href="{{ route('admin.reports.courses') }}" class="sidebar-sub-link {{ request()->routeIs('admin.reports.courses') ? 'active' : '' }}"><i class="fas fa-graduation-cap"></i><span>{{ __('admin.course_reports') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('view.financial-reports') || $u->hasPermission('manage.invoices'))
                    <li><a href="{{ route('admin.reports.financial') }}" class="sidebar-sub-link {{ request()->routeIs('admin.reports.financial') ? 'active' : '' }}"><i class="fas fa-money-bill-wave"></i><span>{{ __('admin.financial_reports') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('view.academic-reports') || $u->hasPermission('manage.courses'))
                    <li><a href="{{ route('admin.reports.academic') }}" class="sidebar-sub-link {{ request()->routeIs('admin.reports.academic') ? 'active' : '' }}"><i class="fas fa-book"></i><span>{{ __('admin.academic_reports') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('view.reports') || $u->hasPermission('view.activity-log'))
                    <li><a href="{{ route('admin.reports.activities') }}" class="sidebar-sub-link {{ request()->routeIs('admin.reports.activities') ? 'active' : '' }}"><i class="fas fa-history"></i><span>{{ __('admin.activity_reports') }}</span></a></li>
                    @endif
                    @if($isFull || $u->hasPermission('view.reports') || $u->hasPermission('view.statistics'))
                    <li><a href="{{ route('admin.reports.comprehensive') }}" class="sidebar-sub-link {{ request()->routeIs('admin.reports.comprehensive') ? 'active' : '' }}"><i class="fas fa-file-alt"></i><span>{{ __('admin.comprehensive_report') }}</span></a></li>
                    @endif
                </ul>
            </li>
            @endif
        </ul>
    </nav>

    <!-- Collapse Toggle (desktop only) -->
    <div class="hidden lg:flex px-3 py-2 flex-shrink-0 sidebar-foot border-t">
        <button @click="sidebarCollapsed = !sidebarCollapsed" class="sidebar-collapse-btn w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 text-xs">
            <i class="fas fa-chevron-right transition-transform duration-150" :class="sidebarCollapsed ? '' : 'rotate-180'"></i>
            <span class="sidebar-logo-text">{{ __('admin.collapse_sidebar') }}</span>
        </button>
    </div>

    <!-- User Info -->
    <div class="px-3 py-3 flex-shrink-0 sidebar-foot border-t">
        <div class="sidebar-user-wrap flex items-center gap-2.5 p-2.5 rounded-xl transition-colors">
            @if(auth()->user()->profile_image)
                <img src="{{ auth()->user()->profile_image_url }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-200 flex-shrink-0" onerror="this.style.display='none'; this.nextElementSibling?.classList.remove('hidden');">
                <div class="w-8 h-8 rounded-lg hidden flex items-center justify-center text-white font-bold text-xs flex-shrink-0" style="background: linear-gradient(135deg, var(--admin-primary), var(--admin-purple));">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
            @else
                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs flex-shrink-0" style="background: linear-gradient(135deg, var(--admin-primary), var(--admin-purple));">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>
            @endif
            <div class="sidebar-user-info flex-1 min-w-0">
                <p class="text-xs font-semibold text-slate-700 truncate leading-tight">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-slate-500 truncate leading-tight">{{ auth()->user()->phone }}</p>
            </div>
            <div class="sidebar-user-info w-1.5 h-1.5 bg-emerald-400 rounded-full ring-2 ring-emerald-400/20 flex-shrink-0"></div>
        </div>
    </div>
</div>
