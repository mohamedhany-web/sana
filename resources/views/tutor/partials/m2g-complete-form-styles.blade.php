{{-- أنماط حقول إكمال ملف المعلّم داخل apply-m2g (بدون eduvalt) --}}
<style>
    .m2g-complete {
        --edu-primary: var(--ink, #2A1050);
        --edu-primary-dark: #1A0B2E;
        --edu-primary-light: #F3EEFA;
        --edu-primary-rgb: 42, 16, 80;
        --edu-accent: var(--gold, #FFD233);
        --edu-accent-dark: #7A5C00;
        --edu-accent-light: #FFF7D1;
        --edu-accent-rgb: 255, 210, 51;
        --edu-purple: #6B2D9B;
    }
    .m2g-reg-card:has(.m2g-complete) { width: min(100%, 640px); }
    .m2g-complete .ta-headline {
        margin: 0 0 .35rem;
        font-family: var(--font-display);
        font-size: clamp(1.25rem, 2.5vw, 1.55rem);
        font-weight: 800;
        line-height: 1.35;
        color: var(--ink);
    }
    .m2g-complete .ta-field {
        width: 100%;
        padding: .85rem 1rem;
        border-radius: 1rem;
        border: 1.5px solid var(--line);
        background: var(--soft);
        font-size: .95rem;
        font-family: inherit;
        color: var(--ink);
        transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .m2g-complete .ta-field:focus {
        outline: none;
        border-color: var(--ink);
        box-shadow: 0 0 0 3px rgba(42, 16, 80, .12);
        background: #fff;
    }
    .m2g-complete .ta-label {
        display: block;
        font-size: .8rem;
        font-weight: 700;
        color: var(--muted);
        margin-bottom: .4rem;
    }
    .m2g-complete .ta-check-grid {
        display: grid;
        gap: .5rem;
        max-height: 11rem;
        overflow-y: auto;
        padding: .15rem;
    }
    .m2g-complete .ta-check-item {
        display: flex;
        align-items: center;
        gap: .55rem;
        padding: .6rem .85rem;
        border-radius: .85rem;
        border: 1px solid var(--line);
        cursor: pointer;
        font-size: .88rem;
        background: #fff;
    }
    .m2g-complete .ta-check-item:has(input:checked) {
        border-color: var(--ink);
        background: rgba(42, 16, 80, .06);
    }
    .m2g-complete .ta-check-item input { accent-color: var(--ink); }
    .m2g-complete .ta-btn-primary,
    .m2g-complete .tc-next {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .85rem 1.75rem;
        border-radius: 999px;
        border: 0;
        font-weight: 800;
        font-family: inherit;
        color: #fff;
        background: var(--ink);
        cursor: pointer;
        transition: background .2s, transform .2s;
    }
    .m2g-complete .ta-btn-primary:hover,
    .m2g-complete .tc-next:hover {
        background: #3A1A6E;
        transform: translateY(-1px);
    }
    .m2g-complete .ta-btn-accent {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .9rem 2rem;
        border-radius: 999px;
        border: 0;
        font-weight: 800;
        font-family: inherit;
        color: var(--ink);
        background: var(--gold);
        box-shadow: 0 10px 28px -10px rgba(255, 210, 51, .55);
        cursor: pointer;
        transition: transform .2s, filter .2s;
    }
    .m2g-complete .ta-btn-accent:hover { filter: brightness(.97); transform: translateY(-2px); }
    .m2g-complete .ta-btn-accent:disabled { opacity: .55; cursor: not-allowed; transform: none; }
    .m2g-complete .ta-alert-err {
        padding: .85rem 1rem;
        border-radius: 1rem;
        margin-bottom: 1rem;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        font-size: .88rem;
    }
    .m2g-complete .ta-btn-ghost,
    .m2g-complete .tc-prev {
        padding: .75rem 1.25rem;
        border-radius: 999px;
        font-weight: 700;
        font-family: inherit;
        color: var(--muted);
        border: 1.5px solid var(--line);
        background: #fff;
        cursor: pointer;
    }
    .m2g-complete .ta-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .75rem;
        margin-top: 1.5rem;
        align-items: center;
    }
    .m2g-complete .ta-step-error {
        padding: .85rem 1rem;
        border-radius: 1rem;
        margin-bottom: 1rem;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        font-size: .88rem;
    }
    .m2g-complete .ta-field.is-invalid,
    .m2g-complete select.ta-field.is-invalid {
        border-color: #ef4444;
        background: #fef2f2;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, .12);
    }
    .m2g-complete .ta-check-item.is-invalid {
        border-color: #ef4444;
        background: #fef2f2;
    }
    .m2g-complete .tc-dot.is-active {
        border-color: var(--ink) !important;
        background: var(--ink) !important;
        color: #fff !important;
    }
    .m2g-complete .tc-dot.is-done {
        border-color: var(--go) !important;
        color: var(--ink) !important;
        background: #E8F8FF !important;
    }
    .m2g-complete-banner {
        margin-bottom: 1rem;
        padding: .9rem 1rem;
        border-radius: 1rem;
        border: 1.5px solid rgba(62, 196, 255, .35);
        background: #E8F8FF;
        color: var(--ink);
        font-size: .88rem;
        line-height: 1.6;
    }
    .m2g-complete-banner strong { display: block; margin-bottom: .2rem; }
    .m2g-complete-preview {
        margin-bottom: 1rem;
        padding: .9rem 1rem;
        border-radius: 1rem;
        border: 1.5px solid rgba(107, 45, 155, .25);
        background: #F3EEFA;
        color: var(--ink);
        font-size: .88rem;
        display: flex;
        flex-wrap: wrap;
        gap: .75rem;
        align-items: center;
        justify-content: space-between;
    }
</style>
