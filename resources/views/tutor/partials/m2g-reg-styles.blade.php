    <style>
        :root {
            --ink: #2A1050;
            --go: #3EC4FF;
            --live: #EF5DA8;
            --gold: #FFD233;
            --teal: #0F766E;
            --line: #E8E8EE;
            --muted: #6B5B80;
            --soft: #F7F7F9;
            --font: var(--font-thmanyah-sans), "Thmanyah Sans", sans-serif;
            --font-display: var(--font-thmanyah-display), "Thmanyah Display", serif;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; }
        body.m2g-reg {
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
            font-family: var(--font);
            color: var(--ink);
            background: #fff;
            -webkit-font-smoothing: antialiased;
        }
        [x-cloak] { display: none !important; }

        .m2g-reg-shell {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
        }
        @media (min-width: 960px) {
            .m2g-reg-shell { grid-template-columns: minmax(280px, 0.95fr) minmax(320px, 1.05fr); }
        }

        .m2g-reg-rail {
            position: relative;
            display: none;
            flex-direction: column;
            justify-content: space-between;
            gap: 36px;
            padding: clamp(32px, 4vw, 52px);
            color: #fff;
            background: #1A0B2E;
            overflow: hidden;
            border-inline-end: 1px solid rgba(255,255,255,.06);
        }
        @media (min-width: 960px) { .m2g-reg-rail { display: flex; } }
        .m2g-reg-rail::before {
            content: '';
            position: absolute;
            inset-inline-start: 0; top: 0; bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, var(--gold), var(--go), var(--live));
        }
        .m2g-reg-rail__top { position: relative; z-index: 1; max-width: 22rem; }
        .m2g-reg-rail__brand {
            display: inline-flex; align-items: baseline; gap: 0;
            text-decoration: none; color: #fff; margin-bottom: 36px;
        }
        .m2g-reg-rail__word {
            font-family: var(--font-display);
            font-size: clamp(2rem, 3.5vw, 2.55rem);
            font-weight: 800; letter-spacing: -.04em; line-height: 1;
        }
        .m2g-reg-rail__word span { color: var(--go); }
        .m2g-reg-rail__rule {
            width: 48px; height: 3px; background: var(--gold);
            margin: 0 0 18px; border: 0;
        }
        .m2g-reg-rail h2 {
            margin: 0 0 14px;
            font-family: var(--font-display);
            font-size: clamp(1.45rem, 2.6vw, 1.85rem);
            font-weight: 800; line-height: 1.35;
            max-width: 14ch;
        }
        .m2g-reg-rail__lead {
            margin: 0 0 32px;
            color: rgba(255,255,255,.68); line-height: 1.75; font-weight: 500; font-size: .9rem;
        }
        .m2g-reg-rail-steps {
            list-style: none; margin: 0; padding: 0;
            display: grid; gap: 0;
            border-top: 1px solid rgba(255,255,255,.12);
        }
        .m2g-reg-rail-step {
            display: grid;
            grid-template-columns: 2.25rem 1fr;
            gap: 12px;
            padding: 16px 0;
            border-bottom: 1px solid rgba(255,255,255,.12);
            align-items: start;
            opacity: .55;
            transition: opacity .2s;
        }
        .m2g-reg-rail-step.is-active,
        .m2g-reg-rail-step.is-done { opacity: 1; }
        .m2g-reg-rail-step__n {
            font-family: var(--font-display);
            font-size: 1.15rem; font-weight: 800;
            color: var(--gold); line-height: 1.2; letter-spacing: -.02em;
        }
        .m2g-reg-rail-step strong {
            display: block; font-size: .92rem; font-weight: 800; margin-bottom: 4px;
        }
        .m2g-reg-rail-step p {
            margin: 0; font-size: .78rem; line-height: 1.55;
            color: rgba(255,255,255,.58); font-weight: 500;
        }
        .m2g-reg-rail__foot {
            position: relative; z-index: 1;
            padding-top: 8px;
            border-top: 1px solid rgba(255,255,255,.1);
            font-size: .78rem; color: rgba(255,255,255,.5); font-weight: 600;
        }
        .m2g-reg-rail__foot a { color: #fff; text-decoration: none; font-weight: 800; }
        .m2g-reg-rail__foot a:hover { color: var(--go); }

        .m2g-reg-main {
            display: flex; flex-direction: column;
            min-height: 100vh; min-height: 100dvh;
            background: #fff;
        }
        .m2g-reg-nav {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px;
            padding: 18px clamp(18px, 4vw, 36px);
            border-bottom: 1px solid var(--line);
        }
        .m2g-reg-nav__start { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .m2g-reg-nav__back {
            appearance: none; border: 1px solid var(--line); background: #fff;
            border-radius: 999px; padding: 8px 12px; font: inherit;
            font-size: .82rem; font-weight: 800; color: var(--ink); cursor: pointer;
        }
        .m2g-reg-nav__back:hover { border-color: var(--ink); }
        .m2g-reg-nav__brand {
            display: inline-flex; align-items: center; gap: 10px;
            text-decoration: none; color: var(--ink);
            font-family: var(--font-display); font-weight: 800; font-size: 1.15rem;
        }
        .m2g-reg-nav__brand img { height: 36px; width: auto; object-fit: contain; }
        .m2g-reg-nav__brand span { color: var(--go); }
        .m2g-reg-nav__link {
            font-size: .88rem; font-weight: 800; color: var(--ink);
            text-decoration: none; padding: 8px 14px; border-radius: 999px;
            border: 1px solid var(--line);
        }
        .m2g-reg-nav__link:hover { border-color: var(--ink); }

        .m2g-reg-progress {
            padding: 12px clamp(18px, 4vw, 36px) 0;
        }
        .m2g-reg-progress__track {
            height: 4px; border-radius: 999px; background: var(--soft); overflow: hidden;
        }
        .m2g-reg-progress__fill {
            display: block; height: 100%; background: linear-gradient(90deg, var(--go), var(--live));
            border-radius: inherit; transition: width .35s ease;
        }
        .m2g-reg-pills {
            display: flex; flex-wrap: wrap; gap: 8px;
            margin-top: 10px;
        }
        .m2g-reg-pill {
            font-size: .68rem; font-weight: 800; padding: 5px 10px; border-radius: 999px;
            border: 1px solid var(--line); color: var(--muted); background: #fff;
        }
        .m2g-reg-pill.is-active { background: var(--ink); color: #fff; border-color: var(--ink); }
        .m2g-reg-pill.is-done { border-color: var(--teal); color: var(--teal); }
        .m2g-reg-pill.is-skip { opacity: .35; }
        @media (min-width: 960px) {
            .m2g-reg-pills .m2g-reg-pill { font-size: .7rem; }
        }

        .m2g-reg-card-wrap {
            flex: 1;
            display: grid;
            place-items: start center;
            padding: clamp(20px, 4vw, 40px) clamp(18px, 4vw, 36px) clamp(32px, 5vw, 48px);
            overflow-y: auto;
        }
        .m2g-reg-card-wrap--scroll { align-items: stretch; }

        .m2g-reg-card {
            width: min(100%, 420px);
            animation: m2gRegIn .55s cubic-bezier(.22,1,.36,1) both;
        }
        .m2g-reg-card--wide { width: min(100%, 520px); }
        @keyframes m2gRegIn {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: none; }
        }
        .m2g-reg-card__eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 11px; border-radius: 999px; margin-bottom: 14px;
            background: #EEF8FF; border: 1px solid #D7EEF9;
            font-size: .74rem; font-weight: 800; color: #0B6E99;
        }
        .m2g-reg-card h1,
        .m2g-reg-card h2 {
            margin: 0 0 8px;
            font-family: var(--font-display);
            font-size: clamp(1.55rem, 3.5vw, 1.95rem);
            font-weight: 800; line-height: 1.25; color: var(--ink);
        }
        .m2g-reg-card h1 em,
        .m2g-reg-card h2 em { font-style: normal; color: var(--live); }
        .m2g-reg-card__lead {
            margin: 0 0 22px; color: var(--muted); line-height: 1.65; font-weight: 600; font-size: .92rem;
        }

        .m2g-reg-alert {
            padding: 12px 14px; border-radius: 12px; margin-bottom: 16px;
            font-size: .84rem; font-weight: 700; line-height: 1.55;
        }
        .m2g-reg-alert--err { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }
        .m2g-reg-hint--ok { color: #065F46; }
        .m2g-reg-hint--err { color: #B91C1C; }

        .m2g-reg-roles {
            display: grid; grid-template-columns: 1fr 1fr; gap: 0;
            margin-bottom: 10px; border: 1px solid var(--line); border-radius: 12px; overflow: hidden;
        }
        .m2g-reg-role {
            appearance: none; border: 0; background: #fff; cursor: pointer;
            padding: 12px 10px; font: inherit; font-weight: 800; font-size: .88rem;
            color: var(--muted); transition: background .15s, color .15s;
        }
        .m2g-reg-role + .m2g-reg-role { border-inline-start: 1px solid var(--line); }
        .m2g-reg-role.is-active { background: var(--ink); color: #fff; }
        .m2g-reg-hint {
            margin: 0 0 16px; font-size: .78rem; color: var(--muted);
            line-height: 1.55; font-weight: 600;
        }

        .m2g-reg-stack { display: grid; gap: 14px; margin-bottom: 8px; }
        .m2g-reg-field label {
            display: block; margin-bottom: 6px;
            font-size: .78rem; font-weight: 800; color: var(--ink);
        }
        .m2g-reg-field__ctrl { position: relative; }
        .m2g-reg-field input,
        .m2g-reg-field__ctrl select,
        .m2g-reg-phone select,
        .m2g-reg-phone input {
            width: 100%; height: 48px; padding: 0 14px;
            border: 1px solid var(--line); border-radius: 12px;
            background: #fff; font: inherit; font-size: .92rem; font-weight: 600;
            color: var(--ink); outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        .m2g-reg-field input:focus,
        .m2g-reg-field__ctrl select:focus,
        .m2g-reg-phone select:focus,
        .m2g-reg-phone input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(15,118,110,.12);
        }
        .m2g-reg-field input.is-error,
        .m2g-reg-field__ctrl select.is-error,
        .m2g-reg-phone.is-error select,
        .m2g-reg-phone.is-error input { border-color: #EF4444; }
        .m2g-reg-field input.is-valid,
        .m2g-reg-field__ctrl select.is-valid,
        .m2g-reg-phone.is-valid select,
        .m2g-reg-phone.is-valid input { border-color: var(--teal); }
        .m2g-reg-phone {
            display: grid; grid-template-columns: minmax(7.5rem, 38%) 1fr; gap: 8px;
        }
        .m2g-reg-field__toggle {
            position: absolute; inset-inline-end: 8px; top: 50%; transform: translateY(-50%);
            border: 0; background: transparent; cursor: pointer;
            font: inherit; font-size: .72rem; font-weight: 800; color: var(--teal);
            padding: 6px 8px; border-radius: 8px;
        }
        .m2g-reg-field__toggle:hover { background: var(--soft); }

        .m2g-reg-onboard { margin-bottom: 18px; }
        .m2g-reg-onboard__label {
            display: block; font-size: .78rem; font-weight: 800; margin-bottom: 8px; color: var(--ink);
        }
        .m2g-reg-choices { display: grid; gap: 8px; }
        .m2g-reg-choices--grid { grid-template-columns: repeat(2, 1fr); }
        @media (max-width: 480px) {
            .m2g-reg-choices--grid { grid-template-columns: 1fr; }
        }
        .m2g-reg-choice {
            appearance: none; border: 1px solid var(--line); background: #fff;
            border-radius: 12px; padding: 10px 12px; text-align: start; cursor: pointer;
            font: inherit; color: var(--ink); transition: border-color .15s, background .15s;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .m2g-reg-choice.is-selected {
            border-color: var(--teal); background: #ECFDF5;
        }
        .m2g-reg-choice-dot {
            width: 8px; height: 8px; border-radius: 50%; margin-top: 6px;
            background: var(--line); flex-shrink: 0;
        }
        .m2g-reg-choice.is-selected .m2g-reg-choice-dot { background: var(--teal); }
        .m2g-reg-choice-text { display: grid; gap: 2px; font-size: .82rem; font-weight: 600; }
        .m2g-reg-choice-text strong { font-weight: 800; font-size: .84rem; }
        .m2g-reg-choice-text span { font-size: .72rem; color: var(--muted); }

        .m2g-reg-strength {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin: 10px 0 4px;
        }
        .m2g-reg-strength-seg {
            height: 4px; border-radius: 999px; background: var(--line);
        }
        .m2g-reg-strength-seg.is-on { background: var(--gold); }

        .m2g-reg-terms {
            max-height: 120px; overflow-y: auto; padding: 12px 14px; border-radius: 12px;
            border: 1px solid var(--line); background: var(--soft);
            font-size: .78rem; line-height: 1.6; font-weight: 600; color: var(--muted);
        }
        .m2g-reg-check {
            display: flex; align-items: flex-start; gap: 10px; margin: 14px 0 18px;
            font-size: .82rem; font-weight: 700; color: var(--ink); cursor: pointer;
        }
        .m2g-reg-check input { accent-color: var(--teal); width: 16px; height: 16px; margin-top: 2px; }
        .m2g-reg-link { color: var(--teal); font-weight: 800; text-decoration: none; }
        .m2g-reg-link:hover { text-decoration: underline; }

        .m2g-reg-actions { margin-top: 8px; }
        .m2g-reg-submit {
            width: 100%; height: 50px; border: 0; border-radius: 12px;
            background: var(--ink); color: #fff;
            font: inherit; font-size: .95rem; font-weight: 800;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            transition: transform .15s, background .15s;
        }
        .m2g-reg-submit:hover:not(:disabled) { background: #3A1A6E; transform: translateY(-1px); }
        .m2g-reg-submit:disabled { opacity: .7; cursor: wait; }
        .m2g-reg-foot {
            margin-top: 22px; text-align: center;
            font-size: .88rem; color: var(--muted); font-weight: 600;
        }
        .m2g-reg-foot a { color: var(--ink); font-weight: 800; text-decoration: none; }
        .m2g-reg-foot a:hover { color: var(--teal); }
    </style>
