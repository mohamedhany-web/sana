{{-- Store-shelf course card (grid/list) — Alpine x-for="course in ..." --}}
<article class="m2g-store-card" :class="viewMode === 'list' && 'm2g-store-card--list'">
    <a :href="courseUrl(course.id)" class="m2g-store-card__media" tabindex="-1" aria-hidden="true">
        <img :src="cardImage(course)" :alt="course.title" loading="lazy"
             onerror="this.style.opacity='0'">
        <button type="button"
                class="m2g-store-card__fav"
                :class="isSaved(course.id) && 'is-saved'"
                :aria-label="isSaved(course.id) ? labels.unsave : labels.save"
                @click.prevent="toggleFavorite(course.id, $event)">
            <i class="fa-heart" :class="isSaved(course.id) ? 'fas' : 'far'"></i>
        </button>
    </a>
    <div class="m2g-store-card__body">
        <span class="m2g-store-card__tag" x-show="catLabel(course)" x-text="catLabel(course)"></span>
        <h3 class="m2g-store-card__title">
            <a :href="courseUrl(course.id)" x-text="course.title"></a>
        </h3>
        <p class="m2g-store-card__meta">
            <span x-show="course.instructor" x-text="course.instructor ? course.instructor.name : ''"></span>
            <span x-show="course.instructor && course.lectures_count"> · </span>
            <span x-show="course.lectures_count" x-text="(course.lectures_count || 0) + ' ' + labels.lecture"></span>
            <span x-show="(course.instructor || course.lectures_count) && course.duration_hours"> · </span>
            <span x-show="course.duration_hours" x-text="course.duration_hours + ' ' + labels.hours"></span>
        </p>
        <div class="m2g-store-card__foot">
            <span class="m2g-store-card__price">
                <template x-if="priceHtml(course) === 'free'">
                    <span x-text="labels.free"></span>
                </template>
                <template x-if="priceHtml(course) === 'whatsapp'">
                    <span x-text="labels.contactPrice"></span>
                </template>
                <template x-if="priceHtml(course) === 'sale' || priceHtml(course) === 'normal'">
                    <span x-html="priceLabel(course)"></span>
                </template>
            </span>
            <a :href="courseUrl(course.id)" class="m2g-store-card__link">
                {{ __('public.view_details') }}
                <i class="fas fa-arrow-{{ app()->getLocale() === 'en' ? 'right' : 'left' }}"></i>
            </a>
        </div>
    </div>
</article>
