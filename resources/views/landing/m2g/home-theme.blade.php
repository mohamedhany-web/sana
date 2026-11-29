{{-- math2go homepage system — isolated from legacy math2go marketing chrome --}}
<style>
body.m2g-home {
  --ink: #2A1050;
  --ink-soft: #4A2A72;
  --paper: #FFFFFF;
  --line: #E8E8EE;
  --muted: #6B5B80;
  --go: #3EC4FF;
  --live: #EF5DA8;
  --gold: #FFD233;
  --purple: #6B2D9B;
  --font: var(--font-thmanyah-sans);
  --font-brand: var(--font-thmanyah-display);
  --font-display: var(--font-thmanyah-display);
  --shadow: 0 20px 50px -28px rgba(42, 16, 80, 0.28);
  --max: 1120px;
  margin: 0;
  background: var(--paper) !important;
  color: var(--ink) !important;
  font-family: var(--font) !important;
  font-synthesis: none;
  -webkit-font-smoothing: auto;
  -moz-osx-font-smoothing: auto;
  text-rendering: optimizeLegibility;
  letter-spacing: 0;
}
body.m2g-home .m2g-pub-reveal { opacity: 1 !important; transform: none !important; }
body.m2g-home #m2g-pub-nav,
body.m2g-home #m2g-pub-nav.m2g-pub-nav--hero,
body.m2g-home #m2g-pub-nav.is-solid {
  position: fixed !important;
  top: 0; left: 0; right: 0;
  background: #FFFFFF !important;
  border-bottom: 1px solid var(--line) !important;
  box-shadow: none !important;
}
body.m2g-home #m2g-pub-nav .m2g-pub-nav__logo-img--header {
  height: 44px !important;
  max-width: min(180px, 46vw);
}
body.m2g-home #m2g-pub-nav .m2g-pub-nav__links a,
body.m2g-home #m2g-pub-nav .m2g-pub-nav__login,
body.m2g-home #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__links a,
body.m2g-home #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__login {
  color: var(--ink) !important;
}
body.m2g-home #m2g-pub-nav .m2g-pub-nav__links a.is-active {
  background: var(--ink) !important;
  color: #fff !important;
  border-radius: 999px;
}
body.m2g-home #m2g-pub-nav .m2g-pub-nav__links a.is-active::after { display: none !important; }
body.m2g-home #m2g-pub-nav .m2g-pub-nav__signup {
  background: var(--go) !important;
  color: #fff !important;
  box-shadow: none !important;
}
body.m2g-home #m2g-pub-nav .m2g-pub-lang__opt { color: var(--ink-soft) !important; }
body.m2g-home #m2g-pub-nav .m2g-pub-lang__opt.is-active {
  background: var(--ink) !important; color: #fff !important;
}
body.m2g-home #m2g-pub-scroll-progress {
  background: linear-gradient(90deg, var(--purple), var(--go), var(--live)) !important;
}

.m2g-wrap { width: min(100% - 2rem, var(--max)); margin-inline: auto; }
.m2g-sec { padding: clamp(48px, 7vw, 80px) 0; }
.m2g-sec--white { background: #fff; border-block: 1px solid var(--line); }
.m2g-sec__head { max-width: 36rem; margin-bottom: 24px; }
.m2g-sec__head h2 {
  margin: 0 0 8px;
  font-size: clamp(1.4rem, 3vw, 1.85rem);
  font-weight: 700;
  color: var(--ink);
}
.m2g-sec__head p { margin: 0; color: var(--muted); line-height: 1.65; }
.m2g-sec__row {
  display: flex; align-items: end; justify-content: space-between;
  gap: 16px; margin-bottom: 24px; flex-wrap: wrap;
}
.m2g-sec__row .m2g-sec__head { margin-bottom: 0; }
.m2g-link {
  font-weight: 700; color: var(--ink); font-size: .95rem;
  display: inline-flex; align-items: center; gap: 6px;
}
.m2g-btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  padding: 12px 20px; border-radius: 999px; font-weight: 700; font-size: .92rem;
  border: none; text-decoration: none; cursor: pointer;
  transition: transform .15s, background .15s;
}
.m2g-btn:hover { transform: translateY(-1px); }
.m2g-btn--ink { background: var(--ink); color: #fff; }
.m2g-btn--lime { background: var(--go); color: #fff; }
.m2g-btn--live { background: var(--live); color: #fff; }
.m2g-btn--ghost {
  background: transparent; color: var(--ink);
  border: 1.5px solid var(--line);
}

/* Hero — taller banner + search + path chooser */
.m2g-hero {
  position: relative;
  overflow: hidden;
  min-height: min(88vh, 820px);
  display: flex;
  align-items: center;
  padding: 128px 0 72px;
  background: #FFFFFF;
}
.m2g-hero__glow { display: none; }
@keyframes m2g-float {
  0%, 100% { transform: translateY(0) scale(1); }
  50% { transform: translateY(-18px) scale(1.04); }
}
.m2g-hero__inner {
  position: relative; z-index: 1;
  width: min(100% - 2rem, var(--max));
  margin-inline: auto;
  display: grid; gap: 36px; align-items: center;
}
@media (min-width: 960px) {
  .m2g-hero__inner { grid-template-columns: 1fr 1.05fr; gap: 48px; }
}
@media (max-width: 640px) {
  .m2g-hero { min-height: auto; padding: 112px 0 56px; }
}
.m2g-hero__brand-mark {
  margin: 0 0 16px;
  max-width: min(320px, 100%);
}
.m2g-hero__brand-mark img {
  width: 100%; height: auto; display: block;
  filter: drop-shadow(0 12px 28px rgba(42, 16, 80, 0.18));
}
.m2g-hero__title {
  margin: 0 0 12px;
  font-size: clamp(1.45rem, 3vw, 2.05rem);
  font-weight: 700; color: var(--ink); line-height: 1.3;
}
.m2g-hero__lead {
  margin: 0 0 22px; max-width: 30rem;
  color: var(--muted); line-height: 1.7; font-size: 1.02rem;
}

/* Home search */
.m2g-search { display: grid; gap: 10px; max-width: 34rem; }
.m2g-search__modes {
  display: inline-flex; gap: 4px; padding: 4px;
  background: rgba(255,255,255,.8); border: 1px solid var(--line);
  border-radius: 999px; width: fit-content;
}
.m2g-search__mode {
  appearance: none; border: 0; background: transparent; cursor: pointer;
  font: inherit; font-weight: 700; font-size: .82rem; color: var(--muted);
  padding: 8px 14px; border-radius: 999px;
  display: inline-flex; align-items: center; gap: 7px;
  transition: background .2s, color .2s, transform .2s;
}
.m2g-search__mode:hover { color: var(--ink); }
.m2g-search__mode.is-active {
  background: var(--purple); color: #fff;
}
.m2g-search__row {
  display: grid; grid-template-columns: 1fr auto; gap: 8px;
  padding: 8px; border-radius: 18px;
  background: #fff; border: 1px solid var(--line);
  box-shadow: var(--shadow);
  transition: border-color .2s, box-shadow .2s, transform .2s;
}
.m2g-search__row:focus-within {
  border-color: rgba(17,24,39,.35);
  box-shadow: 0 24px 50px -28px rgba(17, 24, 39, 0.35);
  transform: translateY(-1px);
}
.m2g-search__field {
  display: flex; align-items: center; gap: 10px;
  padding: 0 12px; min-width: 0;
}
.m2g-search__field i { color: var(--muted); flex-shrink: 0; }
.m2g-search__field input {
  width: 100%; border: 0; outline: none; background: transparent;
  font: inherit; font-size: .95rem; color: var(--ink); min-width: 0;
  padding: 10px 0;
}
.m2g-search__field input::placeholder { color: #9CA3AF; }
.m2g-search__submit {
  appearance: none; border: 0; cursor: pointer;
  background: var(--go); color: #fff;
  font: inherit; font-weight: 800; font-size: .9rem;
  padding: 12px 18px; border-radius: 12px;
  display: inline-flex; align-items: center; gap: 8px;
  transition: transform .15s, filter .15s;
}
.m2g-search__submit:hover { transform: translateY(-1px); filter: brightness(.97); }
@media (max-width: 520px) {
  .m2g-search__row { grid-template-columns: 1fr; }
  .m2g-search__submit { justify-content: center; width: 100%; }
}

.m2g-chooser {
  display: grid; gap: 10px;
  padding: 10px; border-radius: 24px;
  background: rgba(255,255,255,.72);
  border: 1px solid var(--line);
  box-shadow: var(--shadow);
  backdrop-filter: blur(10px);
}
.m2g-chooser__item {
  display: grid;
  grid-template-columns: auto 1fr auto;
  gap: 14px; align-items: center;
  padding: 18px 16px;
  border-radius: 18px;
  text-decoration: none !important;
  color: inherit;
  border: 1px solid transparent;
  transition: background .2s, border-color .2s, transform .25s cubic-bezier(.22,1,.36,1), box-shadow .25s;
}
.m2g-chooser__item:hover {
  transform: translateY(-3px);
  border-color: var(--line);
  box-shadow: 0 16px 32px -24px rgba(17,24,39,.35);
}
.m2g-chooser__item--rec:hover { background: #E8F8FF; }
.m2g-chooser__item--live:hover { background: #FDE8F3; }
.m2g-chooser__icon {
  width: 48px; height: 48px; border-radius: 14px;
  display: grid; place-items: center; font-size: 1rem; flex-shrink: 0;
}
.m2g-chooser__item--rec .m2g-chooser__icon {
  background: var(--purple); color: #fff;
}
.m2g-chooser__item--live .m2g-chooser__icon {
  background: var(--live); color: #fff;
}
.m2g-chooser__text { display: grid; gap: 4px; min-width: 0; }
.m2g-chooser__label {
  font-weight: 800; font-size: 1.05rem; color: var(--ink);
}
.m2g-chooser__desc {
  color: var(--muted); font-size: .88rem; line-height: 1.5;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.m2g-chooser__chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 4px; }
.m2g-chooser__chips span {
  font-size: .72rem; font-weight: 700; color: var(--ink-soft);
  background: var(--paper); border: 1px solid var(--line);
  padding: 4px 9px; border-radius: 999px;
}
.m2g-chooser__cta {
  display: inline-flex; align-items: center; gap: 6px;
  font-weight: 800; font-size: .88rem; white-space: nowrap;
  padding: 10px 14px; border-radius: 999px;
}
.m2g-chooser__item--rec .m2g-chooser__cta {
  background: var(--go); color: #fff;
}
.m2g-chooser__item--live .m2g-chooser__cta {
  background: var(--live); color: #fff;
}
@media (max-width: 640px) {
  .m2g-chooser__item {
    grid-template-columns: auto 1fr;
    grid-template-areas:
      "icon text"
      "cta cta";
  }
  .m2g-chooser__icon { grid-area: icon; }
  .m2g-chooser__text { grid-area: text; }
  .m2g-chooser__cta { grid-area: cta; justify-content: center; width: 100%; }
}

/* How */
.m2g-steps { display: grid; gap: 12px; }
@media (min-width: 768px) { .m2g-steps { grid-template-columns: repeat(3, 1fr); } }
.m2g-step {
  padding: 22px; border-radius: 20px; background: #fff; border: 1px solid var(--line);
}
.m2g-step__n {
  font-family: var(--font-brand); font-weight: 800; font-size: 1.25rem;
  color: var(--live); letter-spacing: -0.03em; margin-bottom: 10px;
}
.m2g-step h3 { margin: 0 0 6px; font-size: 1.05rem; color: var(--ink); }
.m2g-step p { margin: 0; color: var(--muted); font-size: .92rem; line-height: 1.6; }

/* Rails */
.m2g-rail {
  display: grid; grid-auto-flow: column; grid-auto-columns: minmax(230px, 270px);
  gap: 14px; overflow-x: auto; padding-bottom: 6px;
  scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch;
}
.m2g-rail > * { scroll-snap-align: start; }
.m2g-card {
  background: #fff; border: 1px solid var(--line); border-radius: 20px; overflow: hidden;
  text-decoration: none; color: inherit; display: flex; flex-direction: column;
  min-height: 100%; transition: box-shadow .2s, transform .2s;
}
.m2g-card:hover { box-shadow: var(--shadow); transform: translateY(-2px); }
.m2g-card__media {
  aspect-ratio: 16/10; background: #111827; position: relative;
}
.m2g-card__media--live { background: linear-gradient(145deg, #F07AB8, #C93A86); }
.m2g-card__tag {
  position: absolute; top: 10px; inset-inline-start: 10px;
  padding: 5px 10px; border-radius: 999px; font-size: .72rem; font-weight: 800;
}
.m2g-card__tag--rec { background: var(--go); color: #fff; }
.m2g-card__tag--live { background: #fff; color: var(--live); }
.m2g-card__body { padding: 14px 16px 16px; }
.m2g-card__body h3 { margin: 0 0 4px; font-size: 1rem; color: var(--ink); }
.m2g-card__body p { margin: 0; font-size: .85rem; color: var(--muted); }

.m2g-teacher {
  text-align: center; padding: 20px 14px; background: #fff;
  border: 1px solid var(--line); border-radius: 20px; text-decoration: none; color: inherit;
  transition: box-shadow .2s, transform .2s;
}
.m2g-teacher:hover { box-shadow: var(--shadow); transform: translateY(-2px); }
.m2g-teacher__av {
  width: 68px; height: 68px; border-radius: 50%; margin: 0 auto 12px;
  background: linear-gradient(135deg, #6B2D9B, #3EC4FF); color: #fff;
  display: grid; place-items: center; font-weight: 800; font-size: 1.2rem;
  overflow: hidden;
}
.m2g-teacher__av img { width: 100%; height: 100%; object-fit: cover; }
.m2g-teacher h3 { margin: 0 0 4px; font-size: 1rem; color: var(--ink); }
.m2g-teacher p { margin: 0; font-size: .82rem; color: var(--muted); }

.m2g-empty {
  padding: 28px; border: 1px dashed var(--line); border-radius: 20px;
  background: #fff; text-align: center; color: var(--muted);
}
.m2g-empty strong { display: block; color: var(--ink); margin-bottom: 6px; }

/* Final CTA */
.m2g-final {
  text-align: center; padding: clamp(40px, 6vw, 64px) 24px;
  border-radius: 24px; background: var(--ink); color: #fff;
}
.m2g-final h2 { margin: 0 0 8px; color: #fff; font-size: clamp(1.4rem, 3vw, 1.9rem); }
.m2g-final p { margin: 0 0 22px; color: rgba(255,255,255,.72); }
.m2g-final__actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }

/* Testimonials carousel */
.m2g-tcar {
  --m2g-tcar-gap: 16px;
  position: relative;
  display: grid;
  grid-template-columns: auto 1fr auto;
  gap: 10px;
  align-items: center;
}
.m2g-tcar__viewport {
  overflow: hidden;
  mask-image: linear-gradient(90deg, transparent, #000 4%, #000 96%, transparent);
  -webkit-mask-image: linear-gradient(90deg, transparent, #000 4%, #000 96%, transparent);
  padding-block: 8px;
}
.m2g-tcar__track {
  display: flex;
  gap: var(--m2g-tcar-gap);
  width: max-content;
  will-change: transform;
  animation: m2g-tcar-marquee 48s linear infinite;
}
.m2g-tcar.is-paused .m2g-tcar__track,
.m2g-tcar:hover .m2g-tcar__track {
  animation-play-state: paused;
}
html[dir="rtl"] .m2g-tcar__track { animation-name: m2g-tcar-marquee-rtl; }
@keyframes m2g-tcar-marquee {
  from { transform: translate3d(0, 0, 0); }
  to { transform: translate3d(-50%, 0, 0); }
}
@keyframes m2g-tcar-marquee-rtl {
  from { transform: translate3d(0, 0, 0); }
  to { transform: translate3d(50%, 0, 0); }
}
.m2g-tcar__nav {
  width: 44px; height: 44px; border-radius: 50%;
  border: 1px solid var(--line); background: #fff; color: var(--ink);
  display: grid; place-items: center; cursor: pointer;
  box-shadow: var(--shadow); transition: transform .2s, background .2s, color .2s;
}
.m2g-tcar__nav:hover { background: var(--purple); color: #fff; transform: scale(1.05); }
.m2g-tcard {
  width: min(86vw, 320px);
  flex: 0 0 auto;
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 22px;
  padding: 18px;
  display: flex;
  flex-direction: column;
  gap: 12px;
  min-height: 100%;
  box-shadow: 0 16px 36px -28px rgba(42, 16, 80, 0.35);
  transition: transform .25s cubic-bezier(.22,1,.36,1), box-shadow .25s;
}
.m2g-tcard:hover { transform: translateY(-4px); box-shadow: 0 24px 44px -24px rgba(42, 16, 80, 0.4); }
.m2g-tcard.is-featured {
  background: linear-gradient(160deg, #2A1050, #6B2D9B);
  border-color: transparent;
  color: #fff;
}
.m2g-tcard.is-featured .m2g-tcard__body,
.m2g-tcard.is-featured .m2g-tcard__who span { color: rgba(255,255,255,.82); }
.m2g-tcard.is-featured .m2g-tcard__who strong { color: #fff; }
.m2g-tcard__media {
  aspect-ratio: 4 / 3;
  border-radius: 16px;
  overflow: hidden;
  background: #F4F4F6;
}
.m2g-tcard__media img {
  width: 100%; height: 100%; object-fit: cover; display: block;
}
.m2g-tcard__quote {
  width: 42px; height: 42px; border-radius: 14px;
  display: grid; place-items: center;
  background: rgba(62, 196, 255, 0.14); color: var(--go); font-size: 1rem;
}
.m2g-tcard.is-featured .m2g-tcard__quote {
  background: rgba(255,255,255,.12); color: var(--gold);
}
.m2g-tcard__body {
  margin: 0; flex: 1;
  color: var(--muted); line-height: 1.75; font-size: .95rem;
}
.m2g-tcard__foot {
  display: grid;
  grid-template-columns: auto 1fr auto;
  gap: 10px; align-items: center;
  padding-top: 10px; border-top: 1px solid var(--line);
}
.m2g-tcard.is-featured .m2g-tcard__foot { border-top-color: rgba(255,255,255,.14); }
.m2g-tcard__avatar {
  width: 40px; height: 40px; border-radius: 50%;
  display: grid; place-items: center;
  background: linear-gradient(135deg, #6B2D9B, #3EC4FF);
  color: #fff; font-weight: 800;
}
.m2g-tcard__who { min-width: 0; display: grid; gap: 2px; }
.m2g-tcard__who strong {
  font-size: .92rem; color: var(--ink);
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.m2g-tcard__who span {
  font-size: .78rem; color: var(--muted);
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.m2g-tcard__stars { color: #FFD233; font-size: .72rem; display: flex; gap: 2px; }
@media (max-width: 720px) {
  .m2g-tcar { grid-template-columns: 1fr; }
  .m2g-tcar__nav { display: none; }
  .m2g-tcar__viewport { mask-image: none; -webkit-mask-image: none; }
}
@media (prefers-reduced-motion: reduce) {
  .m2g-tcar__track { animation: none !important; }
}

body.m2g-home .m2g-pub-foot-m { background: #1A0B2E !important; }
body.m2g-home .m2g-pub-foot-m__logo img {
  height: 48px; max-width: 170px; width: auto; object-fit: contain;
}

/* Page-wide motion */
.m2g-js .m2g-anim {
  opacity: 0;
  transform: translateY(18px);
  transition: opacity .7s cubic-bezier(.22,1,.36,1), transform .7s cubic-bezier(.22,1,.36,1);
  transition-delay: calc(var(--d, 0) * 90ms);
}
.m2g-anim.is-in { opacity: 1; transform: none; }
.m2g-js .m2g-anim--up { transform: translateY(22px); }
.m2g-js .m2g-anim--left { transform: translateX(18px); }
.m2g-js .m2g-anim--scale { transform: translateY(12px) scale(.97); }

.m2g-js .m2g-reveal {
  opacity: 0;
  transform: translateY(28px);
  transition: opacity .75s cubic-bezier(.22,1,.36,1), transform .75s cubic-bezier(.22,1,.36,1);
}
.m2g-reveal.is-in { opacity: 1; transform: none; }
.m2g-reveal-stagger > *:nth-child(1) { transition-delay: 0ms; }
.m2g-reveal-stagger > *:nth-child(2) { transition-delay: 80ms; }
.m2g-reveal-stagger > *:nth-child(3) { transition-delay: 160ms; }
.m2g-reveal-stagger > *:nth-child(4) { transition-delay: 240ms; }
.m2g-reveal-stagger > *:nth-child(5) { transition-delay: 320ms; }
.m2g-reveal-stagger > *:nth-child(6) { transition-delay: 400ms; }
.m2g-reveal-stagger > *:nth-child(7) { transition-delay: 480ms; }
.m2g-reveal-stagger > *:nth-child(8) { transition-delay: 560ms; }
.m2g-js .m2g-reveal-stagger > .m2g-reveal { opacity: 0; transform: translateY(24px); }
.m2g-reveal-stagger.is-in > .m2g-reveal,
.m2g-reveal-stagger > .m2g-reveal.is-in { opacity: 1; transform: none; }

.m2g-step,
.m2g-card,
.m2g-teacher,
.m2g-faq details {
  transition: box-shadow .25s, transform .3s cubic-bezier(.22,1,.36,1), border-color .2s, background .2s;
}
.m2g-step:hover { transform: translateY(-4px); box-shadow: var(--shadow); }
.m2g-card:hover { transform: translateY(-5px); }
.m2g-teacher:hover { transform: translateY(-5px); }
.m2g-faq details[open] { border-color: rgba(255,90,54,.35); }
.m2g-final {
  transition: transform .4s cubic-bezier(.22,1,.36,1), box-shadow .4s;
}
.m2g-final.is-in { animation: m2g-pop .7s cubic-bezier(.22,1,.36,1) both; }
@keyframes m2g-pop {
  from { opacity: 0; transform: translateY(24px) scale(.98); }
  to { opacity: 1; transform: none; }
}

@media (prefers-reduced-motion: reduce) {
  .m2g-hero__glow,
  .m2g-anim,
  .m2g-reveal,
  .m2g-final.is-in {
    animation: none !important;
    transition: none !important;
    opacity: 1 !important;
    transform: none !important;
  }
}
</style>
