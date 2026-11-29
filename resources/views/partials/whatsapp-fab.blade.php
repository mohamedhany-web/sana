@php
    $pfFab = $publicFooter ?? \App\Services\PublicFooterSettings::payload();
    $waUrl = trim((string) ($pfFab['whatsapp_url'] ?? ''));
    if ($waUrl === '') {
        $waUrl = trim((string) (\App\Support\PublicContactInfo::payload()['whatsapp_url'] ?? ''));
    }
    $isRtlFab = ($htmlDir ?? app()->getLocale() === 'ar' ? 'rtl' : 'ltr') === 'rtl';
    $waLabel = $isRtlFab ? 'تواصل عبر واتساب' : 'Chat on WhatsApp';
@endphp
@if($waUrl !== '')
<a href="{{ e($waUrl) }}"
   target="_blank"
   rel="noopener noreferrer"
   class="m2g-wa-fab"
   aria-label="{{ $waLabel }}"
   title="{{ $waLabel }}">
    <span class="m2g-wa-fab__pulse" aria-hidden="true"></span>
    <span class="m2g-wa-fab__pulse m2g-wa-fab__pulse--delay" aria-hidden="true"></span>
    <i class="fab fa-whatsapp" aria-hidden="true"></i>
    <span class="m2g-wa-fab__tip">{{ $isRtlFab ? 'واتساب' : 'WhatsApp' }}</span>
</a>
<style>
.m2g-wa-fab {
    --wa: #25D366;
    --wa-dark: #1ebe57;
    position: fixed;
    z-index: 9998;
    width: 58px;
    height: 58px;
    {{ $isRtlFab ? 'left' : 'right' }}: 18px;
    bottom: calc(18px + env(safe-area-inset-bottom, 0px));
    border-radius: 50%;
    background: var(--wa);
    color: #fff !important;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    text-decoration: none !important;
    box-shadow: 0 12px 28px -10px rgba(37, 211, 102, .65), 0 4px 12px rgba(0,0,0,.18);
    transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
    -webkit-tap-highlight-color: transparent;
}
.m2g-wa-fab:hover,
.m2g-wa-fab:focus-visible {
    background: var(--wa-dark);
    transform: scale(1.07);
    box-shadow: 0 16px 34px -10px rgba(37, 211, 102, .75), 0 6px 14px rgba(0,0,0,.2);
    outline: none;
}
.m2g-wa-fab:active { transform: scale(.97); }
.m2g-wa-fab > i { position: relative; z-index: 1; line-height: 1; }
.m2g-wa-fab__pulse {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: var(--wa);
    z-index: 0;
    animation: m2gWaPulse 2.2s ease-out infinite;
    pointer-events: none;
}
.m2g-wa-fab__pulse--delay { animation-delay: 1.1s; }
@keyframes m2gWaPulse {
    0% { transform: scale(1); opacity: .55; }
    70% { transform: scale(1.55); opacity: 0; }
    100% { transform: scale(1.55); opacity: 0; }
}
.m2g-wa-fab__tip {
    position: absolute;
    bottom: 50%;
    {{ $isRtlFab ? 'left' : 'right' }}: calc(100% + 10px);
    transform: translateY(50%) scale(.96);
    white-space: nowrap;
    padding: 7px 12px;
    border-radius: 999px;
    background: #111827;
    color: #fff;
    font-size: .78rem;
    font-weight: 800;
    letter-spacing: .01em;
    opacity: 0;
    pointer-events: none;
    box-shadow: 0 8px 20px -10px rgba(0,0,0,.45);
    transition: opacity .18s ease, transform .18s ease;
}
.m2g-wa-fab:hover .m2g-wa-fab__tip,
.m2g-wa-fab:focus-visible .m2g-wa-fab__tip {
    opacity: 1;
    transform: translateY(50%) scale(1);
}
body.m2g-pub-instructor-show-page .m2g-wa-fab {
    bottom: calc(82px + env(safe-area-inset-bottom, 0px));
}
@media (max-width: 640px) {
    .m2g-wa-fab {
        width: 44px;
        height: 44px;
        font-size: 1.25rem;
        {{ $isRtlFab ? 'left' : 'right' }}: 10px;
        bottom: calc(10px + env(safe-area-inset-bottom, 0px));
        box-shadow: 0 8px 18px -10px rgba(37, 211, 102, .6), 0 3px 8px rgba(0,0,0,.15);
    }
    body.m2g-pub-instructor-show-page .m2g-wa-fab { bottom: calc(10px + env(safe-area-inset-bottom, 0px)); }
    .m2g-wa-fab__tip { display: none; }
}
@media (prefers-reduced-motion: reduce) {
    .m2g-wa-fab__pulse { animation: none !important; display: none; }
    .m2g-wa-fab { transition: none; }
}
</style>
@endif
