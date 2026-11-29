<style>
/* ═══ math2go ABOUT — white storytelling ═══ */
body.m2g-about {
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
body.m2g-about #m2g-pub-nav,
body.m2g-about #m2g-pub-nav.m2g-pub-nav--hero,
body.m2g-about #m2g-pub-nav.is-solid {
  position: fixed !important;
  top: 0; left: 0; right: 0; z-index: 1000;
  background: #fff !important;
  border-bottom: 1px solid var(--line) !important;
  box-shadow: none !important;
}
body.m2g-about #m2g-pub-nav .m2g-pub-nav__links a,
body.m2g-about #m2g-pub-nav .m2g-pub-nav__login,
body.m2g-about #m2g-pub-nav .m2g-pub-nav__burger { color: var(--ink) !important; }
body.m2g-about #m2g-pub-nav .m2g-pub-lang__opt.is-active {
  background: var(--ink) !important; color: #fff !important;
}

.m2g-pub-about-page {
  padding-top: calc(72px + env(safe-area-inset-top, 0px));
  background: #fff;
  color: var(--ink, #2A1050);
}
@media (max-width: 991px) {
  .m2g-pub-about-page { padding-top: calc(64px + env(safe-area-inset-top, 0px)); }
}

.m2g-pub-btn--purple { background: var(--ink, #2A1050); color: #fff; box-shadow: none; }
.m2g-pub-btn--purple:hover { background: #3A1A6E; transform: translateY(-1px); }
.m2g-pub-btn--ghost-light {
  background: transparent; color: var(--ink, #2A1050);
  border: 1.5px solid var(--line, #E8E8EE);
}
.m2g-pub-btn--ghost-light:hover { border-color: var(--ink, #2A1050); background: var(--soft, #F7F7F9); }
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

/* ── Hero ── */
.m2g-pub-ab-hero {
  position: relative; overflow: hidden;
  padding: clamp(40px, 6vw, 72px) 0 clamp(40px, 6vw, 64px);
  background:
    radial-gradient(ellipse 55% 50% at 100% 0%, rgba(62,196,255,.12), transparent 55%),
    radial-gradient(ellipse 40% 45% at 0% 100%, rgba(239,93,168,.08), transparent 50%),
    #fff;
  border-bottom: 1px solid var(--line, #E8E8EE);
}
.m2g-pub-ab-hero__grid { display: grid; gap: 36px; align-items: center; }
@media (min-width: 992px) { .m2g-pub-ab-hero__grid { grid-template-columns: 1fr 1fr; gap: 48px; } }
.m2g-pub-ab-hero__content { position: relative; z-index: 1; text-align: start; }
.m2g-pub-ab-hero__eyebrow {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 6px 12px; border-radius: 999px; margin-bottom: 14px;
  background: #EEF8FF; border: 1px solid #D7EEF9;
  font-size: 0.74rem; font-weight: 800; color: #0B6E99;
}
.m2g-pub-ab-hero__title {
  font-size: clamp(1.9rem, 4.8vw, 2.85rem); font-weight: 900;
  color: var(--ink, #2A1050); line-height: 1.2; margin: 0 0 14px;
  letter-spacing: -.02em;
}
.m2g-pub-ab-hero__title .hl { color: var(--teal, #0F766E); }
.m2g-pub-ab-hero__mission {
  font-size: clamp(1rem, 2.2vw, 1.12rem); font-weight: 800;
  color: var(--ink, #2A1050); line-height: 1.7; margin: 0 0 12px;
}
.m2g-pub-ab-hero__sub {
  color: var(--muted, #6B5B80); line-height: 1.85; margin: 0 0 24px;
  font-weight: 600; font-size: 0.95rem;
}
.m2g-pub-ab-hero__actions { display: flex; flex-wrap: wrap; gap: 12px; justify-content: flex-start; }

.m2g-pub-ab-hero__visual { position: relative; display: flex; justify-content: center; align-items: center; min-height: 320px; padding: 12px 0; }
@media (min-width: 992px) { .m2g-pub-ab-hero__visual { min-height: 400px; } }

/* ── Hero scene — shapes & SVG only ── */
.m2g-pub-ab-scene {
    position: relative; width: 100%; max-width: 440px; min-height: clamp(300px, 55vw, 380px);
    margin-inline: auto;
}
.m2g-pub-ab-scene__deco { position: absolute; inset: 0; pointer-events: none; }
.m2g-pub-ab-scene__glow {
    position: absolute; bottom: 10%; left: 50%; transform: translateX(-50%);
    width: 80%; height: 50%;
    background: radial-gradient(ellipse, rgba(62,196,255,0.22) 0%, transparent 70%);
    filter: blur(12px);
}
.m2g-pub-ab-scene__ring {
    position: absolute; border-radius: 50%; border: 2px dashed rgba(42,16,80,0.12);
}
.m2g-pub-ab-scene__ring--1 { width: 100px; height: 100px; top: 6%; left: 8%; animation: m2gSpin 24s linear infinite; }
.m2g-pub-ab-scene__ring--2 { width: 64px; height: 64px; bottom: 22%; right: 6%; border-color: rgba(239,93,168,0.28); animation: m2gSpin 18s linear infinite reverse; }
.m2g-pub-ab-scene__blob { position: absolute; border-radius: 50%; }
.m2g-pub-ab-scene__blob--1 { width: 120px; height: 120px; top: 4%; right: 10%; background: rgba(62,196,255,0.16); animation: m2gIllusPulse 7s ease-in-out infinite; }
.m2g-pub-ab-scene__blob--2 { width: 80px; height: 80px; bottom: 18%; left: 4%; background: rgba(255,210,51,0.18); animation: m2gIllusPulse 6s ease-in-out infinite 1s; }
.m2g-pub-ab-scene__dot { position: absolute; width: 8px; height: 8px; border-radius: 50%; background: rgba(42,16,80,0.28); }
.m2g-pub-ab-scene__dot--1 { top: 28%; left: 18%; animation: m2gIllusFloat 4s ease-in-out infinite; }
.m2g-pub-ab-scene__dot--2 { top: 42%; right: 14%; animation: m2gIllusFloat 5s ease-in-out infinite 0.5s; }
.m2g-pub-ab-scene__dot--3 { bottom: 32%; left: 28%; animation: m2gIllusFloat 4.5s ease-in-out infinite 1s; }
.m2g-pub-ab-scene__spark { position: absolute; color: rgba(255,255,255,0.5); font-size: 0.9rem; animation: m2gIllusFloat 5s ease-in-out infinite; }
.m2g-pub-ab-scene__spark--1 { top: 14%; right: 22%; }
.m2g-pub-ab-scene__spark--2 { bottom: 38%; left: 10%; animation-delay: 1.2s; }
.m2g-pub-ab-scene__cross {
    position: absolute; top: 20%; left: 42%; width: 18px; height: 18px; opacity: 0.35;
}
.m2g-pub-ab-scene__cross::before, .m2g-pub-ab-scene__cross::after {
    content: ''; position: absolute; background: rgba(255,255,255,0.6); border-radius: 1px;
}
.m2g-pub-ab-scene__cross::before { width: 100%; height: 2px; top: 50%; transform: translateY(-50%); }
.m2g-pub-ab-scene__cross::after { height: 100%; width: 2px; left: 50%; transform: translateX(-50%); }
.m2g-pub-ab-scene__shape { position: absolute; border: 2px solid rgba(255,255,255,0.15); }
.m2g-pub-ab-scene__shape--sq { width: 22px; height: 22px; bottom: 28%; right: 20%; transform: rotate(15deg); border-radius: 4px; }
.m2g-pub-ab-scene__shape--tri {
    bottom: 42%; left: 6%; width: 0; height: 0;
    border-left: 12px solid transparent; border-right: 12px solid transparent;
    border-bottom: 20px solid rgba(251,191,36,0.2); border-top: none;
    animation: m2gIllusFloat 6s ease-in-out infinite;
}

.m2g-pub-ab-scene__main {
    position: relative; z-index: 2; width: 100%; height: auto;
    display: block; filter: drop-shadow(0 20px 40px rgba(11,31,51,0.2));
    animation: m2gAbSceneFloat 5s ease-in-out infinite;
}
@keyframes m2gAbSceneFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}
.m2g-pub-ab-scene__node { animation: m2gIllusFloat 4s ease-in-out infinite; }
.m2g-pub-ab-scene__node--2 { animation-delay: 0.6s; }
.m2g-pub-ab-scene__node--3 { animation-delay: 1.2s; }

.m2g-pub-ab-scene__chip {
    position: absolute; z-index: 3;
    display: inline-flex; align-items: center; gap: 8px;
    padding: 8px 14px; border-radius: 999px;
    background: rgba(255,255,255,0.12); backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.22);
    font-size: 0.72rem; font-weight: 800; color: #fff;
    white-space: nowrap; animation: m2gIllusFloat 5s ease-in-out infinite;
}
.m2g-pub-ab-scene__chip i { color: var(--gold); font-size: 0.78rem; }
.m2g-pub-ab-scene__chip--1 { top: 8%; left: 0; animation-delay: 0.2s; }
.m2g-pub-ab-scene__chip--2 { top: 18%; right: -4%; animation-delay: 0.8s; }
.m2g-pub-ab-scene__chip--3 { bottom: 18%; left: 2%; animation-delay: 1.4s; }
@media (max-width: 639px) {
    .m2g-pub-ab-scene__chip { padding: 6px 11px; font-size: 0.65rem; }
    .m2g-pub-ab-scene__chip--2 { right: 0; }
}

.m2g-pub-ab-hero__badge {
    position: absolute; bottom: 8%; left: 50%; transform: translateX(-50%);
    z-index: 4;
    padding: 14px 22px; border-radius: 18px;
    background: rgba(255,255,255,0.95); backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.5);
    box-shadow: 0 12px 32px rgba(0,143,127,0.25);
    text-align: center; animation: m2gAbSceneFloat 4s ease-in-out infinite 0.3s;
    min-width: 140px;
}
.m2g-pub-ab-hero__badge strong { display: block; font-size: 1.35rem; font-weight: 900; color: var(--p-dark); }
.m2g-pub-ab-hero__badge span { font-size: 0.72rem; font-weight: 700; color: var(--muted); }

/* legacy — removed img hero */
.m2g-pub-ab-hero__glow { display: none; }
.m2g-pub-ab-hero__visual img.main { display: none; }

/* ── Story ── */
.m2g-pub-ab-story { display: grid; gap: 48px; align-items: start; }
@media (min-width: 992px) { .m2g-pub-ab-story { grid-template-columns: 1fr 1fr; gap: 56px; } }
.m2g-pub-ab-story__intro p { font-size: 0.95rem; color: var(--muted); line-height: 1.85; font-weight: 600; margin: 0 0 20px; }
.m2g-pub-ab-story__blocks { display: flex; flex-direction: column; gap: 16px; }
.m2g-pub-ab-story__block {
    padding: 20px 22px; border-radius: 20px;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 8px 28px -12px rgba(0,143,127,0.1);
}
.m2g-pub-ab-story__block h4 { font-size: 0.82rem; font-weight: 900; color: var(--p); margin: 0 0 8px; }
.m2g-pub-ab-story__block p { margin: 0; font-size: 0.88rem; color: var(--text); line-height: 1.7; font-weight: 600; }

.m2g-pub-ab-timeline { position: relative; padding-inline-start: 28px; }
.m2g-pub-ab-timeline::before {
    content: ''; position: absolute; top: 8px; bottom: 8px; inset-inline-start: 7px; width: 2px;
    background: linear-gradient(180deg, var(--p-light), var(--gold));
    border-radius: 999px;
}
.m2g-pub-ab-timeline__item { position: relative; padding-bottom: 28px; }
.m2g-pub-ab-timeline__item:last-child { padding-bottom: 0; }
.m2g-pub-ab-timeline__dot {
    position: absolute; inset-inline-start: -28px; top: 4px;
    width: 16px; height: 16px; border-radius: 50%;
    background: var(--p); border: 3px solid #fff;
    box-shadow: 0 0 0 2px var(--p-light);
}
.m2g-pub-ab-timeline__year {
    display: inline-block; font-size: 0.68rem; font-weight: 900; color: var(--p);
    background: #EEF3F6; padding: 4px 10px; border-radius: 999px; margin-bottom: 8px;
}
.m2g-pub-ab-timeline__item strong { display: block; font-size: 0.95rem; font-weight: 900; margin-bottom: 6px; color: var(--text); }
.m2g-pub-ab-timeline__item p { margin: 0; font-size: 0.82rem; color: var(--muted); line-height: 1.65; font-weight: 600; }

/* ── Mission / Vision cards ── */
.m2g-pub-ab-pillars {
    display: grid; gap: 16px;
    grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 992px) { .m2g-pub-ab-pillars { grid-template-columns: repeat(4, 1fr); } }
.m2g-pub-ab-pillar {
    padding: 24px 20px; border-radius: 22px; text-align: center;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 8px 28px -12px rgba(0,143,127,0.1);
    transition: transform 0.25s, box-shadow 0.25s;
}
.m2g-pub-ab-pillar:hover { transform: translateY(-4px); box-shadow: 0 16px 40px -12px rgba(0,143,127,0.18); }
.m2g-pub-ab-pillar__icon {
    width: 52px; height: 52px; margin: 0 auto 14px; border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; color: #fff;
    background: linear-gradient(135deg, var(--p-dark), var(--p-light));
}
.m2g-pub-ab-pillar strong { display: block; font-size: 0.88rem; font-weight: 900; margin-bottom: 8px; color: var(--text); }
.m2g-pub-ab-pillar span { font-size: 0.78rem; color: var(--muted); line-height: 1.6; font-weight: 600; }

.m2g-pub-ab-vision {
    display: grid; gap: 20px;
}
@media (min-width: 768px) { .m2g-pub-ab-vision { grid-template-columns: repeat(2, 1fr); } }
.m2g-pub-ab-vision__card {
    display: flex; gap: 16px; padding: 24px; border-radius: 22px;
    background: linear-gradient(145deg, #fff, #EEF3F6);
    border: 1px solid #E6F8F5;
    box-shadow: 0 10px 32px -14px rgba(0,143,127,0.12);
    transition: transform 0.25s;
}
.m2g-pub-ab-vision__card:hover { transform: translateY(-3px); }
.m2g-pub-ab-vision__icon {
    width: 48px; height: 48px; min-width: 48px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; color: #fff;
    background: linear-gradient(135deg, var(--p-dark), var(--p-glow));
}
.m2g-pub-ab-vision__card strong { display: block; font-size: 0.92rem; font-weight: 900; margin-bottom: 6px; color: var(--text); }
.m2g-pub-ab-vision__card p { margin: 0; font-size: 0.8rem; color: var(--muted); line-height: 1.65; font-weight: 600; }

/* ── Why cards ── */
.m2g-pub-ab-why {
    display: grid; gap: 16px;
    grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 992px) { .m2g-pub-ab-why { grid-template-columns: repeat(3, 1fr); } }
.m2g-pub-ab-why__card {
    padding: 26px 22px; border-radius: 24px;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 10px 32px -14px rgba(0,143,127,0.1);
    transition: transform 0.28s, box-shadow 0.28s;
    position: relative; overflow: hidden;
}
.m2g-pub-ab-why__card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, var(--p-dark), var(--gold));
    opacity: 0; transition: opacity 0.25s;
}
.m2g-pub-ab-why__card:hover { transform: translateY(-5px); box-shadow: 0 20px 48px -16px rgba(0,143,127,0.2); }
.m2g-pub-ab-why__card:hover::before { opacity: 1; }
.m2g-pub-ab-why__icon {
    width: 50px; height: 50px; border-radius: 15px; margin-bottom: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.15rem; color: var(--p-dark);
    background: linear-gradient(135deg, #EEF3F6, #E6F8F5);
}
.m2g-pub-ab-why__card strong { display: block; font-size: 0.95rem; font-weight: 900; margin-bottom: 8px; color: var(--text); }
.m2g-pub-ab-why__card p { margin: 0; font-size: 0.82rem; color: var(--muted); line-height: 1.65; font-weight: 600; }

/* ── Metrics ── */
.m2g-pub-ab-metrics {
    display: grid; gap: 16px;
    grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 768px) { .m2g-pub-ab-metrics { grid-template-columns: repeat(5, 1fr); } }
.m2g-pub-ab-metrics--launch { grid-template-columns: 1fr; max-width: 520px; margin: 0 auto; }
.m2g-pub-ab-instructors__empty {
    text-align: center; padding: 28px 20px; border-radius: 20px;
    background: linear-gradient(145deg, #fff, #EEF3F6);
    border: 1px dashed #E6F8F5; color: #64748b; font-weight: 700; line-height: 1.7;
}
.m2g-pub-ab-metric {
    text-align: center; padding: 28px 16px; border-radius: 24px;
    background: linear-gradient(145deg, #fff, #EEF3F6);
    border: 1px solid #E6F8F5;
    box-shadow: 0 12px 36px -14px rgba(0,143,127,0.14);
    position: relative; overflow: hidden;
}
.m2g-pub-ab-metric::after {
    content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
    width: 40px; height: 3px; border-radius: 999px;
    background: linear-gradient(90deg, var(--p), var(--gold));
}
.m2g-pub-ab-metric i { font-size: 1.25rem; color: var(--p-light); margin-bottom: 10px; }
.m2g-pub-ab-metric strong {
    display: block; font-size: clamp(1.35rem, 3.5vw, 1.85rem); font-weight: 900;
    color: var(--p-dark); line-height: 1.1; margin-bottom: 6px;
}
.m2g-pub-ab-metric span { font-size: 0.72rem; font-weight: 700; color: var(--muted); }

/* ── Instructors ── */
.m2g-pub-ab-instructors {
    display: grid; gap: 20px;
    grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 768px) { .m2g-pub-ab-instructors { grid-template-columns: repeat(3, 1fr); } }
@media (min-width: 1200px) { .m2g-pub-ab-instructors { grid-template-columns: repeat(3, 1fr); gap: 24px; } }
.m2g-pub-ab-instructor {
    border-radius: 24px; overflow: hidden;
    background: #fff; border: 1px solid #E6F8F5;
    box-shadow: 0 10px 32px -14px rgba(0,143,127,0.12);
    transition: transform 0.28s, box-shadow 0.28s;
    text-decoration: none !important; color: inherit; display: block;
}
.m2g-pub-ab-instructor:hover {
    transform: translateY(-6px);
    box-shadow: 0 24px 56px -16px rgba(0,143,127,0.22);
}
.m2g-pub-ab-instructor__photo {
    aspect-ratio: 1; overflow: hidden; background: linear-gradient(135deg, #EEF3F6, #E6F8F5);
    display: flex; align-items: center; justify-content: center;
}
.m2g-pub-ab-instructor__photo img { width: 100%; height: 100%; object-fit: cover; }
.m2g-pub-ab-instructor__photo .av {
    width: 80px; height: 80px; border-radius: 50%;
    background: linear-gradient(135deg, var(--p-dark), var(--p-light));
    color: #fff; font-size: 2rem; font-weight: 900;
    display: flex; align-items: center; justify-content: center;
}
.m2g-pub-ab-instructor__body { padding: 18px 20px 22px; }
.m2g-pub-ab-instructor__body strong { display: block; font-size: 0.95rem; font-weight: 900; margin-bottom: 4px; color: var(--text); }
.m2g-pub-ab-instructor__headline { font-size: 0.78rem; color: var(--p); font-weight: 700; margin-bottom: 10px; line-height: 1.5; }
.m2g-pub-ab-instructor__meta { display: flex; flex-wrap: wrap; gap: 8px; }
.m2g-pub-ab-instructor__meta span {
    font-size: 0.68rem; font-weight: 800; padding: 4px 10px; border-radius: 999px;
    background: #EEF3F6; color: var(--p-dark);
}

/* ── Values ── */
.m2g-pub-ab-values {
    display: grid; gap: 16px;
    grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 768px) { .m2g-pub-ab-values { grid-template-columns: repeat(3, 1fr); } }
.m2g-pub-ab-value {
    padding: 24px 20px; border-radius: 22px; text-align: center;
    background: rgba(255,255,255,0.85);
    border: 1px solid #E6F8F5;
    backdrop-filter: blur(8px);
    transition: transform 0.25s;
}
.m2g-pub-ab-value:hover { transform: translateY(-4px); }
.m2g-pub-ab-value__icon {
    width: 48px; height: 48px; margin: 0 auto 12px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; color: #fff;
    background: linear-gradient(135deg, var(--p-dark), var(--p-light));
}
.m2g-pub-ab-value strong { display: block; font-size: 0.88rem; font-weight: 900; margin-bottom: 6px; color: var(--text); }
.m2g-pub-ab-value span { font-size: 0.76rem; color: var(--muted); line-height: 1.6; font-weight: 600; }

/* ── Final CTA ── */
.m2g-pub-ab-final {
    position: relative; overflow: hidden;
    padding: clamp(56px, 8vw, 88px) 0;
    background: linear-gradient(135deg, #0B1F33, #00B39F 55%, #2DD4BF);
}
.m2g-pub-ab-final::before {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(circle at 75% 25%, rgba(251,191,36,0.14), transparent 45%);
    pointer-events: none;
}
.m2g-pub-ab-final__box {
    position: relative; z-index: 1; text-align: center; color: #fff;
    padding: clamp(36px, 6vw, 56px); border-radius: 32px;
    background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.14);
    backdrop-filter: blur(16px); max-width: 720px; margin-inline: auto;
}
.m2g-pub-ab-final__box h2 { font-size: clamp(1.75rem, 5vw, 2.5rem); font-weight: 900; margin: 0 0 14px; }
.m2g-pub-ab-final__box p { opacity: 0.9; line-height: 1.8; margin: 0 auto 28px; max-width: 520px; font-weight: 600; }
.m2g-pub-ab-final__actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }

.m2g-pub-ab-view-all { text-align: center; margin-top: 32px; }
</style>
