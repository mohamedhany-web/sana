<style>
/* ═══ math2go COURSE DETAILS — white ═══ */
body.m2g-pub-course-detail-page {
  --ink: #2A1050;
  --go: #3EC4FF;
  --line: #E8E8EE;
  --muted: #6B5B80;
  --soft: #F7F7F9;
  --teal: #0F766E;
  background: #fff !important;
}
body.m2g-pub-course-detail-page #m2g-pub-nav,
body.m2g-pub-course-detail-page #m2g-pub-nav.is-solid {
  background: #fff !important;
  border-bottom: 1px solid var(--line) !important;
  box-shadow: none !important;
}
body.m2g-pub-course-detail-page #m2g-pub-nav .m2g-pub-nav__links a,
body.m2g-pub-course-detail-page #m2g-pub-nav .m2g-pub-nav__login,
body.m2g-pub-course-detail-page #m2g-pub-nav .m2g-pub-nav__burger { color: var(--ink) !important; }

.m2g-pub-course-page { padding-top: 72px; background: #fff; }
@media (max-width: 991px) { .m2g-pub-course-page { padding-top: 64px; padding-bottom: 88px; } }

/* HERO */
.m2g-pub-cd-hero {
    position: relative;
    padding: clamp(28px, 5vw, 48px) 0 clamp(40px, 6vw, 56px);
    background:
      radial-gradient(ellipse 55% 50% at 100% 0%, rgba(62,196,255,.10), transparent 55%),
      #fff;
    overflow: hidden;
    border-bottom: 1px solid var(--line, #E8E8EE);
}
.m2g-pub-cd-hero::before { display: none; }
.m2g-pub-cd-hero__inner { position: relative; z-index: 1; }
.m2g-pub-cd-breadcrumb {
    display: flex; flex-wrap: wrap; align-items: center; gap: 8px;
    font-size: 0.78rem; font-weight: 700; color: var(--muted, #6B5B80); margin-bottom: 20px;
}
.m2g-pub-cd-breadcrumb a { color: var(--ink, #2A1050); text-decoration: none !important; }
.m2g-pub-cd-breadcrumb a:hover { color: var(--teal, #0F766E); }
.m2g-pub-cd-hero__grid {
    display: grid; gap: 32px; align-items: start;
}
@media (min-width: 992px) {
    .m2g-pub-cd-hero__grid { grid-template-columns: 1fr 380px; gap: 40px; }
}
.m2g-pub-cd-hero__badges { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
.m2g-pub-cd-pill {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 12px; border-radius: 999px; font-size: 0.72rem; font-weight: 800;
    background: var(--soft, #F7F7F9); border: 1px solid var(--line, #E8E8EE); color: var(--ink, #2A1050);
}
.m2g-pub-cd-pill--gold { background: #FFF8E1; color: #8A6A00; border-color: #F5E6A8; }
.m2g-pub-cd-hero__title {
    font-size: clamp(1.75rem, 4.5vw, 2.65rem); font-weight: 900; color: var(--ink, #2A1050);
    line-height: 1.25; margin: 0 0 14px; letter-spacing: -.02em;
}
.m2g-pub-cd-hero__desc {
    color: var(--muted, #6B5B80); font-size: clamp(0.92rem, 2vw, 1.05rem);
    line-height: 1.8; margin: 0 0 22px; max-width: 640px;
}
.m2g-pub-cd-hero__meta {
    display: flex; flex-wrap: wrap; gap: 10px 18px; margin-bottom: 22px;
    font-size: 0.82rem; font-weight: 700; color: var(--muted, #6B5B80);
}
.m2g-pub-cd-hero__meta span { display: inline-flex; align-items: center; gap: 6px; }
.m2g-pub-cd-hero__meta .stars { color: #D97706; }
.m2g-pub-cd-hero__instructor {
    display: flex; align-items: center; gap: 12px; margin-bottom: 24px;
    padding: 12px 14px; border-radius: 16px;
    background: var(--soft, #F7F7F9); border: 1px solid var(--line, #E8E8EE);
    max-width: 360px;
}
.m2g-pub-cd-hero__instructor img, .m2g-pub-cd-hero__instructor .av {
    width: 44px; height: 44px; border-radius: 50%; object-fit: cover;
    background: var(--ink, #2A1050); color: #fff;
    display: flex; align-items: center; justify-content: center; font-weight: 900;
    border: 2px solid #fff;
}
.m2g-pub-cd-hero__instructor small { display: block; font-size: 0.68rem; color: var(--muted, #6B5B80); margin-bottom: 2px; }
.m2g-pub-cd-hero__instructor strong { font-size: 0.9rem; color: var(--ink, #2A1050); }
.m2g-pub-cd-hero__instructor a { color: var(--ink, #2A1050) !important; text-decoration: none !important; }
.m2g-pub-cd-hero__actions { display: flex; flex-wrap: wrap; gap: 10px; }
.m2g-pub-cd-hero__media {
    border-radius: 22px; overflow: hidden;
    box-shadow: 0 16px 40px -20px rgba(42,16,80,0.25);
    border: 1px solid var(--line, #E8E8EE);
    aspect-ratio: 16/10; background: var(--soft, #F7F7F9);
}
.m2g-pub-cd-hero__media img, .m2g-pub-cd-hero__media iframe, .m2g-pub-cd-hero__media video {
    width: 100%; height: 100%; object-fit: cover; display: block; border: 0;
}

/* CTAs */
.m2g-pub-course-cta {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    padding: 14px 24px; border-radius: 12px; font-family: inherit;
    font-weight: 900; font-size: 0.92rem; text-decoration: none !important;
    border: none; cursor: pointer; transition: transform 0.2s, background 0.2s;
    min-height: 48px;
}
.m2g-pub-course-cta--block { width: 100%; }
.m2g-pub-course-cta:not(.m2g-pub-course-cta--outline):not(.m2g-pub-course-cta--free):not(.m2g-pub-course-cta--whatsapp) {
    background: var(--ink, #2A1050); color: #fff; box-shadow: none;
}
.m2g-pub-course-cta:not(.m2g-pub-course-cta--outline):hover { background: #3A1A6E; transform: translateY(-1px); }
.m2g-pub-course-cta--outline {
    background: #fff; color: var(--ink, #2A1050) !important;
    border: 1.5px solid var(--line, #E8E8EE);
}
.m2g-pub-course-cta--outline:hover { border-color: var(--ink, #2A1050); background: var(--soft, #F7F7F9); }
.m2g-pub-course-cta--free { background: #059669 !important; color: #fff !important; }
.m2g-pub-course-cta--whatsapp { background: #25D366 !important; color: #fff !important; }

/* MAIN LAYOUT 70/30 */
.m2g-pub-cd-body { padding: 48px 0 64px; }
.m2g-pub-cd-layout {
    display: grid; gap: 36px; align-items: start;
}
@media (min-width: 992px) {
    .m2g-pub-cd-layout { grid-template-columns: minmax(0, 1fr) 340px; gap: 40px; }
}
.m2g-pub-cd-main { min-width: 0; display: flex; flex-direction: column; gap: 28px; }

/* Section cards */
.m2g-pub-cd-section {
    background: #fff; border-radius: 24px; padding: clamp(22px, 4vw, 32px);
    border: 1px solid #EDE9FE;
    box-shadow: 0 8px 32px -12px rgba(91,33,182,0.1);
}
.m2g-pub-cd-section__head {
    display: flex; align-items: center; gap: 12px; margin-bottom: 20px;
}
.m2g-pub-cd-section__icon {
    width: 44px; height: 44px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
    background: #F5F3FF; color: var(--p);
}
.m2g-pub-cd-section__title { font-size: 1.15rem; font-weight: 900; margin: 0; color: var(--text); }
.m2g-pub-cd-section__sub { font-size: 0.85rem; color: var(--muted); line-height: 1.75; margin: 0; }

/* Learn list */
.m2g-pub-cd-learn-grid {
    display: grid; gap: 10px;
}
@media (min-width: 640px) { .m2g-pub-cd-learn-grid { grid-template-columns: repeat(2, 1fr); } }
.m2g-pub-cd-learn-item {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 12px 14px; border-radius: 14px;
    background: #F5F3FF; font-size: 0.85rem; font-weight: 600; line-height: 1.55;
}
.m2g-pub-cd-learn-item i { color: #059669; margin-top: 3px; flex-shrink: 0; }

/* Curriculum accordion */
.m2g-pub-cd-curriculum { display: flex; flex-direction: column; gap: 10px; }
.m2g-pub-cd-module {
    border-radius: 18px; border: 1px solid #EDE9FE; overflow: hidden;
    background: #FAFAFF;
}
.m2g-pub-cd-module__toggle {
    width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 16px 18px; border: none; background: transparent; cursor: pointer;
    font-family: inherit; text-align: start;
}
.m2g-pub-cd-module__toggle strong { font-size: 0.92rem; font-weight: 900; color: var(--text); }
.m2g-pub-cd-module__toggle span { font-size: 0.75rem; font-weight: 700; color: var(--muted); white-space: nowrap; }
.m2g-pub-cd-module__toggle i.chevron { transition: transform 0.25s; color: var(--p); }
.m2g-pub-cd-module.is-open .m2g-pub-cd-module__toggle i.chevron { transform: rotate(180deg); }
.m2g-pub-cd-module__body {
    display: none; padding: 0 12px 12px;
}
.m2g-pub-cd-module.is-open .m2g-pub-cd-module__body { display: block; }
.m2g-pub-cd-lesson {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 14px; border-radius: 12px; background: #fff;
    border: 1px solid #F1F5F9; margin-bottom: 6px;
    font-size: 0.82rem; font-weight: 600; color: var(--text);
}
.m2g-pub-cd-lesson:last-child { margin-bottom: 0; }
.m2g-pub-cd-lesson__icon {
    width: 34px; height: 34px; min-width: 34px; border-radius: 10px;
    background: #EDE9FE; color: var(--p);
    display: flex; align-items: center; justify-content: center; font-size: 0.8rem;
}
.m2g-pub-cd-lesson__meta { margin-inline-start: auto; font-size: 0.72rem; color: var(--muted); font-weight: 700; }

/* Instructor block */
.m2g-pub-cd-instructor {
    display: grid; gap: 24px;
}
@media (min-width: 640px) { .m2g-pub-cd-instructor { grid-template-columns: auto 1fr; align-items: start; } }
.m2g-pub-cd-instructor__photo {
    width: 120px; height: 120px; border-radius: 24px; object-fit: cover;
    border: 4px solid #EDE9FE; box-shadow: 0 12px 32px rgba(91,33,182,0.15);
}
.m2g-pub-cd-instructor__photo--initial {
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, var(--p-dark), var(--p-light));
    color: #fff; font-size: 2.5rem; font-weight: 900;
}
.m2g-pub-cd-instructor__stats {
    display: flex; flex-wrap: wrap; gap: 16px 24px; margin: 16px 0;
}
.m2g-pub-cd-instructor__stats div strong {
    display: block; font-size: 1.25rem; font-weight: 900; color: var(--p);
}
.m2g-pub-cd-instructor__stats div span { font-size: 0.72rem; font-weight: 700; color: var(--muted); }

/* Reviews */
.m2g-pub-cd-reviews-layout {
    display: grid; gap: 28px;
}
@media (min-width: 768px) { .m2g-pub-cd-reviews-layout { grid-template-columns: 220px 1fr; } }
.m2g-pub-cd-rating-big {
    text-align: center; padding: 24px; border-radius: 20px;
    background: linear-gradient(145deg, #F5F3FF, #EDE9FE);
    border: 1px solid #DDD6FE;
}
.m2g-pub-cd-rating-big strong { font-size: 3rem; font-weight: 900; color: var(--p-dark); line-height: 1; }
.m2g-pub-cd-rating-big .stars { color: #F59E0B; font-size: 0.85rem; margin: 8px 0; }
.m2g-pub-cd-rating-bar { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; font-size: 0.72rem; font-weight: 700; }
.m2g-pub-cd-rating-bar__track { flex: 1; height: 6px; border-radius: 999px; background: #EDE9FE; overflow: hidden; }
.m2g-pub-cd-rating-bar__track span { display: block; height: 100%; background: var(--p); border-radius: inherit; }
.m2g-pub-cd-review-card {
    padding: 20px; border-radius: 18px; border: 1px solid #EDE9FE;
    background: #fff; margin-bottom: 12px;
    box-shadow: 0 4px 16px -8px rgba(91,33,182,0.08);
}
.m2g-pub-cd-review-card:last-child { margin-bottom: 0; }
.m2g-pub-cd-review-card__head { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
.m2g-pub-cd-review-card__head img, .m2g-pub-cd-review-card__head .av {
    width: 40px; height: 40px; border-radius: 50%; object-fit: cover;
    background: var(--p); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 900;
}
.m2g-pub-cd-review-card__stars { color: #F59E0B; font-size: 0.72rem; }
.m2g-pub-cd-review-card p { margin: 0; font-size: 0.88rem; color: var(--muted); line-height: 1.75; }

/* STICKY ENROLL CARD */
.m2g-pub-cd-sidebar { position: relative; }
@media (min-width: 992px) {
    .m2g-pub-cd-sidebar { position: sticky; top: calc(84px + env(safe-area-inset-top, 0)); }
}
.m2g-pub-cd-enroll {
    background: #fff; border-radius: 24px; overflow: hidden;
    border: 1px solid #EDE9FE;
    box-shadow: 0 20px 48px -16px rgba(91,33,182,0.22);
}
.m2g-pub-cd-enroll__thumb { aspect-ratio: 16/10; overflow: hidden; background: #EDE9FE; position: relative; }
.m2g-pub-cd-enroll__thumb img { width: 100%; height: 100%; object-fit: cover; }
.m2g-pub-cd-enroll__body { padding: 22px 20px; }
.m2g-pub-cd-enroll__price-head { margin-bottom: 18px; text-align: center; }
.m2g-pub-cd-enroll__price-old {
    font-size: 0.88rem; color: var(--muted); text-decoration: line-through; font-weight: 700;
}
.m2g-pub-cd-enroll__price-now {
    font-size: 2rem; font-weight: 900; color: var(--p-dark); line-height: 1.2;
}
.m2g-pub-cd-enroll__price-free {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 1.25rem; font-weight: 900; color: #059669;
    padding: 10px 18px; border-radius: 999px; background: #D1FAE5;
}
.m2g-pub-cd-enroll__actions { display: flex; flex-direction: column; gap: 10px; margin-bottom: 18px; }
.m2g-pub-cd-enroll__actions .m2g-pub-course-cta:not(.m2g-pub-course-cta--outline) {
    background: linear-gradient(135deg, var(--p-dark), var(--p)); color: #fff !important;
    box-shadow: 0 10px 28px rgba(91,33,182,0.35);
}
.m2g-pub-cd-enroll__actions .m2g-pub-course-cta--outline {
    background: #fff; color: var(--p) !important; border: 2px solid #EDE9FE;
}
.m2g-pub-cd-enroll__trust {
    display: flex; flex-direction: column; gap: 10px;
    padding-top: 16px; border-top: 1px dashed #EDE9FE;
}
.m2g-pub-cd-enroll__trust-item {
    display: flex; align-items: center; gap: 10px;
    font-size: 0.78rem; font-weight: 700; color: var(--muted);
}
.m2g-pub-cd-enroll__trust-item i { width: 28px; text-align: center; color: var(--p); }
.m2g-pub-cd-enroll__stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 16px; }
.m2g-pub-cd-enroll__stat {
    padding: 10px; border-radius: 12px; background: #F5F3FF; text-align: center;
    font-size: 0.72rem; font-weight: 700; color: var(--muted);
}
.m2g-pub-cd-enroll__stat strong { display: block; font-size: 0.95rem; font-weight: 900; color: var(--p); margin-bottom: 2px; }

/* Related */
.m2g-pub-cd-related { display: flex; flex-direction: column; gap: 12px; margin-top: 20px; }
.m2g-pub-cd-related-item {
    display: flex; gap: 12px; padding: 10px; border-radius: 14px;
    border: 1px solid #EDE9FE; text-decoration: none !important; color: inherit;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.m2g-pub-cd-related-item:hover { border-color: var(--p-light); box-shadow: 0 8px 24px -8px rgba(91,33,182,0.15); }
.m2g-pub-cd-related-item img { width: 64px; height: 64px; border-radius: 12px; object-fit: cover; }

.m2g-pub-cd-sidebar-wrap { display: none; }
@media (min-width: 992px) { .m2g-pub-cd-sidebar-wrap { display: block; } }

/* Mobile sticky bar */
.m2g-pub-cd-mobile-bar {
    display: none;
    position: fixed; bottom: 0; left: 0; right: 0; z-index: 900;
    padding: 12px 16px calc(12px + env(safe-area-inset-bottom, 0));
    background: rgba(255,255,255,0.97); backdrop-filter: blur(12px);
    border-top: 1px solid #EDE9FE;
    box-shadow: 0 -8px 32px rgba(91,33,182,0.12);
}
@media (max-width: 991px) { .m2g-pub-cd-mobile-bar { display: block; } }
.m2g-pub-cd-mobile-bar__inner {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; max-width: 600px; margin-inline: auto;
}
.m2g-pub-cd-mobile-bar__price { font-weight: 900; color: var(--p-dark); font-size: 1.05rem; }
.m2g-pub-cd-mobile-bar .m2g-pub-course-cta {
    padding: 12px 20px; font-size: 0.85rem; min-height: 44px; flex-shrink: 0;
    background: linear-gradient(135deg, var(--p-dark), var(--p)) !important;
    color: #fff !important;
    box-shadow: 0 8px 20px rgba(91,33,182,0.35);
}

/* Alerts */
.m2g-pub-cd-alert {
    padding: 14px 18px; border-radius: 16px; margin-bottom: 20px;
    display: flex; align-items: center; gap: 12px; font-weight: 700; font-size: 0.88rem;
}
.m2g-pub-cd-alert--success { background: #D1FAE5; color: #065F46; border: 1px solid #A7F3D0; }
.m2g-pub-cd-alert--error { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }
.m2g-pub-cd-alert--info { background: #EDE9FE; color: var(--p-dark); border: 1px solid #DDD6FE; }
</style>
