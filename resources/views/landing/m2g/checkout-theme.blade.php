<style>
/* ═══ math2go checkout — white Thmanyah ═══ */
body.m2g-checkout {
  --ink: #2A1050;
  --go: #3EC4FF;
  --live: #EF5DA8;
  --gold: #FFD233;
  --teal: #0F766E;
  --line: #E8E8EE;
  --muted: #6B5B80;
  --soft: #F7F7F9;
  --paper: #FFFFFF;
  background: #fff !important;
  color: var(--ink);
  font-family: var(--font-thmanyah-sans), "Thmanyah Sans", system-ui, sans-serif !important;
}
body.m2g-checkout #m2g-pub-nav,
body.m2g-checkout #m2g-pub-nav.m2g-pub-nav--hero,
body.m2g-checkout #m2g-pub-nav.is-solid {
  position: fixed !important;
  top: 0; left: 0; right: 0;
  z-index: 1000;
  background: #fff !important;
  border-bottom: 1px solid var(--line) !important;
  box-shadow: none !important;
}
body.m2g-checkout #m2g-pub-nav .m2g-pub-nav__links a,
body.m2g-checkout #m2g-pub-nav .m2g-pub-nav__login,
body.m2g-checkout #m2g-pub-nav .m2g-pub-nav__burger {
  color: var(--ink) !important;
}

.m2g-ck {
  padding-top: calc(72px + env(safe-area-inset-top, 0px));
  min-height: 100vh;
  background:
    radial-gradient(ellipse 50% 40% at 100% 0%, rgba(62,196,255,.08), transparent 55%),
    radial-gradient(ellipse 40% 35% at 0% 20%, rgba(239,93,168,.05), transparent 50%),
    #fff;
}
@media (max-width: 991px) {
  .m2g-ck { padding-top: calc(64px + env(safe-area-inset-top, 0px)); }
}

.m2g-ck__wrap {
  width: min(1120px, calc(100% - 2rem));
  margin-inline: auto;
  padding: clamp(28px, 4vw, 48px) 0 clamp(56px, 7vw, 88px);
}

.m2g-ck__crumb {
  display: flex; flex-wrap: wrap; align-items: center; gap: 8px;
  font-size: .78rem; font-weight: 700; color: var(--muted); margin-bottom: 22px;
}
.m2g-ck__crumb a { color: var(--ink); text-decoration: none !important; }
.m2g-ck__crumb a:hover { color: var(--teal); }
.m2g-ck__crumb i { font-size: 9px; opacity: .45; }

.m2g-ck__head {
  margin-bottom: clamp(28px, 4vw, 40px);
  animation: m2gCkIn .45s cubic-bezier(.16,1,.3,1) both;
}
.m2g-ck__eyebrow {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 6px 12px; border-radius: 999px; margin-bottom: 12px;
  background: #EEF8FF; border: 1px solid #D7EEF9;
  font-size: .74rem; font-weight: 800; color: #0B6E99;
}
.m2g-ck__title {
  font-family: var(--font-thmanyah-display), "Thmanyah Serif Display", serif;
  font-size: clamp(1.75rem, 4vw, 2.45rem);
  font-weight: 800; line-height: 1.2; margin: 0 0 10px;
  letter-spacing: -.02em; color: var(--ink);
}
.m2g-ck__sub {
  margin: 0; max-width: 36rem; color: var(--muted);
  font-size: .95rem; line-height: 1.75; font-weight: 600;
}
.m2g-ck__sub strong { color: var(--ink); }

.m2g-ck__steps {
  display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;
  margin: 22px 0 0;
}
@media (max-width: 640px) {
  .m2g-ck__steps { grid-template-columns: 1fr; }
}
.m2g-ck__step {
  display: flex; align-items: center; gap: 10px;
  padding: 12px 14px; border-radius: 14px;
  border: 1px solid var(--line); background: var(--soft);
}
.m2g-ck__step.is-done { border-color: #BBF7D0; background: #F0FDF4; }
.m2g-ck__step.is-active { border-color: #C7E9F8; background: #F0FBFF; }
.m2g-ck__step-num {
  width: 28px; height: 28px; border-radius: 999px;
  display: grid; place-items: center; flex-shrink: 0;
  font-size: .75rem; font-weight: 900; color: #fff;
  background: #94A3B8;
}
.m2g-ck__step.is-done .m2g-ck__step-num { background: #10B981; }
.m2g-ck__step.is-active .m2g-ck__step-num { background: var(--ink); }
.m2g-ck__step p { margin: 0; font-size: .78rem; font-weight: 800; color: var(--ink); line-height: 1.25; }
.m2g-ck__step span { display: block; font-size: .68rem; font-weight: 600; color: var(--muted); margin-top: 2px; }

.m2g-ck__grid {
  display: grid; gap: 22px;
  grid-template-columns: 1fr;
  align-items: start;
}
@media (max-width: 991px) {
  .m2g-ck__aside { order: -1; }
}
@media (min-width: 992px) {
  .m2g-ck__grid { grid-template-columns: minmax(0, 1.35fr) minmax(300px, .85fr); gap: 28px; }
}

.m2g-ck__panel {
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 22px;
  padding: clamp(20px, 3vw, 28px);
  animation: m2gCkIn .5s cubic-bezier(.16,1,.3,1) .06s both;
}
.m2g-ck__aside {
  animation: m2gCkIn .5s cubic-bezier(.16,1,.3,1) .12s both;
}
@media (min-width: 992px) {
  .m2g-ck__aside { position: sticky; top: 96px; }
}

.m2g-ck__panel-head {
  display: flex; gap: 12px; align-items: flex-start;
  margin-bottom: 22px; padding-bottom: 18px;
  border-bottom: 1px solid var(--line);
}
.m2g-ck__panel-icon {
  width: 44px; height: 44px; border-radius: 14px; flex-shrink: 0;
  display: grid; place-items: center;
  background: #EEF8FF; color: #0B6E99; font-size: 1rem;
}
.m2g-ck__panel-head h2 {
  margin: 0; font-size: 1.15rem; font-weight: 900; color: var(--ink); line-height: 1.3;
}
.m2g-ck__panel-head p {
  margin: 4px 0 0; font-size: .82rem; color: var(--muted); font-weight: 600; line-height: 1.55;
}

.m2g-ck__alert {
  display: flex; gap: 10px; align-items: flex-start;
  padding: 12px 14px; border-radius: 14px; margin-bottom: 16px;
  font-size: .84rem; font-weight: 600; line-height: 1.55;
}
.m2g-ck__alert--info { background: #F0FBFF; border: 1px solid #C7E9F8; color: #0B6E99; }
.m2g-ck__alert--error { background: #FFF1F2; border: 1px solid #FECDD3; color: #BE123C; }
.m2g-ck__alert--success { background: #F0FDF4; border: 1px solid #BBF7D0; color: #047857; }
.m2g-ck__alert i { margin-top: 2px; }

.m2g-ck__field { margin-bottom: 16px; }
.m2g-ck__label {
  display: block; margin-bottom: 8px;
  font-size: .82rem; font-weight: 800; color: var(--ink);
}
.m2g-ck__input,
.m2g-ck__select,
.m2g-ck__textarea {
  width: 100%;
  border: 1.5px solid var(--line);
  background: #fff;
  border-radius: 14px;
  padding: .85rem 1rem;
  font: inherit;
  font-size: .92rem;
  font-weight: 600;
  color: var(--ink);
  transition: border-color .15s, box-shadow .15s;
}
.m2g-ck__textarea { min-height: 96px; resize: vertical; }
.m2g-ck__input:focus,
.m2g-ck__select:focus,
.m2g-ck__textarea:focus {
  outline: none;
  border-color: var(--ink);
  box-shadow: 0 0 0 4px rgba(42,16,80,.08);
}

.m2g-ck__wallets {
  display: grid; gap: 10px;
  grid-template-columns: 1fr;
}
@media (min-width: 640px) {
  .m2g-ck__wallets { grid-template-columns: 1fr 1fr; }
}
.m2g-ck__wallet {
  position: relative;
  display: block;
  border: 1.5px solid var(--line);
  border-radius: 16px;
  padding: 14px 14px 14px 14px;
  background: var(--soft);
  cursor: pointer;
  transition: border-color .18s, background .18s, transform .18s, box-shadow .18s;
}
.m2g-ck__wallet:hover {
  border-color: #C7E9F8;
  background: #F8FCFF;
  transform: translateY(-1px);
}
.m2g-ck__wallet.is-selected {
  border-color: var(--ink);
  background: #fff;
  box-shadow: 0 10px 28px -18px rgba(42,16,80,.35);
}
.m2g-ck__wallet input {
  position: absolute; opacity: 0; pointer-events: none;
}
.m2g-ck__wallet-type {
  font-size: .68rem; font-weight: 800; color: #0B6E99;
  text-transform: uppercase; letter-spacing: .04em; margin: 0 0 4px;
}
.m2g-ck__wallet-name {
  margin: 0; font-size: .92rem; font-weight: 900; color: var(--ink); line-height: 1.3;
}
.m2g-ck__wallet-acc {
  margin: 8px 0 0; font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
  font-size: .95rem; font-weight: 800; color: var(--ink); direction: ltr; text-align: left;
}
.m2g-ck__wallet-meta {
  margin: 6px 0 0; font-size: .74rem; font-weight: 600; color: var(--muted);
}
.m2g-ck__wallet-check {
  position: absolute; top: 12px; inset-inline-end: 12px;
  width: 22px; height: 22px; border-radius: 999px;
  border: 1.5px solid #CBD5E1; background: #fff;
  display: grid; place-items: center; color: transparent; font-size: 10px;
  transition: .15s;
}
.m2g-ck__wallet.is-selected .m2g-ck__wallet-check {
  background: var(--ink); border-color: var(--ink); color: #fff;
}

.m2g-ck__upload {
  position: relative;
  border: 1.5px dashed #C7D2E0;
  border-radius: 16px;
  background: var(--soft);
  padding: 22px 16px;
  text-align: center;
  transition: border-color .15s, background .15s;
}
.m2g-ck__upload:hover,
.m2g-ck__upload.is-drag {
  border-color: var(--ink);
  background: #F8F5FF;
}
.m2g-ck__upload input[type=file] {
  position: absolute; inset: 0; opacity: 0; cursor: pointer;
}
.m2g-ck__upload-icon {
  width: 44px; height: 44px; border-radius: 14px; margin: 0 auto 10px;
  display: grid; place-items: center;
  background: #fff; border: 1px solid var(--line); color: var(--ink);
}
.m2g-ck__upload strong { display: block; font-size: .9rem; color: var(--ink); }
.m2g-ck__upload span { display: block; margin-top: 4px; font-size: .75rem; color: var(--muted); font-weight: 600; }
.m2g-ck__upload-name {
  margin-top: 10px; font-size: .8rem; font-weight: 800; color: var(--teal);
}

.m2g-ck__actions {
  display: flex; flex-wrap: wrap; gap: 10px; margin-top: 8px;
}
.m2g-ck__btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  min-height: 48px; padding: 0 20px; border-radius: 14px;
  font: inherit; font-size: .92rem; font-weight: 800;
  border: none; cursor: pointer; text-decoration: none !important;
  transition: transform .15s, background .15s, opacity .15s;
}
.m2g-ck__btn:disabled { opacity: .55; cursor: not-allowed; }
.m2g-ck__btn--primary {
  flex: 1; background: var(--ink); color: #fff;
}
.m2g-ck__btn--primary:hover:not(:disabled) { background: #3A1A6E; transform: translateY(-1px); }
.m2g-ck__btn--ghost {
  background: #fff; color: var(--ink); border: 1.5px solid var(--line);
}
.m2g-ck__btn--ghost:hover { border-color: var(--ink); background: var(--soft); }
.m2g-ck__btn--soft {
  background: #EEF8FF; color: #0B6E99; border: 1px solid #D7EEF9;
  min-height: 42px; font-size: .82rem;
}
.m2g-ck__hint {
  margin: 16px 0 0; text-align: center;
  font-size: .75rem; font-weight: 600; color: var(--muted);
  display: flex; align-items: center; justify-content: center; gap: 6px;
}

.m2g-ck__summary {
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 22px;
  overflow: hidden;
}
.m2g-ck__summary-top {
  padding: 18px 20px;
  background: var(--ink);
  color: #fff;
}
.m2g-ck__summary-top p { margin: 0; font-size: .72rem; font-weight: 700; opacity: .75; }
.m2g-ck__summary-top h3 {
  margin: 4px 0 0; font-size: 1.05rem; font-weight: 900;
  display: flex; align-items: center; gap: 8px;
}
.m2g-ck__summary-body { padding: 20px; }
.m2g-ck__course {
  display: flex; gap: 12px; align-items: flex-start;
  padding-bottom: 16px; margin-bottom: 16px;
  border-bottom: 1px solid var(--line);
}
.m2g-ck__course-thumb {
  width: 56px; height: 56px; border-radius: 14px; flex-shrink: 0;
  overflow: hidden; background: var(--soft);
  display: grid; place-items: center; color: var(--ink); font-size: 1.2rem;
}
.m2g-ck__course-thumb img { width: 100%; height: 100%; object-fit: cover; }
.m2g-ck__course h4 {
  margin: 0; font-size: .95rem; font-weight: 900; color: var(--ink); line-height: 1.35;
}
.m2g-ck__course p { margin: 4px 0 0; font-size: .78rem; color: var(--muted); font-weight: 600; }

.m2g-ck__price-row {
  display: flex; justify-content: space-between; align-items: center; gap: 10px;
  font-size: .86rem; font-weight: 700; color: var(--muted); margin-bottom: 10px;
}
.m2g-ck__price-row strong { color: var(--ink); font-weight: 900; }
.m2g-ck__price-row--final {
  margin-top: 14px; padding-top: 14px; border-top: 1.5px solid var(--line);
  font-size: .95rem; color: var(--ink); font-weight: 900;
}
.m2g-ck__price-row--final strong {
  font-size: 1.45rem; font-weight: 900; color: var(--ink);
}
.m2g-ck__perks {
  list-style: none; margin: 18px 0 0; padding: 0;
  display: grid; gap: 8px;
}
.m2g-ck__perks li {
  display: flex; align-items: center; gap: 10px;
  font-size: .8rem; font-weight: 700; color: var(--muted);
}
.m2g-ck__perks i {
  width: 24px; height: 24px; border-radius: 8px;
  display: grid; place-items: center; flex-shrink: 0;
  background: #ECFDF5; color: #059669; font-size: 10px;
}

.m2g-ck__discount {
  margin-bottom: 18px;
  padding: 16px;
  border-radius: 16px;
  border: 1px solid var(--line);
  background: var(--soft);
}
.m2g-ck__discount h3 {
  margin: 0 0 6px; font-size: .95rem; font-weight: 900; color: var(--ink);
  display: flex; align-items: center; gap: 8px;
}
.m2g-ck__discount > p {
  margin: 0 0 12px; font-size: .76rem; color: var(--muted); font-weight: 600; line-height: 1.55;
}
.m2g-ck__discount-grid {
  display: grid; gap: 12px; grid-template-columns: 1fr;
}
@media (min-width: 640px) {
  .m2g-ck__discount-grid.is-split { grid-template-columns: 1fr 1fr; }
}

.m2g-ck-hide { display: none !important; }

@keyframes m2gCkIn {
  from { transform: translateY(10px); }
  to { transform: none; }
}
@media (prefers-reduced-motion: reduce) {
  .m2g-ck__head, .m2g-ck__panel, .m2g-ck__aside { animation: none !important; }
  .m2g-ck__wallet { transition: none !important; }
}

/* حماية من تعارض ثيم الصفحة الرئيسية */
body.m2g-checkout .m2g-ck,
body.m2g-checkout .m2g-ck h1,
body.m2g-checkout .m2g-ck h2,
body.m2g-checkout .m2g-ck h3,
body.m2g-checkout .m2g-ck h4,
body.m2g-checkout .m2g-ck p,
body.m2g-checkout .m2g-ck span,
body.m2g-checkout .m2g-ck label,
body.m2g-checkout .m2g-ck strong,
body.m2g-checkout .m2g-ck li {
  opacity: 1 !important;
}
body.m2g-checkout .m2g-ck__title,
body.m2g-checkout .m2g-ck__panel-head h2,
body.m2g-checkout .m2g-ck__wallet-name,
body.m2g-checkout .m2g-ck__course h4,
body.m2g-checkout .m2g-ck__discount h3,
body.m2g-checkout .m2g-ck__step p,
body.m2g-checkout .m2g-ck__label {
  color: #2A1050 !important;
}
body.m2g-checkout .m2g-ck__sub,
body.m2g-checkout .m2g-ck__panel-head p,
body.m2g-checkout .m2g-ck__step span,
body.m2g-checkout .m2g-ck__wallet-meta,
body.m2g-checkout .m2g-ck__perks li,
body.m2g-checkout .m2g-ck__hint,
body.m2g-checkout .m2g-ck__discount > p {
  color: #6B5B80 !important;
}
body.m2g-checkout .m2g-ck__wallet-acc {
  color: #2A1050 !important;
}
</style>
