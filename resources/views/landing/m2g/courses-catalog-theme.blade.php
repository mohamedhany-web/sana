<style>
/* ═══ MATH2GO COURSES CATALOG — premium discovery page ═══ */
.m2g-pub-cat-page { padding-top: 72px; background: var(--bg); }
@media (max-width: 991px) { .m2g-pub-cat-page { padding-top: 64px; } }

/* Catalog page — solid navbar from start */
.m2g-pub-courses-page .m2g-pub-nav {
    background: rgba(255,255,255,0.97);
    backdrop-filter: blur(16px);
    box-shadow: 0 4px 24px rgba(0,143,127,0.08);
}
.m2g-pub-courses-page .m2g-pub-nav .m2g-pub-nav__logo-text { color: var(--p-dark) !important; }
.m2g-pub-courses-page .m2g-pub-nav .m2g-pub-nav__links a { color: var(--muted) !important; }
.m2g-pub-courses-page .m2g-pub-nav .m2g-pub-nav__links a.is-active,
.m2g-pub-courses-page .m2g-pub-nav .m2g-pub-nav__links a:hover { color: var(--p) !important; }
.m2g-pub-courses-page .m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__links a,
.m2g-pub-courses-page .m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__logo-text { color: inherit; }
.m2g-pub-courses-page .m2g-pub-nav .m2g-pub-nav__login { color: var(--p) !important; border-color: rgba(0,179,159,0.25) !important; background: #fff !important; }
.m2g-pub-courses-page .m2g-pub-nav .m2g-pub-nav__burger { color: var(--p-dark) !important; border-color: #E6F8F5 !important; background: #fff !important; }

.m2g-pub-btn--purple-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #fff;
    color: var(--p);
    border: 2px solid #E6F8F5;
    border-radius: 999px;
    font-family: var(--font);
    font-weight: 800;
    cursor: pointer;
    transition: background 0.2s, border-color 0.2s;
}
.m2g-pub-btn--purple-outline:hover { background: #EEF3F6; border-color: var(--p-light); }

/* HERO — store header (white) */
.m2g-pub-cat-hero {
    position: relative;
    padding: clamp(20px, 3vw, 28px) 0 20px;
    background: #fff;
    border-bottom: 1px solid var(--line, #E8E8EE);
    overflow: hidden;
}
.m2g-pub-cat-hero::before { display: none; }
.m2g-pub-cat-hero__dots { display: none; }
.m2g-pub-cat-hero__inner { position: relative; z-index: 1; }
.m2g-pub-cat-hero__breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--muted);
    margin-bottom: 14px;
}
.m2g-pub-cat-hero__breadcrumb a { color: var(--muted); text-decoration: none !important; }
.m2g-pub-cat-hero__breadcrumb a:hover { color: var(--p); }
.m2g-pub-cat-hero__title {
    font-size: clamp(1.35rem, 3.2vw, 1.85rem);
    font-weight: 900;
    color: var(--text, var(--ink));
    line-height: 1.3;
    margin: 0 0 8px;
}
.m2g-pub-cat-hero__title .hl { color: var(--p); }
.m2g-pub-cat-hero__desc {
    color: var(--muted);
    font-size: 0.95rem;
    line-height: 1.65;
    max-width: 640px;
    margin: 0 0 16px;
}
.m2g-pub-cat-hero__stats {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 12px;
    margin-bottom: 16px;
}
.m2g-pub-cat-hero__stat {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
    border-radius: 999px;
    background: #F6F6F8;
    border: 1px solid var(--line, #E8E8EE);
    color: var(--text, var(--ink));
    font-size: 0.78rem;
    font-weight: 800;
}
.m2g-pub-cat-hero__stat i { color: var(--p); }

.m2g-pub-cat-hero__soon {
    margin-bottom: 8px;
    padding: 20px 18px;
    border-radius: 18px;
    background: #F8F8FA;
    border: 1px solid var(--line, #E8E8EE);
    max-width: 620px;
}
.m2g-pub-cat-hero__soon-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 12px;
    border-radius: 999px;
    background: rgba(255, 210, 51, 0.22);
    color: #8A6A00;
    font-size: 0.78rem;
    font-weight: 900;
    margin-bottom: 12px;
}
.m2g-pub-cat-hero__soon p {
    margin: 0 0 16px;
    color: var(--muted);
    font-size: 0.92rem;
    line-height: 1.75;
    font-weight: 700;
}
.m2g-pub-cat-hero__soon-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

/* SEARCH BOX */
.m2g-pub-cat-search {
    background: #fff;
    border-radius: 16px;
    padding: 12px;
    box-shadow: none;
    border: 1px solid var(--line, #E8E8EE);
}
.m2g-pub-cat-search__row {
    display: grid;
    gap: 10px;
}
@media (min-width: 768px) {
    .m2g-pub-cat-search__row { grid-template-columns: 1fr auto; align-items: stretch; }
}
.m2g-pub-cat-search__input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.m2g-pub-cat-search__input-wrap i {
    position: absolute;
    inset-inline-start: 16px;
    color: var(--muted);
    pointer-events: none;
}
.m2g-pub-cat-search__input {
    width: 100%;
    border: 2px solid #E6F8F5;
    border-radius: 16px;
    padding: 14px 16px 14px 44px;
    font-family: inherit;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--text);
    background: #EEF3F6;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.m2g-pub-cat-search__input:focus {
    outline: none;
    border-color: var(--p-light);
    box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.15);
}
.m2g-pub-cat-search__filters {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 12px;
}
@media (min-width: 640px) { .m2g-pub-cat-search__filters { grid-template-columns: repeat(3, 1fr); } }
.m2g-pub-cat-search__select {
    width: 100%;
    border: 2px solid #E6F8F5;
    border-radius: 14px;
    padding: 12px 14px;
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--text);
    background: #fff;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: left 12px center;
    padding-inline-start: 14px;
    padding-inline-end: 32px;
}
.m2g-pub-cat-search__btn {
    min-height: 52px;
    padding: 0 28px;
    border: none;
    border-radius: 16px;
    background: linear-gradient(135deg, var(--gold), #F59E0B);
    color: var(--p-dark);
    font-family: inherit;
    font-weight: 900;
    font-size: 0.95rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 8px 24px rgba(251,191,36,0.45);
    transition: transform 0.2s;
    white-space: nowrap;
}
.m2g-pub-cat-search__btn:hover { transform: translateY(-2px); }

/* STICKY MOBILE SEARCH */
.m2g-pub-cat-sticky {
    display: none;
    position: fixed;
    top: calc(64px + env(safe-area-inset-top, 0));
    left: 0;
    right: 0;
    z-index: 900;
    padding: 10px 16px;
    background: rgba(255,255,255,0.97);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid #E6F8F5;
    box-shadow: 0 8px 24px rgba(0,143,127,0.08);
    transform: translateY(-110%);
    transition: transform 0.3s ease;
}
.m2g-pub-cat-sticky.is-visible { transform: translateY(0); }
@media (max-width: 991px) { .m2g-pub-cat-sticky { display: block; } }
.m2g-pub-cat-sticky__row { display: flex; gap: 8px; align-items: center; }
.m2g-pub-cat-sticky__input {
    flex: 1;
    min-width: 0;
    border: 2px solid #E6F8F5;
    border-radius: 14px;
    padding: 12px 14px 12px 40px;
    font-family: inherit;
    font-size: 0.88rem;
    font-weight: 600;
}
.m2g-pub-cat-sticky__filter-btn {
    width: 48px;
    height: 48px;
    min-width: 48px;
    border-radius: 14px;
    border: 2px solid #E6F8F5;
    background: #fff;
    color: var(--p);
    cursor: pointer;
    position: relative;
}
.m2g-pub-cat-sticky__dot {
    position: absolute;
    top: 8px;
    left: 8px;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--gold);
}

/* CATEGORY CARDS */
.m2g-pub-cat-categories { padding: 44px 0; }
.m2g-pub-cat-categories__scroll {
    display: flex;
    gap: 14px;
    overflow-x: auto;
    padding-bottom: 8px;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}
.m2g-pub-cat-categories__scroll::-webkit-scrollbar { display: none; }
.m2g-pub-cat-category {
    flex: 0 0 148px;
    scroll-snap-align: start;
    border-radius: 22px;
    padding: 22px 16px 18px;
    text-decoration: none !important;
    color: var(--text);
    transition: transform 0.25s, box-shadow 0.25s;
    box-shadow: 0 8px 24px -8px rgba(0,143,127,0.15);
    border: 1px solid rgba(255,255,255,0.6);
    text-align: center;
    cursor: pointer;
}
.m2g-pub-cat-category:hover, .m2g-pub-cat-category.is-active {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px -12px rgba(0,143,127,0.28);
}
.m2g-pub-cat-category.is-active { outline: 3px solid var(--p); outline-offset: 2px; }
.m2g-pub-cat-category__icon {
    width: 56px;
    height: 56px;
    margin: 0 auto 12px;
    border-radius: 18px;
    background: rgba(255,255,255,0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.8);
}
.m2g-pub-cat-category__name { font-size: 0.82rem; font-weight: 900; line-height: 1.35; display: block; margin-bottom: 4px; }
.m2g-pub-cat-category__count { font-size: 0.72rem; font-weight: 700; color: var(--muted); }

/* FEATURED */
.m2g-pub-cat-featured { padding: 0 0 48px; }
.m2g-pub-cat-featured__grid {
    display: grid;
    gap: 20px;
}
@media (min-width: 768px) { .m2g-pub-cat-featured__grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1100px) { .m2g-pub-cat-featured__grid { grid-template-columns: repeat(3, 1fr); } }

/* CATALOG LAYOUT — store shelf */
.m2g-pub-cat-catalog { padding: 28px 0 64px; background: #fff; }
.m2g-pub-cat-layout {
    display: grid;
    gap: 24px;
}
@media (min-width: 992px) {
    .m2g-pub-cat-layout { grid-template-columns: 260px minmax(0, 1fr); align-items: start; gap: 28px; }
}
.m2g-pub-cat-sidebar {
    display: none;
    position: sticky;
    top: calc(88px + env(safe-area-inset-top, 0));
    max-height: calc(100vh - 104px);
    overflow: auto;
    background: #fff;
    border: 1px solid var(--line, #E8E8EE);
    border-radius: 16px;
    padding: 18px 16px;
    box-shadow: none;
}
@media (min-width: 992px) {
    .m2g-pub-cat-sidebar { display: block; }
}
.m2g-pub-cat-filter-mobile-btn { display: inline-flex; }
@media (min-width: 992px) {
    .m2g-pub-cat-filter-mobile-btn { display: none; }
}
.m2g-pub-cat-sidebar__title {
    font-size: 0.95rem;
    font-weight: 900;
    color: var(--text);
    margin: 0 0 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--line, #E8E8EE);
    display: flex;
    align-items: center;
    gap: 8px;
}
.m2g-pub-cat-sidebar__title i { color: var(--p); }
.m2g-pub-cat-filter-group { margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid #F0F0F3; }
.m2g-pub-cat-filter-group:last-of-type { margin-bottom: 0; padding-bottom: 0; border-bottom: 0; }
.m2g-pub-cat-filter-group__label {
    font-size: 0.72rem;
    font-weight: 800;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
    display: block;
}
.m2g-pub-cat-filter-opt {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 9px 10px;
    border-radius: 10px;
    border: none;
    background: transparent;
    font-family: inherit;
    font-size: 0.84rem;
    font-weight: 700;
    color: var(--text);
    cursor: pointer;
    text-align: start;
    transition: background 0.15s;
}
.m2g-pub-cat-filter-opt:hover { background: #F6F6F8; }
.m2g-pub-cat-filter-opt.is-active { background: #F3EAFA; color: var(--p); }
.m2g-pub-cat-filter-opt .count {
    font-size: 0.72rem;
    font-weight: 800;
    color: var(--muted);
    background: #F6F6F8;
    padding: 2px 8px;
    border-radius: 999px;
}
.m2g-pub-cat-filter-check {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--text);
    cursor: pointer;
}
.m2g-pub-cat-filter-check input { accent-color: var(--p); width: 18px; height: 18px; }
.m2g-pub-cat-reset {
    width: 100%;
    margin-top: 16px;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid var(--line, #E8E8EE);
    background: #fff;
    font-family: inherit;
    font-weight: 800;
    font-size: 0.85rem;
    color: var(--p);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

/* RESULTS */
.m2g-pub-cat-results__toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
}
.m2g-pub-cat-results__heading {
    margin: 0 0 4px;
    font-size: 1.15rem;
    font-weight: 900;
    color: var(--text, var(--ink));
    line-height: 1.3;
}
.m2g-pub-cat-results__heading .hl { color: var(--p); }
.m2g-pub-cat-results__count { font-size: 0.88rem; color: var(--muted); font-weight: 600; margin: 0; }
.m2g-pub-cat-results__count strong { color: var(--text); font-weight: 900; }
.m2g-pub-cat-grid {
    display: grid;
    gap: 20px;
    grid-template-columns: 1fr;
}
@media (min-width: 640px) { .m2g-pub-cat-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1200px) { .m2g-pub-cat-grid { grid-template-columns: repeat(3, 1fr); gap: 20px; } }

/* Compact cards in catalog grid */
.m2g-pub-cat-grid .m2g-pub-course-card { border-radius: 20px; }
.m2g-pub-cat-grid .m2g-pub-course-card__media { aspect-ratio: 16 / 9; }
.m2g-pub-cat-grid .m2g-pub-course-card__desc,
.m2g-pub-cat-grid .m2g-pub-course-card__instructor { display: none; }
.m2g-pub-cat-grid .m2g-pub-course-card__body { padding: 14px 16px 8px; }
.m2g-pub-cat-grid .m2g-pub-course-card__title { font-size: 0.92rem; margin-bottom: 8px; }
.m2g-pub-cat-grid .m2g-pub-course-card__stats { padding: 8px 10px; margin-top: 0; gap: 6px 10px; }
.m2g-pub-cat-grid .m2g-pub-course-card__stat { font-size: 0.68rem; }
.m2g-pub-cat-grid .m2g-pub-course-card__footer { padding: 0 16px 14px; }
.m2g-pub-cat-grid .m2g-pub-course-card__actions { padding-top: 10px; gap: 8px; }
.m2g-pub-cat-grid .m2g-pub-course-card__cta { padding: 9px 14px; font-size: 0.76rem; min-height: 38px; }
.m2g-pub-cat-grid .m2g-pub-course-card__price { font-size: 0.88rem; }
.m2g-pub-cat-grid .m2g-pub-course-card__fav { width: 36px; height: 36px; bottom: 10px; left: 10px; }

/* Featured row — slightly smaller than full homepage cards */
.m2g-pub-cat-featured__grid .m2g-pub-course-card__desc { -webkit-line-clamp: 2; font-size: 0.8rem; }
.m2g-pub-cat-featured__grid .m2g-pub-course-card__body { padding: 16px 18px 12px; }
.m2g-pub-cat-featured__grid .m2g-pub-course-card__title { font-size: 0.98rem; }

/* EMPTY */
.m2g-pub-cat-empty {
    text-align: center;
    padding: 56px 24px;
    background: #EEF3F6;
    border-radius: 24px;
    border: 2px dashed #E6F8F5;
}
.m2g-pub-cat-empty__icon {
    width: 72px;
    height: 72px;
    margin: 0 auto 20px;
    border-radius: 20px;
    background: #E6F8F5;
    color: var(--p);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
}

/* MOBILE FILTER SHEET */
.m2g-pub-cat-sheet-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(30, 27, 75, 0.5);
    z-index: 1100;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s;
}
.m2g-pub-cat-sheet-backdrop.is-open { opacity: 1; pointer-events: auto; }
.m2g-pub-cat-sheet {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 1101;
    max-height: 85dvh;
    background: #fff;
    border-radius: 24px 24px 0 0;
    padding: 12px 20px calc(24px + env(safe-area-inset-bottom, 0));
    transform: translateY(100%);
    transition: transform 0.35s cubic-bezier(0.32, 0.72, 0, 1);
    overflow-y: auto;
}
.m2g-pub-cat-sheet.is-open { transform: translateY(0); }
.m2g-pub-cat-sheet__handle {
    width: 40px;
    height: 4px;
    border-radius: 999px;
    background: #E2E8F0;
    margin: 0 auto 16px;
}
.m2g-pub-cat-sheet__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}
.m2g-pub-cat-sheet__head h3 { font-size: 1.05rem; font-weight: 900; margin: 0; }
.m2g-pub-cat-sheet__close {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    border: 1px solid #E6F8F5;
    background: #fff;
    cursor: pointer;
    color: var(--muted);
}
.m2g-pub-cat-sheet__apply {
    width: 100%;
    margin-top: 16px;
    padding: 14px;
    border: none;
    border-radius: 16px;
    background: var(--p);
    color: #fff;
    font-family: inherit;
    font-weight: 900;
    font-size: 0.95rem;
    cursor: pointer;
}

/* CTA */
.m2g-pub-cat-cta {
    padding: 40px 0;
    background: #F8F8FA;
    border-top: 1px solid var(--line, #E8E8EE);
}
.m2g-pub-cat-cta__inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    text-align: center;
    color: #fff;
}
@media (min-width: 768px) {
    .m2g-pub-cat-cta__inner { flex-direction: row; text-align: start; justify-content: space-between; }
}
.m2g-pub-cat-cta__inner h2 { font-size: 1.5rem; font-weight: 900; margin: 0 0 8px; }
.m2g-pub-cat-cta__inner p { opacity: 0.85; margin: 0; font-size: 0.92rem; line-height: 1.7; max-width: 480px; }
.m2g-pub-cat-cta__actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }

[x-cloak] { display: none !important; }

/* ═══ math2go catalog — white store shelf ═══ */
body.m2g-pub-courses-page {
  --ink: #2A1050;
  --go: #3EC4FF;
  --live: #EF5DA8;
  --gold: #FFD233;
  --purple: #6B2D9B;
  --paper: #FFFFFF;
  --line: #E8E8EE;
  --muted: #6B5B80;
  --p: #6B2D9B;
  --p-dark: #2A1050;
  --p-light: #3EC4FF;
  --bg: #FFFFFF;
}
body.m2g-pub-courses-page,
body.m2g-pub-courses-page .m2g-pub-cat-page { background: #fff !important; }
body.m2g-pub-courses-page .m2g-pub-cat-hero,
body.m2g-pub-courses-page.m2g-catalog--recorded .m2g-pub-cat-hero,
body.m2g-pub-courses-page.m2g-catalog--live .m2g-pub-cat-hero {
  background: #fff !important;
  border-bottom: 1px solid var(--line);
}
body.m2g-pub-courses-page .m2g-pub-cat-hero__title { color: var(--ink); }
body.m2g-pub-courses-page .m2g-pub-cat-hero__title .hl { color: var(--purple); }
body.m2g-pub-courses-page.m2g-catalog--live .m2g-pub-cat-hero__title .hl { color: var(--live); }
body.m2g-pub-courses-page .m2g-pub-cat-hero__stat i { color: var(--purple); }
body.m2g-pub-courses-page .m2g-pub-cat-search {
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 14px;
  box-shadow: none;
}
body.m2g-pub-courses-page .m2g-pub-cat-search__btn {
  background: var(--purple) !important;
  color: #fff !important;
  border-radius: 12px;
}
body.m2g-pub-courses-page.m2g-catalog--live .m2g-pub-cat-search__btn,
body.m2g-pub-courses-page.m2g-catalog--live .m2g-pub-inst-hero-search button {
  background: var(--live) !important;
}
body.m2g-pub-courses-page .m2g-pub-cat-sidebar {
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 16px;
  box-shadow: none;
}
body.m2g-pub-courses-page .m2g-pub-cat-filter-opt.is-active {
  background: #F3EAFA !important;
  color: var(--purple) !important;
}
body.m2g-pub-courses-page .m2g-pub-cat-cta {
  background: #F8F8FA;
  color: var(--ink);
}
body.m2g-pub-courses-page .m2g-pub-cat-cta__inner { color: var(--ink); }
body.m2g-pub-courses-page .m2g-pub-cat-cta__inner p { opacity: .75; }
body.m2g-pub-courses-page .m2g-pub-head__title .hl { color: var(--purple); }
body.m2g-pub-courses-page .m2g-pub-cat-categories,
body.m2g-pub-courses-page .m2g-pub-cat-featured,
body.m2g-pub-courses-page .m2g-pub-cat-catalog { background: #fff; }

.m2g-pathsw {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 8px;
  margin: 0 0 16px;
}
.m2g-pathsw__item {
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 10px;
  align-items: center;
  padding: 10px 12px;
  border-radius: 14px;
  text-decoration: none !important;
  color: var(--ink);
  background: #fff;
  border: 1px solid var(--line);
  transition: border-color .15s, background .15s, box-shadow .15s;
}
.m2g-pathsw__item:hover { background: #F8F8FA; border-color: #D8D8E0; }
.m2g-pathsw__item.is-active {
  background: #fff;
  color: var(--ink);
  border-color: var(--purple);
  box-shadow: 0 0 0 1px var(--purple);
}
.m2g-pathsw__item--one.is-active { border-color: var(--go); box-shadow: 0 0 0 1px var(--go); }
.m2g-pathsw__item--group.is-active { border-color: var(--live); box-shadow: 0 0 0 1px var(--live); }
.m2g-pathsw__icon {
  width: 36px; height: 36px; border-radius: 10px;
  display: grid; place-items: center; flex-shrink: 0;
  color: #fff;
}
.m2g-pathsw__item--rec .m2g-pathsw__icon { background: #2A1050; }
.m2g-pathsw__item--one .m2g-pathsw__icon { background: #3EC4FF; }
.m2g-pathsw__item--group .m2g-pathsw__icon { background: #EF5DA8; }
.m2g-pathsw__copy { display: grid; gap: 2px; min-width: 0; }
.m2g-pathsw__copy strong {
  font-size: .88rem; font-weight: 800; line-height: 1.2;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.m2g-pathsw__copy small {
  font-size: .7rem; color: var(--muted); line-height: 1.35;
  display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;
}

.m2g-cat-badge {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 6px 10px; border-radius: 999px;
  background: #EEF8FF; color: #0B6E99;
  font-size: .75rem; font-weight: 800; margin-bottom: 10px;
}
.m2g-cat-badge--live { background: #FDE8F3; color: #B4236B; }
.m2g-cat-admin-hint {
  margin: 0 0 14px;
  padding: 10px 12px;
  border-radius: 12px;
  background: #F8F8FA;
  border: 1px dashed var(--line);
  color: var(--muted);
  font-size: .76rem; line-height: 1.55; max-width: 640px;
}
.m2g-cat-admin-hint i { color: var(--purple); margin-inline-end: 6px; }

body.m2g-pub-courses-page .m2g-pub-inst-hero-search input {
  background: #fff !important;
  border: 1px solid var(--line) !important;
  color: var(--ink) !important;
}
body.m2g-pub-courses-page .m2g-pub-btn--white-outline {
  background: #fff !important;
  color: var(--ink) !important;
  border: 1px solid var(--line) !important;
}

@media (max-width: 820px) {
  .m2g-pathsw { grid-template-columns: 1fr; }
}

/* ═══ Store shelf (screenshot layout) ═══ */
.m2g-store-top {
  background: #fff;
  padding: 20px 0 8px;
  border-bottom: 1px solid #ECECF0;
}
.m2g-store-top .m2g-pub-cat-hero__breadcrumb { margin-bottom: 12px; }
.m2g-store-top .m2g-pathsw { margin-bottom: 18px; }

.m2g-store-search {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 10px;
  max-width: 720px;
  margin: 0 auto 16px;
}
.m2g-store-search__field {
  position: relative;
  display: flex;
  align-items: center;
}
.m2g-store-search__field i {
  position: absolute;
  inset-inline-start: 16px;
  color: #9CA3AF;
  font-size: .9rem;
  pointer-events: none;
}
.m2g-store-search__field input {
  width: 100%;
  height: 48px;
  padding: 0 18px;
  padding-inline-start: 44px;
  border: 1px solid #E5E7EB;
  border-radius: 999px;
  background: #fff;
  font: inherit;
  font-size: .92rem;
  color: var(--ink, #2A1050);
  outline: none;
}
.m2g-store-search__field input:focus {
  border-color: #0F766E;
  box-shadow: 0 0 0 3px rgba(15,118,110,.12);
}
.m2g-store-search__btn {
  height: 48px;
  padding: 0 22px;
  border: 0;
  border-radius: 999px;
  background: #0F766E;
  color: #fff;
  font: inherit;
  font-weight: 800;
  font-size: .9rem;
  cursor: pointer;
  white-space: nowrap;
}
.m2g-store-search__btn:hover { background: #0D9488; }

.m2g-store-pills {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 8px;
  margin: 0 auto 12px;
  max-width: 960px;
}
.m2g-store-pill {
  appearance: none;
  border: 1px solid #E5E7EB;
  background: #fff;
  color: #374151;
  border-radius: 999px;
  padding: 8px 14px;
  font: inherit;
  font-size: .82rem;
  font-weight: 700;
  cursor: pointer;
  transition: background .15s, color .15s, border-color .15s;
}
.m2g-store-pill:hover { background: #F3F4F6; }
.m2g-store-pill.is-active {
  background: #0F766E;
  border-color: #0F766E;
  color: #fff;
}

.m2g-store-shelf { padding-top: 24px; }
.m2g-store-layout { gap: 22px; }
@media (min-width: 992px) {
  .m2g-store-layout { grid-template-columns: 270px minmax(0, 1fr); }
}

.m2g-store-sidebar {
  border: 1px solid #E5E7EB !important;
  border-radius: 14px !important;
  padding: 0 !important;
  background: #fff !important;
  overflow: hidden;
}
.m2g-store-sidebar .m2g-pub-cat-sidebar__title {
  margin: 0;
  padding: 16px 16px 12px;
  border-bottom: 1px solid #E5E7EB;
  font-size: .95rem;
}
.m2g-store-sidebar .m2g-pub-cat-reset {
  margin: 8px 16px 16px;
  width: calc(100% - 32px);
}

.m2g-acc__group { border-bottom: 1px solid #ECECF0; }
.m2g-acc__group:last-child { border-bottom: 0; }
.m2g-acc__head {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding: 14px 16px;
  border: 0;
  background: transparent;
  font: inherit;
  font-size: .88rem;
  font-weight: 800;
  color: #111827;
  cursor: pointer;
  text-align: start;
}
.m2g-acc__head i {
  font-size: .7rem;
  color: #9CA3AF;
  transition: transform .2s;
}
.m2g-acc__group.is-open .m2g-acc__head i { transform: rotate(180deg); }
.m2g-acc__body { padding: 0 12px 12px; }

.m2g-check {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 6px;
  cursor: pointer;
  font-size: .84rem;
  font-weight: 600;
  color: #374151;
  border-radius: 8px;
}
.m2g-check:hover { background: #F9FAFB; }
.m2g-check input {
  position: absolute;
  opacity: 0;
  pointer-events: none;
}
.m2g-check__box {
  width: 18px; height: 18px; flex-shrink: 0;
  border: 1.5px solid #D1D5DB;
  border-radius: 4px;
  background: #fff;
  position: relative;
}
.m2g-check input:checked + .m2g-check__box {
  background: #0F766E;
  border-color: #0F766E;
}
.m2g-check input:checked + .m2g-check__box::after {
  content: '';
  position: absolute;
  inset-inline-start: 5px; top: 2px;
  width: 5px; height: 9px;
  border: solid #fff;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
}
.m2g-check__label { flex: 1; min-width: 0; line-height: 1.35; }
.m2g-check__count {
  font-size: .72rem;
  font-weight: 800;
  color: #9CA3AF;
  background: #F3F4F6;
  padding: 2px 7px;
  border-radius: 999px;
}

.m2g-store-toolbar {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 18px;
}
.m2g-store-toolbar__count {
  margin: 0;
  font-size: .92rem;
  color: #4B5563;
  font-weight: 600;
}
.m2g-store-toolbar__count strong { color: #111827; font-weight: 900; }
.m2g-store-toolbar__controls {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 10px;
}
.m2g-store-filter-btn {
  height: 40px;
  padding: 0 14px;
  border: 1px solid #E5E7EB;
  border-radius: 10px;
  background: #fff;
  font: inherit;
  font-weight: 700;
  font-size: .82rem;
  color: #374151;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.m2g-store-sort {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: .82rem;
  font-weight: 700;
  color: #6B7280;
}
.m2g-store-sort select {
  height: 40px;
  padding: 0 32px 0 12px;
  border: 1px solid #E5E7EB;
  border-radius: 10px;
  background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%236B7280' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E") no-repeat;
  background-position: left 12px center;
  appearance: none;
  font: inherit;
  font-weight: 700;
  color: #111827;
  min-width: 150px;
}
html[dir="ltr"] .m2g-store-sort select { background-position: right 12px center; padding: 0 12px 0 12px; padding-inline-end: 32px; }
.m2g-store-views {
  display: inline-flex;
  border: 1px solid #E5E7EB;
  border-radius: 10px;
  overflow: hidden;
}
.m2g-store-view {
  width: 40px; height: 40px;
  border: 0;
  background: #fff;
  color: #9CA3AF;
  cursor: pointer;
  display: grid;
  place-items: center;
}
.m2g-store-view + .m2g-store-view { border-inline-start: 1px solid #E5E7EB; }
.m2g-store-view.is-active { background: #F3F4F6; color: #0F766E; }

.m2g-store-grid {
  display: grid;
  gap: 18px;
  grid-template-columns: 1fr;
}
@media (min-width: 640px) {
  .m2g-store-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 1200px) {
  .m2g-store-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
}
.m2g-store-grid.is-list {
  grid-template-columns: 1fr;
}

.m2g-store-card {
  background: #fff;
  border: 1px solid #E5E7EB;
  border-radius: 16px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  height: 100%;
  transition: box-shadow .2s, border-color .2s;
}
.m2g-store-card:hover {
  border-color: #D1D5DB;
  box-shadow: 0 12px 28px -18px rgba(15, 23, 42, .28);
}
.m2g-store-card__media {
  position: relative;
  display: block;
  aspect-ratio: 16 / 10;
  background: #F3F4F6;
  overflow: hidden;
}
.m2g-store-card__media img {
  width: 100%; height: 100%; object-fit: cover; display: block;
  transition: transform .35s;
}
.m2g-store-card:hover .m2g-store-card__media img { transform: scale(1.03); }
.m2g-store-card__fav {
  position: absolute;
  inset-inline-end: 10px;
  bottom: 10px;
  width: 36px; height: 36px;
  border-radius: 50%;
  border: 0;
  background: rgba(255,255,255,.95);
  color: #9CA3AF;
  cursor: pointer;
  display: grid; place-items: center;
  box-shadow: 0 4px 12px rgba(0,0,0,.12);
}
.m2g-store-card__fav.is-saved { color: #EF5DA8; }
.m2g-store-card__body {
  padding: 14px 16px 16px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  flex: 1;
}
.m2g-store-card__tag {
  align-self: flex-start;
  display: inline-flex;
  padding: 4px 10px;
  border-radius: 999px;
  background: #ECFDF5;
  color: #0F766E;
  font-size: .72rem;
  font-weight: 800;
}
.m2g-store-card__title {
  margin: 0;
  font-size: 1rem;
  font-weight: 800;
  line-height: 1.45;
  color: #111827;
}
.m2g-store-card__title a {
  color: inherit;
  text-decoration: none !important;
}
.m2g-store-card__title a:hover { color: #0F766E; }
.m2g-store-card__meta {
  margin: 0;
  color: #6B7280;
  font-size: .8rem;
  line-height: 1.5;
  font-weight: 600;
}
.m2g-store-card__foot {
  margin-top: auto;
  padding-top: 10px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  border-top: 1px solid #F3F4F6;
}
.m2g-store-card__price {
  font-size: .88rem;
  font-weight: 800;
  color: #111827;
}
.m2g-store-card__link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: .82rem;
  font-weight: 800;
  color: #0F766E;
  text-decoration: none !important;
}
.m2g-store-card__link:hover { color: #0D9488; }

.m2g-store-card--list {
  flex-direction: row;
  align-items: stretch;
}
.m2g-store-card--list .m2g-store-card__media {
  width: min(280px, 38%);
  aspect-ratio: auto;
  min-height: 160px;
  flex-shrink: 0;
}
.m2g-store-card--list .m2g-store-card__body { padding: 18px 20px; }

.m2g-store-foot {
  margin-top: 22px;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.m2g-store-pagesize select {
  height: 38px;
  padding: 0 28px 0 12px;
  border: 1px solid #E5E7EB;
  border-radius: 10px;
  background: #fff;
  font: inherit;
  font-size: .82rem;
  font-weight: 700;
  color: #374151;
  appearance: none;
}
.m2g-store-pager {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: .85rem;
  font-weight: 700;
  color: #4B5563;
}
.m2g-store-pager button {
  width: 36px; height: 36px;
  border-radius: 10px;
  border: 1px solid #E5E7EB;
  background: #fff;
  cursor: pointer;
  color: #374151;
}
.m2g-store-pager button:disabled { opacity: .4; cursor: default; }

@media (max-width: 640px) {
  .m2g-store-search { grid-template-columns: 1fr; }
  .m2g-store-card--list { flex-direction: column; }
  .m2g-store-card--list .m2g-store-card__media { width: 100%; aspect-ratio: 16/10; min-height: 0; }
  .m2g-store-sort span { display: none; }
}
</style>
