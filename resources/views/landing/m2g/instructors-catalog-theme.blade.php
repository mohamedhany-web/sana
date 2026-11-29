<style>
/* ═══ INSTRUCTORS PAGE — aligned with courses catalog + homepage teachers ═══ */
.m2g-pub-instructors-page .m2g-pub-nav {
    background: rgba(255,255,255,0.97);
    backdrop-filter: blur(16px);
    box-shadow: 0 4px 24px rgba(0,143,127,0.08);
}
.m2g-pub-instructors-page .m2g-pub-nav .m2g-pub-nav__logo-text { color: var(--p-dark) !important; }
.m2g-pub-instructors-page .m2g-pub-nav .m2g-pub-nav__links a { color: var(--muted) !important; }
.m2g-pub-instructors-page .m2g-pub-nav .m2g-pub-nav__links a.is-active,
.m2g-pub-instructors-page .m2g-pub-nav .m2g-pub-nav__links a:hover { color: var(--p) !important; }
.m2g-pub-instructors-page .m2g-pub-nav .m2g-pub-nav__login { color: var(--p) !important; border-color: rgba(0,179,159,0.25) !important; background: #fff !important; }
.m2g-pub-instructors-page .m2g-pub-nav .m2g-pub-nav__burger { color: var(--p-dark) !important; border-color: #E6F8F5 !important; background: #fff !important; }

.m2g-pub-inst-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 12px;
    padding: 7px 14px;
    border-radius: 999px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.18);
    font-size: 0.76rem;
    font-weight: 800;
    color: #FDE68A;
}
.m2g-pub-inst-hero__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 18px;
}
.m2g-pub-btn--sm { padding: 11px 18px; font-size: 0.84rem; }

.m2g-pub-inst-hero-search {
    position: relative;
    max-width: 480px;
    margin-bottom: 8px;
}
.m2g-pub-inst-hero-search i {
    position: absolute;
    inset-inline-start: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 0.9rem;
    pointer-events: none;
}
.m2g-pub-inst-hero-search input {
    width: 100%;
    padding: 14px 18px 14px 44px;
    border-radius: 14px;
    border: 1px solid var(--line, #E8E8EE);
    background: #fff;
    font-family: inherit;
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--text);
    outline: none;
    box-shadow: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.m2g-pub-inst-hero-search input:focus {
    border-color: var(--p);
    box-shadow: 0 0 0 3px rgba(107, 45, 155, 0.12);
}
.m2g-pub-inst-hero-search input::placeholder { color: #9CA3AF; }

.m2g-pub-inst-toolbar-note {
    margin: 0;
    font-size: 0.82rem;
    font-weight: 800;
    color: var(--muted);
    align-self: center;
}

.m2g-pub-inst-grid-v2 {
    display: grid;
    gap: 20px;
    grid-template-columns: repeat(2, minmax(0, 1fr));
}
@media (min-width: 640px) {
    .m2g-pub-inst-grid-v2 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (min-width: 992px) {
    .m2g-pub-inst-grid-v2 { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 22px; }
}

.m2g-pub-inst-card-v2 {
    background: #fff;
    border-radius: 22px;
    border: 1px solid #E6F8F5;
    box-shadow: 0 10px 32px -14px rgba(0,143,127,0.12);
    padding: 22px 16px 16px;
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: transform 0.25s, box-shadow 0.25s;
}
.m2g-pub-inst-card-v2:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 48px -16px rgba(0,143,127,0.2);
}
.m2g-pub-inst-card-v2__main {
    text-decoration: none !important;
    color: inherit;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    flex: 1;
}
.m2g-pub-inst-card-v2__ring {
    width: 92px;
    height: 92px;
    margin: 0 auto 14px;
    border-radius: 50%;
    padding: 4px;
    background: linear-gradient(135deg, var(--p-light), var(--gold));
}
.m2g-pub-inst-card-v2__ring img,
.m2g-pub-inst-card-v2__ring .av {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    font-weight: 900;
    color: #fff;
    background: linear-gradient(135deg, var(--p-dark), var(--p-light));
}
.m2g-pub-inst-card-v2 h3 {
    font-size: 0.95rem;
    font-weight: 900;
    margin: 0 0 6px;
    color: var(--text);
    line-height: 1.35;
}
.m2g-pub-inst-card-v2__role {
    font-size: 0.76rem;
    font-weight: 700;
    color: var(--p);
    margin: 0 0 10px;
    line-height: 1.55;
    min-height: 2.4em;
}
.m2g-pub-inst-card-v2__tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: center;
    margin-bottom: 10px;
}
.m2g-pub-inst-card-v2__tags span {
    font-size: 0.65rem;
    font-weight: 800;
    padding: 4px 9px;
    border-radius: 999px;
    background: #EEF3F6;
    color: var(--p-dark);
}
.m2g-pub-inst-card-v2__badges {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: center;
    margin-bottom: 12px;
}
.m2g-pub-inst-card-v2__badges span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.68rem;
    font-weight: 800;
    padding: 4px 10px;
    border-radius: 999px;
    background: #EEF3F6;
    color: var(--muted);
    border: 1px solid #E6F8F5;
}
.m2g-pub-inst-card-v2__badges span.is-book {
    color: #047857;
    background: #ECFDF5;
    border-color: #A7F3D0;
}
.m2g-pub-inst-card-v2__badges span i { font-size: 0.65rem; }
.m2g-pub-inst-card-v2__link {
    margin-top: auto;
    font-size: 0.76rem;
    font-weight: 800;
    color: var(--p);
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.m2g-pub-inst-card-v2__book {
    width: 100%;
    justify-content: center;
    margin-top: 12px;
}

.m2g-pub-inst-empty-panel {
    max-width: 560px;
    margin-inline: auto;
    text-align: center;
    padding: 40px 28px;
    border-radius: 28px;
    background: #fff;
    border: 1px dashed #B2EBE3;
    box-shadow: 0 12px 40px -18px rgba(0,143,127,0.12);
}
.m2g-pub-inst-empty-panel__icon {
    width: 72px;
    height: 72px;
    margin: 0 auto 18px;
    border-radius: 20px;
    background: linear-gradient(135deg, #E6F8F5, #B2EBE3);
    color: var(--p);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
}
.m2g-pub-inst-empty-panel h2 {
    font-size: 1.25rem;
    font-weight: 900;
    margin: 0 0 10px;
    color: var(--text);
}
.m2g-pub-inst-empty-panel p {
    margin: 0 0 22px;
    font-size: 0.9rem;
    line-height: 1.75;
    color: var(--muted);
    font-weight: 600;
}
.m2g-pub-inst-empty-panel__actions {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

.m2g-pub-inst-cta.m2g-pub-cat-cta__inner {
    align-items: center;
    text-align: center;
}
@media (min-width: 768px) {
    .m2g-pub-inst-cta.m2g-pub-cat-cta__inner {
        flex-direction: row;
        text-align: start;
        justify-content: space-between;
    }
    .m2g-pub-inst-cta .m2g-pub-cat-cta__actions {
        flex-shrink: 0;
        flex-direction: column;
        align-items: stretch;
        min-width: 260px;
    }
}
.m2g-pub-inst-cta h2 {
    font-size: clamp(1.2rem, 3vw, 1.55rem);
    font-weight: 900;
    margin: 0 0 8px;
    color: var(--text);
}
.m2g-pub-inst-cta p {
    margin: 0;
    font-size: 0.88rem;
    line-height: 1.75;
    color: var(--muted);
    font-weight: 600;
    max-width: 42ch;
}

/* Reuse subpages empty + btn helpers */
.m2g-pub-sub-empty {
    text-align: center;
    padding: 48px 24px;
    border-radius: 24px;
    background: #fff;
    border: 1px dashed #B2EBE3;
}
.m2g-pub-sub-empty__icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 16px;
    border-radius: 18px;
    background: #EEF3F6;
    color: var(--p);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}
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
    padding: 12px 20px;
    text-decoration: none !important;
    transition: background 0.2s, border-color 0.2s;
}
.m2g-pub-btn--purple-outline:hover { background: #EEF3F6; border-color: var(--p-light); }

/* Public instructors filters */
.m2g-pub-inst-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
}
.m2g-pub-inst-filter-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    margin-inline-start: 4px;
    border-radius: 999px;
    background: var(--p);
    color: #fff;
    font-size: 0.68rem;
    font-weight: 800;
}
.m2g-pub-inst-filter-select {
    width: 100%;
    border: 1px solid #E6F8F5;
    background: #fff;
    border-radius: 12px;
    padding: 10px 12px;
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--text);
}
.m2g-pub-inst-filters-actions {
    display: grid;
    gap: 10px;
    margin-top: 8px;
}
.m2g-pub-inst-sidebar--mobile {
    display: block;
    position: static;
    background: transparent;
    border: 0;
    padding: 0;
    border-radius: 0;
}
.m2g-pub-inst-filters-drawer {
    position: fixed;
    inset: 0;
    z-index: 80;
}
.m2g-pub-inst-filters-drawer__backdrop {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
}
.m2g-pub-inst-filters-drawer__panel {
    position: absolute;
    inset-inline-start: 0;
    top: 0;
    bottom: 0;
    width: min(92vw, 360px);
    background: #fff;
    padding: 18px 16px 28px;
    overflow-y: auto;
    box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
}
.m2g-pub-inst-filters-drawer__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}
.m2g-pub-inst-filters-drawer__close {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    border: 1px solid #E6F8F5;
    background: #EEF3F6;
    color: var(--text);
    cursor: pointer;
}
@media (min-width: 992px) {
    .m2g-pub-inst-filters-drawer { display: none !important; }
}
</style>
