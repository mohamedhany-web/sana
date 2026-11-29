<style>
:root {
    --ink: #2A1050;
    --ink-soft: #4A2A72;
    --paper: #FFFFFF;
    --go: #3EC4FF;
    --go-ink: #2A1050;
    --live: #EF5DA8;
    --live-soft: #FDE8F3;
    --mist: #FFFFFF;
    --surface: #FFFFFF;
    --line: #E8E8EE;
    --muted: #6B5B80;
    --p: #6B2D9B;
    --p-dark: #2A1050;
    --p-deep: #1A0B2E;
    --p-light: #3EC4FF;
    --p-glow: #FFD233;
    --gold: #FFD233;
    --gold-dark: #E0B400;
    --bg: #FFFFFF;
    --text: #2A1050;
    --radius: 28px;
    --font: var(--font-thmanyah-sans);
    --font-display: var(--font-thmanyah-display);
    --font-brand: var(--font-thmanyah-sans);
    --shadow: 0 20px 50px -28px rgba(42, 16, 80, 0.28);
}
    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    html[dir="rtl"] body.m2g-pub-home {
        direction: rtl;
        text-align: right;
        font-family: var(--font) !important;
    }
    html[dir="ltr"] body.m2g-pub-home {
        direction: ltr;
        text-align: left;
        font-family: var(--font) !important;
    }
    html[dir="ltr"] body.m2g-pub-home .m2g-pub-head:not(.m2g-pub-head--center),
    html[dir="ltr"] body.m2g-pub-home .m2g-pub-head-row .m2g-pub-head {
        text-align: left;
    }
    html[dir="rtl"] body.m2g-pub-home .m2g-pub-head:not(.m2g-pub-head--center),
    html[dir="rtl"] body.m2g-pub-home .m2g-pub-head-row .m2g-pub-head {
        text-align: right;
    }
    body.m2g-pub-home {
        background: var(--bg);
        color: var(--text);
        overflow-x: hidden;
        direction: inherit;
        margin: 0;
        font-family: var(--font);
        font-weight: 500;
        font-synthesis: none;
        -webkit-font-smoothing: auto;
        -moz-osx-font-smoothing: auto;
        text-rendering: optimizeLegibility;
        letter-spacing: 0;
    }
    main { display: block; margin: 0; padding: 0; }
.m2g-pub-container { max-width: 1200px; margin-inline: auto; padding-inline: clamp(16px, 4vw, 32px); }
.m2g-pub-section { padding: clamp(48px, 7vw, 80px) 0; }
.m2g-pub-section--white { background: #fff; }
.m2g-pub-section--soft { background: var(--bg); }

/* Audience paths (homepage + shared) */
.m2g-pub-audience__grid {
    display: grid;
    gap: 18px;
}
@media (min-width: 768px) {
    .m2g-pub-audience__grid { grid-template-columns: 1fr 1fr; gap: 22px; }
}
.m2g-pub-audience__grid--single {
    max-width: 520px;
    margin-inline: auto;
}
@media (min-width: 768px) {
    .m2g-pub-audience__grid--single { grid-template-columns: 1fr; }
}

/* Paths band — wide horizontal homepage CTA */
.m2g-pub-section--paths {
    padding-top: clamp(36px, 5vw, 56px);
    padding-bottom: clamp(36px, 5vw, 56px);
    background: var(--bg);
}
.m2g-pub-container--wide { max-width: 1200px; }

.m2g-pub-paths-band {
    position: relative;
    overflow: hidden;
    border-radius: clamp(18px, 2.5vw, 26px);
    padding: clamp(28px, 4vw, 40px) clamp(24px, 4vw, 44px);
    background: linear-gradient(145deg, #0B1F33 0%, #00B39F 48%, #2DD4BF 100%);
    box-shadow:
        0 28px 64px -20px rgba(0,143,127,0.45),
        0 0 0 1px rgba(255,255,255,0.08) inset;
}
.m2g-pub-paths-band__dots {
    position: absolute;
    inset: 0;
    opacity: 0.28;
    background-image: radial-gradient(rgba(255,255,255,0.35) 1px, transparent 1px);
    background-size: 22px 22px;
    pointer-events: none;
}
.m2g-pub-paths-band__glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    pointer-events: none;
}
.m2g-pub-paths-band__glow--1 {
    width: 320px;
    height: 320px;
    top: -80px;
    inset-inline-start: -60px;
    background: rgba(251,191,36,0.22);
}
.m2g-pub-paths-band__glow--2 {
    width: 280px;
    height: 280px;
    bottom: -60px;
    inset-inline-end: -40px;
    background: rgba(94,234,212,0.35);
}
.m2g-pub-paths-band__shell {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: clamp(28px, 4vw, 36px);
}
.m2g-pub-paths-band__row-top {
    display: grid;
    gap: clamp(24px, 4vw, 32px);
    align-items: start;
}
@media (min-width: 992px) {
    .m2g-pub-paths-band__row-top {
        grid-template-columns: minmax(0, 1fr) minmax(240px, 280px);
        gap: 40px 48px;
        align-items: center;
    }
}
.m2g-pub-paths-band__main {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 0;
}
.m2g-pub-paths-band__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 999px;
    margin-bottom: 14px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.18);
    font-size: 0.72rem;
    font-weight: 800;
    color: #FFD0C4;
}
.m2g-pub-paths-band__title {
    margin: 0 0 10px;
    font-size: clamp(1.35rem, 2.8vw, 1.85rem);
    font-weight: 900;
    color: #fff;
    line-height: 1.25;
    letter-spacing: -0.02em;
}
.m2g-pub-paths-band__sub {
    margin: 0 0 16px;
    font-size: clamp(0.82rem, 1.6vw, 0.92rem);
    line-height: 1.75;
    color: rgba(255,255,255,0.8);
    font-weight: 600;
}
.m2g-pub-paths-band__meta {
    margin-top: 4px;
    padding-top: 16px;
    border-top: 1px solid rgba(255,255,255,0.12);
}
.m2g-pub-paths-band__meta h3 {
    margin: 0 0 8px;
    font-size: clamp(0.95rem, 1.8vw, 1.05rem);
    font-weight: 900;
    color: #fff;
}
.m2g-pub-paths-band__meta p {
    margin: 0;
    font-size: 0.82rem;
    line-height: 1.75;
    color: rgba(255,255,255,0.72);
    font-weight: 600;
}

.m2g-pub-paths-band__steps {
    display: grid;
    gap: 12px;
    margin: 0;
    padding-top: clamp(16px, 2.5vw, 22px);
    border-top: 1px solid rgba(255,255,255,0.14);
}
@media (min-width: 640px) {
    .m2g-pub-paths-band__steps {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }
}
.m2g-pub-paths-band__step {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 10px;
    padding: 16px 14px;
    border-radius: 16px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.16);
    backdrop-filter: blur(8px);
    min-height: 0;
    transition: background 0.2s, transform 0.2s;
}
.m2g-pub-paths-band__step:hover {
    background: rgba(255,255,255,0.14);
    transform: translateY(-2px);
}
.m2g-pub-paths-band__step-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.62rem;
    font-weight: 900;
    letter-spacing: 0.02em;
    color: #FFD0C4;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.14);
    line-height: 1.2;
}
.m2g-pub-paths-band__step-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    margin: 0;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--gold), #E85A3B);
    color: var(--p-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    box-shadow: 0 6px 16px rgba(251,191,36,0.28);
}
.m2g-pub-paths-band__step-text {
    margin: 0;
    font-size: clamp(0.76rem, 1.4vw, 0.84rem);
    font-weight: 800;
    color: #fff;
    line-height: 1.55;
    max-width: 18ch;
}

.m2g-pub-paths-band__actions {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 14px;
    width: 100%;
}
@media (min-width: 992px) {
    .m2g-pub-paths-band__actions {
        padding-inline-start: 24px;
        border-inline-start: 1px solid rgba(255,255,255,0.14);
    }
}
.m2g-pub-paths-band__cta.m2g-pub-site-cta {
    flex-direction: column;
    width: 100%;
    gap: 12px !important;
}
.m2g-pub-paths-band__cta.m2g-pub-site-cta .m2g-pub-btn {
    width: 100%;
    justify-content: center;
    padding: 14px 20px;
    font-size: 0.86rem;
    white-space: nowrap;
}
@media (min-width: 1100px) {
    .m2g-pub-paths-band__cta.m2g-pub-site-cta {
        flex-direction: column;
    }
    .m2g-pub-paths-band__cta.m2g-pub-site-cta .m2g-pub-btn {
        width: 100%;
        flex: none;
    }
}
.m2g-pub-paths-band__link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 0.8rem;
    margin-top: 4px;
    font-weight: 800;
    color: #FFD0C4 !important;
    text-decoration: none !important;
    transition: opacity 0.2s;
}
@media (min-width: 992px) {
    .m2g-pub-paths-band__link { justify-content: flex-start; }
}
.m2g-pub-paths-band__link:hover { opacity: 0.88; text-decoration: underline !important; }

.m2g-pub-audience__card {
    background: #fff;
    border-radius: 22px;
    padding: 24px 22px;
    border: 1px solid rgba(0,143,127,0.12);
    box-shadow: 0 14px 40px -18px rgba(0,143,127,0.14);
    display: flex;
    flex-direction: column;
    height: 100%;
    min-height: 0;
}
.m2g-pub-audience__card--student { border-top: 4px solid var(--gold); }
.m2g-pub-audience__card--teacher { border-top: 4px solid var(--p); }
.m2g-pub-audience__card-head {
    margin-bottom: 4px;
}
.m2g-pub-audience__badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.72rem;
    font-weight: 900;
    color: var(--p);
    margin-bottom: 10px;
}
.m2g-pub-audience__card h3 {
    margin: 0 0 8px;
    font-size: 1.15rem;
    font-weight: 900;
    color: var(--text);
}
.m2g-pub-audience__card p {
    margin: 0;
    font-size: 0.86rem;
    line-height: 1.75;
    color: var(--muted);
    font-weight: 600;
}
.m2g-pub-audience__card-foot {
    margin-top: auto;
    padding-top: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    width: 100%;
}
.m2g-pub-audience__foot-link {
    margin: 0;
    text-align: center;
    font-size: 0.84rem;
    font-weight: 700;
    line-height: 1.4;
}
.m2g-pub-audience__foot-link a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    color: var(--p);
    text-decoration: none !important;
    transition: color 0.2s;
}
.m2g-pub-audience__foot-link a:hover { color: var(--p-dark); text-decoration: underline !important; }
.m2g-pub-audience__cta { width: 100%; justify-content: center; margin-top: 0; }
.m2g-pub-audience--compact .m2g-pub-audience__card { padding: 20px 18px; }
.m2g-pub-audience--compact .m2g-pub-audience__card h3 { font-size: 1.02rem; }
.m2g-pub-head--center { text-align: center; }
.m2g-pub-head--center .m2g-pub-head__line { margin-inline: auto; }
.m2g-pub-head__sub {
    margin: 12px auto 0;
    max-width: 52ch;
    font-size: 0.92rem;
    line-height: 1.75;
    color: var(--muted);
    font-weight: 600;
}

/* NAV */
.m2g-pub-nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    transition: background 0.3s, box-shadow 0.3s;
}
.m2g-pub-nav .m2g-pub-container { position: relative; }
.m2g-pub-nav--hero { background: transparent; border: none; }
.m2g-pub-nav--hero .m2g-pub-nav__logo-text,
.m2g-pub-nav--hero .m2g-pub-nav__links a,
.m2g-pub-nav--hero .m2g-pub-nav__login { color: #fff; }
.m2g-pub-nav--hero .m2g-pub-nav__login { border-color: rgba(255,255,255,0.45); background: transparent; }
.m2g-pub-nav--hero .m2g-pub-nav__burger { color: #fff; border-color: rgba(255,255,255,0.3); background: rgba(255,255,255,0.1); }
.m2g-pub-nav.is-solid { background: rgba(255,255,255,0.97); backdrop-filter: blur(16px); box-shadow: 0 4px 24px rgba(0,143,127,0.1); }
.m2g-pub-nav.is-solid .m2g-pub-nav__logo-text { color: var(--p-dark); }
.m2g-pub-nav.is-solid .m2g-pub-nav__links a { color: var(--muted); }
.m2g-pub-nav.is-solid .m2g-pub-nav__links a:hover { color: var(--p); }
.m2g-pub-nav.is-solid .m2g-pub-nav__login { color: var(--p); border-color: rgba(0,179,159,0.25); background: #fff; }
.m2g-pub-nav.is-solid .m2g-pub-nav__burger { color: var(--p-dark); border-color: #E6F8F5; background: #fff; }
.m2g-pub-nav.is-menu-open {
    background: rgba(255,255,255,0.98);
    backdrop-filter: blur(16px);
    box-shadow: 0 4px 24px rgba(0,143,127,0.12);
}
.m2g-pub-nav.is-menu-open .m2g-pub-nav__logo-text { color: var(--p-dark) !important; }
.m2g-pub-nav.is-menu-open .m2g-pub-nav__burger {
    color: var(--p-dark) !important;
    border-color: #E6F8F5 !important;
    background: #fff !important;
}
.m2g-pub-nav__inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 72px;
    position: relative;
    gap: clamp(12px, 2vw, 24px);
}
.m2g-pub-nav__brand {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none !important;
    flex-shrink: 0;
    z-index: 2;
}
.m2g-pub-nav__logo-picture { display: block; line-height: 0; }
.m2g-pub-nav__logo-img { width: 40px; height: 40px; border-radius: 12px; object-fit: cover; }
.m2g-pub-nav__logo-img--header {
    width: auto !important;
    height: 42px !important;
    max-width: min(180px, 42vw);
    border-radius: 0 !important;
    object-fit: contain !important;
}
.m2g-pub-nav__logo-text { font-family: var(--font-display); font-size: 1.35rem; font-weight: 900; letter-spacing: 0.06em; color: var(--p-dark); white-space: nowrap; }
.m2g-pub-nav__links {
    display: none !important;
    position: static;
    left: auto;
    transform: none;
    align-items: center;
    justify-content: center;
    flex: 1 1 auto;
    flex-wrap: nowrap;
    gap: clamp(2px, 0.55vw, 8px);
    white-space: nowrap;
    min-width: 0;
    margin-inline: clamp(8px, 1.5vw, 20px);
    z-index: 1;
}
.m2g-pub-nav__links a {
    padding: 8px 14px;
    font-family: var(--font);
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--muted);
    text-decoration: none !important;
    border-radius: 10px;
    letter-spacing: 0;
    transition: color 0.15s, background 0.15s;
    position: relative;
    flex-shrink: 0;
}
.m2g-pub-nav--hero .m2g-pub-nav__links a.is-active { color: #fff; font-weight: 800; }
.m2g-pub-nav--hero .m2g-pub-nav__links a.is-active:not(.m2g-pub-nav__path)::after {
    content: '';
    position: absolute;
    bottom: 2px;
    left: 12px;
    right: 12px;
    height: 3px;
    background: var(--gold);
    border-radius: 999px;
}
.m2g-pub-nav.is-solid .m2g-pub-nav__links a.is-active { color: var(--p-dark); }
.m2g-pub-nav.is-solid .m2g-pub-nav__links a.is-active:not(.m2g-pub-nav__path)::after {
    content: '';
    position: absolute;
    bottom: 2px;
    left: 12px;
    right: 12px;
    height: 3px;
    background: var(--gold);
    border-radius: 999px;
}
.m2g-pub-nav__links a:hover { color: var(--p); background: rgba(0,179,159,0.06); }
.m2g-pub-nav__path {
    font-weight: 800;
    font-size: 0.8rem;
    border-radius: 999px;
    padding: 7px 11px !important;
}
.m2g-pub-nav__path::after { display: none !important; }
.m2g-pub-nav__path--family.is-active,
.m2g-pub-nav__path--family:hover {
    background: rgba(251,191,36,0.18);
    color: var(--p-dark) !important;
}
.m2g-pub-nav__path--teacher.is-active,
.m2g-pub-nav__path--teacher:hover {
    background: rgba(0,179,159,0.12);
    color: var(--p) !important;
}
.m2g-pub-nav--hero .m2g-pub-nav__path--family.is-active,
.m2g-pub-nav--hero .m2g-pub-nav__path--family:hover {
    background: rgba(251,191,36,0.22);
    color: #fff !important;
}
.m2g-pub-nav--hero .m2g-pub-nav__path--teacher.is-active,
.m2g-pub-nav--hero .m2g-pub-nav__path--teacher:hover {
    background: rgba(255,255,255,0.14);
    color: #fff !important;
}
.m2g-pub-nav__actions {
    display: none !important;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    z-index: 2;
    margin-inline-start: 4px;
}
.m2g-pub-nav__mobile-tools {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
    z-index: 2;
}
.m2g-pub-lang {
    display: inline-flex;
    align-items: center;
    padding: 3px;
    border-radius: 999px;
    border: 1.5px solid rgba(0, 179, 159, 0.18);
    background: rgba(255, 255, 255, 0.92);
    gap: 2px;
    box-shadow: 0 4px 14px rgba(0, 143, 127, 0.08);
    flex-shrink: 0;
    isolation: isolate;
}
.m2g-pub-lang__opt {
    min-width: 34px;
    height: 30px;
    padding: 0 10px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.04em;
    color: var(--muted);
    text-decoration: none !important;
    transition: background 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
    line-height: 1;
}
.m2g-pub-lang__opt.is-active {
    background: var(--p);
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(0, 179, 159, 0.28);
}
.m2g-pub-lang__opt:not(.is-active):hover {
    color: var(--p-dark);
    background: rgba(0, 179, 159, 0.08);
}
.m2g-pub-lang--compact .m2g-pub-lang__opt {
    min-width: 30px;
    height: 28px;
    padding: 0 8px;
    font-size: 0.68rem;
}
.m2g-pub-nav--hero .m2g-pub-lang {
    border-color: rgba(255, 255, 255, 0.35);
    background: rgba(255, 255, 255, 0.14);
    backdrop-filter: blur(8px);
    box-shadow: none;
}
.m2g-pub-nav--hero .m2g-pub-lang__opt { color: rgba(255, 255, 255, 0.82); }
.m2g-pub-nav--hero .m2g-pub-lang__opt.is-active {
    background: #fff;
    color: var(--p-dark) !important;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.12);
}
.m2g-pub-nav--hero .m2g-pub-lang__opt:not(.is-active):hover {
    color: #fff;
    background: rgba(255, 255, 255, 0.12);
}
.m2g-pub-nav.is-solid .m2g-pub-lang,
.m2g-pub-nav.is-menu-open .m2g-pub-lang {
    border-color: rgba(0, 179, 159, 0.18);
    background: #fff;
}
.m2g-pub-nav.is-solid .m2g-pub-lang__opt,
.m2g-pub-nav.is-menu-open .m2g-pub-lang__opt { color: var(--muted); }
.m2g-pub-nav.is-solid .m2g-pub-lang__opt.is-active,
.m2g-pub-nav.is-menu-open .m2g-pub-lang__opt.is-active {
    background: var(--p);
    color: #fff !important;
}
.m2g-pub-nav__login {
    padding: 9px 16px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.82rem;
    color: var(--p);
    border: 1.5px solid rgba(0,179,159,0.25);
    text-decoration: none !important;
    background: #fff;
    white-space: nowrap;
}
.m2g-pub-nav__signup {
    padding: 9px 18px;
    border-radius: 999px;
    font-weight: 800;
    font-size: 0.82rem;
    background: var(--gold);
    color: var(--p-dark) !important;
    text-decoration: none !important;
    box-shadow: 0 6px 20px rgba(251,191,36,0.45);
    white-space: nowrap;
    display: inline-block;
}
.m2g-pub-nav__signup--block { display: block; text-align: center; margin-top: 8px; }
.m2g-pub-nav__signup--wa { background: #25D366 !important; color: #fff !important; box-shadow: 0 6px 20px rgba(37,211,102,0.35); }
.m2g-pub-nav__burger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 14px;
    border: 1px solid #E6F8F5;
    background: #fff;
    cursor: pointer;
    flex-shrink: 0;
    z-index: 2;
}
.m2g-pub-nav__mobile {
    display: none !important;
    flex-direction: column;
    gap: 4px;
    padding: 0;
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    pointer-events: none;
    background: #fff;
    border-top: 0 solid #E6F8F5;
    box-shadow: none;
    position: absolute;
    top: calc(100% - 1px);
    left: clamp(16px, 4vw, 32px);
    right: clamp(16px, 4vw, 32px);
    border-radius: 0 0 18px 18px;
    transition: max-height 0.25s ease, opacity 0.2s, padding 0.25s;
    z-index: 5;
}
.m2g-pub-nav__mobile.is-open {
    display: flex !important;
    max-height: 480px;
    opacity: 1;
    pointer-events: auto;
    padding: 12px 16px 16px;
    border-top-width: 1px;
    box-shadow: 0 12px 32px rgba(0,143,127,0.12);
}
.m2g-pub-nav__mobile a {
    padding: 12px 14px;
    font-weight: 700;
    color: var(--text);
    text-decoration: none !important;
    border-radius: 12px;
}
.m2g-pub-nav__mobile a:hover { background: #EEF3F6; }
.m2g-pub-nav__mobile a.is-active { color: var(--p); background: #EEF3F6; }
.m2g-pub-nav__backdrop {
    display: none;
    position: fixed;
    inset: 0;
    top: 0;
    background: rgba(30, 27, 75, 0.45);
    z-index: 999;
    opacity: 0;
    transition: opacity 0.25s ease;
    pointer-events: none;
}
.m2g-pub-nav__backdrop.is-visible {
    display: block;
    opacity: 1;
    pointer-events: auto;
}
body.m2g-pub-menu-open { overflow: hidden; }
@media (min-width: 992px) {
    .m2g-pub-nav__links { display: flex !important; }
    .m2g-pub-nav__actions { display: flex !important; }
    .m2g-pub-nav__mobile-tools { display: none !important; }
    .m2g-pub-nav__burger { display: none !important; }
    .m2g-pub-nav__mobile,
    .m2g-pub-nav__mobile.is-open { display: none !important; max-height: 0; opacity: 0; pointer-events: none; }
    .m2g-pub-nav__backdrop,
    .m2g-pub-nav__backdrop.is-visible { display: none !important; opacity: 0; pointer-events: none; }
}
@media (min-width: 992px) and (max-width: 1180px) {
    .m2g-pub-nav__links { gap: 0; }
    .m2g-pub-nav__links a { padding: 7px 10px; font-size: 0.88rem; }
    .m2g-pub-nav__path { font-size: 0.82rem; padding: 6px 8px !important; }
    .m2g-pub-nav__actions { gap: 8px; }
    .m2g-pub-nav__login { padding: 8px 12px; font-size: 0.88rem; }
    .m2g-pub-nav__signup { padding: 8px 14px; font-size: 0.88rem; }
    .m2g-pub-lang__opt { min-width: 30px; height: 28px; padding: 0 8px; font-size: 0.78rem; }
}

/* BUTTONS */
.m2g-pub-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 15px 28px; border-radius: 999px; font-family: var(--font); font-weight: 700; font-size: 1rem; letter-spacing: 0; text-decoration: none !important; border: none; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
.m2g-pub-btn--yellow { background: var(--gold); color: var(--p-dark); box-shadow: 0 10px 32px rgba(251,191,36,0.55); }
.m2g-pub-btn--yellow:hover { transform: translateY(-2px); background: #FFB59F; }
.m2g-pub-btn--purple { background: var(--p); color: #fff; box-shadow: 0 10px 32px rgba(0,143,127,0.35); }
.m2g-pub-btn--purple:hover { transform: translateY(-2px); background: var(--p-dark); }
.m2g-pub-btn--white-outline { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,0.5); }
.m2g-pub-btn--white-outline:hover { background: rgba(255,255,255,0.12); transform: translateY(-2px); }
.m2g-pub-btn--wa { background: #25D366; color: #fff !important; box-shadow: 0 10px 32px rgba(37,211,102,0.4); }
.m2g-pub-btn--wa:hover { transform: translateY(-2px); background: #20BD5A; }
.m2g-pub-btn--lg { padding: 16px 30px; font-size: 1rem; }
.m2g-pub-site-cta { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
.m2g-pub-site-cta--stack { flex-direction: column; width: 100%; }
.m2g-pub-site-cta--stack .m2g-pub-btn { width: 100%; }
.m2g-pub-site-cta--hero .m2g-pub-btn--wa { box-shadow: 0 10px 32px rgba(37,211,102,0.45); }
.m2g-pub-audience__steps {
    list-style: none;
    margin: 16px 0 0;
    padding: 14px 14px;
    display: grid;
    gap: 10px;
    background: #EEF3F6;
    border: 1px solid #E6F8F5;
    border-radius: 14px;
    flex: 1;
}
.m2g-pub-audience__steps li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--text);
    line-height: 1.55;
}
.m2g-pub-audience__steps li i {
    color: #059669;
    margin-top: 3px;
    flex-shrink: 0;
    font-size: 0.75rem;
}
.m2g-pub-audience__card--teacher .m2g-pub-audience__steps {
    background: #FFFFFF;
    border-color: rgba(0,143,127,0.1);
}

/* HEADINGS */
.m2g-pub-head { text-align: center; margin-bottom: 40px; }
.m2g-pub-head-row { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 36px; }
.m2g-pub-head-row .m2g-pub-head { margin-bottom: 0; text-align: start; }
.m2g-pub-head__title { font-size: clamp(1.55rem, 3.5vw, 2.25rem); font-weight: 700; margin: 0 0 10px; line-height: 1.35; letter-spacing: 0; }
.m2g-pub-head__title .hl { color: var(--p); }
.m2g-pub-head__line { display: block; width: 48px; height: 4px; background: var(--gold); border-radius: 999px; margin: 0 auto; }
.m2g-pub-head-row .m2g-pub-head__line { margin-inline: 0; }
.m2g-pub-link-more { font-weight: 800; font-size: 0.88rem; color: var(--p); text-decoration: none !important; display: inline-flex; align-items: center; gap: 6px; }

/* HERO */
.m2g-pub-hero-wrap { position: relative; margin: 0 0 40px; padding: 0; }
.m2g-pub-hero {
    position: relative;
    min-height: auto;
    padding-top: 88px;
    padding-bottom: clamp(56px, 10vw, 96px);
    background:
        radial-gradient(ellipse 70% 55% at 20% 85%, rgba(94,234,212,0.28) 0%, transparent 60%),
        radial-gradient(circle at 90% 20%, rgba(251,191,36,0.06) 0%, transparent 35%),
        linear-gradient(175deg, var(--p-deep) 0%, var(--p-dark) 42%, var(--p) 100%);
    overflow: hidden;
}
.m2g-pub-hero__bg-deco { position: absolute; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
.m2g-pub-hero__glow { position: absolute; border-radius: 50%; filter: blur(70px); pointer-events: none; }
.m2g-pub-hero__glow--1 { width: 420px; height: 420px; top: -8%; left: -6%; background: rgba(94,234,212,0.22); }
.m2g-pub-hero__glow--2 { width: 300px; height: 300px; bottom: 5%; right: -4%; background: rgba(251,191,36,0.07); }
.m2g-pub-hero__glow--3 { width: 240px; height: 240px; top: 35%; left: 38%; background: rgba(255,255,255,0.04); }
.m2g-pub-hero__glow--4 { width: 180px; height: 180px; top: 12%; right: 28%; background: rgba(139,92,246,0.15); animation: m2gIllusPulse 8s ease-in-out infinite; }

.m2g-pub-hero__dotgrid {
    position: absolute;
    inset: 0;
    opacity: 0.35;
    background-image: radial-gradient(rgba(255,255,255,0.18) 1px, transparent 1px);
    background-size: 28px 28px;
    mask-image: radial-gradient(ellipse 80% 70% at 30% 50%, #000 20%, transparent 75%);
    -webkit-mask-image: radial-gradient(ellipse 80% 70% at 30% 50%, #000 20%, transparent 75%);
}

.m2g-pub-hero__bokeh {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    backdrop-filter: blur(2px);
    animation: m2gIllusFloat 7s ease-in-out infinite;
}
.m2g-pub-hero__bokeh--1 { width: 80px; height: 80px; top: 18%; left: 8%; animation-delay: 0s; }
.m2g-pub-hero__bokeh--2 { width: 48px; height: 48px; top: 42%; left: 22%; animation-delay: 1.2s; background: rgba(251,191,36,0.06); border-color: rgba(251,191,36,0.15); }
.m2g-pub-hero__bokeh--3 { width: 64px; height: 64px; bottom: 22%; left: 12%; animation-delay: 0.6s; }
.m2g-pub-hero__bokeh--4 { width: 36px; height: 36px; top: 28%; right: 32%; animation-delay: 1.8s; }

.m2g-pub-hero__geo {
    position: absolute;
    border-radius: 16px;
    border: 1.5px solid rgba(255,255,255,0.12);
    background: rgba(255,255,255,0.04);
    animation: m2gIllusFloat 6s ease-in-out infinite;
}
.m2g-pub-hero__geo--1 { width: 44px; height: 44px; top: 24%; left: 16%; transform: rotate(18deg); animation-delay: 0.4s; }
.m2g-pub-hero__geo--2 { width: 28px; height: 28px; bottom: 30%; left: 6%; border-radius: 50%; animation-delay: 1s; }
.m2g-pub-hero__geo--3 { width: 52px; height: 52px; top: 55%; right: 18%; transform: rotate(-12deg); border-color: rgba(251,191,36,0.18); animation-delay: 1.6s; }

.m2g-pub-hero__cross {
    position: absolute;
    width: 14px; height: 14px;
    opacity: 0.4;
    animation: m2gIllusFloat 5s ease-in-out infinite;
}
.m2g-pub-hero__cross::before,
.m2g-pub-hero__cross::after {
    content: '';
    position: absolute;
    background: rgba(255,255,255,0.5);
    border-radius: 2px;
}
.m2g-pub-hero__cross::before { width: 2px; height: 14px; left: 6px; top: 0; }
.m2g-pub-hero__cross::after { width: 14px; height: 2px; left: 0; top: 6px; }
.m2g-pub-hero__cross--1 { top: 20%; left: 32%; animation-delay: 0.3s; }
.m2g-pub-hero__cross--2 { bottom: 35%; right: 22%; animation-delay: 1.1s; opacity: 0.3; }

.m2g-pub-hero__wave {
    position: absolute;
    bottom: 0; left: 0;
    width: 100%; height: 100px;
    opacity: 0.9;
}
.m2g-pub-hero__arc {
    position: absolute;
    animation: m2gSpin 30s linear infinite;
}
.m2g-pub-hero__arc--1 { width: 200px; height: 200px; top: 8%; left: 5%; opacity: 0.7; }
.m2g-pub-hero__arc--2 { width: 120px; height: 120px; bottom: 18%; right: 12%; animation-direction: reverse; animation-duration: 22s; }
.m2g-pub-hero__container { position: relative; z-index: 2; }
.m2g-pub-hero__grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: clamp(40px, 8vw, 72px);
    align-items: center;
}
html[dir="rtl"] .m2g-pub-hero__grid { direction: rtl; }
html[dir="ltr"] .m2g-pub-hero__grid { direction: ltr; }
@media (min-width: 992px) {
    .m2g-pub-hero__grid {
        grid-template-columns: 0.95fr 1.05fr;
        gap: clamp(48px, 6vw, 80px);
        min-height: 520px;
    }
}

/* ── Content (start side) ── */
.m2g-pub-hero__content {
    text-align: start;
    color: #fff;
    z-index: 3;
    max-width: 540px;
    margin-inline-start: auto;
}
html[dir="ltr"] .m2g-pub-hero__content {
    margin-inline-start: 0;
    margin-inline-end: auto;
}
.m2g-pub-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 14px;
    padding: 7px 14px 7px 12px;
    border-radius: 999px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.18);
    backdrop-filter: blur(8px);
    font-size: 0.78rem;
    font-weight: 700;
    color: rgba(255,255,255,0.92);
}
.m2g-pub-hero__eyebrow-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--gold);
    box-shadow: 0 0 10px rgba(251,191,36,0.7);
    flex-shrink: 0;
}
.m2g-pub-hero__title {
    font-family: var(--font-display);
    font-size: clamp(1.65rem, 3.6vw, 2.45rem);
    font-weight: 900;
    line-height: 1.35;
    margin: 0 0 16px;
    letter-spacing: -0.02em;
    max-width: 16em;
}
.m2g-pub-hero__title .hl {
    display: block;
    margin-top: 0.15em;
    color: var(--gold);
}
.m2g-pub-hero__desc {
    font-family: var(--font);
    font-size: clamp(0.92rem, 1.6vw, 1.05rem);
    font-weight: 500;
    line-height: 1.8;
    color: rgba(255,255,255,0.88);
    margin: 0 0 24px;
    max-width: 42ch;
}
.m2g-pub-hero__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 24px;
}
.m2g-pub-btn--lg { padding: 16px 30px; font-size: 1rem; }
.m2g-pub-hero__trust {
    list-style: none;
    margin: 0 0 20px;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}
.m2g-pub-hero__trust li {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    font-weight: 700;
    color: rgba(255,255,255,0.78);
}
.m2g-pub-hero__trust li i { color: var(--gold); font-size: 0.9rem; }
.m2g-pub-hero__badges {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.m2g-pub-hero__badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 12px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.14);
    font-size: 0.78rem;
    font-weight: 800;
    color: rgba(255,255,255,0.85);
}
.m2g-pub-hero__badge i { color: var(--gold); font-size: 0.82rem; }

/* ── Illustration — 3D character + deco ── */
.m2g-pub-hero__visual {
    display: flex;
    align-items: flex-end;
    justify-content: center;
    position: relative;
    z-index: 2;
    min-height: 360px;
    padding: 0;
    overflow: visible;
}
@media (min-width: 992px) {
    .m2g-pub-hero__visual {
        justify-content: flex-start;
        align-items: flex-end;
        min-height: 520px;
    }
}

.m2g-pub-hero-illus {
    position: relative;
    width: 100%;
    max-width: 720px;
    min-height: clamp(380px, 62vw, 580px);
    margin: 0 auto;
    display: flex;
    align-items: flex-end;
    justify-content: center;
}
@media (min-width: 992px) {
    .m2g-pub-hero-illus {
        max-width: 780px;
        min-height: 560px;
        margin-inline-end: auto;
        margin-inline-start: -6%;
    }
}

.m2g-pub-hero-illus__deco {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 1;
    overflow: visible;
}

.m2g-pub-hero-illus__glow {
    position: absolute;
    bottom: 8%;
    left: 50%;
    transform: translateX(-50%);
    width: 75%;
    height: 45%;
    background: radial-gradient(ellipse, rgba(94,234,212,0.45) 0%, rgba(0,179,159,0.12) 55%, transparent 75%);
    filter: blur(8px);
    z-index: 0;
}

.m2g-pub-hero-illus__blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(2px);
}
.m2g-pub-hero-illus__blob--1 {
    width: 160px; height: 160px;
    top: 8%; left: 10%;
    background: rgba(139,92,246,0.2);
    animation: m2gIllusPulse 7s ease-in-out infinite;
}
.m2g-pub-hero-illus__blob--2 {
    width: 100px; height: 100px;
    top: 18%; right: 6%;
    background: rgba(251,191,36,0.1);
    animation: m2gIllusPulse 6s ease-in-out infinite 1s;
}

.m2g-pub-hero-illus__ring {
    position: absolute;
    border-radius: 50%;
    border: 2px dashed rgba(255,255,255,0.14);
}
.m2g-pub-hero-illus__ring--1 {
    width: 90px; height: 90px;
    top: 12%; left: 38%;
    animation: m2gSpin 22s linear infinite;
}
.m2g-pub-hero-illus__ring--2 {
    width: 56px; height: 56px;
    bottom: 28%; right: 8%;
    border-color: rgba(251,191,36,0.22);
    animation: m2gSpin 16s linear infinite reverse;
}

.m2g-pub-hero-illus__cloud {
    position: absolute;
    border-radius: 999px;
    background: rgba(196, 181, 253, 0.22);
    box-shadow:
        -22px 0 0 -5px rgba(196, 181, 253, 0.16),
        22px 0 0 -5px rgba(196, 181, 253, 0.16),
        -44px 6px 0 -10px rgba(167, 139, 250, 0.12);
}
.m2g-pub-hero-illus__cloud--1 { width: 120px; height: 42px; bottom: 6%; left: 4%; }
.m2g-pub-hero-illus__cloud--2 { width: 90px; height: 34px; bottom: 12%; left: 22%; opacity: 0.75; }
.m2g-pub-hero-illus__cloud--3 { width: 140px; height: 48px; bottom: 4%; right: 2%; opacity: 0.85; }
.m2g-pub-hero-illus__cloud--4 { width: 70px; height: 28px; bottom: 16%; right: 18%; opacity: 0.6; }

.m2g-pub-hero-illus__spark,
.m2g-pub-hero-illus__star {
    position: absolute;
    line-height: 1;
    animation: m2gIllusFloat 5s ease-in-out infinite;
    text-shadow: 0 0 12px rgba(255,255,255,0.35);
}
.m2g-pub-hero-illus__spark { color: rgba(255,255,255,0.55); font-size: 0.9rem; }
.m2g-pub-hero-illus__spark--1 { top: 10%; left: 14%; animation-delay: 0.2s; }
.m2g-pub-hero-illus__spark--2 { top: 22%; right: 12%; animation-delay: 0.9s; font-size: 1.1rem; }
.m2g-pub-hero-illus__spark--3 { bottom: 32%; left: 8%; animation-delay: 1.4s; font-size: 0.75rem; }
.m2g-pub-hero-illus__star { font-size: 1.15rem; }
.m2g-pub-hero-illus__star--1 { top: 6%; right: 22%; animation-delay: 0.5s; opacity: 0.8; }
.m2g-pub-hero-illus__star--2 { top: 38%; left: 6%; animation-delay: 1.2s; font-size: 0.9rem; opacity: 0.65; }

.m2g-pub-hero-illus__shoot {
    position: absolute;
    width: 56px; height: 56px;
    top: 14%; left: 6%;
    opacity: 0.55;
    animation: m2gIllusFloat 6s ease-in-out infinite 0.6s;
}

.m2g-pub-hero-illus__float {
    position: absolute;
    font-size: 2rem;
    filter: drop-shadow(0 8px 16px rgba(0,0,0,0.2));
    animation: m2gIllusFloat 5.5s ease-in-out infinite;
}
.m2g-pub-hero-illus__float--bulb { top: 8%; left: 28%; font-size: 1.75rem; animation-delay: 0.3s; }
.m2g-pub-hero-illus__float--planet { top: 12%; right: 4%; font-size: 2.25rem; animation-delay: 1s; }

.m2g-pub-hero-illus__dot {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.4);
}
.m2g-pub-hero-illus__dot--1 { width: 7px; height: 7px; top: 30%; left: 48%; }
.m2g-pub-hero-illus__dot--2 { width: 5px; height: 5px; top: 52%; right: 14%; background: rgba(251,191,36,0.75); }
.m2g-pub-hero-illus__dot--3 { width: 4px; height: 4px; bottom: 38%; left: 32%; opacity: 0.6; }

.m2g-pub-hero-illus__bokeh {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.14);
    animation: m2gIllusFloat 6.5s ease-in-out infinite;
}
.m2g-pub-hero-illus__bokeh--1 { width: 56px; height: 56px; top: 18%; right: 10%; animation-delay: 0.2s; }
.m2g-pub-hero-illus__bokeh--2 { width: 32px; height: 32px; bottom: 42%; left: 18%; background: rgba(251,191,36,0.08); border-color: rgba(251,191,36,0.2); animation-delay: 0.9s; }
.m2g-pub-hero-illus__bokeh--3 { width: 44px; height: 44px; top: 48%; right: 22%; animation-delay: 1.5s; opacity: 0.75; }

.m2g-pub-hero-illus__shape {
    position: absolute;
    border: 1.5px solid rgba(255,255,255,0.15);
    background: rgba(255,255,255,0.05);
    animation: m2gIllusFloat 5.8s ease-in-out infinite;
}
.m2g-pub-hero-illus__shape--sq {
    width: 36px; height: 36px; border-radius: 10px;
    top: 28%; left: 4%; transform: rotate(22deg); animation-delay: 0.5s;
}
.m2g-pub-hero-illus__shape--ci {
    width: 24px; height: 24px; border-radius: 50%;
    bottom: 48%; right: 6%; border-color: rgba(251,191,36,0.25); animation-delay: 1.2s;
}
.m2g-pub-hero-illus__cross {
    position: absolute;
    width: 12px; height: 12px;
    top: 14%; right: 32%;
    opacity: 0.45;
    animation: m2gIllusFloat 4.5s ease-in-out infinite 0.7s;
}
.m2g-pub-hero-illus__cross::before,
.m2g-pub-hero-illus__cross::after {
    content: '';
    position: absolute;
    background: rgba(255,255,255,0.55);
    border-radius: 1px;
}
.m2g-pub-hero-illus__cross::before { width: 2px; height: 12px; left: 5px; top: 0; }
.m2g-pub-hero-illus__cross::after { width: 12px; height: 2px; left: 0; top: 5px; }

.m2g-pub-hero-illus__icon {
    position: absolute;
    width: 40px; height: 40px;
    animation: m2gIllusFloat 6s ease-in-out infinite;
    filter: drop-shadow(0 4px 12px rgba(0,0,0,0.15));
}
.m2g-pub-hero-illus__icon--book { top: 42%; left: 2%; animation-delay: 0.4s; opacity: 0.85; }
.m2g-pub-hero-illus__icon--cap { top: 5%; right: 8%; width: 44px; height: 44px; animation-delay: 1s; }
.m2g-pub-hero-illus__icon--pencil { bottom: 36%; right: 4%; width: 34px; height: 34px; animation-delay: 1.6s; opacity: 0.8; }

.m2g-pub-hero-illus__orbit {
    position: absolute;
    width: 88%; height: auto;
    top: 50%; left: 50%;
    transform: translate(-50%, -52%);
    opacity: 0.55;
    animation: m2gSpin 28s linear infinite;
}

.m2g-pub-hero-illus__char-wrap {
    position: relative;
    z-index: 2;
    width: 100%;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    line-height: 0;
}
.m2g-pub-hero-illus__char-wrap::before {
    content: '';
    position: absolute;
    bottom: 2%;
    left: 50%;
    transform: translateX(-50%);
    width: 62%;
    height: 28px;
    background: radial-gradient(ellipse, rgba(0,0,0,0.35) 0%, transparent 72%);
    filter: blur(10px);
    z-index: 0;
}

.m2g-pub-hero-illus__char {
    position: relative;
    z-index: 1;
    width: min(132%, 760px);
    max-width: none;
    height: auto;
    max-height: clamp(400px, 62vw, 620px);
    object-fit: contain;
    object-position: bottom center;
    display: block;
    filter:
        drop-shadow(0 32px 64px rgba(0, 0, 0, 0.32))
        drop-shadow(0 8px 24px rgba(0, 143, 127, 0.25));
    animation: m2gCharEnter 0.9s cubic-bezier(0.22, 1, 0.36, 1) both;
    transform-origin: bottom center;
    transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1), filter 0.5s ease;
}
.m2g-pub-hero-illus:hover .m2g-pub-hero-illus__char {
    transform: translateY(-6px) scale(1.02);
    filter:
        drop-shadow(0 40px 72px rgba(0, 0, 0, 0.36))
        drop-shadow(0 12px 32px rgba(251, 191, 36, 0.15));
}
@media (min-width: 992px) {
    .m2g-pub-hero-illus__char {
        width: 138%;
        max-height: 640px;
        margin-bottom: -20px;
        object-position: bottom left;
    }
}

@keyframes m2gCharEnter {
    from { opacity: 0; transform: translateY(24px) scale(0.96); }
    to { opacity: 1; transform: none; }
}
@keyframes m2gSpin { to { transform: rotate(360deg); } }
@keyframes m2gIllusFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-12px); }
}
@keyframes m2gIllusPulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.06); opacity: 0.85; }
}

@media (prefers-reduced-motion: reduce) {
    .m2g-pub-hero-illus__spark, .m2g-pub-hero-illus__star, .m2g-pub-hero-illus__float,
    .m2g-pub-hero-illus__shoot, .m2g-pub-hero-illus__blob, .m2g-pub-hero-illus__ring,
    .m2g-pub-hero-illus__bokeh, .m2g-pub-hero-illus__shape, .m2g-pub-hero-illus__cross,
    .m2g-pub-hero-illus__icon, .m2g-pub-hero-illus__orbit,
    .m2g-pub-hero__bokeh, .m2g-pub-hero__geo, .m2g-pub-hero__cross, .m2g-pub-hero__arc,
    .m2g-pub-hero__glow--4, .m2g-pub-hero-illus__char { animation: none; }
}

/* STATS BAR */
.m2g-pub-hero-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px 8px;
    background: #fff;
    border-radius: 22px;
    padding: 14px 12px;
    margin-top: -32px;
    position: relative;
    z-index: 10;
    box-shadow: 0 20px 56px -16px rgba(0,143,127,0.22);
    border: 1px solid rgba(237,233,254,0.9);
}
@media (min-width: 992px) {
    .m2g-pub-hero-stats {
        grid-template-columns: repeat(4, 1fr);
        padding: 28px 36px;
        margin-top: -56px;
        gap: 20px;
        border-radius: 40px;
    }
}
.m2g-pub-hero-stats__item {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    padding: 8px 4px;
}
@media (max-width: 991px) {
    .m2g-pub-hero-stats__item {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 8px;
        padding: 10px 6px;
        background: #EEF3F6;
        border-radius: 14px;
        border: 1px solid #E6F8F5;
    }
    .m2g-pub-hero-stats__icon {
        align-self: center;
    }
}
.m2g-pub-hero-stats__item > div {
    min-width: 0;
}
@media (max-width: 991px) {
    .m2g-pub-hero-stats__item > div {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
    }
}
.m2g-pub-hero-stats__icon {
    flex: 0 0 auto;
    align-self: center;
    width: 44px;
    height: 44px;
    min-width: 44px;
    max-width: 44px;
    max-height: 44px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    font-size: 1rem;
    line-height: 1;
    background: #E6F8F5 !important;
    color: var(--p) !important;
    overflow: hidden;
}
.m2g-pub-hero-stats__icon i {
    display: block;
    line-height: 1;
    font-size: 1.1rem;
    text-align: center;
}
@media (min-width: 992px) {
    .m2g-pub-hero-stats__icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        max-width: 48px;
        max-height: 48px;
        border-radius: 14px;
        font-size: 1.1rem;
    }
    .m2g-pub-hero-stats__icon i { font-size: 1.15rem; }
    .m2g-pub-hero-stats__item { gap: 14px; padding: 0; }
}
.m2g-pub-hero-stats__item strong {
    display: block;
    font-family: var(--font-display);
    font-size: clamp(1.05rem, 4.2vw, 1.35rem);
    font-weight: 900;
    color: var(--p-dark);
    line-height: 1.1;
}
@media (min-width: 992px) {
    .m2g-pub-hero-stats__item strong { font-size: 1.35rem; }
}
.m2g-pub-hero-stats__item > div > span {
    display: block;
    font-size: clamp(0.62rem, 2.8vw, 0.75rem);
    font-weight: 700;
    color: var(--muted);
    line-height: 1.35;
}
@media (min-width: 992px) {
    .m2g-pub-hero-stats__item > div > span { font-size: 0.75rem; }
}
.m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item strong {
    font-size: clamp(0.88rem, 3.5vw, 1rem);
    color: var(--text);
    letter-spacing: 0;
}
@media (min-width: 992px) {
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item strong { font-size: 1.02rem; }
}
.m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item > div > span {
    margin-top: 4px;
    line-height: 1.55;
    max-width: 24ch;
}
@media (min-width: 992px) {
    .m2g-pub-hero-stats--trust {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        padding: 24px 32px;
        gap: 16px 24px;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 10px;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item > div {
        text-align: center;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item > div > span {
        max-width: none;
        margin-top: 4px;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__icon {
        align-self: center;
        margin-top: 0;
        width: 52px;
        height: 52px;
        min-width: 52px;
        max-width: 52px;
        max-height: 52px;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__icon i {
        font-size: 1.25rem;
    }
}
@media (min-width: 576px) and (max-width: 991px) {
    .m2g-pub-hero-stats--trust {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px 8px;
        padding: 18px 14px;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item {
        flex-direction: column;
        align-items: center;
        text-align: center;
        background: transparent;
        border: none;
        padding: 6px 2px;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item > div {
        align-items: center;
        text-align: center;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item strong {
        font-size: 0.8rem;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item > div > span {
        font-size: 0.65rem;
        line-height: 1.45;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        max-width: 40px;
        max-height: 40px;
    }
}
@media (max-width: 575px) {
    .m2g-pub-hero-stats--trust {
        grid-template-columns: 1fr;
        padding: 16px 14px;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item {
        flex-direction: row;
        align-items: center;
        text-align: start;
        padding: 12px 14px;
    }
    .m2g-pub-hero-stats--trust .m2g-pub-hero-stats__item > div {
        align-items: flex-start;
        text-align: start;
    }
}

/* FEATURES 3x2 */
.m2g-pub-features-m { display: grid; gap: 20px; }
@media (min-width: 640px) { .m2g-pub-features-m { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 992px) { .m2g-pub-features-m { grid-template-columns: repeat(3, 1fr); } }
.m2g-pub-feature-m { background: #fff; border-radius: 20px; padding: 28px 22px; border: 1px solid #E6F8F5; box-shadow: 0 8px 32px -12px rgba(0,179,159,0.1); transition: transform 0.25s, box-shadow 0.25s; }
.m2g-pub-feature-m:hover { transform: translateY(-4px); box-shadow: var(--shadow); }
.m2g-pub-feature-m__icon { width: 64px; height: 64px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 16px; }
.m2g-pub-feature-m h3 { font-size: 1.05rem; font-weight: 900; margin: 0 0 8px; }
.m2g-pub-feature-m p { font-size: 0.85rem; color: var(--muted); line-height: 1.75; margin: 0; }

/* CATEGORIES ROW */
.m2g-pub-cats-row { display: flex; gap: 14px; overflow-x: auto; padding-bottom: 8px; scrollbar-width: none; }
.m2g-pub-cats-row::-webkit-scrollbar { display: none; }
.m2g-pub-cat-m { flex: 0 0 120px; min-height: 130px; border-radius: 18px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; text-decoration: none !important; color: var(--text); transition: transform 0.2s; box-shadow: 0 6px 20px -8px rgba(0,0,0,0.12); }
.m2g-pub-cat-m:hover { transform: translateY(-4px) scale(1.03); }
.m2g-pub-cat-m__emoji { font-size: 2.25rem; line-height: 1; }
.m2g-pub-cat-m__name { font-size: 0.78rem; font-weight: 800; text-align: center; line-height: 1.3; }

/* COURSES 5-col */
/* COURSES GRID on homepage — see premium course card section below */

/* PREMIUM COURSE CARD */
.m2g-pub-course-card {
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
    background: #fff;
    border-radius: 26px;
    border: 1px solid rgba(237, 233, 254, 0.95);
    box-shadow:
        0 4px 6px -2px rgba(0, 143, 127, 0.04),
        0 16px 40px -12px rgba(0, 143, 127, 0.14);
    overflow: hidden;
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.35s ease;
}
.m2g-pub-course-card:hover {
    transform: translateY(-7px);
    border-color: rgba(167, 139, 250, 0.45);
    box-shadow:
        0 8px 16px -4px rgba(0, 143, 127, 0.08),
        0 28px 56px -16px rgba(0, 143, 127, 0.26);
}
.m2g-pub-course-card--featured {
    border-color: rgba(251, 191, 36, 0.35);
    box-shadow:
        0 4px 6px -2px rgba(0, 143, 127, 0.06),
        0 20px 48px -12px rgba(0, 143, 127, 0.2);
}
.m2g-pub-course-card--featured:hover {
    border-color: rgba(251, 191, 36, 0.55);
    box-shadow:
        0 12px 24px -8px rgba(251, 191, 36, 0.15),
        0 32px 64px -16px rgba(0, 143, 127, 0.28);
}

/* Media / cover */
.m2g-pub-course-card__media {
    position: relative;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: linear-gradient(145deg, #E6F8F5, #99E0D6);
}
.m2g-pub-course-card__img-link {
    display: block;
    width: 100%;
    height: 100%;
}
.m2g-pub-course-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
}
.m2g-pub-course-card:hover .m2g-pub-course-card__media img {
    transform: scale(1.07);
}
.m2g-pub-course-card__shine {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        transparent 40%,
        rgba(30, 27, 75, 0.35) 100%
    );
    pointer-events: none;
    opacity: 0.7;
    transition: opacity 0.35s;
}
.m2g-pub-course-card:hover .m2g-pub-course-card__shine { opacity: 0.85; }

/* Glass badges */
.m2g-pub-course-card__badges {
    position: absolute;
    top: 14px;
    right: 14px;
    left: 14px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    z-index: 2;
    pointer-events: none;
}
.m2g-pub-course-card__badge {
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 0.68rem;
    font-weight: 800;
    line-height: 1.2;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}
.m2g-pub-course-card__badge--subject {
    background: rgba(255, 255, 255, 0.88);
    color: var(--p-dark);
}
.m2g-pub-course-card__badge--level {
    background: rgba(0, 179, 159, 0.75);
    color: #fff;
    margin-inline-start: auto;
}
.m2g-pub-course-card__badge--featured {
    background: rgba(251, 191, 36, 0.92);
    color: var(--p-dark);
}

.m2g-pub-course-card__fav {
    position: absolute;
    bottom: 14px;
    inset-inline-start: 14px;
    z-index: 3;
    width: 42px;
    height: 42px;
    border-radius: 14px;
    border: 1px solid rgba(255, 255, 255, 0.45);
    background: rgba(255, 255, 255, 0.82);
    backdrop-filter: blur(8px);
    color: var(--muted);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    transition: transform 0.2s, color 0.2s, background 0.2s;
}
.m2g-pub-course-card__fav:hover { transform: scale(1.08); background: #fff; }
.m2g-pub-course-card__fav.is-saved { color: #EF4444; background: #fff; }

/* Body */
.m2g-pub-course-card__body {
    padding: 20px 20px 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0;
}
.m2g-pub-course-card__title {
    font-size: 1.02rem;
    font-weight: 900;
    line-height: 1.45;
    margin: 0 0 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.m2g-pub-course-card__title a {
    color: var(--text);
    text-decoration: none !important;
    transition: color 0.2s;
}
.m2g-pub-course-card:hover .m2g-pub-course-card__title a { color: var(--p); }
.m2g-pub-course-card__desc {
    font-size: 0.82rem;
    color: var(--muted);
    line-height: 1.7;
    margin: 0 0 16px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Instructor */
.m2g-pub-course-card__instructor {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    padding: 10px 12px;
    border-radius: 16px;
    background: linear-gradient(135deg, #EEF3F6 0%, #EEF3F6 100%);
    border: 1px solid #E6F8F5;
}
.m2g-pub-course-card__avatar {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 4px 10px rgba(0, 143, 127, 0.12);
}
.m2g-pub-course-card__avatar--initial {
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--p-dark), var(--p-light));
    color: #fff;
    font-size: 0.85rem;
    font-weight: 900;
}
.m2g-pub-course-card__instructor-label {
    display: block;
    font-size: 0.65rem;
    font-weight: 700;
    color: var(--muted);
    margin-bottom: 2px;
}
.m2g-pub-course-card__instructor-name {
    display: block;
    font-size: 0.82rem;
    font-weight: 800;
    color: var(--text);
}

/* Stats row — glass strip */
.m2g-pub-course-card__stats {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: auto;
    padding: 10px 12px;
    border-radius: 14px;
    background: rgba(245, 243, 255, 0.65);
    border: 1px solid rgba(237, 233, 254, 0.9);
    backdrop-filter: blur(6px);
}
.m2g-pub-course-card__stat {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--muted);
    white-space: nowrap;
}
.m2g-pub-course-card__stat i { font-size: 0.68rem; opacity: 0.85; }
.m2g-pub-course-card__stat--rating { color: #B45309; }
.m2g-pub-course-card__stat--rating i { color: #E85A3B; }
.m2g-pub-course-card__stat strong { font-weight: 900; }

/* Footer */
.m2g-pub-course-card__footer {
    padding: 0 20px 20px;
    margin-top: auto;
}
.m2g-pub-course-card__progress {
    margin-bottom: 14px;
    padding: 12px 14px;
    border-radius: 14px;
    background: linear-gradient(135deg, #EEF3F6, #E6F8F5);
    border: 1px solid #B2EBE3;
}
.m2g-pub-course-card__progress-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.72rem;
    font-weight: 800;
    color: var(--p);
    margin-bottom: 8px;
}
.m2g-pub-course-card__progress-track {
    height: 7px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.7);
    overflow: hidden;
}
.m2g-pub-course-card__progress-track span {
    display: block;
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, var(--p-dark), var(--p-light));
    transition: width 0.6s ease;
}
.m2g-pub-course-card__actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-top: 16px;
    border-top: 1px solid #F1F5F9;
}
.m2g-pub-course-card__price {
    font-size: 1.05rem;
    font-weight: 900;
    color: var(--p-dark);
    line-height: 1.2;
}
.m2g-pub-course-card__price--free {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.88rem;
    color: #059669;
    padding: 6px 12px;
    border-radius: 999px;
    background: #D1FAE5;
}
.m2g-pub-course-card__price--contact {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.82rem;
    color: #059669;
}
.m2g-pub-course-card__cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 20px;
    border-radius: 999px;
    background: linear-gradient(135deg, var(--p-dark), var(--p));
    color: #fff !important;
    font-size: 0.82rem;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 8px 20px -6px rgba(0, 143, 127, 0.45);
    transition: transform 0.25s, box-shadow 0.25s, background 0.25s;
    white-space: nowrap;
    min-height: 44px;
}
.m2g-pub-course-card:hover .m2g-pub-course-card__cta {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px -6px rgba(0, 143, 127, 0.55);
    background: linear-gradient(135deg, var(--p-deep), var(--p-dark));
}
.m2g-pub-course-card__cta i { font-size: 0.72rem; transition: transform 0.25s; }
.m2g-pub-course-card:hover .m2g-pub-course-card__cta i { transform: translateX(-3px); }

/* Course grids */
.m2g-pub-courses-m { display: grid; gap: 22px; grid-template-columns: 1fr; }
@media (min-width: 640px) { .m2g-pub-courses-m { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 992px) { .m2g-pub-courses-m { grid-template-columns: repeat(3, 1fr); } }

@media (max-width: 480px) {
    .m2g-pub-course-card__body { padding: 16px 16px 12px; }
    .m2g-pub-course-card__footer { padding: 0 16px 16px; }
    .m2g-pub-course-card__title { font-size: 0.95rem; }
    .m2g-pub-course-card__actions { flex-wrap: wrap; }
    .m2g-pub-course-card__cta { flex: 1; justify-content: center; min-width: 120px; }
}
@media (prefers-reduced-motion: reduce) {
    .m2g-pub-course-card,
    .m2g-pub-course-card__media img,
    .m2g-pub-course-card__cta { transition: none; }
    .m2g-pub-course-card:hover { transform: none; }
    .m2g-pub-course-card:hover .m2g-pub-course-card__media img { transform: none; }
}

/* TEACHERS 5-col */
.m2g-pub-teachers-m { display: grid; gap: 18px; grid-template-columns: repeat(2, 1fr); }
@media (min-width: 768px) { .m2g-pub-teachers-m { grid-template-columns: repeat(3, 1fr); } }
@media (min-width: 1100px) { .m2g-pub-teachers-m { grid-template-columns: repeat(5, 1fr); } }
.m2g-pub-teacher-m { background: #fff; border-radius: 20px; padding: 24px 16px; text-align: center; border: 1px solid #E6F8F5; transition: transform 0.25s; }
.m2g-pub-teacher-m:hover { transform: translateY(-4px); box-shadow: var(--shadow); }
.m2g-pub-teacher-m__ring { width: 88px; height: 88px; margin: 0 auto 12px; border-radius: 50%; padding: 4px; background: linear-gradient(135deg, var(--p-light), var(--gold)); }
.m2g-pub-teacher-m__ring img, .m2g-pub-teacher-m__ring.av { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 3px solid #fff; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 900; color: #fff; background: linear-gradient(135deg, var(--p), var(--p-light)); }
.m2g-pub-teacher-m h3 { font-size: 0.92rem; font-weight: 900; margin: 0 0 4px; }
.m2g-pub-teacher-m .role { font-size: 0.72rem; color: var(--p); font-weight: 700; margin: 0 0 8px; }
.m2g-pub-teacher-m__tags { font-size: 0.68rem; color: var(--muted); font-weight: 700; margin: 0 0 8px; line-height: 1.5; }
.m2g-pub-teacher-m__book {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 0.68rem; font-weight: 800; color: var(--p-dark);
    background: #EEF3F6; padding: 6px 10px; border-radius: 999px;
}
.m2g-pub-teacher-m .stars { color: var(--gold); font-size: 0.65rem; margin-bottom: 10px; }
.m2g-pub-teacher-m .social { display: flex; justify-content: center; gap: 6px; }
.m2g-pub-teacher-m .social a { width: 28px; height: 28px; border-radius: 8px; background: #EEF3F6; color: var(--p); display: flex; align-items: center; justify-content: center; font-size: 0.72rem; text-decoration: none; }

/* JOURNEY HORIZONTAL */
.m2g-pub-journey-m { display: flex; justify-content: space-between; gap: 8px; position: relative; padding: 20px 0 10px; overflow-x: auto; scrollbar-width: none; }
.m2g-pub-journey-m::-webkit-scrollbar { display: none; }
.m2g-pub-journey-m__line { position: absolute; top: 44px; left: 5%; right: 5%; height: 2px; border-top: 2px dashed rgba(0,179,159,0.25); z-index: 0; }
.m2g-pub-journey-m__step { flex: 1; min-width: 90px; text-align: center; position: relative; z-index: 1; }
.m2g-pub-journey-m__icon { width: 52px; height: 52px; margin: 0 auto 10px; border-radius: 50%; background: linear-gradient(135deg, var(--p-dark), var(--p-light)); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.05rem; box-shadow: 0 8px 20px -6px rgba(0,143,127,0.45); }
.m2g-pub-journey-m__step span { font-size: 0.72rem; font-weight: 800; color: var(--text); line-height: 1.35; display: block; }

/* TESTIMONIALS */
.m2g-pub-test-m { display: grid; gap: 20px; }
@media (min-width: 768px) { .m2g-pub-test-m { grid-template-columns: repeat(3, 1fr); } }
.m2g-pub-test-m__card { background: #fff; border-radius: 20px; padding: 26px 22px; border: 1px solid #E6F8F5; box-shadow: 0 8px 28px -12px rgba(0,179,159,0.1); }
.m2g-pub-test-m__card .quote { color: var(--p-light); opacity: 0.5; font-size: 1.5rem; margin-bottom: 12px; }
.m2g-pub-test-m__card p { font-size: 0.88rem; color: var(--muted); line-height: 1.8; margin: 0 0 14px; }
.m2g-pub-test-m__card .stars { color: var(--gold); font-size: 0.7rem; margin-bottom: 14px; }
.m2g-pub-test-m__card .author { display: flex; align-items: center; gap: 10px; padding-top: 14px; border-top: 1px solid #F1F5F9; }
.m2g-pub-test-m__card .author img, .m2g-pub-test-m__card .author .av { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; background: var(--p); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; }
.m2g-pub-test-m__card .author strong { display: block; font-size: 0.85rem; }
.m2g-pub-test-m__card .author small { font-size: 0.72rem; color: var(--muted); }

/* Promotional videos — homepage horizontal strip */
.m2g-pub-promo-videos { padding-bottom: clamp(56px, 8vw, 88px); }
.m2g-pub-promo-videos__shell {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
}
.m2g-pub-promo-videos__viewport {
    flex: 1;
    min-width: 0;
    position: relative;
    mask-image: linear-gradient(to left, transparent 0, #000 24px, #000 calc(100% - 24px), transparent 100%);
    -webkit-mask-image: linear-gradient(to left, transparent 0, #000 24px, #000 calc(100% - 24px), transparent 100%);
}
.m2g-pub-promo-videos__track {
    display: flex;
    gap: clamp(14px, 2.5vw, 22px);
    overflow-x: auto;
    padding: 8px 4px 18px;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    scrollbar-width: none;
    -webkit-overflow-scrolling: touch;
    direction: ltr;
}
.m2g-pub-promo-videos__track::-webkit-scrollbar { display: none; }
.m2g-pub-promo-videos__track--single { justify-content: center; }
.m2g-pub-promo-videos__track--single .m2g-pub-promo-videos__card { flex-basis: min(100%, 720px); }
.m2g-pub-promo-videos__card {
    flex: 0 0 min(88vw, 420px);
    scroll-snap-align: start;
    background: #fff;
    border-radius: 20px;
    border: 1px solid #E6F8F5;
    box-shadow: 0 16px 40px -20px rgba(0, 143, 127, 0.28);
    overflow: hidden;
}
.m2g-pub-promo-videos__frame {
    position: relative;
    aspect-ratio: 16 / 9;
    background: #0f172a;
}
.m2g-pub-promo-videos__frame iframe {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: 0;
}
.m2g-pub-promo-videos__meta {
    padding: 16px 18px 18px;
    text-align: start;
}
.m2g-pub-promo-videos__title {
    margin: 0 0 6px;
    font-family: var(--font-display);
    font-size: 1rem;
    font-weight: 900;
    line-height: 1.4;
    color: var(--text);
}
.m2g-pub-promo-videos__desc {
    margin: 0;
    font-size: 0.84rem;
    line-height: 1.7;
    color: var(--muted);
}
.m2g-pub-promo-videos__nav {
    flex-shrink: 0;
    width: 44px;
    height: 44px;
    border: 1px solid #B2EBE3;
    border-radius: 14px;
    background: #fff;
    color: var(--p-dark);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 8px 24px -12px rgba(0, 143, 127, 0.35);
    transition: transform 0.2s, background 0.2s, border-color 0.2s;
}
.m2g-pub-promo-videos__nav:hover {
    background: #EEF3F6;
    border-color: var(--p-light);
    transform: translateY(-1px);
}
.m2g-pub-promo-videos__hint {
    margin: 14px 0 0;
    text-align: center;
    font-size: 0.82rem;
    color: var(--muted);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
@media (max-width: 767px) {
    .m2g-pub-promo-videos__nav { display: none; }
    .m2g-pub-promo-videos__viewport {
        mask-image: none;
        -webkit-mask-image: none;
    }
    .m2g-pub-promo-videos__card { flex-basis: min(92vw, 360px); }
}
@media (min-width: 992px) {
    .m2g-pub-promo-videos__card { flex-basis: 440px; }
}

/* ACHIEVEMENTS BANNER */
.m2g-pub-achieve-box {
    position: relative;
    border-radius: 28px;
    overflow: hidden;
    background: linear-gradient(135deg, #0B1F33 0%, #00B39F 55%, #2DD4BF 100%);
    box-shadow: 0 28px 64px -20px rgba(0, 143, 127, 0.55);
}
.m2g-pub-achieve-box__glow {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    filter: blur(60px);
}
.m2g-pub-achieve-box__glow--1 { width: 280px; height: 280px; top: -80px; right: -60px; background: rgba(251, 191, 36, 0.25); }
.m2g-pub-achieve-box__glow--2 { width: 220px; height: 220px; bottom: -60px; left: -40px; background: rgba(167, 139, 250, 0.35); }
.m2g-pub-achieve-box__inner {
    position: relative;
    z-index: 1;
    display: grid;
    gap: 36px;
    align-items: center;
    padding: clamp(28px, 5vw, 48px);
}
@media (min-width: 992px) {
    .m2g-pub-achieve-box__inner { grid-template-columns: 1fr 1fr; gap: 48px; }
}
.m2g-pub-achieve-box__tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    max-width: 100%;
    padding: 7px 14px;
    border-radius: 999px;
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.22);
    color: #FFD0C4;
    font-size: 0.78rem;
    font-weight: 800;
    margin-bottom: 16px;
}
.m2g-pub-achieve-box__title {
    font-size: clamp(1.5rem, 4vw, 2.1rem);
    font-weight: 900;
    color: #fff;
    line-height: 1.35;
    margin: 0 0 14px;
}
.m2g-pub-achieve-box__title .hl { color: var(--gold); }
.m2g-pub-achieve-box__desc {
    color: rgba(255,255,255,0.82);
    font-size: 0.92rem;
    line-height: 1.8;
    margin: 0 0 28px;
    max-width: 440px;
}
.m2g-pub-achieve-box__stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}
.m2g-pub-achieve-box__stat {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 18px;
    border-radius: 18px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.16);
    backdrop-filter: blur(8px);
}
.m2g-pub-achieve-box__stat-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
}
.m2g-pub-achieve-box__stat-icon--gold { background: rgba(251,191,36,0.22); color: #FFD0C4; }
.m2g-pub-achieve-box__stat-icon--green { background: rgba(52,211,153,0.2); color: #6EE7B7; }
.m2g-pub-achieve-box__stat strong {
    display: block;
    font-size: 1.45rem;
    font-weight: 900;
    color: #fff;
    line-height: 1.2;
}
.m2g-pub-achieve-box__stat span {
    font-size: 0.75rem;
    font-weight: 700;
    color: rgba(255,255,255,0.65);
}
.m2g-pub-achieve-box__highlights {
    margin: 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 12px;
    max-width: 420px;
}
.m2g-pub-achieve-box__highlights li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 0.88rem;
    font-weight: 700;
    color: rgba(255,255,255,0.9);
    line-height: 1.65;
}
.m2g-pub-achieve-box__highlights li i {
    color: #FFD0C4;
    margin-top: 3px;
    flex-shrink: 0;
}
.m2g-pub-achieve-box__visual {
    display: flex;
    justify-content: center;
    align-items: center;
}
.m2g-pub-cert-mock {
    position: relative;
    width: min(100%, 320px);
    background: #fff;
    border-radius: 16px;
    padding: 28px 24px 22px;
    text-align: center;
    box-shadow: 0 24px 48px rgba(0,0,0,0.28);
    transform: rotate(-2deg);
    transition: transform 0.3s ease;
}
.m2g-pub-achieve-box:hover .m2g-pub-cert-mock { transform: rotate(0deg) translateY(-4px); }
.m2g-pub-cert-mock__corner {
    position: absolute;
    width: 18px;
    height: 18px;
    border: 2px solid #99E0D6;
}
.m2g-pub-cert-mock__corner--tl { top: 10px; left: 10px; border-right: 0; border-bottom: 0; }
.m2g-pub-cert-mock__corner--tr { top: 10px; right: 10px; border-left: 0; border-bottom: 0; }
.m2g-pub-cert-mock__corner--bl { bottom: 10px; left: 10px; border-right: 0; border-top: 0; }
.m2g-pub-cert-mock__corner--br { bottom: 10px; right: 10px; border-left: 0; border-top: 0; }
.m2g-pub-cert-mock__seal {
    width: 52px;
    height: 52px;
    margin: 0 auto 12px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), #E85A3B);
    color: var(--p-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    box-shadow: 0 6px 16px rgba(251,191,36,0.45);
}
.m2g-pub-cert-mock__label {
    font-size: 0.68rem;
    font-weight: 800;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin: 0 0 4px;
}
.m2g-pub-cert-mock__brand {
    font-size: 1.05rem;
    font-weight: 900;
    color: var(--p-dark);
    margin: 0 0 12px;
}
.m2g-pub-cert-mock__line {
    height: 2px;
    width: 60px;
    margin: 0 auto 12px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
}
.m2g-pub-cert-mock__to { font-size: 0.72rem; color: var(--muted); margin: 0 0 4px; }
.m2g-pub-cert-mock__name {
    font-size: 1.1rem;
    font-weight: 900;
    color: var(--p);
    margin: 0 0 6px;
}
.m2g-pub-cert-mock__course { font-size: 0.75rem; color: var(--muted); font-weight: 700; margin: 0 0 16px; }
.m2g-pub-cert-mock__footer {
    display: flex;
    justify-content: center;
    gap: 16px;
    padding-top: 14px;
    border-top: 1px dashed #E6F8F5;
    font-size: 0.68rem;
    font-weight: 800;
    color: var(--p-light);
}
.m2g-pub-cert-mock__footer i { margin-inline-end: 4px; color: var(--gold-dark); }

/* APP BANNER */
.m2g-pub-app-m {
    background: linear-gradient(135deg, #008F7F, #2DD4BF); border-radius: var(--radius);
    padding: clamp(32px, 5vw, 48px); color: #fff; display: grid; gap: 32px; align-items: center; overflow: hidden;
}
@media (min-width: 992px) { .m2g-pub-app-m { grid-template-columns: 1fr 1fr; } }
.m2g-pub-app-m h2 { font-size: clamp(1.5rem, 3vw, 2rem); font-weight: 900; line-height: 1.3; margin: 0 0 12px; }
.m2g-pub-app-m h2 .hl { color: var(--gold); }
.m2g-pub-app-m p { opacity: 0.88; line-height: 1.75; margin: 0 0 20px; max-width: 400px; }
.m2g-pub-app-m__stores { display: flex; flex-wrap: wrap; gap: 10px; }
.m2g-pub-app-m__stores .store { display: inline-flex; align-items: center; gap: 8px; padding: 11px 18px; background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.25); border-radius: 14px; font-weight: 700; font-size: 0.85rem; }
.m2g-pub-app-m__phone { position: relative; display: flex; justify-content: center; align-items: flex-end; min-height: 280px; }
.m2g-pub-app-m__device { width: 160px; background: #0B1F33; border-radius: 28px; padding: 8px; box-shadow: 0 24px 48px rgba(0,0,0,0.35); position: relative; z-index: 2; }
.m2g-pub-app-m__device img { border-radius: 22px; width: 100%; aspect-ratio: 9/16; object-fit: cover; display: block; }
.m2g-pub-app-m__char { position: absolute; bottom: 0; left: 0; max-height: 260px; width: auto; z-index: 1; filter: drop-shadow(0 16px 32px rgba(0,0,0,0.3)); }

/* FAQ SPLIT */
.m2g-pub-faq-m { display: grid; gap: 32px; align-items: center; }
@media (min-width: 992px) { .m2g-pub-faq-m { grid-template-columns: 0.9fr 1.1fr; } }
.m2g-pub-faq-m__visual { position: relative; display: flex; justify-content: center; min-height: 280px; }
.m2g-pub-faq-m__visual img { max-height: 320px; width: auto; object-fit: contain; filter: drop-shadow(0 16px 32px rgba(0,179,159,0.15)); }
.m2g-pub-faq-m__visual .bubble { position: absolute; font-size: 1.75rem; animation: m2gFloat 4s ease-in-out infinite; }
.m2g-pub-faq-m__visual .bubble--1 { top: 10%; right: 15%; }
.m2g-pub-faq-m__visual .bubble--2 { bottom: 20%; left: 10%; animation-delay: 1s; }
.m2g-pub-faq-item { background: #fff; border-radius: 16px; margin-bottom: 10px; border: 1px solid #E6F8F5; overflow: hidden; }
.m2g-pub-faq-q { width: 100%; padding: 16px 18px; text-align: start; font-weight: 800; font-size: 0.9rem; background: none; border: none; cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 12px; color: var(--text); font-family: inherit; }
.m2g-pub-faq-q i { color: var(--p); font-size: 0.75rem; transition: transform 0.2s; }
.m2g-pub-faq-item.is-open .m2g-pub-faq-q i { transform: rotate(180deg); }
.m2g-pub-faq-a { display: none; padding: 0 18px 16px; font-size: 0.85rem; color: var(--muted); line-height: 1.75; }
.m2g-pub-faq-item.is-open .m2g-pub-faq-a { display: block; }

/* FOOTER */
.m2g-pub-foot-m { background: linear-gradient(180deg, #0B1F33, #0B1F33); color: rgba(255,255,255,0.85); padding: 56px 0 24px; }
.m2g-pub-foot-m__grid { display: grid; gap: 32px; margin-bottom: 32px; }
@media (min-width: 768px) { .m2g-pub-foot-m__grid { grid-template-columns: 1.4fr 1fr 1fr 1.2fr; } }
.m2g-pub-foot-m__logo { display: flex; align-items: center; gap: 10px; font-weight: 900; font-size: 1.2rem; color: #fff !important; text-decoration: none !important; margin-bottom: 12px; }
.m2g-pub-foot-m__logo img { width: auto; height: 44px; max-width: 160px; border-radius: 0; object-fit: contain; }
.m2g-pub-foot-m__brand p { font-size: 0.85rem; line-height: 1.75; opacity: 0.75; max-width: 280px; margin: 0 0 16px; }
.m2g-pub-foot-m h4 { color: #fff; font-weight: 900; font-size: 0.95rem; margin: 0 0 14px; }
.m2g-pub-foot-m ul { list-style: none; padding: 0; margin: 0; }
.m2g-pub-foot-m ul li { margin-bottom: 8px; }
.m2g-pub-foot-m ul a { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.85rem; }
.m2g-pub-foot-m ul a:hover { color: var(--gold); }
.m2g-pub-foot-m .sub { font-size: 0.78rem; opacity: 0.65; margin: 0 0 10px; }
.m2g-pub-foot-m__form { display: flex; flex-direction: column; gap: 8px; }
.m2g-pub-foot-m__form input { padding: 12px 14px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.08); color: #fff; font-family: inherit; }
.m2g-pub-foot-m__form input::placeholder { color: rgba(255,255,255,0.4); }
.m2g-pub-foot-m__social { display: flex; gap: 8px; }
.m2g-pub-foot-m__social a { width: 36px; height: 36px; border-radius: 10px; background: rgba(255,255,255,0.1); color: #fff !important; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 0.85rem; }
.m2g-pub-foot-m__copy { text-align: center; font-size: 0.75rem; opacity: 0.45; padding-top: 24px; border-top: 1px solid rgba(255,255,255,0.08); margin: 0; }

/* REVEAL */
.m2g-pub-reveal { opacity: 0; transform: translateY(20px); transition: opacity 0.55s, transform 0.55s; }
.m2g-pub-reveal.is-visible { opacity: 1; transform: none; }
#m2g-pub-scroll-progress { position: fixed; top: 0; left: 0; height: 3px; z-index: 9999; background: linear-gradient(90deg, var(--gold), var(--p-light)); width: 0; }

/* ═══════════════════════════════════════
   MOBILE & TABLET — responsive landing
   ═══════════════════════════════════════ */
@media (max-width: 991px) {
    .m2g-pub-nav {
        padding-top: env(safe-area-inset-top, 0);
    }
    .m2g-pub-nav.is-menu-open { z-index: 1001; }
    .m2g-pub-nav__inner {
        height: 64px;
        gap: 8px;
    }
    .m2g-pub-nav__logo-img { width: 36px; height: 36px; }
    .m2g-pub-nav__logo-text { font-size: 1.12rem; }
    .m2g-pub-nav__burger {
        display: inline-flex !important;
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 14px;
    }
    .m2g-pub-nav__mobile {
        position: fixed;
        top: calc(64px + env(safe-area-inset-top, 0));
        left: 0 !important;
        right: 0 !important;
        width: 100%;
        z-index: 1002;
        max-height: calc(100dvh - 64px - env(safe-area-inset-top, 0));
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 0 0 22px 22px;
        padding: 8px 12px calc(20px + env(safe-area-inset-bottom, 0));
        border-top: 1px solid #E6F8F5;
        box-shadow: 0 20px 48px rgba(0, 143, 127, 0.18);
    }
    .m2g-pub-nav__mobile.is-open {
        max-height: calc(100dvh - 64px - env(safe-area-inset-top, 0));
    }
    .m2g-pub-nav__mobile a {
        padding: 14px 16px;
        min-height: 48px;
        display: flex;
        align-items: center;
        font-size: 0.95rem;
        border-radius: 14px;
    }
    .m2g-pub-nav__signup--block {
        min-height: 48px;
        display: flex !important;
        align-items: center;
        justify-content: center;
        margin-top: 10px;
        font-size: 0.95rem;
        padding: 14px 18px;
    }

    .m2g-pub-hero {
        padding-top: calc(72px + env(safe-area-inset-top, 0));
        padding-bottom: 40px;
    }
    .m2g-pub-hero__grid {
        gap: 32px;
        min-height: auto;
    }
    .m2g-pub-hero__content {
        order: 1;
        text-align: center;
        margin-inline: auto;
        max-width: 100%;
        padding-inline: 4px;
    }
    .m2g-pub-hero__eyebrow {
        font-size: 0.74rem;
        padding: 6px 12px;
        margin-bottom: 12px;
    }
    .m2g-pub-hero__title {
        font-size: clamp(1.45rem, 5.8vw, 1.95rem);
        line-height: 1.38;
        margin-bottom: 12px;
        max-width: none;
    }
    .m2g-pub-hero__title .hl {
        margin-top: 0.12em;
    }
    .m2g-pub-hero__desc {
        font-size: 0.9rem;
        margin-inline: auto;
        margin-bottom: 20px;
        line-height: 1.75;
        max-width: 36ch;
    }
    .m2g-pub-hero__actions {
        justify-content: center;
        margin-bottom: 20px;
        gap: 10px;
    }
    .m2g-pub-btn--lg {
        padding: 14px 22px;
        font-size: 0.92rem;
        min-height: 48px;
    }
    .m2g-pub-hero__trust {
        justify-content: center;
        gap: 14px 20px;
    }
    .m2g-pub-hero__badges {
        justify-content: center;
    }
    .m2g-pub-hero__visual {
        order: 2;
        min-height: auto;
        padding-bottom: 8px;
    }
    .m2g-pub-hero-illus {
        max-width: min(100%, 400px);
        min-height: 280px;
        margin-inline: auto;
    }
    .m2g-pub-hero-illus__char {
        width: 112%;
        max-height: min(72vw, 380px);
        object-position: bottom center;
    }
    .m2g-pub-hero-illus__icon,
    .m2g-pub-hero-illus__orbit,
    .m2g-pub-hero-illus__shape--sq { display: none; }
    .m2g-pub-hero__arc,
    .m2g-pub-hero__geo,
    .m2g-pub-hero__cross { display: none; }
    .m2g-pub-hero__dotgrid { opacity: 0.2; }

    .m2g-pub-hero-stats {
        margin-top: -28px;
        padding: 12px 10px;
        gap: 8px 6px;
        border-radius: 20px;
    }

    .m2g-pub-section { padding: 44px 0; }
    .m2g-pub-head { margin-bottom: 28px; }
    .m2g-pub-head-row {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        margin-bottom: 28px;
    }
    .m2g-pub-head-row .m2g-pub-head {
        text-align: center;
        margin-bottom: 0;
    }
    .m2g-pub-head-row .m2g-pub-head__line { margin-inline: auto; }
    .m2g-pub-link-more {
        justify-content: center;
        min-height: 44px;
        padding: 8px 0;
    }

    .m2g-pub-feature-m { padding: 22px 18px; }
    .m2g-pub-cat-m { flex: 0 0 108px; min-height: 118px; }
    .m2g-pub-courses-m { gap: 14px; }
    .m2g-pub-teachers-m { grid-template-columns: 1fr; max-width: 360px; margin-inline: auto; }
    .m2g-pub-journey-m {
        scroll-snap-type: x mandatory;
        gap: 12px;
        padding-bottom: 16px;
        -webkit-overflow-scrolling: touch;
    }
    .m2g-pub-journey-m__step {
        min-width: 104px;
        scroll-snap-align: start;
        flex-shrink: 0;
    }
    .m2g-pub-faq-m { gap: 24px; }
    .m2g-pub-faq-m__visual { min-height: 200px; }
    .m2g-pub-faq-m__visual img { max-height: 220px; }
    .m2g-pub-faq-q {
        padding: 16px;
        font-size: 0.88rem;
        min-height: 48px;
    }

    .m2g-pub-foot-m { padding: 40px 0 calc(20px + env(safe-area-inset-bottom, 0)); }
    .m2g-pub-foot-m__grid { gap: 28px; text-align: center; }
    .m2g-pub-foot-m__brand p { margin-inline: auto; }
    .m2g-pub-foot-m__logo { justify-content: center; }
    .m2g-pub-foot-m__social { justify-content: center; }
    .m2g-pub-foot-m__form { max-width: 360px; margin-inline: auto; }
    .m2g-pub-achieve-box__desc { max-width: none; text-align: center; margin-inline: auto; }
    .m2g-pub-achieve-box__content { text-align: center; }
    .m2g-pub-achieve-box__stats { max-width: 400px; margin-inline: auto; }
    .m2g-pub-cert-mock { transform: none; width: min(100%, 280px); }
    .m2g-pub-head__title { font-size: clamp(1.35rem, 5.5vw, 1.75rem); }
    .m2g-pub-head__sub { font-size: 0.88rem; }
}

@media (max-width: 480px) {
    .m2g-pub-container { padding-inline: 16px; }
    .m2g-pub-hero__title { font-size: clamp(1.35rem, 6.8vw, 1.72rem); line-height: 1.4; }
    .m2g-pub-hero__actions {
        flex-direction: column;
        width: 100%;
    }
    .m2g-pub-hero__actions .m2g-pub-btn {
        width: 100%;
        justify-content: center;
    }
    .m2g-pub-hero__trust {
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }
    .m2g-pub-hero-illus { min-height: 240px; }
    .m2g-pub-hero-illus__char { max-height: min(68vw, 320px); }
    .m2g-pub-hero-illus__float--planet,
    .m2g-pub-hero-illus__float--bulb { font-size: 1.5rem; }

    .m2g-pub-hero-stats {
        margin-top: -22px;
        padding: 10px 8px;
        gap: 6px 4px;
        border-radius: 18px;
    }
    .m2g-pub-hero-stats__icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        max-width: 40px;
        max-height: 40px;
        font-size: 0.92rem;
        border-radius: 12px;
    }
    .m2g-pub-hero-stats__icon i { font-size: 0.95rem; }
    .m2g-pub-hero-stats__item { padding: 8px 4px; gap: 6px; }

    .m2g-pub-courses-m { grid-template-columns: 1fr; }
    .m2g-pub-test-m__card { padding: 20px 18px; }
    .m2g-pub-faq-m__visual { display: none; }
    .m2g-pub-achieve-box__stats { grid-template-columns: 1fr; max-width: 280px; }
    .m2g-pub-achieve-box__stat { padding: 14px 16px; }
}

@media (max-width: 380px) {
    .m2g-pub-nav__logo-text { font-size: 1rem; max-width: 120px; overflow: hidden; text-overflow: ellipsis; }
    .m2g-pub-hero__badge { font-size: 0.72rem; padding: 7px 12px; }
}


/* ===== math2go v2 path-gate (stable) ===== */
body.m2g-pub-home.m2g-v2 {
    background: var(--paper) !important;
    font-family: var(--font) !important;
    color: var(--ink) !important;
}
body.m2g-pub-home.m2g-v2 h1,
body.m2g-pub-home.m2g-v2 h2,
body.m2g-pub-home.m2g-v2 h3,
body.m2g-pub-home.m2g-v2 .m2g-pub-head__title {
    font-family: var(--font-display) !important;
    font-weight: 700 !important;
}
/* Ink titles only outside colored path panels */
body.m2g-pub-home.m2g-v2 .m2g-gate__ask,
body.m2g-pub-home.m2g-v2 .m2g-pub-section h2,
body.m2g-pub-home.m2g-v2 .m2g-pub-section h3,
body.m2g-pub-home.m2g-v2 .m2g-pub-head__title {
    color: var(--ink) !important;
}

/* Never leave reveal elements invisible */
body.m2g-v2 .m2g-pub-reveal,
body.m2g-v2 .m2g-pub-reveal.is-visible {
    opacity: 1 !important;
    transform: none !important;
}

.m2g-pub-nav__logo-text {
    font-family: var(--font-brand) !important;
    font-weight: 700 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
    font-size: 1.25rem !important;
    max-width: none !important;
    opacity: 1 !important;
}
.m2g-pub-nav__logo-text .m2g-mark { color: var(--go) !important; }
.m2g-pub-nav__logo-img:not(.m2g-pub-nav__logo-img--header) {
    width: 36px !important;
    height: 36px !important;
    object-fit: contain;
}
.m2g-pub-nav__signup,
a.m2g-pub-nav__signup {
    background: var(--go) !important;
    color: #fff !important;
    box-shadow: none !important;
}
.m2g-pub-nav__signup:hover { background: #2BB4F0 !important; }

body.m2g-v2 #m2g-pub-nav,
body.m2g-v2 #m2g-pub-nav.m2g-pub-nav--hero,
body.m2g-v2 #m2g-pub-nav.is-solid {
    position: fixed !important;
    background: #FFFFFF !important;
    box-shadow: none !important;
    border-bottom: 1px solid var(--line) !important;
}
body.m2g-v2 #m2g-pub-nav .m2g-pub-nav__logo-text,
body.m2g-v2 #m2g-pub-nav .m2g-pub-nav__links a,
body.m2g-v2 #m2g-pub-nav .m2g-pub-nav__login,
body.m2g-v2 #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__logo-text,
body.m2g-v2 #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__links a,
body.m2g-v2 #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__login {
    color: var(--ink) !important;
}
body.m2g-v2 #m2g-pub-nav .m2g-pub-nav__links a.is-active {
    background: var(--ink) !important;
    color: #fff !important;
    border-radius: 999px;
}
body.m2g-v2 #m2g-pub-nav .m2g-pub-nav__links a.is-active::after { display: none !important; }
body.m2g-v2 #m2g-pub-nav .m2g-pub-lang__opt { color: var(--ink-soft) !important; }
body.m2g-v2 #m2g-pub-nav .m2g-pub-lang__opt.is-active {
    background: var(--ink) !important;
    color: #fff !important;
}

/* Kill old hero leftovers that cause ghosting / overlap */
body.m2g-v2 .m2g-pub-hero,
body.m2g-v2 .m2g-pub-hero__bg-deco,
body.m2g-v2 .m2g-pub-hero-stats,
body.m2g-v2 .m2g-pub-hero__brand { display: none !important; }
body.m2g-v2 .m2g-pub-hero-wrap {
    margin: 0 !important;
    padding: 0 !important;
    overflow: visible !important;
}

.m2g-gate {
    min-height: auto;
    display: block;
    padding: 96px 0 40px; /* clear fixed nav */
    background: var(--paper);
}
.m2g-gate__intro {
    max-width: 40rem;
    margin: 0 auto 24px;
    text-align: center;
    padding-inline: 1rem;
}
.m2g-gate__brand {
    font-family: var(--font-brand);
    font-size: clamp(1.8rem, 4vw, 2.6rem);
    font-weight: 800;
    letter-spacing: -0.045em;
    margin: 0 0 8px;
    color: var(--ink) !important;
    opacity: 1 !important;
    position: static !important;
}
.m2g-gate__brand span { color: var(--live); }
.m2g-gate__ask {
    margin: 0;
    font-size: clamp(1.25rem, 2.6vw, 1.65rem);
    font-weight: 700;
    color: var(--ink) !important;
}
.m2g-gate__hint {
    margin: 8px 0 0;
    font-size: 0.98rem;
    color: var(--muted) !important;
}
.m2g-gate__panels {
    display: grid;
    gap: 14px;
    width: min(100% - 2rem, 1180px);
    margin-inline: auto;
}
@media (min-width: 800px) {
    .m2g-gate__panels { grid-template-columns: 1fr 1fr; gap: 16px; }
}
.m2g-gate__panel {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 16px;
    padding: clamp(22px, 3vw, 32px);
    border-radius: 24px;
    overflow: hidden;
    min-height: 280px;
    transition: transform .2s, box-shadow .2s;
    text-decoration: none !important;
}
@media (min-width: 800px) {
    .m2g-gate__panel { min-height: 340px; }
}
.m2g-gate__panel:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow);
}
.m2g-gate__panel--rec {
    background: linear-gradient(160deg, #1f2937 0%, #111827 55%, #030712 100%);
    color: #fff;
}
.m2g-gate__panel--live {
    background: linear-gradient(160deg, #FF7A5C 0%, #FF5A36 45%, #E04525 100%);
    color: #fff;
}
.m2g-gate__panel::before {
    content: "";
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(255,255,255,.12) 1px, transparent 1px);
    background-size: 18px 18px;
    opacity: .28;
    pointer-events: none;
}
.m2g-gate__panel > * { position: relative; z-index: 1; }
.m2g-gate__kicker {
    display: inline-flex; align-items: center; gap: 8px;
    align-self: flex-start;
    padding: 6px 12px; border-radius: 999px;
    background: rgba(255,255,255,.16);
    font-size: .78rem; font-weight: 700; color: #fff;
}
body.m2g-v2 .m2g-gate__panel h2,
.m2g-gate__panel h2 {
    margin: 0 0 8px;
    font-size: clamp(1.45rem, 2.6vw, 1.9rem);
    color: #ffffff !important;
}
body.m2g-v2 .m2g-gate__panel p,
.m2g-gate__panel p {
    margin: 0 0 12px;
    color: rgba(255,255,255,.9) !important;
    max-width: 28rem;
    line-height: 1.65;
}
.m2g-gate__meta { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 8px; }
.m2g-gate__meta span {
    padding: 6px 11px; border-radius: 999px;
    border: 1px solid rgba(255,255,255,.28);
    font-size: .78rem; font-weight: 700; color: #fff;
}
.m2g-gate__go {
    margin-top: auto;
    display: inline-flex; align-items: center; gap: 8px;
    font-weight: 800; font-size: 1rem; color: #fff;
}
.m2g-gate__panel--rec .m2g-gate__go span {
    display: inline-grid; place-items: center;
    width: 36px; height: 36px; border-radius: 50%;
    background: var(--go); color: var(--ink);
}
.m2g-gate__panel--live .m2g-gate__go span {
    display: inline-grid; place-items: center;
    width: 36px; height: 36px; border-radius: 50%;
    background: #fff; color: var(--live);
}

/* Restore readable colors on lower sections */
body.m2g-v2 .m2g-pub-section,
body.m2g-v2 .m2g-pub-section p,
body.m2g-v2 .m2g-pub-head__desc,
body.m2g-v2 .m2g-pub-journey p,
body.m2g-v2 .m2g-pub-faq-m p {
    color: var(--muted) !important;
}
body.m2g-v2 .m2g-pub-head__title,
body.m2g-v2 .m2g-pub-journey__title,
body.m2g-v2 .m2g-pub-faq-m__title {
    color: var(--ink) !important;
}
body.m2g-v2 .m2g-pub-site-cta a,
body.m2g-v2 .m2g-pub-btn,
body.m2g-v2 a.m2g-pub-paths-band__link {
    opacity: 1 !important;
    color: inherit;
}
body.m2g-v2 .m2g-pub-section--paths { display: none !important; }
body.m2g-v2 .m2g-pub-foot-m { background: var(--ink) !important; }
body.m2g-v2 .m2g-pub-foot-m__logo span {
    font-family: var(--font-brand) !important;
    text-transform: none !important;
}
body.m2g-v2 #m2g-pub-scroll-progress {
    background: linear-gradient(90deg, var(--live), var(--go)) !important;
}
</style>

