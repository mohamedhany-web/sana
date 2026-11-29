@php
    $acc = $accordion ?? true;
    $fn = $filterNamespace ?? 'desk';
@endphp

<div class="m2g-acc{{ $acc ? '' : ' m2g-acc--flat' }}">
    <div class="m2g-acc__group" :class="openGroups.category !== false && 'is-open'">
        <button type="button" class="m2g-acc__head" @click="openGroups.category = !openGroups.category">
            <span>{{ __('public.filter_category') }}</span>
            <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="m2g-acc__body" x-show="openGroups.category !== false">
            <label class="m2g-check">
                <input type="radio" name="catFilter-{{ $fn }}" value="" x-model="selectedCategoryId">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.all_course_categories') }}</span>
                <span class="m2g-check__count" x-text="courses.length"></span>
            </label>
            <template x-for="cat in categories" :key="'f-cat-' + cat.id">
                <label class="m2g-check">
                    <input type="radio" name="catFilter-{{ $fn }}" :value="String(cat.id)" x-model="selectedCategoryId">
                    <span class="m2g-check__box" aria-hidden="true"></span>
                    <span class="m2g-check__label" x-text="cat.name"></span>
                    <span class="m2g-check__count" x-text="countForCategory(cat.id)"></span>
                </label>
            </template>
        </div>
    </div>

    <div class="m2g-acc__group" x-show="subjects.length > 0" :class="openGroups.subject !== false && 'is-open'">
        <button type="button" class="m2g-acc__head" @click="openGroups.subject = !openGroups.subject">
            <span>{{ __('public.filter_subject') }}</span>
            <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="m2g-acc__body" x-show="openGroups.subject !== false">
            <label class="m2g-check">
                <input type="radio" name="subjFilter-{{ $fn }}" value="" x-model="selectedSubjectId">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.filter_all') }}</span>
            </label>
            <template x-for="s in subjects" :key="'f-sub-' + s.id">
                <label class="m2g-check">
                    <input type="radio" name="subjFilter-{{ $fn }}" :value="String(s.id)" x-model="selectedSubjectId">
                    <span class="m2g-check__box" aria-hidden="true"></span>
                    <span class="m2g-check__label" x-text="s.name"></span>
                </label>
            </template>
        </div>
    </div>

    <div class="m2g-acc__group" x-show="years.length > 0" :class="openGroups.year && 'is-open'">
        <button type="button" class="m2g-acc__head" @click="openGroups.year = !openGroups.year">
            <span>{{ __('public.filter_grade') }}</span>
            <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="m2g-acc__body" x-show="openGroups.year">
            <label class="m2g-check">
                <input type="radio" name="yearFilter-{{ $fn }}" value="" x-model="selectedYearId">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.filter_all') }}</span>
            </label>
            <template x-for="y in years" :key="'f-year-' + y.id">
                <label class="m2g-check">
                    <input type="radio" name="yearFilter-{{ $fn }}" :value="String(y.id)" x-model="selectedYearId">
                    <span class="m2g-check__box" aria-hidden="true"></span>
                    <span class="m2g-check__label" x-text="y.name"></span>
                </label>
            </template>
        </div>
    </div>

    <div class="m2g-acc__group" :class="openGroups.level && 'is-open'">
        <button type="button" class="m2g-acc__head" @click="openGroups.level = !openGroups.level">
            <span>{{ __('public.filter_level') }}</span>
            <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="m2g-acc__body" x-show="openGroups.level">
            <label class="m2g-check">
                <input type="radio" name="levelFilter-{{ $fn }}" value="" x-model="selectedLevel">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.filter_all') }}</span>
            </label>
            <label class="m2g-check">
                <input type="radio" name="levelFilter-{{ $fn }}" value="beginner" x-model="selectedLevel">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.level_beginner') }}</span>
            </label>
            <label class="m2g-check">
                <input type="radio" name="levelFilter-{{ $fn }}" value="intermediate" x-model="selectedLevel">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.level_intermediate') }}</span>
            </label>
            <label class="m2g-check">
                <input type="radio" name="levelFilter-{{ $fn }}" value="advanced" x-model="selectedLevel">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.level_advanced') }}</span>
            </label>
        </div>
    </div>

    <div class="m2g-acc__group" x-show="instructors.length > 0" :class="openGroups.instructor && 'is-open'">
        <button type="button" class="m2g-acc__head" @click="openGroups.instructor = !openGroups.instructor">
            <span>{{ __('public.filter_instructor') }}</span>
            <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="m2g-acc__body" x-show="openGroups.instructor">
            <label class="m2g-check">
                <input type="radio" name="instFilter-{{ $fn }}" value="" x-model="selectedInstructorId">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.filter_all') }}</span>
            </label>
            <template x-for="inst in instructors" :key="'f-inst-' + inst.id">
                <label class="m2g-check">
                    <input type="radio" name="instFilter-{{ $fn }}" :value="String(inst.id)" x-model="selectedInstructorId">
                    <span class="m2g-check__box" aria-hidden="true"></span>
                    <span class="m2g-check__label" x-text="inst.name"></span>
                </label>
            </template>
        </div>
    </div>

    <div class="m2g-acc__group" :class="openGroups.price !== false && 'is-open'">
        <button type="button" class="m2g-acc__head" @click="openGroups.price = !openGroups.price">
            <span>{{ __('public.filter_price') }}</span>
            <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="m2g-acc__body" x-show="openGroups.price !== false">
            <label class="m2g-check">
                <input type="radio" name="priceFilter-{{ $fn }}" value="all" x-model="priceFilter">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.filter_all') }}</span>
            </label>
            <label class="m2g-check">
                <input type="radio" name="priceFilter-{{ $fn }}" value="free" x-model="priceFilter">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.free_price') }}</span>
            </label>
            <label class="m2g-check">
                <input type="radio" name="priceFilter-{{ $fn }}" value="paid" x-model="priceFilter">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.filter_paid') }}</span>
            </label>
        </div>
    </div>

    <div class="m2g-acc__group" :class="openGroups.duration && 'is-open'">
        <button type="button" class="m2g-acc__head" @click="openGroups.duration = !openGroups.duration">
            <span>{{ __('public.filter_duration') }}</span>
            <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="m2g-acc__body" x-show="openGroups.duration">
            <label class="m2g-check">
                <input type="radio" name="durationFilter-{{ $fn }}" value="all" x-model="durationFilter">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.filter_duration_any') }}</span>
            </label>
            <label class="m2g-check">
                <input type="radio" name="durationFilter-{{ $fn }}" value="short" x-model="durationFilter">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.filter_duration_short') }}</span>
            </label>
            <label class="m2g-check">
                <input type="radio" name="durationFilter-{{ $fn }}" value="medium" x-model="durationFilter">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.filter_duration_medium') }}</span>
            </label>
            <label class="m2g-check">
                <input type="radio" name="durationFilter-{{ $fn }}" value="long" x-model="durationFilter">
                <span class="m2g-check__box" aria-hidden="true"></span>
                <span class="m2g-check__label">{{ __('public.filter_duration_long') }}</span>
            </label>
        </div>
    </div>
</div>

<button type="button" class="m2g-pub-cat-reset" @click="resetFilters()" x-show="hasActiveFilters" x-cloak>
    <i class="fas fa-rotate-left"></i> {{ __('public.filter_reset') }}
</button>
