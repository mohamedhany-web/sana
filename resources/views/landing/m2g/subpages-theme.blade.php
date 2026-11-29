<style>
/* ═══ math2go sub-pages — white solid chrome ═══ */
body.m2g-sub {
  --ink: #2A1050;
  --go: #3EC4FF;
  --live: #EF5DA8;
  --gold: #FFD233;
  --teal: #0F766E;
  --line: #E8E8EE;
  --muted: #6B5B80;
  --soft: #F7F7F9;
  background: #fff !important;
}
body.m2g-sub #m2g-pub-nav,
body.m2g-sub #m2g-pub-nav.m2g-pub-nav--hero,
body.m2g-sub #m2g-pub-nav.is-solid {
  position: fixed !important;
  top: 0; left: 0; right: 0;
  z-index: 1000;
  background: #fff !important;
  border-bottom: 1px solid var(--line) !important;
  box-shadow: none !important;
}
body.m2g-sub #m2g-pub-nav .m2g-pub-nav__links a,
body.m2g-sub #m2g-pub-nav .m2g-pub-nav__login,
body.m2g-sub #m2g-pub-nav .m2g-pub-nav__burger {
  color: var(--ink) !important;
}
body.m2g-sub #m2g-pub-nav .m2g-pub-nav__links a.is-active { color: var(--ink) !important; }
body.m2g-sub #m2g-pub-nav .m2g-pub-lang__opt { color: var(--muted) !important; }
body.m2g-sub #m2g-pub-nav .m2g-pub-lang__opt.is-active {
  background: var(--ink) !important; color: #fff !important;
}

.m2g-pub-sub-page {
  padding-top: calc(72px + env(safe-area-inset-top, 0px));
  background: #fff;
  color: var(--ink, #2A1050);
}
@media (max-width: 991px) {
  .m2g-pub-sub-page { padding-top: calc(64px + env(safe-area-inset-top, 0px)); }
}

.m2g-pub-btn--purple { background: var(--ink, #2A1050); color: #fff; box-shadow: none; }
.m2g-pub-btn--purple:hover { background: #3A1A6E; transform: translateY(-1px); }
.m2g-pub-btn--ghost-light {
  background: transparent; color: var(--ink, #2A1050);
  border: 1.5px solid var(--line, #E8E8EE);
}
.m2g-pub-btn--ghost-light:hover { border-color: var(--ink, #2A1050); background: var(--soft, #F7F7F9); }
.m2g-pub-btn--outline-purple {
  background: #fff; color: var(--ink, #2A1050);
  border: 1.5px solid var(--line, #E8E8EE); box-shadow: none;
}
.m2g-pub-btn--outline-purple:hover { border-color: var(--ink, #2A1050); }
.m2g-pub-section--soft { background: var(--soft, #F7F7F9); }
.m2g-pub-head--center { text-align: center; }
.m2g-pub-head__eyebrow {
  display: inline-block; font-size: 0.75rem; font-weight: 800;
  color: var(--teal, #0F766E); margin-bottom: 8px;
}
.m2g-pub-head__sub {
  color: var(--muted, #6B5B80); font-size: 0.92rem; line-height: 1.75;
  max-width: 560px; margin: 8px auto 0; font-weight: 600;
}

/* Hero — white masthead */
.m2g-pub-sub-hero {
  position: relative; overflow: hidden;
  padding: clamp(36px, 5vw, 56px) 0 28px;
  background:
    radial-gradient(ellipse 55% 50% at 100% 0%, rgba(62,196,255,.10), transparent 55%),
    radial-gradient(ellipse 40% 45% at 0% 100%, rgba(239,93,168,.07), transparent 50%),
    #fff;
  border-bottom: 1px solid var(--line, #E8E8EE);
}
.m2g-pub-sub-hero__grid { display: grid; gap: 28px; align-items: end; }
@media (min-width: 992px) { .m2g-pub-sub-hero__grid { grid-template-columns: 1fr auto; gap: 40px; } }
.m2g-pub-sub-hero__content { text-align: start; position: relative; z-index: 1; }
.m2g-pub-sub-hero__breadcrumb {
  display: flex; flex-wrap: wrap; align-items: center; gap: 8px;
  font-size: 0.78rem; font-weight: 700; color: var(--muted, #6B5B80); margin-bottom: 14px;
}
.m2g-pub-sub-hero__breadcrumb a { color: var(--ink, #2A1050); text-decoration: none !important; }
.m2g-pub-sub-hero__breadcrumb a:hover { color: var(--teal, #0F766E); }
.m2g-pub-sub-hero__eyebrow {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 6px 12px; border-radius: 999px; margin-bottom: 12px;
  background: #EEF8FF; border: 1px solid #D7EEF9;
  font-size: 0.74rem; font-weight: 800; color: #0B6E99;
}
.m2g-pub-sub-hero__title {
  font-size: clamp(1.85rem, 4.5vw, 2.65rem); font-weight: 900;
  color: var(--ink, #2A1050); line-height: 1.2; margin: 0 0 12px;
  letter-spacing: -.02em;
}
.m2g-pub-sub-hero__title .hl { color: var(--teal, #0F766E); }
.m2g-pub-sub-hero__sub {
  color: var(--muted, #6B5B80); line-height: 1.8; margin: 0 0 20px;
  font-weight: 600; font-size: 0.95rem; max-width: 34rem;
}
.m2g-pub-sub-hero__actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: flex-start; }
.m2g-pub-sub-hero__stats { display: flex; flex-wrap: wrap; gap: 10px; justify-content: flex-start; }
@media (min-width: 992px) { .m2g-pub-sub-hero__stats { justify-content: flex-end; flex-direction: column; } }
.m2g-pub-sub-hero__stat {
  padding: 16px 18px; border-radius: 16px; text-align: start; min-width: 120px;
  background: var(--soft, #F7F7F9); border: 1px solid var(--line, #E8E8EE);
}
.m2g-pub-sub-hero__stat strong {
  display: block; font-size: 1.45rem; font-weight: 900;
  color: var(--ink, #2A1050); line-height: 1.1;
}
.m2g-pub-sub-hero__stat span {
  font-size: 0.72rem; font-weight: 700; color: var(--muted, #6B5B80);
  margin-top: 4px; display: block;
}
.m2g-pub-sub-hero__illus {
  max-width: 180px; margin-inline: 0; opacity: 0.95;
  animation: m2gIllusFloat 5s ease-in-out infinite;
}

/* Search bar */
.m2g-pub-sub-toolbar {
    display: flex; flex-direction: column; gap: 16px; margin-bottom: 28px;
}
@media (min-width: 768px) { .m2g-pub-sub-toolbar { flex-direction: row; align-items: center; justify-content: space-between; } }
.m2g-pub-sub-search {
    position: relative; width: 100%; max-width: 420px;
}
.m2g-pub-sub-search input {
    width: 100%; padding: 14px 16px 14px 44px; border-radius: 999px;
    border: 1.5px solid #E6F8F5; background: #fff;
    font-family: inherit; font-size: 0.88rem; font-weight: 600; color: var(--text);
    box-shadow: 0 8px 24px -12px rgba(0,143,127,0.12);
    outline: none; transition: border-color 0.2s, box-shadow 0.2s;
}
.m2g-pub-sub-search input:focus { border-color: var(--p-light); box-shadow: 0 0 0 4px rgba(0,179,159,0.1); }
.m2g-pub-sub-search i { position: absolute; top: 50%; transform: translateY(-50%); right: 16px; color: var(--muted); pointer-events: none; }
.m2g-pub-sub-toolbar p { font-size: 0.82rem; color: var(--muted); font-weight: 600; line-height: 1.65; margin: 0; max-width: 480px; }
.m2g-pub-sub-toolbar--search-only { justify-content: flex-end; }

/* Instructor cards */
.m2g-pub-inst-grid {
    display: grid; gap: 20px;
    grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 768px) { .m2g-pub-inst-grid { grid-template-columns: repeat(3, 1fr); } }
@media (min-width: 1200px) { .m2g-pub-inst-grid { grid-template-columns: repeat(4, 1fr); } }
.m2g-pub-inst-card {
    border-radius: 22px; overflow: hidden;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 10px 32px -14px rgba(0,143,127,0.12);
    transition: transform 0.28s, box-shadow 0.28s;
    color: inherit; display: flex; flex-direction: column; height: 100%;
}
.m2g-pub-inst-card:hover { transform: translateY(-6px); box-shadow: 0 22px 48px -16px rgba(0,143,127,0.22); }
.m2g-pub-inst-card__main {
    text-decoration: none !important; color: inherit;
    display: flex; flex-direction: column; flex: 1;
}
.m2g-pub-inst-card__book {
    margin: 0 14px 14px;
    justify-content: center;
    font-size: 0.82rem;
    padding: 10px 14px;
}
.m2g-pub-btn--sm { padding: 10px 16px; font-size: 0.82rem; }
.m2g-pub-inst-card__pill--book { color: #047857; background: rgba(209,250,229,0.95); }
.m2g-pub-inst-card__photo {
    aspect-ratio: 1; overflow: hidden; position: relative;
    background: linear-gradient(135deg, #EEF3F6, #E6F8F5);
    display: flex; align-items: center; justify-content: center;
}
.m2g-pub-inst-card__photo img { width: 100%; height: 100%; object-fit: cover; }
.m2g-pub-inst-card__photo .av {
    width: 72px; height: 72px; border-radius: 50%;
    background: linear-gradient(135deg, var(--p-dark), var(--p-light));
    color: #fff; font-size: 1.75rem; font-weight: 900;
    display: flex; align-items: center; justify-content: center;
}
.m2g-pub-inst-card__badge {
    position: absolute; top: 10px; right: 10px;
    padding: 4px 10px; border-radius: 999px; font-size: 0.62rem; font-weight: 900;
    background: linear-gradient(135deg, var(--gold), var(--gold-dark)); color: var(--p-dark);
    display: inline-flex; align-items: center; gap: 4px;
}
.m2g-pub-inst-card__pill {
    position: absolute; bottom: 10px; left: 10px;
    padding: 4px 10px; border-radius: 999px; font-size: 0.65rem; font-weight: 800;
    background: rgba(255,255,255,0.92); color: var(--p-dark);
}
.m2g-pub-inst-card__body { padding: 16px 18px 20px; flex: 1; display: flex; flex-direction: column; }
.m2g-pub-inst-card__body strong { font-size: 0.95rem; font-weight: 900; color: var(--text); display: block; margin-bottom: 4px; }
.m2g-pub-inst-card__headline { font-size: 0.78rem; color: var(--p); font-weight: 700; line-height: 1.5; margin-bottom: 10px; }
.m2g-pub-inst-card__skills { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
.m2g-pub-inst-card__skills span {
    font-size: 0.65rem; font-weight: 800; padding: 3px 8px; border-radius: 999px;
    background: #EEF3F6; color: var(--p-dark);
}
.m2g-pub-inst-card__meta { margin-bottom: 8px; }
.m2g-pub-inst-card__meta-label {
    display: block; font-size: 0.65rem; font-weight: 800; color: var(--muted); margin-bottom: 4px;
}
.m2g-pub-inst-card__exp, .m2g-pub-inst-card__booking {
    font-size: 0.72rem; color: var(--muted); font-weight: 700; margin: 0 0 8px;
    display: flex; align-items: center; gap: 6px;
}
.m2g-pub-inst-card__exp i, .m2g-pub-inst-card__booking i { color: var(--gold); font-size: 0.7rem; }
.m2g-pub-inst-card__bio { font-size: 0.72rem; color: var(--muted); line-height: 1.6; margin-bottom: 12px; flex: 1; font-weight: 600; }
.m2g-pub-inst-card__link { font-size: 0.78rem; font-weight: 800; color: var(--p); display: inline-flex; align-items: center; gap: 6px; margin-top: auto; }

/* Empty state */
.m2g-pub-sub-empty {
    text-align: center; padding: 48px 24px; border-radius: 24px;
    background: #fff; border: 1px dashed #B2EBE3;
}
.m2g-pub-sub-empty__icon {
    width: 64px; height: 64px; margin: 0 auto 16px; border-radius: 18px;
    background: #EEF3F6; color: var(--p); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
}

/* Certificate cards */
.m2g-pub-cert-grid { display: grid; gap: 20px; }
@media (min-width: 768px) { .m2g-pub-cert-grid { grid-template-columns: repeat(2, 1fr); max-width: 900px; margin-inline: auto; } }
.m2g-pub-cert-card {
    padding: 32px 28px; border-radius: 24px; text-align: center;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 12px 40px -16px rgba(0,143,127,0.12);
    transition: transform 0.25s;
}
.m2g-pub-cert-card:hover { transform: translateY(-4px); }
.m2g-pub-cert-card__icon {
    width: 56px; height: 56px; margin: 0 auto 16px; border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; color: #fff;
    background: linear-gradient(135deg, var(--p-dark), var(--p-light));
}
.m2g-pub-cert-card__icon--gold { background: linear-gradient(135deg, var(--gold-dark), var(--gold)); color: var(--p-dark); }
.m2g-pub-cert-card h3 { font-size: 1.1rem; font-weight: 900; margin: 0 0 10px; color: var(--text); }
.m2g-pub-cert-card > p { font-size: 0.85rem; color: var(--muted); line-height: 1.7; margin: 0 0 20px; font-weight: 600; }
.m2g-pub-cert-card ul { list-style: none; margin: 0; padding: 0; text-align: start; }
.m2g-pub-cert-card li {
    display: flex; align-items: flex-start; gap: 10px;
    font-size: 0.82rem; font-weight: 600; color: var(--text); margin-bottom: 10px; line-height: 1.55;
}
.m2g-pub-cert-card li i { color: #059669; margin-top: 3px; flex-shrink: 0; }

.m2g-pub-cert-steps { display: grid; gap: 20px; }
@media (min-width: 768px) { .m2g-pub-cert-steps { grid-template-columns: repeat(3, 1fr); max-width: 960px; margin-inline: auto; } }
.m2g-pub-cert-step {
    text-align: center; padding: 28px 20px; border-radius: 22px;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 8px 28px -12px rgba(0,143,127,0.1);
    position: relative;
}
.m2g-pub-cert-step__num {
    position: absolute; top: -12px; left: 50%; transform: translateX(-50%);
    width: 28px; height: 28px; border-radius: 50%;
    background: linear-gradient(135deg, var(--p-dark), var(--p));
    color: #fff; font-size: 0.72rem; font-weight: 900;
    display: flex; align-items: center; justify-content: center;
}
.m2g-pub-cert-step__icon {
    width: 48px; height: 48px; margin: 8px auto 14px; border-radius: 14px;
    background: #EEF3F6; color: var(--p);
    display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
}
.m2g-pub-cert-step strong { display: block; font-size: 0.92rem; font-weight: 900; margin-bottom: 8px; color: var(--text); }
.m2g-pub-cert-step p { margin: 0; font-size: 0.78rem; color: var(--muted); line-height: 1.65; font-weight: 600; }

.m2g-pub-cert-verify-box {
    padding: clamp(28px, 5vw, 40px); border-radius: 28px; text-align: center;
    background: linear-gradient(145deg, #fff, #EEF3F6);
    border: 1px solid #E6F8F5;
    box-shadow: 0 16px 48px -20px rgba(0,143,127,0.15);
    max-width: 640px; margin-inline: auto;
}
.m2g-pub-cert-disclaimer {
    display: flex; flex-direction: column; gap: 14px; align-items: flex-start;
    max-width: 820px; margin-inline: auto; padding: 22px 24px; border-radius: 20px;
    background: linear-gradient(135deg, #FFFBEB, #FEF3C7);
    border: 1.5px solid #FDE68A;
}
@media (min-width: 768px) {
    .m2g-pub-cert-disclaimer { flex-direction: row; align-items: flex-start; gap: 18px; }
}
.m2g-pub-cert-disclaimer__icon {
    width: 48px; height: 48px; border-radius: 14px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    background: #FBBF24; color: #92400E; font-size: 1.2rem;
}
.m2g-pub-cert-disclaimer h2 {
    margin: 0 0 8px; font-size: 1rem; font-weight: 900; color: #92400E;
}
.m2g-pub-cert-disclaimer p {
    margin: 0; font-size: 0.88rem; line-height: 1.8; color: #78350F; font-weight: 700;
}
.m2g-pub-legal-tabs { margin-bottom: 8px; }
.m2g-pub-legal-tab-note {
    text-align: center; margin: 20px 0 0;
}
.m2g-pub-legal-tab-note a {
    display: inline-flex; align-items: center; gap: 8px;
    font-weight: 800; font-size: 0.88rem; color: var(--p);
    text-decoration: none !important;
}
.m2g-pub-legal-tab-note a:hover { text-decoration: underline !important; }

/* Privacy controller panel */
.m2g-pub-privacy-controller {
    max-width: 900px; margin-inline: auto; padding: 24px 26px; border-radius: 22px;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 12px 40px -18px rgba(0,143,127,0.14);
}
.m2g-pub-privacy-controller__title {
    margin: 0 0 18px; font-size: 1.05rem; font-weight: 900; color: var(--text);
    display: flex; align-items: center; gap: 10px;
}
.m2g-pub-privacy-controller__grid {
    display: grid; gap: 14px; margin: 0 0 22px;
}
@media (min-width: 768px) {
    .m2g-pub-privacy-controller__grid { grid-template-columns: repeat(2, 1fr); }
    .m2g-pub-privacy-controller__grid .is-wide { grid-column: 1 / -1; }
}
.m2g-pub-privacy-controller__grid dt {
    font-size: 0.75rem; font-weight: 800; color: var(--muted); margin-bottom: 4px;
}
.m2g-pub-privacy-controller__grid dd {
    margin: 0; font-size: 0.9rem; font-weight: 700; color: var(--text); line-height: 1.65;
}
.m2g-pub-privacy-controller__grid dd a { color: var(--p); text-decoration: none; }
.m2g-pub-privacy-controller__grid dd a:hover { text-decoration: underline; }
.m2g-pub-privacy-controller__grid .muted { font-size: 0.78rem; color: var(--muted); font-weight: 600; }
.m2g-pub-privacy-controller__subtitle {
    margin: 0 0 12px; font-size: 0.92rem; font-weight: 900; color: var(--text);
}
.m2g-pub-privacy-retention {
    list-style: none; margin: 0 0 20px; padding: 0; display: grid; gap: 8px;
}
.m2g-pub-privacy-retention li {
    font-size: 0.84rem; line-height: 1.7; color: var(--muted); font-weight: 600;
    padding: 10px 12px; border-radius: 12px; background: #EEF3F6; border: 1px solid #E6F8F5;
}
.m2g-pub-privacy-retention strong { color: var(--text); }
.m2g-pub-privacy-deletion {
    padding: 16px 18px; border-radius: 16px; background: linear-gradient(135deg, #FFFBEB, #FEF3C7);
    border: 1px solid #FDE68A;
}
.m2g-pub-privacy-deletion h3 {
    margin: 0 0 8px; font-size: 0.92rem; font-weight: 900; color: #92400E;
    display: flex; align-items: center; gap: 8px;
}
.m2g-pub-privacy-deletion p { margin: 0; font-size: 0.84rem; line-height: 1.8; color: #78350F; font-weight: 700; }

/* Teacher join policy */
.m2g-pub-policy-applicant-notice {
    display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; margin-bottom: 16px;
    border-radius: 14px; background: #EFF6FF; border: 1px solid #BFDBFE; color: #1E40AF;
    font-size: 0.86rem; font-weight: 700; line-height: 1.7;
}
.m2g-pub-policy-applicant-notice i { margin-top: 3px; flex-shrink: 0; }
.m2g-pub-policy-contract-extra {
    max-width: 960px; margin-inline: auto; border-radius: 18px;
    border: 1px solid #E6F8F5; background: #fff; overflow: hidden;
}
.m2g-pub-policy-contract-extra summary {
    cursor: pointer; padding: 16px 20px; list-style: none;
    display: flex; flex-direction: column; gap: 4px;
    font-weight: 900; color: var(--text);
}
.m2g-pub-policy-contract-extra summary::-webkit-details-marker { display: none; }
.m2g-pub-policy-contract-extra summary small {
    font-size: 0.78rem; font-weight: 700; color: var(--muted);
}
.m2g-pub-policy-contract-extra__body {
    padding: 0 20px 20px; display: grid; gap: 16px;
}

/* FAQ layout */
.m2g-pub-faq-layout { display: grid; gap: 28px; }
@media (min-width: 992px) { .m2g-pub-faq-layout { grid-template-columns: 280px 1fr; gap: 36px; align-items: start; } }
.m2g-pub-faq-sidebar { position: sticky; top: 88px; }
.m2g-pub-faq-filters { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
.m2g-pub-faq-filter {
    padding: 12px 16px; border-radius: 12px; border: 1.5px solid #E6F8F5;
    background: #fff; font-family: inherit; font-size: 0.82rem; font-weight: 800;
    color: var(--muted); cursor: pointer; text-align: start; transition: all 0.2s;
}
.m2g-pub-faq-filter:hover { border-color: var(--p-light); color: var(--p); }
.m2g-pub-faq-filter.is-active {
    background: linear-gradient(135deg, var(--p-dark), var(--p));
    border-color: transparent; color: #fff;
}
.m2g-pub-faq-filters--mobile { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
@media (min-width: 992px) { .m2g-pub-faq-filters--mobile { display: none; } }
.m2g-pub-faq-filters--mobile .m2g-pub-faq-filter { width: auto; padding: 8px 14px; font-size: 0.75rem; }
@media (min-width: 992px) { .m2g-pub-faq-sidebar .m2g-pub-faq-filters { display: flex; } .m2g-pub-faq-sidebar > .m2g-pub-faq-filters:first-child { display: flex; } }
.m2g-pub-faq-sidebar .m2g-pub-faq-filters { display: none; }
@media (min-width: 992px) { .m2g-pub-faq-sidebar .m2g-pub-faq-filters { display: flex; } }

.m2g-pub-faq-side-panel {
    padding: 22px; border-radius: 20px;
    background: linear-gradient(135deg, #0B1F33, #00B39F);
    color: #fff;
}
.m2g-pub-faq-side-panel h4 { font-size: 0.72rem; font-weight: 800; opacity: 0.7; margin: 0 0 12px; text-transform: uppercase; letter-spacing: 0.04em; }
.m2g-pub-faq-side-panel a {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 0; color: rgba(255,255,255,0.9); text-decoration: none !important;
    font-size: 0.85rem; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.1);
}
.m2g-pub-faq-side-panel a:last-child { border-bottom: none; }
.m2g-pub-faq-side-panel a i { color: var(--gold); width: 18px; text-align: center; }

.m2g-pub-faq-block { margin-bottom: 32px; }
.m2g-pub-faq-block__title {
    display: flex; align-items: center; gap: 10px;
    font-size: 1.1rem; font-weight: 900; color: var(--text); margin-bottom: 16px;
}
.m2g-pub-faq-block__title i { color: var(--p); }
.m2g-pub-faq-block__title::before {
    content: ''; width: 4px; height: 24px; border-radius: 999px;
    background: linear-gradient(180deg, var(--p), var(--gold));
}

/* Final CTA */
.m2g-pub-sub-final {
    padding: clamp(48px, 7vw, 72px) 0;
    background: linear-gradient(135deg, #0B1F33, #00B39F 55%, #2DD4BF);
}
.m2g-pub-sub-final__box {
    text-align: center; color: #fff; padding: clamp(32px, 5vw, 48px);
    border-radius: 28px; background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.14); backdrop-filter: blur(16px);
    max-width: 720px; margin-inline: auto;
}
.m2g-pub-sub-final__box h2 { font-size: clamp(1.5rem, 4vw, 2.2rem); font-weight: 900; margin: 0 0 12px; }
.m2g-pub-sub-final__box p { opacity: 0.9; line-height: 1.8; margin: 0 auto 24px; max-width: 520px; font-weight: 600; }
.m2g-pub-sub-final__actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }

/* Legal pages (privacy, terms) */
.m2g-pub-legal-intro {
    display: flex; flex-direction: column; gap: 18px; align-items: flex-start;
    padding: clamp(24px, 4vw, 32px); border-radius: 24px;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 12px 40px -16px rgba(0,143,127,0.12);
    max-width: 860px; margin-inline: auto;
}
@media (min-width: 768px) { .m2g-pub-legal-intro { flex-direction: row; align-items: center; gap: 22px; } }
.m2g-pub-legal-intro__icon {
    width: 56px; height: 56px; border-radius: 16px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem; color: #fff;
    background: linear-gradient(135deg, var(--p-dark), var(--p-light));
}
.m2g-pub-legal-intro p { margin: 0; font-size: 0.92rem; line-height: 1.85; color: var(--text); font-weight: 600; }

.m2g-pub-legal-grid { display: grid; gap: 16px; max-width: 960px; margin-inline: auto; }
@media (min-width: 768px) { .m2g-pub-legal-grid { grid-template-columns: repeat(2, 1fr); gap: 18px; } }
.m2g-pub-legal-card {
    padding: 24px 22px; border-radius: 22px;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 8px 28px -12px rgba(0,143,127,0.1);
    transition: transform 0.25s, box-shadow 0.25s;
}
.m2g-pub-legal-card:hover { transform: translateY(-3px); box-shadow: 0 16px 40px -14px rgba(0,143,127,0.16); }
.m2g-pub-legal-card.is-wide { grid-column: 1 / -1; }
@media (min-width: 768px) { .m2g-pub-legal-card.is-wide { max-width: 100%; } }
.m2g-pub-legal-card__head {
    display: flex; align-items: flex-start; gap: 12px; margin-bottom: 12px;
}
.m2g-pub-legal-card__icon {
    width: 42px; height: 42px; border-radius: 12px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.95rem; color: #fff;
    background: linear-gradient(135deg, var(--p-dark), var(--p));
}
.m2g-pub-legal-card__icon--gold {
    background: linear-gradient(135deg, var(--gold-dark), var(--gold)); color: var(--p-dark);
}
.m2g-pub-legal-card h2 {
    font-size: 0.98rem; font-weight: 900; color: var(--text);
    line-height: 1.45; margin: 0; flex: 1; padding-top: 4px;
}
.m2g-pub-legal-card p {
    margin: 0; font-size: 0.84rem; line-height: 1.8; color: var(--muted); font-weight: 600;
}

.m2g-pub-legal-links {
    display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;
    margin-top: 28px;
}
.m2g-pub-legal-links a {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 10px 18px; border-radius: 999px;
    background: #EEF3F6; color: var(--p-dark);
    font-size: 0.8rem; font-weight: 800; text-decoration: none !important;
    border: 1px solid #B2EBE3; transition: background 0.2s, transform 0.2s;
}
.m2g-pub-legal-links a:hover { background: #E6F8F5; transform: translateY(-2px); }
.m2g-pub-legal-links a i { color: var(--p); }

.m2g-pub-legal-related { max-width: 960px; margin-inline: auto; }
.m2g-pub-legal-related__grid { display: grid; gap: 14px; grid-template-columns: repeat(2, 1fr); }
@media (min-width: 768px) { .m2g-pub-legal-related__grid { grid-template-columns: repeat(4, 1fr); } }
.m2g-pub-legal-related-card {
    display: flex; flex-direction: column; align-items: center; text-align: center;
    padding: 22px 16px; border-radius: 20px;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 8px 24px -12px rgba(0,143,127,0.1);
    text-decoration: none !important; color: inherit;
    transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
}
.m2g-pub-legal-related-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px -14px rgba(0,143,127,0.18);
    border-color: #B2EBE3;
}
.m2g-pub-legal-related-card__icon {
    width: 44px; height: 44px; border-radius: 14px; margin-bottom: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; color: #fff;
    background: linear-gradient(135deg, var(--p-dark), var(--p-light));
}
.m2g-pub-legal-related-card strong {
    display: block; font-size: 0.82rem; font-weight: 900; color: var(--text);
    line-height: 1.45; margin-bottom: 8px;
}
.m2g-pub-legal-related-card span {
    font-size: 0.72rem; font-weight: 800; color: var(--p);
    display: inline-flex; align-items: center; gap: 6px;
}

/* Teacher policy page */
.m2g-pub-policy-layout {
    display: grid; gap: 28px; align-items: start;
}
@media (min-width: 1024px) {
    .m2g-pub-policy-layout { grid-template-columns: 240px 1fr; gap: 32px; }
}
.m2g-pub-policy-toc {
    position: sticky; top: 96px;
    padding: 18px; border-radius: 18px;
    background: #fff; border: 1px solid rgba(0,143,127,0.1);
    box-shadow: 0 10px 32px -18px rgba(0,143,127,0.18);
}
.m2g-pub-policy-toc strong {
    display: flex; align-items: center; gap: 8px;
    font-size: 0.88rem; font-weight: 900; color: var(--text);
    margin-bottom: 12px;
}
.m2g-pub-policy-toc nav { display: grid; gap: 6px; }
.m2g-pub-policy-toc a {
    font-size: 0.78rem; font-weight: 700; color: var(--muted);
    padding: 8px 10px; border-radius: 10px; transition: .2s;
}
.m2g-pub-policy-toc a:hover { background: #E6F8F5; color: var(--p); }

.m2g-pub-policy-list {
    margin: 14px 0 0; padding: 0; list-style: none;
    display: grid; gap: 8px;
}
.m2g-pub-policy-list li {
    position: relative; padding-right: 18px;
    font-size: 0.86rem; line-height: 1.75; color: var(--text); font-weight: 600;
}
.m2g-pub-policy-list li::before {
    content: ''; position: absolute; right: 0; top: 0.62em;
    width: 7px; height: 7px; border-radius: 50%; background: var(--p);
}
.m2g-pub-policy-footer-note {
    margin-top: 14px !important; padding-top: 12px;
    border-top: 1px dashed rgba(0,143,127,0.15);
    font-weight: 800 !important; color: var(--p) !important;
}

.m2g-pub-policy-annex { max-width: 960px; margin-inline: auto; }

.m2g-pub-policy-sign-grid {
    display: grid; gap: 20px; max-width: 960px; margin-inline: auto;
}
@media (min-width: 768px) { .m2g-pub-policy-sign-grid { grid-template-columns: 1.4fr 1fr; } }

.m2g-pub-policy-sign, .m2g-pub-policy-digital, .m2g-pub-policy-refs {
    background: #fff; border-radius: 20px;
    border: 1px solid rgba(0,143,127,0.1);
    box-shadow: 0 14px 40px -20px rgba(0,143,127,0.16);
    padding: 24px;
}
.m2g-pub-policy-sign__head { display: flex; gap: 14px; margin-bottom: 18px; }
.m2g-pub-policy-sign__head span {
    width: 48px; height: 48px; border-radius: 14px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, #E6F8F5, #B2EBE3); color: var(--p); font-size: 1.15rem;
}
.m2g-pub-policy-sign__head h2 { margin: 0 0 8px; font-size: 1.05rem; font-weight: 900; color: var(--text); }
.m2g-pub-policy-sign__head p { margin: 0; font-size: 0.86rem; line-height: 1.8; color: var(--muted); font-weight: 600; }
.m2g-pub-policy-sign__fields {
    display: grid; gap: 12px;
    grid-template-columns: repeat(2, 1fr);
}
@media (max-width: 520px) { .m2g-pub-policy-sign__fields { grid-template-columns: 1fr; } }
.m2g-pub-policy-sign__field label {
    display: block; font-size: 0.72rem; font-weight: 800; color: var(--muted); margin-bottom: 6px;
}
.m2g-pub-policy-sign__field span {
    display: block; height: 38px; border-radius: 10px;
    border: 1.5px dashed rgba(0,143,127,0.25); background: #FAFAFA;
}
.m2g-pub-policy-sign__hint {
    margin: 16px 0 0; font-size: 0.75rem; font-weight: 700; color: var(--muted);
    display: flex; align-items: center; gap: 8px;
}

.m2g-pub-policy-digital h2 {
    margin: 0 0 10px; font-size: 1rem; font-weight: 900; color: var(--text);
    display: flex; align-items: center; gap: 10px;
}
.m2g-pub-policy-digital h2 i { color: var(--p); }
.m2g-pub-policy-digital p { margin: 0 0 14px; font-size: 0.84rem; line-height: 1.75; color: var(--muted); font-weight: 600; }
.m2g-pub-policy-checklist { margin: 0; padding: 0; list-style: none; display: grid; gap: 10px; }
.m2g-pub-policy-checklist li {
    display: flex; align-items: flex-start; gap: 10px;
    font-size: 0.82rem; font-weight: 700; color: var(--text); line-height: 1.6;
}
.m2g-pub-policy-checklist li i { color: #059669; margin-top: 3px; flex-shrink: 0; }

.m2g-pub-policy-refs h2 {
    margin: 0 0 14px; font-size: 1rem; font-weight: 900; color: var(--text);
    display: flex; align-items: center; gap: 10px;
}
.m2g-pub-policy-refs h2 i { color: var(--p); }
.m2g-pub-policy-refs ol {
    margin: 0; padding-right: 20px; display: grid; gap: 10px;
}
.m2g-pub-policy-refs li {
    font-size: 0.84rem; line-height: 1.8; color: var(--muted); font-weight: 600;
}

/* Audience paths */
.m2g-pub-audience__grid {
    display: grid; gap: 18px;
}
@media (min-width: 768px) { .m2g-pub-audience__grid { grid-template-columns: 1fr 1fr; gap: 22px; } }
.m2g-pub-audience__card {
    background: #fff; border-radius: 22px; padding: 24px 22px;
    border: 1px solid rgba(0,143,127,0.12);
    box-shadow: 0 14px 40px -18px rgba(0,143,127,0.14);
    display: flex; flex-direction: column; height: 100%;
}
.m2g-pub-audience__card--student { border-top: 4px solid var(--gold); }
.m2g-pub-audience__card--teacher { border-top: 4px solid var(--p); }
.m2g-pub-audience__badge {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 0.72rem; font-weight: 900; color: var(--p);
    margin-bottom: 10px;
}
.m2g-pub-audience__card h3 {
    margin: 0 0 8px; font-size: 1.15rem; font-weight: 900; color: var(--text);
}
.m2g-pub-audience__card p {
    margin: 0 0 14px; font-size: 0.86rem; line-height: 1.75;
    color: var(--muted); font-weight: 600; flex: 1;
}
.m2g-pub-audience__links {
    margin: 0 0 16px; padding: 0; list-style: none; display: grid; gap: 8px;
}
.m2g-pub-audience__links a {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 0.8rem; font-weight: 800; color: var(--p);
}
.m2g-pub-audience__links a:hover { text-decoration: underline; }
.m2g-pub-audience__cta { width: 100%; justify-content: center; margin-top: auto; }
.m2g-pub-audience--compact .m2g-pub-audience__card { padding: 20px 18px; }
.m2g-pub-audience--compact .m2g-pub-audience__card h3 { font-size: 1.02rem; }

/* Help center tabs */
.m2g-pub-help-audience__toggle {
    display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px;
    justify-content: center;
}
.m2g-pub-help-audience__toggle button {
    border: 1.5px solid #E6F8F5; background: #fff; color: var(--muted);
    padding: 12px 20px; border-radius: 999px; font-weight: 800; font-size: 0.88rem;
    cursor: pointer; transition: .2s; display: inline-flex; align-items: center; gap: 8px;
}
.m2g-pub-help-audience__toggle button.is-active {
    background: var(--p); border-color: var(--p); color: #fff;
    box-shadow: 0 8px 24px -8px rgba(0,143,127,0.45);
}
.m2g-pub-help-audience__intro {
    text-align: center; max-width: 640px; margin: 0 auto 22px;
    font-size: 0.92rem; line-height: 1.75; color: var(--muted); font-weight: 700;
}
.m2g-pub-help-section-title--first { margin-top: 4px; }
.m2g-pub-help-cards {
    display: grid; gap: 14px; margin-bottom: 28px;
}
@media (min-width: 768px) { .m2g-pub-help-cards { grid-template-columns: repeat(3, 1fr); } }
.m2g-pub-help-card {
    display: block; padding: 18px; border-radius: 18px; background: #fff;
    border: 1px solid #E6F8F5; text-decoration: none !important; color: inherit;
    transition: transform .2s, box-shadow .2s;
}
.m2g-pub-help-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
.m2g-pub-help-card__icon {
    width: 44px; height: 44px; border-radius: 14px; display: flex;
    align-items: center; justify-content: center; margin-bottom: 12px;
    background: linear-gradient(135deg, #E6F8F5, #B2EBE3); color: var(--p);
}
.m2g-pub-help-card strong { display: block; font-size: 0.95rem; margin-bottom: 6px; color: var(--text); }
.m2g-pub-help-card p { margin: 0; font-size: 0.8rem; line-height: 1.65; color: var(--muted); font-weight: 600; }
.m2g-pub-help-section-title {
    font-size: 1.05rem; font-weight: 900; color: var(--text);
    margin: 0 0 14px;
}
.m2g-pub-help-topics { display: grid; gap: 12px; margin-bottom: 28px; }
.m2g-pub-help-topic {
    display: flex; gap: 14px; padding: 16px 18px; border-radius: 16px;
    background: #fff; border: 1px solid #E6F8F5;
}
.m2g-pub-help-topic__icon {
    width: 42px; height: 42px; border-radius: 12px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    background: rgba(251,191,36,0.2); color: #B45309;
}
.m2g-pub-help-topic__icon--teacher { background: rgba(0,179,159,0.12); color: var(--p); }
.m2g-pub-help-topic h3 { margin: 0 0 6px; font-size: 0.92rem; font-weight: 900; color: var(--text); }
.m2g-pub-help-topic p { margin: 0; font-size: 0.82rem; line-height: 1.7; color: var(--muted); font-weight: 600; }
.m2g-pub-help-steps {
    margin: 0; padding: 0; list-style: none; display: grid; gap: 12px;
    counter-reset: helpstep;
}
.m2g-pub-help-steps li {
    counter-increment: helpstep; position: relative; padding: 14px 16px 14px 52px;
    border-radius: 14px; background: #fff; border: 1px solid #E6F8F5;
}
.m2g-pub-help-steps li::before {
    content: counter(helpstep); position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
    width: 28px; height: 28px; border-radius: 50%; background: var(--p); color: #fff;
    font-size: 0.78rem; font-weight: 900; display: flex; align-items: center; justify-content: center;
}
.m2g-pub-help-steps strong { display: block; font-size: 0.88rem; margin-bottom: 4px; color: var(--text); }
.m2g-pub-help-steps span { font-size: 0.78rem; color: var(--muted); font-weight: 600; }

/* Journey strip on white pages */
body.m2g-sub .m2g-pub-journey-m__line {
  border-top-color: rgba(42,16,80,.14) !important;
}
body.m2g-sub .m2g-pub-journey-m__icon {
  background: var(--ink, #2A1050) !important;
  box-shadow: none !important;
}
body.m2g-sub .m2g-pub-journey-m__step span,
body.m2g-sub .m2g-pub-journey-m__step strong {
  color: var(--ink, #2A1050) !important;
}
body.m2g-sub .m2g-pub-journey-m__step p {
  color: var(--muted, #6B5B80) !important;
}
body.m2g-sub .m2g-pub-help-topic,
body.m2g-sub .m2g-pub-help-steps li,
body.m2g-sub .m2g-pub-cert-card,
body.m2g-sub .m2g-pub-cert-step,
body.m2g-sub .m2g-pub-sub-empty,
body.m2g-sub .m2g-pub-faq-item {
  border-color: var(--line, #E8E8EE) !important;
}
body.m2g-sub .m2g-pub-help-steps li::before,
body.m2g-sub .m2g-pub-cert-step__num,
body.m2g-sub .m2g-pub-cert-card__icon {
  background: var(--ink, #2A1050) !important;
  color: #fff !important;
}
</style>
