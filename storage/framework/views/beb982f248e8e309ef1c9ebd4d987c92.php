
<?php if (! $__env->hasRenderedOnce('3674b662-a483-4457-9dea-b6f8c3051451')): $__env->markAsRenderedOnce('3674b662-a483-4457-9dea-b6f8c3051451'); ?>
<?php
    $mxPlatformName = config('brand.name', config('app.name', 'math2go'));
    $mxLogoUrl = \App\Services\AdminPanelBranding::logoPublicUrl();
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<?php echo $__env->make('partials.favicon-links', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<style>
    <?php echo $__env->make('landing.eduvalt.brand-vars', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    *, *::before, *::after { box-sizing: border-box; }
    body, .mx-join-page, .mx-meeting-body, .mx-join-card, .mx-meeting-room-header {
        font-family: var(--edu-font);
    }
    /* Font Awesome — لا تُطبَّق خط المنصة على أيقونات ::before */
    .fa, .fas, .far, .fal, .fab, .fa-solid, .fa-regular, .fa-brands {
        font-family: "Font Awesome 6 Free" !important;
        font-style: normal;
        font-variant: normal;
        line-height: 1;
        display: inline-block;
        -webkit-font-smoothing: antialiased;
    }
    .fas, .fa-solid { font-weight: 900 !important; }
    .far, .fa-regular { font-weight: 400 !important; }
    .fab, .fa-brands {
        font-family: "Font Awesome 6 Brands" !important;
        font-weight: 400 !important;
    }
    .mx-join-card__icon i,
    .mx-join-badge i,
    .mx-btn-join i,
    .mx-btn-meeting i {
        line-height: 1;
    }

    /* ── صفحة الانضمام (فاتحة — مثل لوحة المنصة) ── */
    .mx-join-page {
        min-height: 100vh;
        min-height: 100dvh;
        margin: 0;
        background: var(--edu-bg);
        color: var(--edu-text);
        position: relative;
        overflow-x: hidden;
    }
    .mx-join-page::before {
        content: '';
        position: fixed;
        inset: 0;
        background:
            radial-gradient(ellipse 80% 50% at 100% 0%, rgba(var(--edu-primary-rgb), 0.08) 0%, transparent 55%),
            radial-gradient(ellipse 60% 40% at 0% 100%, rgba(var(--edu-purple-rgb), 0.06) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }
    .mx-join-nav {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem clamp(1rem, 4vw, 2rem);
        gap: 1rem;
    }
    .mx-join-brand {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        text-decoration: none;
        color: var(--edu-navy);
        font-weight: 800;
        font-size: 1.05rem;
        letter-spacing: -0.02em;
    }
    .mx-join-brand img {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 4px 14px -6px rgba(var(--edu-primary-rgb), 0.28);
    }
    .mx-join-brand span em { color: var(--edu-primary); font-style: normal; }
    .mx-join-stage {
        position: relative;
        z-index: 2;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem clamp(1rem, 4vw, 2rem) 3rem;
    }
    .mx-join-card {
        width: 100%;
        max-width: 28rem;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: var(--edu-radius-sm);
        box-shadow: var(--edu-shadow);
        padding: clamp(1.5rem, 4vw, 2rem);
    }
    .mx-join-card__icon {
        width: 4rem;
        height: 4rem;
        border-radius: 1rem;
        background: linear-gradient(135deg, rgba(var(--edu-primary-rgb), 0.12) 0%, rgba(var(--edu-purple-rgb), 0.1) 100%);
        color: var(--edu-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
        font-size: 1.5rem;
    }
    .mx-join-card__icon--muted {
        background: #f1f5f9;
        color: #94a3b8;
    }
    .mx-join-title {
        text-align: center;
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--edu-navy);
        margin: 0 0 0.35rem;
    }
    .mx-join-lead {
        text-align: center;
        font-size: 0.875rem;
        color: var(--edu-muted);
        margin: 0 0 1.5rem;
        line-height: 1.6;
    }
    .mx-join-meta {
        text-align: center;
        font-size: 0.75rem;
        color: var(--edu-muted);
        margin-bottom: 1rem;
    }
    .mx-join-code {
        font-family: ui-monospace, monospace;
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--edu-primary);
        letter-spacing: 0.08em;
    }
    .mx-join-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 600;
        background: var(--edu-primary-light);
        color: var(--edu-primary-dark);
        border: 1px solid rgba(var(--edu-primary-rgb), 0.15);
    }
    .mx-join-field label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.5rem;
    }
    .mx-join-field input {
        width: 100%;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #fff;
        font-size: 0.9rem;
        color: var(--edu-navy);
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .mx-join-field input:focus {
        outline: none;
        border-color: var(--edu-primary);
        box-shadow: 0 0 0 3px rgba(var(--edu-primary-rgb), 0.12);
    }
    .mx-btn-join {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.85rem 1.25rem;
        border: none;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 700;
        color: #fff;
        background: var(--edu-gradient-cta);
        box-shadow: 0 8px 24px -8px rgba(var(--edu-primary-rgb), 0.45);
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s, opacity 0.15s;
    }
    .mx-btn-join:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 12px 28px -8px rgba(var(--edu-primary-rgb), 0.5);
    }
    .mx-btn-join:disabled { opacity: 0.65; cursor: wait; }
    .mx-join-hint {
        text-align: center;
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 1rem;
    }

    /* ── صفحة الانضمام (داكنة — ثبات زووم) ── */
    .mx-join-page--room {
        background: #1c1c1c;
        color: #e8e8e8;
    }
    .mx-join-page--room::before { display: none; }
    .mx-join-page--room .mx-join-nav {
        background: #242424;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        box-shadow: none;
    }
    .mx-join-page--room .mx-join-brand {
        color: rgba(255, 255, 255, 0.92);
    }
    .mx-join-page--room .mx-join-brand span em { color: #a5b4fc; }
    .mx-join-page--room .mx-join-badge {
        background: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.85);
        border-color: rgba(255, 255, 255, 0.12);
    }
    .mx-join-card--dark {
        background: #2d2d2d;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 24px 60px -20px rgba(0, 0, 0, 0.65);
        backdrop-filter: none;
        border-radius: 16px;
    }
    .mx-join-page--room .mx-join-card__icon {
        background: #0e71eb;
        color: #fff;
        border: 0;
    }
    .mx-join-page--room .mx-join-card__icon--muted {
        background: rgba(51, 65, 85, 0.5);
        color: #94a3b8;
        border-color: rgba(148, 163, 184, 0.15);
    }
    .mx-join-page--room .mx-join-title { color: #f8fafc; }
    .mx-join-page--room .mx-join-lead { color: #94a3b8; }
    .mx-join-page--room .mx-join-meta { color: #94a3b8; }
    .mx-join-page--room .mx-join-meta strong,
    .mx-join-page--room .mx-join-meta .text-slate-700 { color: #e2e8f0 !important; }
    .mx-join-page--room .mx-join-code { color: #7eb6ff; }
    .mx-join-user-chip {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.85rem 1rem;
        border-radius: 12px;
        background: rgba(30, 41, 59, 0.85);
        border: 1px solid rgba(148, 163, 184, 0.2);
        margin-bottom: 1rem;
    }
    .mx-join-user-chip__avatar {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(var(--edu-primary-rgb), 0.35), rgba(var(--edu-purple-rgb), 0.3));
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.95rem;
        flex-shrink: 0;
    }
    .mx-join-page--room .mx-join-field label { color: #cbd5e1; }
    .mx-join-page--room .mx-join-field input {
        background: rgba(15, 23, 42, 0.9);
        border-color: rgba(148, 163, 184, 0.25);
        color: #f1f5f9;
    }
    .mx-join-page--room .mx-join-field input:focus {
        border-color: #0e71eb;
        box-shadow: 0 0 0 3px rgba(14, 113, 235, 0.28);
    }
    .mx-join-page--room .mx-btn-join {
        background: #0e71eb;
        box-shadow: 0 8px 20px -8px rgba(14, 113, 235, 0.7);
        border-radius: 12px;
    }
    .mx-join-page--room .mx-btn-join:hover:not(:disabled) {
        background: #0c63d0;
    }
    .mx-join-page--room .mx-join-hint { color: #64748b; }

    /* ── غرفة الاجتماع (شريط علوي ثابت مثل زووم) ── */
    .mx-meeting-body {
        margin: 0;
        padding: 0;
        background: #0b0b0b;
        overflow: hidden;
        min-height: 100vh;
        min-height: 100dvh;
        height: 100vh;
        height: 100dvh;
        display: flex;
        flex-direction: column;
    }
    .mx-meeting-room-header {
        flex-shrink: 0;
        min-height: 3rem;
        background: #242424;
        border-bottom: 1px solid #1a1a1a;
        box-shadow: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.35rem clamp(0.65rem, 2vw, 1.15rem);
        padding-top: max(0.35rem, env(safe-area-inset-top));
        gap: 0.65rem;
    }
    .mx-meeting-brand-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        color: rgba(255, 255, 255, 0.85);
        transition: color 0.15s;
    }
    .mx-meeting-brand-link:hover { color: #fff; }
    .mx-meeting-brand-icon {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        overflow: hidden;
        flex-shrink: 0;
    }
    .mx-meeting-brand-icon img { width: 100%; height: 100%; object-fit: cover; }
    .mx-meeting-brand-name {
        font-weight: 800;
        font-size: 0.85rem;
        color: #fff;
    }
    .mx-meeting-live-dot {
        width: 0.5rem;
        height: 0.5rem;
        border-radius: 50%;
        background: #ef4444;
        box-shadow: 0 0 8px rgba(239, 68, 68, 0.6);
        animation: mx-pulse-live 1.5s ease-in-out infinite;
        flex-shrink: 0;
    }
    .mx-meeting-live-dot--green {
        background: #34d399;
        box-shadow: 0 0 8px rgba(52, 211, 153, 0.5);
    }
    @keyframes mx-pulse-live {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.65; transform: scale(0.92); }
    }
    .mx-meeting-title {
        font-weight: 700;
        font-size: 0.8rem;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 12rem;
    }
    @media (min-width: 640px) { .mx-meeting-title { max-width: 20rem; font-size: 0.875rem; } }
    .mx-meeting-code-chip {
        font-family: ui-monospace, monospace;
        font-size: 0.65rem;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.75);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .mx-meeting-room-body {
        flex: 1;
        min-height: 0;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }
    .mx-jitsi-root {
        flex: 1;
        min-height: 0;
        height: 100%;
        background: #0b0b0b;
        position: relative;
        overflow: hidden;
    }
    .mx-jitsi-root iframe {
        width: 100% !important;
        height: 100% !important;
        border: none;
    }
    .mx-btn-meeting {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.85rem;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        border: 1px solid transparent;
        cursor: pointer;
        transition: background 0.15s, border-color 0.15s;
        text-decoration: none;
    }
    .mx-btn-meeting--ghost {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.12);
        color: rgba(255, 255, 255, 0.9);
    }
    .mx-btn-meeting--ghost:hover { background: rgba(255, 255, 255, 0.14); }
    .mx-btn-meeting--accent {
        background: rgba(var(--edu-accent-rgb), 0.2);
        border-color: rgba(var(--edu-accent-rgb), 0.35);
        color: #fff;
    }
    .mx-btn-meeting--accent:hover { background: rgba(var(--edu-accent-rgb), 0.3); }
    .mx-btn-meeting--danger {
        background: #dc2626;
        border-color: rgba(255, 255, 255, 0.1);
        color: #fff;
        box-shadow: 0 4px 14px -4px rgba(220, 38, 38, 0.5);
    }
    .mx-btn-meeting--danger:hover { background: #b91c1c; }
    .mx-meeting-ended-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(11, 18, 32, 0.94);
        backdrop-filter: blur(10px);
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        text-align: center;
        padding: 2rem;
    }
    .mx-meeting-ended-overlay.is-visible { display: flex; }
    .mx-meeting-ended-overlay h2 {
        color: #f1f5f9;
        font-size: 1.25rem;
        font-weight: 800;
        margin: 0;
    }
    .mx-meeting-ended-overlay p { color: #94a3b8; font-size: 0.875rem; margin: 0; }

    /* ═════════════════════════════════════════════════════════════
       math2go Live — Light (فاتح وزاهي) · طبقة تصميم فقط
       نفس العناصر والـ IDs والسلوك؛ الطبقة دي بتغيّر الشكل بس.
       ═════════════════════════════════════════════════════════════ */
    :root {
        --lv-bg: #F4F7FD;          /* أرضية الصفحة */
        --lv-surface: #FFFFFF;     /* كروت ولوحات */
        --lv-soft: #EEF3FC;        /* أزرار وحقول */
        --lv-soft-2: #E3EAF8;      /* hover */
        --lv-line: #E1E8F4;
        --lv-ink: #0F1B3D;
        --lv-ink-2: #56647F;
        --lv-ink-3: #8C99B3;
        --lv-primary: #3D5AFE;     /* أزرق زاهي */
        --lv-violet: #7C4DFF;
        --lv-grad: linear-gradient(135deg, #3D5AFE 0%, #7C4DFF 100%);
        --lv-teal: #00B8A9;
        --lv-ok: #12B76A;
        --lv-amber: #FFB020;
        --lv-coral: #FF4D6D;
        --lv-tint: #EBEFFF;
        --lv-shadow: 0 1px 2px rgba(15, 27, 61, 0.05), 0 12px 32px rgba(15, 27, 61, 0.08);
        --lv-shadow-lg: 0 24px 60px rgba(31, 45, 110, 0.16);
    }

    /* ── صفحة الدخول بالكود (فاتحة دايمًا) ── */
    .mx-join-page,
    .mx-join-page--room {
        background: var(--lv-bg);
        color: var(--lv-ink);
    }
    .mx-join-page::before,
    .mx-join-page--room::before {
        display: block;
        background:
            radial-gradient(38rem 22rem at 92% -6%, rgba(124, 77, 255, 0.16), transparent 70%),
            radial-gradient(34rem 22rem at -6% 104%, rgba(0, 184, 169, 0.14), transparent 70%),
            radial-gradient(26rem 16rem at 50% 0%, rgba(61, 90, 254, 0.10), transparent 70%);
    }
    .mx-join-page--room .mx-join-nav { background: transparent; border: 0; }
    .mx-join-brand,
    .mx-join-page--room .mx-join-brand { color: var(--lv-ink); font-weight: 700; }
    .mx-join-brand span em,
    .mx-join-page--room .mx-join-brand span em {
        background: var(--lv-grad); -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .mx-join-badge,
    .mx-join-page--room .mx-join-badge {
        background: #E7F8F0; color: #0B8A55; border: 1px solid #BFEBD6; border-radius: 999px;
        padding: 0.3rem 0.8rem; font-weight: 600;
    }
    .mx-join-card,
    .mx-join-card--dark {
        background: var(--lv-surface);
        border: 1px solid var(--lv-line);
        border-radius: 24px;
        box-shadow: var(--lv-shadow-lg);
        padding: clamp(1.25rem, 4vw, 2rem);
        width: min(100%, 29rem);
        color: var(--lv-ink);
    }
    .mx-join-card__icon,
    .mx-join-page--room .mx-join-card__icon {
        background: var(--lv-grad); color: #fff; border-radius: 18px;
        box-shadow: 0 12px 26px rgba(61, 90, 254, 0.32);
    }
    .mx-join-card__icon--muted,
    .mx-join-page--room .mx-join-card__icon--muted { background: var(--lv-soft); color: var(--lv-ink-2); box-shadow: none; }
    .mx-join-title,
    .mx-join-page--room .mx-join-title { color: var(--lv-ink); font-weight: 700; letter-spacing: -0.01em; }
    .mx-join-lead,
    .mx-join-meta,
    .mx-join-page--room .mx-join-lead,
    .mx-join-page--room .mx-join-meta { color: var(--lv-ink-2); }
    .mx-join-page--room .mx-join-meta strong,
    .mx-join-page--room .mx-join-meta .text-slate-700 { color: var(--lv-ink) !important; }
    .mx-join-code,
    .mx-join-page--room .mx-join-code {
        color: var(--lv-primary); font-family: "IBM Plex Mono", ui-monospace, monospace; letter-spacing: 0.14em;
        background: var(--lv-tint); border-radius: 10px; padding: 0.15rem 0.6rem; display: inline-block;
    }
    .mx-join-user-chip { background: var(--lv-soft); border: 1px solid var(--lv-line); border-radius: 16px; }
    .mx-join-user-chip__avatar { background: var(--lv-grad); border-radius: 12px; }
    .mx-join-field label,
    .mx-join-page--room .mx-join-field label { color: var(--lv-ink); font-weight: 600; }
    .mx-join-field input,
    .mx-join-page--room .mx-join-field input {
        background: var(--lv-surface); border: 1.5px solid var(--lv-line); color: var(--lv-ink);
        border-radius: 14px; min-height: 50px; font-size: 1rem;
    }
    .mx-join-field input::placeholder { color: var(--lv-ink-3); }
    .mx-join-field input:focus,
    .mx-join-page--room .mx-join-field input:focus {
        border-color: var(--lv-primary); box-shadow: 0 0 0 4px rgba(61, 90, 254, 0.14); outline: none;
    }
    .mx-btn-join,
    .mx-join-page--room .mx-btn-join {
        background: var(--lv-grad); color: #fff; border: 0; border-radius: 14px; min-height: 52px;
        font-weight: 700; font-size: 1rem; box-shadow: 0 14px 30px rgba(61, 90, 254, 0.30);
        transition: transform .15s, box-shadow .15s, filter .15s;
    }
    .mx-btn-join:hover:not(:disabled),
    .mx-join-page--room .mx-btn-join:hover:not(:disabled) {
        background: var(--lv-grad); filter: brightness(1.06); transform: translateY(-1px);
        box-shadow: 0 18px 36px rgba(61, 90, 254, 0.36);
    }
    .mx-join-hint,
    .mx-join-page--room .mx-join-hint { color: var(--lv-ink-3); }
    .mx-join-page .text-slate-100, .mx-join-page .text-slate-200 { color: var(--lv-ink) !important; }
    .mx-join-page .text-slate-300, .mx-join-page .text-slate-400 { color: var(--lv-ink-2) !important; }
    .mx-join-page .text-amber-100 { color: #A15C00 !important; }
    .mx-join-page .bg-amber-500\/20 { background: #FFF4DB !important; }
    .mx-join-page .border-amber-500\/30 { border-color: #FFD88A !important; }
    .mx-join-page .text-emerald-400 { color: #0B8A55 !important; }
    .mx-join-page .bg-emerald-500\/10 { background: #E7F8F0 !important; }
    .mx-join-page .border-emerald-500\/25 { border-color: #BFEBD6 !important; }
    .mx-join-page .bg-white\/15 { background: var(--lv-soft) !important; }

    /* ── الغرفة: الهيدر والأرضية ── */
    .mx-meeting-body { background: var(--lv-bg); color: var(--lv-ink); }
    .mx-meeting-room-header {
        background: var(--lv-surface);
        border-bottom: 1px solid var(--lv-line);
        box-shadow: 0 1px 0 rgba(15, 27, 61, 0.02), 0 6px 18px rgba(15, 27, 61, 0.04);
        min-height: 3.75rem;
        padding-inline: max(1rem, env(safe-area-inset-left)) max(1rem, env(safe-area-inset-right));
        color: var(--lv-ink);
    }
    .mx-meeting-brand-link { color: var(--lv-ink); }
    .mx-meeting-brand-link:hover { color: var(--lv-primary); }
    .mx-meeting-brand-icon {
        background: var(--lv-grad); border: 0; border-radius: 12px; color: #fff;
        box-shadow: 0 8px 18px rgba(61, 90, 254, 0.28);
    }
    .mx-meeting-brand-name { color: var(--lv-ink); font-weight: 700; }
    .mx-meeting-live-dot { background: var(--lv-coral); box-shadow: 0 0 0 4px rgba(255, 77, 109, 0.18); }
    .mx-meeting-live-dot--green { background: var(--lv-ok); box-shadow: 0 0 0 4px rgba(18, 183, 106, 0.18); }
    .mx-meeting-title { color: var(--lv-ink); font-weight: 700; font-size: 0.95rem; }
    .mx-meeting-code-chip {
        font-family: "IBM Plex Mono", ui-monospace, monospace;
        background: var(--lv-tint); border: 0; color: var(--lv-primary);
        border-radius: 999px; padding: 0.22rem 0.7rem; font-size: 0.72rem; font-weight: 600;
    }
    .mx-jitsi-root { background: var(--lv-bg); }
    .mx-btn-meeting { border-radius: 12px; min-height: 40px; padding: 0.5rem 0.95rem; font-weight: 600; }
    .mx-btn-meeting--ghost { background: var(--lv-soft); border: 1px solid var(--lv-line); color: var(--lv-ink); }
    .mx-btn-meeting--ghost:hover { background: var(--lv-soft-2); }
    .mx-btn-meeting--accent { background: var(--lv-grad); border: 0; color: #fff; box-shadow: 0 8px 18px rgba(61, 90, 254, 0.26); }
    .mx-btn-meeting--accent:hover { background: var(--lv-grad); filter: brightness(1.06); }
    .mx-btn-meeting--danger { background: var(--lv-coral); border: 0; color: #fff; box-shadow: 0 8px 18px rgba(255, 77, 109, 0.28); }
    .mx-btn-meeting--danger:hover { background: #F03A5C; }
    .mx-meeting-ended-overlay { background: rgba(244, 247, 253, 0.96); backdrop-filter: blur(12px); }
    .mx-meeting-ended-overlay h2 { color: var(--lv-ink); font-weight: 700; }
    .mx-meeting-ended-overlay p { color: var(--lv-ink-2); }

    /* أدوات الهيدر والقوائم كانت مكتوبة بألوان Tailwind داكنة — نحوّلها لفاتح داخل الغرفة بس */
    .mx-meeting-body .bg-slate-700\/80,
    .mx-meeting-body .bg-slate-700,
    .mx-meeting-body .bg-slate-600\/50,
    .mx-meeting-body .bg-white\/10,
    .mx-meeting-body .bg-white\/15 { background-color: var(--lv-soft) !important; }
    .mx-meeting-body .hover\:bg-slate-600\/90:hover,
    .mx-meeting-body .hover\:bg-slate-600:hover,
    .mx-meeting-body .hover\:bg-slate-700\/80:hover,
    .mx-meeting-body .hover\:bg-slate-700\/70:hover,
    .mx-meeting-body .hover\:bg-slate-700:hover,
    .mx-meeting-body .hover\:bg-white\/15:hover { background-color: var(--lv-soft-2) !important; }
    .mx-meeting-body .bg-slate-900\/98,
    .mx-meeting-body .bg-slate-900,
    .mx-meeting-body .bg-slate-800\/95,
    .mx-meeting-body .bg-slate-800 {
        background-color: var(--lv-surface) !important;
        box-shadow: var(--lv-shadow-lg);
    }
    .mx-meeting-body .bg-slate-800\/70 { background-color: var(--lv-soft) !important; }
    .mx-meeting-body .bg-slate-950\/75,
    .mx-meeting-body .bg-slate-950\/65 { background-color: rgba(15, 27, 61, 0.38) !important; }
    .mx-meeting-body .border-slate-600,
    .mx-meeting-body .border-slate-600\/80,
    .mx-meeting-body .border-slate-700\/90,
    .mx-meeting-body .border-slate-700\/80,
    .mx-meeting-body .border-slate-700\/50,
    .mx-meeting-body .border-white\/15,
    .mx-meeting-body .hover\:border-slate-600\/80:hover { border-color: var(--lv-line) !important; }
    .mx-meeting-body .ring-white\/5 { --tw-ring-color: var(--lv-line) !important; }
    .mx-meeting-body .bg-white\/15.w-px,
    .mx-meeting-body .bg-slate-600\/50.w-px { background-color: var(--lv-line) !important; box-shadow: none; }
    .mx-meeting-body .text-slate-100,
    .mx-meeting-body .text-slate-200,
    .mx-meeting-body .group:hover .group-hover\:text-white,
    .mx-meeting-room-header .text-white:not([class*="bg-rose"]):not([class*="bg-emerald-6"]):not([class*="bg-amber-6"]):not(.bg-cyan-500) { color: var(--lv-ink) !important; }
    .mx-meeting-body .text-slate-300,
    .mx-meeting-body .text-slate-400 { color: var(--lv-ink-2) !important; }
    .mx-meeting-body .text-slate-500,
    .mx-meeting-body .text-white\/50 { color: var(--lv-ink-3) !important; }
    .mx-meeting-body .text-amber-200,
    .mx-meeting-body .text-amber-100 { color: #A15C00 !important; }
    .mx-meeting-body .bg-amber-500\/20,
    .mx-meeting-body .bg-amber-500\/15 { background-color: #FFF4DB !important; }
    .mx-meeting-body .border-amber-500\/30,
    .mx-meeting-body .border-amber-500\/40 { border-color: #FFD88A !important; }
    .mx-meeting-body .text-emerald-200,
    .mx-meeting-body .text-emerald-50,
    .mx-meeting-body .text-emerald-400 { color: #0B8A55 !important; }
    .mx-meeting-body .bg-emerald-500\/15,
    .mx-meeting-body .bg-emerald-500\/10 { background-color: #E7F8F0 !important; }
    .mx-meeting-body .border-emerald-500\/30,
    .mx-meeting-body .border-emerald-500\/25,
    .mx-meeting-body .border-emerald-400\/60 { border-color: #BFEBD6 !important; }
    .mx-meeting-body .text-sky-200 { color: #2352D8 !important; }
    .mx-meeting-body .bg-sky-500\/20 { background-color: #E8EEFF !important; }
    .mx-meeting-body .border-sky-500\/30 { border-color: #C4D0FF !important; }
    .mx-meeting-body .text-cyan-100,
    .mx-meeting-body .text-cyan-300,
    .mx-meeting-body .text-cyan-400,
    .mx-meeting-body .group:hover .group-hover\:text-cyan-400\/90 { color: #0A8F9C !important; }
    .mx-meeting-body .bg-cyan-500\/15,
    .mx-meeting-body .bg-cyan-500\/10,
    .mx-meeting-body .bg-cyan-600\/20 { background-color: #DFF7F8 !important; }
    .mx-meeting-body .hover\:bg-cyan-600\/30:hover { background-color: #CCF1F3 !important; }
    .mx-meeting-body .border-cyan-500\/20,
    .mx-meeting-body .border-cyan-500\/35,
    .mx-meeting-body .hover\:border-cyan-500\/35:hover { border-color: #A6E5EA !important; }
    .mx-meeting-body .text-rose-200,
    .mx-meeting-body .text-rose-300 { color: #D8264A !important; }
    .mx-meeting-body .bg-rose-600\/20,
    .mx-meeting-body .bg-rose-500\/15 { background-color: #FFE8ED !important; }
    .mx-meeting-body .border-rose-500\/30,
    .mx-meeting-body .border-rose-500\/40 { border-color: #FFC3CF !important; }
    .mx-meeting-body .bg-rose-600\/90,
    .mx-meeting-body .bg-rose-600 { background-color: var(--lv-coral) !important; }
    .mx-meeting-body .classroom-room-toolbar-btn { border-radius: 12px; }

    @media (max-width: 560px) {
        .mx-meeting-room-header { min-height: 3.25rem; }
        .mx-meeting-brand-name,
        .mx-meeting-code-chip { display: none; }
        .mx-btn-meeting { padding: 0.45rem 0.65rem; font-size: 0.78rem; }
    }
</style>
<?php endif; ?>
<?php /**PATH /Users/cityphone/Documents/math2go/resources/views/partials/classroom-meeting-theme.blade.php ENDPATH**/ ?>