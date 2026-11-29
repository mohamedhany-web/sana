<style>
/* ═══ math2go pricing — white fare board ═══ */
body.m2g-pricing {
  --ink: #2A1050;
  --go: #3EC4FF;
  --live: #EF5DA8;
  --gold: #FFD233;
  --teal: #0F766E;
  --line: #E8E8EE;
  --muted: #6B5B80;
  --paper: #FFFFFF;
  --soft: #F7F7F9;
  background: #fff !important;
}
/* Keep navbar always solid/visible on white pricing pages */
body.m2g-pricing #m2g-pub-nav,
body.m2g-pricing #m2g-pub-nav.m2g-pub-nav--hero,
body.m2g-pricing #m2g-pub-nav.is-solid {
  position: fixed !important;
  top: 0; left: 0; right: 0;
  z-index: 1000;
  background: #fff !important;
  border-bottom: 1px solid var(--line) !important;
  box-shadow: none !important;
}
body.m2g-pricing #m2g-pub-nav .m2g-pub-nav__links a,
body.m2g-pricing #m2g-pub-nav .m2g-pub-nav__login,
body.m2g-pricing #m2g-pub-nav .m2g-pub-nav__burger,
body.m2g-pricing #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__links a,
body.m2g-pricing #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__login,
body.m2g-pricing #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__burger {
  color: var(--ink) !important;
}
body.m2g-pricing #m2g-pub-nav .m2g-pub-nav__links a.is-active {
  color: var(--ink) !important;
}
body.m2g-pricing #m2g-pub-nav .m2g-pub-lang__opt { color: var(--muted) !important; }
body.m2g-pricing #m2g-pub-nav .m2g-pub-lang__opt.is-active {
  background: var(--ink) !important;
  color: #fff !important;
}
.m2g-pub-pricing-page {
  padding-top: calc(72px + env(safe-area-inset-top, 0px));
  background: #fff;
  color: var(--ink);
}
@media (max-width: 991px) {
  .m2g-pub-pricing-page { padding-top: calc(64px + env(safe-area-inset-top, 0px)); }
}

.m2g-pub-btn--purple {
  background: var(--ink);
  color: #fff;
  box-shadow: none;
}
.m2g-pub-btn--purple:hover { background: #3A1A6E; transform: translateY(-1px); }
.m2g-pub-btn--ghost-light {
  background: transparent;
  color: #fff;
  border: 1.5px solid rgba(255,255,255,.35);
}
.m2g-pub-btn--ghost-light:hover { background: rgba(255,255,255,.1); }
.m2g-pub-btn--outline-purple {
  background: #fff;
  color: var(--ink);
  border: 1.5px solid var(--line);
  box-shadow: none;
}
.m2g-pub-btn--outline-purple:hover { border-color: var(--ink); }

/* Masthead — white, brand-first */
.m2g-pub-prx-hero {
  position: relative;
  overflow: hidden;
  text-align: start;
  padding: clamp(36px, 5vw, 56px) 0 28px;
  background: #fff;
  border-bottom: 1px solid var(--line);
}
.m2g-pub-prx-hero::after { display: none; }
.m2g-pub-prx-hero__inner {
  position: relative;
  z-index: 1;
  max-width: 920px;
  margin-inline: 0;
  display: grid;
  gap: 18px;
}
@media (min-width: 900px) {
  .m2g-pub-prx-hero__inner {
    grid-template-columns: 1.2fr .8fr;
    align-items: end;
    max-width: none;
    gap: 40px;
  }
  .m2g-pub-prx-hero__copy { max-width: 36rem; }
  .m2g-pub-prx-trust { margin: 0; max-width: none; }
}
.m2g-pub-prx-hero__brand {
  font-family: var(--font-thmanyah-display), var(--font);
  font-size: clamp(2.4rem, 6vw, 3.6rem);
  font-weight: 800;
  line-height: .95;
  letter-spacing: -0.03em;
  color: var(--ink);
  margin: 0 0 10px;
}
.m2g-pub-prx-hero__brand span { color: var(--go); }
.m2g-pub-prx-hero__eyebrow {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 6px 12px; border-radius: 999px; margin-bottom: 12px;
  background: #EEF8FF; border: 1px solid #D7EEF9;
  font-size: .75rem; font-weight: 800; color: #0B6E99;
}
.m2g-pub-prx-hero__title {
  font-size: clamp(1.35rem, 3vw, 1.85rem);
  font-weight: 800;
  color: var(--ink);
  line-height: 1.35;
  margin: 0 0 10px;
  letter-spacing: 0;
}
.m2g-pub-prx-hero__title .hl {
  color: var(--teal);
  display: inline;
}
.m2g-pub-prx-hero__sub {
  color: var(--muted);
  font-size: .95rem;
  line-height: 1.75;
  margin: 0 0 18px;
  max-width: 38rem;
  font-weight: 600;
}
.m2g-pub-prx-hero__actions {
  display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 0;
  justify-content: flex-start;
}

.m2g-pub-prx-trust {
  display: grid;
  gap: 10px;
  grid-template-columns: 1fr;
  max-width: 360px;
}
.m2g-pub-prx-trust__item {
  padding: 14px 16px;
  border-radius: 14px;
  text-align: start;
  background: var(--soft);
  border: 1px solid var(--line);
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 4px 12px;
  align-items: center;
  transition: none;
}
.m2g-pub-prx-trust__item:hover { transform: none; background: var(--soft); }
.m2g-pub-prx-trust__item i {
  grid-row: span 2;
  width: 36px; height: 36px; border-radius: 10px;
  display: grid; place-items: center;
  background: #fff; color: var(--teal); margin: 0;
  border: 1px solid var(--line); font-size: .9rem;
}
.m2g-pub-prx-trust__item strong {
  font-size: .95rem; font-weight: 900; color: var(--ink); line-height: 1.2;
}
.m2g-pub-prx-trust__item span {
  font-size: .72rem; font-weight: 700; color: var(--muted); margin: 0;
}

/* Path lanes */
.m2g-prx-lanes {
  display: grid;
  gap: 10px;
  grid-template-columns: 1fr;
  margin: 22px 0 0;
}
@media (min-width: 768px) {
  .m2g-prx-lanes { grid-template-columns: repeat(3, 1fr); }
}
.m2g-prx-lane {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 16px;
  border-radius: 14px;
  border: 1px solid var(--line);
  background: #fff;
  text-decoration: none !important;
  color: var(--ink);
  transition: border-color .15s, background .15s;
}
.m2g-prx-lane:hover { background: var(--soft); border-color: #D4D4DC; }
.m2g-prx-lane__icon {
  width: 40px; height: 40px; border-radius: 12px;
  display: grid; place-items: center; color: #fff; flex-shrink: 0;
}
.m2g-prx-lane--rec .m2g-prx-lane__icon { background: var(--ink); }
.m2g-prx-lane--one .m2g-prx-lane__icon { background: var(--go); }
.m2g-prx-lane--group .m2g-prx-lane__icon { background: var(--live); }
.m2g-prx-lane strong { display: block; font-size: .9rem; font-weight: 800; }
.m2g-prx-lane small { display: block; font-size: .72rem; color: var(--muted); font-weight: 600; margin-top: 2px; }

/* Plans board */
.m2g-prx-board {
  padding: clamp(36px, 5vw, 56px) 0;
  background: #fff;
}
.m2g-prx-board .m2g-pub-head { margin-bottom: 28px !important; text-align: start; }
.m2g-prx-board .m2g-pub-head--center { text-align: start; }
.m2g-prx-board .m2g-pub-head__sub { margin-inline: 0; }
.m2g-prx-board .m2g-pub-head__line { margin-inline: 0; }

.m2g-pub-prx-billing { text-align: start; margin-bottom: 28px; }
.m2g-pub-prx-billing__save {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 6px 12px; border-radius: 999px; margin-bottom: 12px;
  background: #FFF8E1; border: 1px solid #F5E6A8; color: #8A6A00;
  font-size: .76rem; font-weight: 800;
}
.m2g-pub-prx-billing__save i { color: #C9A227; }
.m2g-pub-prx-toggle {
  display: inline-flex; flex-wrap: wrap; gap: 0;
  padding: 0; border-radius: 12px;
  background: #fff; border: 1px solid var(--line);
  box-shadow: none; overflow: hidden;
}
.m2g-pub-prx-toggle button {
  padding: 12px 18px; border-radius: 0; border: 0;
  border-inline-end: 1px solid var(--line);
  cursor: pointer; font-family: inherit; font-weight: 800; font-size: .84rem;
  color: var(--muted); background: #fff; transition: background .15s, color .15s;
  min-height: 46px;
}
.m2g-pub-prx-toggle button:last-child { border-inline-end: 0; }
.m2g-pub-prx-toggle button.is-active {
  background: var(--teal);
  color: #fff;
  box-shadow: none;
}
.m2g-pub-prx-toggle button small {
  display: block; font-size: .62rem; font-weight: 800; opacity: .85; margin-top: 2px;
}

/* Ticket plans */
.m2g-pub-prx-plans {
  display: grid;
  gap: 16px;
  align-items: stretch;
}
@media (min-width: 992px) {
  .m2g-pub-prx-plans {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
  }
}
.m2g-pub-prx-plan {
  position: relative;
  display: flex;
  flex-direction: column;
  border-radius: 18px;
  overflow: hidden;
  background: #fff;
  border: 1px solid var(--line);
  box-shadow: none;
  backdrop-filter: none;
  transition: border-color .2s, box-shadow .2s, transform .2s;
}
.m2g-pub-prx-plan:hover {
  transform: translateY(-3px);
  border-color: #D1D5DB;
  box-shadow: 0 16px 36px -24px rgba(15,23,42,.28);
}
.m2g-pub-prx-plan.is-featured {
  border: 2px solid var(--ink);
  box-shadow: 0 20px 40px -28px rgba(42,16,80,.35);
  transform: none;
  z-index: 2;
  background:
    linear-gradient(#fff, #fff) padding-box,
    linear-gradient(135deg, var(--ink), var(--go)) border-box;
  border: 2px solid transparent;
}
.m2g-pub-prx-plan.is-featured::before {
  content: '';
  position: absolute;
  inset-inline-start: 0; top: 0; bottom: 0;
  width: 5px;
  background: var(--gold);
}
@media (max-width: 991px) {
  .m2g-pub-prx-plan.is-featured { transform: none; order: -1; }
}
.m2g-pub-prx-plan.is-featured:hover { transform: translateY(-3px); }

.m2g-pub-prx-plan__ribbon {
  position: absolute; top: 14px; inset-inline-end: 14px; left: auto; transform: none;
  padding: 5px 10px; border-radius: 999px; white-space: nowrap;
  font-size: .7rem; font-weight: 900; z-index: 3;
  background: var(--gold);
  color: var(--ink);
  box-shadow: none;
}
.m2g-pub-prx-plan__ribbon--value {
  background: var(--live);
  color: #fff;
}
.m2g-pub-prx-plan__head { padding: 22px 22px 12px; }
.m2g-pub-prx-plan__icon {
  width: 44px; height: 44px; border-radius: 12px; margin-bottom: 14px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.1rem; color: #fff;
  background: var(--ink);
  box-shadow: none;
}
.m2g-pub-prx-plan.is-featured .m2g-pub-prx-plan__icon {
  background: var(--gold);
  color: var(--ink);
}
.m2g-pub-prx-plan__tagline {
  font-size: .7rem; font-weight: 900; color: var(--teal);
  text-transform: uppercase; letter-spacing: .04em; margin-bottom: 6px;
}
.m2g-pub-prx-plan__name {
  font-size: 1.2rem; font-weight: 900; margin: 0 0 8px; color: var(--ink); line-height: 1.3;
}
.m2g-pub-prx-plan__desc {
  font-size: .84rem; color: var(--muted); line-height: 1.65; margin: 0; font-weight: 600;
}
.m2g-pub-prx-plan__price-block {
  padding: 0 22px 18px;
  border-bottom: 1px dashed var(--line);
}
.m2g-pub-prx-plan__price { display: flex; align-items: baseline; gap: 6px; flex-wrap: wrap; }
.m2g-pub-prx-plan__price strong {
  font-size: clamp(1.75rem, 4vw, 2.25rem);
  font-weight: 900; color: var(--ink); line-height: 1;
}
.m2g-pub-prx-plan__price strong.is-contact-price {
  font-size: clamp(1.05rem, 3vw, 1.3rem);
  line-height: 1.35; color: var(--teal);
}
.m2g-pub-prx-plan__price span { font-size: .84rem; font-weight: 700; color: var(--muted); }
.m2g-pub-prx-plan__contact-sub {
  margin: 8px 0 0; font-size: .76rem; line-height: 1.65; font-weight: 700; color: var(--muted); max-width: 28ch;
}
.m2g-pub-prx-plan__hint { margin: 8px 0 0; font-size: .74rem; font-weight: 800; color: var(--teal); }
.m2g-pub-prx-pricing-note {
  max-width: 560px; margin: 12px 0 0; padding: 12px 14px; border-radius: 12px;
  background: #FFF8E1; border: 1px solid #F5E6A8; color: #8A6A00;
  font-size: .84rem; font-weight: 700; line-height: 1.7;
}
.m2g-pub-prx-plan__equiv { font-size: .74rem; font-weight: 700; color: var(--teal); margin-top: 6px; }
.m2g-pub-prx-plan__period { font-size: .72rem; color: var(--muted); font-weight: 600; margin-top: 4px; }
.m2g-pub-prx-plan__body { padding: 18px 22px 22px; flex: 1; display: flex; flex-direction: column; }
.m2g-pub-prx-plan__benefits { list-style: none; margin: 0 0 20px; padding: 0; flex: 1; }
.m2g-pub-prx-plan__benefits li {
  display: flex; align-items: flex-start; gap: 10px;
  font-size: .84rem; font-weight: 600; color: var(--ink);
  line-height: 1.6; margin-bottom: 10px;
}
.m2g-pub-prx-plan__benefits li i { color: var(--teal); margin-top: 4px; font-size: .75rem; flex-shrink: 0; }
.m2g-pub-prx-plan__cta { width: 100%; justify-content: center; margin-top: auto; border-radius: 12px; }

/* Compare */
.m2g-pub-prx-compare-wrap {
  overflow-x: auto; -webkit-overflow-scrolling: touch;
  border-radius: 16px; border: 1px solid var(--line);
  background: #fff; box-shadow: none;
}
.m2g-pub-prx-compare { width: 100%; min-width: 680px; border-collapse: collapse; }
.m2g-pub-prx-compare th, .m2g-pub-prx-compare td {
  padding: 14px 16px; text-align: center; border-bottom: 1px solid #F0F0F3;
  font-size: .84rem; font-weight: 600;
}
.m2g-pub-prx-compare th {
  background: var(--soft);
  font-weight: 900; color: var(--ink); font-size: .8rem;
}
.m2g-pub-prx-compare th:first-child, .m2g-pub-prx-compare td:first-child { text-align: start; min-width: 200px; }
.m2g-pub-prx-compare th.is-featured-col { background: #FFF8E1; color: var(--ink); }
.m2g-pub-prx-compare td.is-featured-col { background: #FFFCFO; background: #FFFDF5; }
.m2g-pub-prx-compare .feat-label {
  display: flex; align-items: center; gap: 10px; font-weight: 800; color: var(--ink);
}
.m2g-pub-prx-compare .feat-label i {
  width: 32px; height: 32px; border-radius: 10px; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center;
  background: var(--soft); color: var(--teal); font-size: .8rem;
}
.m2g-pub-prx-compare .cell-yes { color: var(--teal); font-size: 1rem; }
.m2g-pub-prx-compare .cell-no { color: #D1D5DB; font-size: .9rem; }
.m2g-pub-prx-compare .cell-text { color: var(--ink); font-size: .78rem; font-weight: 700; }

/* Why */
.m2g-pub-prx-why {
  display: grid; gap: 14px;
  grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 768px) { .m2g-pub-prx-why { grid-template-columns: repeat(3, 1fr); } }
@media (min-width: 1200px) { .m2g-pub-prx-why { grid-template-columns: repeat(4, 1fr); } }
.m2g-pub-prx-why__card:nth-child(7) { grid-column: span 1; }
@media (min-width: 768px) and (max-width: 1199px) {
  .m2g-pub-prx-why__card:nth-child(7) { grid-column: 2 / 3; }
}
.m2g-pub-prx-why__card {
  padding: 20px 18px; border-radius: 16px;
  background: #fff; border: 1px solid var(--line);
  box-shadow: none;
  transition: border-color .2s, transform .2s;
}
.m2g-pub-prx-why__card:hover {
  transform: translateY(-2px);
  border-color: #D1D5DB;
  box-shadow: none;
}
.m2g-pub-prx-why__icon {
  width: 42px; height: 42px; border-radius: 12px; margin-bottom: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1rem; color: #fff;
  background: var(--ink);
}
.m2g-pub-prx-why__card:nth-child(3n) .m2g-pub-prx-why__icon { background: var(--go); }
.m2g-pub-prx-why__card:nth-child(3n+2) .m2g-pub-prx-why__icon { background: var(--live); }
.m2g-pub-prx-why__card strong { display: block; font-size: .9rem; font-weight: 900; margin-bottom: 6px; color: var(--ink); }
.m2g-pub-prx-why__card p { margin: 0; font-size: .78rem; color: var(--muted); line-height: 1.65; font-weight: 600; }

/* Metrics */
.m2g-pub-prx-metrics {
  display: grid; gap: 12px;
  grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 768px) { .m2g-pub-prx-metrics { grid-template-columns: repeat(4, 1fr); } }
.m2g-pub-prx-metric {
  text-align: start; padding: 20px 18px; border-radius: 16px;
  background: #fff; border: 1px solid var(--line);
  box-shadow: none; position: relative; overflow: hidden;
}
.m2g-pub-prx-metric::before {
  content: ''; position: absolute; inset-inline-start: 0; top: 0; bottom: 0; width: 4px;
  background: var(--go);
}
.m2g-pub-prx-metric:nth-child(2)::before { background: var(--live); }
.m2g-pub-prx-metric:nth-child(3)::before { background: var(--gold); }
.m2g-pub-prx-metric i { font-size: 1.1rem; color: var(--ink); margin-bottom: 10px; display: block; }
.m2g-pub-prx-metric strong {
  display: block; font-size: clamp(1.35rem, 3vw, 1.75rem); font-weight: 900;
  color: var(--ink); line-height: 1.1; margin-bottom: 4px;
}
.m2g-pub-prx-metric span { font-size: .76rem; font-weight: 700; color: var(--muted); }

/* FAQ cleanup on pricing */
body.m2g-pricing .m2g-pub-faq-m__visual { display: none; }
body.m2g-pricing .m2g-pub-faq-m { grid-template-columns: 1fr; max-width: 720px; margin-inline: auto; }
body.m2g-pricing .m2g-pub-faq-item {
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 14px;
  margin-bottom: 10px;
  overflow: hidden;
}

/* Final CTA — ink strip */
.m2g-pub-prx-final {
  position: relative; overflow: hidden;
  padding: clamp(48px, 7vw, 72px) 0;
  background: var(--ink);
}
.m2g-pub-prx-final::before { display: none; }
.m2g-pub-prx-final__box {
  position: relative; z-index: 1; text-align: start; color: #fff;
  padding: 0; border-radius: 0; background: transparent; border: 0;
  backdrop-filter: none; max-width: 640px; margin-inline: 0;
}
.m2g-pub-prx-final__box h2 {
  font-size: clamp(1.5rem, 4vw, 2.1rem); font-weight: 900; margin: 0 0 12px;
}
.m2g-pub-prx-final__box p {
  opacity: .82; line-height: 1.75; margin: 0 0 22px; max-width: 480px;
  font-weight: 600; font-size: .95rem;
}
.m2g-pub-prx-final__actions {
  display: flex; flex-wrap: wrap; justify-content: flex-start; gap: 10px;
}

.m2g-pub-section--soft { background: var(--soft) !important; }
body.m2g-pricing .m2g-pub-section { background: #fff; }
body.m2g-pricing .m2g-pub-section--soft { background: var(--soft) !important; }
.m2g-pub-head--center { text-align: center; }
body.m2g-pricing .m2g-prx-board .m2g-pub-head--center,
body.m2g-pricing #compare .m2g-pub-head--center,
body.m2g-pricing #faq .m2g-pub-head--center {
  text-align: start;
}
body.m2g-pricing #compare .m2g-pub-head__sub,
body.m2g-pricing #faq .m2g-pub-head__sub,
body.m2g-pricing .m2g-prx-board .m2g-pub-head__sub {
  margin-inline: 0;
}
.m2g-pub-head__eyebrow {
  display: inline-block; font-size: .75rem; font-weight: 800; color: var(--teal); margin-bottom: 8px;
}
.m2g-pub-head__sub {
  color: var(--muted); font-size: .92rem; line-height: 1.75; max-width: 560px;
  margin: 8px auto 0; font-weight: 600;
}
body.m2g-pricing .m2g-pub-head__title .hl { color: var(--teal); }

@media (max-width: 639px) {
  .m2g-pub-prx-hero__actions { justify-content: stretch; }
  .m2g-pub-prx-hero__actions .m2g-pub-btn { flex: 1; justify-content: center; }
  .m2g-pub-prx-plan__head, .m2g-pub-prx-plan__price-block, .m2g-pub-prx-plan__body { padding-inline: 18px; }
  .m2g-pub-prx-why { grid-template-columns: 1fr; }
  .m2g-pub-prx-why__card:nth-child(7) { grid-column: auto; }
  .m2g-pub-prx-trust { max-width: none; }
}
</style>
