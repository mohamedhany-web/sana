<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="<?php echo e(config('brand.colors.blue')); ?>">
    <title><?php echo e($meeting->title ?: $meeting->code); ?> — <?php echo e(config('brand.name', 'math2go')); ?> Classroom</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <?php echo $__env->make('partials.classroom-meeting-theme', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <style>
        html, body {
            height: 100%;
            height: 100dvh;
            margin: 0;
            overflow: hidden;
        }
        #jitsi-container {
            width: 100%;
            flex: 1;
            min-height: 0;
            height: 100%;
            max-height: 100%;
            background: #0b0b0b;
            overflow: hidden;
        }
        .room-body {
            position: relative;
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
            height: 100%;
            overflow: hidden;
        }
        #meeting-stage {
            flex: 1;
            min-height: 0;
            position: relative;
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        #permission-gate {
            position: fixed;
            inset: 0;
            z-index: 80;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: max(0.75rem, env(safe-area-inset-top)) 1rem max(0.75rem, env(safe-area-inset-bottom));
            overflow: auto;
            background:
                radial-gradient(ellipse 70% 50% at 70% 10%, rgba(14, 113, 235, 0.16), transparent 55%),
                linear-gradient(180deg, #1c1c1c 0%, #141414 100%);
        }
        #permission-gate.is-hidden { display: none !important; }
        #permission-gate .lk-prejoin {
            width: min(100%, 52rem);
            display: grid;
            grid-template-columns: 1fr;
            gap: 0;
            border-radius: 1.35rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: #2d2d2d;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.55);
            overflow: hidden;
            backdrop-filter: none;
        }
        #permission-gate .lk-prejoin-stage {
            position: relative;
            min-height: 14rem;
            background: #020617;
            aspect-ratio: 16 / 10;
            max-height: min(42vh, 22rem);
        }
        #permission-gate .lk-prejoin-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
            background: #020617;
        }
        #permission-gate .lk-prejoin-video.is-hidden { display: none; }
        #permission-gate .lk-prejoin-placeholder {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            background:
                radial-gradient(circle at 50% 35%, rgba(34, 211, 238, 0.12), transparent 55%),
                linear-gradient(180deg, #0f172a 0%, #020617 100%);
            color: #94a3b8;
        }
        #permission-gate .lk-prejoin-placeholder.is-hidden { display: none; }
        #permission-gate .lk-prejoin-avatar {
            width: 4.5rem;
            height: 4.5rem;
            border-radius: 1.15rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.55rem;
            font-weight: 800;
            color: #ecfeff;
            background: linear-gradient(145deg, #0ea5e9, #6366f1);
            box-shadow: 0 10px 28px rgba(14, 165, 233, 0.28);
        }
        #permission-gate .lk-prejoin-stage-foot {
            position: absolute;
            inset-inline: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.75rem 0.9rem;
            background: linear-gradient(transparent, rgba(2, 6, 23, 0.88));
        }
        #permission-gate .lk-prejoin-meter {
            flex: 1;
            height: 0.35rem;
            border-radius: 999px;
            background: rgba(148, 163, 184, 0.25);
            overflow: hidden;
            max-width: 9rem;
        }
        #permission-gate .lk-prejoin-meter > span {
            display: block;
            height: 100%;
            width: 0%;
            border-radius: inherit;
            background: linear-gradient(90deg, #22d3ee, #34d399);
            transition: width 60ms linear;
        }
        #permission-gate .lk-prejoin-toggles {
            display: inline-flex;
            gap: 0.45rem;
        }
        #permission-gate .lk-prejoin-toggle {
            width: 2.55rem;
            height: 2.55rem;
            border-radius: 0.85rem;
            border: 1px solid rgba(148, 163, 184, 0.28);
            background: rgba(15, 23, 42, 0.85);
            color: #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        #permission-gate .lk-prejoin-toggle:hover {
            background: rgba(30, 41, 59, 0.95);
            border-color: rgba(34, 211, 238, 0.35);
        }
        #permission-gate .lk-prejoin-toggle.is-off {
            color: #fda4af;
            border-color: rgba(244, 63, 94, 0.4);
            background: rgba(127, 29, 29, 0.35);
        }
        #permission-gate .lk-prejoin-panel {
            padding: 1.35rem 1.35rem 1.5rem;
            text-align: start;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        #permission-gate .lk-prejoin-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.85rem;
            color: #67e8f9;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        #permission-gate .lk-prejoin-brand img {
            width: 1.35rem;
            height: 1.35rem;
            border-radius: 0.4rem;
            object-fit: contain;
        }
        #permission-gate .lk-prejoin-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 0.85rem;
        }
        #permission-gate .lk-prejoin-meta .chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 600;
            border: 1px solid rgba(148, 163, 184, 0.22);
            background: rgba(30, 41, 59, 0.65);
            color: #cbd5e1;
            max-width: 100%;
        }
        #permission-gate .lk-prejoin-meta .chip strong {
            color: #f8fafc;
            font-weight: 700;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 14rem;
        }
        #permission-gate .lk-prejoin-title {
            margin: 0 0 0.45rem;
            color: #f8fafc;
            font-size: clamp(1.15rem, 2.6vw, 1.45rem);
            font-weight: 800;
            line-height: 1.35;
        }
        #permission-gate .lk-prejoin-desc {
            margin: 0 0 1.1rem;
            color: #94a3b8;
            font-size: 0.875rem;
            line-height: 1.7;
        }
        #permission-gate .lk-prejoin-desc strong { color: #e2e8f0; font-weight: 700; }
        #permission-gate .lk-prejoin-actions {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }
        #permission-gate .lk-prejoin-actions > button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 2.85rem;
            padding: 0.7rem 1rem;
            border-radius: 0.9rem;
            font-size: 0.92rem;
            font-weight: 700;
            transition: background 0.15s ease, border-color 0.15s ease, opacity 0.15s ease, transform 0.12s ease;
        }
        #permission-gate .lk-prejoin-actions > button:active { transform: translateY(1px); }
        #permission-gate #btn-request-media {
            background: #0e71eb;
            color: #fff;
            border: 1px solid transparent;
            box-shadow: 0 10px 24px rgba(14, 113, 235, 0.32);
        }
        #permission-gate #btn-request-media:hover { background: #0c63d0; }
        #permission-gate #btn-request-media:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }
        #permission-gate #btn-join-without-media {
            background: rgba(15, 23, 42, 0.55);
            color: #e2e8f0;
            border: 1px solid rgba(148, 163, 184, 0.35);
        }
        #permission-gate #btn-join-without-media:hover {
            background: rgba(30, 41, 59, 0.9);
            border-color: rgba(148, 163, 184, 0.55);
        }
        #permission-gate #permission-help {
            margin: 0.85rem 0 0;
            min-height: 1.25rem;
            font-size: 0.75rem;
            line-height: 1.55;
            color: #64748b;
        }
        #permission-gate #permission-help.is-error { color: #fda4af; }
        #permission-gate #permission-help.is-ok { color: #6ee7b7; }
        #permission-gate .lk-prejoin-tip {
            margin-top: 0.75rem;
            font-size: 0.7rem;
            color: #64748b;
            line-height: 1.5;
        }
        @media (min-width: 800px) {
            #permission-gate .lk-prejoin {
                grid-template-columns: 1.15fr 1fr;
                align-items: stretch;
            }
            #permission-gate .lk-prejoin-stage {
                aspect-ratio: auto;
                min-height: 100%;
                max-height: none;
                height: 100%;
            }
            #permission-gate .lk-prejoin-panel {
                padding: 1.75rem 1.65rem;
            }
            #permission-gate .lk-prejoin-actions {
                flex-direction: column;
            }
        }
        @media (max-height: 720px) {
            #permission-gate .lk-prejoin-stage { max-height: min(34vh, 16rem); }
            #permission-gate .lk-prejoin-panel { padding-top: 1rem; padding-bottom: 1.1rem; }
            #permission-gate .lk-prejoin-desc { margin-bottom: 0.8rem; }
        }

        /* ═══ math2go Live Light — شاشة الإذن وما قبل الدخول (تصميم فقط) ═══ */
        #permission-gate {
            background:
                radial-gradient(40rem 24rem at 95% -10%, rgba(124, 77, 255, 0.18), transparent 70%),
                radial-gradient(36rem 22rem at -8% 108%, rgba(0, 184, 169, 0.16), transparent 70%),
                var(--lv-bg, #F4F7FD);
        }
        #permission-gate .lk-prejoin {
            background: var(--lv-surface, #fff);
            border: 1px solid var(--lv-line, #E1E8F4);
            border-radius: 28px;
            box-shadow: var(--lv-shadow-lg, 0 24px 60px rgba(31,45,110,.16));
            width: min(100%, 62rem);
            padding: 0.75rem;
            gap: 0.75rem;
        }
        #permission-gate .lk-prejoin-stage {
            border-radius: 22px;
            overflow: hidden;
            background: linear-gradient(135deg, #3D5AFE 0%, #7C4DFF 55%, #00B8A9 120%);
        }
        #permission-gate .lk-prejoin-stage::after {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background: radial-gradient(18rem 12rem at 80% 10%, rgba(255,255,255,.22), transparent 70%);
        }
        #permission-gate .lk-prejoin-video { border-radius: 22px; position: relative; z-index: 1; }
        #permission-gate .lk-prejoin-placeholder { position: relative; z-index: 1; background: transparent; }
        .mx-meeting-body #jitsi-container,
        .mx-meeting-body #meeting-stage { background: var(--lv-bg, #F4F7FD); }
        #mx-record-dd-panel,
        .pkg-features-dd-panel-inner { box-shadow: var(--lv-shadow-lg, 0 24px 60px rgba(31,45,110,.16)) !important; border-radius: 16px !important; }
        #permission-gate .lk-prejoin-placeholder .text-slate-300 { color: #fff !important; font-weight: 600; }
        #permission-gate .lk-prejoin-placeholder .text-slate-500 { color: rgba(255,255,255,.82) !important; }
        #permission-gate .lk-prejoin-avatar {
            background: #fff; color: #3D5AFE; font-weight: 800;
            box-shadow: 0 0 0 8px rgba(255,255,255,.18), 0 16px 40px rgba(15,27,61,.25);
        }
        #permission-gate .lk-prejoin-stage-foot {
            z-index: 2;
            background: linear-gradient(transparent, rgba(15, 27, 61, 0.35));
        }
        #permission-gate .lk-prejoin-meter { background: rgba(255,255,255,.35); border-radius: 999px; }
        #permission-gate .lk-prejoin-meter > span { background: #7CF5C3; border-radius: 999px; }
        #permission-gate .lk-prejoin-toggle {
            width: 50px; height: 50px; border-radius: 50%; border: 0;
            background: #fff; color: var(--lv-ink, #0F1B3D);
            box-shadow: 0 8px 20px rgba(15,27,61,.18);
        }
        #permission-gate .lk-prejoin-toggle:hover { background: #F4F7FD; transform: translateY(-1px); }
        #permission-gate .lk-prejoin-toggle.is-off { background: var(--lv-coral, #FF4D6D); color: #fff; }
        #permission-gate .lk-prejoin-panel { color: var(--lv-ink, #0F1B3D); padding: 1.5rem 1.4rem; }
        #permission-gate .lk-prejoin-brand { color: var(--lv-ink, #0F1B3D); font-weight: 700; }
        #permission-gate .lk-prejoin-brand img { border-radius: 10px; }
        #permission-gate .lk-prejoin-meta .chip {
            background: var(--lv-soft, #EEF3FC); border: 1px solid var(--lv-line, #E1E8F4);
            border-radius: 999px; color: var(--lv-ink-2, #56647F);
        }
        #permission-gate .lk-prejoin-meta .chip strong { color: var(--lv-ink, #0F1B3D); }
        #permission-gate .lk-prejoin-meta .chip .fa-video { color: var(--lv-primary, #3D5AFE) !important; }
        #permission-gate .lk-prejoin-meta .chip .text-slate-400 { color: var(--lv-ink-3, #8C99B3) !important; }
        #permission-gate .lk-prejoin-title {
            color: var(--lv-ink, #0F1B3D); font-weight: 800; letter-spacing: -0.01em;
            font-size: clamp(1.45rem, 3.4vw, 1.95rem);
        }
        #permission-gate .lk-prejoin-desc { color: var(--lv-ink-2, #56647F); line-height: 1.85; }
        #permission-gate .lk-prejoin-desc strong { color: var(--lv-ink, #0F1B3D); }
        #permission-gate .lk-prejoin-actions > button {
            border-radius: 14px; min-height: 52px; font-weight: 700; font-size: 0.98rem;
            transition: transform .15s, box-shadow .15s, filter .15s;
        }
        #permission-gate #btn-request-media {
            background: var(--lv-grad, linear-gradient(135deg,#3D5AFE,#7C4DFF)); color: #fff; border: 0;
            box-shadow: 0 14px 30px rgba(61, 90, 254, 0.32);
        }
        #permission-gate #btn-request-media:hover { background: var(--lv-grad, linear-gradient(135deg,#3D5AFE,#7C4DFF)); filter: brightness(1.06); transform: translateY(-1px); }
        #permission-gate #btn-join-without-media {
            background: var(--lv-surface, #fff); color: var(--lv-ink, #0F1B3D);
            border: 1.5px solid var(--lv-line, #E1E8F4);
        }
        #permission-gate #btn-join-without-media:hover { background: var(--lv-soft, #EEF3FC); border-color: #C9D4EA; }
        #permission-gate #permission-help { color: var(--lv-ink-3, #8C99B3); }
        #permission-gate #permission-help.is-error { color: #D8264A; }
        #permission-gate #permission-help.is-ok { color: #0B8A55; }
        #permission-gate .lk-prejoin-tip {
            color: var(--lv-ink-2, #56647F); background: var(--lv-soft, #EEF3FC);
            border-radius: 12px; padding: 0.6rem 0.8rem;
        }
        @media (max-width: 560px) {
            #permission-gate { padding-inline: 0.6rem; align-items: flex-start; }
            #permission-gate .lk-prejoin { border-radius: 22px; padding: 0.5rem; }
            #permission-gate .lk-prejoin-stage { border-radius: 18px; min-height: 16rem; max-height: none; }
            #permission-gate .lk-prejoin-panel { padding: 1.1rem 0.9rem 1rem; }
            #permission-gate .lk-prejoin-actions { flex-direction: column; }
            #permission-gate .lk-prejoin-actions > button { width: 100%; }
        }
        #jitsi-container iframe { width: 100% !important; height: 100% !important; border: none; }
        #wb-popup { z-index: 140; }
        /* عدم خلط display مع Tailwind: عند الإغلاق لا يبقى flex يتعارض مع hidden */
        #wb-popup.is-open {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* القوائم: fixed + فوق الدرج والـ iframe قدر الإمكان */
        #pkg-features-dd-panel,
        #mx-record-dd-panel {
            z-index: 220;
            will-change: auto;
        }
        #pkg-features-dd-panel.mx-dd-visible,
        #mx-record-dd-panel.mx-dd-visible {
            will-change: opacity;
        }
        #mx-record-dd-panel { box-shadow: 0 14px 36px rgba(0, 0, 0, 0.42), 0 0 0 1px rgba(148, 163, 184, 0.08); }
        #mx-classroom-nav-drawer { z-index: 205; }
        #mx-classroom-nav-drawer[data-open="1"] { visibility: visible !important; pointer-events: auto !important; }
        #mx-classroom-nav-drawer[data-open="1"] #mx-nav-drawer-backdrop { opacity: 1; pointer-events: auto; }
        #mx-classroom-nav-drawer[data-open="1"] #mx-nav-drawer-aside {
            transform: translateX(0) !important;
            pointer-events: auto;
        }
        .pkg-features-dd-panel-inner { box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(14, 113, 235, 0.08); }
        .mx-meeting-lesson .mx-meeting-room-header { min-height: 3rem; }
        .classroom-room-toolbar-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3125rem 0.625rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            line-height: 1.25;
            transition: background-color 0.15s, border-color 0.15s, color 0.15s;
        }
        @media (min-width: 640px) {
            .classroom-room-toolbar-btn { padding: 0.375rem 0.75rem; }
        }
        .mx-mobile-toolbar-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .mx-mobile-toolbar-scroll::-webkit-scrollbar {
            display: none;
        }
        #pkg-features-dd-btn:focus-visible {
            outline: none;
            box-shadow: 0 0 0 2px rgba(15, 23, 42, 0.9), 0 0 0 4px rgba(34, 211, 238, 0.35);
        }
        #wb-popup-stage { min-height: 50vh; }
        .classroom-excalidraw-host {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }
        .classroom-excalidraw-host .excalidraw {
            --color-surface-lowest: #0f172a;
        }
        /* math2go Whiteboard: مكتبة + روابط وخدمات خارجية داخل واجهة اللوحة */
        .mx-m2g-whiteboard .excalidraw .layer-ui__library,
        .mx-m2g-whiteboard .excalidraw .layer-ui__library-message,
        .mx-m2g-whiteboard .excalidraw .library-menu,
        .mx-m2g-whiteboard .excalidraw .library-menu-dropdown-container,
        .mx-m2g-whiteboard .excalidraw .library-menu-dropdown-container--in-heading,
        .mx-m2g-whiteboard .excalidraw .library-menu-items-container,
        .mx-m2g-whiteboard .excalidraw .library-menu-control-buttons,
        .mx-m2g-whiteboard .excalidraw .library-menu-control-buttons--at-bottom,
        .mx-m2g-whiteboard .excalidraw .library-menu-browse-button,
        .mx-m2g-whiteboard .excalidraw .library-menu-items-private-library-container,
        .mx-m2g-whiteboard .excalidraw .library-actions-counter,
        .mx-m2g-whiteboard .excalidraw .single-library-item,
        .mx-m2g-whiteboard .excalidraw .single-library-item-wrapper,
        .mx-m2g-whiteboard .excalidraw .library-unit,
        .mx-m2g-whiteboard .excalidraw .selected-library-items,
        .mx-m2g-whiteboard .excalidraw [class*="publish-library"] {
            display: none !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }
        /* قائمة البرغر: روابط خارجية (GitHub / Discord / Twitter …) + عنوان المجموعة */
        .mx-m2g-whiteboard .excalidraw .dropdown-menu a.dropdown-menu-item[href^="http://"],
        .mx-m2g-whiteboard .excalidraw .dropdown-menu a.dropdown-menu-item[href^="https://"] {
            display: none !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }
        .mx-m2g-whiteboard .excalidraw .dropdown-menu .dropdown-menu-group:has(a.dropdown-menu-item[href^="http"]) {
            display: none !important;
        }
        .mx-m2g-whiteboard .excalidraw .dropdown-menu .dropdown-menu-group:has(a.dropdown-menu-item[href^="https"]) {
            display: none !important;
        }
        /* مساعدة: شريط المدونة والتوثيق وGitHub */
        .mx-m2g-whiteboard .excalidraw .HelpDialog__header {
            display: none !important;
        }
        /* تعاون مباشر (خوادم خارجية) */
        .mx-m2g-whiteboard .excalidraw [data-testid="collab-button"] {
            display: none !important;
            pointer-events: none !important;
        }
        /* شاشة الترحيب: شعار Excalidraw وروابط ترحيب خارجية */
        .mx-m2g-whiteboard .excalidraw .ExcalidrawLogo,
        .mx-m2g-whiteboard .excalidraw .welcome-screen-center__logo {
            display: none !important;
            pointer-events: none !important;
        }
        .mx-m2g-whiteboard .excalidraw a.welcome-screen-menu-item[href^="http://"],
        .mx-m2g-whiteboard .excalidraw a.welcome-screen-menu-item[href^="https://"] {
            display: none !important;
            pointer-events: none !important;
        }
        /* حوارات محددة: روابط خارجية (بدون لمس نوافذ رابط الشكل على العناصر) */
        .mx-m2g-whiteboard .excalidraw .ExportDialog a[href^="http://"],
        .mx-m2g-whiteboard .excalidraw .ExportDialog a[href^="https://"],
        .mx-m2g-whiteboard .excalidraw .ImageExportModal a[href^="http://"],
        .mx-m2g-whiteboard .excalidraw .ImageExportModal a[href^="https://"],
        .mx-m2g-whiteboard .excalidraw .OverwriteConfirm a[href^="http://"],
        .mx-m2g-whiteboard .excalidraw .OverwriteConfirm a[href^="https://"],
        .mx-m2g-whiteboard .excalidraw [class*="publish-library"] a[href^="http://"],
        .mx-m2g-whiteboard .excalidraw [class*="publish-library"] a[href^="https://"],
        .mx-m2g-whiteboard .excalidraw .HelpDialog a[href^="http://"],
        .mx-m2g-whiteboard .excalidraw .HelpDialog a[href^="https://"] {
            display: none !important;
            pointer-events: none !important;
            visibility: hidden !important;
        }
        .classroom-excalidraw-loading {
            position: absolute;
            inset: 0;
            z-index: 5;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(15,23,42,0.75);
            color: #94a3b8;
            font-size: 14px;
        }
    </style>
</head>
<body class="mx-meeting-body<?php echo e(!empty($isLessonMeeting) ? ' mx-meeting-lesson' : ''); ?>">
<?php
    $academicObserverMode = !empty($academicObserverMode);
    $rp = $routePrefix ?? 'instructor.';
    $audioReportEnabled = (bool) config('classroom.audio_report_enabled', false);
    $hideManualRecording = !empty($isLessonMeeting)
        || !empty($serverRecordingActive)
        || str_starts_with((string) $rp, 'instructor.');
    $platformName = config('brand.name', config('app.name', 'math2go'));
    $logoUrl = \App\Services\AdminPanelBranding::logoPublicUrl();
    if ($academicObserverMode) {
        $roomExitUrl = $academicObserverExitUrl ?? route('employee.dashboard');
    } else {
        $roomExitUrl = route($rp.'classroom.show', $meeting);
    }
?>
    
    <header class="mx-meeting-room-header min-h-14 shrink-0 flex flex-col gap-2 md:flex-row md:items-center md:justify-between md:gap-2">
        <div class="flex items-center justify-between gap-2 w-full min-w-0 md:w-auto md:flex-1 md:justify-start">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
            <a href="<?php echo e($roomExitUrl); ?>" class="mx-meeting-brand-link shrink-0">
                <span class="mx-meeting-brand-icon w-8 h-8 sm:w-9 sm:h-9">
                    <?php if($logoUrl): ?>
                        <img src="<?php echo e($logoUrl); ?>" alt="">
                    <?php else: ?>
                        <i class="fas fa-video text-sm"></i>
                    <?php endif; ?>
                </span>
                <span class="mx-meeting-brand-name text-[11px] sm:text-sm truncate max-w-[6.5rem] sm:max-w-[8rem] md:max-w-none"><?php echo e($platformName); ?></span>
            </a>
            <span class="w-px h-5 bg-white/15 hidden sm:block shrink-0"></span>
            <div class="flex items-center gap-1.5 min-w-0">
                <span class="mx-meeting-live-dot mx-meeting-live-dot--green shrink-0"></span>
                <span class="mx-meeting-title text-xs sm:text-sm"><?php echo e($meeting->title ?: __('غرفة ') . $meeting->code); ?></span>
                <span class="mx-meeting-code-chip shrink-0 hidden sm:inline-flex items-center gap-1" title="<?php echo e(__('اتصال مشفّر')); ?>">
                    <i class="fas fa-lock text-[9px] opacity-80"></i><?php echo e($meeting->code); ?>

                </span>
            </div>
            </div>
            <button type="button" id="mx-nav-drawer-toggle" class="md:hidden shrink-0 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-white hover:bg-white/15 transition-colors" aria-expanded="false" aria-controls="mx-classroom-nav-drawer" title="<?php echo e(__('أدوات الغرفة')); ?>">
                <i class="fas fa-bars text-lg" aria-hidden="true"></i>
            </button>
        </div>
        <div id="mx-toolbar-desktop-slot" class="hidden md:block w-full md:w-auto mx-mobile-toolbar-scroll overflow-x-auto overflow-y-visible pb-0.5 md:pb-0 touch-pan-x">
        <div id="mx-classroom-toolbar-inner" class="flex w-full flex-col items-stretch gap-3 md:w-auto md:min-w-max md:flex-row md:flex-nowrap md:items-center md:justify-end md:gap-1 md:gap-2 md:max-w-[min(100%,42rem)] lg:max-w-none pe-1 ps-0.5">
            <div class="flex flex-wrap items-center gap-1.5 md:flex-nowrap">
            <span class="hidden sm:inline-flex text-slate-300 text-[10px] sm:text-[11px] px-1.5 py-0.5 rounded-md bg-slate-700/80 whitespace-nowrap">
 <?php echo e(__('طلاب:')); ?> <?php echo e((int) ($meeting->max_participants ?? 25)); ?>

            </span>
            <span class="inline-flex sm:hidden text-amber-200 text-[10px] px-1.5 py-0.5 rounded-md bg-amber-500/20 border border-amber-500/30 whitespace-nowrap" id="meeting-timer-chip-mobile">
                <?php echo e((int) $effectiveDurationMinutes); ?> د
            </span>
            <span class="hidden sm:inline-flex text-amber-200 text-[10px] sm:text-[11px] px-1.5 py-0.5 rounded-md bg-amber-500/20 border border-amber-500/30 whitespace-nowrap" id="meeting-timer-chip">
 <?php echo e(__('مدة الاجتماع:')); ?> <?php echo e((int) $effectiveDurationMinutes); ?> دقيقة (حد الباقة <?php echo e((int) $maxDurationMinutes); ?>)
            </span>
            <?php if(!empty($hideManualRecording)): ?>
            <span class="inline-flex items-center gap-1.5 text-emerald-200 text-[10px] sm:text-[11px] px-1.5 py-0.5 rounded-md bg-emerald-500/15 border border-emerald-500/30 whitespace-nowrap" title="<?php echo e(__('التسجيل يعمل تلقائياً')); ?>">
                <i class="fas fa-circle text-[7px] text-rose-400"></i>
                يتم التسجيل تلقائياً
            </span>
            <?php endif; ?>
            <?php if (! (!empty($hideManualRecording))): ?>
            <span class="hidden text-sky-200 text-[10px] sm:text-[11px] px-1.5 py-0.5 rounded-md bg-sky-500/20 border border-sky-500/30 max-w-[10rem] sm:max-w-[14rem] truncate" id="record-status-chip"></span>
            <?php endif; ?>
            </div>
            <span class="hidden xl:block w-px h-4 bg-slate-600/50 shrink-0 rounded-full" aria-hidden="true"></span>
            <div class="flex w-full flex-col gap-2 md:w-auto md:flex-row md:flex-nowrap md:items-center md:justify-end md:gap-1.5">
            <?php if (! ($academicObserverMode)): ?>
            <?php if(!empty($subscriptionFeatureMenuItems)): ?>
            <div class="relative w-full shrink-0 md:w-auto" id="pkg-features-dd-wrap">
                <button type="button" id="pkg-features-dd-btn" class="classroom-room-toolbar-btn w-full justify-between bg-slate-700/80 hover:bg-slate-600/90 text-slate-100 border border-slate-600 hover:border-cyan-500/35 md:w-auto md:max-w-[11rem] lg:max-w-none" aria-expanded="false" aria-haspopup="true" title="<?php echo e(__('مزايا اشتراكك — تفتح في تاب جديد')); ?>">
                    <span class="flex h-6 w-6 sm:h-7 sm:w-7 shrink-0 items-center justify-center rounded-md bg-cyan-500/15 text-cyan-400 border border-cyan-500/20">
                        <i class="fas fa-layer-group text-[11px] sm:text-xs"></i>
                    </span>
                    <span class="flex min-w-0 flex-1 flex-col items-stretch text-right leading-tight">
                        <span class="truncate font-semibold text-slate-100 text-[11px] sm:text-xs"><?php echo e(__('مزايا الباقة')); ?></span>
                        <?php if(!empty($subscriptionPackageLabel)): ?>
                        <span class="truncate text-[9px] sm:text-[10px] font-normal text-slate-400"><?php echo e($subscriptionPackageLabel); ?></span>
                        <?php else: ?>
                        <span class="text-[9px] sm:text-[10px] font-normal text-slate-500"><?php echo e(__('اشتراكك النشط')); ?></span>
                        <?php endif; ?>
                    </span>
                    <i class="fas fa-chevron-down text-[9px] text-slate-400 shrink-0 transition-transform duration-200" id="pkg-features-dd-chevron" aria-hidden="true"></i>
                </button>
                <div id="pkg-features-dd-panel" class="pkg-features-dd-panel-inner hidden w-[min(100vw-2rem,19.5rem)] max-w-[calc(100vw-1rem)] rounded-xl border border-slate-600 bg-slate-900/98 backdrop-blur-md overflow-hidden" role="menu">
                    <div class="px-3 py-2.5 border-b border-slate-700/90 bg-slate-800/70 flex items-start gap-2">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-cyan-500/10 text-cyan-400">
                            <i class="fas fa-arrow-up-left-from-square text-[10px]"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-slate-200 m-0 leading-snug"><?php echo e(__('روابط سريعة')); ?></p>
                            <p class="text-[11px] text-slate-500 m-0 mt-0.5 leading-relaxed"><?php echo e(__('كل رابط يُفتح في نافذة جديدة دون إغلاق الاجتماع.')); ?></p>
                        </div>
                    </div>
                    <div class="max-h-[min(58vh,20rem)] overflow-y-auto py-1.5 px-1">
                        <?php $__currentLoopData = $subscriptionFeatureMenuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($item['url']); ?>" target="_blank" rel="noopener noreferrer" role="menuitem" class="group flex items-center gap-3 px-2.5 py-2 mx-0.5 rounded-lg text-slate-200 hover:bg-slate-700/70 transition-colors border border-transparent hover:border-slate-600/80">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg <?php echo e($item['icon_bg']); ?> <?php echo e($item['icon_text']); ?> ring-1 ring-white/5 group-hover:ring-cyan-500/15 transition-[box-shadow]">
                                <i class="fas <?php echo e($item['icon']); ?> text-sm"></i>
                            </span>
                            <span class="min-w-0 flex-1 text-sm font-medium leading-snug text-right group-hover:text-white"><?php echo e($item['label']); ?></span>
                            <i class="fas fa-arrow-up-left-from-square text-slate-500 group-hover:text-cyan-400/90 text-[11px] shrink-0 transition-colors"></i>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php if (! (!empty($hideManualRecording))): ?>
            <div class="relative flex w-full flex-wrap items-center gap-2 md:inline-flex md:w-auto md:flex-nowrap md:gap-0" id="mx-record-dd-wrap">
                <div id="mx-record-idle-wrap" class="inline-flex w-full min-w-0 items-center rounded-lg border border-slate-600 overflow-hidden bg-slate-700/80 hover:bg-slate-600/90 transition-colors md:w-auto">
                    <button type="button" id="btn-record-menu" class="classroom-room-toolbar-btn w-full min-w-0 justify-between rounded-none border-0 bg-transparent text-slate-200 hover:bg-transparent md:w-auto" title="<?php echo e($audioReportEnabled ? __('تسجيل المحاضرة أو تقرير صوتي') : __('تسجيل المحاضرة')); ?>" aria-expanded="false" aria-haspopup="<?php echo e($audioReportEnabled ? 'true' : 'false'); ?>">
                        <i class="fas fa-circle-dot text-rose-400 text-[10px]" id="record-icon-idle"></i>
                        <span id="record-label-idle" class="min-w-0 flex-1 truncate sm:max-w-[9.5rem] lg:max-w-none"><?php echo e($audioReportEnabled ? __('تسجيل أو تقرير') : __('تسجيل المحاضرة')); ?></span>
                        <?php if($audioReportEnabled): ?>
                        <i class="fas fa-chevron-down text-[9px] text-slate-400 shrink-0 transition-transform duration-200" id="record-dd-chevron" aria-hidden="true"></i>
                        <?php endif; ?>
                    </button>
                </div>
                <button type="button" id="btn-record-stop" class="hidden classroom-room-toolbar-btn w-full justify-center rounded-lg bg-rose-600/90 hover:bg-rose-600 text-white font-semibold border border-rose-500/40 shadow-sm shadow-rose-900/25 md:w-auto md:max-w-[11rem]" title="<?php echo e(__('إيقاف التسجيل')); ?>">
                    <i class="fas fa-stop text-[10px] shrink-0" id="record-icon-active"></i>
                    <span id="record-label-active" class="truncate text-right"><?php echo e(__('إيقاف')); ?></span>
                </button>
                <button type="button" id="btn-lecture-add-screen" class="hidden classroom-room-toolbar-btn w-full justify-center rounded-lg bg-cyan-600/20 hover:bg-cyan-600/30 text-cyan-100 font-medium border border-cyan-500/35 md:w-auto md:max-w-[13rem]" title="<?php echo e(__('إضافة تبويب الاجتماع أو الشاشة إلى الفيديو المسجّل')); ?>">
                    <i class="fas fa-desktop text-[10px] shrink-0 text-cyan-300"></i>
                    <span class="truncate hidden sm:inline"><?php echo e(__('إضافة شاشة للتسجيل')); ?></span><span class="sm:hidden">+شاشة</span>
                </button>
                <div id="mx-record-dd-panel" class="hidden w-[min(100vw-1.5rem,18.5rem)] max-w-[calc(100vw-1rem)] rounded-lg border border-slate-600 bg-slate-900/98 backdrop-blur-md overflow-hidden" role="menu">
                    <p class="px-2.5 py-1.5 text-[10px] leading-snug text-slate-500 border-b border-slate-700/80 m-0"><?php echo e(__('يبدأ التسجيل بالصوت فقط. أثناء التسجيل اضغط «إضافة شاشة للتسجيل» واختر')); ?> <strong class="text-slate-400"><?php echo e(__('تبويب الاجتماع')); ?></strong> <?php echo e(__('ليظهر العرض والمشاركة في الفيديو.')); ?></p>
                    <button type="button" role="menuitem" data-mx-rec-mode="lecture" class="w-full text-right px-2.5 py-2 text-xs text-slate-200 hover:bg-slate-700/80 border-0 <?php echo e($audioReportEnabled ? 'border-b border-slate-700/50' : ''); ?> bg-transparent cursor-pointer flex items-center gap-2">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-rose-500/15 text-rose-300"><i class="fas fa-display text-[11px]"></i></span>
                        <span class="min-w-0 flex-1 leading-snug"><strong class="block text-slate-100 text-xs"><?php echo e(__('تسجيل المحاضرة')); ?></strong><span class="text-[10px] text-slate-500"><?php echo e(__('فيديو (اختياري) + ميكروفون')); ?></span></span>
                    </button>
                    <?php if($audioReportEnabled): ?>
                    <button type="button" role="menuitem" data-mx-rec-mode="report" class="w-full text-right px-2.5 py-2 text-xs text-slate-200 hover:bg-slate-700/80 border-0 bg-transparent cursor-pointer flex items-center gap-2">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-cyan-500/15 text-cyan-300"><i class="fas fa-file-audio text-[11px]"></i></span>
                        <span class="min-w-0 flex-1 leading-snug"><strong class="block text-slate-100 text-xs"><?php echo e(__('إنشاء تقرير')); ?></strong><span class="text-[10px] text-slate-500"><?php echo e(__('صوت فقط')); ?></span></span>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            <?php if (! (!empty($isLessonMeeting))): ?>
            <button type="button" id="btn-classroom-copy-join" class="classroom-room-toolbar-btn w-full justify-center gap-2 bg-slate-700/80 hover:bg-slate-600 text-slate-200 border border-slate-600 md:w-auto md:justify-start" title="<?php echo e(__('نسخ رابط الانضمام')); ?>" data-join-url="<?php echo e(url('classroom/join/' . $meeting->code)); ?>">
                <i class="fas fa-link text-[10px] btn-copy-join-ic"></i>
                <span class="btn-copy-join-tx min-w-0 truncate"><?php echo e(__('مشاركة الرابط')); ?></span>
                <span class="btn-copy-join-tx-sm hidden min-w-0 truncate" aria-hidden="true"><?php echo e(__('رابط')); ?></span>
            </button>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route($rp.'classroom.end', $meeting)); ?>" class="inline w-full shrink-0 md:w-auto" id="mx-end-meeting-form">
                <?php echo csrf_field(); ?>
                <button type="submit" id="mx-end-meeting-btn" class="classroom-room-toolbar-btn w-full justify-center bg-rose-600 hover:bg-rose-500 text-white font-semibold border border-rose-500/50 shadow-sm shadow-rose-900/20 md:w-auto md:justify-start">
                    <i class="fas fa-stop text-[10px]"></i><span class="hidden md:inline"><?php echo e(__('إنهاء الاجتماع')); ?></span><span class="md:hidden"><?php echo e(__('إنهاء')); ?></span>
                </button>
            </form>
            <?php else: ?>
            <span class="text-amber-200 text-[11px] px-2 py-1 rounded-md bg-amber-500/15 border border-amber-500/30 font-semibold">
                <i class="fas fa-eye-slash text-[10px] ms-0.5"></i> رقابة مخفية — لا تظهر في الجلسة
            </span>
            <?php endif; ?>
            </div>
        </div>
        </div>
    </header>

    
    <div id="mx-classroom-nav-drawer" class="md:hidden fixed inset-0 invisible pointer-events-none" data-open="0" aria-hidden="true">
        <div id="mx-nav-drawer-backdrop" class="absolute inset-0 bg-slate-950/65 opacity-0 transition-opacity duration-200 pointer-events-none" aria-hidden="true"></div>
        <aside id="mx-nav-drawer-aside" class="absolute end-0 top-0 flex h-full min-h-0 w-[min(20rem,calc(100vw-2.5rem))] max-w-[100vw] flex-col border-s border-slate-600/80 bg-slate-900 shadow-2xl transition-transform duration-200 ease-out ltr:translate-x-full rtl:-translate-x-full pointer-events-none pt-[max(0.5rem,env(safe-area-inset-top))]" role="dialog" aria-modal="true" aria-labelledby="mx-nav-drawer-title">
            <div class="flex items-center justify-between gap-2 border-b border-slate-700/80 px-3 py-2.5 shrink-0">
                <h2 id="mx-nav-drawer-title" class="text-sm font-bold text-white m-0 truncate"><?php echo e(__('أدوات الغرفة')); ?></h2>
                <button type="button" id="mx-nav-drawer-close" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-600 bg-slate-800 text-slate-200 hover:bg-slate-700 hover:text-white" aria-label="<?php echo e(__('إغلاق القائمة')); ?>">
                    <i class="fas fa-times text-sm" aria-hidden="true"></i>
                </button>
            </div>
            <div id="mx-toolbar-drawer-slot" class="flex min-h-0 flex-1 flex-col gap-3 overflow-y-auto overscroll-contain p-3 pb-[max(1rem,env(safe-area-inset-bottom))]"></div>
        </aside>
    </div>
    <script>
        (function () {
            var mq = window.matchMedia('(max-width: 767px)');
            var inner = document.getElementById('mx-classroom-toolbar-inner');
            var desk = document.getElementById('mx-toolbar-desktop-slot');
            var slot = document.getElementById('mx-toolbar-drawer-slot');
            var drawer = document.getElementById('mx-classroom-nav-drawer');
            var toggle = document.getElementById('mx-nav-drawer-toggle');
            var closeBtn = document.getElementById('mx-nav-drawer-close');
            var backdrop = document.getElementById('mx-nav-drawer-backdrop');
            var asideEl = document.getElementById('mx-nav-drawer-aside');

            function setDrawerOpen(open) {
                if (!drawer || !toggle) return;
                drawer.setAttribute('data-open', open ? '1' : '0');
                drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                document.body.classList.toggle('mx-classroom-drawer-open', !!open);
                if (open) {
                    try { window.dispatchEvent(new Event('resize')); } catch (e) {}
                }
            }

            function placeToolbar() {
                if (!inner || !desk || !slot) return;
                if (mq.matches) {
                    slot.appendChild(inner);
                } else {
                    desk.appendChild(inner);
                    setDrawerOpen(false);
                }
            }

            placeToolbar();
            if (typeof mq.addEventListener === 'function') {
                mq.addEventListener('change', placeToolbar);
            } else if (typeof mq.addListener === 'function') {
                mq.addListener(placeToolbar);
            }
            window.addEventListener('resize', placeToolbar);

            if (toggle) {
                toggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    setDrawerOpen(drawer.getAttribute('data-open') !== '1');
                });
            }
            if (closeBtn) closeBtn.addEventListener('click', function () { setDrawerOpen(false); });
            if (backdrop) {
                backdrop.addEventListener('click', function () { setDrawerOpen(false); });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setDrawerOpen(false);
            });
            document.addEventListener('mousedown', function (e) {
                if (!drawer || drawer.getAttribute('data-open') !== '1') return;
                if (toggle && toggle.contains(e.target)) return;
                if (backdrop && e.target === backdrop) {
                    setDrawerOpen(false);
                    return;
                }
                if (asideEl && asideEl.contains(e.target)) return;
                setDrawerOpen(false);
            }, true);
        })();
    </script>

    <div class="room-body">
    <?php
        $prejoinDisplayName = $jitsiDisplayName ?? ($user->name ?? __('مشارك'));
        $prejoinInitial = mb_strtoupper(mb_substr(trim((string) $prejoinDisplayName), 0, 1) ?: 'S');
        $prejoinMeetingTitle = $meeting->title ?: ('غرفة ' . $meeting->code);
    ?>
    
    <div id="permission-gate" class="<?php echo e(!empty($academicObserverMode) ? 'is-hidden' : ''); ?>" role="dialog" aria-modal="true" aria-labelledby="permission-gate-title">
        <div class="lk-prejoin">
            <div class="lk-prejoin-stage" aria-hidden="false">
                <video id="prejoin-video" class="lk-prejoin-video is-hidden" autoplay muted playsinline></video>
                <div id="prejoin-placeholder" class="lk-prejoin-placeholder">
                    <span class="lk-prejoin-avatar" id="prejoin-avatar"><?php echo e($prejoinInitial); ?></span>
                    <span class="text-sm font-medium text-slate-300"><?php echo e(__('معاينة الكاميرا')); ?></span>
                    <span class="text-xs text-slate-500 px-6 text-center leading-6"><?php echo e(__('فعّل الأجهزة لترى صورتك ومستوى الصوت قبل الدخول')); ?></span>
                </div>
                <div class="lk-prejoin-stage-foot">
                    <div class="lk-prejoin-meter" title="<?php echo e(__('مستوى الميكروفون')); ?>" aria-hidden="true">
                        <span id="prejoin-meter-fill"></span>
                    </div>
                    <div class="lk-prejoin-toggles">
                        <button type="button" id="prejoin-toggle-mic" class="lk-prejoin-toggle" title="<?php echo e(__('الميكروفون')); ?>" aria-pressed="true">
                            <i class="fas fa-microphone"></i>
                        </button>
                        <button type="button" id="prejoin-toggle-cam" class="lk-prejoin-toggle" title="<?php echo e(__('الكاميرا')); ?>" aria-pressed="true">
                            <i class="fas fa-video"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="lk-prejoin-panel">
                <div class="lk-prejoin-brand">
                    <?php if(!empty($logoUrl)): ?>
                        <img src="<?php echo e($logoUrl); ?>" alt="">
                    <?php else: ?>
                        <i class="fas fa-graduation-cap"></i>
                    <?php endif; ?>
                    <span><?php echo e($platformName); ?> Classroom</span>
                </div>
                <div class="lk-prejoin-meta">
                    <span class="chip"><i class="fas fa-video" style="color:#7eb6ff"></i><strong title="<?php echo e($prejoinMeetingTitle); ?>"><?php echo e($prejoinMeetingTitle); ?></strong></span>
                    <span class="chip"><i class="fas fa-lock text-slate-400"></i><?php echo e($meeting->code); ?></span>
                    <span class="chip"><i class="fas fa-user text-slate-400"></i><?php echo e($prejoinDisplayName); ?></span>
                </div>
                <h2 id="permission-gate-title" class="lk-prejoin-title"><?php echo e(__('جاهز للانضمام؟')); ?></h2>
                <p class="lk-prejoin-desc">
                    راجع الكاميرا والصوت مثل اجتماع زووم، ثم ادخل الحصة.
                    اسمح للمتصفح بالوصول إلى <strong><?php echo e(__('الميكروفون والكاميرا')); ?></strong> حتى يظهر صوتك وصورتك بوضوح.
                </p>
                <div class="lk-prejoin-actions">
                    <button type="button" id="btn-request-media">
                        <i class="fas fa-shield-halved"></i>
                        <span data-prejoin-cta><?php echo e(__('تفعيل الأجهزة')); ?></span>
                    </button>
                    <button type="button" id="btn-join-without-media">
                        <i class="fas fa-eye-slash"></i>
                        دخول بدون أجهزة
                    </button>
                </div>
                <p id="permission-help"></p>
                <p class="lk-prejoin-tip"><?php echo e(__('إن ظهر طلب الإذن من المتصفح، اختر «السماح». يمكنك أيضاً فتح رمز القفل بجانب الرابط لاحقاً.')); ?></p>
            </div>
        </div>
    </div>

    
    <div id="meeting-stage" class="flex-1 min-h-0 relative w-full">
        <main id="jitsi-container" class="flex-1 min-h-0 relative w-full" role="application" aria-label="<?php echo e(__('غرفة الاجتماع')); ?>"></main>
    </div>
    </div>

    
    <div id="mx-upload-modal" class="hidden fixed inset-0 z-[180] flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-sm" aria-hidden="true">
        <div class="w-full max-w-md rounded-2xl border border-slate-600 bg-slate-900 shadow-2xl p-5 sm:p-6" role="dialog" aria-labelledby="mx-upload-modal-title" aria-modal="true">
            <h3 id="mx-upload-modal-title" class="text-lg font-bold text-white m-0 mb-1"><?php echo e(__('جاري رفع التسجيل')); ?></h3>
            <p id="mx-upload-modal-sub" class="text-xs text-slate-500 m-0 mb-4"><?php echo e(__('يتم رفع وحفظ التسجيل. يمكنك تصغير هذه النافذة والمتابعة في الاجتماع.')); ?></p>
            <div class="h-2.5 rounded-full bg-slate-700 overflow-hidden mb-2">
                <div id="mx-upload-modal-bar" class="h-full w-0 bg-cyan-500 transition-[width] duration-150"></div>
            </div>
            <p id="mx-upload-modal-status" class="text-sm text-slate-300 mb-4 min-h-[2.75rem] whitespace-pre-wrap m-0"></p>
            <div class="flex flex-wrap gap-2">
                <button type="button" id="mx-upload-modal-bg" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-700 hover:bg-slate-600 text-slate-100 text-sm font-medium border border-slate-600"><?php echo e(__('متابعة في الخلفية')); ?></button>
                <button type="button" id="mx-upload-modal-retry" class="hidden inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-600/90 hover:bg-amber-600 text-white text-sm font-medium border border-amber-500/40"><?php echo e(__('إعادة المحاولة')); ?></button>
            </div>
        </div>
    </div>
    <button type="button" id="mx-upload-chip" class="hidden fixed bottom-4 start-4 z-[185] max-w-[min(calc(100vw-2rem),18rem)] inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-800/95 text-slate-100 text-xs font-medium border border-slate-600 shadow-xl hover:bg-slate-700 transition-colors" title="<?php echo e(__('عرض تقدم الرفع')); ?>">
        <i class="fas fa-cloud-arrow-up text-cyan-400"></i>
        <span id="mx-upload-chip-text" class="truncate"><?php echo e(__('رفع التسجيل')); ?></span>
    </button>

    <?php echo $__env->make('partials.livekit-room', [
        'livekitTokenUrl' => $livekitTokenUrl ?? route('livekit.classroom.token', $meeting),
        'livekitContainerId' => 'jitsi-container',
        'livekitAutoConnect' => false,
        'livekitInviteUrl' => !empty($isLessonMeeting) ? null : url('classroom/join/'.$meeting->code),
        'livekitExtraBody' => !empty($academicObserverMode)
            ? array_merge($livekitExtraBody ?? [], ['observe' => true])
            : ($livekitExtraBody ?? []),
        'livekitHiddenObserver' => !empty($academicObserverMode) || !empty($livekitHiddenObserver),
        'livekitOnReadyJs' => 'window.hasJoinedConference = true;',
        'livekitOnLeftJs' => 'if (window.__m2gHostIntentionalLeave) { if (window.isRecording && typeof window.stopBrowserRecording === "function") { window.stopBrowserRecording(); } if (window.roomExitUrl) { window.location.href = window.roomExitUrl; } }',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php
        $mxBp = rtrim((string) request()->getBasePath(), '/');
        $mxP = $mxBp !== '' ? $mxBp : '';
        $mxExBases = array_values(array_unique(array_filter([
            $mxP . '/mx-vendor/excalidraw/',
            '/mx-vendor/excalidraw/',
            $mxP . '/vendor/excalidraw/',
            '/vendor/excalidraw/',
        ])));
    ?>
    
    <script>
        /**
         * @param {HTMLElement} panel
         * @param {HTMLElement} alignEl — عنصر المحاذاة الأفقية (مثل الحاوية relative + end-0)
         * @param {HTMLElement} [topEl] — أسفل هذا العنصر يُفتح اللوح (افتراضياً alignEl)
         */
        window.mxPositionClassroomDropdown = function (panel, alignEl, topEl) {
            if (!panel || !alignEl) return;
            if (!topEl) topEl = alignEl;

            var gap = 6;
            var vw = window.innerWidth || document.documentElement.clientWidth || 0;
            var vh = window.innerHeight || document.documentElement.clientHeight || 0;
            var ar = alignEl.getBoundingClientRect();
            var tr = topEl.getBoundingClientRect();
            var rtl = ((document.documentElement.getAttribute('dir') || 'ltr').toLowerCase()) === 'rtl';

            panel.style.position = 'fixed';
            panel.style.zIndex = '220';

            var pw = panel.offsetWidth;

            var wantLeft = rtl ? ar.left : (ar.right - pw);
            if (wantLeft + pw > vw - 8) wantLeft = vw - 8 - pw;
            if (wantLeft < 8) wantLeft = 8;
            panel.style.left = wantLeft + 'px';
            panel.style.right = 'auto';

            var ph = panel.offsetHeight;
            var top = tr.bottom + gap;
            if (top + ph > vh - 8) top = tr.top - gap - ph;
            if (top < 8) top = 8;
            panel.style.top = top + 'px';
            panel.style.bottom = 'auto';
        };
        window.mxClearClassroomDropdownPosition = function (panel) {
            if (!panel) return;
            panel.classList.remove('mx-dd-visible');
            ['position', 'top', 'left', 'right', 'width', 'maxWidth', 'bottom', 'zIndex', 'opacity', 'transition', 'pointerEvents'].forEach(function (k) {
                panel.style[k] = '';
            });
        };
    </script>
    
    <script>
        (function() {
            function __(text) { return text; }
            var jitsiDomain = '<?php echo e($jitsiDomain); ?>';
            var roomName = '<?php echo e($meeting->room_name); ?>';
            var userName = <?php echo json_encode($jitsiDisplayName ?? $user->name); ?>;
            var userEmail = <?php echo json_encode($user->email ?? ''); ?>;
            var container = document.getElementById('jitsi-container');
            var loadingEl = document.getElementById('jitsi-loading');
            var errorEl = document.getElementById('jitsi-error');
            var meetingEndsAt = <?php echo json_encode(optional($meetingEndsAt)->toIso8601String()); ?>;
            var isLessonMeeting = <?php echo e(!empty($isLessonMeeting) ? 'true' : 'false'); ?>;
            var academicObserverMode = <?php echo e(!empty($academicObserverMode) ? 'true' : 'false'); ?>;
            var serverRecordingActive = <?php echo e(!empty($serverRecordingActive) ? 'true' : 'false'); ?>;
            var presenceHeartbeatUrl = <?php echo json_encode($presenceHeartbeatUrl ?? null); ?>;
            var presenceLeaveUrl = <?php echo json_encode($presenceLeaveUrl ?? null); ?>;
            var billedRunning = false;
            var billedSeconds = 0;
            var lastPresenceAt = Date.now();
            var plannedSeconds = <?php echo e((int) ($effectiveDurationMinutes ?? 60) * 60); ?>;
            var timerChip = document.getElementById('meeting-timer-chip');
            var timerChipMobile = document.getElementById('meeting-timer-chip-mobile');
            var mxMeetingId = <?php echo e((int) $meeting->id); ?>;
            var mxAudioReportEnabled = <?php echo e($audioReportEnabled ? 'true' : 'false'); ?>;
            var recordDdWrap = document.getElementById('mx-record-dd-wrap');
            var btnRecordMenu = document.getElementById('btn-record-menu');
            var btnRecordStop = document.getElementById('btn-record-stop');
            var endMeetingForm = document.getElementById('mx-end-meeting-form');
            var endMeetingBtn = document.getElementById('mx-end-meeting-btn');
            var recordIdleWrap = document.getElementById('mx-record-idle-wrap');
            var recordDdPanel = document.getElementById('mx-record-dd-panel');
            var recordDdChevron = document.getElementById('record-dd-chevron');
            var recordIconIdle = document.getElementById('record-icon-idle');
            var recordLabelIdle = document.getElementById('record-label-idle');
            var recordIconActive = document.getElementById('record-icon-active');
            var recordLabelActive = document.getElementById('record-label-active');
            var recordStatusChip = document.getElementById('record-status-chip');
            var mxUploadModal = document.getElementById('mx-upload-modal');
            var mxUploadModalBar = document.getElementById('mx-upload-modal-bar');
            var mxUploadModalStatus = document.getElementById('mx-upload-modal-status');
            var mxUploadModalTitle = document.getElementById('mx-upload-modal-title');
            var mxUploadModalSub = document.getElementById('mx-upload-modal-sub');
            var mxUploadModalBg = document.getElementById('mx-upload-modal-bg');
            var mxUploadModalRetry = document.getElementById('mx-upload-modal-retry');
            var mxUploadChip = document.getElementById('mx-upload-chip');
            var mxUploadChipText = document.getElementById('mx-upload-chip-text');
            var uploadRecordingUrl = '<?php echo e(route($rp . 'classroom.recording.upload', $meeting)); ?>';
            var presignRecordingUrl = '<?php echo e(route($rp . 'classroom.recording.presign', $meeting)); ?>';
            var completeRecordingUrl = '<?php echo e(route($rp . 'classroom.recording.complete', $meeting)); ?>';
            var presignAudioUrl = '<?php echo e(route($rp . 'classroom.recording-audio.presign', $meeting)); ?>';
            var uploadAudioUrl = '<?php echo e(route($rp . 'classroom.recording-audio.upload', $meeting)); ?>';
            var completeAudioUrl = '<?php echo e(route($rp . 'classroom.recording-audio.complete', $meeting)); ?>';
            var recordingUploadTabBaseUrl = '<?php echo e(route($rp . 'classroom.recording.upload-tab', $meeting)); ?>';
            var csrfToken = '<?php echo e(csrf_token()); ?>';
            var participantWbUrl = '<?php echo e(route($rp . 'classroom.participant-whiteboard', $meeting)); ?>';
            var mxClassroomGuestWbToggle = document.getElementById('mx-classroom-toggle-guest-wb');
            var mxClassroomGuestWbSaving = false;
            if (mxClassroomGuestWbToggle) {
                mxClassroomGuestWbToggle.addEventListener('change', function () {
                    if (mxClassroomGuestWbSaving) return;
                    mxClassroomGuestWbSaving = true;
                    var want = mxClassroomGuestWbToggle.checked;
                    fetch(participantWbUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                        body: JSON.stringify({ allow: want }),
                    }).then(function (r) {
                        if (!r.ok) mxClassroomGuestWbToggle.checked = !want;
                    }).catch(function () {
                        mxClassroomGuestWbToggle.checked = !want;
                    }).finally(function () {
                        mxClassroomGuestWbSaving = false;
                    });
                });
            }
            var btnClassroomCopyJoin = document.getElementById('btn-classroom-copy-join');
            if (btnClassroomCopyJoin) {
                btnClassroomCopyJoin.addEventListener('click', function () {
                    var joinUrl = btnClassroomCopyJoin.getAttribute('data-join-url') || '';
                    var ic = btnClassroomCopyJoin.querySelector('.btn-copy-join-ic');
                    var tx = btnClassroomCopyJoin.querySelector('.btn-copy-join-tx');
                    var txSm = btnClassroomCopyJoin.querySelector('.btn-copy-join-tx-sm');
                    function restoreJoinBtn() {
                        if (ic) {
                            ic.className = 'fas fa-link text-[10px] btn-copy-join-ic';
                        }
                        if (tx) tx.textContent = 'مشاركة الرابط';
                        if (txSm) txSm.textContent = 'رابط';
                    }
                    function showCopied() {
                        if (ic) {
                            ic.className = 'fas fa-check text-[10px] btn-copy-join-ic text-emerald-400';
                        }
                        if (tx) tx.textContent = 'تم النسخ';
                        if (txSm) txSm.textContent = 'تم';
                    }
                    navigator.clipboard.writeText(joinUrl).then(function () {
                        showCopied();
                        setTimeout(restoreJoinBtn, 2000);
                    }).catch(function () {
                        if (tx) tx.textContent = 'فشل النسخ';
                        if (txSm) tx.textContent = '!';
                        setTimeout(restoreJoinBtn, 2500);
                    });
                });
            }
            var roomExitUrl = <?php echo json_encode($roomExitUrl); ?>;
            window.roomExitUrl = roomExitUrl;
            var permissionGate = document.getElementById('permission-gate');
            var permissionHelp = document.getElementById('permission-help');
            var requestMediaBtn = document.getElementById('btn-request-media');
            var joinWithoutMediaBtn = document.getElementById('btn-join-without-media');
            var prejoinVideo = document.getElementById('prejoin-video');
            var prejoinPlaceholder = document.getElementById('prejoin-placeholder');
            var prejoinMeterFill = document.getElementById('prejoin-meter-fill');
            var prejoinToggleMic = document.getElementById('prejoin-toggle-mic');
            var prejoinToggleCam = document.getElementById('prejoin-toggle-cam');
            var prejoinCtaLabel = requestMediaBtn ? requestMediaBtn.querySelector('[data-prejoin-cta]') : null;
            var prejoinStream = null;
            var prejoinReady = false;
            var prejoinMicOn = true;
            var prejoinCamOn = true;
            var prejoinAudioCtx = null;
            var prejoinAnalyser = null;
            var prejoinMeterRaf = 0;
            var api = null;
            var hasJoinedConference = false;
            var isRecording = false;
            Object.defineProperty(window, 'hasJoinedConference', {
                get: function () { return hasJoinedConference; },
                set: function (v) { hasJoinedConference = !!v; },
                configurable: true
            });
            Object.defineProperty(window, 'isRecording', {
                get: function () { return isRecording; },
                set: function (v) { isRecording = !!v; },
                configurable: true
            });
            var recordingKind = null;
            var mediaRecorder = null;
            var recordedChunks = [];
            var recordingStartedAt = null;
            var activeRecordingStream = null;
            var micStream = null;
            var audioRecorder = null;
            var recordedAudioChunks = [];
            var audioOnlyStream = null;
            var mxRecordDdOpen = false;
            var mxUploadModalMinimized = false;
            var mxCurrentUploadJob = null;
            var mxLastFailedJob = null;
            var pendingEndMeetingSubmit = false;
            var lectureCanvas = null;
            var lectureCtx = null;
            var lectureCanvasStream = null;
            var lectureDisplayStream = null;
            var lectureDisplayVideo = null;
            var lectureRafId = null;
            var btnLectureAddScreen = document.getElementById('btn-lecture-add-screen');

            var MX_REC_MIN_BYTES = 4096;
            var MX_REC_MIN_MS = 8000;
            var MX_REC_HEARTBEAT_MS = 45000;
            var MX_REC_CONSOLIDATE_AFTER_CHUNKS = 400;
            var mxRecHeartbeatTimer = null;

            function mxStopRecHeartbeat() {
                if (mxRecHeartbeatTimer) {
                    clearInterval(mxRecHeartbeatTimer);
                    mxRecHeartbeatTimer = null;
                }
            }

            function mxStartRecHeartbeat() {
                mxStopRecHeartbeat();
                mxRecHeartbeatTimer = setInterval(function() {
                    if (!mediaRecorder || mediaRecorder.state !== 'recording') return;
                    try {
                        if (typeof mediaRecorder.requestData === 'function') {
                            mediaRecorder.requestData();
                        }
                    } catch (e) {}
                    mxConsolidateRecordedChunks();
                }, MX_REC_HEARTBEAT_MS);
            }

            function mxConsolidateRecordedChunks() {
                if (!recordedChunks || recordedChunks.length < MX_REC_CONSOLIDATE_AFTER_CHUNKS) return;
                try {
                    var mime = (mediaRecorder && mediaRecorder.mimeType) ? mediaRecorder.mimeType : 'video/webm';
                    if (recordingKind === 'report') {
                        mime = normalizeAudioMimeType(mime);
                    }
                    var merged = new Blob(recordedChunks, { type: mime });
                    if (merged.size > 0) {
                        recordedChunks = [merged];
                    }
                } catch (e) {
                    console.warn('mxConsolidateRecordedChunks:', e);
                }
            }

            function mxValidateRecordingBeforeUpload(blob, durationSeconds, kindLabel) {
                if (!blob || !blob.size) {
                    return 'لا يوجد محتوى في ' + (kindLabel || 'التسجيل') + '.';
                }
                if (blob.size < MX_REC_MIN_BYTES) {
                    return 'حجم ' + (kindLabel || 'التسجيل') + ' صغير جداً (' + formatBytes(blob.size) + '). انتظر 10 ثوانٍ على الأقل بعد بدء التسجيل ثم أوقفه من الزر الأحمر.';
                }
                var dur = durationSeconds || 0;
                if (dur >= 120) {
                    var expectedMin = Math.max(MX_REC_MIN_BYTES, Math.floor((dur / 60) * 800));
                    if (blob.size < expectedMin) {
                        return 'مدة التسجيل (' + dur + ' ث) لا تتطابق مع حجم الملف. قد يكون التسجيل تالفاً — أعد المحاولة ولا تغلق التبويب أثناء الرفع.';
                    }
                }
                return null;
            }

            function mxFlushMediaRecorder(recorder, extraRecorder) {
                return new Promise(function(resolve) {
                    if (!recorder || recorder.state !== 'recording') {
                        resolve();
                        return;
                    }
                    var settled = false;
                    function finish() {
                        if (settled) return;
                        settled = true;
                        resolve();
                    }
                    recorder.addEventListener('stop', finish, { once: true });
                    try {
                        if (typeof recorder.requestData === 'function') {
                            recorder.requestData();
                        }
                    } catch (e) {}
                    setTimeout(function() {
                        try {
                            if (extraRecorder && extraRecorder.state === 'recording') {
                                if (typeof extraRecorder.requestData === 'function') {
                                    extraRecorder.requestData();
                                }
                                extraRecorder.stop();
                            }
                            if (recorder.state === 'recording') {
                                recorder.stop();
                            }
                        } catch (e2) {
                            finish();
                        }
                    }, 350);
                    setTimeout(finish, 12000);
                });
            }

            document.addEventListener('visibilitychange', function() {
                if (!isRecording || !mediaRecorder || mediaRecorder.state !== 'recording') return;
                if (document.visibilityState === 'hidden') {
                    try {
                        if (typeof mediaRecorder.requestData === 'function') {
                            mediaRecorder.requestData();
                        }
                    } catch (e) {}
                }
            });

            window.addEventListener('beforeunload', function(e) {
                if (isRecording) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });

            var wbCanvas = null;
            var wbCtx = null;

            var wbPopup = document.getElementById('wb-popup');
            var wbPopupStage = document.getElementById('wb-popup-stage');
            var wbPopupPanel = document.getElementById('wb-popup-panel');
            var excRoot = document.getElementById('classroom-excalidraw-root');
            var excLoading = document.getElementById('classroom-excalidraw-loading');
            var excReactRoot = null;
            var excMounted = false;
            var excMountPromise = null;
            var wbPopupClosing = false;
            var mxExcalidrawBases = <?php echo json_encode($mxExBases); ?>;
            var excVendorPromise = null;

            function excShowLoading(on) {
                if (excLoading) excLoading.style.display = on ? 'flex' : 'none';
            }

            function nudgeClassroomExLayout() {
                window.dispatchEvent(new Event('resize'));
                if (window.requestAnimationFrame) {
                    requestAnimationFrame(function() { window.dispatchEvent(new Event('resize')); });
                }
            }

            function mxAbsAssetUrl(basePath) {
                var b = String(basePath || '').replace(/\/?$/, '/');
                if (b.indexOf('http') === 0) return b;
                if (b.charAt(0) !== '/') b = '/' + b;
                return window.location.origin + b;
            }

            function loadScriptSequential(url) {
                return new Promise(function(resolve, reject) {
                    var s = document.createElement('script');
                    s.src = url;
                    s.async = false;
                    s.onerror = function() {
                        s.onerror = s.onload = null;
                        reject(new Error('فشل تحميل: ' + url));
                    };
                    s.onload = function() {
                        s.onerror = s.onload = null;
                        resolve();
                    };
                    (document.head || document.documentElement).appendChild(s);
                });
            }

            function getExcalidrawLib() {
                if (typeof ExcalidrawLib !== 'undefined') return ExcalidrawLib;
                if (typeof window.ExcalidrawLib !== 'undefined') return window.ExcalidrawLib;
                return null;
            }

            function ensureExcalidrawVendorLoaded() {
                if (window.React && window.ReactDOM && getExcalidrawLib()) {
                    return Promise.resolve();
                }
                if (excVendorPromise) return excVendorPromise;
                var bases = Array.isArray(mxExcalidrawBases) ? mxExcalidrawBases : [];
                if (!bases.length) bases = ['/mx-vendor/excalidraw/', '/vendor/excalidraw/'];

                function loadFromBase(basePath) {
                    var root = String(basePath || '').replace(/\/?$/, '/');
                    window.EXCALIDRAW_ASSET_PATH = root + 'dist/';
                    var prefix = mxAbsAssetUrl(root);
                    return loadScriptSequential(prefix + 'react.production.min.js')
                        .then(function() { return loadScriptSequential(prefix + 'react-dom.production.min.js'); })
                        .then(function() { return loadScriptSequential(prefix + 'dist/excalidraw.production.min.js'); })
                        .then(function() {
                            if (!window.React || !window.ReactDOM || !getExcalidrawLib()) {
                                throw new Error('تعذّر تعريف مكوّنات math2go Whiteboard بعد التحميل');
                            }
                        });
                }

                function tryNext(i) {
                    if (i >= bases.length) {
                        return Promise.reject(new Error('فشل كل مسارات التحميل. تأكد من وجود public/vendor/excalidraw ومسار Laravel /mx-vendor/excalidraw'));
                    }
                    return loadFromBase(bases[i]).catch(function() { return tryNext(i + 1); });
                }

                excVendorPromise = tryNext(0).catch(function(e) {
                    excVendorPromise = null;
                    throw e;
                });
                return excVendorPromise;
            }

            function mountClassroomExcalidrawOnce() {
                if (excMounted) return Promise.resolve();
                if (excMountPromise) return excMountPromise;
                if (!excRoot) return Promise.reject(new Error('no excalidraw root'));
                excShowLoading(true);

                function failMount(err) {
                    console.error('[math2go Whiteboard]', err);
                    excMountPromise = null;
                    excShowLoading(false);
                    if (excLoading) {
                        var detail = (err && err.message) ? String(err.message) : '';
                        if (detail.length > 240) detail = detail.slice(0, 237) + '…';
                        excLoading.textContent = 'تعذّر تهيئة math2go Whiteboard.' + (detail ? (' ' + detail) : '') + ' — Network: جرّب ‎/mx-vendor/excalidraw/react.production.min.js‎ أو ‎/vendor/excalidraw/…‎ برمز 200.';
                        excLoading.style.display = 'flex';
                    }
                }

                excMountPromise = ensureExcalidrawVendorLoaded()
                    .then(function() {
                        return new Promise(function(resolve, reject) {
                            var deadline = Date.now() + 5000;
                            function tryMount() {
                                var Lib = getExcalidrawLib();
                                var ReactMod = window.React;
                                var ReactDOM = window.ReactDOM;
                                if (!Lib || !ReactMod || !ReactDOM) {
                                    failMount(new Error('المكتبات غير متاحة بعد التحميل'));
                                    reject(new Error('missing after load'));
                                    return;
                                }
                                var rect = excRoot.getBoundingClientRect();
                                if (rect.width < 8 || rect.height < 8) {
                                    if (Date.now() > deadline) {
                                        failMount(new Error('الحاوية بلا أبعاد كافية بعد فتح النافذة.'));
                                        reject(new Error('container size'));
                                        return;
                                    }
                                    requestAnimationFrame(tryMount);
                                    return;
                                }
                                try {
                                    var Excalidraw = Lib.Excalidraw;
                                    var createRoot = ReactDOM.createRoot;
                                    // مكوّن اللوحة مُصدَّر كـ React.memo — typeof يكون "object" وليس "function"
                                    if (Excalidraw == null || (typeof Excalidraw !== 'function' && typeof Excalidraw !== 'object')) {
                                        throw new Error('حزمة math2go Whiteboard غير صالحة (مكوّن اللوحة).');
                                    }
                                    if (typeof createRoot !== 'function') {
                                        throw new Error('ReactDOM.createRoot غير متاح (تحقق من react-dom 18).');
                                    }
                                    var viewOnly = excRoot.getAttribute('data-view-only') === '1';
                                    var lang = excRoot.getAttribute('data-lang') || '';
                                    var props = {
                                        viewModeEnabled: viewOnly,
                                        excalidrawAPI: function(api) {
                                            window.__mxClassroomExcalidrawAPI = api;
                                        }
                                    };
                                    if (lang.indexOf('ar') === 0) props.langCode = 'ar-SA';
                                    excReactRoot = createRoot(excRoot);
                                    excReactRoot.render(ReactMod.createElement(Excalidraw, props));
                                    excMounted = true;
                                    excShowLoading(false);
                                    nudgeClassroomExLayout();
                                    resolve();
                                } catch (err) {
                                    failMount(err);
                                    reject(err);
                                }
                            }
                            requestAnimationFrame(tryMount);
                        });
                    })
                    .catch(function(err) {
                        failMount(err);
                        excMountPromise = null;
                        return Promise.reject(err);
                    });

                return excMountPromise;
            }

            function mergeExcalidrawToMain(done) {
                var api = window.__mxClassroomExcalidrawAPI;
                if (!api || !wbCanvas || !wbCtx) {
                    if (done) done();
                    return;
                }
                function runExport() {
                    var Lib = getExcalidrawLib();
                    var exportToBlob = Lib && Lib.exportToBlob;
                    if (typeof exportToBlob !== 'function') {
                        if (done) done();
                        return;
                    }
                    exportToBlob({
                        elements: api.getSceneElements(),
                        appState: api.getAppState(),
                        files: api.getFiles ? api.getFiles() : null,
                        mimeType: 'image/png',
                        exportWithDarkMode: false,
                        exportBackground: true
                    }).then(function(blob) {
                        if (!blob) {
                            if (done) done();
                            return;
                        }
                        var url = URL.createObjectURL(blob);
                        var img = new Image();
                        img.onload = function() {
                            resizeWbCanvas();
                            wbCtx.save();
                            wbCtx.setTransform(1, 0, 0, 1, 0, 0);
                            wbCtx.clearRect(0, 0, wbCanvas.width, wbCanvas.height);
                            wbCtx.drawImage(img, 0, 0, wbCanvas.width, wbCanvas.height);
                            wbCtx.restore();
                            var dpr = window.devicePixelRatio || 1;
                            wbCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
                            wbCtx.lineCap = 'round';
                            wbCtx.lineJoin = 'round';
                            URL.revokeObjectURL(url);
                            if (done) done();
                        };
                        img.onerror = function() {
                            URL.revokeObjectURL(url);
                            if (done) done();
                        };
                        img.src = url;
                    }).catch(function() {
                        if (done) done();
                    });
                }
                if (getExcalidrawLib()) {
                    runExport();
                } else {
                    ensureExcalidrawVendorLoaded().then(runExport).catch(function() { if (done) done(); });
                }
            }

            function openWbPopup() {
                if (!wbPopup) return;
                wbPopup.removeAttribute('inert');
                wbPopup.classList.remove('hidden');
                wbPopup.classList.add('is-open');
                wbPopup.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                mountClassroomExcalidrawOnce().then(function() {
                    setTimeout(nudgeClassroomExLayout, 80);
                    setTimeout(nudgeClassroomExLayout, 400);
                }).catch(function() {});
            }

            function closeWbPopup() {
                if (wbPopupClosing) return;
                if (!wbPopup || wbPopup.classList.contains('hidden')) return;
                wbPopupClosing = true;

                function detachWhiteboardFromMeetingUi() {
                    var ae = document.activeElement;
                    if (ae && typeof ae.blur === 'function' && wbPopup.contains(ae)) {
                        ae.blur();
                    }
                    try {
                        var sel = window.getSelection && window.getSelection();
                        if (sel && typeof sel.removeAllRanges === 'function') {
                            sel.removeAllRanges();
                        }
                    } catch (eSel) {}

                    wbPopup.classList.add('hidden');
                    wbPopup.classList.remove('is-open');
                    wbPopup.setAttribute('aria-hidden', 'true');
                    wbPopup.setAttribute('inert', '');
                    document.body.style.overflow = '';

                    var reopenBtn = document.getElementById('btn-wb-popup-open');
                    if (reopenBtn && typeof reopenBtn.focus === 'function') {
                        try {
                            reopenBtn.focus({ preventScroll: true });
                        } catch (eF) {
                            try { reopenBtn.focus(); } catch (eF2) {}
                        }
                    }

                    wbPopupClosing = false;
                }

                function runClosePipeline() {
                    mergeExcalidrawToMain(function() {
                        detachWhiteboardFromMeetingUi();
                    });
                }

                var fsEl = document.fullscreenElement;
                if (fsEl && wbPopup.contains(fsEl)) {
                    var p = document.exitFullscreen && document.exitFullscreen();
                    if (p && typeof p.then === 'function') {
                        p.then(runClosePipeline).catch(runClosePipeline);
                    } else {
                        runClosePipeline();
                    }
                } else {
                    runClosePipeline();
                }
            }

            function resizeWbCanvas() {}
            window.resizeWbCanvas = resizeWbCanvas;

            if (wbPopup) {
                var wbOpenPopupBtn = document.getElementById('btn-wb-popup-open');
                if (wbOpenPopupBtn) wbOpenPopupBtn.addEventListener('click', openWbPopup);
                var wbClosePopupBtn = document.getElementById('wb-popup-close');
                if (wbClosePopupBtn) wbClosePopupBtn.addEventListener('click', closeWbPopup);
                var wbBackdropEl = document.getElementById('wb-popup-backdrop');
                if (wbBackdropEl) wbBackdropEl.addEventListener('click', closeWbPopup);
                var wbFsBtn = document.getElementById('btn-wb-popup-fullscreen');
                if (wbFsBtn && wbPopupPanel) {
                    wbFsBtn.addEventListener('click', function() {
                        if (!document.fullscreenElement) {
                            wbPopupPanel.requestFullscreen().catch(function() {});
                        } else {
                            try { document.exitFullscreen(); } catch (ex) {}
                        }
                    });
                }

                document.addEventListener('keydown', function(ev) {
                    if (ev.key === 'Escape' && wbPopup && !wbPopup.classList.contains('hidden')) {
                        closeWbPopup();
                    }
                });

                if (wbPopupStage && typeof ResizeObserver !== 'undefined') {
                    new ResizeObserver(function() {
                        if (wbPopup && !wbPopup.classList.contains('hidden')) {
                            nudgeClassroomExLayout();
                        }
                    }).observe(wbPopupStage);
                }
            }

            function showError() {
                if (loadingEl) loadingEl.classList.add('hidden');
                if (errorEl) {
                    errorEl.style.display = 'flex';
                    errorEl.classList.add('flex');
                } else if (container) {
                    container.innerHTML = '<div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;gap:12px;color:#fbbf24;padding:24px;text-align:center"><i class="fas fa-exclamation-triangle text-3xl"></i><p><?php echo e(__('تعذر الاتصال بغرفة LiveKit. تحقق من الإعدادات ثم أعد المحاولة.')); ?></p></div>';
                }
            }

            function setRecordDdOpen(open) {
                mxRecordDdOpen = !!open;
                if (btnRecordMenu) btnRecordMenu.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (recordDdChevron) recordDdChevron.style.transform = open ? 'rotate(180deg)' : '';
                if (!open) {
                    if (recordDdPanel) recordDdPanel.classList.add('hidden');
                    if (typeof window.mxClearClassroomDropdownPosition === 'function') {
                        window.mxClearClassroomDropdownPosition(recordDdPanel);
                    }
                } else if (recordDdPanel && recordDdWrap && typeof window.mxPositionClassroomDropdown === 'function') {
                    recordDdPanel.style.opacity = '0';
                    recordDdPanel.style.pointerEvents = 'none';
                    recordDdPanel.classList.remove('hidden');
                    recordDdPanel.classList.add('mx-dd-visible');
                    window.mxPositionClassroomDropdown(recordDdPanel, recordDdWrap, btnRecordMenu);
                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            recordDdPanel.style.transition = 'opacity 0.14s ease-out';
                            recordDdPanel.style.opacity = '1';
                            recordDdPanel.style.pointerEvents = '';
                            window.mxPositionClassroomDropdown(recordDdPanel, recordDdWrap, btnRecordMenu);
                        });
                    });
                }
            }

            function setRecordButtonState(recording) {
                if (recordIdleWrap) recordIdleWrap.classList.toggle('hidden', !!recording);
                if (btnRecordStop) btnRecordStop.classList.toggle('hidden', !recording);
                if (btnLectureAddScreen) {
                    btnLectureAddScreen.classList.toggle('hidden', !recording || recordingKind !== 'lecture');
                }
                if (recording) {
                    if (recordIconActive) recordIconActive.className = 'fas fa-stop';
                    if (recordLabelActive) {
                        recordLabelActive.textContent = recordingKind === 'report' ? __('إيقاف — تقرير صوتي') : __('إيقاف — تسجيل المحاضرة');
                    }
                } else {
                    if (recordIconIdle) recordIconIdle.className = 'fas fa-circle-dot text-rose-400';
                    if (recordLabelIdle) recordLabelIdle.textContent = 'تسجيل أو تقرير';
                }
            }

            function setRecordButtonBusy(isBusy) {
                if (btnRecordMenu) {
                    btnRecordMenu.disabled = isBusy;
                    btnRecordMenu.classList.toggle('opacity-70', isBusy);
                    btnRecordMenu.classList.toggle('cursor-not-allowed', isBusy);
                }
                if (btnRecordStop) {
                    btnRecordStop.disabled = isBusy;
                    btnRecordStop.classList.toggle('opacity-70', isBusy);
                    btnRecordStop.classList.toggle('cursor-not-allowed', isBusy);
                }
                if (btnLectureAddScreen) {
                    btnLectureAddScreen.disabled = isBusy;
                    btnLectureAddScreen.classList.toggle('opacity-70', isBusy);
                    btnLectureAddScreen.classList.toggle('cursor-not-allowed', isBusy);
                }
            }

            function setRecordStatus(message, isError) {
                if (!recordStatusChip) return;
                if (!message) {
                    recordStatusChip.classList.add('hidden');
                    recordStatusChip.textContent = '';
                    return;
                }
                recordStatusChip.classList.remove('hidden');
                recordStatusChip.textContent = message;
                recordStatusChip.classList.remove('bg-sky-500/20', 'border-sky-500/30', 'text-sky-200', 'bg-rose-600/20', 'border-rose-500/30', 'text-rose-200');
                if (isError) {
                    recordStatusChip.classList.add('bg-rose-600/20', 'border-rose-500/30', 'text-rose-200');
                } else {
                    recordStatusChip.classList.add('bg-sky-500/20', 'border-sky-500/30', 'text-sky-200');
                }
            }

            function stopCaptureTracks(stream) {
                if (!stream) return;
                try {
                    stream.getTracks().forEach(function(track) { track.stop(); });
                } catch (err) {
                    console.warn('Track stop warning:', err);
                }
            }

            function pickMediaRecorderOptions() {
                var candidates = [
                    'video/webm;codecs=vp9,opus',
                    'video/webm;codecs=vp8,opus',
                    'video/webm'
                ];
                var mimeType = '';
                for (var i = 0; i < candidates.length; i++) {
                    if (MediaRecorder.isTypeSupported(candidates[i])) {
                        mimeType = candidates[i];
                        break;
                    }
                }
                var opts = { videoBitsPerSecond: 1200000, audioBitsPerSecond: 96000 };
                if (mimeType) {
                    opts.mimeType = mimeType;
                }
                return opts;
            }

            function pickAudioRecorderOptions() {
                var candidates = [
                    'audio/webm;codecs=opus',
                    'audio/webm',
                    'audio/ogg;codecs=opus',
                    'audio/ogg',
                    'audio/mp4'
                ];
                for (var i = 0; i < candidates.length; i++) {
                    if (MediaRecorder.isTypeSupported(candidates[i])) {
                        return { mimeType: candidates[i], audioBitsPerSecond: 96000 };
                    }
                }
                return { audioBitsPerSecond: 96000 };
            }

            function normalizeAudioMimeType(mime) {
                var raw = String(mime || '').toLowerCase();
                if (!raw) return 'audio/webm';
                if (raw.indexOf('audio/') === 0) return raw;
                if (raw.indexOf('video/webm') === 0) return 'audio/webm';
                if (raw.indexOf('video/ogg') === 0) return 'audio/ogg';
                if (raw.indexOf('video/mp4') === 0) return 'audio/mp4';
                return 'audio/webm';
            }

            function audioFileNameByMime(mime) {
                var m = normalizeAudioMimeType(mime);
                if (m.indexOf('audio/mpeg') === 0) return 'meeting-audio.mp3';
                if (m.indexOf('audio/mp4') === 0) return 'meeting-audio.m4a';
                if (m.indexOf('audio/ogg') === 0) return 'meeting-audio.ogg';
                return 'meeting-audio.webm';
            }

            function formatBytes(n) {
                var x = Number(n) || 0;
                if (x < 1024) {
                    return x + ' B';
                }
                if (x < 1048576) {
                    return (x / 1024).toFixed(1) + ' KB';
                }
                if (x < 1073741824) {
                    return (x / 1048576).toFixed(1) + ' MB';
                }
                return (x / 1073741824).toFixed(2) + ' GB';
            }

            var mxUploadDbPromise = null;

            function mxOpenUploadDb() {
                if (mxUploadDbPromise) return mxUploadDbPromise;
                mxUploadDbPromise = new Promise(function(resolve, reject) {
                    var req = indexedDB.open('mxClassroomRecordings', 1);
                    req.onerror = function() { reject(req.error); };
                    req.onsuccess = function() { resolve(req.result); };
                    req.onupgradeneeded = function(e) {
                        var db = e.target.result;
                        if (!db.objectStoreNames.contains('pendingUploads')) {
                            db.createObjectStore('pendingUploads', { keyPath: 'id' });
                        }
                    };
                });
                return mxUploadDbPromise;
            }

            function mxIdbPutJob(job) {
                return mxOpenUploadDb().then(function(db) {
                    return new Promise(function(resolve, reject) {
                        var tx = db.transaction('pendingUploads', 'readwrite');
                        tx.oncomplete = function() { resolve(); };
                        tx.onerror = function() { reject(tx.error); };
                        tx.objectStore('pendingUploads').put(job);
                    });
                });
            }

            function mxIdbDeleteJob(id) {
                return mxOpenUploadDb().then(function(db) {
                    return new Promise(function(resolve, reject) {
                        var tx = db.transaction('pendingUploads', 'readwrite');
                        tx.oncomplete = function() { resolve(); };
                        tx.onerror = function() { reject(tx.error); };
                        tx.objectStore('pendingUploads').delete(id);
                    });
                });
            }

            function mxOpenRecordingUploadTab(jobId) {
                if (!jobId || !recordingUploadTabBaseUrl) return null;
                var sep = recordingUploadTabBaseUrl.indexOf('?') >= 0 ? '&' : '?';
                var url = recordingUploadTabBaseUrl + sep + 'job=' + encodeURIComponent(jobId);
                try {
                    return window.open(url, '_blank', 'noopener,noreferrer');
                } catch (e) {
                    return null;
                }
            }

            function mxIdbListMeetingJobs() {
                return mxOpenUploadDb().then(function(db) {
                    return new Promise(function(resolve, reject) {
                        var out = [];
                        var tx = db.transaction('pendingUploads', 'readonly');
                        var rq = tx.objectStore('pendingUploads').openCursor();
                        rq.onerror = function() { reject(rq.error); };
                        rq.onsuccess = function(e) {
                            var c = e.target.result;
                            if (!c) {
                                resolve(out);
                                return;
                            }
                            var v = c.value;
                            if (v && Number(v.meetingId) === Number(mxMeetingId)) {
                                out.push(v);
                            }
                            c.continue();
                        };
                    });
                });
            }

            function mxSetUploadBar(percent) {
                var p = percent == null ? 0 : Math.max(0, Math.min(100, Number(percent)));
                if (mxUploadModalBar) mxUploadModalBar.style.width = p + '%';
            }

            function mxRefreshUploadChipText(line, percent) {
                if (!mxUploadChipText) return;
                if (percent != null && !isNaN(percent)) {
                    mxUploadChipText.textContent = line + ' — ' + Math.round(percent) + '%';
                } else {
                    mxUploadChipText.textContent = line;
                }
            }

            function mxShowUploadModal(full) {
                mxUploadModalMinimized = !full;
                if (mxUploadModal) {
                    mxUploadModal.classList.remove('hidden');
                    mxUploadModal.setAttribute('aria-hidden', 'false');
                }
                if (full) {
                    if (mxUploadChip) mxUploadChip.classList.add('hidden');
                } else {
                    if (mxUploadModal) mxUploadModal.classList.add('hidden');
                    if (mxUploadChip) mxUploadChip.classList.remove('hidden');
                }
            }

            function mxHideUploadUi() {
                if (mxUploadModal) {
                    mxUploadModal.classList.add('hidden');
                    mxUploadModal.setAttribute('aria-hidden', 'true');
                }
                if (mxUploadChip) mxUploadChip.classList.add('hidden');
                mxUploadModalMinimized = false;
                mxCurrentUploadJob = null;
                if (mxUploadModalRetry) mxUploadModalRetry.classList.add('hidden');
            }

            function putBlobToPresignedUrl(url, blob, contentType, extraHeaders, onPercent) {
                return new Promise(function(resolve, reject) {
                    var xhr = new XMLHttpRequest();
                    xhr.open('PUT', url, true);
                    xhr.timeout = 0;
                    if (contentType) {
                        xhr.setRequestHeader('Content-Type', contentType);
                    }
                    if (extraHeaders && typeof extraHeaders === 'object') {
                        Object.keys(extraHeaders).forEach(function(k) {
                            try {
                                xhr.setRequestHeader(k, extraHeaders[k]);
                            } catch (hErr) {}
                        });
                    }
                    xhr.upload.onprogress = function(e) {
                        if (typeof onPercent !== 'function') return;
                        if (e.lengthComputable && e.total > 0) {
                            onPercent(Math.min(99, Math.round((e.loaded / e.total) * 100)));
                        }
                    };
                    xhr.onload = function() {
                        if (xhr.status >= 200 && xhr.status < 300) {
                            resolve();
                            return;
                        }
                        reject(new Error('فشل رفع التسجيل (HTTP ' + xhr.status + '). إن تكرر ذلك، تحقق من إعدادات الموقع أو تواصل مع الدعم.'));
                    };
                    xhr.onerror = function() {
                        reject(new Error('انقطع الاتصال أثناء رفع التسجيل.'));
                    };
                    xhr.ontimeout = function() {
                        reject(new Error('انتهت مهلة رفع التسجيل.'));
                    };
                    xhr.send(blob);
                });
            }

            function mxReportUploadProgress(opts) {
                opts = opts || {};
                var t = opts.text || '';
                var pct = opts.percent;
                if (mxUploadModalStatus && (!mxUploadModalMinimized || opts.forceChip)) {
                    mxUploadModalStatus.textContent = t;
                }
                if (pct != null && !isNaN(pct)) {
                    mxSetUploadBar(pct);
                }
                if (mxUploadModalMinimized || opts.toChip) {
                    mxRefreshUploadChipText(t.replace(/\s+/g, ' ').slice(0, 80), pct);
                }
                if (opts.shortStatus) {
                    setRecordStatus(opts.shortStatus, !!opts.isError);
                }
            }

            function uploadRecordedBlobViaFormData(blob, durationSeconds, onProgress) {
                return new Promise(function(resolve, reject) {
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', uploadRecordingUrl, true);
                    xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                    xhr.timeout = 0;

                    xhr.upload.onprogress = function(e) {
                        if (typeof onProgress === 'function') {
                            if (e.lengthComputable && e.total > 0) {
                                var p = Math.min(100, Math.round((e.loaded / e.total) * 100));
                                onProgress({ text: __('جاري الرفع عبر الخادم ') + p + '%...', percent: p, toChip: true });
                            } else if (e.loaded) {
                                onProgress({ text: __('جاري الرفع عبر الخادم... ') + formatBytes(e.loaded), percent: null, toChip: true });
                            }
                        }
                        if (e.lengthComputable && e.total > 0) {
                            var p2 = Math.min(100, Math.round((e.loaded / e.total) * 100));
                            setRecordStatus('جاري الرفع عبر الخادم ' + p2 + '%.', false);
                        }
                    };

                    xhr.onerror = function() {
                        reject(new Error('فشل الاتصال أثناء الرفع. تحقق من الإنترنت وحاول مرة أخرى.'));
                    };
                    xhr.ontimeout = function() {
                        reject(new Error('انتهت مهلة الرفع. جرّب شبكة أسرع أو قسّم المحاضرة إلى جزئين.'));
                    };

                    xhr.onload = function() {
                        var raw = xhr.responseText || '';
                        var data = {};
                        try {
                            data = raw ? JSON.parse(raw) : {};
                        } catch (parseErr) {
                            if (xhr.status === 413) {
                                reject(new Error('حجم الملف يتجاوز حد السيرفر الحالي. جرّب رفع التسجيل عبر اتصال مباشر، أو راجع إعدادات حجم الرفع في الاستضافة.'));
                                return;
                            }
                            reject(new Error('استجابة غير متوقعة من الخادم (رمز ' + xhr.status + ').'));
                            return;
                        }

                        if (xhr.status >= 200 && xhr.status < 300) {
                            resolve({ ok: true, data: data });
                            return;
                        }

                        var msg = (data && data.message) ? data.message : __('فشل رفع التسجيل.');
                        if (data && data.errors) {
                            var firstKey = Object.keys(data.errors)[0];
                            if (firstKey && data.errors[firstKey] && data.errors[firstKey][0]) {
                                msg = data.errors[firstKey][0];
                            }
                        }
                        if (xhr.status === 413) {
                            msg = 'حجم الملف كبير جداً لإعدادات السيرفر الحالية.';
                        }
                        reject(new Error(msg));
                    };

                    var formData = new FormData();
                    formData.append('recording', blob, 'meeting-recording.webm');
                    formData.append('duration_seconds', String(durationSeconds || 0));
                    xhr.send(formData);
                });
            }

            async function uploadRecordedBlob(blob, durationSeconds, onProgress) {
                var putSucceeded = false;
                var ct = blob.type || 'audio/webm';
                try {
                    if (typeof onProgress === 'function') {
                        onProgress({ text: __('جاري تجهيز رابط الرفع...'), percent: 2, toChip: true });
                    }
                    var presignRes = await fetch(presignRecordingUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            content_type: ct,
                        }),
                    });
                    var presignData = {};
                    try {
                        presignData = await presignRes.json();
                    } catch (je) {
                        presignData = {};
                    }

                    if (presignRes.ok && presignData.direct_upload === false) {
                        return uploadRecordedBlobViaFormData(blob, durationSeconds, onProgress);
                    }

                    if (presignRes.ok && presignData.upload_url && presignData.upload_token && presignData.content_type) {
                        if (typeof onProgress === 'function') {
                            onProgress({ text: __('جاري رفع التسجيل (') + formatBytes(blob.size) + ')...', percent: 5, toChip: true });
                        }
                        await putBlobToPresignedUrl(
                            presignData.upload_url,
                            blob,
                            presignData.content_type,
                            presignData.headers || {},
                            function(p) {
                                if (typeof onProgress === 'function') {
                                    var scaled = 5 + Math.round((p / 100) * 80);
                                    onProgress({ text: __('جاري رفع التسجيل...'), percent: scaled, toChip: true });
                                }
                            }
                        );
                        putSucceeded = true;
                        if (typeof onProgress === 'function') {
                            onProgress({ text: __('جاري تأكيد الملف على الخادم...'), percent: 90, toChip: true });
                        }

                        var completeRes = await fetch(completeRecordingUrl, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                upload_token: presignData.upload_token,
                                duration_seconds: durationSeconds || 0,
                            }),
                        });
                        var completeData = {};
                        try {
                            completeData = await completeRes.json();
                        } catch (je2) {
                            completeData = {};
                        }
                        if (!completeRes.ok) {
                            var cmsg = (completeData && completeData.message) ? completeData.message : __('فشل ربط الملف بالاجتماع بعد الرفع.');
                            throw new Error(cmsg);
                        }
                        if (typeof onProgress === 'function') {
                            onProgress({ text: __('تم الرفع بنجاح.'), percent: 100, toChip: true });
                        }
                        return { ok: true, data: completeData };
                    }
                } catch (err) {
                    if (putSucceeded) {
                        throw err;
                    }
                    console.warn('Direct upload path skipped or failed, using server upload:', err);
                }
                return uploadRecordedBlobViaFormData(blob, durationSeconds, onProgress);
            }

            async function uploadAudioBlob(blob, durationSeconds, onProgress) {
                var effectiveAudioMime = normalizeAudioMimeType(blob && blob.type ? blob.type : 'audio/webm');
                function uploadAudioBlobViaFormData() {
                    return new Promise(function(resolve, reject) {
                        var formData = new FormData();
                        formData.append('recording_audio', blob, audioFileNameByMime(effectiveAudioMime));
                        formData.append('duration_seconds', String(durationSeconds || 0));

                        var xhr = new XMLHttpRequest();
                        xhr.open('POST', uploadAudioUrl, true);
                        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                        xhr.upload.onprogress = function(e) {
                            if (typeof onProgress === 'function' && e.lengthComputable && e.total > 0) {
                                var p = Math.min(100, Math.round((e.loaded / e.total) * 100));
                                onProgress({ text: __('جاري رفع التقرير الصوتي عبر الخادم ') + p + '%...', percent: p, toChip: true });
                            }
                        };
                        xhr.onload = function() {
                            var data = {};
                            try { data = xhr.responseText ? JSON.parse(xhr.responseText) : {}; } catch (e) {}
                            if (xhr.status >= 200 && xhr.status < 300) {
                                resolve({ ok: true, data: data });
                                return;
                            }
                            reject(new Error((data && data.message) ? data.message : __('فشل رفع ملف الصوت عبر السيرفر.')));
                        };
                        xhr.onerror = function() {
                            reject(new Error('فشل الاتصال أثناء رفع ملف الصوت.'));
                        };
                        xhr.send(formData);
                    });
                }

                if (typeof onProgress === 'function') {
                    onProgress({ text: __('جاري تجهيز رابط رفع التقرير...'), percent: 2, toChip: true });
                }

                var presignRes = await fetch(presignAudioUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        content_type: effectiveAudioMime,
                    }),
                });
                var presignData = {};
                try {
                    presignData = await presignRes.json();
                } catch (je) {
                    presignData = {};
                }

                if (presignRes.ok && presignData.direct_upload === false) {
                    return uploadAudioBlobViaFormData();
                }

                if (!presignRes.ok || !presignData.upload_url || !presignData.upload_token || !presignData.content_type) {
                    return uploadAudioBlobViaFormData();
                }

                if (typeof onProgress === 'function') {
                    onProgress({ text: __('جاري رفع التقرير الصوتي...'), percent: 5, toChip: true });
                }
                await putBlobToPresignedUrl(
                    presignData.upload_url,
                    blob,
                    presignData.content_type,
                    presignData.headers || {},
                    function(p) {
                        if (typeof onProgress === 'function') {
                            var scaled = 5 + Math.round((p / 100) * 80);
                            onProgress({ text: __('جاري رفع التسجيل...'), percent: scaled, toChip: true });
                        }
                    }
                );

                if (typeof onProgress === 'function') {
                    onProgress({ text: __('جاري تأكيد ملف التقرير...'), percent: 90, toChip: true });
                }

                var completeRes = await fetch(completeAudioUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        upload_token: presignData.upload_token,
                        duration_seconds: durationSeconds || 0,
                    }),
                });
                var completeData = {};
                try {
                    completeData = await completeRes.json();
                } catch (je2) {
                    completeData = {};
                }
                if (!completeRes.ok) {
                    throw new Error((completeData && completeData.message) ? completeData.message : __('فشل حفظ ملف الصوت.'));
                }
                if (typeof onProgress === 'function') {
                    onProgress({ text: __('تم رفع التقرير الصوتي.'), percent: 100, toChip: true });
                }
                return { ok: true, data: completeData };
            }

            function mxMakeUploadJobId() {
                return 'mx-' + mxMeetingId + '-' + Date.now() + '-' + Math.random().toString(36).slice(2, 10);
            }

            async function mxRunUploadJob(job) {
                mxCurrentUploadJob = job;
                mxLastFailedJob = null;
                if (mxUploadModalRetry) mxUploadModalRetry.classList.add('hidden');
                mxShowUploadModal(true);
                if (mxUploadModalTitle) {
                    mxUploadModalTitle.textContent = job.kind === 'report' ? __('جاري رفع التقرير الصوتي') : __('جاري رفع تسجيل المحاضرة');
                }
                mxSetUploadBar(0);
                mxReportUploadProgress({
                    text: __('جاري حفظ نسخة محلية ثم رفع التسجيل...'),
                    percent: 1,
                    toChip: true,
                });

                var persisted = Object.assign({}, job, { status: 'uploading', updatedAt: Date.now() });
                try {
                    await mxIdbPutJob(persisted);
                } catch (idbErr) {
                    console.warn('IndexedDB persist failed:', idbErr);
                }

                var onProg = function(o) {
                    mxReportUploadProgress(o);
                };

                try {
                    if (job.kind === 'report') {
                        await uploadAudioBlob(job.blob, job.durationSeconds, onProg);
                    } else {
                        await uploadRecordedBlob(job.blob, job.durationSeconds, onProg);
                        if (job.secondaryBlob && job.secondaryBlob.size > 0) {
                            if (typeof onProg === 'function') {
                                onProg({ text: __('جاري رفع ملف الصوت المصاحب للفيديو...'), percent: 92, toChip: true });
                            }
                            await uploadAudioBlob(job.secondaryBlob, job.durationSeconds, onProg);
                        }
                    }
                    await mxIdbDeleteJob(job.id);
                    mxReportUploadProgress({ text: __('تم رفع وحفظ التسجيل بنجاح.'), percent: 100, toChip: true });
                    setRecordStatus(job.kind === 'report' ? __('تم رفع التقرير الصوتي.') : __('تم رفع تسجيل المحاضرة.'), false);
                    setTimeout(function() {
                        mxHideUploadUi();
                    }, 2200);
                } catch (err) {
                    console.error('mxRunUploadJob:', err);
                    var msg = (err && err.message) ? err.message : __('فشل الرفع.');
                    persisted.status = 'failed';
                    persisted.lastError = msg;
                    persisted.updatedAt = Date.now();
                    try {
                        await mxIdbPutJob(persisted);
                    } catch (idbErr2) {}
                    mxLastFailedJob = persisted;
                    mxReportUploadProgress({
                        text: msg + '\n\nيمكنك الضغط على «إعادة المحاولة» أو انتظار عودة الإنترنت لإعادة المحاولة تلقائياً.',
                        percent: null,
                        isError: true,
                        shortStatus: __('فشل الرفع — يمكن إعادة المحاولة من النافذة أو الشريط.'),
                        toChip: true,
                    });
                    if (mxUploadModalRetry) mxUploadModalRetry.classList.remove('hidden');
                    setRecordStatus('فشل الرفع — أعد المحاولة أو انتظر الاتصال.', true);
                    throw err;
                }
            }

            function mxQueueBlobUpload(blob, durationSeconds, kind, secondaryBlob) {
                var label = kind === 'report' ? __('تسجيل التقرير الصوتي') : __('تسجيل المحاضرة');
                var uploadErr = mxValidateRecordingBeforeUpload(blob, durationSeconds, label);
                if (uploadErr) {
                    setRecordStatus(uploadErr, true);
                    alert(uploadErr);
                    pendingEndMeetingSubmit = false;
                    return;
                }
                var job = {
                    id: mxMakeUploadJobId(),
                    meetingId: mxMeetingId,
                    kind: kind,
                    blob: blob,
                    secondaryBlob: (secondaryBlob && secondaryBlob.size > 0) ? secondaryBlob : null,
                    durationSeconds: durationSeconds || 0,
                    status: 'pending',
                    createdAt: Date.now(),
                };
                mxIdbPutJob(job).then(function() {
                    var w = mxOpenRecordingUploadTab(job.id);
                    if (!w) {
                        setRecordStatus('المتصفح منع التاب الجديد — سيتم الرفع من هذه الصفحة.', true);
                        mxRunUploadJob(Object.assign({}, job, { status: 'pending' })).catch(function() {});
                        return;
                    }
                    setRecordStatus('تم فتح تاب الرفع في نافذة جديدة — أكمل الرفع هناك وتابع الاجتماع في هذا التاب.', false);
                }).catch(function(idbErr) {
                    console.warn('IndexedDB before upload tab:', idbErr);
                    mxRunUploadJob(Object.assign({}, job, { status: 'pending' })).catch(function() {});
                });
            }

            function cleanupLectureRecordingVisuals() {
                if (lectureRafId != null) {
                    cancelAnimationFrame(lectureRafId);
                    lectureRafId = null;
                }
                stopCaptureTracks(lectureDisplayStream);
                lectureDisplayStream = null;
                if (lectureDisplayVideo) {
                    try {
                        lectureDisplayVideo.pause();
                        lectureDisplayVideo.srcObject = null;
                    } catch (e) {}
                }
                lectureCanvasStream = null;
                lectureCtx = null;
                lectureCanvas = null;
            }

            function lectureCompositeTick() {
                if (!lectureCtx || !lectureCanvas) return;
                var w = lectureCanvas.width;
                var h = lectureCanvas.height;
                var v = lectureDisplayVideo;
                if (v && v.srcObject && v.readyState >= 2 && v.videoWidth > 0) {
                    var vw = v.videoWidth;
                    var vh = v.videoHeight;
                    var scale = Math.min(w / vw, h / vh);
                    var dw = Math.floor(vw * scale);
                    var dh = Math.floor(vh * scale);
                    var ox = Math.floor((w - dw) / 2);
                    var oy = Math.floor((h - dh) / 2);
                    lectureCtx.fillStyle = '#0f172a';
                    lectureCtx.fillRect(0, 0, w, h);
                    try {
                        lectureCtx.drawImage(v, ox, oy, dw, dh);
                    } catch (drawErr) {
                        lectureCtx.fillStyle = '#0f172a';
                        lectureCtx.fillRect(0, 0, w, h);
                    }
                } else {
                    lectureCtx.fillStyle = '#0f172a';
                    lectureCtx.fillRect(0, 0, w, h);
                    lectureCtx.fillStyle = 'rgba(148,163,184,0.4)';
                    lectureCtx.font = '600 20px sans-serif';
                    lectureCtx.textAlign = 'center';
                    lectureCtx.textBaseline = 'middle';
                    lectureCtx.fillText('التسجيل صوتي — اضغط «إضافة شاشة» لإظهار التبويب في الفيديو', w / 2, h / 2);
                }
                lectureRafId = requestAnimationFrame(lectureCompositeTick);
            }

            async function attachLectureDisplayStream() {
                if (!navigator.mediaDevices || typeof navigator.mediaDevices.getDisplayMedia !== 'function') {
                    alert(<?php echo json_encode(__('هذا المتصفح لا يدعم مشاركة الشاشة. جرّب Chrome أو Edge.'), 15, 512) ?>);
                    return;
                }
                if (lectureDisplayStream) {
                    setRecordStatus('مشاركة الشاشة مفعّلة بالفعل.', false);
                    return;
                }
                var stream = await navigator.mediaDevices.getDisplayMedia({ video: true, audio: false });
                lectureDisplayStream = stream;
                if (!lectureDisplayVideo) {
                    lectureDisplayVideo = document.createElement('video');
                    lectureDisplayVideo.setAttribute('playsinline', '');
                    lectureDisplayVideo.setAttribute('muted', '');
                    lectureDisplayVideo.muted = true;
                    lectureDisplayVideo.playsInline = true;
                }
                lectureDisplayVideo.srcObject = stream;
                try {
                    await lectureDisplayVideo.play();
                } catch (playErr) {
                    console.warn('Display video play:', playErr);
                }
                stream.getVideoTracks().forEach(function(track) {
                    track.addEventListener('ended', function() {
                        if (recordingKind !== 'lecture') return;
                        stopCaptureTracks(lectureDisplayStream);
                        lectureDisplayStream = null;
                        if (lectureDisplayVideo) {
                            try {
                                lectureDisplayVideo.pause();
                                lectureDisplayVideo.srcObject = null;
                            } catch (e) {}
                        }
                        setRecordStatus('انتهت مشاركة الشاشة — يستمر التسجيل صوتيًا.', false);
                    });
                });
                setRecordStatus('تم ربط الشاشة بالفيديو المسجّل.', false);
            }

            async function startLectureRecording() {
                if (!navigator.mediaDevices || typeof navigator.mediaDevices.getUserMedia !== 'function') {
                    alert(<?php echo json_encode(__('المتصفح لا يدعم تسجيل الصوت من الميكروفون.'), 15, 512) ?>);
                    return;
                }
                if (!hasJoinedConference) {
                    alert(<?php echo json_encode(__('ادخل الغرفة أولاً ثم أعد محاولة التسجيل.'), 15, 512) ?>);
                    return;
                }

                setRecordDdOpen(false);
                setRecordButtonBusy(true);
                recordingKind = 'lecture';
                audioRecorder = null;
                recordedAudioChunks = [];
                stopCaptureTracks(audioOnlyStream);
                audioOnlyStream = null;

                cleanupLectureRecordingVisuals();

                try {
                    micStream = await navigator.mediaDevices.getUserMedia({ audio: true, video: false });
                } catch (err) {
                    setRecordButtonBusy(false);
                    recordingKind = null;
                    micStream = null;
                    alert(<?php echo json_encode(__('لم يُسمح بالميكروفون أو تعذر تشغيله. تحقق من أذونات المتصفح.'), 15, 512) ?>);
                    return;
                }

                lectureCanvas = document.createElement('canvas');
                lectureCanvas.width = 1280;
                lectureCanvas.height = 720;
                lectureCtx = lectureCanvas.getContext('2d', { alpha: false });
                lectureCtx.fillStyle = '#0f172a';
                lectureCtx.fillRect(0, 0, lectureCanvas.width, lectureCanvas.height);

                try {
                    lectureCanvasStream = lectureCanvas.captureStream(15);
                } catch (capErr) {
                    stopCaptureTracks(micStream);
                    micStream = null;
                    cleanupLectureRecordingVisuals();
                    setRecordButtonBusy(false);
                    recordingKind = null;
                    alert(<?php echo json_encode(__('تعذر تهيئة مسار الفيديو. جرّب Chrome أو Edge بإصدار حديث.'), 15, 512) ?>);
                    return;
                }

                var vidTracks = lectureCanvasStream.getVideoTracks();
                var micTracks = micStream.getAudioTracks();
                if (!vidTracks.length) {
                    stopCaptureTracks(micStream);
                    micStream = null;
                    cleanupLectureRecordingVisuals();
                    setRecordButtonBusy(false);
                    recordingKind = null;
                    alert(<?php echo json_encode(__('تعذر إنشاء مسار الفيديو للتسجيل.'), 15, 512) ?>);
                    return;
                }
                if (!micTracks.length) {
                    stopCaptureTracks(micStream);
                    micStream = null;
                    cleanupLectureRecordingVisuals();
                    setRecordButtonBusy(false);
                    recordingKind = null;
                    alert(<?php echo json_encode(__('لم يُسمح بمسار الصوت للتسجيل.'), 15, 512) ?>);
                    return;
                }

                activeRecordingStream = new MediaStream([vidTracks[0], micTracks[0]]);
                lectureCompositeTick();

                var recorderOpts = pickMediaRecorderOptions();
                try {
                    mediaRecorder = new MediaRecorder(activeRecordingStream, recorderOpts);
                } catch (err) {
                    try {
                        var fallbackLec = recorderOpts.mimeType ? { mimeType: recorderOpts.mimeType } : {};
                        mediaRecorder = new MediaRecorder(activeRecordingStream, fallbackLec);
                    } catch (err2) {
                        stopCaptureTracks(activeRecordingStream);
                        activeRecordingStream = null;
                        stopCaptureTracks(micStream);
                        micStream = null;
                        cleanupLectureRecordingVisuals();
                        setRecordButtonBusy(false);
                        recordingKind = null;
                        alert(<?php echo json_encode(__('تعذر بدء تسجيل الفيديو. جرّب Chrome أو Edge بإصدار حديث.'), 15, 512) ?>);
                        return;
                    }
                }

                recordedChunks = [];
                recordingStartedAt = Date.now();

                mediaRecorder.addEventListener('dataavailable', function(event) {
                    if (event.data && event.data.size > 0) {
                        recordedChunks.push(event.data);
                        if (recordedChunks.length >= MX_REC_CONSOLIDATE_AFTER_CHUNKS) {
                            mxConsolidateRecordedChunks();
                        }
                    }
                });

                mediaRecorder.addEventListener('stop', async function onLectureRecorderStopped() {
                    mxStopRecHeartbeat();
                    isRecording = false;
                    setRecordButtonState(false);
                    recordingKind = null;

                    stopCaptureTracks(activeRecordingStream);
                    activeRecordingStream = null;
                    stopCaptureTracks(micStream);
                    micStream = null;
                    cleanupLectureRecordingVisuals();

                    var durationSeconds = recordingStartedAt ? Math.max(1, Math.round((Date.now() - recordingStartedAt) / 1000)) : 0;
                    mxConsolidateRecordedChunks();
                    var outType = (mediaRecorder && mediaRecorder.mimeType) ? mediaRecorder.mimeType : 'video/webm';
                    var blob = new Blob(recordedChunks, { type: outType });
                    var lectureErr = mxValidateRecordingBeforeUpload(blob, durationSeconds, 'تسجيل المحاضرة');

                    if (lectureErr) {
                        setRecordButtonBusy(false);
                        setRecordStatus(lectureErr, true);
                        alert(lectureErr);
                        recordedChunks = [];
                        pendingEndMeetingSubmit = false;
                        return;
                    }

                    setRecordButtonBusy(false);
                    setRecordStatus('تم إيقاف تسجيل المحاضرة. جاري فتح تاب الرفع...', false);
                    mxQueueBlobUpload(blob, durationSeconds, 'lecture', null);
                    recordedChunks = [];
                    if (pendingEndMeetingSubmit && endMeetingForm) {
                        pendingEndMeetingSubmit = false;
                        setTimeout(function() {
                            endMeetingForm.submit();
                        }, 400);
                    }
                });

                mediaRecorder.start(3000);
                isRecording = true;
                mxStartRecHeartbeat();
                setRecordButtonState(true);
                setRecordStatus('جاري تسجيل المحاضرة (صوت منذ البداية). اضغط «إضافة شاشة» لإظهار التبويب في الفيديو.', false);
                setRecordButtonBusy(false);
            }

            async function startMicRecording() {
                if (!navigator.mediaDevices || typeof navigator.mediaDevices.getUserMedia !== 'function') {
                    alert(<?php echo json_encode(__('المتصفح لا يدعم تسجيل الصوت من الميكروفون.'), 15, 512) ?>);
                    return;
                }
                if (!hasJoinedConference) {
                    alert(<?php echo json_encode(__('ادخل الغرفة أولاً ثم أعد محاولة التسجيل.'), 15, 512) ?>);
                    return;
                }

                setRecordDdOpen(false);
                setRecordButtonBusy(true);
                recordingKind = 'report';

                try {
                    activeRecordingStream = await navigator.mediaDevices.getUserMedia({ audio: true, video: false });
                } catch (err) {
                    setRecordButtonBusy(false);
                    recordingKind = null;
                    alert(<?php echo json_encode(__('لم يُسمح بالميكروفون أو تعذر تشغيله. تحقق من أذونات المتصفح.'), 15, 512) ?>);
                    return;
                }

                var recorderOpts = pickAudioRecorderOptions();
                try {
                    mediaRecorder = new MediaRecorder(activeRecordingStream, recorderOpts);
                } catch (err) {
                    try {
                        var fallback2 = recorderOpts.mimeType ? { mimeType: recorderOpts.mimeType, audioBitsPerSecond: 96000 } : { audioBitsPerSecond: 96000 };
                        mediaRecorder = new MediaRecorder(activeRecordingStream, fallback2);
                    } catch (err2) {
                        stopCaptureTracks(activeRecordingStream);
                        activeRecordingStream = null;
                        setRecordButtonBusy(false);
                        recordingKind = null;
                        alert(<?php echo json_encode(__('تعذر بدء التسجيل الصوتي. جرّب Chrome أو Edge بإصدار حديث.'), 15, 512) ?>);
                        return;
                    }
                }

                recordedChunks = [];
                recordingStartedAt = Date.now();

                mediaRecorder.addEventListener('dataavailable', function(event) {
                    if (event.data && event.data.size > 0) {
                        recordedChunks.push(event.data);
                        if (recordedChunks.length >= MX_REC_CONSOLIDATE_AFTER_CHUNKS) {
                            mxConsolidateRecordedChunks();
                        }
                    }
                });

                mediaRecorder.addEventListener('stop', async function onReportRecorderStopped() {
                    mxStopRecHeartbeat();
                    isRecording = false;
                    setRecordButtonState(false);
                    recordingKind = null;

                    stopCaptureTracks(activeRecordingStream);
                    activeRecordingStream = null;

                    var durationSeconds = recordingStartedAt ? Math.max(1, Math.round((Date.now() - recordingStartedAt) / 1000)) : 0;
                    mxConsolidateRecordedChunks();
                    var outType = normalizeAudioMimeType((mediaRecorder && mediaRecorder.mimeType) ? mediaRecorder.mimeType : 'audio/webm');
                    var blob = new Blob(recordedChunks, { type: outType });
                    var reportErr = mxValidateRecordingBeforeUpload(blob, durationSeconds, 'تسجيل التقرير الصوتي');

                    if (reportErr) {
                        setRecordButtonBusy(false);
                        setRecordStatus(reportErr, true);
                        alert(reportErr);
                        recordedChunks = [];
                        pendingEndMeetingSubmit = false;
                        return;
                    }

                    setRecordButtonBusy(false);
                    setRecordStatus('تم إيقاف تسجيل التقرير. جاري فتح تاب الرفع...', false);
                    mxQueueBlobUpload(blob, durationSeconds, 'report', null);
                    recordedChunks = [];
                    if (pendingEndMeetingSubmit && endMeetingForm) {
                        pendingEndMeetingSubmit = false;
                        setTimeout(function() {
                            endMeetingForm.submit();
                        }, 400);
                    }
                });

                mediaRecorder.start(4000);
                isRecording = true;
                mxStartRecHeartbeat();
                setRecordButtonState(true);
                setRecordStatus('تسجيل تقرير صوتي (يمكنك متابعة الاجتماع)...', false);
                setRecordButtonBusy(false);
            }

            async function stopBrowserRecording() {
                if (!mediaRecorder || mediaRecorder.state !== 'recording') {
                    if (pendingEndMeetingSubmit && endMeetingForm) {
                        pendingEndMeetingSubmit = false;
                        endMeetingForm.submit();
                    }
                    return;
                }
                if (recordingStartedAt && (Date.now() - recordingStartedAt) < MX_REC_MIN_MS) {
                    alert(<?php echo json_encode(__('التسجيل قصير جداً (أقل من 8 ثوانٍ). انتظر قليلاً ثم أوقف التسجيل من الزر الأحمر لضمان حفظ الملف.'), 15, 512) ?>);
                }
                setRecordButtonBusy(true);
                setRecordStatus(recordingKind === 'lecture' ? __('جاري إنهاء تسجيل المحاضرة ودمج المقاطع...') : __('جاري إنهاء التسجيل ودمج المقاطع...'), false);
                mxStopRecHeartbeat();
                await mxFlushMediaRecorder(mediaRecorder, audioRecorder);
            }
            window.stopBrowserRecording = stopBrowserRecording;

            if (btnRecordMenu && recordDdPanel && recordDdWrap) {
                btnRecordMenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (isRecording) return;
                    if (!mxAudioReportEnabled) {
                        startLectureRecording();
                        return;
                    }
                    setRecordDdOpen(recordDdPanel.classList.contains('hidden'));
                });
                recordDdPanel.querySelectorAll('[data-mx-rec-mode]').forEach(function(el) {
                    el.addEventListener('click', function() {
                        var mode = el.getAttribute('data-mx-rec-mode');
                        setRecordDdOpen(false);
                        if (mode === 'lecture') {
                            startLectureRecording();
                        } else if (mode === 'report' && mxAudioReportEnabled) {
                            startMicRecording();
                        }
                    });
                });
                document.addEventListener('mousedown', function (e) {
                    if (!recordDdWrap.contains(e.target)) setRecordDdOpen(false);
                }, true);
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') setRecordDdOpen(false);
                });
                var recResizeT = null;
                window.addEventListener('resize', function () {
                    if (!mxRecordDdOpen || !recordDdPanel || typeof window.mxPositionClassroomDropdown !== 'function') return;
                    if (recResizeT) clearTimeout(recResizeT);
                    recResizeT = setTimeout(function () {
                        recResizeT = null;
                        window.mxPositionClassroomDropdown(recordDdPanel, recordDdWrap, btnRecordMenu);
                    }, 80);
                });
            }

            if (btnRecordStop) {
                btnRecordStop.addEventListener('click', function() {
                    stopBrowserRecording();
                });
            }

            if (endMeetingForm && endMeetingBtn) {
                endMeetingForm.addEventListener('submit', function(e) {
                    if (endMeetingForm.dataset.autoEnding === '1') {
                        window.__m2gHostIntentionalLeave = true;
                        if (window.M2GLiveKit && typeof window.M2GLiveKit.markIntentionalLeave === 'function') {
                            window.M2GLiveKit.markIntentionalLeave();
                        }
                        if (isRecording) {
                            e.preventDefault();
                            pendingEndMeetingSubmit = true;
                            setRecordStatus('سيتم إنهاء الاجتماع بعد حفظ التسجيل وبدء الرفع...', false);
                            stopBrowserRecording();
                        }
                        return;
                    }
                    if (!confirm(<?php echo json_encode(__('إنهاء الاجتماع للجميع؟'), 15, 512) ?>)) {
                        e.preventDefault();
                        return;
                    }
                    window.__m2gHostIntentionalLeave = true;
                    if (window.M2GLiveKit && typeof window.M2GLiveKit.markIntentionalLeave === 'function') {
                        window.M2GLiveKit.markIntentionalLeave();
                    }
                    if (!isRecording) return;
                    e.preventDefault();
                    pendingEndMeetingSubmit = true;
                    setRecordStatus('سيتم إنهاء الاجتماع بعد حفظ التسجيل وبدء الرفع...', false);
                    stopBrowserRecording();
                });
            }

            if (btnLectureAddScreen) {
                btnLectureAddScreen.addEventListener('click', function() {
                    if (!isRecording || recordingKind !== 'lecture') return;
                    setRecordButtonBusy(true);
                    attachLectureDisplayStream().then(function() {
                        setRecordButtonBusy(false);
                    }).catch(function() {
                        setRecordButtonBusy(false);
                        if (lectureDisplayStream) {
                            stopCaptureTracks(lectureDisplayStream);
                            lectureDisplayStream = null;
                        }
                        alert(<?php echo json_encode(__('تم الإلغاء أو لم يُسمح بمشاركة الشاشة.'), 15, 512) ?>);
                    });
                });
            }

            if (mxUploadModalBg) {
                mxUploadModalBg.addEventListener('click', function() {
                    mxShowUploadModal(false);
                });
            }
            if (mxUploadChip) {
                mxUploadChip.addEventListener('click', function() {
                    if (mxLastFailedJob && mxLastFailedJob.id && (mxLastFailedJob.status === 'failed' || mxLastFailedJob.status === 'uploading')) {
                        if (!mxOpenRecordingUploadTab(mxLastFailedJob.id)) {
                            mxShowUploadModal(true);
                            if (mxUploadModalTitle) mxUploadModalTitle.textContent = 'رفع معلّق';
                            if (mxUploadModalStatus) {
                                mxUploadModalStatus.textContent = 'تعذر فتح تاب جديد. اضغط «إعادة المحاولة» للرفع من هذه الصفحة.';
                            }
                            if (mxUploadModalRetry) mxUploadModalRetry.classList.remove('hidden');
                        } else {
                            setRecordStatus('تم فتح تاب الرفع لاستكمال الرفع.', false);
                        }
                        return;
                    }
                    mxShowUploadModal(true);
                });
            }
            if (mxUploadModalRetry) {
                mxUploadModalRetry.addEventListener('click', function() {
                    if (!mxLastFailedJob || !mxLastFailedJob.blob) return;
                    if (mxLastFailedJob.id && mxOpenRecordingUploadTab(mxLastFailedJob.id)) {
                        mxHideUploadUi();
                        setRecordStatus('تم فتح تاب الرفع لإعادة المحاولة.', false);
                        return;
                    }
                    var retryJob = Object.assign({}, mxLastFailedJob, { status: 'pending' });
                    mxRunUploadJob(retryJob).catch(function() {});
                });
            }

            if (!window.__mxClassroomOnlineHook) {
                window.__mxClassroomOnlineHook = true;
                window.addEventListener('online', function() {
                    if (mxLastFailedJob && mxLastFailedJob.id && (mxLastFailedJob.status === 'failed' || mxLastFailedJob.status === 'uploading')) {
                        if (mxOpenRecordingUploadTab(mxLastFailedJob.id)) {
                            setRecordStatus('عاد الاتصال — تم فتح تاب الرفع لإكمال الرفع.', false);
                            return;
                        }
                        var retryJob = Object.assign({}, mxLastFailedJob, { status: 'pending' });
                        mxShowUploadModal(true);
                        if (mxUploadModalStatus) {
                            mxUploadModalStatus.textContent = 'عاد الاتصال — جاري إعادة المحاولة من هذا التاب...';
                        }
                        mxRunUploadJob(retryJob).catch(function() {});
                    }
                });
            }

            mxIdbListMeetingJobs().then(function(list) {
                if (!list || !list.length) return;
                var failed = list.filter(function(j) { return j.status === 'failed' || j.status === 'uploading'; });
                if (!failed.length) return;
                mxLastFailedJob = failed.sort(function(a, b) { return (b.updatedAt || b.createdAt || 0) - (a.updatedAt || a.createdAt || 0); })[0];
                if (mxUploadChip && mxUploadChipText) {
                    mxUploadChipText.textContent = 'رفع معلّق — اضغط للمتابعة';
                    mxUploadChip.classList.remove('hidden');
                }
                setRecordStatus('يوجد رفع غير مكتمل — اضغط الشريط بالأسفل لفتح تاب الرفع وإكمال الرفع.', true);
            }).catch(function() {});

            function stopPrejoinMeter() {
                if (prejoinMeterRaf) {
                    cancelAnimationFrame(prejoinMeterRaf);
                    prejoinMeterRaf = 0;
                }
                if (prejoinAudioCtx) {
                    try { prejoinAudioCtx.close(); } catch (e) {}
                    prejoinAudioCtx = null;
                    prejoinAnalyser = null;
                }
                if (prejoinMeterFill) prejoinMeterFill.style.width = '0%';
            }

            function stopPrejoinStream() {
                stopPrejoinMeter();
                if (prejoinStream) {
                    prejoinStream.getTracks().forEach(function(track) {
                        try { track.stop(); } catch (e) {}
                    });
                    prejoinStream = null;
                }
                if (prejoinVideo) {
                    prejoinVideo.srcObject = null;
                    prejoinVideo.classList.add('is-hidden');
                }
                if (prejoinPlaceholder) prejoinPlaceholder.classList.remove('is-hidden');
                prejoinReady = false;
            }

            function hidePermissionGate() {
                stopPrejoinStream();
                if (!permissionGate) return;
                permissionGate.classList.add('is-hidden');
            }

            function setPermissionHelp(message, isError) {
                if (!permissionHelp) return;
                permissionHelp.textContent = message || '';
                permissionHelp.className = '';
                if (isError === true) permissionHelp.classList.add('is-error');
                else if (isError === false && message) permissionHelp.classList.add('is-ok');
            }

            function setPrejoinCta(label) {
                if (prejoinCtaLabel) prejoinCtaLabel.textContent = label;
                else if (requestMediaBtn) requestMediaBtn.textContent = label;
            }

            function syncPrejoinToggleUi() {
                if (prejoinToggleMic) {
                    prejoinToggleMic.classList.toggle('is-off', !prejoinMicOn);
                    prejoinToggleMic.setAttribute('aria-pressed', prejoinMicOn ? 'true' : 'false');
                    var micIcon = prejoinToggleMic.querySelector('i');
                    if (micIcon) micIcon.className = prejoinMicOn ? 'fas fa-microphone' : 'fas fa-microphone-slash';
                }
                if (prejoinToggleCam) {
                    prejoinToggleCam.classList.toggle('is-off', !prejoinCamOn);
                    prejoinToggleCam.setAttribute('aria-pressed', prejoinCamOn ? 'true' : 'false');
                    var camIcon = prejoinToggleCam.querySelector('i');
                    if (camIcon) camIcon.className = prejoinCamOn ? 'fas fa-video' : 'fas fa-video-slash';
                }
                if (prejoinStream) {
                    prejoinStream.getAudioTracks().forEach(function(t) { t.enabled = !!prejoinMicOn; });
                    prejoinStream.getVideoTracks().forEach(function(t) { t.enabled = !!prejoinCamOn; });
                }
                if (prejoinVideo && prejoinPlaceholder) {
                    var showVideo = !!(prejoinReady && prejoinCamOn && prejoinStream && prejoinStream.getVideoTracks().length);
                    prejoinVideo.classList.toggle('is-hidden', !showVideo);
                    prejoinPlaceholder.classList.toggle('is-hidden', showVideo);
                }
            }

            function startPrejoinMeter(stream) {
                stopPrejoinMeter();
                if (!stream || !stream.getAudioTracks().length) return;
                try {
                    var AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return;
                    prejoinAudioCtx = new AudioCtx();
                    prejoinAnalyser = prejoinAudioCtx.createAnalyser();
                    prejoinAnalyser.fftSize = 256;
                    var source = prejoinAudioCtx.createMediaStreamSource(stream);
                    source.connect(prejoinAnalyser);
                    var data = new Uint8Array(prejoinAnalyser.frequencyBinCount);
                    function tick() {
                        if (!prejoinAnalyser || !prejoinMeterFill) return;
                        prejoinAnalyser.getByteFrequencyData(data);
                        var sum = 0;
                        for (var i = 0; i < data.length; i++) sum += data[i];
                        var avg = sum / data.length;
                        var level = prejoinMicOn ? Math.min(100, Math.round((avg / 90) * 100)) : 0;
                        prejoinMeterFill.style.width = level + '%';
                        prejoinMeterRaf = requestAnimationFrame(tick);
                    }
                    if (prejoinAudioCtx.state === 'suspended') {
                        prejoinAudioCtx.resume().catch(function() {});
                    }
                    tick();
                } catch (e) {}
            }

            function mediaErrorCode(err) {
                return err && err.name ? String(err.name) : '';
            }

            function isHardMediaDeny(err) {
                var code = mediaErrorCode(err);
                return code === 'NotAllowedError' || code === 'PermissionDeniedError' || code === 'SecurityError';
            }

            function mapMediaErrorToArabic(err) {
                var code = mediaErrorCode(err);
                if (code === 'NotAllowedError' || code === 'PermissionDeniedError') {
                    return 'المتصفح رفض الإذن. افتح رمز القفل بجانب الرابط ثم اسمح للكاميرا والميكروفون، أو ادخل بدون أجهزة.';
                }
                if (code === 'NotFoundError' || code === 'DevicesNotFoundError') {
                    return 'لا توجد كاميرا أو ميكروفون متصل بالجهاز. يمكنك الدخول بدون أجهزة.';
                }
                if (code === 'NotReadableError' || code === 'TrackStartError' || code === 'AbortError') {
                    return 'تعذر تشغيل الكاميرا/الميكروفون (قد يكون مستخدمًا في Zoom أو Teams أو تبويب آخر). أغلقه ثم أعد المحاولة، أو ادخل بدون أجهزة.';
                }
                if (code === 'OverconstrainedError' || code === 'ConstraintNotSatisfiedError') {
                    return 'إعدادات الجهاز غير متوافقة. جرّب مرة أخرى، أو ادخل بدون أجهزة.';
                }
                if (code === 'SecurityError') {
                    return 'حظر أمني من المتصفح. تأكد من فتح الموقع عبر HTTPS.';
                }
                return 'تعذر الوصول للكاميرا أو الميكروفون. جرّب مرة أخرى، أو اضغط «دخول بدون أجهزة».' + (code ? ' (' + code + ')' : '');
            }

            async function queryMediaPermission(name) {
                try {
                    if (!navigator.permissions || typeof navigator.permissions.query !== 'function') return '';
                    var status = await navigator.permissions.query({ name: name });
                    return status && status.state ? status.state : '';
                } catch (e) {
                    return '';
                }
            }

            async function openMicStream() {
                var attempts = [
                    { echoCancellation: true, noiseSuppression: true, autoGainControl: true },
                    true
                ];
                var lastErr = null;
                for (var i = 0; i < attempts.length; i++) {
                    try {
                        return await navigator.mediaDevices.getUserMedia({ audio: attempts[i], video: false });
                    } catch (err) {
                        lastErr = err;
                        if (isHardMediaDeny(err)) throw err;
                    }
                }
                throw lastErr || new DOMException('mic', 'NotFoundError');
            }

            async function openCamStream() {
                var attempts = [
                    { width: { ideal: 1280 }, height: { ideal: 720 } },
                    true
                ];
                var lastErr = null;
                for (var i = 0; i < attempts.length; i++) {
                    try {
                        return await navigator.mediaDevices.getUserMedia({ audio: false, video: attempts[i] });
                    } catch (err) {
                        lastErr = err;
                        if (isHardMediaDeny(err)) return null;
                    }
                }
                return null;
            }

            async function acquirePrejoinStream() {
                var micDenied = await queryMediaPermission('microphone');
                var camDenied = await queryMediaPermission('camera');
                if (micDenied === 'denied' && camDenied === 'denied') {
                    throw new DOMException('denied', 'NotAllowedError');
                }

                var micStream = null;
                var camStream = null;
                var micErr = null;
                try {
                    if (micDenied !== 'denied') micStream = await openMicStream();
                } catch (err) {
                    micErr = err;
                }
                try {
                    if (camDenied !== 'denied') camStream = await openCamStream();
                } catch (err) {}

                var tracks = [];
                if (micStream) tracks = tracks.concat(micStream.getAudioTracks());
                if (camStream) tracks = tracks.concat(camStream.getVideoTracks());
                if (!tracks.length) {
                    throw micErr || new DOMException('media', 'NotFoundError');
                }
                return new MediaStream(tracks);
            }

            function applyPrejoinPrefsAndJoin(forceNoDevices) {
                window.__m2gPrejoinPrefs = {
                    mute_on_join: forceNoDevices ? true : !prejoinMicOn,
                    video_off_on_join: forceNoDevices ? true : !prejoinCamOn,
                };
                setPermissionHelp(forceNoDevices ? 'جاري الدخول بدون أجهزة...' : 'جاري فتح الاجتماع...', false);
                hidePermissionGate();
                initJitsi();
            }

            async function enablePrejoinDevices() {
                if (!navigator.mediaDevices || typeof navigator.mediaDevices.getUserMedia !== 'function') {
                    setPermissionHelp('المتصفح لا يدعم طلب الأذونات تلقائياً. سنحاول الدخول مباشرة.', true);
                    applyPrejoinPrefsAndJoin(false);
                    return false;
                }
                if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                    setPermissionHelp('المتصفح يشترط HTTPS لطلب إذن الميكروفون والكاميرا.', true);
                    applyPrejoinPrefsAndJoin(false);
                    return false;
                }

                setPermissionHelp('جاري طلب الإذن من المتصفح...', false);
                var stream = await acquirePrejoinStream();
                stopPrejoinStream();
                prejoinStream = stream;
                prejoinReady = true;
                var hasMic = stream.getAudioTracks().length > 0;
                var hasCam = stream.getVideoTracks().length > 0;
                if (!hasMic) prejoinMicOn = false;
                if (!hasCam) prejoinCamOn = false;
                if (prejoinVideo) {
                    prejoinVideo.srcObject = stream;
                    prejoinVideo.play().catch(function() {});
                }
                startPrejoinMeter(stream);
                syncPrejoinToggleUi();
                setPrejoinCta('دخول الاجتماع');
                if (hasMic && hasCam) {
                    setPermissionHelp('تم التفعيل. راجع المعاينة ثم اضغط دخول الاجتماع.', false);
                } else if (hasMic) {
                    setPermissionHelp('الميكروفون جاهز. الكاميرا غير متاحة، ويمكنك الدخول الآن.', false);
                } else if (hasCam) {
                    setPermissionHelp('الكاميرا جاهزة. الميكروفون غير متاح، ويمكنك الدخول الآن.', false);
                } else {
                    setPermissionHelp('لم يُفتح جهاز. يمكنك الدخول بدون أجهزة.', true);
                }
                return true;
            }

            async function requestMediaPermission() {
                try {
                    if (requestMediaBtn) requestMediaBtn.disabled = true;
                    if (!prejoinReady) {
                        await enablePrejoinDevices();
                        return;
                    }
                    applyPrejoinPrefsAndJoin(false);
                } catch (err) {
                    console.error('Media permission error:', err);
                    var detail = err && err.message ? String(err.message) : '';
                    setPermissionHelp(mapMediaErrorToArabic(err) + (detail ? ' — ' + detail : ''), true);
                    prejoinReady = false;
                    setPrejoinCta('تفعيل الأجهزة');
                } finally {
                    if (requestMediaBtn) requestMediaBtn.disabled = false;
                }
            }

            if (prejoinToggleMic) {
                prejoinToggleMic.addEventListener('click', function() {
                    prejoinMicOn = !prejoinMicOn;
                    syncPrejoinToggleUi();
                });
            }
            if (prejoinToggleCam) {
                prejoinToggleCam.addEventListener('click', function() {
                    prejoinCamOn = !prejoinCamOn;
                    syncPrejoinToggleUi();
                });
            }

            function initJitsi() {
                if (!window.M2GLiveKit || typeof window.M2GLiveKit.connect !== 'function') {
                    showError();
                    return;
                }
                try {
                    window.M2GLiveKit.connect().then(function () {
                        hasJoinedConference = true;
                        if (typeof resizeWbCanvas === 'function') {
                            setTimeout(resizeWbCanvas, 300);
                            setTimeout(resizeWbCanvas, 1200);
                        }
                    }).catch(function (e) {
                        console.error('LiveKit init error:', e);
                        showError();
                    });
                    api = {
                        executeCommand: function (cmd) {
                            if (cmd === 'hangup' && window.M2GLiveKit) {
                                window.__m2gHostIntentionalLeave = true;
                                if (typeof window.M2GLiveKit.markIntentionalLeave === 'function') {
                                    window.M2GLiveKit.markIntentionalLeave();
                                }
                                window.M2GLiveKit.disconnect({ intentional: true });
                            }
                        },
                        addEventListener: function () {}
                    };
                } catch (e) {
                    console.error('LiveKit init error:', e);
                    showError();
                }
            }

            function formatBillClock(total) {
                total = Math.max(0, parseInt(total, 10) || 0);
                var m = Math.floor(total / 60);
                var s = total % 60;
                return m + ':' + String(s).padStart(2, '0');
            }

            function applyHostPresence(data) {
                if (!data) return;
                billedRunning = !!data.billed_running;
                billedSeconds = parseInt(data.billed_seconds, 10) || 0;
                if (data.planned_seconds) plannedSeconds = parseInt(data.planned_seconds, 10) || plannedSeconds;
                lastPresenceAt = Date.now();
            }

            function tickMeetingTimer() {
                if (!timerChip && !timerChipMobile) return;
                if (isLessonMeeting) {
                    var shown = billedSeconds;
                    if (billedRunning) {
                        shown += Math.floor((Date.now() - lastPresenceAt) / 1000);
                    }
                    var left = Math.max(0, plannedSeconds - shown);
                    var text;
                    if (!billedRunning) {
                        text = 'العداد متوقف — بانتظار الطالب';
                    } else {
                        text = 'وقت الحصة المحتسب: ' + formatBillClock(shown) + ' / المتبقي ' + formatBillClock(left);
                    }
                    if (timerChip) timerChip.textContent = text;
                    if (timerChipMobile) timerChipMobile.textContent = billedRunning ? formatBillClock(shown) : 'متوقف';
                    if (left <= 0 && billedRunning && !academicObserverMode) {
                        if (endMeetingForm && !endMeetingForm.dataset.autoEnding) {
                            endMeetingForm.dataset.autoEnding = '1';
                            if (typeof endMeetingForm.requestSubmit === 'function') {
                                endMeetingForm.requestSubmit();
                            } else {
                                endMeetingForm.submit();
                            }
                        }
                        return;
                    }
                    return;
                }
                if (!meetingEndsAt) return;
                var end = new Date(meetingEndsAt).getTime();
                var nowTs = Date.now();
                var diff = end - nowTs;
                if (diff <= 0) {
                    if (timerChip) {
                        timerChip.textContent = 'انتهت المدة المسموح بها';
                        timerChip.classList.remove('bg-amber-500/20', 'border-amber-500/30', 'text-amber-200');
                        timerChip.classList.add('bg-rose-600/20', 'border-rose-500/30', 'text-rose-200');
                    }
                    if (timerChipMobile) {
                        timerChipMobile.textContent = 'انتهت المدة';
                        timerChipMobile.classList.remove('bg-amber-500/20', 'border-amber-500/30', 'text-amber-200');
                        timerChipMobile.classList.add('bg-rose-600/20', 'border-rose-500/30', 'text-rose-200');
                    }
                    window.__m2gHostIntentionalLeave = true;
                    window.location.href = roomExitUrl;
                    return;
                }
                var mins = Math.floor(diff / 60000);
                var secs = Math.floor((diff % 60000) / 1000);
                var fullText = 'الوقت المتبقي: ' + mins + ':' + String(secs).padStart(2, '0');
                var shortText = mins + ':' + String(secs).padStart(2, '0');
                if (timerChip) timerChip.textContent = fullText;
                if (timerChipMobile) timerChipMobile.textContent = shortText;
            }
            setInterval(tickMeetingTimer, 1000);
            tickMeetingTimer();

            if (presenceHeartbeatUrl) {
                var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                var csrfVal = csrfMeta ? csrfMeta.getAttribute('content') : '';
                function pingPresence() {
                    fetch(presenceHeartbeatUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfVal,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ _token: csrfVal })
                    }).then(function (r) { return r.json(); }).then(applyHostPresence).catch(function () {});
                }
                pingPresence();
                setInterval(pingPresence, 15000);
                // التبويب الخلفي بيبطّئ التايمر — نبضة فورية لما الصفحة ترجع
                document.addEventListener('visibilitychange', function () {
                    if (!document.hidden) pingPresence();
                });
                window.addEventListener('online', pingPresence);
                // leave بس عند مغادرة متعمدة — beforeunload كان بيعلّم المعلم «خرج» مع كل ريفريش/تنقل
                window.addEventListener('pagehide', function (e) {
                    if (!presenceLeaveUrl || !window.__m2gHostIntentionalLeave) return;
                    if (e.persisted) return;
                    try {
                        navigator.sendBeacon(presenceLeaveUrl, new Blob([JSON.stringify({ _token: csrfVal })], { type: 'application/json' }));
                    } catch (err) {}
                });
            }

            if (requestMediaBtn) {
                requestMediaBtn.addEventListener('click', requestMediaPermission);
            }
            if (joinWithoutMediaBtn) {
                joinWithoutMediaBtn.addEventListener('click', function() {
                    applyPrejoinPrefsAndJoin(true);
                });
            }
            syncPrejoinToggleUi();
            if (academicObserverMode) {
                applyPrejoinPrefsAndJoin(true);
            }
        })();
    </script>
    <script>
        (function () {
            var wrap = document.getElementById('pkg-features-dd-wrap');
            var btn = document.getElementById('pkg-features-dd-btn');
            var panel = document.getElementById('pkg-features-dd-panel');
            var chev = document.getElementById('pkg-features-dd-chevron');
            if (!wrap || !btn || !panel) return;
            function setOpen(open) {
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (chev) chev.style.transform = open ? 'rotate(180deg)' : '';
                if (!open) {
                    panel.classList.add('hidden');
                    if (typeof window.mxClearClassroomDropdownPosition === 'function') {
                        window.mxClearClassroomDropdownPosition(panel);
                    }
                } else if (typeof window.mxPositionClassroomDropdown === 'function') {
                    panel.style.opacity = '0';
                    panel.style.pointerEvents = 'none';
                    panel.classList.remove('hidden');
                    panel.classList.add('mx-dd-visible');
                    window.mxPositionClassroomDropdown(panel, wrap, btn);
                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            panel.style.transition = 'opacity 0.14s ease-out';
                            panel.style.opacity = '1';
                            panel.style.pointerEvents = '';
                            window.mxPositionClassroomDropdown(panel, wrap, btn);
                        });
                    });
                }
            }
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                setOpen(panel.classList.contains('hidden'));
            });
            document.addEventListener('mousedown', function (e) {
                if (!wrap.contains(e.target)) setOpen(false);
            }, true);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setOpen(false);
            });
            var pkgResizeT = null;
            window.addEventListener('resize', function () {
                if (panel.classList.contains('hidden') || typeof window.mxPositionClassroomDropdown !== 'function') return;
                if (pkgResizeT) clearTimeout(pkgResizeT);
                pkgResizeT = setTimeout(function () {
                    pkgResizeT = null;
                    window.mxPositionClassroomDropdown(panel, wrap, btn);
                }, 80);
            });
        })();
    </script>
</body>
</html>
<?php /**PATH /Users/cityphone/Documents/math2go/resources/views/student/classroom/room.blade.php ENDPATH**/ ?>