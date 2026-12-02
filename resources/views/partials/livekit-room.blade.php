{{--
  Shared LiveKit room — high quality + participants panel + settings + chat.
  Required: $livekitTokenUrl
  Optional: $livekitContainerId, $livekitParticipantToken, $livekitAutoConnect,
            $livekitOnReadyJs, $livekitOnLeftJs, $livekitExtraBody, $livekitInviteUrl,
            $livekitHiddenObserver, $livekitWhiteboard
--}}
@php
    $lkContainerId = $livekitContainerId ?? 'livekit-room-root';
    $lkAuto = ($livekitAutoConnect ?? true) ? 'true' : 'false';
    $lkParticipantToken = $livekitParticipantToken ?? null;
    $lkExtraBody = $livekitExtraBody ?? [];
    $lkInviteUrl = $livekitInviteUrl ?? null;
    $lkHiddenObserver = !empty($livekitHiddenObserver);
    $lkWhiteboard = ($livekitWhiteboard ?? true);
@endphp
<style>
    #{{ $lkContainerId }} {
        position: relative;
        width: 100%;
        height: 100%;
        min-height: 0;
        max-height: 100%;
        background: #0b0b0b;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        color: #f2f2f2;
    }
    #{{ $lkContainerId }} .lk-shell {
        flex: 1;
        min-height: 0;
        display: flex;
        position: relative;
        overflow: hidden;
        background: #0b0b0b;
    }
    #{{ $lkContainerId }} .lk-main {
        flex: 1;
        min-width: 0;
        min-height: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        position: relative;
    }
    #{{ $lkContainerId }} .lk-meta {
        position: absolute;
        top: 12px;
        inset-inline-start: 12px;
        z-index: 3;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
        color: #e8e8e8;
        font-size: 11px;
        pointer-events: none;
    }
    #{{ $lkContainerId }} .lk-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 999px;
        background: rgba(20, 20, 20, 0.72);
        border: 1px solid rgba(255, 255, 255, 0.08);
        cursor: pointer;
        pointer-events: auto;
        backdrop-filter: blur(10px);
    }
    #{{ $lkContainerId }} .lk-meta-pill.is-good { color: #8fdf9c; }
    #{{ $lkContainerId }} .lk-meta-pill.is-ok { color: #f5c452; }
    #{{ $lkContainerId }} .lk-meta-pill.is-bad { color: #ff8a80; }
    #{{ $lkContainerId }} .lk-stage {
        flex: 1 1 auto;
        min-height: 0;
        display: grid;
        gap: 10px;
        padding: 10px 10px 6px;
        overflow: hidden;
        align-content: stretch;
        grid-template-columns: repeat(auto-fit, minmax(0, 1fr));
        grid-auto-rows: minmax(0, 1fr);
        background: #0b0b0b;
    }
    #{{ $lkContainerId }} .lk-stage[data-count="1"] { grid-template-columns: 1fr; grid-template-rows: 1fr; }
    #{{ $lkContainerId }} .lk-stage[data-count="2"] { grid-template-columns: 1fr 1fr; grid-template-rows: 1fr; }
    @media (max-width: 700px) {
        #{{ $lkContainerId }} .lk-stage[data-count="2"] { grid-template-columns: 1fr; grid-template-rows: 1fr 1fr; }
    }
    #{{ $lkContainerId }} .lk-stage[data-count="3"],
    #{{ $lkContainerId }} .lk-stage[data-count="4"] { grid-template-columns: 1fr 1fr; grid-template-rows: 1fr 1fr; }
    #{{ $lkContainerId }} .lk-stage[data-count="5"],
    #{{ $lkContainerId }} .lk-stage[data-count="6"] { grid-template-columns: repeat(3, minmax(0, 1fr)); grid-template-rows: 1fr 1fr; }
    @media (max-width: 900px) {
        #{{ $lkContainerId }} .lk-stage[data-count="5"],
        #{{ $lkContainerId }} .lk-stage[data-count="6"] { grid-template-columns: 1fr 1fr; grid-template-rows: repeat(3, minmax(0, 1fr)); }
    }
    #{{ $lkContainerId }} .lk-stage[data-count="many"] {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        grid-auto-rows: minmax(120px, 1fr);
        overflow: auto;
    }
    #{{ $lkContainerId }}.lk-pip-1on1:not(.lk-focus-mode) .lk-stage {
        display: block;
        position: relative;
    }
    #{{ $lkContainerId }}.lk-pip-1on1:not(.lk-focus-mode) .lk-tile:not(.is-local) {
        position: absolute;
        inset: 8px;
        width: auto;
        height: auto;
        border-radius: 12px;
    }
    #{{ $lkContainerId }}.lk-pip-1on1:not(.lk-focus-mode) .lk-tile.is-local {
        position: absolute;
        width: min(34vw, 280px);
        height: min(22vw, 158px);
        min-height: 96px;
        bottom: 14px;
        inset-inline-end: 14px;
        z-index: 3;
        border-radius: 10px;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }
    @media (max-width: 640px) {
        #{{ $lkContainerId }}.lk-pip-1on1:not(.lk-focus-mode) .lk-tile.is-local {
            width: 42vw;
            height: 26vw;
            min-height: 86px;
        }
    }
    #{{ $lkContainerId }}.lk-focus-mode .lk-stage {
        display: flex !important;
        flex-direction: column;
        overflow: hidden;
    }
    #{{ $lkContainerId }}.lk-focus-mode .lk-tile.is-focus {
        flex: 1 1 auto;
        min-height: 0 !important;
        width: 100%;
    }
    #{{ $lkContainerId }}.lk-focus-mode .lk-focus-others {
        flex: 0 0 auto;
        display: flex;
        gap: 8px;
        overflow-x: auto;
        max-height: 104px;
        padding-bottom: 2px;
    }
    #{{ $lkContainerId }}.lk-focus-mode .lk-focus-others .lk-tile {
        flex: 0 0 148px;
        width: 148px;
        height: 88px;
    }
    #{{ $lkContainerId }} .lk-tile {
        position: relative;
        background: #1a1a1a;
        border-radius: 10px;
        overflow: hidden;
        min-width: 0;
        min-height: 0;
        width: 100%;
        height: 100%;
        border: 2px solid transparent;
        transition: border-color .15s, box-shadow .15s;
    }
    #{{ $lkContainerId }} .lk-tile.is-speaking {
        border-color: #2d8a46;
        box-shadow: 0 0 0 1px rgba(45, 138, 70, 0.35);
    }
    #{{ $lkContainerId }} .lk-tile.is-hand {
        border-color: #e6b325;
    }
    #{{ $lkContainerId }} .lk-tile video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        background: #111;
    }
    #{{ $lkContainerId }} .lk-tile.is-cam-off video {
        display: none;
    }
    #{{ $lkContainerId }} .lk-tile.is-screen video {
        object-fit: contain;
        background: #000;
        display: block;
    }
    #{{ $lkContainerId }} .lk-avatar {
        position: absolute;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 10px;
        background: radial-gradient(circle at 50% 42%, #2a2a2a 0%, #141414 72%);
        z-index: 1;
    }
    #{{ $lkContainerId }} .lk-tile.is-cam-off:not(.is-screen) .lk-avatar {
        display: flex;
    }
    #{{ $lkContainerId }} .lk-avatar-circle {
        width: min(30%, 108px);
        aspect-ratio: 1;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #0e71eb;
        color: #fff;
        font-weight: 700;
        font-size: clamp(1rem, 3vw, 1.8rem);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.35);
    }
    #{{ $lkContainerId }} .lk-avatar-name {
        color: #f0f0f0;
        font-size: 13px;
        font-weight: 600;
        max-width: 80%;
        text-align: center;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    #{{ $lkContainerId }} .lk-tile-label {
        position: absolute;
        inset-inline-start: 10px;
        bottom: 10px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        max-width: calc(100% - 20px);
        font-size: 12px;
        font-weight: 600;
        color: #fff;
        background: rgba(12, 12, 12, 0.7);
        border-radius: 6px;
        padding: 4px 8px;
        pointer-events: none;
        backdrop-filter: blur(8px);
    }
    #{{ $lkContainerId }} .lk-tile-label span {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #{{ $lkContainerId }} .lk-tile.is-cam-off:not(.is-screen) .lk-tile-label {
        display: inline-flex;
    }
    #{{ $lkContainerId }} .lk-toolbar {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px calc(10px + env(safe-area-inset-bottom, 0px));
        border-top: 1px solid #1a1a1a;
        background: #242424;
        flex-shrink: 0;
    }
    #{{ $lkContainerId }} .lk-toolbar-cluster {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    #{{ $lkContainerId }} .lk-toolbar-cluster--end { margin-inline-start: auto; }
    #{{ $lkContainerId }} .lk-toolbar button {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        min-width: 58px;
        border-radius: 0;
        border: 0;
        background: transparent;
        color: #ececec;
        font-size: 11px;
        font-weight: 500;
        padding: 0;
        cursor: pointer;
    }
    #{{ $lkContainerId }} .lk-toolbar .lk-tb-icon {
        width: 44px;
        height: 44px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #3d3d3d;
        color: #fff;
        font-size: 16px;
        transition: background .15s, transform .12s;
    }
    #{{ $lkContainerId }} .lk-toolbar button:hover .lk-tb-icon { background: #4c4c4c; }
    #{{ $lkContainerId }} .lk-toolbar button.is-off .lk-tb-icon {
        background: #de3939;
        color: #fff;
    }
    #{{ $lkContainerId }} .lk-toolbar button.is-active .lk-tb-icon {
        background: #0e71eb;
    }
    #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave] {
        min-width: auto;
        flex-direction: row;
        gap: 8px;
        background: #de3939;
        color: #fff;
        border-radius: 10px;
        padding: 10px 16px;
        font-weight: 700;
        font-size: 13px;
        align-self: center;
    }
    #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave] .lk-tb-icon {
        width: auto;
        height: auto;
        background: transparent;
        font-size: 14px;
    }
    #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave]:hover { background: #c62f2f; }
    @media (max-width: 720px) {
        #{{ $lkContainerId }} .lk-toolbar { justify-content: center; gap: 6px; padding-inline: 8px; }
        #{{ $lkContainerId }} .lk-toolbar .lk-tb-label { display: none; }
        #{{ $lkContainerId }} .lk-toolbar button { min-width: 44px; }
        #{{ $lkContainerId }} .lk-toolbar .lk-tb-icon { width: 42px; height: 42px; }
        #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave] { padding: 9px 12px; }
        #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave] .lk-tb-label { display: none; }
    }
    #{{ $lkContainerId }} .lk-status {
        position: absolute; inset: 0; z-index: 5;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 10px; color: #cfcfcf; font-size: 14px; background: #111; text-align: center; padding: 1.5rem;
    }
    #{{ $lkContainerId }} .lk-status.is-hidden { display: none; }
    #{{ $lkContainerId }} .lk-drawer {
        width: min(360px, 92vw);
        max-width: 100%;
        height: 100%;
        align-self: stretch;
        background: #2d2d2d;
        border-inline-start: 1px solid #1f1f1f;
        display: none;
        flex-direction: column;
        min-height: 0;
        z-index: 4;
        overflow: hidden;
    }
    #{{ $lkContainerId }} .lk-drawer.is-open { display: flex; }
    #{{ $lkContainerId }} .lk-drawer-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 16px; border-bottom: 1px solid #3a3a3a;
        color: #fff; font-weight: 700; font-size: 15px; flex-shrink: 0;
        background: #242424;
    }
    #{{ $lkContainerId }} .lk-drawer-head button {
        border: 0; background: transparent; color: #bdbdbd; cursor: pointer; font-size: 18px;
    }
    #{{ $lkContainerId }} .lk-drawer-body {
        flex: 1; min-height: 0; overflow: auto; padding: 12px;
        display: flex; flex-direction: column;
    }
    #{{ $lkContainerId }} .lk-person {
        display: flex; align-items: center; gap: 10px;
        padding: 9px 10px; border-radius: 10px; margin-bottom: 6px;
        background: #3a3a3a; color: #f2f2f2; font-size: 13px;
    }
    #{{ $lkContainerId }} .lk-person-av {
        width: 34px; height: 34px; border-radius: 999px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        background: #0e71eb; color: #fff; font-weight: 700; font-size: 12px;
    }
    #{{ $lkContainerId }} .lk-person-meta { flex: 1; min-width: 0; }
    #{{ $lkContainerId }} .lk-person-meta strong { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    #{{ $lkContainerId }} .lk-person-meta small { color: #b5b5b5; font-size: 11px; }
    #{{ $lkContainerId }} .lk-person-flags { display: flex; gap: 6px; color: #9a9a9a; font-size: 12px; }
    #{{ $lkContainerId }} .lk-person-flags .on { color: #8fdf9c; }
    #{{ $lkContainerId }} .lk-person-flags .warn { color: #f5c452; }
    #{{ $lkContainerId }} .lk-field { margin-bottom: 12px; }
    #{{ $lkContainerId }} .lk-field label { display: block; color: #b5b5b5; font-size: 11px; margin-bottom: 4px; }
    #{{ $lkContainerId }} .lk-field select,
    #{{ $lkContainerId }} .lk-field input {
        width: 100%; border-radius: 10px; border: 1px solid #4a4a4a;
        background: #1f1f1f; color: #f2f2f2; padding: 8px 10px; font-size: 13px;
    }
    #{{ $lkContainerId }} .lk-drawer[data-lk-chat] .lk-drawer-body {
        overflow: hidden;
        padding: 0;
        height: 100%;
    }
    #{{ $lkContainerId }} .lk-chat-log {
        flex: 1 1 auto;
        min-height: 0;
        max-height: none;
        overflow-y: auto;
        overflow-x: hidden;
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin: 0;
        padding: 12px 14px;
    }
    #{{ $lkContainerId }} .lk-chat-log:empty::before {
        content: 'لا توجد رسائل بعد';
        color: #8a8a8a;
        font-size: 13px;
        text-align: center;
        margin: auto;
        padding: 24px 8px;
    }
    #{{ $lkContainerId }} .lk-chat-msg {
        background: #3a3a3a; border-radius: 10px; padding: 8px 10px; color: #f2f2f2; font-size: 12px;
        word-break: break-word;
    }
    #{{ $lkContainerId }} .lk-chat-msg b { color: #8ec4ff; }
    #{{ $lkContainerId }} .lk-chat-form {
        display: flex;
        align-items: stretch;
        gap: 8px;
        width: 100%;
        flex: 0 0 auto;
        margin: 0;
        padding: 10px 12px calc(10px + env(safe-area-inset-bottom, 0px));
        border-top: 1px solid #3a3a3a;
        background: #242424;
        box-sizing: border-box;
    }
    #{{ $lkContainerId }} .lk-chat-form input {
        flex: 1 1 auto;
        min-width: 0;
        width: 100%;
        height: 40px;
        border-radius: 10px;
        border: 1px solid #4a4a4a;
        background: #1f1f1f;
        color: #f2f2f2;
        padding: 0 12px;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
    }
    #{{ $lkContainerId }} .lk-chat-form input::placeholder { color: #8a8a8a; }
    #{{ $lkContainerId }} .lk-chat-form input:focus {
        border-color: #0e71eb;
        box-shadow: 0 0 0 2px rgba(14, 113, 235, 0.25);
    }
    #{{ $lkContainerId }} .lk-chat-form button {
        flex: 0 0 auto;
        height: 40px;
        border: 0;
        border-radius: 10px;
        background: #0e71eb;
        color: #fff;
        padding: 0 14px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        white-space: nowrap;
    }
    #{{ $lkContainerId }} .lk-toast {
        position: absolute; top: 12px; left: 50%; transform: translateX(-50%);
        z-index: 6; background: rgba(36, 36, 36, 0.96); color: #f2f2f2;
        border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 999px;
        padding: 8px 14px; font-size: 12px; display: none;
        box-shadow: 0 10px 28px rgba(0,0,0,.35);
    }
    #{{ $lkContainerId }} .lk-toast.is-on { display: block; }
    #{{ $lkContainerId }}.lk-covert [data-lk-mic],
    #{{ $lkContainerId }}.lk-covert [data-lk-cam],
    #{{ $lkContainerId }}.lk-covert [data-lk-screen],
    #{{ $lkContainerId }}.lk-covert [data-lk-hand],
    #{{ $lkContainerId }}.lk-covert [data-lk-chat-form],
    #{{ $lkContainerId }}.lk-covert [data-lk-settings-btn] { display: none !important; }
    @media (max-width: 820px) {
        #{{ $lkContainerId }} .lk-drawer {
            position: absolute; inset-inline-end: 0; top: 0; bottom: 0;
            box-shadow: -12px 0 40px rgba(0,0,0,.45);
        }
    }

    /* أدوات تحكم المعلم في قائمة المشاركين */
    #{{ $lkContainerId }} .lk-mod { display: flex; gap: 4px; flex-shrink: 0; }
    #{{ $lkContainerId }} .lk-mod-btn {
        width: 30px; height: 30px; border-radius: 8px; border: 0; cursor: pointer;
        background: #3a3a3a; color: #f2f2f2; display: grid; place-items: center; font-size: 12px;
    }
    #{{ $lkContainerId }} .lk-mod-btn:hover { background: #c62f2f; }
    #{{ $lkContainerId }} .lk-host-bar { display: flex; justify-content: flex-end; flex-wrap: wrap; gap: 6px; margin-bottom: 8px; }
    #{{ $lkContainerId }} .lk-host-bar button {
        border: 0; cursor: pointer; border-radius: 10px; padding: 7px 12px; font-size: 12.5px; font-weight: 700;
        background: #3a3a3a; color: #f2f2f2; display: inline-flex; gap: 6px; align-items: center;
    }
    #{{ $lkContainerId }} .lk-float-scrim {
        display: none; position: absolute; inset: 0; z-index: 3; background: rgba(15, 27, 61, 0.35);
    }
    #{{ $lkContainerId }} .lk-float-scrim.is-on { display: block; }
    #{{ $lkContainerId }} .lk-drawer.is-open { z-index: 5; }

    /* ═══ math2go Live Light — الغرفة (CSS فقط، نفس العناصر ونفس السلوك) ═══ */
    #{{ $lkContainerId }} {
        background: var(--lv-bg, #F4F7FD);
        color: var(--lv-ink, #0F1B3D);
        font-family: "IBM Plex Sans Arabic", system-ui, sans-serif;
    }
    #{{ $lkContainerId }} .lk-shell { background: var(--lv-bg, #F4F7FD); }
    #{{ $lkContainerId }} .lk-stage { background: var(--lv-bg, #F4F7FD); gap: 14px; padding: 14px 14px 10px; }

    /* شارات الحالة */
    #{{ $lkContainerId }} .lk-meta { top: 18px; inset-inline-start: 18px; gap: 8px; }
    #{{ $lkContainerId }} .lk-meta-pill {
        background: rgba(255, 255, 255, 0.92); border: 1px solid var(--lv-line, #E1E8F4);
        backdrop-filter: blur(10px); border-radius: 999px; padding: 6px 12px;
        font-size: 12.5px; font-weight: 600; color: var(--lv-ink, #0F1B3D);
        box-shadow: 0 6px 16px rgba(15, 27, 61, 0.08);
    }
    #{{ $lkContainerId }} .lk-meta-pill.is-good { color: #0B8A55; }
    #{{ $lkContainerId }} .lk-meta-pill.is-ok { color: #A15C00; }
    #{{ $lkContainerId }} .lk-meta-pill.is-bad { color: #D8264A; }

    /* بلاطات المشاركين — ألوان زاهية متدرجة لكل مشارك */
    #{{ $lkContainerId }} .lk-tile {
        background: #0F1B3D; border-radius: 20px; overflow: hidden;
        border: 3px solid transparent;
        box-shadow: 0 10px 26px rgba(15, 27, 61, 0.10);
        transition: border-color .2s, box-shadow .2s, transform .2s;
    }
    #{{ $lkContainerId }} .lk-tile.is-speaking { border-color: var(--lv-ok, #12B76A); box-shadow: 0 0 0 5px rgba(18, 183, 106, 0.18), 0 10px 26px rgba(15,27,61,.10); }
    #{{ $lkContainerId }} .lk-tile.is-hand { border-color: var(--lv-amber, #FFB020); box-shadow: 0 0 0 5px rgba(255, 176, 32, 0.22), 0 10px 26px rgba(15,27,61,.10); }
    #{{ $lkContainerId }} .lk-tile.is-screen { background: #fff; border: 1px solid var(--lv-line, #E1E8F4); }
    #{{ $lkContainerId }} .lk-tile.is-cam-off:not(.is-screen) { background: linear-gradient(145deg, #EAF0FF 0%, #F3ECFF 100%); }
    #{{ $lkContainerId }} .lk-tile.is-cam-off:not(.is-screen):nth-child(4n+2) { background: linear-gradient(145deg, #E3FAF7 0%, #EAF0FF 100%); }
    #{{ $lkContainerId }} .lk-tile.is-cam-off:not(.is-screen):nth-child(4n+3) { background: linear-gradient(145deg, #FFF1E6 0%, #FFEAF0 100%); }
    #{{ $lkContainerId }} .lk-tile.is-cam-off:not(.is-screen):nth-child(4n+4) { background: linear-gradient(145deg, #EEF9E8 0%, #E3F6FF 100%); }
    #{{ $lkContainerId }} .lk-avatar { background: transparent; }
    #{{ $lkContainerId }} .lk-avatar-circle {
        background: var(--lv-grad, linear-gradient(135deg,#3D5AFE,#7C4DFF)); color: #fff; font-weight: 800;
        box-shadow: 0 0 0 8px rgba(255, 255, 255, 0.75), 0 14px 30px rgba(61, 90, 254, 0.28);
    }
    #{{ $lkContainerId }} .lk-tile:nth-child(4n+2) .lk-avatar-circle { background: linear-gradient(135deg, #00B8A9, #3D5AFE); }
    #{{ $lkContainerId }} .lk-tile:nth-child(4n+3) .lk-avatar-circle { background: linear-gradient(135deg, #FF7A45, #FF4D6D); }
    #{{ $lkContainerId }} .lk-tile:nth-child(4n+4) .lk-avatar-circle { background: linear-gradient(135deg, #12B76A, #00A3FF); }
    #{{ $lkContainerId }} .lk-avatar-name { color: var(--lv-ink-2, #56647F); font-weight: 600; }
    #{{ $lkContainerId }} .lk-tile-label {
        background: rgba(255, 255, 255, 0.92); color: var(--lv-ink, #0F1B3D);
        backdrop-filter: blur(8px); border-radius: 10px; font-size: 12px; font-weight: 700;
        box-shadow: 0 4px 12px rgba(15, 27, 61, 0.12);
    }
    #{{ $lkContainerId }}.lk-pip-1on1:not(.lk-focus-mode) .lk-tile:not(.is-local) { border-radius: 22px; }
    #{{ $lkContainerId }}.lk-pip-1on1:not(.lk-focus-mode) .lk-tile.is-local {
        border-radius: 18px; border: 3px solid #fff; box-shadow: 0 18px 40px rgba(15, 27, 61, 0.22);
    }
    #{{ $lkContainerId }}.lk-focus-mode .lk-tile.is-focus { border-radius: 22px; }
    #{{ $lkContainerId }}.lk-focus-mode .lk-focus-others .lk-tile { border-radius: 14px; }

    /* شريط التحكم — كبسولة بيضا عايمة */
    #{{ $lkContainerId }} .lk-toolbar {
        background: var(--lv-surface, #fff);
        border: 1px solid var(--lv-line, #E1E8F4);
        border-radius: 24px;
        margin: 0 14px calc(12px + env(safe-area-inset-bottom, 0px));
        padding: 10px 14px;
        box-shadow: 0 16px 40px rgba(15, 27, 61, 0.10);
        gap: 12px;
    }
    #{{ $lkContainerId }} .lk-toolbar-cluster { gap: 8px; }
    #{{ $lkContainerId }} .lk-toolbar button { color: var(--lv-ink, #0F1B3D); background: transparent; border-radius: 16px; }
    #{{ $lkContainerId }} .lk-toolbar .lk-tb-icon {
        width: 48px; height: 48px; border-radius: 16px;
        background: var(--lv-soft, #EEF3FC); color: var(--lv-ink, #0F1B3D);
        transition: background .15s, color .15s, transform .15s, box-shadow .15s;
    }
    #{{ $lkContainerId }} .lk-toolbar .lk-tb-label { color: var(--lv-ink-2, #56647F); font-size: 11.5px; font-weight: 600; }
    #{{ $lkContainerId }} .lk-toolbar button:hover .lk-tb-icon { background: var(--lv-soft-2, #E3EAF8); transform: translateY(-1px); }
    #{{ $lkContainerId }} .lk-toolbar button.is-off .lk-tb-icon { background: #FFE8ED; color: var(--lv-coral, #FF4D6D); }
    #{{ $lkContainerId }} .lk-toolbar button.is-active .lk-tb-icon {
        background: var(--lv-grad, linear-gradient(135deg,#3D5AFE,#7C4DFF)); color: #fff;
        box-shadow: 0 8px 18px rgba(61, 90, 254, 0.30);
    }
    #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave] {
        background: var(--lv-coral, #FF4D6D); border-radius: 16px; padding: 0 18px 0 12px;
        flex-direction: row; gap: 6px; min-height: 48px;
        box-shadow: 0 10px 22px rgba(255, 77, 109, 0.30);
    }
    #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave] .lk-tb-icon { background: transparent; width: 30px; height: 48px; color: #fff; box-shadow: none; }
    #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave] .lk-tb-label { color: #fff; font-size: 14px; font-weight: 700; }
    #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave]:hover { background: #F03A5C; }
    #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave]:hover .lk-tb-icon { background: transparent; transform: none; }

    /* اللوحات: مشاركون / دردشة / إعدادات — كارت أبيض عايم */
    #{{ $lkContainerId }} .lk-drawer {
        width: 344px; margin-block: 14px 4px; margin-inline: 0 14px; height: auto;
        background: var(--lv-surface, #fff);
        border: 1px solid var(--lv-line, #E1E8F4); border-radius: 22px;
        box-shadow: 0 16px 40px rgba(15, 27, 61, 0.10);
    }
    #{{ $lkContainerId }} .lk-drawer-head {
        background: var(--lv-surface, #fff); color: var(--lv-ink, #0F1B3D);
        border-bottom: 1px solid var(--lv-line, #E1E8F4); padding: 16px 18px; font-size: 15.5px; font-weight: 800;
    }
    #{{ $lkContainerId }} .lk-drawer-head button {
        width: 34px; height: 34px; border-radius: 12px; background: var(--lv-soft, #EEF3FC); color: var(--lv-ink, #0F1B3D);
        display: grid; place-items: center; font-size: 18px; line-height: 1;
    }
    #{{ $lkContainerId }} .lk-drawer-head button:hover { background: var(--lv-soft-2, #E3EAF8); }
    #{{ $lkContainerId }} .lk-person {
        background: transparent; color: var(--lv-ink, #0F1B3D);
        border-radius: 14px; padding: 9px 10px; margin-bottom: 2px; font-size: 13.5px;
    }
    #{{ $lkContainerId }} .lk-person:hover { background: var(--lv-soft, #EEF3FC); }
    #{{ $lkContainerId }} .lk-person-av { background: var(--lv-grad, linear-gradient(135deg,#3D5AFE,#7C4DFF)); width: 38px; height: 38px; font-weight: 800; }
    #{{ $lkContainerId }} .lk-person:nth-child(4n+2) .lk-person-av { background: linear-gradient(135deg, #00B8A9, #3D5AFE); }
    #{{ $lkContainerId }} .lk-person:nth-child(4n+3) .lk-person-av { background: linear-gradient(135deg, #FF7A45, #FF4D6D); }
    #{{ $lkContainerId }} .lk-person:nth-child(4n+4) .lk-person-av { background: linear-gradient(135deg, #12B76A, #00A3FF); }
    #{{ $lkContainerId }} .lk-person-meta small { color: var(--lv-ink-3, #8C99B3); }
    #{{ $lkContainerId }} .lk-person-flags { color: #B7C1D6; }
    #{{ $lkContainerId }} .lk-person-flags .on { color: var(--lv-ok, #12B76A); }
    #{{ $lkContainerId }} .lk-person-flags .warn { color: var(--lv-amber, #FFB020); }
    #{{ $lkContainerId }} .lk-mod-btn { background: var(--lv-soft, #EEF3FC); color: var(--lv-ink-2, #56647F); border-radius: 10px; }
    #{{ $lkContainerId }} .lk-mod-btn:hover { background: #FFE8ED; color: var(--lv-coral, #FF4D6D); }
    #{{ $lkContainerId }} .lk-host-bar button { background: var(--lv-tint, #EBEFFF); color: var(--lv-primary, #3D5AFE); border-radius: 12px; }
    #{{ $lkContainerId }} .lk-host-bar button:hover { background: #DDE4FF; }
    #{{ $lkContainerId }} .lk-field label { color: var(--lv-ink-2, #56647F); font-size: 12.5px; font-weight: 700; }
    #{{ $lkContainerId }} .lk-field select,
    #{{ $lkContainerId }} .lk-field input {
        background: var(--lv-surface, #fff); border: 1.5px solid var(--lv-line, #E1E8F4);
        color: var(--lv-ink, #0F1B3D); border-radius: 12px; min-height: 44px; padding: 8px 12px;
    }
    #{{ $lkContainerId }} .lk-field select:focus,
    #{{ $lkContainerId }} .lk-field input:focus { border-color: var(--lv-primary, #3D5AFE); box-shadow: 0 0 0 4px rgba(61, 90, 254, 0.12); outline: none; }
    #{{ $lkContainerId }} .lk-drawer .lk-meta-pill { background: var(--lv-tint, #EBEFFF); color: var(--lv-primary, #3D5AFE); border: 0; box-shadow: none; }
    #{{ $lkContainerId }} .lk-chat-log:empty::before { content: 'لسه مفيش رسائل. ابدأ بسؤالك 👋'; color: var(--lv-ink-3, #8C99B3); }
    #{{ $lkContainerId }} .lk-chat-msg {
        background: var(--lv-soft, #EEF3FC); color: var(--lv-ink, #0F1B3D);
        border-radius: 6px 16px 16px 16px; padding: 10px 12px; font-size: 13.5px; line-height: 1.65;
        align-self: flex-start; max-width: 92%;
    }
    #{{ $lkContainerId }} .lk-chat-msg b { color: var(--lv-primary, #3D5AFE); font-weight: 700; }
    #{{ $lkContainerId }} .lk-chat-form { background: var(--lv-surface, #fff); border-top: 1px solid var(--lv-line, #E1E8F4); }
    #{{ $lkContainerId }} .lk-chat-form input {
        background: var(--lv-soft, #EEF3FC); border: 1.5px solid transparent; color: var(--lv-ink, #0F1B3D);
        height: 46px; border-radius: 14px; font-size: 14px;
    }
    #{{ $lkContainerId }} .lk-chat-form input::placeholder { color: var(--lv-ink-3, #8C99B3); }
    #{{ $lkContainerId }} .lk-chat-form input:focus { background: #fff; border-color: var(--lv-primary, #3D5AFE); box-shadow: 0 0 0 4px rgba(61, 90, 254, 0.12); }
    #{{ $lkContainerId }} .lk-chat-form button {
        background: var(--lv-grad, linear-gradient(135deg,#3D5AFE,#7C4DFF)); color: #fff; height: 46px; border-radius: 14px;
        box-shadow: 0 8px 18px rgba(61, 90, 254, 0.26);
    }

    /* حالة الاتصال والتنبيهات */
    #{{ $lkContainerId }} .lk-status { background: var(--lv-bg, #F4F7FD); color: var(--lv-ink-2, #56647F); font-weight: 600; }
    #{{ $lkContainerId }} .lk-status .fa-spinner { color: var(--lv-primary, #3D5AFE) !important; }
    #{{ $lkContainerId }} .lk-toast {
        background: var(--lv-ink, #0F1B3D); color: #fff; border: 0;
        font-size: 13px; font-weight: 600; padding: 9px 18px; box-shadow: 0 14px 30px rgba(15, 27, 61, 0.25);
    }

    /* تابلت: اللوحة درج عايم فوق المسرح */
    @media (max-width: 960px) {
        #{{ $lkContainerId }} .lk-drawer {
            position: absolute; top: 12px; bottom: 12px; inset-inline-end: 12px; margin: 0;
            width: min(360px, calc(100% - 24px)); height: auto;
            box-shadow: 0 24px 60px rgba(31, 45, 110, 0.22);
        }
        #{{ $lkContainerId }} .lk-toolbar { justify-content: center; }
        #{{ $lkContainerId }} .lk-toolbar-cluster--end { margin-inline-start: 0; }
    }
    /* موبايل: أزرار دايرية، الشريط بيتسحب، واللوحات Bottom sheet */
    @media (max-width: 560px) {
        #{{ $lkContainerId }} .lk-stage { gap: 8px; padding: 8px 8px 6px; }
        #{{ $lkContainerId }} .lk-meta { top: 12px; inset-inline-start: 12px; }
        #{{ $lkContainerId }} .lk-meta-pill { padding: 4px 10px; font-size: 11px; }
        #{{ $lkContainerId }} .lk-tile { border-radius: 16px; }
        #{{ $lkContainerId }} .lk-toolbar {
            justify-content: flex-start; flex-wrap: nowrap; overflow-x: auto; gap: 6px;
            scrollbar-width: none; -webkit-overflow-scrolling: touch;
            margin: 0 8px calc(8px + env(safe-area-inset-bottom, 0px)); padding: 8px 10px; border-radius: 22px;
        }
        #{{ $lkContainerId }} .lk-toolbar::-webkit-scrollbar { display: none; }
        #{{ $lkContainerId }} .lk-toolbar-cluster { flex: none; gap: 6px; }
        #{{ $lkContainerId }} .lk-toolbar .lk-tb-label { display: none; }
        #{{ $lkContainerId }} .lk-toolbar button { min-width: 44px; padding: 0; }
        #{{ $lkContainerId }} .lk-toolbar .lk-tb-icon { width: 44px; height: 44px; border-radius: 50%; }
        #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave] { width: 44px; min-height: 44px; padding: 0; border-radius: 50%; justify-content: center; }
        #{{ $lkContainerId }} .lk-toolbar button[data-lk-leave] .lk-tb-icon { width: 44px; height: 44px; }
        #{{ $lkContainerId }} .lk-toolbar-cluster--end { position: sticky; inset-inline-end: 0; background: var(--lv-surface, #fff); padding-inline-start: 6px; }
        #{{ $lkContainerId }} .lk-drawer {
            top: auto; bottom: 0; inset-inline: 0; width: 100%; height: min(78dvh, 78%); margin: 0;
            max-height: calc(100dvh - env(safe-area-inset-top, 0px) - 72px);
            border-radius: 26px 26px 0 0; border: 0;
            box-shadow: 0 -24px 60px rgba(31, 45, 110, 0.22);
            z-index: 8;
        }
        #{{ $lkContainerId }} .lk-drawer[data-lk-chat].is-open {
            z-index: 12;
            height: min(72dvh, var(--lk-chat-vh, 72dvh));
            max-height: var(--lk-chat-max, calc(100dvh - env(safe-area-inset-top, 0px) - 64px));
        }
        #{{ $lkContainerId }} .lk-drawer-head { padding-top: 22px; position: relative; }
        #{{ $lkContainerId }} .lk-drawer-head::before {
            content: ""; position: absolute; top: 8px; left: 50%; transform: translateX(-50%);
            width: 44px; height: 5px; border-radius: 9px; background: var(--lv-soft-2, #E3EAF8);
        }
        #{{ $lkContainerId }} .lk-chat-form {
            padding-bottom: calc(12px + env(safe-area-inset-bottom, 0px));
        }
        #{{ $lkContainerId }} .lk-float-scrim.is-on { z-index: 7; }
        #{{ $lkContainerId }}.lk-pip-1on1:not(.lk-focus-mode) .lk-tile.is-local { width: 34vw; height: 46vw; min-height: 120px; border-radius: 16px; }
    }
</style>

<script type="module">
(async function () {
    const containerId = @json($lkContainerId);
    const tokenUrl = @json($livekitTokenUrl);
    const participantTokenFromBlade = @json($lkParticipantToken);
    const autoConnect = {{ $lkAuto }};
    const extraBody = @json($lkExtraBody);
    const inviteUrl = @json($lkInviteUrl);
    let hiddenObserver = {{ $lkHiddenObserver ? 'true' : 'false' }};
    /** رابط تحكم المعلم من السيرفر — بيرجع مع التوكن لصاحب الغرفة بس */
    let moderateUrl = null;
    const whiteboardEnabled = {{ $lkWhiteboard ? 'true' : 'false' }};
    const csrf = @json(csrf_token())
        || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        || document.querySelector('input[name="_token"]')?.value
        || '';

    function currentParticipantToken() {
        if (window.__m2gLiveKitParticipantToken) return window.__m2gLiveKitParticipantToken;
        return participantTokenFromBlade;
    }

    const root = document.getElementById(containerId);
    if (!root) return;

    root.innerHTML = ''
        + '<div class="lk-status" data-lk-status><i class="fas fa-spinner fa-spin text-2xl" style="color:#0e71eb"></i><span>جاري الاتصال بالغرفة…</span></div>'
        + '<div class="lk-toast" data-lk-toast></div>'
        + '<div class="lk-shell">'
        + '  <div class="lk-main">'
        + '    <div class="lk-meta" data-lk-meta>'
        + '      <span class="lk-meta-pill" data-lk-quality><i class="fas fa-signal"></i><span>جودة الاتصال</span></span>'
        + '      <span class="lk-meta-pill" data-lk-count title="المشاركون"><i class="fas fa-users"></i><span>0</span></span>'
        + '    </div>'
        + '    <div class="lk-stage" data-lk-stage data-count="1"></div>'
        + '  </div>'
        + '  <div class="lk-float-scrim" data-lk-scrim aria-hidden="true"></div>'
        + '  <aside class="lk-drawer" data-lk-people>'
        + '    <div class="lk-drawer-head"><span>المشاركون</span><button type="button" data-lk-close-people aria-label="إغلاق">&times;</button></div>'
        + '    <div class="lk-drawer-body" data-lk-people-list></div>'
        + '  </aside>'
        + '  <aside class="lk-drawer" data-lk-settings>'
        + '    <div class="lk-drawer-head"><span>إعدادات الميتينج</span><button type="button" data-lk-close-settings aria-label="إغلاق">&times;</button></div>'
        + '    <div class="lk-drawer-body">'
        + '      <div class="lk-field"><label>الميكروفون</label><select data-lk-mic-device></select></div>'
        + '      <div class="lk-field"><label>الكاميرا</label><select data-lk-cam-device></select></div>'
        + '      <div class="lk-field"><label>السماعات</label><select data-lk-spk-device></select></div>'
        + '      <div class="lk-field"><label>جودة الكاميرا</label>'
        + '        <select data-lk-quality-preset>'
        + '          <option value="1080">عالية جداً (1080p)</option>'
        + '          <option value="720">عالية (720p)</option>'
        + '          <option value="540">متوسطة (540p)</option>'
        + '        </select>'
        + '      </div>'
        + (inviteUrl ? '      <div class="lk-field"><label>رابط الدعوة</label><button type="button" data-lk-copy-invite class="lk-meta-pill" style="width:100%;justify-content:center;border:0;cursor:pointer">نسخ رابط الدخول</button></div>' : '')
        + '      <p style="color:#64748b;font-size:11px;line-height:1.6;margin:0">LiveKit: Simulcast + Dynacast + إلغاء صدى وضوضاء + مشاركة شاشة عالية الجودة.</p>'
        + '    </div>'
        + '  </aside>'
        + '  <aside class="lk-drawer" data-lk-chat>'
        + '    <div class="lk-drawer-head"><span>الدردشة</span><button type="button" data-lk-close-chat aria-label="إغلاق">&times;</button></div>'
        + '    <div class="lk-drawer-body">'
        + '      <div class="lk-chat-log" data-lk-chat-log></div>'
        + '      <form class="lk-chat-form" data-lk-chat-form>'
        + '        <input type="text" maxlength="400" placeholder="اكتب رسالة…" data-lk-chat-input autocomplete="off" enterkeyhint="send">'
        + '        <button type="submit">إرسال</button>'
        + '      </form>'
        + '    </div>'
        + '  </aside>'
        + '</div>'
        + '<div class="lk-toolbar" data-lk-toolbar>'
        + '  <div class="lk-toolbar-cluster">'
        + '    <button type="button" data-lk-mic><span class="lk-tb-icon"><i class="fas fa-microphone"></i></span><span class="lk-tb-label">صوت</span></button>'
        + '    <button type="button" data-lk-cam><span class="lk-tb-icon"><i class="fas fa-video"></i></span><span class="lk-tb-label">فيديو</span></button>'
        + '    <button type="button" data-lk-screen><span class="lk-tb-icon"><i class="fas fa-desktop"></i></span><span class="lk-tb-label">مشاركة</span></button>'
        + (whiteboardEnabled
            ? '    <button type="button" data-lk-wb-btn><span class="lk-tb-icon"><i class="fas fa-chalkboard"></i></span><span class="lk-tb-label">سبورة</span></button>'
            : '')
        + '    <button type="button" data-lk-hand><span class="lk-tb-icon"><i class="fas fa-hand"></i></span><span class="lk-tb-label">يد</span></button>'
        + '  </div>'
        + '  <div class="lk-toolbar-cluster">'
        + '    <button type="button" data-lk-people-btn><span class="lk-tb-icon"><i class="fas fa-users"></i></span><span class="lk-tb-label">مشاركون</span></button>'
        + '    <button type="button" data-lk-chat-btn><span class="lk-tb-icon"><i class="fas fa-comments"></i></span><span class="lk-tb-label">دردشة</span></button>'
        + '    <button type="button" data-lk-settings-btn><span class="lk-tb-icon"><i class="fas fa-gear"></i></span><span class="lk-tb-label">إعدادات</span></button>'
        + '    <button type="button" data-lk-float title="نافذة عائمة للطلبة"><span class="lk-tb-icon"><i class="fas fa-window-restore"></i></span><span class="lk-tb-label">عائمة</span></button>'
        + '    <button type="button" data-lk-focus><span class="lk-tb-icon"><i class="fas fa-expand"></i></span><span class="lk-tb-label">عرض</span></button>'
        + '    <button type="button" data-lk-fs><span class="lk-tb-icon"><i class="fas fa-up-right-and-down-left-from-center"></i></span><span class="lk-tb-label">ملء</span></button>'
        + '  </div>'
        + '  <div class="lk-toolbar-cluster lk-toolbar-cluster--end">'
        + '    <button type="button" data-lk-leave class="is-off"><span class="lk-tb-icon"><i class="fas fa-phone-slash"></i></span><span class="lk-tb-label">مغادرة</span></button>'
        + '  </div>'
        + '</div>';

    const statusEl = root.querySelector('[data-lk-status]');
    const toastEl = root.querySelector('[data-lk-toast]');
    const stageEl = root.querySelector('[data-lk-stage]');
    const qualityEl = root.querySelector('[data-lk-quality]');
    const countEl = root.querySelector('[data-lk-count] span');
    const peopleDrawer = root.querySelector('[data-lk-people]');
    const settingsDrawer = root.querySelector('[data-lk-settings]');
    const chatDrawer = root.querySelector('[data-lk-chat]');
    const peopleList = root.querySelector('[data-lk-people-list]');
    const chatLog = root.querySelector('[data-lk-chat-log]');
    const chatForm = root.querySelector('[data-lk-chat-form]');
    const chatInput = root.querySelector('[data-lk-chat-input]');
    const micDeviceSel = root.querySelector('[data-lk-mic-device]');
    const camDeviceSel = root.querySelector('[data-lk-cam-device]');
    const spkDeviceSel = root.querySelector('[data-lk-spk-device]');
    const qualityPresetSel = root.querySelector('[data-lk-quality-preset]');
    const micBtn = root.querySelector('[data-lk-mic]');
    const camBtn = root.querySelector('[data-lk-cam]');
    const screenBtn = root.querySelector('[data-lk-screen]');
    const wbBtn = root.querySelector('[data-lk-wb-btn]');
    const handBtn = root.querySelector('[data-lk-hand]');
    const peopleBtn = root.querySelector('[data-lk-people-btn]');
    const chatBtn = root.querySelector('[data-lk-chat-btn]');
    const settingsBtn = root.querySelector('[data-lk-settings-btn]');
    const focusBtn = root.querySelector('[data-lk-focus]');
    const floatBtn = root.querySelector('[data-lk-float]');
    const fsBtn = root.querySelector('[data-lk-fs]');
    const leaveBtn = root.querySelector('[data-lk-leave]');
    const countPill = root.querySelector('[data-lk-count]');
    const drawerScrim = root.querySelector('[data-lk-scrim]');

    function setStatus(msg, isError) {
        if (!statusEl) return;
        statusEl.classList.remove('is-hidden');
        statusEl.innerHTML = (isError
            ? '<i class="fas fa-exclamation-triangle text-2xl text-amber-400"></i>'
            : '<i class="fas fa-spinner fa-spin text-2xl text-blue-400"></i>');
        // النص ممكن يكون جاي من السيرفر أو من رسالة خطأ — textContent بدل innerHTML
        const span = document.createElement('span');
        span.textContent = String(msg ?? '');
        statusEl.appendChild(span);
    }
    /** رسالة + زرار جوه شاشة الحالة (مثلاً «ادخل من هنا» بعد ما اتفتحت الحصة من جهاز تاني) */
    function setStatusAction(msg, btnLabel, onClick) {
        setStatus(msg, true);
        if (!statusEl) return;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = btnLabel;
        btn.style.cssText = 'margin-top:12px;padding:10px 18px;border-radius:10px;border:0;background:#3D5AFE;color:#fff;font-weight:700;cursor:pointer';
        btn.addEventListener('click', () => {
            btn.disabled = true;
            onClick();
        }, { once: true });
        statusEl.appendChild(btn);
    }
    function hideStatus() { statusEl?.classList.add('is-hidden'); }
    function toast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('is-on');
        clearTimeout(toastEl._t);
        toastEl._t = setTimeout(() => toastEl.classList.remove('is-on'), 2600);
    }
    function syncDrawerScrim() {
        const open = !!(peopleDrawer?.classList.contains('is-open')
            || settingsDrawer?.classList.contains('is-open')
            || chatDrawer?.classList.contains('is-open'));
        drawerScrim?.classList.toggle('is-on', open);
        drawerScrim?.setAttribute('aria-hidden', open ? 'false' : 'true');
        if (open) syncChatViewport();
    }
    function syncChatViewport() {
        if (!chatDrawer?.classList.contains('is-open')) return;
        try {
            const vv = window.visualViewport;
            if (!vv) return;
            const keyboardGap = Math.max(0, window.innerHeight - vv.height - vv.offsetTop);
            const usable = Math.max(220, Math.min(vv.height * 0.78, vv.height - 56));
            root.style.setProperty('--lk-chat-vh', usable + 'px');
            root.style.setProperty('--lk-chat-max', Math.max(200, vv.height - Math.max(keyboardGap * 0.15, 8)) + 'px');
            // ارفع اللوحة فوق الكيبورد على الموبايل
            if (window.matchMedia('(max-width: 560px)').matches) {
                chatDrawer.style.bottom = keyboardGap > 40 ? Math.round(keyboardGap) + 'px' : '0px';
            } else {
                chatDrawer.style.bottom = '';
            }
        } catch (e) {}
    }
    function closeDrawers() {
        peopleDrawer?.classList.remove('is-open');
        settingsDrawer?.classList.remove('is-open');
        chatDrawer?.classList.remove('is-open');
        peopleBtn?.classList.remove('is-active');
        settingsBtn?.classList.remove('is-active');
        chatBtn?.classList.remove('is-active');
        if (chatDrawer) chatDrawer.style.bottom = '';
        syncDrawerScrim();
    }
    function openDrawer(which) {
        const map = { people: [peopleDrawer, peopleBtn], settings: [settingsDrawer, settingsBtn], chat: [chatDrawer, chatBtn] };
        const wasOpen = map[which]?.[0]?.classList.contains('is-open');
        closeDrawers();
        if (!wasOpen && map[which]) {
            map[which][0].classList.add('is-open');
            map[which][1]?.classList.add('is-active');
            syncDrawerScrim();
            if (which === 'chat') {
                syncChatViewport();
                setTimeout(() => chatInput?.focus({ preventScroll: true }), 80);
            }
        }
    }
    drawerScrim?.addEventListener('click', closeDrawers);
    if (window.visualViewport) {
        window.visualViewport.addEventListener('resize', syncChatViewport);
        window.visualViewport.addEventListener('scroll', syncChatViewport);
    }
    window.addEventListener('resize', syncChatViewport);
    chatInput?.addEventListener('focus', () => setTimeout(syncChatViewport, 120));
    chatInput?.addEventListener('blur', () => setTimeout(() => {
        if (chatDrawer) chatDrawer.style.bottom = '';
        syncChatViewport();
    }, 120));

    let LivekitClient;
    try {
        LivekitClient = await import('https://cdn.jsdelivr.net/npm/livekit-client@2.24.1/+esm');
    } catch (e) {
        console.error(e);
        setStatus('تعذر تحميل مكتبة البث من الشبكة.', true);
        return;
    }

    const {
        Room, RoomEvent, Track, VideoPresets, ScreenSharePresets, ConnectionQuality,
        createLocalTracks, createLocalScreenTracks, DataPacket_Kind, DisconnectReason,
        ConnectionErrorReason,
    } = LivekitClient;

    const isMobileClient = (() => {
        try {
            return /Android|iPhone|iPad|iPod|Mobile|webOS|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent || '')
                || (navigator.maxTouchPoints > 1 && Math.min(window.screen.width, window.screen.height) < 900);
        } catch (e) {
            return false;
        }
    })();

    const presetMap = {
        '1080': VideoPresets?.h1080 || null,
        '720': VideoPresets?.h720 || null,
        '540': VideoPresets?.h540 || VideoPresets?.h720 || null,
    };
    // الموبايل: ابدأ بجودة أخف (720/VP8) لتقليل الشاشة السوداء وقطع الاتصال
    // 720p + VP8 افتراضياً للجميع: 1080p/VP9 بيحمّل المعالج والرفع وبيسبب تقطيع الصوت (الجودة قابلة للتغيير من القائمة)
    let camRes = presetMap['720'] || presetMap['540'] || presetMap['1080'];
    const preferredVideoCodec = 'vp8';
    const camSimulcast = isMobileClient
        ? [VideoPresets?.h180, VideoPresets?.h360].filter(Boolean)
        : [VideoPresets?.h180, VideoPresets?.h360, VideoPresets?.h720].filter(Boolean);
    const screenPreset = ScreenSharePresets?.h1080fps30 || ScreenSharePresets?.h1080fps15 || null;
    const screenSimulcast = [ScreenSharePresets?.h720fps15, ScreenSharePresets?.h360fps15].filter(Boolean);
    const encoder = new TextEncoder();
    const decoder = new TextDecoder();
    let intentionalLeave = false;
    let reconnectAttempts = 0;
    let reconnectTimer = null;
    let reconnectInFlight = false;
    let initialConnectInFlight = false;
    let hasConnectedOnce = false;
    let stoppedForGood = false;
    let audioUnlockArmed = false;
    let wakeLockSentinel = null;
    const RECONNECT_MAX_ATTEMPTS = 60;

    const room = new Room({
        adaptiveStream: true,
        dynacast: true,
        stopLocalTrackOnUnpublish: true,
        // مهم للموبايل: لا تقطع الغرفة عند pagehide/background وإلا يظهر شاشة سوداء ثم طرد
        disconnectOnPageLeave: false,
        videoCaptureDefaults: {
            resolution: camRes ? camRes.resolution : { width: isMobileClient ? 1280 : 1920, height: isMobileClient ? 720 : 1080, frameRate: 30 },
            facingMode: 'user',
        },
        audioCaptureDefaults: {
            echoCancellation: true,
            noiseSuppression: true,
            autoGainControl: true,
            channelCount: 1,
        },
        publishDefaults: {
            dtx: true,
            red: true,
            videoCodec: preferredVideoCodec,
            videoEncoding: camRes ? camRes.encoding : { maxBitrate: isMobileClient ? 1_500_000 : 3_500_000, maxFramerate: 30 },
            videoSimulcastLayers: camSimulcast,
            screenShareEncoding: screenPreset ? screenPreset.encoding : { maxBitrate: 3_000_000, maxFramerate: 30 },
            screenShareSimulcastLayers: screenSimulcast,
        },
    });

    if (qualityPresetSel) {
        qualityPresetSel.value = '720';
    }

    function runOnLeftHandler() {
        releaseWakeLock();
        @if(!empty($livekitOnLeftJs))
        try { {!! $livekitOnLeftJs !!} } catch (e) {}
        @endif
    }

    function isTerminalDisconnectReason(reason) {
        const terminal = [
            DisconnectReason?.ROOM_DELETED,
            DisconnectReason?.PARTICIPANT_REMOVED,
            DisconnectReason?.DUPLICATE_IDENTITY,
            DisconnectReason?.ROOM_CLOSED,
            'ROOM_DELETED',
            'PARTICIPANT_REMOVED',
            'DUPLICATE_IDENTITY',
            'ROOM_CLOSED',
        ].filter((v) => v !== undefined && v !== null);
        if (reason === undefined || reason === null || reason === '') return false;
        return terminal.includes(reason) || terminal.includes(String(reason));
    }

    function isDuplicateIdentityReason(reason) {
        if (reason === undefined || reason === null || reason === '') return false;
        return (DisconnectReason?.DUPLICATE_IDENTITY !== undefined && reason === DisconnectReason.DUPLICATE_IDENTITY)
            || String(reason) === 'DUPLICATE_IDENTITY';
    }

    const tiles = new Map();
    const hands = new Set();
    let micEnabled = true;
    let camEnabled = true;
    let handRaised = false;
    let screenTrack = null;
    let focusMode = false;
    let focusIdentity = null;

    // ─── نافذة عائمة (Document Picture-in-Picture) لمتابعة الطلبة أثناء الشير/التنقل بين التابات ───
    let floatPipWin = null;
    let floatPipRoot = null;
    const floatAttached = new Map(); // identity -> { video, track }

    function supportsDocPip() {
        return !!(window.documentPictureInPicture && typeof window.documentPictureInPicture.requestWindow === 'function');
    }
    function setFloatBtnActive(on) {
        floatBtn?.classList.toggle('is-active', !!on);
    }
    function clearFloatAttachments() {
        floatAttached.forEach((entry) => {
            try { entry.track?.detach?.(entry.video); } catch (e) {}
            try { entry.video?.remove(); } catch (e) {}
        });
        floatAttached.clear();
    }
    function closeFloatPip() {
        clearFloatAttachments();
        try { floatPipWin?.close?.(); } catch (e) {}
        floatPipWin = null;
        floatPipRoot = null;
        setFloatBtnActive(false);
    }
    function floatPipStyles() {
        return 'html,body{margin:0;height:100%;background:#0F1B3D;color:#fff;font-family:system-ui,sans-serif;overflow:hidden}'
            + '.wrap{display:flex;flex-direction:column;height:100%;padding:8px;box-sizing:border-box;gap:6px}'
            + '.head{font-size:12px;font-weight:700;opacity:.9;display:flex;justify-content:space-between;align-items:center}'
            + '.grid{flex:1;min-height:0;display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:6px;align-content:start}'
            + '.card{position:relative;aspect-ratio:4/3;border-radius:10px;overflow:hidden;background:#1a2744;border:1px solid rgba(255,255,255,.12)}'
            + '.card video{width:100%;height:100%;object-fit:cover;background:#111}'
            + '.card .nm{position:absolute;left:0;right:0;bottom:0;padding:4px 6px;font-size:11px;background:linear-gradient(transparent,rgba(0,0,0,.75));white-space:nowrap;overflow:hidden;text-overflow:ellipsis}'
            + '.card.is-off{display:grid;place-items:center;font-size:22px;font-weight:800;background:linear-gradient(145deg,#2a3a66,#1a2744)}'
            + '.empty{margin:auto;opacity:.7;font-size:13px;text-align:center;padding:12px}';
    }
    function refreshFloatPip() {
        if (!floatPipRoot || !floatPipWin || floatPipWin.closed) {
            if (floatPipWin && floatPipWin.closed) closeFloatPip();
            return;
        }
        const grid = floatPipRoot.querySelector('.grid');
        const headCount = floatPipRoot.querySelector('[data-fc]');
        if (!grid) return;
        const remotes = [];
        room.remoteParticipants.forEach((p) => {
            if (!isCovertParticipant(p)) remotes.push(p);
        });
        if (headCount) headCount.textContent = String(remotes.length);
        const keep = new Set();
        remotes.forEach((p) => {
            const id = String(p.identity || '');
            keep.add(id);
            let card = grid.querySelector('[data-fid="' + CSS.escape(id) + '"]');
            if (!card) {
                card = floatPipWin.document.createElement('div');
                card.className = 'card';
                card.setAttribute('data-fid', id);
                const nm = floatPipWin.document.createElement('div');
                nm.className = 'nm';
                nm.textContent = p.name || id;
                card.appendChild(nm);
                grid.appendChild(card);
            } else {
                const nm = card.querySelector('.nm');
                if (nm) nm.textContent = p.name || id;
            }
            let camPub = null;
            try {
                camPub = p.getTrackPublication?.(Track.Source.Camera);
            } catch (e) {}
            const track = camPub && !camPub.isMuted ? camPub.track : null;
            const prev = floatAttached.get(id);
            if (track && track.kind !== 'audio') {
                if (prev?.track !== track) {
                    if (prev) {
                        try { prev.track?.detach?.(prev.video); } catch (e) {}
                        try { prev.video?.remove(); } catch (e) {}
                    }
                    const video = floatPipWin.document.createElement('video');
                    video.autoplay = true;
                    video.playsInline = true;
                    video.muted = true;
                    card.classList.remove('is-off');
                    card.querySelector('video')?.remove();
                    card.insertBefore(video, card.firstChild);
                    try { track.attach(video); } catch (e) {}
                    floatAttached.set(id, { video, track });
                }
            } else {
                if (prev) {
                    try { prev.track?.detach?.(prev.video); } catch (e) {}
                    try { prev.video?.remove(); } catch (e) {}
                    floatAttached.delete(id);
                }
                card.classList.add('is-off');
                card.querySelector('video')?.remove();
                if (!card.querySelector('[data-av]')) {
                    const av = floatPipWin.document.createElement('span');
                    av.setAttribute('data-av', '1');
                    av.textContent = initials(p.name || id);
                    card.insertBefore(av, card.firstChild);
                } else {
                    card.querySelector('[data-av]').textContent = initials(p.name || id);
                }
            }
        });
        Array.from(grid.querySelectorAll('[data-fid]')).forEach((card) => {
            const id = card.getAttribute('data-fid');
            if (!keep.has(id)) {
                const prev = floatAttached.get(id);
                if (prev) {
                    try { prev.track?.detach?.(prev.video); } catch (e) {}
                    floatAttached.delete(id);
                }
                card.remove();
            }
        });
        let empty = floatPipRoot.querySelector('.empty');
        if (!remotes.length) {
            if (!empty) {
                empty = floatPipWin.document.createElement('div');
                empty.className = 'empty';
                empty.textContent = 'لا يوجد طلبة في الغرفة حالياً';
                floatPipRoot.appendChild(empty);
            }
            grid.style.display = 'none';
        } else {
            empty?.remove();
            grid.style.display = '';
        }
    }
    async function openFloatPip(opts = {}) {
        if (floatPipWin && !floatPipWin.closed) {
            refreshFloatPip();
            setFloatBtnActive(true);
            return true;
        }
        if (!supportsDocPip()) {
            if (!opts.silent) {
                toast(isMobileClient
                    ? 'النافذة العائمة متاحة على كمبيوتر Chrome أثناء مشاركة الشاشة'
                    : 'المتصفح لا يدعم النافذة العائمة — استخدم Chrome على الكمبيوتر');
            }
            return false;
        }
        try {
            floatPipWin = await window.documentPictureInPicture.requestWindow({
                width: 420,
                height: 280,
            });
            const doc = floatPipWin.document;
            const style = doc.createElement('style');
            style.textContent = floatPipStyles();
            doc.head.appendChild(style);
            floatPipRoot = doc.createElement('div');
            floatPipRoot.className = 'wrap';
            floatPipRoot.innerHTML = '<div class="head"><span>الطلبة</span><span data-fc>0</span></div><div class="grid"></div>';
            doc.body.appendChild(floatPipRoot);
            floatPipWin.addEventListener('pagehide', () => {
                clearFloatAttachments();
                floatPipWin = null;
                floatPipRoot = null;
                setFloatBtnActive(false);
            });
            refreshFloatPip();
            setFloatBtnActive(true);
            if (!opts.silent) toast('نافذة عائمة مفتوحة — تقدر تتابع الطلبة وأنت بتشير');
            return true;
        } catch (e) {
            console.warn(e);
            if (!opts.silent) toast('تعذر فتح النافذة العائمة');
            closeFloatPip();
            return false;
        }
    }
    async function toggleFloatPip() {
        if (floatPipWin && !floatPipWin.closed) {
            closeFloatPip();
            toast('اتقفلت النافذة العائمة');
            return;
        }
        await openFloatPip();
    }

    function initials(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        if (!parts.length) return '?';
        if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }

    function participantCamOn(p) {
        if (!p) return false;
        try {
            return !!p.isCameraEnabled;
        } catch (e) {
            return false;
        }
    }
    function participantMicOn(p) {
        if (!p) return false;
        try {
            return !!p.isMicrophoneEnabled;
        } catch (e) {
            return false;
        }
    }

    function isCovertParticipant(p) {
        if (!p) return false;
        const id = String(p.identity || '');
        if (id.startsWith('obs:') || id.startsWith('observer:')) return true;
        if (p.isHidden === true) return true;
        const kind = p.kind;
        if (kind === 'hidden' || kind === 'HIDDEN' || kind === 4) return true;
        try {
            if (p.permissions && p.permissions.hidden) return true;
        } catch (e) {}
        return false;
    }

    function visibleParticipants() {
        return allParticipants().filter((p) => !isCovertParticipant(p));
    }

    function updateCount() {
        const n = visibleParticipants().length;
        if (countEl) countEl.textContent = String(n);
        const tileCount = tiles.size;
        let key = '1';
        if (tileCount === 2) key = '2';
        else if (tileCount === 3) key = '3';
        else if (tileCount === 4) key = '4';
        else if (tileCount === 5) key = '5';
        else if (tileCount === 6) key = '6';
        else if (tileCount > 6) key = 'many';
        if (stageEl) stageEl.dataset.count = key;
        root.classList.toggle('lk-pip-1on1', tileCount === 2 && !root.classList.contains('lk-focus-mode'));
    }

    function setQuality(q) {
        if (!qualityEl) return;
        qualityEl.classList.remove('is-good', 'is-ok', 'is-bad');
        let label = 'جودة الاتصال', cls = 'is-ok';
        if (q === ConnectionQuality.Excellent || q === 'excellent') { label = 'ممتازة'; cls = 'is-good'; }
        else if (q === ConnectionQuality.Good || q === 'good') { label = 'جيدة'; cls = 'is-good'; }
        else if (q === ConnectionQuality.Poor || q === 'poor') { label = 'ضعيفة'; cls = 'is-bad'; }
        else if (q === ConnectionQuality.Lost || q === 'lost') { label = 'منقطعة'; cls = 'is-bad'; }
        qualityEl.classList.add(cls);
        const span = qualityEl.querySelector('span');
        if (span) span.textContent = label;
    }

    function ensureFocusOthers() {
        let strip = stageEl.querySelector('.lk-focus-others');
        if (!strip) {
            strip = document.createElement('div');
            strip.className = 'lk-focus-others';
            strip.style.display = 'none';
            stageEl.appendChild(strip);
        }
        return strip;
    }

    function refreshFocusClasses() {
        root.classList.toggle('lk-focus-mode', focusMode);
        focusBtn?.classList.toggle('is-active', focusMode);
        const strip = ensureFocusOthers();
        strip.style.display = focusMode ? 'flex' : 'none';
        tiles.forEach((tile, identity) => {
            const isFocus = focusMode && identity === focusIdentity;
            tile.classList.toggle('is-focus', isFocus);
            if (focusMode) {
                if (isFocus) stageEl.insertBefore(tile, strip);
                else strip.appendChild(tile);
            } else if (tile.parentElement !== stageEl) {
                stageEl.insertBefore(tile, strip);
            }
        });
        updateCount();
    }

    function syncTileMediaState(identity) {
        const tile = tiles.get(identity);
        if (!tile) return;
        let p = null;
        if (identity === room.localParticipant?.identity) {
            p = room.localParticipant;
        } else if (typeof room.getParticipantByIdentity === 'function') {
            p = room.getParticipantByIdentity(identity);
        } else {
            room.remoteParticipants.forEach((rp) => {
                if (rp.identity === identity) p = rp;
            });
        }
        const hasScreenVideo = tile.classList.contains('is-screen') && !!tile.querySelector('video');
        const camOn = participantCamOn(p);
        const reallyCamOff = !hasScreenVideo && !camOn;
        tile.classList.toggle('is-cam-off', reallyCamOff);
        tile.classList.toggle('is-hand', hands.has(identity));
        const mutedIcon = tile.querySelector('[data-muted]');
        if (mutedIcon) mutedIcon.classList.toggle('hidden', participantMicOn(p));
        const v = tile.querySelector('video');
        if (v) v.style.display = (reallyCamOff && !hasScreenVideo) ? 'none' : '';
    }

    function ensureTile(identity, label) {
        if (identity && (String(identity).startsWith('obs:') || String(identity).startsWith('observer:'))) {
            return null;
        }
        let tile = tiles.get(identity);
        if (!tile) {
            tile = document.createElement('div');
            tile.className = 'lk-tile is-cam-off';
            tile.dataset.identity = identity;
            if (room.localParticipant && identity === room.localParticipant.identity) {
                tile.classList.add('is-local');
            }
            tile.innerHTML = ''
                + '<div class="lk-avatar"><div class="lk-avatar-circle"></div><div class="lk-avatar-name"></div></div>'
                + '<div class="lk-tile-label"><span></span><i class="fas fa-microphone-slash text-rose-300 hidden" data-muted></i></div>';
            tile.addEventListener('click', () => {
                if (!focusMode) { focusMode = true; focusIdentity = identity; }
                else if (focusIdentity === identity) { focusMode = false; focusIdentity = null; }
                else focusIdentity = identity;
                refreshFocusClasses();
            });
            stageEl.appendChild(tile);
            tiles.set(identity, tile);
        }
        const name = label || identity;
        const nameEl = tile.querySelector('.lk-tile-label span');
        const avName = tile.querySelector('.lk-avatar-name');
        const avCircle = tile.querySelector('.lk-avatar-circle');
        const isLocal = !!(room.localParticipant && identity === room.localParticipant.identity);
        if (isLocal) tile.classList.add('is-local');
        const displayName = String(name).replace(/\s*\(أنت\)\s*$/, '') + (isLocal ? ' (أنت)' : '');
        if (nameEl) nameEl.textContent = displayName;
        if (avName) avName.textContent = displayName;
        if (avCircle) avCircle.textContent = initials(displayName);
        syncTileMediaState(identity);
        updateCount();
        refreshFocusClasses();
        renderPeople();
        return tile;
    }

    function attachTrack(track, identity, label) {
        const isLocal = identity === room.localParticipant?.identity;
        // لا تشغّل صوت الميكروفون/شاشة المحلي في السماعات — وإلا يسمع المستخدم نفسه (صدى).
        if (isLocal && track.kind === 'audio') {
            ensureTile(identity, label);
            syncTileMediaState(identity);
            renderPeople();
            return;
        }

        const isScreen = track.source === Track.Source.ScreenShare
            || track.source === Track.Source.ScreenShareAudio;
        const tile = ensureTile(identity, label);
        if (!tile) return;
        if (isScreen && track.kind === 'video') tile.classList.add('is-screen');
        if (track.kind === 'video' && track.source === Track.Source.Camera) {
            tile.classList.remove('is-cam-off');
        }
        let el = tile.querySelector(track.kind === 'video' ? 'video' : 'audio');
        if (!el) {
            el = document.createElement(track.kind === 'video' ? 'video' : 'audio');
            el.autoplay = true;
            el.playsInline = true;
            if (track.kind === 'audio') el.style.display = 'none';
            // معاينة الكاميرا المحلية بدون تشغيل صوتها عبر مكبرات الصوت
            if (isLocal && track.kind === 'video') el.muted = true;
            tile.insertBefore(el, tile.firstChild);
        }
        if (isLocal && track.kind === 'video') el.muted = true;
        track.attach(el);
        if (track.kind === 'video') el.style.display = '';
        if (isScreen && track.kind === 'video') {
            focusMode = true;
            focusIdentity = identity;
            refreshFocusClasses();
        }
        syncTileMediaState(identity);
        renderPeople();
    }

    function detachTrack(track, identity) {
        const tile = tiles.get(identity);
        if (!tile) return;
        track.detach().forEach((el) => el.remove());
        if (track.source === Track.Source.Camera) {
            tile.classList.add('is-cam-off');
        }
        if (track.source === Track.Source.ScreenShare) {
            tile.classList.remove('is-screen');
            if (focusIdentity === identity) { focusMode = false; focusIdentity = null; }
        }
        const hasMedia = tile.querySelector('video, audio');
        if (!hasMedia && identity !== room.localParticipant?.identity
            && !room.getParticipantByIdentity?.(identity)
            && !room.remoteParticipants.get(identity)) {
            tile.remove();
            tiles.delete(identity);
        }
        syncTileMediaState(identity);
        updateCount();
        refreshFocusClasses();
        renderPeople();
    }

    function allParticipants() {
        const list = [];
        if (room.localParticipant) list.push(room.localParticipant);
        room.remoteParticipants.forEach((p) => list.push(p));
        return list;
    }

    function renderPeople() {
        if (!peopleList) return;
        const rows = visibleParticipants().map((p) => {
            const name = p.name || p.identity;
            const cam = participantCamOn(p);
            const mic = participantMicOn(p);
            const hand = hands.has(p.identity);
            return '<div class="lk-person">'
                + '<div class="lk-person-av">' + initials(name) + '</div>'
                + '<div class="lk-person-meta"><strong>' + escapeHtml(name)
                + (p.isLocal ? ' (أنت)' : '') + '</strong>'
                + '<small>' + (cam ? 'كاميرا شغالة' : 'الكاميرا مغلقة')
                + (hand ? ' · يد مرفوعة' : '') + '</small></div>'
                + '<div class="lk-person-flags">'
                + '<i class="fas fa-microphone ' + (mic ? 'on' : '') + '"></i>'
                + '<i class="fas fa-video ' + (cam ? 'on' : '') + '"></i>'
                + (hand ? '<i class="fas fa-hand warn"></i>' : '')
                + '</div>'
                + ((moderateUrl && !p.isLocal) ? hostActionsHtml(p, mic, cam) : '')
                + '</div>';
        }).join('');
        const hostBar = (moderateUrl && rows)
            ? '<div class="lk-host-bar">'
                + '<button type="button" data-lk-mod="mute_all_audio"><i class="fas fa-microphone-slash"></i> كتم الكل</button>'
                + '<button type="button" data-lk-mod="unmute_all_audio"><i class="fas fa-microphone"></i> فتح الكل</button>'
                + '</div>'
            : '';
        peopleList.innerHTML = rows ? (hostBar + rows) : '<p style="color:#64748b;font-size:12px;text-align:center">لا يوجد مشاركون بعد</p>';
        updateCount();
    }

    function participantScreenOn(p) {
        try {
            const pub = p.getTrackPublication && p.getTrackPublication(LivekitClient.Track.Source.ScreenShare);
            return !!(pub && !pub.isMuted && pub.track);
        } catch (e) { return false; }
    }

    function hostActionsHtml(p, mic, cam) {
        const id = escapeHtml(p.identity);
        const btn = (action, icon, title, show) => show
            ? '<button type="button" class="lk-mod-btn" data-lk-mod="' + action + '" data-lk-mod-id="' + id + '" title="' + title + '" aria-label="' + title + '"><i class="fas ' + icon + '"></i></button>'
            : '';
        return '<div class="lk-mod">'
            + (mic
                ? btn('mute_audio', 'fa-microphone-slash', 'كتم المايك', true)
                : btn('unmute_audio', 'fa-microphone', 'فتح المايك', true))
            + btn('mute_video', 'fa-video-slash', 'قفل الكاميرا', cam)
            + btn('stop_screen', 'fa-display', 'إيقاف مشاركة الشاشة', participantScreenOn(p))
            + btn('remove', 'fa-user-xmark', 'إخراج من الغرفة', true)
            + '</div>';
    }

    async function hostModerate(action, identity) {
        if (!moderateUrl) return;
        if (action === 'remove') {
            const p = room.remoteParticipants.get(identity);
            const name = (p && (p.name || p.identity)) || identity;
            if (!window.confirm('إخراج «' + name + '» من الغرفة؟ يقدر يرجع يدخل بالرابط.')) return;
        }
        try {
            const res = await fetch(moderateUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(identity ? { action, identity } : { action }),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.ok) throw new Error(data.message || 'تعذر تنفيذ الإجراء.');
            const done = {
                mute_audio: 'اتكتم المايك',
                unmute_audio: 'اتفتح المايك',
                mute_video: 'اتقفلت الكاميرا',
                stop_screen: 'اتوقفت مشاركة الشاشة',
                remove: 'المشارك خرج من الغرفة',
                mute_all_audio: 'اتكتم كل الطلاب',
                unmute_all_audio: 'اتفتح مايك كل الطلاب',
            };
            toast(done[action] || 'تم');
            renderPeople();
        } catch (e) {
            toast(e.message || 'تعذر تنفيذ الإجراء.');
        }
    }

    peopleList?.addEventListener('click', (ev) => {
        const b = ev.target.closest('[data-lk-mod]');
        if (!b) return;
        hostModerate(b.getAttribute('data-lk-mod'), b.getAttribute('data-lk-mod-id') || '');
    });

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function appendChat(name, text) {
        if (!chatLog) return;
        const div = document.createElement('div');
        div.className = 'lk-chat-msg';
        div.innerHTML = '<b>' + escapeHtml(name) + '</b>: ' + escapeHtml(text);
        chatLog.appendChild(div);
        chatLog.scrollTop = chatLog.scrollHeight;
    }

    async function sendPacket(payload) {
        if (!room.localParticipant) return;
        const data = encoder.encode(JSON.stringify(payload));
        const kind = DataPacket_Kind?.RELIABLE ?? 0;
        await room.localParticipant.publishData(data, { reliable: true, kind });
    }

    let wbApi = null;
    let wbApplying = false;
    let wbSyncTimer = null;
    const wbChunks = new Map();
    const WB_CHUNK = 9000;

    function wbPopupEl() {
        return document.getElementById('wb-popup');
    }
    function wbApiRef() {
        return wbApi || window.__mxM2GExcalidrawAPI || null;
    }
    function wbScenePayload() {
        const api = wbApiRef();
        if (!api) return null;
        const appState = typeof api.getAppState === 'function' ? api.getAppState() : {};
        return {
            elements: typeof api.getSceneElements === 'function' ? api.getSceneElements() : [],
            files: typeof api.getFiles === 'function' ? api.getFiles() : {},
            bg: appState.viewBackgroundColor || '#ffffff',
        };
    }
    async function sendWbPacket(payload) {
        try { await sendPacket(payload); } catch (e) {}
    }
    async function broadcastWbScene() {
        if (hiddenObserver || wbApplying) return;
        const api = wbApiRef();
        if (!api) return;
        const scene = wbScenePayload();
        if (!scene) return;
        let raw;
        try { raw = JSON.stringify(scene); } catch (e) { return; }
        const id = Date.now().toString(36) + Math.random().toString(36).slice(2, 7);
        const n = Math.max(1, Math.ceil(raw.length / WB_CHUNK));
        for (let i = 0; i < n; i++) {
            await sendWbPacket({
                type: 'wb',
                op: 'scene',
                id,
                i,
                n,
                part: raw.slice(i * WB_CHUNK, (i + 1) * WB_CHUNK),
            });
        }
    }
    function scheduleWbSync() {
        if (hiddenObserver || wbApplying) return;
        clearTimeout(wbSyncTimer);
        wbSyncTimer = setTimeout(() => { broadcastWbScene(); }, 420);
    }
    function applyWbScene(scene) {
        const api = wbApiRef();
        if (!api || !scene || !Array.isArray(scene.elements)) return;
        wbApplying = true;
        try {
            const payload = {
                elements: scene.elements,
                appState: { viewBackgroundColor: scene.bg || '#ffffff' },
                commitToHistory: false,
            };
            if (scene.files && Object.keys(scene.files).length) payload.files = scene.files;
            api.updateScene(payload);
        } catch (e) {}
        setTimeout(() => { wbApplying = false; }, 120);
    }
    function handleWbChunk(msg) {
        if (!msg?.id || typeof msg.part !== 'string') return;
        const n = parseInt(msg.n, 10) || 1;
        const i = parseInt(msg.i, 10) || 0;
        let entry = wbChunks.get(msg.id);
        if (!entry) {
            entry = { n, parts: [] };
            wbChunks.set(msg.id, entry);
        }
        entry.parts[i] = msg.part;
        if (entry.parts.filter((p) => typeof p === 'string').length < n) return;
        wbChunks.delete(msg.id);
        try {
            applyWbScene(JSON.parse(entry.parts.join('')));
        } catch (e) {}
    }
    function handleWbMessage(msg) {
        if (!msg || msg.type !== 'wb') return;
        if (msg.op === 'open') {
            openMeetingWhiteboard({ remote: true });
        } else if (msg.op === 'hello') {
            if (wbPopupEl()?.classList.contains('is-open')) broadcastWbScene();
        } else if (msg.op === 'scene') {
            handleWbChunk(msg);
        }
    }
    function openMeetingWhiteboard(opts = {}) {
        if (!whiteboardEnabled) return;
        closeDrawers();
        const openFn = window.__mxM2GOpenWhiteboardPopup;
        if (typeof openFn !== 'function') {
            if (typeof window.__mxM2GPreloadWhiteboard === 'function') {
                try { window.__mxM2GPreloadWhiteboard(); } catch (e) {}
            }
            toast('جاري تجهيز السبورة… حاول مرة ثانية بعد لحظات');
            setTimeout(() => {
                if (typeof window.__mxM2GOpenWhiteboardPopup === 'function') {
                    openMeetingWhiteboard(opts);
                } else {
                    toast('تعذّر فتح السبورة — حدّث الصفحة');
                }
            }, 900);
            return;
        }
        openFn({ viewOnly: !!hiddenObserver });
        wbBtn?.classList.add('is-active');
        if (!opts.remote) toast(hiddenObserver ? 'السبورة (عرض فقط)' : 'السبورة مفتوحة');
        if (!opts.remote && !hiddenObserver) {
            sendWbPacket({ type: 'wb', op: 'open' });
            setTimeout(() => sendWbPacket({ type: 'wb', op: 'hello' }), 700);
        } else if (!opts.remote) {
            setTimeout(() => sendWbPacket({ type: 'wb', op: 'hello' }), 700);
        }
    }
    function closeMeetingWhiteboard() {
        window.__mxM2GCloseWhiteboardPopup?.();
        wbBtn?.classList.remove('is-active');
    }
    function isWbPopupOpen() {
        const popup = wbPopupEl();
        return !!(popup && popup.classList.contains('is-open'));
    }

    window.__m2gLiveKitWbOnChange = () => scheduleWbSync();
    window.__m2gLiveKitWbOnReady = (api) => { wbApi = api; };
    window.__m2gLiveKitWbOnClose = () => wbBtn?.classList.remove('is-active');

    async function fillDevices() {
        try {
            const mics = await Room.getLocalDevices('audioinput');
            const cams = await Room.getLocalDevices('videoinput');
            const spks = await Room.getLocalDevices('audiooutput');
            const fill = (sel, devices, kind) => {
                if (!sel) return;
                const cur = sel.value;
                sel.innerHTML = devices.map((d) =>
                    '<option value="' + d.deviceId + '">' + escapeHtml(d.label || kind) + '</option>'
                ).join('') || '<option value="">لا يوجد جهاز</option>';
                if (cur) sel.value = cur;
            };
            fill(micDeviceSel, mics, 'ميكروفون');
            fill(camDeviceSel, cams, 'كاميرا');
            fill(spkDeviceSel, spks, 'سماعات');
        } catch (e) {
            console.warn(e);
        }
    }

    room.on(RoomEvent.TrackSubscribed, (track, publication, participant) => {
        if (isCovertParticipant(participant)) return;
        attachTrack(track, participant.identity, participant.name || participant.identity);
        refreshFloatPip();
    });
    room.on(RoomEvent.TrackUnsubscribed, (track, publication, participant) => {
        detachTrack(track, participant.identity);
        refreshFloatPip();
    });
    room.on(RoomEvent.LocalTrackPublished, (publication, participant) => {
        if (publication.track) {
            attachTrack(publication.track, participant.identity, (participant.name || participant.identity) + ' (أنت)');
        }
        renderPeople();
    });
    room.on(RoomEvent.LocalTrackUnpublished, (publication, participant) => {
        if (publication.track) detachTrack(publication.track, participant.identity);
        renderPeople();
    });
    /**
     * المدرس ممكن يكتم مايك/كاميرا/شاشة المشارك من السيرفر (mutePublishedTrack).
     * LiveKit بيكتم المسار المحلي ويطلق TrackMuted للمشارك المحلي — لازم حالة الأزرار
     * والمتغيرات تتبعه، وإلا الزرار يفضل «شغال» والمايك مقفول، وإعادة الاتصال ترجّع المايك تاني.
     */
    function syncLocalMediaFromPublication(pub, participant) {
        if (!participant || !participant.isLocal || !pub) return;
        const muted = !!pub.isMuted;
        if (pub.source === Track.Source.Microphone) {
            micEnabled = !muted;
            setMediaBtnState(micBtn, micEnabled, 'fa-microphone', 'fa-microphone-slash');
        } else if (pub.source === Track.Source.Camera) {
            camEnabled = !muted;
            setMediaBtnState(camBtn, camEnabled, 'fa-video', 'fa-video-slash');
        } else if (pub.source === Track.Source.ScreenShare && muted && screenTrack) {
            stopScreenShare().catch(() => {});
            toast('المضيف أوقف مشاركة الشاشة');
        }
    }
    room.on(RoomEvent.TrackMuted, (_pub, participant) => {
        syncLocalMediaFromPublication(_pub, participant);
        syncTileMediaState(participant.identity);
        renderPeople();
        refreshFloatPip();
    });
    room.on(RoomEvent.TrackUnmuted, (_pub, participant) => {
        syncLocalMediaFromPublication(_pub, participant);
        syncTileMediaState(participant.identity);
        renderPeople();
        refreshFloatPip();
    });
    // تتبع المشاركين عشان reconnect مؤقت مايبانش «خرج ودخل»
    const knownParticipants = new Set();
    const recentDisconnectAt = new Map(); // identity -> ts
    const pendingTileRemoval = new Map(); // identity -> timeoutId
    const DISCONNECT_GRACE_MS = 5000;

    function cancelPendingTileRemoval(identity) {
        const t = pendingTileRemoval.get(identity);
        if (t) {
            clearTimeout(t);
            pendingTileRemoval.delete(identity);
        }
    }
    function finalizeParticipantGone(identity) {
        pendingTileRemoval.delete(identity);
        const tile = tiles.get(identity);
        if (tile) { tile.remove(); tiles.delete(identity); }
        hands.delete(identity);
        updateCount();
        refreshFocusClasses();
        renderPeople();
        refreshFloatPip();
    }

    room.on(RoomEvent.ParticipantConnected, (p) => {
        if (isCovertParticipant(p)) {
            updateCount();
            renderPeople();
            return;
        }
        const id = String(p.identity || '');
        cancelPendingTileRemoval(id);
        const leftAt = recentDisconnectAt.get(id) || 0;
        const isQuickReturn = knownParticipants.has(id) && (Date.now() - leftAt) < 20000;
        knownParticipants.add(id);
        recentDisconnectAt.delete(id);
        ensureTile(id, p.name || id);
        // مش بنقول «انضم» لو ده مجرد رجوع بعد قطع شبكة لحظي
        if (!isQuickReturn) {
            toast((p.name || 'مشارك') + ' انضم للاجتماع');
        }
        renderPeople();
        refreshFloatPip();
        if (isWbPopupOpen()) {
            setTimeout(() => { broadcastWbScene(); }, 400);
        }
    });
    room.on(RoomEvent.ParticipantDisconnected, (p) => {
        const id = String(p.identity || '');
        recentDisconnectAt.set(id, Date.now());
        cancelPendingTileRemoval(id);
        // مهلة قصيرة: لو رجع خلال ثواني (reconnect) البلاطة تفضل موجودة
        const timer = setTimeout(() => finalizeParticipantGone(id), DISCONNECT_GRACE_MS);
        pendingTileRemoval.set(id, timer);
        updateCount();
        renderPeople();
    });
    room.on(RoomEvent.ActiveSpeakersChanged, (speakers) => {
        const active = new Set(speakers.map((s) => s.identity));
        tiles.forEach((tile, identity) => tile.classList.toggle('is-speaking', active.has(identity)));
    });
    room.on(RoomEvent.ConnectionQualityChanged, (quality, participant) => {
        if (!participant || participant.isLocal) setQuality(quality);
    });
    room.on(RoomEvent.DataReceived, (payload, participant) => {
        try {
            const msg = JSON.parse(decoder.decode(payload));
            if (msg?.type === 'chat' && msg.text) {
                appendChat(participant?.name || msg.name || 'مشارك', msg.text);
            } else if (msg?.type === 'hand') {
                const id = participant?.identity || msg.identity;
                if (!id) return;
                if (msg.raised) hands.add(id); else hands.delete(id);
                syncTileMediaState(id);
                renderPeople();
                if (msg.raised && id !== room.localParticipant?.identity) {
                    toast((participant?.name || 'مشارك') + ' رفع يده');
                }
            } else if (msg?.type === 'wb') {
                handleWbMessage(msg);
            }
        } catch (e) {}
    });
    // المتصفحات بتمنع تشغيل الصوت تلقائياً أحياناً (خصوصاً بعد إعادة الاتصال) — نفتحه عند أول لمسة/ضغطة
    room.on(RoomEvent.AudioPlaybackStatusChanged, () => {
        if (room.canPlaybackAudio) return;
        toast('اضغط في أي مكان في الصفحة لتشغيل الصوت');
        armAudioUnlock();
    });
    room.on(RoomEvent.Reconnecting, () => {
        setStatus('انقطع الاتصال مؤقتاً… جاري إعادة الاتصال', false);
        toast('جاري إعادة الاتصال…');
    });
    room.on(RoomEvent.Reconnected, () => {
        hideStatus();
        reconnectAttempts = 0;
        toast('تمت إعادة الاتصال');
        restoreAudioPlayback();
        refreshEndedLocalTracks();
    });

    // الموبايل بيوقف الصفحة لما تتخفي، والشبكة ممكن ترجع بعد الصفحة — فمش هنوقف بعد 3 محاولات.
    // بنكمل بفاصل متزايد (حد أقصى 10 ثواني) لحد ما الاتصال يرجع أو تحصل نهاية حقيقية (الاجتماع انتهى / طُرد).
    function reconnectDelayMs(attempt) {
        return Math.min(1000 * Math.pow(2, Math.max(0, attempt - 1)), 10000);
    }

    function armAudioUnlock() {
        if (audioUnlockArmed || room.canPlaybackAudio) return;
        audioUnlockArmed = true;
        const unlock = () => {
            document.removeEventListener('pointerdown', unlock, true);
            document.removeEventListener('keydown', unlock, true);
            audioUnlockArmed = false;
            restoreAudioPlayback({ silent: true });
        };
        document.addEventListener('pointerdown', unlock, true);
        document.addEventListener('keydown', unlock, true);
    }

    /** بعد أي reconnect الصوت غالباً بيتقفل من سياسة المتصفح — نرجّعه صراحة */
    async function restoreAudioPlayback(opts = {}) {
        try {
            await room.startAudio();
        } catch (e) {}
        try {
            root.querySelectorAll('audio').forEach((el) => {
                try {
                    el.muted = false;
                    const p = el.play();
                    if (p && typeof p.catch === 'function') p.catch(() => {});
                } catch (e) {}
            });
        } catch (e) {}
        if (!room.canPlaybackAudio) {
            if (!opts.silent) toast('اضغط في أي مكان في الصفحة لتشغيل الصوت');
            armAudioUnlock();
        }
    }

    async function requestWakeLock() {
        // يمنع قفل الشاشة تلقائياً أثناء البث (أكبر سبب لقطع الصوت على التليفون)
        if (!('wakeLock' in navigator) || document.visibilityState !== 'visible') return;
        if (wakeLockSentinel && !wakeLockSentinel.released) return;
        try {
            wakeLockSentinel = await navigator.wakeLock.request('screen');
            wakeLockSentinel.addEventListener('release', () => { wakeLockSentinel = null; });
        } catch (e) {}
    }

    function releaseWakeLock() {
        try { wakeLockSentinel?.release(); } catch (e) {}
        wakeLockSentinel = null;
    }

    let mediaSessionArmed = false;
    let bgPipVideo = null;
    let bgPersistTipShown = false;

    function setupMediaSession() {
        // يخلي النظام يعامل الحصة كمشغّل ميديا (إشعار على أندرويد) بدل ما يقتلها بسرعة
        if (!('mediaSession' in navigator) || mediaSessionArmed) return;
        mediaSessionArmed = true;
        try {
            navigator.mediaSession.metadata = new MediaMetadata({
                title: document.title || 'حصة مباشرة',
                artist: @json(config('brand.name', 'math2go')),
                album: 'اجتماع مباشر',
            });
            navigator.mediaSession.playbackState = 'playing';
            ['play', 'pause', 'stop'].forEach((action) => {
                try {
                    navigator.mediaSession.setActionHandler(action, () => {
                        if (action === 'stop') return;
                        restoreAudioPlayback({ silent: true });
                    });
                } catch (e) {}
            });
        } catch (e) {}
    }

    function pickRemoteVideoForPip() {
        // نفضّل فيديو المدرس/المشارك البعيد؛ لو مفيش نستخدم المحلي
        const remotes = Array.from(root.querySelectorAll('.lk-tile:not(.is-local) video')).filter((v) => v && v.srcObject);
        if (remotes.length) return remotes[0];
        return root.querySelector('.lk-tile video') || root.querySelector('video');
    }

    async function enterBackgroundPip() {
        // Chrome Android: PiP يخلي الصفحة «حية» والصوت يكمّل وأنت بتصفّح/تصغّر
        if (intentionalLeave || stoppedForGood) return false;
        if (!document.pictureInPictureEnabled) return false;
        if (document.pictureInPictureElement) return true;
        const video = pickRemoteVideoForPip();
        if (!video || typeof video.requestPictureInPicture !== 'function') return false;
        try {
            if (video.paused) {
                video.muted = true;
                await video.play().catch(() => {});
            }
            await video.requestPictureInPicture();
            bgPipVideo = video;
            return true;
        } catch (e) {
            return false;
        }
    }

    async function exitBackgroundPip() {
        try {
            if (document.pictureInPictureElement) await document.exitPictureInPicture();
        } catch (e) {}
        bgPipVideo = null;
    }

    async function keepAudioAliveInBackground() {
        try { await room.startAudio(); } catch (e) {}
        root.querySelectorAll('audio').forEach((el) => {
            try {
                el.muted = false;
                const p = el.play();
                if (p && typeof p.catch === 'function') p.catch(() => {});
            } catch (e) {}
        });
        try {
            if ('mediaSession' in navigator) navigator.mediaSession.playbackState = 'playing';
        } catch (e) {}
    }

    function showBackgroundPersistTipOnce() {
        if (bgPersistTipShown || !isMobileClient) return;
        bgPersistTipShown = true;
        toast('نصيحة: متقفلش الصفحة من فيسبوك. صغّر التليفون والنافذة المصغّرة مفتوحة عشان الصوت يفضل شغال');
    }

    function onMeetingVisibilityHidden() {
        if (intentionalLeave || stoppedForGood || !hasConnectedOnce) return;
        keepAudioAliveInBackground();
        enterBackgroundPip().then((ok) => {
            if (ok) toast('نافذة مصغّرة — الميتينج لسه شغال');
        });
    }

    function onMeetingVisibilityVisible() {
        if (intentionalLeave || stoppedForGood) return;
        exitBackgroundPip().catch(() => {});
        onBackOnline();
        restoreAudioPlayback({ silent: true });
        refreshEndedLocalTracks();
        try {
            if ('mediaSession' in navigator) navigator.mediaSession.playbackState = 'playing';
        } catch (e) {}
    }

    // تحذير قبل قفل التبويب/المتصفح بالغلط (مايمنعش الخروج نهائياً لكن يقلل الغلط)
    window.addEventListener('beforeunload', (e) => {
        if (intentionalLeave || stoppedForGood || !hasConnectedOnce) return;
        e.preventDefault();
        e.returnValue = '';
        return '';
    });

    function stopReconnectingForGood(message) {
        stoppedForGood = true;
        if (reconnectTimer) { clearTimeout(reconnectTimer); reconnectTimer = null; }
        releaseWakeLock();
        setStatus(message, true);
    }

    function scheduleReconnect(immediate = false) {
        // أثناء محاولات الدخول الأولى connectWithRetry هو اللي بيدير إعادة المحاولة
        if (intentionalLeave || stoppedForGood || reconnectInFlight || initialConnectInFlight) return;
        if (reconnectAttempts >= RECONNECT_MAX_ATTEMPTS) {
            stopReconnectingForGood('تعذر إعادة الاتصال بعد عدة محاولات. اضغط مغادرة ثم ادخل مجدداً.');
            return;
        }
        reconnectAttempts += 1;
        const attempt = reconnectAttempts;
        setStatus('انقطع الاتصال… جاري إعادة الاتصال تلقائياً (' + attempt + ')', false);
        if (attempt === 1) toast('انقطع الاتصال مؤقتاً — نعيد الاتصال');
        if (reconnectTimer) clearTimeout(reconnectTimer);
        reconnectTimer = setTimeout(runReconnect, immediate ? 0 : reconnectDelayMs(attempt));
    }

    async function runReconnect() {
        reconnectTimer = null;
        if (intentionalLeave || stoppedForGood || reconnectInFlight) return;
        reconnectInFlight = true;
        let fatal = null;
        try {
            await connect({ isReconnect: true });
            reconnectAttempts = 0;
            hideStatus();
            toast('تمت إعادة الاتصال');
            await restoreAudioPlayback();
        } catch (e) {
            console.warn('LiveKit reconnect failed', e, reconnectAttempts);
            if (e && e.fatal) fatal = e;
        }
        reconnectInFlight = false;
        if (fatal) {
            stopReconnectingForGood(fatal.message || 'انتهى الاجتماع أو لم تعد لديك صلاحية الدخول.');
            return;
        }
        if (!room.state || room.state === 'disconnected') {
            scheduleReconnect();
        }
    }

    // لما الصفحة ترجع للمقدمة أو الشبكة ترجع: نعيد الاتصال فوراً بدل ما نستنى الفاصل
    function onBackOnline() {
        if (intentionalLeave || stoppedForGood || !hasConnectedOnce) return;
        requestWakeLock();
        if (room.state === 'disconnected' && !reconnectInFlight) {
            reconnectAttempts = 0;
            scheduleReconnect(true);
        }
    }
    window.addEventListener('online', onBackOnline);

    // بعد رجوع الصفحة: لو المايك/الكاميرا اتقفلت من النظام نعيد نشرهم بدل ما يفضلوا صامتين
    async function refreshEndedLocalTracks() {
        if (!room.localParticipant || room.state !== 'connected') return;
        const checks = [
            [Track.Source.Microphone, micEnabled, () => room.localParticipant.setMicrophoneEnabled(true)],
            [Track.Source.Camera, camEnabled, () => room.localParticipant.setCameraEnabled(true)],
        ];
        for (const [source, enabled, enable] of checks) {
            const pub = room.localParticipant.getTrackPublication(source);
            const mst = pub?.track?.mediaStreamTrack;
            if (!enabled || !mst || mst.readyState !== 'ended') continue;
            try {
                await room.localParticipant.unpublishTrack(pub.track);
                await enable();
            } catch (e) {
                console.warn('Failed to refresh local track', source, e);
            }
        }
    }
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') onMeetingVisibilityHidden();
        else onMeetingVisibilityVisible();
    });
    // iOS/Android أحياناً يوقفوا الصوت عند pagehide من غير ما يعتبروا intentional leave
    window.addEventListener('pagehide', (e) => {
        if (intentionalLeave || e.persisted) return;
        keepAudioAliveInBackground();
    });

    room.on(RoomEvent.Disconnected, async (reason) => {
        if (reconnectTimer) {
            clearTimeout(reconnectTimer);
            reconnectTimer = null;
        }

        // مغادرة متعمدة من زر المغادرة / API
        if (intentionalLeave) {
            runOnLeftHandler();
            return;
        }

        // نفس الحساب دخل من تبويب/جهاز تاني: LiveKit بيطرد الاتصال القديم.
        // ده مش خروج من الحصة (ما نشغّلش onLeft: مايوقفش تسجيل ولا يقفل جلسة الحضور) —
        // نوضّح السبب ونسيب المستخدم يرجع من هنا لو حب (وساعتها التاني هو اللي يتقفل).
        if (isDuplicateIdentityReason(reason)) {
            stoppedForGood = true;
            releaseWakeLock();
            closeFloatPip();
            setStatusAction(
                'تم فتح الحصة بنفس الحساب من جهاز أو تبويب تاني، فاتقفلت هنا.',
                'كمّل من هنا',
                () => {
                    stoppedForGood = false;
                    reconnectAttempts = 0;
                    connectWithRetry({ isReconnect: true }).catch(() => {});
                }
            );
            return;
        }

        // الغرفة أُنهيت أو طُرد المشارك — خروج نهائي
        if (isTerminalDisconnectReason(reason)) {
            runOnLeftHandler();
            return;
        }

        // قطع مؤقت (شبكة / خلفية الموبايل) — أعد الاتصال بدل الشاشة السوداء والطرد
        scheduleReconnect();
    });

    async function fetchToken() {
        const body = Object.assign({ _token: csrf }, extraBody || {});
        const participantToken = currentParticipantToken();
        if (participantToken) body.token = participantToken;
        const res = await fetch(tokenUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(body),
        });
        const data = await res.json().catch(() => ({}));
        // 4xx = نهاية حقيقية (انتهى الاجتماع / طُرد / الجلسة انتهت) — ما نعيدش المحاولة. 5xx/شبكة/429 = نعيد المحاولة.
        const fatalError = (message) => { const err = new Error(message); err.fatal = true; return err; };
        if (res.status === 419) throw fatalError('انتهت صلاحية الجلسة. حدّث الصفحة ثم ادخل مرة أخرى.');
        if (!res.ok || !data.ok || !data.token || !data.url) {
            const msg = data.message || '';
            if (/csrf/i.test(msg)) throw fatalError('انتهت صلاحية الجلسة. حدّث الصفحة ثم ادخل مرة أخرى.');
            const err = new Error(msg || 'تعذر إصدار توكن الغرفة.');
            err.fatal = res.status >= 400 && res.status < 500 && res.status !== 429;
            throw err;
        }
        return data;
    }

    async function connect(opts = {}) {
        const isReconnect = !!(opts && opts.isReconnect);
        try {
            setStatus(isReconnect ? 'جاري إعادة الاتصال…' : 'جاري إصدار التوكن…', false);
            const data = await fetchToken();
            setStatus(isReconnect ? 'جاري استعادة البث…' : 'جاري الاتصال…', false);
            // TURN احتياطي: لو الاتصال المباشر (UDP) اتقطع على شبكة معينة، المتصفح يستخدم relay من coturn
            const iceServers = Array.isArray(data.ice_servers) ? data.ice_servers : [];
            await room.connect(data.url, data.token, iceServers.length ? { rtcConfig: { iceServers } } : undefined);

            moderateUrl = (data.role === 'host' && data.moderate_url) ? String(data.moderate_url) : null;
            root.classList.toggle('lk-is-host', !!moderateUrl);

            if (data.role === 'hidden_observer' || isCovertParticipant(room.localParticipant)) {
                hiddenObserver = true;
            }
            if (hiddenObserver) {
                root.classList.add('lk-covert');
            }

            const prejoinPrefs = window.__m2gPrejoinPrefs || {};
            // عند إعادة الاتصال نحافظ على حالة المايك/الكاميرا اللي المستخدم سايبها (مش نرجع للإعداد الافتراضي)
            const wantMic = hiddenObserver ? false : (isReconnect
                ? micEnabled
                : !(data.mute_on_join === true || prejoinPrefs.mute_on_join === true));
            const wantCam = hiddenObserver ? false : (isReconnect
                ? camEnabled
                : !(data.video_off_on_join === true || prejoinPrefs.video_off_on_join === true));
            micEnabled = wantMic;
            camEnabled = wantCam;
            if (!hiddenObserver) {
                ensureTile(room.localParticipant.identity, (room.localParticipant.name || 'أنت') + ' (أنت)');
            }

            if (!hiddenObserver) {
            async function publishLocalKind(kind) {
                const constraints = kind === 'audio'
                    ? { audio: { echoCancellation: true, noiseSuppression: true, autoGainControl: true }, video: false }
                    : {
                        audio: false,
                        video: {
                            resolution: camRes ? camRes.resolution : { width: isMobileClient ? 1280 : 1920, height: isMobileClient ? 720 : 1080, frameRate: 30 },
                        },
                    };
                const localTracks = await createLocalTracks(constraints);
                for (const t of localTracks) {
                    await room.localParticipant.publishTrack(t, {
                        source: t.kind === 'video' ? Track.Source.Camera : Track.Source.Microphone,
                        videoEncoding: t.kind === 'video'
                            ? (camRes ? camRes.encoding : { maxBitrate: isMobileClient ? 1_500_000 : 3_500_000, maxFramerate: 30 })
                            : undefined,
                        videoCodec: t.kind === 'video' ? preferredVideoCodec : undefined,
                        simulcast: t.kind === 'video',
                    });
                }
            }
            async function ensureLocalMedia(kind, want) {
                const source = kind === 'audio' ? Track.Source.Microphone : Track.Source.Camera;
                const pub = room.localParticipant.getTrackPublication(source);
                const mst = pub?.track?.mediaStreamTrack;
                if (!want) {
                    try {
                        if (kind === 'audio') await room.localParticipant.setMicrophoneEnabled(false);
                        else await room.localParticipant.setCameraEnabled(false);
                    } catch (e) {}
                    return true;
                }
                // مسار حي موجود: متفصلوش ونعيد نشره — ده كان بيخلي الطرف التاني يشوف «خرج ودخل»
                if (mst && mst.readyState === 'live') {
                    try {
                        if (kind === 'audio') await room.localParticipant.setMicrophoneEnabled(true);
                        else await room.localParticipant.setCameraEnabled(true, {
                            resolution: camRes ? camRes.resolution : { width: isMobileClient ? 1280 : 1920, height: isMobileClient ? 720 : 1080, frameRate: 30 },
                        });
                        return true;
                    } catch (e) {}
                }
                if (pub?.track) {
                    try { await room.localParticipant.unpublishTrack(pub.track); } catch (e) {}
                }
                try {
                    await publishLocalKind(kind);
                    return true;
                } catch (mediaErr) {
                    console.warn(kind + ' unavailable', mediaErr);
                    return false;
                }
            }
            if (!(await ensureLocalMedia('audio', wantMic))) micEnabled = false;
            if (!(await ensureLocalMedia('video', wantCam))) camEnabled = false;
            }

            // participants already in room
            room.remoteParticipants.forEach((p) => {
                if (!isCovertParticipant(p)) {
                    ensureTile(p.identity, p.name || p.identity);
                }
            });

            micBtn?.classList.toggle('is-off', !micEnabled);
            camBtn?.classList.toggle('is-off', !camEnabled);
            setMediaBtnState(micBtn, micEnabled, 'fa-microphone', 'fa-microphone-slash');
            setMediaBtnState(camBtn, camEnabled, 'fa-video', 'fa-video-slash');
            if (!hiddenObserver) {
                syncTileMediaState(room.localParticipant.identity);
                await fillDevices();
            }
            renderPeople();
            hideStatus();

            if (whiteboardEnabled && typeof window.__mxM2GPreloadWhiteboard === 'function') {
                window.__mxM2GPreloadWhiteboard().catch(() => {});
            }

            window.__m2gLiveKitRoom = room;
            hasConnectedOnce = true;
            stoppedForGood = false;
            requestWakeLock();
            setupMediaSession();
            showBackgroundPersistTipOnce();
            try {
                if ('mediaSession' in navigator) navigator.mediaSession.playbackState = 'playing';
            } catch (e) {}
            if (isReconnect) {
                await restoreAudioPlayback({ silent: true });
            } else if (!room.canPlaybackAudio) {
                armAudioUnlock();
            }
            @if(!empty($livekitOnReadyJs))
            try { {!! $livekitOnReadyJs !!} } catch (e) {}
            @endif
            return true;
        } catch (e) {
            console.error(e);
            setStatus(e.message || 'فشل الاتصال بغرفة البث.', true);
            throw e;
        }
    }

    /**
     * أول دخول: لو فشل لسبب مؤقت (شبكة/مهلة/5xx) نعيد المحاولة كام مرة بدل ما المستخدم يتساب
     * على شاشة خطأ. الأخطاء النهائية (4xx: انتهى الاجتماع / مش مسموح) بترجع فوراً.
     */
    async function connectWithRetry(opts = {}) {
        const MAX_TRIES = 4;
        let lastErr = null;
        initialConnectInFlight = true;
        try {
        for (let i = 1; i <= MAX_TRIES; i++) {
            if (intentionalLeave) return false;
            try {
                return await connect(opts);
            } catch (e) {
                lastErr = e;
                if (e && e.fatal) break;
                // السيرفر رفض التوكن (401/403): إعادة المحاولة بنفس الطلب مش هتفرق
                if (e && ConnectionErrorReason && e.reason === ConnectionErrorReason.NotAllowed) break;
                if (room.state && room.state !== 'disconnected') {
                    try { await room.disconnect(); } catch (_) {}
                }
                if (i < MAX_TRIES) {
                    setStatus('تعذر الاتصال… محاولة ' + (i + 1) + ' من ' + MAX_TRIES, false);
                    await new Promise((r) => setTimeout(r, Math.min(1500 * i, 5000)));
                }
            }
        }
        } finally {
            initialConnectInFlight = false;
        }
        setStatus((lastErr && lastErr.message) || 'فشل الاتصال بغرفة البث.', true);
        throw lastErr || new Error('فشل الاتصال بغرفة البث.');
    }

    function setMediaBtnState(btn, enabled, onIcon, offIcon) {
        if (!btn) return;
        btn.classList.toggle('is-off', !enabled);
        const icon = btn.querySelector('.lk-tb-icon i');
        if (icon) icon.className = 'fas ' + (enabled ? onIcon : offIcon);
    }

    micBtn?.addEventListener('click', async () => {
        if (hiddenObserver) return;
        const nextMic = !micEnabled;
        try {
            await room.localParticipant.setMicrophoneEnabled(nextMic);
            micEnabled = nextMic;
        } catch (e) {
            // رفض صلاحية المايك أو المايك مشغول: الزرار يفضل على حالته الحقيقية
            console.warn('mic toggle failed', e);
            toast('تعذر تشغيل الميكروفون. اسمح للمتصفح باستخدامه وجرب تاني.');
        }
        setMediaBtnState(micBtn, micEnabled, 'fa-microphone', 'fa-microphone-slash');
        syncTileMediaState(room.localParticipant.identity);
        renderPeople();
    });
    camBtn?.addEventListener('click', async () => {
        if (hiddenObserver) return;
        const nextCam = !camEnabled;
        try {
            await room.localParticipant.setCameraEnabled(nextCam, {
                resolution: camRes ? camRes.resolution : { width: isMobileClient ? 1280 : 1920, height: isMobileClient ? 720 : 1080, frameRate: 30 },
            });
            camEnabled = nextCam;
        } catch (e) {
            console.warn('camera toggle failed', e);
            toast('تعذر تشغيل الكاميرا. اسمح للمتصفح باستخدامها وجرب تاني.');
        }
        camBtn.classList.toggle('is-off', !camEnabled);
        setMediaBtnState(camBtn, camEnabled, 'fa-video', 'fa-video-slash');
        syncTileMediaState(room.localParticipant.identity);
        renderPeople();
    });
    let screenAudioTracks = [];
    /** إيقاف الشير بالكامل: الفيديو + صوت الشاشة (قبل كده صوت الشاشة كان بيفضل منشور بعد الإيقاف) */
    async function stopScreenShare() {
        const all = [screenTrack, ...screenAudioTracks].filter(Boolean);
        screenTrack = null;
        screenAudioTracks = [];
        for (const t of all) {
            try { await room.localParticipant.unpublishTrack(t); } catch (e) {}
            try { t.stop(); } catch (e) {}
        }
        screenBtn?.classList.remove('is-active');
    }
    screenBtn?.addEventListener('click', async () => {
        if (hiddenObserver) return;
        try {
            if (screenTrack) {
                await stopScreenShare();
                return;
            }
            const tracks = await createLocalScreenTracks({
                audio: true,
                resolution: screenPreset ? screenPreset.resolution : { width: 1920, height: 1080, frameRate: 30 },
            });
            screenTrack = tracks.find((t) => t.kind === 'video') || tracks[0];
            screenAudioTracks = tracks.filter((t) => t !== screenTrack);
            await room.localParticipant.publishTrack(screenTrack, {
                source: Track.Source.ScreenShare,
                screenShareEncoding: screenPreset ? screenPreset.encoding : { maxBitrate: 3_000_000, maxFramerate: 30 },
                simulcast: true,
            });
            for (const extra of screenAudioTracks) {
                await room.localParticipant.publishTrack(extra, { source: Track.Source.ScreenShareAudio });
            }
            screenBtn.classList.add('is-active');
            // أثناء الشير: افتح نافذة عائمة تلقائياً لو المتصفح يدعم (Chrome سطح المكتب)
            if (supportsDocPip() && !(floatPipWin && !floatPipWin.closed)) {
                openFloatPip({ silent: false }).catch(() => {});
            }
            // المستخدم وقف الشير من شريط المتصفح نفسه
            screenTrack.on('ended', () => { stopScreenShare().catch(() => {}); });
        } catch (e) {
            console.warn(e);
            alert('تعذر مشاركة الشاشة.');
        }
    });
    floatBtn?.addEventListener('click', () => { toggleFloatPip(); });
    wbBtn?.addEventListener('click', () => {
        if (isWbPopupOpen()) closeMeetingWhiteboard();
        else openMeetingWhiteboard();
    });
    handBtn?.addEventListener('click', async () => {
        if (hiddenObserver) return;
        handRaised = !handRaised;
        handBtn.classList.toggle('is-active', handRaised);
        const id = room.localParticipant.identity;
        if (handRaised) hands.add(id); else hands.delete(id);
        syncTileMediaState(id);
        renderPeople();
        try {
            await sendPacket({ type: 'hand', raised: handRaised, identity: id });
        } catch (e) {}
    });
    peopleBtn?.addEventListener('click', () => { renderPeople(); openDrawer('people'); });
    countPill?.addEventListener('click', () => { renderPeople(); openDrawer('people'); });
    settingsBtn?.addEventListener('click', async () => { await fillDevices(); openDrawer('settings'); });
    chatBtn?.addEventListener('click', () => openDrawer('chat'));
    root.querySelector('[data-lk-close-people]')?.addEventListener('click', closeDrawers);
    root.querySelector('[data-lk-close-settings]')?.addEventListener('click', closeDrawers);
    root.querySelector('[data-lk-close-chat]')?.addEventListener('click', closeDrawers);
    root.querySelector('[data-lk-copy-invite]')?.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(inviteUrl);
            toast('تم نسخ رابط الدخول');
        } catch (e) {
            prompt('انسخ الرابط:', inviteUrl);
        }
    });
    micDeviceSel?.addEventListener('change', async () => {
        if (!micDeviceSel.value) return;
        try { await room.switchActiveDevice('audioinput', micDeviceSel.value); toast('تم تغيير الميكروفون'); } catch (e) { alert('تعذر تغيير الميكروفون'); }
    });
    camDeviceSel?.addEventListener('change', async () => {
        if (!camDeviceSel.value) return;
        try { await room.switchActiveDevice('videoinput', camDeviceSel.value); toast('تم تغيير الكاميرا'); } catch (e) { alert('تعذر تغيير الكاميرا'); }
    });
    spkDeviceSel?.addEventListener('change', async () => {
        if (!spkDeviceSel.value) return;
        try { await room.switchActiveDevice('audiooutput', spkDeviceSel.value); toast('تم تغيير السماعات'); } catch (e) { toast('المتصفح لا يدعم تبديل السماعات'); }
    });
    qualityPresetSel?.addEventListener('change', async () => {
        camRes = presetMap[qualityPresetSel.value] || camRes;
        if (camEnabled) {
            try {
                await room.localParticipant.setCameraEnabled(false);
                await room.localParticipant.setCameraEnabled(true, {
                    resolution: camRes ? camRes.resolution : { width: 1280, height: 720, frameRate: 30 },
                });
                toast('تم تحديث جودة الكاميرا');
            } catch (e) {}
        }
    });
    chatForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (hiddenObserver) return;
        const text = (chatInput?.value || '').trim();
        if (!text) return;
        appendChat(room.localParticipant.name || 'أنت', text);
        chatInput.value = '';
        try {
            await sendPacket({ type: 'chat', text, name: room.localParticipant.name || 'مشارك' });
        } catch (err) {
            toast('تعذر إرسال الرسالة');
        }
    });
    focusBtn?.addEventListener('click', () => {
        focusMode = !focusMode;
        if (focusMode && !focusIdentity) {
            focusIdentity = tiles.keys().next().value || room.localParticipant?.identity || null;
        }
        if (!focusMode) focusIdentity = null;
        refreshFocusClasses();
    });
    fsBtn?.addEventListener('click', async () => {
        try {
            if (!document.fullscreenElement) await root.requestFullscreen();
            else await document.exitFullscreen();
        } catch (e) {}
    });
    leaveBtn?.addEventListener('click', async () => {
        intentionalLeave = true;
        window.__m2gHostIntentionalLeave = true;
        window.__m2gJoinIntentionalLeave = true;
        closeFloatPip();
        if (reconnectTimer) {
            clearTimeout(reconnectTimer);
            reconnectTimer = null;
        }
        try {
            await room.disconnect();
        } catch (e) {}
        runOnLeftHandler();
    });

    window.M2GLiveKit = {
        connect: connectWithRetry,
        disconnect: async (opts = {}) => {
            if (opts.intentional !== false) {
                intentionalLeave = true;
                window.__m2gHostIntentionalLeave = true;
                window.__m2gJoinIntentionalLeave = true;
            }
            if (reconnectTimer) {
                clearTimeout(reconnectTimer);
                reconnectTimer = null;
            }
            try {
                await room.disconnect();
            } catch (e) {}
        },
        getRoom: () => room,
        markIntentionalLeave: () => {
            intentionalLeave = true;
            window.__m2gHostIntentionalLeave = true;
            window.__m2gJoinIntentionalLeave = true;
        },
    };

    if (autoConnect) connectWithRetry().catch(() => {});
})();
</script>
@if($lkWhiteboard)
@once('m2g-pub-meeting-whiteboard-popup')
@include('partials.mx-muallimx-excalidraw-popup', ['mxWbUiMode' => 'full'])
@endonce
@endif
