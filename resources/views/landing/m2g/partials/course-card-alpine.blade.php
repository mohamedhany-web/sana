{{--
    Premium course card — Alpine.js
    Usage: inside x-for="course in ..." on a page with m2gCoursesCatalog helpers
    Optional: add class m2g-pub-course-card--featured on the article for featured variant
--}}
<article class="m2g-pub-course-card"
         :class="course.is_featured && 'm2g-pub-course-card--featured'">
    <div class="m2g-pub-course-card__media">
        <a :href="courseUrl(course.id)" class="m2g-pub-course-card__img-link" tabindex="-1" aria-hidden="true">
            <img :src="cardImage(course)" :alt="course.title" loading="lazy">
        </a>
        <div class="m2g-pub-course-card__shine" aria-hidden="true"></div>
        <div class="m2g-pub-course-card__badges">
            <span class="m2g-pub-course-card__badge m2g-pub-course-card__badge--subject"
                  x-text="catLabel(course)" x-show="catLabel(course)"></span>
            <span class="m2g-pub-course-card__badge m2g-pub-course-card__badge--level"
                  x-text="course.level_label"></span>
            <span class="m2g-pub-course-card__badge m2g-pub-course-card__badge--featured"
                  x-show="course.is_featured" x-text="labels.featured"></span>
        </div>
        <button type="button"
                class="m2g-pub-course-card__fav"
                :class="isSaved(course.id) && 'is-saved'"
                :aria-label="isSaved(course.id) ? labels.unsave : labels.save"
                @click.prevent="toggleFavorite(course.id, $event)">
            <i class="fa-heart" :class="isSaved(course.id) ? 'fas' : 'far'"></i>
        </button>
    </div>

    <div class="m2g-pub-course-card__body">
        <h3 class="m2g-pub-course-card__title">
            <a :href="courseUrl(course.id)" x-text="course.title"></a>
        </h3>
        <p class="m2g-pub-course-card__desc"
           x-text="(course.description || labels.descFallback).substring(0, 110)"></p>

        <div class="m2g-pub-course-card__instructor" x-show="course.instructor">
            <template x-if="course.instructor && course.instructor.avatar_url">
                <img class="m2g-pub-course-card__avatar" :src="course.instructor.avatar_url" alt="">
            </template>
            <template x-if="course.instructor && !course.instructor.avatar_url">
                <span class="m2g-pub-course-card__avatar m2g-pub-course-card__avatar--initial"
                      x-text="(course.instructor && course.instructor.name ? course.instructor.name : labels.teacherFallback).charAt(0)"></span>
            </template>
            <div class="m2g-pub-course-card__instructor-info">
                <span class="m2g-pub-course-card__instructor-label" x-text="labels.instructor"></span>
                <span class="m2g-pub-course-card__instructor-name" x-text="course.instructor ? course.instructor.name : labels.teacherFallback"></span>
            </div>
        </div>

        <div class="m2g-pub-course-card__stats">
            <span class="m2g-pub-course-card__stat m2g-pub-course-card__stat--rating"
                  x-show="course.rating && (course.reviews_count || 0) > 0">
                <i class="fas fa-star"></i>
                <strong x-text="course.rating"></strong>
            </span>
            <span class="m2g-pub-course-card__stat" x-show="(course.students_count || 0) > 0">
                <i class="fas fa-users"></i>
                <span x-text="formatCount(course.students_count)"></span>
            </span>
            <span class="m2g-pub-course-card__stat" x-show="course.duration_hours">
                <i class="far fa-clock"></i>
                <span x-text="course.duration_hours + ' ' + labels.hours"></span>
            </span>
            <span class="m2g-pub-course-card__stat" x-show="course.lectures_count">
                <i class="fas fa-layer-group"></i>
                <span x-text="course.lectures_count + ' ' + labels.lecture"></span>
            </span>
        </div>
    </div>

    <div class="m2g-pub-course-card__footer">
        <div class="m2g-pub-course-card__progress" x-show="course.is_enrolled">
            <div class="m2g-pub-course-card__progress-head">
                <span x-text="labels.progress"></span>
                <strong x-text="Math.round(course.enrollment_progress || 0) + '%'"></strong>
            </div>
            <div class="m2g-pub-course-card__progress-track">
                <span :style="'width:' + (course.enrollment_progress || 0) + '%'"></span>
            </div>
        </div>
        <div class="m2g-pub-course-card__actions">
            <div class="m2g-pub-course-card__price-wrap">
                <template x-if="priceHtml(course) === 'free'">
                    <span class="m2g-pub-course-card__price m2g-pub-course-card__price--free">
                        <i class="fas fa-gift"></i> <span x-text="labels.free"></span>
                    </span>
                </template>
                <template x-if="priceHtml(course) === 'whatsapp'">
                    <span class="m2g-pub-course-card__price m2g-pub-course-card__price--contact">
                        <i class="fab fa-whatsapp"></i> <span x-text="labels.contactPrice"></span>
                    </span>
                </template>
                <template x-if="priceHtml(course) === 'sale' || priceHtml(course) === 'normal'">
                    <span class="m2g-pub-course-card__price" x-html="priceLabel(course)"></span>
                </template>
            </div>
            <a :href="courseUrl(course.id)" class="m2g-pub-course-card__cta">
                <span x-text="course.is_enrolled ? labels.continueLearning : labels.startNow"></span>
                <i class="fas fa-arrow-{{ app()->getLocale() === 'en' ? 'right' : 'left' }}"></i>
            </a>
        </div>
    </div>
</article>
