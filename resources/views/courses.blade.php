@php
    $brand = config('app.name', 'math2go');
    $catalogIsEmpty = (bool) ($catalogIsEmpty ?? true);
    // Always render the store shelf UI (search + side filters + grid), even with 0 courses.
    $catalogShowLaunch = false;
    $catalogShowCatalog = true;
    $categoriesJson = ($courseFilterCategories ?? collect())->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values();
    $yearsJson = ($academicYears ?? collect())->map(fn ($y) => ['id' => $y->id, 'name' => $y->name])->values();
    $subjectsJson = ($academicSubjects ?? collect())->map(fn ($s) => ['id' => $s->id, 'name' => $s->name])->values();
    $pageTitle = !empty($savedOnly)
        ? __('public.saved_courses_page_title')
        : __('public.courses_explore_page_title');
    $pageDesc = !empty($savedOnly)
        ? __('public.saved_courses_subtitle')
        : __('public.courses_subtitle');
@endphp
<!DOCTYPE html>
@php
    $htmlLang = $htmlLang ?? (str_starts_with((string) app()->getLocale(), 'en') ? 'en' : 'ar');
    $htmlDir = $htmlDir ?? ($htmlLang === 'en' ? 'ltr' : 'rtl');
@endphp
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ $pageTitle }} — {{ $brand }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta name="theme-color" content="#2A1050">
    <link rel="canonical" href="{{ url('/courses') }}">
    @include('partials.favicon-links')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @include('partials.rtl-base')
    @include('landing.m2g.theme')
    @include('landing.m2g.courses-catalog-theme')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="{{ asset('js/course-favorites.js') }}"></script>
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="m2g-pub-home m2g-pub-courses-page m2g-catalog--recorded{{ $catalogShowLaunch ? ' m2g-pub-courses-page--launch' : '' }}"
      x-data="m2gCoursesCatalog({
        courses: @js($courses ?? []),
        categories: @js($categoriesJson),
        years: @js($yearsJson),
        subjects: @js($subjectsJson),
        instructors: @js($instructors ?? []),
        catalogCategories: @js($catalogCategories ?? []),
        savedIds: @js($savedCourseIds ?? []),
        initialCategoryId: @js($initialCategoryId ?? ''),
        initialSubjectId: @js($initialSubjectId ?? ''),
        initialYearId: @js($initialYearId ?? ''),
        savedOnly: @json(!empty($savedOnly)),
        currency: @js(__('public.currency')),
        labels: {
          free: @js(__('public.free_price')),
          featured: @js(__('public.featured_badge')),
          viewDetails: @js(__('public.view_details')),
          contactSupport: @js(__('public.course_contact_support')),
          contactPrice: @js(__('public.contact_for_price')),
          noResults: @js(!empty($savedOnly) ? __('public.saved_courses_empty') : __('public.no_results')),
          noResultsHint: @js(!empty($savedOnly) ? __('public.saved_courses_empty_hint') : __('public.no_results_hint')),
          browseAll: @js(__('public.browse_all_courses')),
          lecture: @js(__('public.lecture_single')),
          hours: @js(__('public.hours')),
          save: @js(__('public.course_save')),
          unsave: @js(__('public.course_unsave')),
          progress: @js(__('public.course_progress_label')),
          continueLearning: @js(__('public.continue_learning')),
          startNow: @js(__('public.start_now')),
          instructor: @js(__('public.filter_instructor')),
          teacherFallback: @js(__('public.home_teacher_fallback')),
          descFallback: @js(__('public.course_desc_fallback')),
          courseSingular: @js(__('public.course_singular')),
          courseFeaturedStat: @js(__('public.course_featured_stat')),
          filteredResultsSuffix: @js(__('public.filtered_results_suffix')),
          showResults: @js(__('public.show_results_count', ['count' => '__COUNT__'])),
          availablePrograms: @js(__('public.catalog_available_programs')),
          sortBy: @js(__('public.catalog_sort_by')),
          sortFeatured: @js(__('public.catalog_sort_featured')),
          sortPopular: @js(__('public.catalog_sort_popular')),
          sortNewest: @js(__('public.catalog_sort_newest')),
          sortPriceAsc: @js(__('public.catalog_sort_price_asc')),
          sortPriceDesc: @js(__('public.catalog_sort_price_desc')),
          viewGrid: @js(__('public.catalog_view_grid')),
          viewList: @js(__('public.catalog_view_list')),
          perPage: @js(__('public.catalog_per_page')),
        }
      })">

<div id="m2g-pub-scroll-progress"></div>
@include('landing.m2g.navbar')

{{-- Sticky mobile search --}}
@if($catalogShowCatalog)
<div class="m2g-pub-cat-sticky" :class="stickySearch && 'is-visible'" x-cloak>
    <div class="m2g-pub-container">
        <div class="m2g-pub-cat-sticky__row">
            <div style="position:relative;flex:1;min-width:0">
                <i class="fas fa-search" style="position:absolute;inset-inline-start:14px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:0.85rem"></i>
                <input type="search" class="m2g-pub-cat-sticky__input" x-model="searchQuery" placeholder="{{ __('public.search_course_placeholder_mobile') }}" aria-label="{{ __('public.search_btn') }}">
            </div>
            <button type="button" class="m2g-pub-cat-sticky__filter-btn" @click="filterSheetOpen = true" aria-label="{{ __('public.filter_btn') }}">
                <i class="fas fa-sliders"></i>
                <span class="m2g-pub-cat-sticky__dot" x-show="hasActiveFilters" x-cloak></span>
            </button>
        </div>
    </div>
</div>
@endif

<main class="m2g-pub-cat-page m2g-store">

    {{-- STORE TOP: path + search + quick pills --}}
    <section class="m2g-store-top" id="cat-hero">
        <div class="m2g-pub-container">
            <nav class="m2g-pub-cat-hero__breadcrumb" aria-label="{{ __('public.breadcrumb_aria') }}">
                <a href="{{ route('home') }}">{{ __('public.home') }}</a>
                <i class="fas fa-chevron-{{ app()->getLocale() === 'en' ? 'right' : 'left' }}" style="font-size:0.6rem;opacity:0.5"></i>
                <span>{{ $pageTitle }}</span>
            </nav>

            @unless(!empty($savedOnly))
                @include('landing.m2g.partials.catalog-path-switcher', ['active' => 'recorded'])
            @endunless

            <form class="m2g-store-search" @submit.prevent="scrollToCatalog()">
                <div class="m2g-store-search__field">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <input type="search"
                           x-model="searchQuery"
                           placeholder="{{ __('public.search_course_placeholder') }}"
                           aria-label="{{ __('public.search_courses_aria') }}">
                </div>
                <button type="submit" class="m2g-store-search__btn">{{ __('public.search_btn') }}</button>
            </form>

            @unless(!empty($savedOnly))
            <div class="m2g-store-pills" role="list">
                <button type="button" class="m2g-store-pill" role="listitem"
                        :class="selectedCategoryId === '' && 'is-active'"
                        @click="selectedCategoryId = ''">
                    {{ __('public.all_course_categories') }}
                </button>
                <template x-for="cat in categories" :key="'pill-' + cat.id">
                    <button type="button" class="m2g-store-pill" role="listitem"
                            :class="selectedCategoryId === String(cat.id) && 'is-active'"
                            @click="selectCategory(cat.id)"
                            x-text="cat.name"></button>
                </template>
            </div>
            @endunless
        </div>
    </section>

    {{-- STORE SHELF --}}
    @if($catalogShowCatalog)
    <section class="m2g-pub-cat-catalog m2g-store-shelf" id="all-courses">
        <div class="m2g-pub-container">
            <div class="m2g-pub-cat-layout m2g-store-layout">
                <aside class="m2g-pub-cat-sidebar m2g-store-sidebar">
                    <h3 class="m2g-pub-cat-sidebar__title">{{ __('public.filter_results_title') }}</h3>
                    @include('landing.m2g.courses.catalog-filters', ['filterNamespace' => 'desk'])
                </aside>

                <div class="m2g-pub-cat-results m2g-store-results">
                    <div class="m2g-store-toolbar">
                        <p class="m2g-store-toolbar__count">
                            {{ __('public.catalog_available_programs') }}:
                            <strong x-text="filteredCourses.length">0</strong>
                            <span x-text="labels.courseSingular"></span>
                        </p>
                        <div class="m2g-store-toolbar__controls">
                            <button type="button" class="m2g-pub-cat-filter-mobile-btn m2g-store-filter-btn" @click="filterSheetOpen = true">
                                <i class="fas fa-sliders"></i> {{ __('public.filter_btn') }}
                            </button>
                            <label class="m2g-store-sort">
                                <span>{{ __('public.catalog_sort_by') }}</span>
                                <select x-model="sortBy" aria-label="{{ __('public.catalog_sort_by') }}">
                                    <option value="featured">{{ __('public.catalog_sort_featured') }}</option>
                                    <option value="popular">{{ __('public.catalog_sort_popular') }}</option>
                                    <option value="newest">{{ __('public.catalog_sort_newest') }}</option>
                                    <option value="price_asc">{{ __('public.catalog_sort_price_asc') }}</option>
                                    <option value="price_desc">{{ __('public.catalog_sort_price_desc') }}</option>
                                </select>
                            </label>
                            <div class="m2g-store-views" role="group" aria-label="{{ __('public.catalog_view_grid') }}">
                                <button type="button" class="m2g-store-view" :class="viewMode === 'grid' && 'is-active'" @click="viewMode = 'grid'" :aria-label="labels.viewGrid" :aria-pressed="viewMode === 'grid'">
                                    <i class="fas fa-th-large"></i>
                                </button>
                                <button type="button" class="m2g-store-view" :class="viewMode === 'list' && 'is-active'" @click="viewMode = 'list'" :aria-label="labels.viewList" :aria-pressed="viewMode === 'list'">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="m2g-store-grid" :class="viewMode === 'list' && 'is-list'" x-show="pagedCourses.length > 0">
                        <template x-for="course in pagedCourses" :key="course.id">
                            @include('landing.m2g.partials.course-card-store-alpine')
                        </template>
                    </div>

                    <div class="m2g-pub-cat-empty" x-show="filteredCourses.length === 0" x-cloak>
                        <div class="m2g-pub-cat-empty__icon"><i class="fas fa-magnifying-glass"></i></div>
                        <h3 style="font-weight:900;margin:0 0 8px" x-text="labels.noResults"></h3>
                        <p style="color:var(--muted);font-size:0.9rem;margin:0 0 20px" x-text="labels.noResultsHint"></p>
                        <button type="button" class="m2g-pub-btn m2g-pub-btn--yellow" @click="resetFilters()" x-text="labels.browseAll"></button>
                    </div>

                    <div class="m2g-store-foot" x-show="filteredCourses.length > 0" x-cloak>
                        <label class="m2g-store-pagesize">
                            <select x-model.number="pageSize" @change="page = 1">
                                <option value="12">12 {{ __('public.catalog_per_page') }}</option>
                                <option value="24">24 {{ __('public.catalog_per_page') }}</option>
                                <option value="48">48 {{ __('public.catalog_per_page') }}</option>
                            </select>
                        </label>
                        <div class="m2g-store-pager" x-show="totalPages > 1">
                            <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page <= 1"><i class="fas fa-chevron-{{ app()->getLocale() === 'en' ? 'left' : 'right' }}"></i></button>
                            <span x-text="page + ' / ' + totalPages"></span>
                            <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page >= totalPages"><i class="fas fa-chevron-{{ app()->getLocale() === 'en' ? 'right' : 'left' }}"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if(empty($savedOnly))
    <section class="m2g-pub-cat-cta">
        <div class="m2g-pub-container">
            <div class="m2g-pub-cat-cta__inner">
                <div>
                    <h2>{{ __('public.pricing_cta_title') }}</h2>
                    <p>{{ __('public.pricing_cta_sub') }}</p>
                </div>
                <div class="m2g-pub-cat-cta__actions">
                    <a href="{{ route('register') }}" class="m2g-pub-btn m2g-pub-btn--yellow">{{ __('public.courses_launch_cta_book') }}</a>
                    <a href="{{ route('public.pricing') }}" class="m2g-pub-btn m2g-pub-btn--white-outline">{{ __('public.packages_link') }}</a>
                </div>
            </div>
        </div>
    </section>
    @endif
</main>

@if($catalogShowCatalog)
{{-- Mobile filter sheet --}}
<div class="m2g-pub-cat-sheet-backdrop" :class="filterSheetOpen && 'is-open'" @click="filterSheetOpen = false" x-cloak></div>
<div class="m2g-pub-cat-sheet" :class="filterSheetOpen && 'is-open'" x-cloak role="dialog" aria-label="{{ __('public.filter_courses_aria') }}">
    <div class="m2g-pub-cat-sheet__handle"></div>
    <div class="m2g-pub-cat-sheet__head">
        <h3>{{ __('public.filter_courses_title') }}</h3>
        <button type="button" class="m2g-pub-cat-sheet__close" @click="filterSheetOpen = false" aria-label="{{ __('public.close_btn') }}"><i class="fas fa-times"></i></button>
    </div>
    @include('landing.m2g.courses.catalog-filters', ['filterNamespace' => 'mobile'])
    <button type="button" class="m2g-pub-cat-sheet__apply" @click="filterSheetOpen = false" x-text="labels.showResults.replace('__COUNT__', filteredCourses.length)"></button>
</div>
@endif

@include('landing.m2g.footer')

<script>
function m2gCoursesCatalog(config) {
    return {
        ...config,
        searchQuery: (typeof URLSearchParams !== 'undefined'
            ? (new URLSearchParams(window.location.search).get('q') || '')
            : ''),
        selectedCategoryId: config.initialCategoryId ? String(config.initialCategoryId) : '',
        selectedYearId: config.initialYearId ? String(config.initialYearId) : '',
        selectedSubjectId: config.initialSubjectId ? String(config.initialSubjectId) : '',
        selectedLevel: '',
        selectedInstructorId: '',
        priceFilter: 'all',
        durationFilter: 'all',
        filterSheetOpen: false,
        stickySearch: false,
        sortBy: 'featured',
        viewMode: 'grid',
        pageSize: 24,
        page: 1,
        openGroups: {
            category: true,
            subject: true,
            year: false,
            level: false,
            instructor: false,
            price: true,
            duration: false,
        },

        init() {
            const self = this;
            window.addEventListener('scroll', function () {
                const hero = document.getElementById('cat-hero');
                if (hero) self.stickySearch = window.scrollY > hero.offsetHeight - 80;
            }, { passive: true });

            this.$watch('searchQuery', () => { this.page = 1; });
            this.$watch('selectedCategoryId', () => { this.page = 1; });
            this.$watch('selectedYearId', () => { this.page = 1; });
            this.$watch('selectedSubjectId', () => { this.page = 1; });
            this.$watch('selectedLevel', () => { this.page = 1; });
            this.$watch('selectedInstructorId', () => { this.page = 1; });
            this.$watch('priceFilter', () => { this.page = 1; });
            this.$watch('durationFilter', () => { this.page = 1; });
            this.$watch('sortBy', () => { this.page = 1; });

            if (window.M2GCourseFavorites) {
                window.M2GCourseFavorites.init({
                    authenticated: @json(auth()->check()),
                    loginUrl: @json(route('login')),
                    toggleUrlTemplate: @json(url('/saved-courses/__ID__/toggle')),
                    syncUrl: @json(route('public.saved-courses.sync')),
                    savedIds: config.savedIds,
                });
            }

            if (config.initialCategoryId || config.initialSubjectId || this.searchQuery) {
                setTimeout(() => this.scrollToCatalog(), 400);
            }
        },

        get hasActiveFilters() {
            return this.searchQuery.trim() !== '' || this.selectedCategoryId !== '' ||
                this.selectedYearId !== '' || this.selectedSubjectId !== '' ||
                this.selectedLevel !== '' || this.selectedInstructorId !== '' ||
                this.priceFilter !== 'all' || this.durationFilter !== 'all';
        },

        get featuredCourses() {
            return this.courses.filter(c => c.is_featured).slice(0, 3);
        },

        get filteredCourses() {
            const q = this.searchQuery.toLowerCase().trim();
            const list = this.courses.filter(c => this.matchesFilters(c, q));
            return this.sortCourses(list);
        },

        get totalPages() {
            return Math.max(1, Math.ceil(this.filteredCourses.length / this.pageSize));
        },

        get pagedCourses() {
            const start = (this.page - 1) * this.pageSize;
            return this.filteredCourses.slice(start, start + this.pageSize);
        },

        sortCourses(list) {
            const arr = list.slice();
            const priceOf = (c) => {
                if (c.is_free || !c.price || c.price <= 0) return 0;
                return Number(c.sale_price != null && c.has_promo_price ? c.sale_price : c.price) || 0;
            };
            switch (this.sortBy) {
                case 'popular':
                    return arr.sort((a, b) => (b.students_count || 0) - (a.students_count || 0));
                case 'newest':
                    return arr.sort((a, b) => Number(b.id) - Number(a.id));
                case 'price_asc':
                    return arr.sort((a, b) => priceOf(a) - priceOf(b));
                case 'price_desc':
                    return arr.sort((a, b) => priceOf(b) - priceOf(a));
                case 'featured':
                default:
                    return arr.sort((a, b) => {
                        const af = a.is_featured ? 1 : 0;
                        const bf = b.is_featured ? 1 : 0;
                        if (bf !== af) return bf - af;
                        return (b.students_count || 0) - (a.students_count || 0);
                    });
            }
        },

        matchesFilters(c, q) {
            if (q) {
                const hay = [c.title, c.description, c.instructor && c.instructor.name, c.course_category && c.course_category.name, c.academic_subject && c.academic_subject.name]
                    .filter(Boolean).join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            if (this.selectedCategoryId && String(c.course_category_id || '') !== String(this.selectedCategoryId)) return false;
            if (this.selectedYearId && String(c.academic_year_id || '') !== String(this.selectedYearId)) return false;
            if (this.selectedSubjectId && String(c.academic_subject_id || '') !== String(this.selectedSubjectId)) return false;
            if (this.selectedLevel && !this.levelMatches(c.level, this.selectedLevel)) return false;
            if (this.selectedInstructorId && String(c.instructor_id || '') !== String(this.selectedInstructorId)) return false;
            if (this.priceFilter === 'free' && !c.is_free) return false;
            if (this.priceFilter === 'paid' && c.is_free) return false;
            if (this.durationFilter === 'short' && (c.duration_hours > 10 || !c.duration_hours)) return false;
            if (this.durationFilter === 'medium' && (c.duration_hours <= 10 || c.duration_hours > 30)) return false;
            if (this.durationFilter === 'long' && c.duration_hours <= 30) return false;
            return true;
        },

        countForCategory(id) {
            return this.courses.filter(c => String(c.course_category_id || '') === String(id)).length;
        },

        selectCategory(id) {
            this.selectedCategoryId = String(id);
            this.scrollToCatalog();
        },

        resetFilters() {
            this.searchQuery = '';
            this.selectedCategoryId = '';
            this.selectedYearId = '';
            this.selectedSubjectId = '';
            this.selectedLevel = '';
            this.selectedInstructorId = '';
            this.priceFilter = 'all';
            this.durationFilter = 'all';
            this.filterSheetOpen = false;
            this.page = 1;
        },

        scrollToCatalog() {
            document.getElementById('all-courses')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        },

        courseUrl(id) { return @json(url('/course')) + '/' + id; },
        cardImage(c) { return c.card_image_url || c.thumbnail_url || ''; },
        catLabel(c) { return (c.course_category && c.course_category.name) || (c.academic_subject && c.academic_subject.name) || ''; },
        formatCount(n) { return (n || 0).toLocaleString('ar-EG'); },

        levelMatches(level, selected) {
            const lv = level || 'beginner';
            const groups = {
                beginner: ['beginner', ''],
                intermediate: ['intermediate', 'medium'],
                advanced: ['advanced', 'expert'],
            };
            return (groups[selected] || [selected]).includes(lv);
        },

        priceHtml(c) {
            if (c.contact_support_for_pricing) return 'whatsapp';
            if (c.is_free || !c.price || c.price <= 0) return 'free';
            if (c.has_promo_price && c.sale_price < c.price) return 'sale';
            return 'normal';
        },

        priceLabel(c) {
            const t = this.priceHtml(c);
            if (t === 'free') return this.labels.free;
            if (t === 'whatsapp') return '<i class="fab fa-whatsapp"></i>';
            const p = c.sale_price != null ? c.sale_price : c.price;
            return p + ' ' + this.currency;
        },

        isSaved(id) { return this.savedIds.includes(Number(id)); },

        toggleFavorite(id, event) {
            const self = this;
            if (!window.M2GCourseFavorites) return;
            window.M2GCourseFavorites.toggle(id, event.currentTarget, function (data) {
                if (data && data.ids) self.savedIds = data.ids.map(Number);
            });
        },
    };
}
</script>
@include('landing.m2g.scripts')
@include('partials.pwa-service-worker')
</body>
</html>
