<style>
/* ═══ math2go contact — white desk ═══ */
body.m2g-contact {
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
body.m2g-contact #m2g-pub-nav,
body.m2g-contact #m2g-pub-nav.m2g-pub-nav--hero,
body.m2g-contact #m2g-pub-nav.is-solid {
  position: fixed !important;
  top: 0; left: 0; right: 0;
  z-index: 1000;
  background: #fff !important;
  border-bottom: 1px solid var(--line) !important;
  box-shadow: none !important;
}
body.m2g-contact #m2g-pub-nav .m2g-pub-nav__links a,
body.m2g-contact #m2g-pub-nav .m2g-pub-nav__login,
body.m2g-contact #m2g-pub-nav .m2g-pub-nav__burger,
body.m2g-contact #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__links a,
body.m2g-contact #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__login,
body.m2g-contact #m2g-pub-nav.m2g-pub-nav--hero .m2g-pub-nav__burger {
  color: var(--ink) !important;
}
body.m2g-contact #m2g-pub-nav .m2g-pub-nav__links a.is-active { color: var(--ink) !important; }
body.m2g-contact #m2g-pub-nav .m2g-pub-lang__opt { color: var(--muted) !important; }
body.m2g-contact #m2g-pub-nav .m2g-pub-lang__opt.is-active {
  background: var(--ink) !important; color: #fff !important;
}

.m2g-pub-contact-page {
  padding-top: calc(72px + env(safe-area-inset-top, 0px));
  background: #fff;
  color: var(--ink);
}
@media (max-width: 991px) {
  .m2g-pub-contact-page { padding-top: calc(64px + env(safe-area-inset-top, 0px)); }
}

.m2g-pub-btn--purple {
  background: var(--ink); color: #fff; box-shadow: none;
}
.m2g-pub-btn--purple:hover { background: #3A1A6E; transform: translateY(-1px); }
.m2g-pub-btn--wa {
  background: #25D366; color: #fff; box-shadow: none;
}
.m2g-pub-btn--wa:hover { background: #1EBE57; transform: translateY(-1px); }
.m2g-pub-btn--outline-purple {
  background: #fff; color: var(--ink);
  border: 1.5px solid var(--line); box-shadow: none;
}
.m2g-pub-btn--outline-purple:hover { border-color: var(--ink); }
.m2g-pub-btn--ghost-light {
  background: transparent; color: #fff;
  border: 1.5px solid rgba(255,255,255,.35);
}

body.m2g-contact .m2g-pub-section { background: #fff; }
body.m2g-contact .m2g-pub-section--soft { background: var(--soft) !important; }
.m2g-pub-head--center { text-align: center; }
body.m2g-contact .m2g-pub-head__eyebrow { color: var(--teal); }
body.m2g-contact .m2g-pub-head__title .hl { color: var(--teal); }
.m2g-pub-head__sub {
  color: var(--muted); font-size: .92rem; line-height: 1.75;
  max-width: 560px; margin: 8px auto 0; font-weight: 600;
}

/* Masthead */
.m2g-pub-ct-hero {
  position: relative; overflow: hidden;
  padding: clamp(28px, 4vw, 44px) 0 24px;
  background: #fff;
  border-bottom: 1px solid var(--line);
}
.m2g-pub-ct-hero__grid {
  display: grid; gap: 28px; align-items: end;
}
@media (min-width: 992px) {
  .m2g-pub-ct-hero__grid { grid-template-columns: 1.15fr .85fr; gap: 40px; }
}
.m2g-pub-ct-hero__brand {
  font-family: var(--font-thmanyah-display), var(--font);
  font-size: clamp(2.2rem, 5vw, 3.2rem);
  font-weight: 800; line-height: .95; letter-spacing: -.03em;
  color: var(--ink); margin: 0 0 10px;
}
.m2g-pub-ct-hero__brand span { color: var(--go); }
.m2g-pub-ct-hero__content { text-align: start; position: relative; z-index: 1; }
.m2g-pub-ct-hero__eyebrow {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 6px 12px; border-radius: 999px; margin-bottom: 12px;
  background: #EEF8FF; border: 1px solid #D7EEF9;
  font-size: .75rem; font-weight: 800; color: #0B6E99;
}
.m2g-pub-ct-hero__title {
  font-size: clamp(1.35rem, 3vw, 1.9rem); font-weight: 800;
  color: var(--ink); line-height: 1.35; margin: 0 0 10px;
}
.m2g-pub-ct-hero__title .hl { color: var(--teal); }
.m2g-pub-ct-hero__sub {
  color: var(--muted); line-height: 1.75; margin: 0 0 18px;
  font-weight: 600; font-size: .95rem; max-width: 36rem;
}
.m2g-pub-ct-hero__actions {
  display: flex; flex-wrap: wrap; gap: 10px; justify-content: flex-start;
}
.m2g-pub-ct-hero__trust {
  display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px;
}
.m2g-pub-ct-hero__trust span {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 7px 12px; border-radius: 999px;
  font-size: .72rem; font-weight: 800;
  background: var(--soft); border: 1px solid var(--line); color: var(--ink);
}
.m2g-pub-ct-hero__trust i { color: var(--teal); }

.m2g-pub-ct-hero__visual { display: none; }
@media (min-width: 992px) {
  .m2g-pub-ct-hero__visual {
    display: grid;
    gap: 10px;
  }
}
.m2g-ct-aside-card {
  padding: 16px 18px;
  border-radius: 14px;
  border: 1px solid var(--line);
  background: var(--soft);
}
.m2g-ct-aside-card strong {
  display: block; font-size: .88rem; font-weight: 900; color: var(--ink); margin-bottom: 4px;
}
.m2g-ct-aside-card p {
  margin: 0; font-size: .78rem; color: var(--muted); line-height: 1.6; font-weight: 600;
}
.m2g-ct-aside-card--go { border-inline-start: 4px solid var(--go); }
.m2g-ct-aside-card--live { border-inline-start: 4px solid var(--live); }
.m2g-ct-aside-card--gold { border-inline-start: 4px solid var(--gold); }

.m2g-pub-ct-scope {
  display: flex; align-items: flex-start; gap: 12px;
  max-width: 720px; margin: 0 0 20px;
  padding: 12px 14px; border-radius: 12px;
  background: #FFF8E1; border: 1px solid #F5E6A8;
  color: #8A6A00; font-size: .86rem; line-height: 1.75; font-weight: 700;
}
.m2g-pub-ct-scope i { color: #C9A227; margin-top: 3px; flex-shrink: 0; }
.m2g-pub-ct-channels-empty {
  max-width: 640px; margin: 0 0 16px;
  font-size: .82rem; line-height: 1.7; font-weight: 700; color: var(--muted);
}
.m2g-pub-ct-official-email {
  display: flex; align-items: center; gap: 10px;
  max-width: 640px; margin: 0 0 16px;
  padding: 12px 14px; border-radius: 12px;
  background: #EEF8FF; border: 1px solid #D7EEF9;
  color: var(--ink); font-size: .84rem; font-weight: 700;
}
.m2g-pub-ct-official-email strong { color: var(--teal); }
.m2g-pub-ct-location__row--note span { color: var(--muted); font-size: .84rem; }
.m2g-pub-ct-location__hint {
  display: block; margin-top: 4px; font-size: .75rem; font-weight: 600;
  color: var(--muted); line-height: 1.5;
}

/* Channels */
.m2g-pub-ct-channels {
  display: grid; gap: 12px;
  grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 768px) { .m2g-pub-ct-channels { grid-template-columns: repeat(3, 1fr); } }
.m2g-pub-ct-channel {
  display: flex; flex-direction: column; padding: 18px 16px; border-radius: 16px;
  background: #fff; border: 1px solid var(--line);
  box-shadow: none; backdrop-filter: none;
  transition: border-color .2s, transform .2s;
  text-decoration: none !important; color: inherit; height: 100%;
}
.m2g-pub-ct-channel:hover {
  transform: translateY(-2px);
  border-color: #D1D5DB;
  box-shadow: 0 12px 28px -22px rgba(15,23,42,.3);
}
.m2g-pub-ct-channel.is-disabled { opacity: .55; pointer-events: none; }
.m2g-pub-ct-channel__icon {
  width: 42px; height: 42px; border-radius: 12px; margin-bottom: 12px;
  display: flex; align-items: center; justify-content: center; font-size: 1rem; color: #fff;
}
.m2g-pub-ct-channel__icon--phone { background: #D97706; }
.m2g-pub-ct-channel__icon--wa { background: #25D366; }
.m2g-pub-ct-channel__icon--email { background: var(--ink); }
.m2g-pub-ct-channel__icon--chat { background: var(--go); }
.m2g-pub-ct-channel__icon--social { background: var(--live); }
.m2g-pub-ct-channel__icon--help { background: var(--teal); }
.m2g-pub-ct-channel strong {
  font-size: .92rem; font-weight: 900; margin-bottom: 6px; color: var(--ink); display: block;
}
.m2g-pub-ct-channel p {
  font-size: .78rem; color: var(--muted); line-height: 1.6; margin: 0 0 12px; flex: 1; font-weight: 600;
}
.m2g-pub-ct-channel__info {
  font-size: .82rem; font-weight: 800; color: var(--teal); margin-bottom: 12px; word-break: break-all;
}
.m2g-pub-ct-channel__btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 6px;
  padding: 10px 14px; border-radius: 10px; font-size: .78rem; font-weight: 800;
  background: var(--soft); color: var(--ink); border: 1px solid var(--line);
  cursor: pointer; font-family: inherit; margin-top: auto; width: 100%;
  text-decoration: none !important;
}
.m2g-pub-ct-channel:hover .m2g-pub-ct-channel__btn { background: #fff; border-color: var(--ink); }
.m2g-pub-ct-socials { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }
.m2g-pub-ct-socials a {
  width: 36px; height: 36px; border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  background: var(--soft); color: var(--ink); font-size: .85rem;
  text-decoration: none !important; border: 1px solid var(--line);
}
.m2g-pub-ct-socials a:hover { border-color: var(--ink); }

/* Form desk */
.m2g-pub-ct-form-wrap {
  display: grid; gap: 24px;
}
@media (min-width: 992px) {
  .m2g-pub-ct-form-wrap { grid-template-columns: .9fr 1.1fr; gap: 28px; align-items: start; }
}
.m2g-pub-ct-categories { display: grid; gap: 8px; grid-template-columns: repeat(2, 1fr); }
@media (min-width: 640px) { .m2g-pub-ct-categories { grid-template-columns: repeat(3, 1fr); } }
.m2g-pub-ct-cat {
  padding: 14px 12px; border-radius: 12px; text-align: center; cursor: pointer;
  background: #fff; border: 1.5px solid var(--line);
  transition: border-color .15s, background .15s;
  font-family: inherit;
}
.m2g-pub-ct-cat:hover { border-color: #D1D5DB; }
.m2g-pub-ct-cat.is-active {
  border-color: var(--teal); background: #ECFDF5;
  box-shadow: 0 0 0 1px var(--teal);
}
.m2g-pub-ct-cat i { display: block; font-size: 1rem; color: var(--teal); margin-bottom: 6px; }
.m2g-pub-ct-cat span { font-size: .74rem; font-weight: 800; color: var(--ink); }

.m2g-pub-ct-form-card {
  padding: clamp(20px, 3vw, 28px); border-radius: 16px;
  background: #fff; border: 1px solid var(--line);
  box-shadow: none;
}
.m2g-pub-ct-alert {
  display: flex; align-items: center; gap: 12px;
  padding: 12px 14px; border-radius: 12px; margin-bottom: 20px;
  background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46;
  font-size: .88rem; font-weight: 700;
}

.m2g-pub-ct-field { position: relative; margin-bottom: 16px; }
.m2g-pub-ct-field input,
.m2g-pub-ct-field textarea {
  width: 100%; padding: 20px 14px 10px; border-radius: 12px;
  border: 1px solid var(--line); background: #fff;
  font-family: inherit; font-size: .92rem; font-weight: 600; color: var(--ink);
  transition: border-color .15s, box-shadow .15s;
  outline: none;
}
.m2g-pub-ct-field textarea { min-height: 130px; resize: vertical; padding-top: 24px; }
.m2g-pub-ct-field input:focus,
.m2g-pub-ct-field textarea:focus {
  border-color: var(--teal);
  box-shadow: 0 0 0 3px rgba(15,118,110,.12);
  background: #fff;
}
.m2g-pub-ct-field input.is-error,
.m2g-pub-ct-field textarea.is-error { border-color: #EF4444; }
.m2g-pub-ct-field label {
  position: absolute; top: 14px; inset-inline-end: 14px;
  font-size: .86rem; font-weight: 700; color: var(--muted);
  pointer-events: none; transition: all .2s;
}
html[dir="ltr"] .m2g-pub-ct-field label { inset-inline-end: auto; inset-inline-start: 14px; }
.m2g-pub-ct-field input:focus + label,
.m2g-pub-ct-field input:not(:placeholder-shown) + label,
.m2g-pub-ct-field textarea:focus + label,
.m2g-pub-ct-field textarea:not(:placeholder-shown) + label {
  top: 6px; font-size: .68rem; color: var(--teal); font-weight: 800;
}
.m2g-pub-ct-field__err { font-size: .75rem; color: #EF4444; font-weight: 700; margin-top: 6px; }
.m2g-pub-ct-form-row { display: grid; gap: 0; }
@media (min-width: 640px) { .m2g-pub-ct-form-row { grid-template-columns: 1fr 1fr; gap: 14px; } }
.m2g-pub-ct-form-row .m2g-pub-ct-field { margin-bottom: 16px; }
.m2g-pub-ct-submit {
  width: 100%; padding: 14px 24px; margin-top: 4px;
  font-size: .95rem; min-height: 48px; border-radius: 12px;
}

/* Response */
.m2g-pub-ct-response {
  display: grid; gap: 12px;
  grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 992px) { .m2g-pub-ct-response { grid-template-columns: repeat(4, 1fr); } }
.m2g-pub-ct-response__card {
  text-align: start; padding: 18px 16px; border-radius: 14px;
  background: #fff; border: 1px solid var(--line);
  box-shadow: none;
}
.m2g-pub-ct-response__card i { font-size: 1.05rem; color: var(--teal); margin-bottom: 8px; display: block; }
.m2g-pub-ct-response__card strong { display: block; font-size: .76rem; font-weight: 800; color: var(--muted); margin-bottom: 4px; }
.m2g-pub-ct-response__card em { display: block; font-style: normal; font-size: 1rem; font-weight: 900; color: var(--ink); margin-bottom: 6px; }
.m2g-pub-ct-response__card span { font-size: .72rem; color: var(--muted); line-height: 1.55; font-weight: 600; }

/* Location */
.m2g-pub-ct-location { display: grid; gap: 18px; align-items: stretch; }
@media (min-width: 992px) { .m2g-pub-ct-location { grid-template-columns: 1fr 1.2fr; } }
.m2g-pub-ct-location__info {
  padding: 22px; border-radius: 16px;
  background: #fff; border: 1px solid var(--line);
}
.m2g-pub-ct-location__info h3 { font-size: 1.05rem; font-weight: 900; margin: 0 0 14px; color: var(--ink); }
.m2g-pub-ct-location__row {
  display: flex; align-items: flex-start; gap: 12px;
  margin-bottom: 14px; font-size: .88rem; font-weight: 600; color: var(--muted); line-height: 1.65;
}
.m2g-pub-ct-location__row i { color: var(--teal); margin-top: 3px; width: 18px; text-align: center; }
.m2g-pub-ct-location__map {
  border-radius: 16px; overflow: hidden; min-height: 280px;
  border: 1px solid var(--line);
}
.m2g-pub-ct-location__map iframe { width: 100%; height: 100%; min-height: 280px; border: 0; display: block; }

/* Final */
.m2g-pub-ct-final {
  padding: clamp(48px, 7vw, 72px) 0;
  background: var(--ink);
}
.m2g-pub-ct-final__box {
  text-align: start; color: #fff; padding: 0;
  border-radius: 0; background: transparent; border: 0;
  max-width: 640px; margin-inline: 0;
}
.m2g-pub-ct-final__box h2 { font-size: clamp(1.45rem, 3.5vw, 2rem); font-weight: 900; margin: 0 0 12px; }
.m2g-pub-ct-final__box p { opacity: .82; line-height: 1.75; margin: 0 0 20px; font-weight: 600; max-width: 480px; }
.m2g-pub-ct-final__actions { display: flex; flex-wrap: wrap; justify-content: flex-start; gap: 10px; }

body.m2g-contact .m2g-pub-faq-item {
  background: #fff; border: 1px solid var(--line); border-radius: 12px; margin-bottom: 10px; overflow: hidden;
}

@media (max-width: 639px) {
  .m2g-pub-ct-hero__actions .m2g-pub-btn { flex: 1; justify-content: center; }
  .m2g-pub-ct-channels { grid-template-columns: 1fr; }
  .m2g-pub-ct-response { grid-template-columns: 1fr; }
}
</style>
